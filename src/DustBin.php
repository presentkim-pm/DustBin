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

use kim\present\dustbin\lang\PluginLang;
use muqsit\invmenu\InvMenu;
use muqsit\invmenu\InvMenuHandler;
use pocketmine\inventory\Inventory;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\PermissionManager;
use pocketmine\permission\PermissionParser;
use pocketmine\permission\PermissionParserException;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use function array_filter;
use function array_values;
use function file_exists;
use function file_put_contents;
use function file_get_contents;
use function is_array;
use function is_bool;
use function is_string;
use function strtolower;

final class DustBin extends PluginBase{
    public const PERMISSION_MAIN = "dustbin.cmd";

    private static ?self $instance = null;

    public static function getInstance() : self{
        return self::$instance ?? throw new \LogicException("DustBin is not loaded");
    }

    private PluginLang $language;

    protected function onLoad() : void{
        self::$instance = $this;
    }

    protected function onEnable() : void{
        if(!InvMenuHandler::isRegistered()){
            InvMenuHandler::register($this);
        }

        //Save default resources
        $this->saveResource("lang/eng/lang.ini", false);
        $this->saveResource("lang/kor/lang.ini", false);

        //Load config file
        $this->saveDefaultConfig();
        $this->reloadConfig();
        $config = $this->getConfig();

        //Load language file
        $selected = $config->getNested("settings.language", PluginLang::FALLBACK_LANGUAGE);
        $this->language = new PluginLang(
            $this->getDataFolder(),
            $this->getResourceFolder(),
            is_string($selected) ? $selected : PluginLang::FALLBACK_LANGUAGE,
            $this->getLogger()
        );
        $this->getLogger()->info($this->language->translate("language.selected", [$this->language->getName(), $this->language->getLang()]));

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
            $this->language->translate("commands.dustbin.description"),
            $this->language->translate("commands.dustbin.usage"),
            is_array($aliases) ? array_values(array_filter($aliases, is_string(...))) : []
        );
        $command->setPermission(self::PERMISSION_MAIN);
        $this->getServer()->getCommandMap()->register($this->getName(), $command);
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

    /** Opens a fresh dustbin for the player. Everything put in it is destroyed when it is closed. */
    public function open(Player $player) : void{
        $menu = InvMenu::create(InvMenu::TYPE_CHEST);
        $menu->setName($this->language->translate("dustbin.name"));
        $menu->setInventoryCloseListener(static function(Player $player, Inventory $inventory) : void{
            $inventory->clearAll();
        });
        $menu->send($player);
    }

    public function getLanguage() : PluginLang{
        return $this->language;
    }

    /**
     * Copies the config of the server language (or the fallback language) on first start
     */
    public function saveDefaultConfig() : bool{
        $configFile = $this->getDataFolder() . "config.yml";
        if(file_exists($configFile)){
            return false;
        }

        $lang = strtolower($this->getServer()->getLanguage()->getLang());
        $source = $this->getResourcePath("lang/$lang/config.yml");
        if(!file_exists($source)){
            $source = $this->getResourcePath("lang/" . PluginLang::FALLBACK_LANGUAGE . "/config.yml");
        }
        $contents = file_get_contents($source);
        return $contents !== false && file_put_contents($configFile, $contents) !== false;
    }
}
