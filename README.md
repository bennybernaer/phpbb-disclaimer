# Disclaimer

Configurable registration warning for phpBB 4.0. Native panel typography, responsive scrolling and keyboard focus; no core edits. No disclaimer title or message is supplied. Administrators configure their own content in the ACP. English and Dutch administration translations are included.

## Installation / update

Disable Disclaimer first if it is already installed. Extract to `ext/` so `ext/bennybernaer/disclaimer/composer.json` exists. Enable in ACP > Customise > Manage extensions. Existing database settings are reused; no new migration is required. Purge cache. Do not delete extension data during ordinary updates.

## Configuration

ACP > Extensions > Disclaimer > Settings. Edit the single title and message, then submit. The same content is shown in every visitor language. BBCode is rendered with phpBB's native formatter; raw HTML is not supported. The enable setting and height (100–1000 px; default 250) apply globally; the responsive viewport cap remains 42vh. Use Remove or save both fields empty to remove the warning. When upgrading from 1.0.0, the existing default-language entry is used, or the first complete legacy entry if none exists. Legacy entries are left untouched until the administrator saves or clears the global text; back up the database before saving if you need the other translations. The registration language selector is suppressed when only one board language is installed. Deleting extension data removes saved settings.

The warning appears only on the registration agreement, not on COPPA or ordinary terms pages. It does not change consent or force scrolling. The panel is moved before the agreement form with JavaScript; without JavaScript it remains within the agreement panel. Custom styles must preserve the template event and agreement form structure.

## Compatibility

phpBB 4.0, PHP 8.2+. Runtime integration testing on your board is recommended before production deployment.

## License

GPL-2.0-only.
