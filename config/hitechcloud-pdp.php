<?php

// HiTechCloud PDP Suite — Consent API: configuration of hitechcloud/pdp-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-pdp-config

return [
    // API base URL; empty uses the SDK default (https://pdp-consent.hitechcloud.vn/v1).
    'base_url' => env('HITECHCLOUD_PDP_URL'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_PDP_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_PDP_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_PDP_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
