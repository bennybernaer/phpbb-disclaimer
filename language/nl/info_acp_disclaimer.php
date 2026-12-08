<?php
if (!defined('IN_PHPBB')) { exit; }
$lang = array_merge($lang ?? [], [
    'ACP_DISCLAIMER' => 'Disclaimer',
    'ACP_DISCLAIMER_SETTINGS' => 'Disclaimer-instellingen',
    'ACP_DISCLAIMER_EXPLAIN' => 'Configureer de waarschuwing boven de registratievoorwaarden. Er wordt pas een waarschuwing getoond wanneer een titel en tekst zijn opgeslagen voor de taal van de bezoeker.',
    'ACP_DISCLAIMER_LANGUAGE' => 'Taal',
    'ACP_DISCLAIMER_LOAD' => 'Taal laden',
    'ACP_DISCLAIMER_ENABLED' => 'Disclaimer inschakelen',
    'ACP_DISCLAIMER_HEIGHT' => 'Maximale teksthoogte (px)',
    'ACP_DISCLAIMER_TITLE' => 'Titel van de disclaimer',
    'ACP_DISCLAIMER_BODY' => 'Disclaimertekst',
    'ACP_DISCLAIMER_BBCODE' => 'BBCode wordt ondersteund. Gebruik lege regels tussen alinea’s.',
    'ACP_DISCLAIMER_LANGUAGE_NOTE' => 'Sla wijzigingen op voordat je een andere taal laadt. De schakelaar en hoogte gelden voor alle talen.',
    'ACP_DISCLAIMER_RESTORE' => 'Tekst voor deze taal wissen',
    'ACP_DISCLAIMER_SAVED' => 'Disclaimer-instellingen opgeslagen.',
    'ACP_DISCLAIMER_INVALID_HEIGHT' => 'Voer een hoogte tussen 100 en 1000 pixels in.',
    'ACP_DISCLAIMER_INVALID_TEXT' => 'Voer een titel (maximaal 200 tekens) en tekst (maximaal 20.000 tekens) in.',
    'ACP_DISCLAIMER_EDIT_LANGUAGE' => 'Taal die je bewerkt',
]);
