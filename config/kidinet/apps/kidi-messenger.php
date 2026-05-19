<?php

return [
    'name' => 'KidiMessenger',
    'description' => 'Internal family-only communication.',
    'icon' => 'chat-bubble-left-right',
    'permissions' => [
        'can_send_messages' => true,
        'can_delete_own_messages' => true,
    ],
    'settings' => [
        'polling_interval' => 10000, // 10 seconds
    ],
];
