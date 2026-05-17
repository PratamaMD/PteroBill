#!/bin/bash

# ============================================
# PteroBill - Game Server Billing Panel
# Auto Installer Script
# Author: PratamaMD
# Repository: https://github.com/PratamaMD/PteroBill
# ============================================

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
YELLOW='\033[1;33m'
MAGENTA='\033[0;35m'
WHITE='\033[1;37m'
NC='\033[0m'
BOLD='\033[1m'

# Banner
clear
echo -e "${CYAN}"
echo "  _____  _                 ____  _ _ _       "
echo " |  __ \| |               |  _ \(_) | |      "
echo " | |__) | |__  _ __  _   _| |_) |_| | |_   _ "
echo " |  ___/| '_ \| '_ \| | | |  _ <| | | | | | |"
echo " | |    | | | | |_) | |_| | |_) | | | | |_| |"
echo " |_|    |_| |_| .__/ \__, |____/|_|_|_|\__, |"
echo "              | |     __/ |             __/ |"
echo "              |_|    |___/             |___/ "
echo -e "${NC}"
echo -e "${BOLD}${WHITE}          Game Server Billing Panel${NC}"
echo -e "${CYAN}        https://github.com/PratamaMD/PteroBill${NC}"
echo ""

# Check if running as root
if [ "$EUID" -ne 0 ]; then
    echo -e "${RED}[ERROR]${NC} Please run as root or with sudo"
    exit 1
fi

# Functions
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[OK]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

# Menu
show_menu() {
    echo -e "${BOLD}${WHITE}====================================${NC}"
    echo -e "${BOLD}${WHITE}        PteroBill Installer         ${NC}"
    echo -e "${BOLD}${WHITE}====================================${NC}"
    echo ""
    echo -e "  ${CYAN}[1]${NC} Install PteroBill"
    echo -e "  ${CYAN}[2]${NC} Uninstall PteroBill"
    echo -e "  ${CYAN}[3]${NC} Exit"
    echo ""
    echo -e "${BOLD}${WHITE}====================================${NC}"
}

