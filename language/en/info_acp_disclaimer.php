<?php
if (!defined('IN_PHPBB')) { exit; }
$lang = array_merge($lang ?? [], [
    'ACP_DISCLAIMER' => 'Disclaimer',
    'ACP_DISCLAIMER_SETTINGS' => 'Disclaimer settings',
    'ACP_DISCLAIMER_EXPLAIN' => 'Configure the warning shown above the registration terms. No warning is shown until a title and message have been saved for the selected visitor language.',
    'ACP_DISCLAIMER_LANGUAGE' => 'Language',
    'ACP_DISCLAIMER_LOAD' => 'Load language',
    'ACP_DISCLAIMER_ENABLED' => 'Enable disclaimer',
    'ACP_DISCLAIMER_HEIGHT' => 'Maximum content height (px)',
    'ACP_DISCLAIMER_TITLE' => 'Disclaimer title',
    'ACP_DISCLAIMER_BODY' => 'Disclaimer message',
    'ACP_DISCLAIMER_BBCODE' => 'BBCode is supported. Use blank lines to separate paragraphs.',
    'ACP_DISCLAIMER_LANGUAGE_NOTE' => 'Save changes before loading another language. The enable and height settings apply to all languages.',
    'ACP_DISCLAIMER_RESTORE' => 'Clear text for this language',
    'ACP_DISCLAIMER_SAVED' => 'Disclaimer settings saved.',
    'ACP_DISCLAIMER_INVALID_HEIGHT' => 'Enter a height between 100 and 1000 pixels.',
    'ACP_DISCLAIMER_INVALID_TEXT' => 'Enter a title (up to 200 characters) and message (up to 20,000 characters).',
    'ACP_DISCLAIMER_EDIT_LANGUAGE' => 'Editing language',
]);
