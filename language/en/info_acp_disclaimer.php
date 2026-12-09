<?php
if (!defined('IN_PHPBB')) { exit; }
$lang = array_merge($lang ?? [], [
    'ACP_DISCLAIMER' => 'Disclaimer',
    'ACP_DISCLAIMER_SETTINGS' => 'Settings',
    'ACP_DISCLAIMER_EXPLAIN' => 'Configure the warning shown above the registration terms. The same warning is shown in every visitor language once a title and message have been saved.',
    'ACP_DISCLAIMER_ENABLED' => 'Enable disclaimer',
    'ACP_DISCLAIMER_HEIGHT' => 'Maximum content height (px)',
    'ACP_DISCLAIMER_TITLE' => 'Disclaimer title',
    'ACP_DISCLAIMER_BODY' => 'Disclaimer message',
    'ACP_DISCLAIMER_BBCODE' => 'BBCode is supported. Use blank lines to separate paragraphs.',
    'ACP_DISCLAIMER_RESTORE' => 'Remove',
    'ACP_DISCLAIMER_SAVED' => 'Disclaimer settings saved.',
    'ACP_DISCLAIMER_INVALID_HEIGHT' => 'Enter a height between 100 and 1000 pixels.',
    'ACP_DISCLAIMER_INVALID_TEXT' => 'Enter a title (up to 200 characters) and message (up to 20,000 characters).',
]);
