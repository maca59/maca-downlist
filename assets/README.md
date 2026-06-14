# WordPress.org — assets (SVN)

These files are **not** in the plugin zip (`trunk/`). Upload them to the **SVN `assets/` folder** at the repository root:

`https://plugins.svn.wordpress.org/maca-downlist/assets/`

Reference: [Plugin Assets](https://developer.wordpress.org/plugins/wordpress-org/plugin-assets/)

## Filenames

**Screenshots:** `screenshot-1.png` … `screenshot-5.png` (eller `.jpg`)

**Ikon / banner** — lokalt namn spelar mindre roll; `publish-org-svn.ps1` mappar till SVN-namn:

| SVN (det WordPress.org vill ha) | Lokalt namn som funkar |
|--------------------------------|-------------------------|
| `icon-256x256.png` | `DownList-ikon_256.png`, `icon-256x256.png`, `icon_256x256.png`, `icon.png` |
| `icon-128x128.png` | `DownList-ikon_128.png`, `icon-128x128.png`, `icon_128x128.png` (annars kopieras från 256) |
| `banner-772x250.png` | `banner-772x250.png`, `banner_.png`, `banner.png` |
| `banner-1544x500.png` | valfritt HiDPI-banner |

## Match readme.txt captions

Order must match `== Screenshots ==` in `readme.txt`:

1. File list on the front end (list layout)
2. Edit file screen in wp-admin (Media Library file and thumbnail)
3. maca DownList Settings (default layout and optional front-end credit)
4. maca DownList Lists page with shortcode copy field
5. maca DownList guide page

**Important:** Screenshots must reflect the **free** .org plugin — no Pro license UI, download log, or old SmartFiles branding.

## Publish

**Full release (trunk + tag + assets):**

```powershell
cd C:\Users\maca5\appar\WP-Plugin\maca-downlist
.\publish-org-svn.ps1 -Checkout
svn ci -m "Release 1.6.4" --username macas
```

**Only replace screenshots / assets (no plugin version change):**

```powershell
.\publish-org-assets.ps1 -Screenshots 3,4,5
cd ..\maca-downlist-svn
svn ci -m "Update screenshots 3-5" --username macas
```

All assets: `.\publish-org-assets.ps1 -All`