# Install function
install_pterobill() {
    echo ""
    echo -e "${BOLD}${GREEN}=== Install PteroBill ===${NC}"
    echo ""

    # Input configuration
    echo -e "${BOLD}${WHITE}--- Database Configuration ---${NC}"
    read -p "Domain (e.g., panel.yourdomain.com): " DOMAIN
    read -p "MySQL Username [root]: " DB_USER
    DB_USER=${DB_USER:-root}
    read -p "MySQL Database [pterobill]: " DB_NAME
    DB_NAME=${DB_NAME:-pterobill}
    read -sp "MySQL Password: " DB_PASS
    echo ""
    read -p "Timezone [Asia/Jakarta]: " TIMEZONE
    TIMEZONE=${TIMEZONE:-Asia/Jakarta}

    # Validate inputs
    if [ -z "$DOMAIN" ]; then
        print_error "Domain is required!"
        return 1
    fi

    print_status "Starting installation..."
    sleep 1

    # Update system
    print_status "Updating system packages..."
    apt-get update -y > /dev/null 2>&1
    apt-get upgrade -y > /dev/null 2>&1
    print_success "System updated"

    # Install dependencies
    print_status "Installing dependencies..."
    apt-get install -y \
        php8.1 \
        php8.1-cli \
        php8.1-fpm \
        php8.1-mysql \
        php8.1-mbstring \
        php8.1-xml \
        php8.1-bcmath \
        php8.1-ctype \
        php8.1-json \
        php8.1-openssl \
        php8.1-tokenizer \
        php8.1-pdo \
        php8.1-curl \
        php8.1-zip \
        php8.1-fileinfo \
        php8.1-gd \
        mysql-server \
        nginx \
        git \
        unzip \
        curl \
        composer \
        certbot \
        python3-certbot-nginx \
        > /dev/null 2>&1
    print_success "Dependencies installed"

    # Create database
    print_status "Creating database..."
    if [ -z "$DB_PASS" ]; then
        mysql -u "$DB_USER" -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null || {
            print_error "Failed to create database. Please check your MySQL credentials."
            return 1
        }
    else
        mysql -u "$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null || {
            print_error "Failed to create database. Please check your MySQL credentials."
            return 1
        }
    fi
    print_success "Database '$DB_NAME' created"

    # Create directory
    INSTALL_DIR="/var/www/pterobill"
    print_status "Installing to $INSTALL_DIR..."
    
    if [ -d "$INSTALL_DIR" ]; then
        print_warning "Directory exists. Backing up..."
        mv "$INSTALL_DIR" "${INSTALL_DIR}.backup.$(date +%s)"
    fi

    mkdir -p "$INSTALL_DIR"

    # Copy files
    SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
    cp -r "$SCRIPT_DIR/"* "$INSTALL_DIR/"
    print_success "Files copied to $INSTALL_DIR"

    # Set permissions
    chown -R www-data:www-data "$INSTALL_DIR"
    chmod -R 755 "$INSTALL_DIR"
    chmod -R 775 "$INSTALL_DIR/storage"
    chmod -R 775 "$INSTALL_DIR/bootstrap/cache"
    print_success "Permissions set"

    # Install composer dependencies
    print_status "Installing PHP dependencies..."
    cd "$INSTALL_DIR"
    composer install --no-dev --optimize-autoloader --quiet
    print_success "Dependencies installed"

    # Update .env
    print_status "Configuring environment..."
    sed -i "s|APP_URL=http://localhost|APP_URL=https://$DOMAIN|g" "$INSTALL_DIR/.env"
    sed -i "s|DB_DATABASE=pterobill|DB_DATABASE=$DB_NAME|g" "$INSTALL_DIR/.env"
    sed -i "s|DB_USERNAME=root|DB_USERNAME=$DB_USER|g" "$INSTALL_DIR/.env"
    sed -i "s|DB_PASSWORD=|DB_PASSWORD=$DB_PASS|g" "$INSTALL_DIR/.env"
    sed -i "s|APP_TIMEZONE=UTC|APP_TIMEZONE=$TIMEZONE|g" "$INSTALL_DIR/.env"
    print_success "Environment configured"

    # Generate app key
    php "$INSTALL_DIR/artisan" key:generate --quiet
    print_success "Application key generated"

    # Run migrations
    print_status "Running database migrations..."
    php "$INSTALL_DIR/artisan" migrate --force --quiet
    print_success "Migrations completed"

    # Storage link
    php "$INSTALL_DIR/artisan" storage:link --quiet

    # Setup Nginx
    print_status "Configuring Nginx..."
    NGINX_CONF="/etc/nginx/sites-available/pterobill"
    
    cat > "$NGINX_CONF" << 'EOF'
server {
    listen 80;
    listen [::]:80;
    server_name SERVER_NAME;
    root /var/www/pterobill/public;
    index index.php;

    client_max_body_size 100M;
    client_body_timeout 120s;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    location ~ /\. {
        deny all;
    }
}
EOF

    sed -i "s|SERVER_NAME|$DOMAIN|g" "$NGINX_CONF"
    
    # Enable site
    ln -sf "$NGINX_CONF" /etc/nginx/sites-enabled/pterobill
    rm -f /etc/nginx/sites-enabled/default
    nginx -t > /dev/null 2>&1
    systemctl reload nginx
    print_success "Nginx configured"

    # SSL with Certbot
    print_status "Obtaining SSL certificate..."
    certbot --nginx -d "$DOMAIN" --non-interactive --agree-tos --email "admin@$DOMAIN" > /dev/null 2>&1 || {
        print_warning "SSL certificate failed. You can configure it later with: certbot --nginx -d $DOMAIN"
    }
    print_success "SSL configured"

    # Setup PHP-FPM
    print_status "Configuring PHP-FPM..."
    PHP_FPM_POOL="/etc/php/8.1/fpm/pool.d/www.conf"
    if [ -f "$PHP_FPM_POOL" ]; then
        sed -i 's/^;*pm.max_children.*/pm.max_children = 50/' "$PHP_FPM_POOL"
        sed -i 's/^;*pm.start_servers.*/pm.start_servers = 5/' "$PHP_FPM_POOL"
        sed -i 's/^;*pm.min_spare_servers.*/pm.min_spare_servers = 5/' "$PHP_FPM_POOL"
        sed -i 's/^;*pm.max_spare_servers.*/pm.max_spare_servers = 35/' "$PHP_FPM_POOL"
        systemctl restart php8.1-fpm
    fi
    print_success "PHP-FPM configured"

    # Setup cron job
    print_status "Setting up cron job..."
    CRON_JOB="* * * * * cd $INSTALL_DIR && php artisan schedule:run >> /dev/null 2>&1"
    (crontab -l 2>/dev/null | grep -v "$INSTALL_DIR"; echo "$CRON_JOB") | crontab -
    print_success "Cron job configured"

    # Enable services
    systemctl enable nginx > /dev/null 2>&1
    systemctl enable php8.1-fpm > /dev/null 2>&1
    systemctl enable mysql > /dev/null 2>&1

    # Final
    echo ""
    echo -e "${GREEN}${BOLD}====================================${NC}"
    echo -e "${GREEN}${BOLD}  PteroBill installed successfully!  ${NC}"
    echo -e "${GREEN}${BOLD}====================================${NC}"
    echo ""
    echo -e "${WHITE}Panel URL:${NC} https://$DOMAIN"
    echo -e "${WHITE}Setup Wizard:${NC} https://$DOMAIN/setup"
    echo ""
    echo -e "${YELLOW}Please complete the setup wizard to create your admin account.${NC}"
    echo ""
    echo -e "${CYAN}Thank you for installing PteroBill!${NC}"
    echo ""
}

