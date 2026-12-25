[JT Theme Demo](../README.md) / Installation

# Publish your first demo

Use Joomla 6.2.2 or later in the 6.x series with PHP 8.3 or later. Back up the site before upgrading.

1. Download the component ZIP from [release assets](https://github.com/JoomTheme-Extensions/JTThemeDemo/releases/latest). Its name starts with `com_jtdemomanager-`.
2. In Joomla Administrator, choose **System → Install → Extensions → Upload Package File** and select the ZIP.
3. Open **Components → JT Theme Demo → Dashboard**. Zero counts are normal on a new site.

![Dashboard before the first demo is added](images/administrator/dashboard.webp)

4. Choose **Manage Categories** if you want to group templates. Otherwise keep **Uncategorised**.
5. Choose **New Demo** and follow the [form guide](configuration.md). Set **Status** to **Published** and **Access** to **Public** for a public catalog.
6. Under **Menus**, add a menu item to a published menu. Select **JT Theme Demo → Demo catalog**, enter a title and save.
7. Visit the menu as a guest. Check the details page and open the preview.

## Updates

Upload a newer package over the existing installation or use Joomla's extension updater. The component ID remains `com_jtdemomanager`. If an older installation still uses the previous repository, install the new ZIP manually and check **System → Update Sites** for the [current feed](../updates/update.xml).

**Uninstalling removes the demo table.** Keep a database backup and a copy of local images before removing the component.
