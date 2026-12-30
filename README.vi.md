<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Consent API cho Laravel: Lấy cấu hình đồng ý và ghi lựa chọn của khách truy cập từ Laravel"></p>

# HiTechCloud Consent API cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Consent API. Gói đăng ký client PHP `hitechcloud/pdp-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12; bản thân API không cần khoá.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-pdp-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-pdp-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Phần Laravel quanh client PHP: Script banner; Cấu hình website; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-pdp-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-pdp-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/pdp-laravel)](https://packagist.org/packages/hitechcloud/pdp-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/pdp-sdk`](https://github.com/hitechcloudvn/hitechcloud-pdp-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/pdp-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-pdp.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Pdp\PdpClient;
use HiTechCloud\Laravel\Pdp\Facades\Pdp;

$client = app(PdpClient::class);
```

Lỗi là lớp con của `HiTechCloud\Pdp\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `consent` | 3 | Mã nhúng banner đồng ý; Cấu hình banner hiện hành của site; Ghi nhận quyết định đồng ý của khách truy cập |

Mỗi nhóm là một thuộc tính của client, ví dụ `Pdp::client()->consent`. `php artisan hitechcloud:pdp:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-pdp-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Pdp\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
