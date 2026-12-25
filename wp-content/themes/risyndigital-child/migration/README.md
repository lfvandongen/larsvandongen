# Migration

Couplings between the old larsvandongen.com data, the gallery plugin and the parent theme. Loaded by `functions.php`.

- `theme.php`: colors (added once), no WordPress block styles, mobile menu setting, required plugins, editor styles, faster first gallery images.

Colors: Theme Settings > Colors. Mobile menu: Sections > Header > Mobile Menu (off, as on the old site).

## Go live

1. Make a full backup (files and database) and test on staging first.
2. Upload the parent `risyndigital` (2.16.2) and replace the folder `risyndigital-child` at the same moment.
3. Do not change the plugin `risyndigital-gallery`.
4. Save Settings > Permalinks once and purge LiteSpeed Cache.
5. Check a gallery, a download, a test order (Mollie), the contact form and the mail.
6. WP-SCSS is no longer used and can be deactivated.
