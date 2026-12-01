
<!-- PROJECT BADGES -->
<div align="center">

![Version][version-badge]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <h3>DustBin</h3>
  <p align="center">
    Put garbage in the dustbin! A trash can you can open anytime and anywhere.

[Contact to me][author-discord] · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>


<!-- ABOUT THE PROJECT -->

### Overview

- **What it does**
  - `/dustbin` opens a window with a **single slot**. Put anything you want to get rid of in it, by dropping the stack
    you hold on the slot or by shift-clicking from your inventory: it looks like the item went into that slot.
  - Only the **latest** item is shown, the previous one is destroyed. Dropping a stack on the slot swaps like in a chest,
    but the old item is destroyed instead of coming back to your cursor. Tap the slot to take the last item back.
    Everything is destroyed when you close the window.
  - The window is a client-side fake chest ([libcontainer](https://github.com/presentkim-pm/libcontainer), bundled into the plugin), nothing is
    placed in the world. The one-slot look comes from a resource pack bundled in the plugin, which is sent to players and
    required. Without it the vanilla 27-cell chest would appear, but the items would still jump to the first slot.
- **Features**
  - The command name, its aliases and its permission default are configurable.
  - Every message, the command description and the window title follow each player's own language (`eng`, `kor`),
    using [libmultilingual](https://github.com/presentkim-pm/libmultilingual).
  - A short fizz sound plays when an item is destroyed (one per tick at most), and an action bar message tells how many
    items were thrown away when the window closes. The sound can be turned off in the config.

![demo](assets/screenshot/demo.gif?raw=true)

---

### Installation & Requirements

- **Server**
  - [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` or higher (`plugin.yml` `api: [5.51.0]`).
  - PHP `8.4` or higher.
- **Installation**
  - Download `DustBin.phar` from [GitHub Releases][releases-url] and place it into your server's `plugins` directory.
  - Restart the server; the plugin will load automatically according to `plugin.yml`.
- **Old versions**
  - The versions for PocketMine-MP API 3 / 4 are kept on the
    [`master`](https://github.com/presentkim-pm/dustbin/tree/master) /
    [`api-4.0.0`](https://github.com/presentkim-pm/dustbin/tree/api-4.0.0) branches, and the version for the original
    [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x on the
    [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/dustbin/tree/legacy/pmmp-5.44) branch.
- **Development**
  - `composer install` then `composer test` runs the PHPUnit tests.

---

### Command

| command    | aliases      | description         |
|------------|--------------|---------------------|
| `/dustbin` | `db`, `trash` | Open the dustbin   |

### Permission

| permission    | default | description  |
|---------------|---------|--------------|
| `dustbin.cmd` | true    | main command |

### Configuration

`plugins/DustBin/config.yml` is created on the first start.

| key                 | default           | description                                               |
|---------------------|-------------------|-----------------------------------------------------------|
| `feedback-sound`    | `true`            | play a fizz sound to the player when an item is destroyed |
| `command.name`      | `dustbin`         | name of the main command                                  |
| `command.aliases`   | `["db", "trash"]` | aliases of the main command                               |
| `permission.main`   | `"true"`          | default of `dustbin.cmd` (`true`, `false`, `op`, `notop`) |

---------------------|------------------------|----------------------------------------------------------------------|
| `settings.language` | server language / `eng` | language of the messages (`eng`, `kor`)                              |
| `command.name`      | `dustbin`              | name of the main command                                             |
| `command.aliases`   | `["db", "trash"]`      | aliases of the main command                                          |
| `permission.main`   | `"true"`               | default of `dustbin.cmd` (`true`, `false`, `op`, `notop`)            |

---

### License

Distributed under the **MIT License**. See [LICENSE][license-url] for more information.

-----

[author-discord]: https://discordapp.com/users/345772340279508993

[version-badge]: https://img.shields.io/github/v/release/presentkim-pm/dustbin?display_name=tag&style=for-the-badge&label=VERSION

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/dustbin.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/dustbin.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/dustbin/stargazers

[releases-url]: https://github.com/presentkim-pm/dustbin/releases

[issues-url]: https://github.com/presentkim-pm/dustbin/issues

[license-url]: https://github.com/presentkim-pm/dustbin/blob/main/LICENSE
