<?php

/*
 *
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the MIT License. see <https://opensource.org/licenses/MIT>.
 *
 * @author  PresentKim (debe3721@gmail.com)
 * @link    https://github.com/PresentKim
 * @license https://opensource.org/licenses/MIT MIT License
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 */

declare(strict_types=1);

namespace kim\present\dustbin;

use kim\present\libcontainer\LibContainer;
use kim\present\libcontainer\Menu;
use kim\present\libcontainer\SlotChange;
use kim\present\libcontainer\ui\Screen;
use kim\present\libcontainer\ui\ScreenMenu;
use kim\present\libcontainer\ui\Screens;
use kim\present\libmultilingual\traits\MultilingualPluginTrait;
use kim\present\register\resourcepack\ResourcePackRegister;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\PermissionManager;
use pocketmine\permission\PermissionParser;
use pocketmine\permission\PermissionParserException;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\resourcepacks\ResourcePack;
use pocketmine\resourcepacks\ResourcePackException;
use pocketmine\scheduler\ClosureTask;
use pocketmine\world\sound\FizzSound;
use function array_filter;
use function array_values;
use function is_array;
use function is_bool;
use function is_string;

final class DustBin extends PluginBase{
    use MultilingualPluginTrait;

    public const PERMISSION_MAIN = "dustbin.cmd";

    /** Folder of the bundled resource pack in `resources/` */
    public const RESOURCE_PACK = "pack";

    private static ?self $instance = null;

    public static function getInstance() : self{
        return self::$instance ?? throw new \LogicException("DustBin is not loaded");
    }

    private bool $feedbackSound = true;
    private ?ResourcePack $resourcePack = null;

    protected function onLoad() : void{
        self::$instance = $this;
    }

    protected function onEnable() : void{
        LibContainer::register($this);

        //The screen the bundled resource pack draws, see DustBinSlots
        if(!Screens::has(DustBinSlots::SCREEN_KEY)){
            Screens::register(new Screen(DustBinSlots::SCREEN_KEY, DustBinSlots::SIZE));
        }

        //Send the bundled resource pack to every player, and require it: the one-slot screen is only drawn with it
        try{
            $this->resourcePack = ResourcePackRegister::registerFromResource($this, self::RESOURCE_PACK);
        }catch(ResourcePackException | \InvalidArgumentException $e){
            $this->getLogger()->error("Unable to register the resource pack: " . $e->getMessage());
            $this->getServer()->getPluginManager()->disablePlugin($this);
            return;
        }
        $this->getServer()->getResourcePackManager()->setResourcePacksRequired(true);

        //Load config file
        $this->saveDefaultConfig();
        $this->reloadConfig();
        $config = $this->getConfig();
        $this->feedbackSound = $config->get("feedback-sound", true) !== false;

        //Load permission's default value from config
        $default = $config->getNested("permission.main");
        if($default !== null){
            $this->applyPermissionDefault($default);
        }

        //Register main command
        $name = $config->getNested("command.name", "dustbin");
        $aliases = $config->getNested("command.aliases", []);
        $command = new DustBinCommand(
            $this,
            is_string($name) && $name !== "" ? $name : "dustbin",
            $this->translate("dustbin.command.description"),
            $this->translate("dustbin.command.usage"),
            is_array($aliases) ? array_values(array_filter($aliases, is_string(...))) : []
        );
        $command->setPermission(self::PERMISSION_MAIN);
        $this->getServer()->getCommandMap()->register($this->getName(), $command);
        new CommandDescriptionLocalizer($this, $command);
    }

