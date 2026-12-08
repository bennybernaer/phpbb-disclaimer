<?php
namespace bennybernaer\disclaimer\acp;

class settings_module
{
    public $u_action;
    public $tpl_name;
    public $page_title;

    public function main($id, $mode)
    {
        global $phpbb_container, $config, $db, $request, $template, $auth;
        if (!$auth->acl_get('a_board')) {
            trigger_error('NO_AUTH_OPERATION');
        }
        $language = $phpbb_container->get('language');
        $language->add_lang('info_acp_disclaimer', 'bennybernaer/disclaimer');
        $store = $phpbb_container->get('config_text');
        $messages = json_decode((string) $store->get('disclaimer_messages'), true);
        $messages = is_array($messages) ? $messages : [];
        $this->tpl_name = 'acp_disclaimer';
        $this->page_title = 'ACP_DISCLAIMER_SETTINGS';
        add_form_key('acp_disclaimer');
        $languages = [];
        $result = $db->sql_query('SELECT lang_iso, lang_local_name FROM ' . LANG_TABLE . ' ORDER BY lang_local_name');
        while ($row = $db->sql_fetchrow($result)) {
            $languages[$row['lang_iso']] = $row['lang_local_name'];
        }
        $db->sql_freeresult($result);
        $iso = $request->variable('disclaimer_lang', (string) $config['default_lang']);
        if (!isset($languages[$iso])) {
            $iso = (string) array_key_first($languages);
        }
        if ($request->is_set_post('submit') || $request->is_set_post('restore')) {
            if (!check_form_key('acp_disclaimer')) {
                trigger_error('FORM_INVALID' . adm_back_link($this->u_action), E_USER_WARNING);
            }
            $height = $request->variable('height', 250);
            if ($height < 100 || $height > 1000) {
                trigger_error($language->lang('ACP_DISCLAIMER_INVALID_HEIGHT') . adm_back_link($this->u_action), E_USER_WARNING);
            }
            if ($request->is_set_post('restore')) {
                unset($messages[$iso]);
            } else {
                $title = trim(htmlspecialchars_decode($request->variable('title', '', true), ENT_QUOTES));
                $body = trim(htmlspecialchars_decode($request->variable('body', '', true), ENT_QUOTES));
                if (($title === '') !== ($body === '') || mb_strlen($title) > 200 || mb_strlen($body) > 20000) {
                    trigger_error($language->lang('ACP_DISCLAIMER_INVALID_TEXT') . adm_back_link($this->u_action), E_USER_WARNING);
                }
                if ($title === '' && $body === '') {
                    unset($messages[$iso]);
                } else {
                    $messages[$iso] = ['title' => $title, 'body' => $body];
                }
            }
            $store->set('disclaimer_messages', json_encode($messages, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            $config->set('disclaimer_enabled', (int) (bool) $request->variable('enabled', 0));
            $config->set('disclaimer_height', $height);
            trigger_error($language->lang('ACP_DISCLAIMER_SAVED') . adm_back_link($this->u_action . '&amp;disclaimer_lang=' . rawurlencode($iso)));
        }
        $entry = $messages[$iso] ?? [];
        $entry = is_array($entry) ? $entry : [];
        foreach ($languages as $code => $name) {
            $template->assign_block_vars('languages', ['ISO' => $code, 'NAME' => $name, 'S_SELECTED' => $code === $iso]);
        }
        $template->assign_vars([
            'U_ACTION' => $this->u_action,
            'DISCLAIMER_LANG' => $iso,
            'DISCLAIMER_ENABLED' => (bool) $config['disclaimer_enabled'],
            'DISCLAIMER_HEIGHT' => (int) $config['disclaimer_height'],
            'DISCLAIMER_TITLE_EDIT' => (string) ($entry['title'] ?? ''),
            'DISCLAIMER_BODY_EDIT' => (string) ($entry['body'] ?? ''),
        ]);
    }
}
