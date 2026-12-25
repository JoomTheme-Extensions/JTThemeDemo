[JT Theme Demo](../README.md) / Troubleshooting

# Troubleshooting

## Scripts fail with origin null

The sandbox gives the embedded document an opaque origin. Even a module on the same host can require a CORS response header. A successful HTTP status alone does not mean the browser executed the script.

Use **Open demo** to compare the original page. If you manage the demo server, inspect the failed module requests in Network. For intentionally public, non-credentialed static JavaScript files, a server administrator can return `Access-Control-Allow-Origin: *` on those specific files. Check imported modules as well. Keep this rule away from private resources, APIs and authenticated pages. Clear CDN caches and retest.

If you cannot change the demo server, select **External link** or **Screenshot preview**. Showing a screenshot first delays the live request and leaves the underlying CORS policy unchanged.

## The frame is blank

Check the demo site's Content-Security-Policy frame-ancestors and X-Frame-Options headers. An HTTPS catalog may also block an HTTP demo. Use an HTTPS URL and an approved embedding policy or choose external mode.

## A card or cover is missing

Check publication, access levels, parent categories and active filters. Use **Scan local demo media** on the dashboard to find missing local files. The scan checks up to 2,000 records and does not contact remote sites.

## Reporting a problem

[Open an issue](https://github.com/JoomTheme-Extensions/JTThemeDemo/issues) with Joomla, PHP and browser versions, display mode and reproduction steps. Remove credentials, tokens and private URLs from screenshots.
