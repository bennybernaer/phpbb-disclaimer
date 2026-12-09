# Changelog

## 1.0.2 - 2026-12-09
- Fix HTML validation by removing aria-labelledby from the generic outer disclaimer panel.
- Preserve the labelled, keyboard-accessible scroll region.

## 1.0.1 - 2026-12-09
- Replace per-language disclaimer settings with one global title and message.
- Reuse the default-language legacy text, falling back to the first complete entry.
- Hide the native registration language selector when only one language is installed.
- Retain English and Dutch ACP translations, BBCode and existing visibility and height settings.
- Simplify ACP menu and clear-text button labels to Settings and Remove (Instellingen and Verwijderen).

## 1.0.0 - 2026-12-08
- Initial public release for phpBB 4.0.
- Standalone warning above the registration agreement with inline fallback without JavaScript.
- Native panel typography and theme colours, responsive keyboard-accessible scrolling.
- ACP settings for visibility, maximum height and per-language title and message.
- Native BBCode rendering for administrator-defined messages; English and Dutch ACP translations.
- Clear text per language; no prefilled disclaimer content; database-backed settings and reversible migration.
- No core edits.
