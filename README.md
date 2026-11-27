# OpenMU Classic

*[Polski](README.pl.md)*

A WordPress theme for [OpenMU](https://github.com/MUnique/OpenMU) game servers: the classic MU Online
server portal, dressed in the real Season 6 game interface.

![Front page](docs/screenshots/home.webp)

## What it is

- **The game's own interface.** Every panel is the Season 6 character window (frame, title bar,
  stone), buttons are the game's stone buttons, fields have the thin silver frame of the game's
  tables, the mouse pointer is the game's sword. All of it are the client's textures, drawn at the
  client's pixel size from twice-as-large images, so they stay sharp on high-density screens.
- **Login screen header** with the MU logo, the site title and tagline, and buttons to the Download
  and Account pages; inner pages get a slim version of it.
- **[Notice]**: the titles of the latest news run under the header as the game's yellow system
  message, one at a time (all listed without JavaScript).
- **Server orbs**: the players in game fill the red health orb, the blue mana orb shows that the
  server is online, as in the HUD.
- **Account window** in the sidebar: Log in and Register for visitors; a logged-in player sees
  their login name and characters (each opens its view on the Account page) and can log out there.
- **Commands page** with the chat commands every player of an OpenMU server can use, grouped like
  the game's windows, and the client's hotkeys.
- **Three columns** on the front page: account and server | news | top players and next events,
  then the seven classes with their renders from the client. Inner pages keep the left sidebar;
  Ranking, Armory, Events and Mini games use a wide window.
- **Armory like the inventory.** The theme ships the client files the OpenMU WP Connect plugin
  uses: the inventory textures, a render per class and the client's item data, so characters show
  in the game's windows with full item tooltips.
- **Complete for the block editor.** Every block of the editor is styled (checked by an automated
  catalog of all blocks), the editor looks like the site, and the game look is available as block
  styles and patterns.

| Armory | A page |
|---|---|
| ![Armory with an item tooltip](docs/screenshots/armory.webp) | ![Events page](docs/screenshots/page.webp) |
| **Phone** | **Phone menu** |
| ![Phone](docs/screenshots/phone.webp) | ![Phone menu](docs/screenshots/phone-menu.webp) |

## Requirements

- WordPress 6.6 or newer (block theme), PHP 8.1 or newer.
- The [OpenMU WP Connect](https://github.com/nolt/openmu-wp-connect) plugin for live data (server
  status, ranking, armory, events, mini games, account). Without it the theme works; the orbs show a
  hint to people who can edit the site, visitors see nothing in their place.

## Installation

1. Download `openmu-classic-<version>.zip` from [Releases](../../releases) and upload it under
   *Appearance > Themes > Add New Theme > Upload Theme*, or copy this repository to
   `wp-content/themes/openmu-classic`.
2. Activate it. On the first activation the theme creates the pages of the portal (Home, News,
   Download, Ranking, Events, Armory, Mini games, Commands, Account) in the site language and sets
   Home as the front page and News as the posts page, unless you have chosen your own front page.
3. Put the real download links into the Download page, and your server's rates into the *Server*
   window of the left sidebar (*Appearance > Editor > Patterns > Left sidebar*).
4. Optional: the red orb counts players against a capacity of 500; change `capacity` of the
   *Classic: server orbs* block in the sidebar to your server's limit.

The header menu lists the published pages in their order until you build a menu in the Site Editor.
The *Register* button in the sidebar appears only when the account block on the Account page allows
registration. A *Site Icon* set in WordPress replaces the theme's default icon.

## Game client files

`assets/ui/`, `assets/img/` and `openmu-client/` are files of the MU Online client (Season 6
`Data/Interface` textures, the login screen art, class renders and item data) - the same files the
open-source MuMain client distributes. They belong to Webzen and are not covered by the GPL.

The theme hands `openmu-client/` to OpenMU WP Connect through its `openmu_wp_connect_client_assets`
filter. If you have your own files in the plugin's folder
(`wp-content/uploads/openmu-wp-connect-client/`), those win.

## Blocks, styles and patterns

| What | Where |
|---|---|
| Game window, Inset, Item tooltip, Numbered steps | Group block > Styles |
| Gold | Button block > Styles |
| Ornament | Separator block > Styles |
| Notice | Paragraph block > Styles |
| Jewels | List block > Styles |
| Framed | Image block > Styles |
| Game table | Table block > Styles |
| Game window, Item tooltip, Notice, Classes window, Download options | Patterns > MU Online |
| Login screen header, notice line, server orbs, class roster, account window | blocks in the *Theme* category |

The palette has the game's text colours (Excellent green, Option blue, Notice yellow, Requirement
red ...) for item descriptions.

## Translations

English and Polish (`languages/pl_PL.po`). Names of classes, items, maps and events stay in English
in every language, as in the game client.

## License

The theme's code: GPL-2.0-or-later, see [LICENSE](LICENSE). Fonts: Cinzel and Noto Sans, SIL Open
Font License 1.1. Game graphics: Webzen (see above). MU Online is a trademark of Webzen; this
project is not affiliated with Webzen.
