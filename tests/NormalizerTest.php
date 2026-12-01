<?php

declare(strict_types=1);

namespace kim\present\dustbin\tests;

use kim\present\dustbin\DustBinSlots;
use kim\present\dustbin\Normalizer;
use PHPUnit\Framework\TestCase;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

final class NormalizerTest extends TestCase{
    /** @param array<int, Item> $set */
    private static function items(array $set) : array{
        $items = [];
        for($slot = 0; $slot < DustBinSlots::SIZE; ++$slot){
            $items[$slot] = $set[$slot] ?? VanillaItems::AIR();
        }
        return $items;
    }

    public function testNothingHiddenIsUntouched() : void{
        $items = self::items([0 => VanillaItems::APPLE()->setCount(3)]);
        self::assertSame($items, Normalizer::apply($items, 0));
        self::assertSame($items, Normalizer::apply($items, null));
    }

    public function testOneHiddenArrivalReplacesTheShownItem() : void{
        $result = Normalizer::apply(self::items([0 => VanillaItems::APPLE(), 5 => VanillaItems::STICK()->setCount(2)]), 5);
        self::assertTrue($result[0]->equalsExact(VanillaItems::STICK()->setCount(2)));
        for($slot = 1; $slot < DustBinSlots::SIZE; ++$slot){
            self::assertTrue($result[$slot]->isNull(), "slot $slot");
        }
    }

    public function testNewestHiddenSlotWins() : void{
        $items = self::items([0 => VanillaItems::APPLE(), 1 => VanillaItems::STICK(), 2 => VanillaItems::COAL()]);
        self::assertTrue(Normalizer::apply($items, 1)[0]->equals(VanillaItems::STICK()));
        self::assertTrue(Normalizer::apply($items, 0)[0]->equals(VanillaItems::COAL()), "falls back to the highest hidden slot");
        self::assertTrue(Normalizer::apply($items, null)[0]->equals(VanillaItems::COAL()));
    }

    public function testShownItemFilledUpAndRemainderInSlotOne() : void{
        $items = self::items([0 => VanillaItems::APPLE()->setCount(64), 1 => VanillaItems::APPLE()->setCount(8)]);
        $result = Normalizer::apply($items, 0);
        self::assertTrue($result[0]->equalsExact(VanillaItems::APPLE()->setCount(8)));
        self::assertTrue($result[1]->isNull());
    }
}
