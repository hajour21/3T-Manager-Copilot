<?php

return [
    'api_version' => 'v1',
    'auth_enabled' => (bool) env('AUTH_ENABLED', false),
    'sql_statement_timeout_ms' => (int) env('SQL_STATEMENT_TIMEOUT_MS', 30000),
    'sql_lock_timeout_ms' => (int) env('SQL_LOCK_TIMEOUT_MS', 5000),
    'sql_max_rows' => (int) env('SQL_MAX_ROWS', 10000),
    'sql_max_parameters' => (int) env('SQL_MAX_PARAMETERS', 50),
    'sql_max_groupings' => (int) env('SQL_MAX_GROUPINGS', 5),
    'sql_max_page_size' => (int) env('SQL_MAX_PAGE_SIZE', 100),
    'sql_max_query_duration_ms' => (int) env('SQL_MAX_QUERY_DURATION_MS', 30000),
    'max_payload_bytes' => (int) env('MAX_PAYLOAD_BYTES', 1048576),
    'cors_allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('CORS_ALLOWED_ORIGINS', 'http://localhost:5173')),
    ))),
    'ai' => [
        'url' => env('AI_SERVICE_URL'),
        'token' => env('AI_SERVICE_TOKEN'),
        'timeout' => (int) env('AI_SERVICE_TIMEOUT', 10),
        'max_context_messages' => (int) env('AI_MAX_CONTEXT_MESSAGES', 20),
    ],
    'powerbi' => [
        'enabled' => (bool) env('POWERBI_ENABLED', false),
        'tenant_id' => env('POWERBI_TENANT_ID'),
        'client_id' => env('POWERBI_CLIENT_ID'),
        'client_secret' => env('POWERBI_CLIENT_SECRET'),
        'workspace_id' => env('POWERBI_WORKSPACE_ID'),
    ],
];
