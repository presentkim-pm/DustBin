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

use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

/** Keeps only the latest item of the dustbin: pure logic, so it can be tested without a server. */
final class Normalizer{
    private function __construct(){
    }

    /**
     * If any hidden slot holds an item, the newest one moves to the shown slot (whatever was there is destroyed) and
     * every hidden slot is emptied. The newest is $lastSlot if that hidden slot holds an item, otherwise the highest
     * non-empty hidden slot.
     *
     * @param array<int, Item> $items slot => item, every slot 0 until DustBinSlots::SIZE
     * @return array<int, Item> the same slots after the rule
     */
    public static function apply(array $items, ?int $lastSlot) : array{
        $newest = null;
        if($lastSlot !== null && $lastSlot !== DustBinSlots::SHOWN && isset($items[$lastSlot]) && !$items[$lastSlot]->isNull()){
            $newest = $lastSlot;
        }else{
            for($slot = DustBinSlots::SIZE - 1; $slot > DustBinSlots::SHOWN; --$slot){
                if(isset($items[$slot]) && !$items[$slot]->isNull()){
                    $newest = $slot;
                    break;
                }
            }
        }
        if($newest === null){
            return $items;
        }

        $result = [DustBinSlots::SHOWN => clone $items[$newest]];
        for($slot = DustBinSlots::SHOWN + 1; $slot < DustBinSlots::SIZE; ++$slot){
            $result[$slot] = VanillaItems::AIR();
        }
        return $result;
    }
}
