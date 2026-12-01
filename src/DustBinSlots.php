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


declare(strict_types=1);

namespace kim\present\dustbin;

/** The contract between the plugin and the bundled resource pack (resources/pack/ui/dustbin.json) */
final class DustBinSlots{
    /** Window title key the pack recognises, see {@see \kim\present\libcontainer\ui\Screen} */
    public const SCREEN_KEY = "§b§w§d§b";

    /** Slot count of the window: slot 0 is drawn, the others only give shift-click a place to land */
    public const SIZE = 27;

    /** The only slot the pack draws */
    public const SHOWN = 0;

    private function __construct(){
    }
}
