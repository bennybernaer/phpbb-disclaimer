<?php
namespace bennybernaer\disclaimer\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    public function __construct(
        protected \phpbb\config\config $config,
        protected \phpbb\config\db_text $store,
        protected \phpbb\template\template $template,
        protected \phpbb\textformatter\parser_interface $parser,
        protected \phpbb\textformatter\renderer_interface $renderer
    ) {}

    public static function getSubscribedEvents(): array
    {
        return ['core.ucp_register_agreement_modify_template_data' => 'load_disclaimer'];
    }

    public function load_disclaimer($event): void
    {
        if (empty($this->config['disclaimer_enabled'])) {
            return;
        }
        // The native template expects LANG_OPTIONS to be false when no choice exists.
        $vars = $event['template_vars'];
        if (!empty($vars['S_REGISTRATION']) && empty($vars['S_SHOW_COPPA']) && count($event['lang_row']) <= 1) {
            $vars['LANG_OPTIONS'] = false;
            $event['template_vars'] = $vars;
        }
        $entry = \bennybernaer\disclaimer\content::read((string) $this->store->get('disclaimer_messages'), (string) $this->config['default_lang']);
        if (!$entry) {
            return;
        }
        $height = max(100, min(1000, (int) ($this->config['disclaimer_height'] ?? 250)));
        $this->template->assign_vars([
            'S_DISCLAIMER_ENABLED' => true,
            'DISCLAIMER_HEIGHT' => $height,
            'DISCLAIMER_CUSTOM_TITLE' => $entry['title'],
            'DISCLAIMER_CUSTOM_BODY' => $this->renderer->render($this->parser->parse($entry['body'])),
        ]);
    }
}
