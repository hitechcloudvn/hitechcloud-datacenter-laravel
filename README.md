# HiTechCloud Data Center for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Data Center PHP SDK](https://github.com/hitechcloudvn/hitechcloud-datacenter-sdk) (`hitechcloud/datacenter-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-datacenter-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-datacenter-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/datacenter-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-datacenter-config
```

The service provider and the `HiTechCloudDatacenter` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_API_URL` | API base URL (default `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | API key |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\Datacenter\DatacenterClient;
use HiTechCloud\Laravel\Datacenter\Facades\Datacenter;

$result = Datacenter::client()->services->service();

// or inject the client
public function show(DatacenterClient $client) { return $client->services->service(); }
```

Errors are `HiTechCloud\Datacenter\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Artisan

```bash
php artisan hitechcloud:datacenter:ping        # check configuration and connectivity
php artisan hitechcloud:datacenter:endpoints   # list the 36 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Datacenter\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).
