<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Data Center for Laravel"></p>

# HiTechCloud Data Center for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Dedicated servers and colocation inside your Laravel operations panel.

Download: [PowerPoint](hitechcloud-datacenter-laravel-en.pptx) · [PDF](hitechcloud-datacenter-laravel-en.pdf)

## Less wiring, same client

| Before | With this project |
| --- | --- |
| The operations panel links out to another portal for power actions | Your own controllers call power, rescue and IP endpoints |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |
| Nobody knows if the settings on the new server are right | hitechcloud:datacenter:ping checks configuration and connection |

## What the package adds to Laravel

<img src="images/features-en.png" alt="Remote power; Reinstall; Client from the container; One config file; Typed exceptions; Artisan commands">

## From Composer to the first call

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## Packages and files involved

| Part | What it does |
| --- | --- |
| hitechcloud/datacenter-laravel | This package: provider, facade, config file and commands |
| hitechcloud/datacenter-sdk | PHP client with 36 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-datacenter.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Install and check

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/datacenter-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-datacenter-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:datacenter:ping
php artisan hitechcloud:datacenter:endpoints
```

## Keep in mind

- **A reinstall erases the disks.** Take a backup first and test the call on OTE
- **Depends on the hardware.** Rescue, diagnostics and PDU control exist only on services that support them
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-datacenter-laravel-en.pdf)
