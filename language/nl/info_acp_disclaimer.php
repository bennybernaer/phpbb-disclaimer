<?php
if (!defined('IN_PHPBB')) { exit; }
$lang = array_merge($lang ?? [], [
    'ACP_DISCLAIMER' => 'Disclaimer',
    'ACP_DISCLAIMER_SETTINGS' => 'Instellingen',
    'ACP_DISCLAIMER_EXPLAIN' => 'Configureer de waarschuwing boven de registratievoorwaarden. Dezelfde waarschuwing wordt in elke bezoekerstaal getoond zodra een titel en tekst zijn opgeslagen.',
    'ACP_DISCLAIMER_ENABLED' => 'Disclaimer inschakelen',
    'ACP_DISCLAIMER_HEIGHT' => 'Maximale teksthoogte (px)',
    'ACP_DISCLAIMER_TITLE' => 'Titel van de disclaimer',
    'ACP_DISCLAIMER_BODY' => 'Disclaimertekst',
    'ACP_DISCLAIMER_BBCODE' => 'BBCode wordt ondersteund. Gebruik lege regels tussen alinea’s.',
    'ACP_DISCLAIMER_RESTORE' => 'Verwijderen',
    'ACP_DISCLAIMER_SAVED' => 'Disclaimer-instellingen opgeslagen.',
    'ACP_DISCLAIMER_INVALID_HEIGHT' => 'Voer een hoogte tussen 100 en 1000 pixels in.',
    'ACP_DISCLAIMER_INVALID_TEXT' => 'Voer een titel (maximaal 200 tekens) en tekst (maximaal 20.000 tekens) in.',
]);
