<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Consent API for Laravel"></p>

# HiTechCloud Consent API for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Load consent settings and record visitor choices from Laravel.

Download: [PowerPoint](hitechcloud-pdp-laravel-en.pptx) · [PDF](hitechcloud-pdp-laravel-en.pdf)

## From loose scripts into the application

| Before | With this project |
| --- | --- |
| Consent choices are kept in the session and then lost | A controller records the choice with the site Origin and stores the receipt |
| Nobody knows if the settings on the new server are right | hitechcloud:pdp:ping checks configuration and connection |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |

## Laravel pieces around the PHP client

<img src="images/features-en.png" alt="Banner script; Site configuration; Client from the container; One config file; Typed exceptions; Artisan commands">

## Four steps to a working client

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## What is installed

| Part | What it does |
| --- | --- |
| hitechcloud/pdp-laravel | This package: provider, facade, config file and commands |
| hitechcloud/pdp-sdk | PHP client with 3 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-pdp.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Set it up

1. Require the package with Composer and publish the config file
2. Run the ping command
3. Inject the client where you need it

```bash
composer require hitechcloud/pdp-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-pdp-config

# .env needs nothing: the API is public

php artisan hitechcloud:pdp:ping
php artisan hitechcloud:pdp:endpoints
```

## Before you deploy

- **Origin must match.** Consent is accepted only with an Origin allowed for the site; a server call has to send that header
- **You remain the controller.** The software records choices; the lawful basis and the texts are your responsibility
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-pdp-laravel-en.pdf)
