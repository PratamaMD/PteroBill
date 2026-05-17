# PteroBill

<div align="center">
  <img src="public/assets/images/pterobill_logo.png" alt="PteroBill" width="200">
  <br><br>
  <strong>Modern Game Server Billing Panel with Pterodactyl Integration</strong>
  <br><br>
  <img src="https://img.shields.io/badge/PHP-8.1-777BB4?logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white">
  <img src="https://img.shields.io/badge/License-MIT-green.svg">
  <img src="https://img.shields.io/badge/Maintained-Yes-brightgreen.svg">
</div>

---

## Features

- **Full Pterodactyl Integration** - Automatic server creation, suspension, unsuspension
- **QRIS Payment (Pakasir)** - Real QRIS payment gateway with webhook support
- **Multi-Role System** - Admin, Staff, Reseller, Client roles
- **Billing Automation** - Automatic invoices, renewals, and suspensions
- **Multi-Language** - English and Indonesian support
- **Multiple Themes** - Theme system with easy customization
- **Responsive Design** - Works perfectly on desktop, tablet, and mobile
- **Ticket System** - Built-in support ticket system
- **Coupon System** - Create and manage discount coupons
- **Announcement System** - Publish announcements to users
- **Activity Logging** - Track all activities in the system
- **Plan Management** - Create flexible hosting plans
- **Node Sync** - Automatic sync with Pterodactyl nodes, eggs, nests

## Screenshots

| Dashboard | Servers | Payment |
|-----------|---------|---------|
| <img src="public/assets/images/pterobill_hero.png" width="300"> | Modern UI | QRIS Support |

## Requirements

- PHP >= 8.1
- MySQL 5.7+ or MariaDB 10.3+
- Nginx or Apache
- Composer
- SSL Certificate (recommended)
- Pterodactyl Panel (for server management)

## Quick Install

```bash
# Download the latest release
git clone https://github.com/PratamaMD/PteroBill.git
cd PteroBill

# Run the installer
chmod +x setup.sh
./setup.sh
```

The installer will present you with a menu:

```
====================================
        PteroBill Installer
====================================

  [1] Install PteroBill
  [2] Uninstall PteroBill
  [3] Exit

====================================
```

### Installation Steps

1. Select **1** to install
2. Enter your **Domain** (e.g., `panel.yourdomain.com`)
3. Enter **MySQL Username** (default: `root`)
4. Enter **MySQL Database** (default: `pterobill`)
5. Enter **MySQL Password**
6. Enter **Timezone** (default: `Asia/Jakarta`)
7. Wait for installation to complete
8. Visit your domain to complete the setup wizard

### Required Input

| Field | Description | Default |
|-------|-------------|---------|
| Domain | Your domain name | Required |
| MySQL Username | Database user | root |
| MySQL Database | Database name | pterobill |
| MySQL Password | Database password | Required |
| Timezone | Your timezone | Asia/Jakarta |

## Manual Install

If you prefer manual installation:

```bash
# 1. Clone repository
git clone https://github.com/PratamaMD/PteroBill.git /var/www/pterobill
cd /var/www/pterobill

# 2. Install PHP dependencies
composer install --no-dev --optimize-autoloader

# 3. Set permissions
chown -R www-data:www-data /var/www/pterobill
chmod -R 755 /var/www/pterobill
chmod -R 775 storage bootstrap/cache

# 4. Configure environment
cp .env.example .env
# Edit .env with your database and app settings

# 5. Generate key and migrate
php artisan key:generate
php artisan migrate

# 6. Setup web server (Nginx example)
# See setup.sh for Nginx configuration

# 7. Setup cron
* * * * * cd /var/www/pterobill && php artisan schedule:run >> /dev/null 2>&1
```

## Payment Gateway

### Pakasir (QRIS)

PteroBill includes built-in support for **Pakasir** payment gateway with QRIS.

**API Endpoint:** `https://app.pakasir.com/api`