    private function applyPermissionDefault(mixed $value) : void{
        if(!is_string($value) && !is_bool($value)){
            return;
        }
        try{
            $default = PermissionParser::defaultFromString($value);
        }catch(PermissionParserException $e){
            $this->getLogger()->warning("Invalid permission.main in config.yml: " . $e->getMessage());
            return;
        }

        $manager = PermissionManager::getInstance();
        $everyone = $manager->getPermission(DefaultPermissions::ROOT_USER);
        $operator = $manager->getPermission(DefaultPermissions::ROOT_OPERATOR);
        if($everyone === null || $operator === null){
            return;
        }
        $everyone->removeChild(self::PERMISSION_MAIN);
        $operator->removeChild(self::PERMISSION_MAIN);
        switch($default){
            case PermissionParser::DEFAULT_TRUE:
                $everyone->addChild(self::PERMISSION_MAIN, true);
                break;
            case PermissionParser::DEFAULT_OP:
                $operator->addChild(self::PERMISSION_MAIN, true);
                break;
            case PermissionParser::DEFAULT_NOT_OP:
                $everyone->addChild(self::PERMISSION_MAIN, true);
                $operator->addChild(self::PERMISSION_MAIN, false);
                break;
        }
    }

    /**
     * Opens a fresh dustbin for the player. The window shows one slot: the latest item put in. Everything put in it
     * is destroyed when it is closed.
     */
    public function open(Player $player) : void{
        $menu = ScreenMenu::create(DustBinSlots::SCREEN_KEY, $this->translate("dustbin.name", [], $player))->getMenu()->unlockAll();

        $pending = false;
        $closed = false;
        $lastSlot = null;
        /** The item a drop on the shown slot pushed to the cursor, which must not come back */
        $swapped = null;
        /** Count of the items destroyed since the menu was opened */
        $destroyed = 0;
        /** The server tick of the last fizz sound, so a burst of shift-clicks plays one sound per tick */
        $soundTick = -1;

        $discard = function(int $count) use (&$destroyed, &$soundTick, $player) : void{
            if($count <= 0){
                return;
            }
            $destroyed += $count;
            $tick = $this->getServer()->getTick();
            if($this->feedbackSound && $soundTick !== $tick && $player->isConnected()){
                $soundTick = $tick;
                $player->getWorld()->addSound($player->getLocation(), new FizzSound(), [$player]);
            }
        };

        $normalize = static function() use ($menu, &$pending, &$closed, &$lastSlot, &$swapped, $player, $discard) : void{
            $pending = false;
            if($closed){
                return;
            }
            if($swapped !== null){
                $cursor = $player->getCursorInventory();
                if($cursor->getItem(0)->equalsExact($swapped)){
                    $cursor->clear(0);
                    $discard($swapped->getCount());
                }
                $swapped = null;
            }

            $items = [];
            $total = 0;
            for($slot = 0; $slot < DustBinSlots::SIZE; ++$slot){
                $items[$slot] = $menu->getItem($slot);
                $total += $items[$slot]->getCount();
            }
            $result = Normalizer::apply($items, $lastSlot);
            $lastSlot = null;
            if($result !== $items){
                $menu->setContents($result);
                $remaining = 0;
                foreach($result as $item){
                    $remaining += $item->getCount();
                }
                $discard($total - $remaining);
            }
        };

        $menu->onChange(function(SlotChange $change) use (&$pending, &$lastSlot, &$swapped, $normalize) : bool{
            if(!$change->after->isNull()){
                $lastSlot = $change->slot;
            }
            if(
                $change->slot === DustBinSlots::SHOWN &&
                !$change->before->isNull() &&
                !$change->after->isNull() &&
                !$change->before->canStackWith($change->after)
            ){
                $swapped = clone $change->before;
            }
            if(!$pending){
                $pending = true;
                $this->getScheduler()->scheduleDelayedTask(new ClosureTask($normalize), 1);
            }
            return true;
        });
        $menu->onClose(function(Player $player, Menu $menu) use (&$closed, $discard, &$destroyed) : void{
            $closed = true;

            //Whatever is left in the window is destroyed now
            $left = 0;
            for($slot = 0; $slot < DustBinSlots::SIZE; ++$slot){
                $left += $menu->getItem($slot)->getCount();
            }
            $menu->clear();
            $discard($left);

            if($destroyed > 0 && $player->isConnected()){
                $player->sendActionBarMessage($this->translate("dustbin.discarded", [$destroyed], $player));
            }
        });
        $menu->open($player);
    }

    protected function onDisable() : void{
        if($this->resourcePack !== null){
            ResourcePackRegister::unregisterPack($this->resourcePack->getPackId());
            $this->resourcePack = null;
        }
    }
}
