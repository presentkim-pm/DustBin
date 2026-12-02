# Changelog

## 3.4.0 (2026-12-02)

### ✨ Added
- The dustbin cell has a small red badge in its top right corner (the resource pack draws it, `dustbin_badge.png`), so
  it is clear that what you put there is thrown away. It is part of the cell, so the names of your items are untouched.
- The first time a player opens the window, an action bar message says that closing it destroys the items inside
  (`dustbin.hint.firstOpen`, shown once per player, with `FirstUseHints` of play-sound-utils).

### 🔄 Changed
- `/dustbin` is built with [libcommand](https://github.com/presentkim-pm/libcommand) `^3.2`: the description is
  translated into the language of each player by the library, so the packet hook of the plugin is removed. A Korean
  translation of the libcommand messages is added.
- The command is configured in `command.yml` (label `dustbin`) instead of `command.*` and `permission.main` of
  `config.yml`. The old values are copied into `command.yml` once on the first start, when it does not exist yet; after
  that the old keys are ignored. The name, aliases and permission (`dustbin.cmd`) are unchanged.
- Requires `presentkim/libcommand` `^3.2` and `presentkim/play-sound-utils` `^4.2` (bundled in the phar).
- The plugin and its resource pack are 3.4.0.

## 3.3.0 (2026-12-01)

### ⚠️ Breaking changes
- Messages are now translated with [libmultilingual](https://github.com/presentkim-pm/libmultilingual) into each
  player's own language, instead of the server language only. The messages are bundled in `resources/locale/*.ini`, so
  `plugins/DustBin/lang/<lang>/lang.ini` is no longer read (the folder can be deleted).
- The `settings.language` key of `config.yml` is removed and ignored. An existing `config.yml` keeps working as it is;
  `command.name`, `command.aliases` and `permission.main` are unchanged.
- A new install now gets a single English `config.yml` for every server language (it used to be copied in the server
  language).

### ✨ Added
- Every message, the command description and the window title (`dustbin.name`) are sent in the player's language.
- A fizz sound plays to the player when an item is destroyed: when a newer item pushes the older one out and when the
  window closes with items in it. A shift-click burst plays at most one sound per tick.
- When the window closes after items were destroyed, an action bar message tells how many (for example
  "아이템 12개를 버렸습니다").
- `feedback-sound: true` in `config.yml` turns the sound on or off. A missing key counts as `true`.

## 3.2.0 (2026-12-01)

### ✨ Added
- The dustbin window now shows **one slot** at the top, drawn by a bundled resource pack (classic and pocket UI).
  Whatever you put in, by dropping the cursor stack on it or by shift-clicking from your inventory, looks like it went
  into that slot.
- Only the **latest** item is kept: the previous one is destroyed at once. Everything is still destroyed when the window
  is closed.
- Dropping a stack on the slot swaps like in a chest, but the old item does not come back to the cursor, it is
  destroyed. Tapping the slot to take the item out still works, so the last item you threw away can be taken back.

### 🔄 Changes
- The resource pack is now sent to every player and **required** (`setResourcePacksRequired(true)`). Requires
  `presentkim/resourcepack-register`. Without the pack the vanilla 27-cell chest appears, but the items still jump to
  the first slot.

## 3.1.1 (2026-11-27)

### 🐛 Fixed
- A window opened from a command typed in the chat (or while the pause screen is open) is no longer lost: the client rejects it while the chat screen is still closing, and libcontainer 0.2.1 now opens it again about half a second later. Requires libcontainer ^0.2.1.

## 3.1.0 (2026-11-27)

### 🔄 Changes
- The dustbin window is now created with [libcontainer](https://github.com/presentkim-pm/libcontainer) instead of
  InvMenu (the InvMenu requirement and its inline composer package are removed). Behaviour is unchanged: a 27-slot
  chest with every slot free, emptied when closed.

## 3.0.0 (2026-11-27)

The versions for PocketMine-MP API 3 / 4 and for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x
are kept on the `master`, `api-4.0.0` and
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/dustbin/tree/legacy/pmmp-5.44) branches.

### ⚠️ Breaking changes
- Rewritten for [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (BedrockProtocol 64,
  Bedrock `1.26.60`) and **PHP 8.4+**. The old API 3 / 4 plugin does not load any more.
- Distributed as a phar from GitHub Releases instead of Poggit.
- The built-in update checker (`settings.update-check` and its GitHub / URL shortener tasks) is removed. Watch the
  GitHub Releases instead.
- `language.list` is removed: the available languages are the `lang/<lang>/` folders.
- `DustBin::getInstance()` is kept, but the removed API 3 / 4 classes (`DustBinInventory`, `CheckUpdateAsyncTask`,
  `ShortenDownloadURLAsyncTask`) no longer exist.

### 🔄 Changes
- The fake chest is created with [InvMenu](https://github.com/Muqsit/InvMenu) (bundled into the phar and shaded at
  release), because PocketMine-MP 5 has no `CustomInventory` any more.
- The `/dustbin` command is a real `Command` owned by the plugin; its name, aliases and the default of `dustbin.cmd`
  are still read from `config.yml`.
- `composer.json` added (used for development, testing and the release build); `plugin.yml` has `src-namespace-prefix`.
