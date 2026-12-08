<?php
namespace bennybernaer\disclaimer\acp;

class settings_info
{
    public function module()
    {
        return [
            'filename' => '\\bennybernaer\\disclaimer\\acp\\settings_module',
            'title' => 'ACP_DISCLAIMER',
            'modes' => [
                'settings' => ['title' => 'ACP_DISCLAIMER_SETTINGS', 'auth' => 'ext_bennybernaer/disclaimer && acl_a_board', 'cat' => ['ACP_DISCLAIMER']],
            ],
        ];
    }
}
