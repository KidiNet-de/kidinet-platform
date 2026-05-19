<?php

return [
    'name' => 'KidiBrowser',
    'description' => 'Zero-Trust web browsing for kids.',
    'icon' => 'globe-alt',
    'permissions' => [
        'can_suggest_domains' => true,
    ],
    'settings' => [
        'proxy_enabled' => true,
        'safe_search' => 'strict',
    ],
];
