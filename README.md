![JT Theme Demo](docs/images/jt-theme-demo.svg)

# JT Theme Demo

[![Release](https://img.shields.io/github/v/release/JoomTheme-Extensions/JTThemeDemo?color=3151a3)](https://github.com/JoomTheme-Extensions/JTThemeDemo/releases/latest)
![Joomla](https://img.shields.io/badge/Joomla-6.2.2%2B-2852a0)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-6552af)
[![License](https://img.shields.io/badge/GPL-2.0%20or%20later-087b68)](LICENSE.txt)

Publish a searchable template catalog on your Joomla site. Visitors can browse screenshots, try a live demo at different screen widths and return to the same catalog card. Free and open source, with English and Turkish interfaces.

**[Download v1.0.0](https://github.com/JoomTheme-Extensions/JTThemeDemo/releases/download/v1.0.0/com_jtdemomanager-1.0.0.zip)** · [Setup guide](docs/installation.md) · [Preview options](docs/live-preview.md) · [Report an issue](https://github.com/JoomTheme-Extensions/JTThemeDemo/issues)

| [Browse the catalog](docs/configuration.md) | [Inspect a template](docs/configuration.md#product-details) |
| --- | --- |
| [![Catalog with search, categories and a Free badge](docs/images/frontend/catalog.webp)](docs/images/frontend/catalog.webp) | [![Details with screenshot gallery and compatibility information](docs/images/frontend/details.webp)](docs/images/frontend/details.webp) |

## Live preview

Switch between desktop, tablet and phone widths. Rotate the viewport, enter full screen or hide the toolbar. For sites that block embedding, publish a screenshot or link directly to the demo.

[![Live preview with device controls, screenshot switch and purchase link](docs/images/frontend/iframe.webp)](docs/live-preview.md)

## Installation

Requires Joomla 6.2.2 or later in the 6.x series and PHP 8.3 or later.

1. Upload **com_jtdemomanager-1.0.0.zip** under **System → Install → Extensions**. GitHub's automatic source archives are for development.
2. Go to **Components → JT Theme Demo → New Demo** from the dashboard. Enter a title and demo URL, select a preview mode and publish.
3. Create a menu item using **JT Theme Demo → Demo catalog**. Open the menu link as a guest.

**Upgrading?** Back up your site and install over the existing component. Uninstalling deletes demo records.

## Documentation

- [Installation, upgrades and the dashboard](docs/installation.md)
- [Edit a demo, manage images and configure the catalog](docs/configuration.md)
- [Choose a preview mode and iframe permissions](docs/live-preview.md)
- [Troubleshoot missing scripts, CORS and blank previews](docs/troubleshooting.md)
- [Frequently asked questions](docs/faq.md)

## Development

Run `python3 scripts/build.py` from the project root to create the Joomla ZIP and checksum under `packages/`. Verify with `python3 tests/package.py`, `php tests/services.php`, `php tests/authorization.php`, `python3 tests/order.py php` and `node tests/preview-unit.cjs`.

[GPL-2.0-or-later](LICENSE.txt) · [JoomTheme Extensions](https://github.com/JoomTheme-Extensions)
