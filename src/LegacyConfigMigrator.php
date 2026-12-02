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

use pocketmine\utils\Config;
use function array_filter;
use function array_values;
use function file_exists;
use function is_array;
use function is_bool;
use function is_string;

/**
 * Before 3.4.0 the command was configured in `config.yml` (`command.name`, `command.aliases`, `permission.main`).
 * It is `command.yml` now (libcommand), so the old values are carried over once, when `command.yml` does not exist yet.
 */
final class LegacyConfigMigrator{
    private function __construct(){}

    /**
     * @param string $dataFolder plugin data folder (with trailing slash)
     * @param string $label      id of the command in `command.yml`
     *
     * @return bool whether `command.yml` was written
     */
    public static function migrateCommand(string $dataFolder, string $label) : bool{
        $commandFile = $dataFolder . "command.yml";
        $configFile = $dataFolder . "config.yml";
        if(file_exists($commandFile) || !file_exists($configFile)){
            return false;
        }

        $config = new Config($configFile, Config::YAML);
        $old = $config->get("command");
        $permission = $config->getNested("permission.main");

        $data = [];
        if(is_array($old) && is_string($old["name"] ?? null) && $old["name"] !== ""){
            $data["name"] = $old["name"];
        }
        if(is_string($permission) || is_bool($permission)){
            $data["permission"] = is_bool($permission) ? ($permission ? "true" : "false") : $permission;
        }
        if(is_array($old) && is_array($old["aliases"] ?? null)){
            $data["aliases"] = array_values(array_filter($old["aliases"], is_string(...)));
        }
        if($data === []){
            return false;
        }
        $data["name"] ??= "dustbin";

        (new Config($commandFile, Config::YAML, [$label => $data]))->save();
        return true;
    }
}
