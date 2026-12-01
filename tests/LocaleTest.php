<?php

declare(strict_types=1);

namespace kim\present\dustbin\tests;

use PHPUnit\Framework\TestCase;

final class LocaleTest extends TestCase{
    /** @return array<string, string> */
    private static function load(string $locale) : array{
        $parsed = parse_ini_file(dirname(__DIR__) . "/resources/locale/$locale.ini", false, INI_SCANNER_RAW);
        self::assertIsArray($parsed);
        return $parsed;
    }

    public function testEveryLocaleHasTheSameKeys() : void{
        $eng = self::load('eng');
        $kor = self::load('kor');
        self::assertSame(array_keys($eng), array_keys($kor));
        self::assertArrayHasKey('dustbin.name', $eng);
        self::assertArrayHasKey('dustbin.discarded', $eng);
    }

    public function testDiscardedMessageTakesTheCount() : void{
        foreach(['eng', 'kor'] as $locale){
            self::assertStringContainsString('{%0}', self::load($locale)['dustbin.discarded']);
        }
    }
}
