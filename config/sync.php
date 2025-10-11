<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Sync API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for API-based data synchronization between HO and Sites
    |
    */

    // HO Server Configuration
    'ho_api_url' => env('HO_API_URL', 'https://ho.wms.com'),
    'api_token' => env('SYNC_API_TOKEN'),
    'site_id' => env('SITE_ID', 'default'),

    // API Request Configuration
    'timeout' => env('SYNC_TIMEOUT', 30),
    'retry_attempts' => env('SYNC_RETRY_ATTEMPTS', 3),
    'retry_delay' => env('SYNC_RETRY_DELAY', 5),
    'rate_limit' => env('SYNC_RATE_LIMIT', 60),
    'verify_ssl' => env('SYNC_VERIFY_SSL', false), // Set to false for development

    // Sync Configuration
    'batch_size' => env('SYNC_BATCH_SIZE', 100),
    'max_records_per_sync' => env('SYNC_MAX_RECORDS', 1000),
    'sync_interval' => env('SYNC_INTERVAL', 3600), // 1 hour in seconds

    // Master Data Sync Configuration
    'master_data' => [
        'enabled' => env('SYNC_MASTER_DATA_ENABLED', true),
        'sync_interval' => env('SYNC_MASTER_DATA_INTERVAL', 86400), // 24 hours
        'max_age_days' => env('SYNC_MASTER_DATA_MAX_AGE', 30),
        'entities' => [
            'lokasi' => [
                'enabled' => true,
                'priority' => 1
            ],
            'spareparts' => [
                'enabled' => true,
                'priority' => 2
            ],
            'suppliers' => [
                'enabled' => true,
                'priority' => 3
            ],
            'users' => [
                'enabled' => true,
                'priority' => 4
            ]
        ]
    ],

    // Transaction Sync Configuration
    'transactions' => [
        'enabled' => env('SYNC_TRANSACTIONS_ENABLED', true),
        'sync_interval' => env('SYNC_TRANSACTIONS_INTERVAL', 3600), // 1 hour
        'max_age_days' => env('SYNC_TRANSACTIONS_MAX_AGE', 7),
        'entities' => [
            'order_lists' => [
                'enabled' => true,
                'priority' => 1
            ],
            'purchase_orders' => [
                'enabled' => true,
                'priority' => 2
            ],
            'delivery_orders' => [
                'enabled' => true,
                'priority' => 3
            ],
            'stock_opnames' => [
                'enabled' => true,
                'priority' => 4
            ]
        ]
    ],

    // Inventory Sync Configuration
    'inventory' => [
        'enabled' => env('SYNC_INVENTORY_ENABLED', true),
        'sync_interval' => env('SYNC_INVENTORY_INTERVAL', 1800), // 30 minutes
        'max_age_days' => env('SYNC_INVENTORY_MAX_AGE', 1),
        'conflict_resolution' => 'ho_wins' // ho_wins, site_wins, last_modified
    ],

    // Error Handling Configuration
    'error_handling' => [
        'max_retries' => env('SYNC_MAX_RETRIES', 3),
        'retry_delay' => env('SYNC_RETRY_DELAY', 5),
        'exponential_backoff' => env('SYNC_EXPONENTIAL_BACKOFF', true),
        'max_backoff_delay' => env('SYNC_MAX_BACKOFF_DELAY', 300), // 5 minutes
        'circuit_breaker_threshold' => env('SYNC_CIRCUIT_BREAKER_THRESHOLD', 5),
        'circuit_breaker_timeout' => env('SYNC_CIRCUIT_BREAKER_TIMEOUT', 600) // 10 minutes
    ],

    // Logging Configuration
    'logging' => [
        'enabled' => env('SYNC_LOGGING_ENABLED', true),
        'log_level' => env('SYNC_LOG_LEVEL', 'info'),
        'log_requests' => env('SYNC_LOG_REQUESTS', true),
        'log_responses' => env('SYNC_LOG_RESPONSES', true),
        'log_errors' => env('SYNC_LOG_ERRORS', true),
        'log_performance' => env('SYNC_LOG_PERFORMANCE', true),
        'max_log_entries' => env('SYNC_MAX_LOG_ENTRIES', 10000)
    ],

    // Monitoring Configuration
    'monitoring' => [
        'enabled' => env('SYNC_MONITORING_ENABLED', true),
        'health_check_interval' => env('SYNC_HEALTH_CHECK_INTERVAL', 300), // 5 minutes
        'performance_threshold' => env('SYNC_PERFORMANCE_THRESHOLD', 5000), // 5 seconds
        'error_threshold' => env('SYNC_ERROR_THRESHOLD', 10), // 10 errors per hour
        'alert_email' => env('SYNC_ALERT_EMAIL'),
        'alert_slack_webhook' => env('SYNC_ALERT_SLACK_WEBHOOK')
    ],

    // Security Configuration
    'security' => [
        'require_https' => env('SYNC_REQUIRE_HTTPS', true),
        'allowed_ips' => env('SYNC_ALLOWED_IPS', ''),
        'blocked_ips' => env('SYNC_BLOCKED_IPS', ''),
        'api_key_rotation' => env('SYNC_API_KEY_ROTATION', false),
        'api_key_rotation_interval' => env('SYNC_API_KEY_ROTATION_INTERVAL', 2592000) // 30 days
    ],

    // Performance Configuration
    'performance' => [
        'enable_compression' => env('SYNC_ENABLE_COMPRESSION', true),
        'compression_level' => env('SYNC_COMPRESSION_LEVEL', 6),
        'enable_caching' => env('SYNC_ENABLE_CACHING', true),
        'cache_ttl' => env('SYNC_CACHE_TTL', 3600), // 1 hour
        'enable_parallel_sync' => env('SYNC_ENABLE_PARALLEL', false),
        'max_parallel_requests' => env('SYNC_MAX_PARALLEL_REQUESTS', 3)
    ],

    // Site Configuration
    'sites' => [
        'default_site_id' => env('SYNC_DEFAULT_SITE_ID', 1),
        'site_timezone' => env('SYNC_SITE_TIMEZONE', 'Asia/Jakarta'),
        'offline_mode' => env('SYNC_OFFLINE_MODE', false),
        'offline_queue_size' => env('SYNC_OFFLINE_QUEUE_SIZE', 1000)
    ],

    // Backup Configuration
    'backup' => [
        'enabled' => env('SYNC_BACKUP_ENABLED', true),
        'backup_before_sync' => env('SYNC_BACKUP_BEFORE_SYNC', true),
        'backup_retention_days' => env('SYNC_BACKUP_RETENTION_DAYS', 7),
        'backup_compression' => env('SYNC_BACKUP_COMPRESSION', true)
    ]
];
