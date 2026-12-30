<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Consent API cho Laravel"></p>

# Showcase: HiTechCloud Consent API cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Lấy cấu hình đồng ý và ghi lựa chọn của khách truy cập từ Laravel.

Tải về: [PowerPoint](hitechcloud-pdp-laravel-vi.pptx) · [PDF](hitechcloud-pdp-laravel-vi.pdf)

## Từ script rời vào trong ứng dụng

| Trước đây | Với dự án này |
| --- | --- |
| Lựa chọn đồng ý nằm trong session rồi mất | Controller ghi nhận kèm Origin của website và lưu biên nhận |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:pdp:ping kiểm tra cấu hình và kết nối |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |

## Phần Laravel quanh client PHP

<img src="images/features-vi.png" alt="Script banner; Cấu hình website; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Bốn bước để có client chạy được

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Những gì được cài

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/pdp-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/pdp-sdk | Client PHP với 3 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-pdp.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Thiết lập

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Chạy lệnh ping
3. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/pdp-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-pdp-config

# .env needs nothing: the API is public

php artisan hitechcloud:pdp:ping
php artisan hitechcloud:pdp:endpoints
```

## Trước khi triển khai

- **Origin phải khớp.** Chỉ nhận đồng ý khi Origin nằm trong danh sách của website; gọi từ máy chủ phải tự gửi header này
- **Bạn vẫn là bên kiểm soát.** Phần mềm ghi lại lựa chọn; căn cứ pháp lý và nội dung là trách nhiệm của bạn
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-pdp-laravel-vi.pdf)
