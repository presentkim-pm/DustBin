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

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\plugin\Plugin;
use pocketmine\plugin\PluginOwned;

final class DustBinCommand extends Command implements PluginOwned{
    /** @param string[] $aliases */
    public function __construct(
        private readonly DustBin $owner,
        string $name,
        string $description,
        string $usage,
        array $aliases = []
    ){
        parent::__construct($name, $description, $usage, $aliases);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) : void{
        if(!$this->testPermission($sender)){
            return;
        }
        if($sender instanceof Player){
            $this->owner->open($sender);
        }else{
            $sender->sendMessage($this->owner->getLanguage()->translate("commands.generic.onlyPlayer"));
        }
    }

    public function getOwningPlugin() : Plugin{
        return $this->owner;
    }
}
