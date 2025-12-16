<?php

return [
    'tenant_id' => env('GRAPH_TENANT_ID', ''),
    'client_id' => env('GRAPH_CLIENT_ID', ''),
    'client_secret' => env('GRAPH_CLIENT_SECRET', ''),
    'default_mailbox_upn' => env('GRAPH_MAILBOX_UPN', ''),

    // Optional HTTP timeout (seconds)
    'http_timeout' => env('GRAPH_HTTP_TIMEOUT', 20),
];
