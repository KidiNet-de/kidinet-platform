<?php

return [
    'name' => 'KidiSocial',
    'description' => 'Connect with other KidiNet users globally. (External discovery enabled)',
    'icon' => 'globe-alt',
    'permissions' => [
        'can_see_global_feed' => true,
        'can_add_external_friends' => true,
        'moderate_messages' => true,
    ],
    'settings' => [
        'anonymous_mode' => false,
        'auto_filter_bad_words' => true,
    ],
];
