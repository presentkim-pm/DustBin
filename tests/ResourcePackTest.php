<?php

declare(strict_types=1);

namespace kim\present\dustbin\tests;

use Ahc\Json\Comment;
use kim\present\dustbin\DustBinSlots;
use PHPUnit\Framework\TestCase;

/** The bundled resource pack has to agree with the plugin and with the slot contract */
final class ResourcePackTest extends TestCase{
    private string $pack;

    protected function setUp() : void{
        $this->pack = dirname(__DIR__) . '/resources/pack/';
    }

    /** @return array<string, mixed> */
    private function json(string $file) : array{
        $decoded = (new Comment())->decode((string) file_get_contents($this->pack . $file), true);
        self::assertIsArray($decoded, $file);
        return $decoded;
    }

    /** @return int[] */
    private static function pluginVersion() : array{
        preg_match('/^version:\s*(\d+)\.(\d+)\.(\d+)\s*$/m', (string) file_get_contents(dirname(__DIR__) . '/plugin.yml'), $m);
        return [(int) $m[1], (int) $m[2], (int) $m[3]];
    }

    public function testManifest() : void{
        $manifest = $this->json('manifest.json');
        self::assertSame(2, $manifest['format_version']);
        $uuid = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';
        self::assertMatchesRegularExpression($uuid, $manifest['header']['uuid']);
        self::assertMatchesRegularExpression($uuid, $manifest['modules'][0]['uuid']);
        self::assertNotSame($manifest['header']['uuid'], $manifest['modules'][0]['uuid']);
        self::assertSame('resources', $manifest['modules'][0]['type']);

        //the pack version follows the plugin version
        self::assertSame(self::pluginVersion(), $manifest['header']['version']);
        self::assertSame(self::pluginVersion(), $manifest['modules'][0]['version']);
    }

    public function testOnlyTheShownSlotHasACell() : void{
        $ui = file_get_contents($this->pack . 'ui/dustbin.json');
        self::assertIsString($ui);
        //one cell per UI (classic and pocket), both of the shown slot
        preg_match_all('/"\$index":\s*(\d+)/', $ui, $matches);
        self::assertSame([DustBinSlots::SHOWN, DustBinSlots::SHOWN], array_map('intval', $matches[1]));
    }

    public function testScreenKeyMatchesThePlugin() : void{
        $controls = $this->json('ui/dustbin.json')['overlay']['controls'];
        foreach(['classic_host', 'pocket_host'] as $i => $host){
            self::assertStringContainsString(DustBinSlots::SCREEN_KEY, $controls[$i][$host]['ignored']);
        }
    }

    public function testBadgeTextureExists() : void{
        $badge = $this->json('ui/dustbin.json')['discard_badge']['texture'];
        self::assertIsString($badge);
        self::assertFileExists($this->pack . $badge . '.png');
    }

    public function testUiFilesParse() : void{
        foreach(['ui/_ui_defs.json', 'ui/dustbin.json', 'ui/chest_screen.json', 'ui/pocket_containers.json', 'texts/languages.json'] as $file){
            self::assertNotEmpty($this->json($file), $file);
        }
        self::assertSame(['ui/dustbin.json'], $this->json('ui/_ui_defs.json')['ui_defs']);
    }

    public function testEveryLanguageHasTheTitle() : void{
        foreach($this->json('texts/languages.json') as $lang){
            $file = $this->pack . "texts/$lang.lang";
            self::assertFileExists($file);
            self::assertMatchesRegularExpression('/^dustbin\.title=.+/m', (string) file_get_contents($file));
        }
    }
}
