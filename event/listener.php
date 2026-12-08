<?php
namespace bennybernaer\disclaimer\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    public function __construct(
        protected \phpbb\language\language $language,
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
        $messages = json_decode((string) $this->store->get('disclaimer_messages'), true);
        if (!is_array($messages)) {
            return;
        }
        $entry = $messages[$this->language->get_used_language()] ?? null;
        if (!is_array($entry) || !isset($entry['title'], $entry['body']) || !is_string($entry['title']) || !is_string($entry['body']) || trim($entry['title']) === '' || trim($entry['body']) === '') {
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
