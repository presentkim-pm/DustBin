<?php

declare(strict_types=1);

namespace kim\present\dustbin\tests;

use kim\present\utils\pmmptest\ClassLoadTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class ClassLoadTest extends ClassLoadTestCase{
    /** @return iterable<string, array{string}> */
    public static function libContainerClassProvider() : iterable{
        $root = dirname(__DIR__) . '/vendor/presentkim/libcontainer/src/';
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach($files as $file){
            if(!$file instanceof \SplFileInfo || $file->getExtension() !== 'php'){
                continue;
            }
            $class = str_replace('/', '\\', substr($file->getPathname(), strlen($root), -4));
            yield $class => [$class];
        }
    }

    /** The libcontainer library (bundled into the phar at release) must link against the server and protocol */
    #[DataProvider('libContainerClassProvider')]
    public function testLibContainerClassLoads(string $class) : void{
        self::assertTrue(
            class_exists($class) || interface_exists($class) || trait_exists($class) || enum_exists($class),
            "$class could not be loaded"
        );
    }
}
