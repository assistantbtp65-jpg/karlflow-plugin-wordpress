# Karlflow Widget WordPress Plugin

Source repository for the Karlflow WordPress plugin.

The plugin injects the Karlflow widget on public WordPress pages. It does not require an artisan token inside WordPress: Karlflow resolves the account from the authorized website domain.

## Plugin Files

- `karlflow-widget.php`: main WordPress plugin file.
- `readme.txt`: WordPress.org plugin directory readme.
- `uninstall.php`: uninstall guard.

## Default Origin

The widget is loaded from:

```txt
https://www.karlflow.fr/widget/chatbot.js
```

Do not use `https://app.karlflow.fr` for the public WordPress plugin.

## Local Verification

```powershell
.\scripts\verify-plugin.ps1
```

The verifier checks plugin metadata, the default Karlflow origin, and the WordPress.org readme service disclosure.

## Build ZIP

```powershell
.\scripts\build-zip.ps1
```

This creates:

```txt
dist\karlflow widget.zip
```

The archive contains a single installable folder:

```txt
karlflow-widget/
```

Upload that ZIP from the WordPress admin plugin installer, or use it as the source for WordPress.org release packaging.

## Release Checklist

1. Update the plugin version in `karlflow-widget.php`.
2. Update `Stable tag` and `Changelog` in `readme.txt`.
3. Run `.\scripts\verify-plugin.ps1`.
4. Run `.\scripts\build-zip.ps1`.
5. Tag the release, for example `v0.3.1`.
6. Publish the ZIP through the chosen WordPress.org/SVN release flow.
