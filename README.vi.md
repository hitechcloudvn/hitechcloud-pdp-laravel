# HiTechCloud PDP Suite — Consent API cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud PDP Suite — Consent API](https://github.com/hitechcloudvn/hitechcloud-pdp-sdk) (`hitechcloud/pdp-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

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

Service provider và facade `HiTechCloudPdp` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_PDP_URL` | Địa chỉ API (mặc định `https://pdp-consent.hitechcloud.vn/v1`) |
| `HITECHCLOUD_PDP_TIMEOUT`, `HITECHCLOUD_PDP_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Pdp\Facades\Pdp;

$client = Pdp::client();
```

Lỗi là lớp con của `HiTechCloud\Pdp\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:pdp:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:pdp:endpoints   # liệt kê 3 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
