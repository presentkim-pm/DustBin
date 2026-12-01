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

use pocketmine\event\EventPriority;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\network\mcpe\protocol\serializer\AvailableCommandsPacketAssembler;
use pocketmine\network\mcpe\protocol\serializer\AvailableCommandsPacketDisassembler;
use function count;
use function reset;
use function strtolower;

/**
 * PocketMine-MP sends the command description once, in the server language. This rewrites the description in the
 * AvailableCommandsPacket of each player, so it follows the language of that player.
 */
final class CommandDescriptionLocalizer{
    public function __construct(private readonly DustBin $plugin, private readonly DustBinCommand $command){
        $plugin->getServer()->getPluginManager()->registerEvent(
            DataPacketSendEvent::class,
            $this->onDataPacketSend(...),
            EventPriority::NORMAL,
            $plugin
        );
    }

    private function onDataPacketSend(DataPacketSendEvent $event) : void{
        $packets = $event->getPackets();
        $changed = false;
        foreach($packets as $index => $packet){
            if($packet instanceof AvailableCommandsPacket){
                $packets[$index] = $this->rewrite($packet, $event->getTargets());
                $changed = true;
            }
        }
        if($changed){
            $event->setPackets($packets);
        }
    }

    /** @param \pocketmine\network\mcpe\NetworkSession[] $targets */
    private function rewrite(AvailableCommandsPacket $packet, array $targets) : AvailableCommandsPacket{
        // The packet is sent to each player on its own
        $player = count($targets) === 1 ? reset($targets)->getPlayer() : null;
        if($player === null){
            return $packet;
        }

        $data = AvailableCommandsPacketDisassembler::disassemble($packet);
        $found = false;
        $commandData = $data->commandData;
        foreach($commandData as $command){
            if($command->getName() === strtolower($this->command->getName())){
                $command->description = $this->plugin->translate("dustbin.command.description", [], $player);
                $found = true;
            }
        }
        if(!$found){
            return $packet; // The player has no permission for the command
        }

        return AvailableCommandsPacketAssembler::assemble(
            $commandData,
            $data->unusedHardEnums,
            $data->unusedSoftEnums
        );
    }
}
