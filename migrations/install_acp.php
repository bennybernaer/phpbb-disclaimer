<?php
namespace bennybernaer\disclaimer\migrations;

class install_acp extends \phpbb\db\migration\migration
{
    public function update_data()
    {
        return [
            ['config.add', ['disclaimer_enabled', 1]],
            ['config.add', ['disclaimer_height', 250]],
            ['config_text.add', ['disclaimer_messages', '{}']],
            ['module.add', ['acp', 'ACP_CAT_DOT_MODS', 'ACP_DISCLAIMER']],
            ['module.add', ['acp', 'ACP_DISCLAIMER', [
                'module_basename' => '\\bennybernaer\\disclaimer\\acp\\settings_module',
                'modes' => ['settings'],
            ]]],
        ];
    }
}
