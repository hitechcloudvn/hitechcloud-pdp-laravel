# HiTechCloud PDP Suite — Consent API for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud PDP Suite — Consent API PHP SDK](https://github.com/hitechcloudvn/hitechcloud-pdp-sdk) (`hitechcloud/pdp-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-pdp-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-pdp-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/pdp-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-pdp-config
```

The service provider and the `HiTechCloudPdp` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_PDP_URL` | API base URL (default `https://pdp-consent.hitechcloud.vn/v1`) |
| `HITECHCLOUD_PDP_TIMEOUT`, `HITECHCLOUD_PDP_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\Pdp\PdpClient;
use HiTechCloud\Laravel\Pdp\Facades\Pdp;

$client = app(PdpClient::class);
```

Errors are `HiTechCloud\Pdp\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Artisan

```bash
php artisan hitechcloud:pdp:ping        # check configuration and connectivity
php artisan hitechcloud:pdp:endpoints   # list the 3 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Pdp\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).
