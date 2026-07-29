# Johnny Blog LCARS Theme

Source repository for the **Johnny LCARS** WordPress theme built for `https://johnnyward.me.uk/newblog/`.

The theme lives in `johnny-lcars/` and is designed as a classic WordPress theme with no build step. It includes responsive LCARS-inspired styling, menus, widgets, archive/search templates, comments, featured images, and mobile navigation.

## Install

1. Copy `johnny-lcars/` into the WordPress site's `wp-content/themes/` directory.
2. In WordPress Admin, open Appearance > Themes.
3. Activate **Johnny LCARS**.
4. Assign menus to **Primary Command Menu** and optionally **Footer Utility Menu**.
5. Add widgets to **Sidebar Panels** if required.

## Packaging

Create a distributable zip from the project root:

```powershell
Compress-Archive -Path .\johnny-lcars -DestinationPath .\johnny-lcars.zip -Force
```
