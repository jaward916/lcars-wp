# Johnny LCARS WordPress Theme

Source repository for the **Johnny LCARS** WordPress theme built for `https://johnnyward.me.uk/newblog/`.

The theme lives in `johnny-lcars/` and is designed as a classic WordPress theme with no build step. It includes responsive LCARS-inspired styling, menus, widgets, archive/search templates, comments, featured images, and mobile navigation.

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer

The theme is tested with WordPress 6.6. It loads the `Antonio` and `Share Tech Mono` fonts from Google Fonts, so an internet connection is needed to load those fonts.

## Theme Structure

- `style.css` - WordPress theme header and stylesheet registration entry point
- `assets/css/lcars.css` - LCARS layouts and responsive theme styles
- `assets/js/interface.js` - mobile navigation and interface behavior
- `template-parts/` - reusable content, search, page, and empty-state templates
- `functions.php` - theme setup, menus, widgets, assets, and template helpers
- `screenshot.png` - WordPress theme screenshot

## Install

1. Copy `johnny-lcars/` into the WordPress site's `wp-content/themes/` directory.
2. In WordPress Admin, open Appearance > Themes.
3. Activate **Johnny LCARS**.
4. Assign menus to **Primary Command Menu** and optionally **Footer Utility Menu**.
5. Add widgets to **Sidebar Panels** if required.

The theme also supports custom logos, wide alignment blocks, responsive embeds, threaded comments, and automatic feed links.

## Packaging

Create a distributable zip from the project root:

```powershell
Compress-Archive -Path .\johnny-lcars -DestinationPath .\johnny-lcars.zip -Force
```
