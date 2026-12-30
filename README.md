<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Consent API for Laravel: Load consent settings and record visitor choices from Laravel"></p>

# HiTechCloud Consent API for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Consent API. It registers the PHP client `hitechcloud/pdp-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12; the API itself needs no key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-pdp-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-pdp-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="Laravel pieces around the PHP client: Banner script; Site configuration; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-pdp-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-pdp-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/pdp-laravel)](https://packagist.org/packages/hitechcloud/pdp-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/pdp-sdk`](https://github.com/hitechcloudvn/hitechcloud-pdp-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/pdp-laravel) and is discovered automatically by Laravel:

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

Other keys in `config/hitechcloud-pdp.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Pdp\PdpClient;
use HiTechCloud\Laravel\Pdp\Facades\Pdp;

$client = app(PdpClient::class);
```

Errors are `HiTechCloud\Pdp\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `consent` | 3 | Embeddable consent banner script; Current banner configuration of a site; Record a visitor's consent decision and get a receipt |

Each group is a property of the client, for example `Pdp::client()->consent`. `php artisan hitechcloud:pdp:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-pdp-sdk#readme).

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

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
