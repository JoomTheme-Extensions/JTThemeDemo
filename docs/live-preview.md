[JT Theme Demo](../README.md) / Live preview

# Choose how visitors preview a demo

| Demo display | Best suited to |
| --- | --- |
| Embedded iframe | Interactive public sites that support sandboxed embedding |
| Screenshot preview | Static presentations or sites that cannot be embedded |
| External link | Sign-in flows, cookie-dependent applications and sites that block framing |

![Preview toolbar above an embedded site](images/frontend/iframe.webp)

Select a device width to inspect the layout. Rotate is available on tablet and phone views. These controls resize the viewport without emulating a physical device. The browser may limit full screen. Use the chevron to hide or restore the toolbar and the X to return to the catalog.

## Iframe permissions

**Restricted** allows scripts and forms. **Standard** also lets links open sandboxed windows. Both keep the frame isolated, which can affect storage and JavaScript modules. Standard does not resolve CORS errors.

With **Options → Catalog → Show screenshot first**, an available image appears before any live frame request. Switching to live loads the site. Switching back unloads it, so unsaved changes inside the frame may be lost. Without a usable image the live frame loads immediately.

[Fix an incomplete preview](troubleshooting.md)
