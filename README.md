# maca DownList

WordPress plugin for **downloadable file lists** — thumbnails, shortcode, Gutenberg block, grid or list layout.

- **WordPress.org:** [maca-downlist](https://wordpress.org/plugins/maca-downlist/)
- **Website:** [maca.se/maca-downlist](https://maca.se/maca-downlist/)

## Features

- Unlimited lists and files (Media Library)
- Shortcode `[maca_downlist]` and **maca DownList List** block
- Grid or list layout, PDF view + download buttons
- Built-in admin user guide (multiple languages)
- Free on WordPress.org — no license check, no phone-home

**maca DownList Pro** is a separate commercial plugin (not included in this repository).

## Installation

1. Download from [WordPress.org](https://wordpress.org/plugins/maca-downlist/) or clone this repo into `wp-content/plugins/maca-downlist/`
2. Activate under **Plugins**
3. Create lists under **maca DownList → Lists**

See `readme.txt` for full documentation (WordPress.org format).

## Development

Requires PHP 7.4+, WordPress 6.0+.

```powershell
cd path\to\maca-downlist
.\pack-plugin.ps1
```

WordPress.org SVN (maintainers): sibling checkout `..\maca-downlist-svn\`, scripts `publish-org-svn.ps1` / `publish-org-assets.ps1`.

## License

GPL-2.0-or-later — see [readme.txt](readme.txt) and plugin headers.
