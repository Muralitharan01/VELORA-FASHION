<?php

return [
    'auth_key' => env('MSG91_AUTH_KEY'),
    'template_id' => env('MSG91_TEMPLATE_ID'),
    'sender_id' => env('MSG91_SENDER_ID', 'VELORA'),
    'base_url' => 'https://control.msg91.com/api/v5',
];