# Uninstall function
uninstall_pterobill() {
    echo ""
    echo -e "${BOLD}${RED}=== Uninstall PteroBill ===${NC}"
    echo ""
    read -p "Are you sure you want to uninstall PteroBill? (y/N): " CONFIRM
    
    if [[ ! "$CONFIRM" =~ ^[Yy]$ ]]; then
        print_status "Uninstall cancelled."
        return 0
    fi

    read -p "Keep database? (Y/n): " KEEP_DB
    KEEP_DB=${KEEP_DB:-Y}

    print_status "Uninstalling PteroBill..."

    # Remove cron job
    print_status "Removing cron job..."
    crontab -l 2>/dev/null | grep -v "/var/www/pterobill" | crontab - || true
    print_success "Cron job removed"

    # Remove Nginx config
    print_status "Removing Nginx configuration..."
    rm -f /etc/nginx/sites-enabled/pterobill
    rm -f /etc/nginx/sites-available/pterobill
    systemctl reload nginx
    print_success "Nginx configuration removed"

    # Remove SSL
    print_status "Removing SSL certificates..."
    certbot delete --cert-name pterobill 2>/dev/null || true
    print_success "SSL certificates removed"

    # Remove files
    print_status "Removing files..."
    if [ -d "/var/www/pterobill" ]; then
        rm -rf "/var/www/pterobill"
    fi
    print_success "Files removed"

    # Ask about database
    if [[ "$KEEP_DB" =~ ^[Nn]$ ]]; then
        read -p "MySQL Username [root]: " DB_USER
        DB_USER=${DB_USER:-root}
        read -sp "MySQL Password: " DB_PASS
        echo ""
        
        if [ -z "$DB_PASS" ]; then
            mysql -u "$DB_USER" -e "DROP DATABASE IF EXISTS \`pterobill\`;" 2>/dev/null || {
                print_warning "Failed to drop database. Please remove it manually."
            }
        else
            mysql -u "$DB_USER" -p"$DB_PASS" -e "DROP DATABASE IF EXISTS \`pterobill\`;" 2>/dev/null || {
                print_warning "Failed to drop database. Please remove it manually."
            }
        fi
        print_success "Database removed"
    fi

    echo ""
    echo -e "${GREEN}${BOLD}====================================${NC}"
    echo -e "${GREEN}${BOLD}  PteroBill uninstalled!            ${NC}"
    echo -e "${GREEN}${BOLD}====================================${NC}"
    echo ""
}

# Main loop
while true; do
    show_menu
    read -p "Select option [1-3]: " CHOICE
    
    case $CHOICE in
        1)
            install_pterobill
            break
            ;;
        2)
            uninstall_pterobill
            break
            ;;
        3)
            echo ""
            print_status "Exiting..."
            exit 0
            ;;
        *)
            print_error "Invalid option. Please select 1, 2, or 3."
            echo ""
            ;;
    esac
done