```bash
# Create Transaction
curl -L 'https://app.pakasir.com/api/transactioncreate/qris' \
-H 'Content-Type: application/json' \
-d '{
    "project": "your_project",
    "order_id": "INV123123",
    "amount": 99000,
    "api_key": "your_api_key"
}'

# Transaction Detail
curl 'https://app.pakasir.com/api/transactiondetail?project=your_project&amount=99000&order_id=INV123123&api_key=your_api_key'

# Cancel Transaction
curl -L 'https://app.pakasir.com/api/transactioncancel' \
-H 'Content-Type: application/json' \
-d '{
    "project": "your_project",
    "order_id": "INV123123",
    "amount": 99000,
    "api_key": "your_api_key"
}'
```

### Webhook

Configure webhook URL in Pakasir dashboard:

```
https://yourdomain.com/webhook/pakasir
```

## Pterodactyl Configuration

1. Go to **Admin > Settings > Pterodactyl**
2. Enter your Pterodactyl Panel URL
3. Enter your Pterodactyl API Key (Admin API)
4. Click **Save** then **Sync Data**

## Directory Structure

```
pterobill/
|-- app/
|   |-- Console/          # Commands and scheduled tasks
|   |-- Exceptions/       # Exception handler
|   |-- Http/
|   |   |-- Controllers/
|   |   |   |-- Admin/    # Admin controllers
|   |   |   |-- Auth/     # Authentication controllers
|   |   |   |-- Client/   # Client controllers
|   |   |   |-- Setup/    # Setup wizard controllers
|   |   |   |-- Payment/  # Payment controllers
|   |   |-- Middleware/   # Custom middleware
|   |   |-- Requests/     # Form requests
|   |-- Models/           # Eloquent models
|   |-- Policies/         # Authorization policies
|   |-- Providers/        # Service providers
|   |-- Services/         # Business services
|-- bootstrap/            # Application bootstrap
|-- config/               # Configuration files
|-- database/
|   |-- migrations/       # Database migrations
|   |-- seeders/          # Database seeders
|-- modules/
|   |-- payments/
|   |   |-- pakasir/      # Pakasir payment module
|   |-- pterodactyl/      # Pterodactyl integration module
|-- public/               # Web root
|   |-- assets/
|   |   |-- css/          # Stylesheets
|   |   |-- js/           # JavaScript files
|   |   |-- images/       # Images and logos
|-- resources/
|   |-- lang/             # Language files (en, id)
|   |-- views/            # Blade templates
|-- routes/               # Route definitions
|-- storage/              # Storage directory
|-- tests/                # Test files
|-- .env                  # Environment configuration
|-- artisan               # Artisan CLI
|-- composer.json         # Composer dependencies
|-- setup.sh              # Auto-installer script
```

## Role System

| ID | Role | Level | Description |
|----|------|-------|-------------|
| 1 | Admin | 100 | Full access to all features |
| 2 | Staff/Support | 50 | Manage tickets, view users/servers |
| 3 | Reseller | 25 | Manage own servers and invoices |
| 4 | Client | 10 | Basic user access |

## Environment Variables

```env
APP_NAME=PteroBill
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=http://localhost
APP_TIMEZONE=UTC

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pterobill
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=noreply@pterobill.com
MAIL_FROM_NAME="${APP_NAME}"

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

RECAPTCHA_SITE_KEY=
RECAPTCHA_SECRET_KEY=
```

> **Note:** All other configurations are stored in the database and can be managed through the admin panel.

## API Endpoints

### Webhook
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/webhook/pakasir` | Pakasir payment webhook |

### Internal API (requires auth)
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/user` | Get current user |

## Scheduled Tasks

The following tasks run automatically via Laravel scheduler:

| Task | Frequency | Description |
|------|-----------|-------------|
| Server Expiration Check | Daily | Suspend expired servers or auto-renew |
| Transaction Cleanup | Daily | Remove old cancelled transactions |
| Pterodactyl Sync | Hourly | Sync nodes, eggs, nests data |

## Security

- Input validation on all forms
- CSRF protection on all routes
- Role-based access control
- Rate limiting on login attempts
- SQL injection protection via Eloquent ORM
- XSS protection via Blade escaping

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License.

## Credits

- **Author**: [PratamaMD](https://github.com/PratamaMD)
- **Repository**: [PteroBill](https://github.com/PratamaMD/PteroBill)

## Support

For support, please open an issue on GitHub or contact the author.

---

<div align="center">
  <strong>Made with Laravel</strong>
  <br>
  <sub>Copyright (c) 2024 PteroBill. All rights reserved.</sub>
</div>