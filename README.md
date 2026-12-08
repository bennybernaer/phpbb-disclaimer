# Disclaimer

Configurable, multilingual registration warning for phpBB 4.0. Native panel typography, responsive scrolling and keyboard focus; no core edits. No disclaimer title or message is supplied. Administrators configure their own content in the ACP. English and Dutch administration translations are included.

## Installation / replacing the preview build

Disable Disclaimer first if it is already installed. Extract to `ext/` so `ext/bennybernaer/disclaimer/composer.json` exists. Enable in ACP > Customise > Manage extensions. Enabling runs the new migration even if replacing the earlier 1.0.0 preview. Purge cache. Do not delete extension data during ordinary updates.

## Configuration

ACP > Extensions > Disclaimer > Disclaimer settings. Select and load an installed language, edit its title and message, then submit. Save before switching languages. BBCode is rendered with phpBB's native formatter; raw HTML is not supported. The enable setting and height (100–1000 px; default 250) apply globally; the responsive viewport cap remains 42vh. Clear text for this language removes the selected language entry. Saving both fields empty also clears the entry. Languages without a configured title and message show no disclaimer. Existing saved entries are preserved when updating. Deleting extension data removes saved settings.

The warning appears only on the registration agreement, not on COPPA or ordinary terms pages. It does not change consent or force scrolling. The panel is moved before the agreement form with JavaScript; without JavaScript it remains within the agreement panel. Custom styles must preserve the template event and agreement form structure.

## Compatibility

phpBB 4.0, PHP 8.2+. Runtime integration testing on your board is recommended before production deployment.

## License

GPL-2.0-only.
