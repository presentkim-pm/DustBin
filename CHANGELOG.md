# Changelog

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
