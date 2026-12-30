<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Data Center cho Laravel"></p>

# Showcase: HiTechCloud Data Center cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Đưa máy chủ vật lý và colocation vào bảng vận hành Laravel của bạn.

Tải về: [PowerPoint](hitechcloud-datacenter-laravel-vi.pptx) · [PDF](hitechcloud-datacenter-laravel-vi.pdf)

## Bớt nối dây, vẫn client đó

| Trước đây | Với dự án này |
| --- | --- |
| Bảng vận hành phải dẫn sang cổng khác để bật tắt máy | Controller của bạn gọi thẳng endpoint nguồn, cứu hộ và IP |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:datacenter:ping kiểm tra cấu hình và kết nối |

## Gói thêm gì vào Laravel

<img src="images/features-vi.png" alt="Nguồn từ xa; Cài lại hệ điều hành; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Từ Composer đến lời gọi đầu tiên

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Các gói và tệp liên quan

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/datacenter-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/datacenter-sdk | Client PHP với 36 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-datacenter.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Cài đặt và kiểm tra

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/datacenter-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-datacenter-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:datacenter:ping
php artisan hitechcloud:datacenter:endpoints
```

## Cần lưu ý

- **Cài lại sẽ xoá ổ đĩa.** Hãy sao lưu trước và thử lời gọi trên OTE
- **Phụ thuộc phần cứng.** Cứu hộ, chẩn đoán và PDU chỉ có ở dịch vụ hỗ trợ
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-datacenter-laravel-vi.pdf)
