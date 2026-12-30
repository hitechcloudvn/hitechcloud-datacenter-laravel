<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Data Center cho Laravel: Đưa máy chủ vật lý và colocation vào bảng vận hành Laravel của bạn"></p>

# HiTechCloud Data Center cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Data Center. Gói đăng ký client PHP `hitechcloud/datacenter-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng token my.hitechcloud.vn.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-datacenter-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-datacenter-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Gói thêm gì vào Laravel: Nguồn từ xa; Cài lại hệ điều hành; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-datacenter-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-datacenter-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/datacenter-laravel)](https://packagist.org/packages/hitechcloud/datacenter-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/datacenter-sdk`](https://github.com/hitechcloudvn/hitechcloud-datacenter-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/datacenter-laravel), Laravel tự nhận (auto-discovery):

```bash
composer require hitechcloud/datacenter-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-datacenter-config
```

Service provider và facade `HiTechCloudDatacenter` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_API_URL` | Địa chỉ API (mặc định `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | Khoá API |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

Đặt `HITECHCLOUD_API_URL=ote` để dùng sandbox OTE: đọc trả dữ liệu thật của bạn, ghi chỉ là mô phỏng.

Các mục khác trong `config/hitechcloud-datacenter.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Datacenter\DatacenterClient;
use HiTechCloud\Laravel\Datacenter\Facades\Datacenter;

$result = Datacenter::client()->services->service();

// hoặc inject client
public function show(DatacenterClient $client) { return $client->services->service(); }
```

Lỗi là lớp con của `HiTechCloud\Datacenter\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `services` | 9 | Liệt kê dịch vụ; Chi tiết dịch vụ; Liệt kê thao tác mà dịch vụ hỗ trợ; Huỷ dịch vụ |
| `inventoryManagerProvisioning` | 1 | Các bản dựng của dịch vụ |
| `bareMetalColocation` | 21 | Liệt kê template hệ điều hành và recipe; Huỷ chẩn đoán; Liệt kê template chẩn đoán; Trạng thái chẩn đoán |
| `collocationServices` | 3 | Cổng PDU; Trạng thái cổng PDU; Bật/tắt cổng PDU |
| `easyDcim` | 1 | Thông tin dịch vụ |
| `easyDcimcolocation` | 1 | Thông tin dịch vụ |

Mỗi nhóm là một thuộc tính của client, ví dụ `Datacenter::client()->services`. `php artisan hitechcloud:datacenter:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-datacenter-sdk/blob/main/README.vi.md).

## Lệnh Artisan

```bash
php artisan hitechcloud:datacenter:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:datacenter:endpoints   # liệt kê 36 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Datacenter\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
