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

use kim\present\lib\command\BaseCommand;
use kim\present\lib\command\config\CommandConfigData;
use kim\present\lib\command\constraint\InGameConstraint;
use kim\present\lib\command\overload\Overload;
use kim\present\lib\command\translator\ClosureMessageTranslator;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;

/** `/dustbin`: a command without parameters, which opens the dustbin */
final class DustBinCommand extends BaseCommand{
    public static function create(DustBin $plugin) : self{
        $translator = new ClosureMessageTranslator(
            static function(string $id, array $params, ?CommandSender $sender) use ($plugin) : ?string{
                $translator = $plugin->getTranslator();
                $locale = $sender instanceof Player ? $sender->getLocale() : null;
                return $translator->hasKey($id, $locale) ? $translator->translate($id, $params, $locale) : null;
            }
        );
        $data = $plugin->getCommandConfig()->getData(DustBin::COMMAND_LABEL)
            ?? throw new \LogicException("command.yml has no " . DustBin::COMMAND_LABEL);
        return new self(DustBin::COMMAND_LABEL, $plugin, $data, $translator);
    }

    private function __construct(
        string $label,
        private readonly DustBin $plugin,
        CommandConfigData $configData,
        ClosureMessageTranslator $translator
    ){
        parent::__construct($label, $plugin, $configData, $translator);

        $this->addConstraint(new InGameConstraint());
        $this->addOverload((new Overload($this))->setHandler(function(CommandSender $sender, array $args) : bool{
            if(!$sender instanceof Player){
                return false;
            }
            $this->plugin->open($sender);
            return true;
        }));
    }
}
