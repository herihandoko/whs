# WMS Docker Setup

Docker configuration untuk project Laravel WMS (Warehouse Management System).

## Prerequisites

- Docker
- Docker Compose
- External MySQL Database
- Git

## Quick Start

### 1. Clone Repository
```bash
git clone <repository-url>
cd wms
```

### 2. Setup Environment
```bash
# Copy environment file
cp .env.example .env

# Edit .env file dengan konfigurasi database external
DB_CONNECTION=mysql
DB_HOST=your_mysql_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Redis configuration
REDIS_HOST=redis
REDIS_PORT=6379
```

### 3. Update Docker Compose Environment
Edit `docker-compose.yml` dan update environment variables:
```yaml
environment:
  - DB_HOST=your_mysql_host
  - DB_PORT=3306
  - DB_DATABASE=your_database_name
  - DB_USERNAME=your_username
  - DB_PASSWORD=your_password
```

### 4. Build and Run
```bash
# Build dan start semua services
docker-compose up -d --build

# Atau tanpa nginx (hanya app dan redis)
docker-compose up -d redis app
```

### 5. Setup Laravel
```bash
# Masuk ke container app
docker-compose exec app bash

# Install dependencies (sudah otomatis di Dockerfile)
composer install

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Create storage link
php artisan storage:link

# Set permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### 6. Access Application
- **Nginx Web Server**: http://localhost:80
- **Redis**: localhost:6379
- **External MySQL**: Sesuai konfigurasi Anda

## Services

### 1. Laravel App (PHP-FPM)
- PHP 8.2.28 dengan FPM
- Composer 2.8.9
- Semua extension PHP yang diperlukan
- Laravel scheduler dan queue workers
- Source code dari GitHub: https://github.com/swiftriseio/runa-warehouse-system.git

### 2. External MySQL Database
- Koneksi ke database external
- Konfigurasi melalui environment variables
- Pastikan database dapat diakses dari container

### 3. Redis (Port 6379)
- Redis 7 untuk caching dan sessions
- Persistent storage

### 4. Nginx (Port 80/443)
- Web server utama
- Reverse proxy ke PHP-FPM
- SSL support
- Rate limiting
- Security headers

## Docker Commands

### Build Images
```bash
# Build semua images
docker-compose build

# Build specific service
docker-compose build app
```

### Start/Stop Services
```bash
# Start semua services
docker-compose up -d

# Stop semua services
docker-compose down

# Restart specific service
docker-compose restart app
```

### View Logs
```bash
# Semua logs
docker-compose logs

# Specific service logs
docker-compose logs app
docker-compose logs mysql

# Follow logs
docker-compose logs -f app
```

### Access Containers
```bash
# Masuk ke Laravel app container
docker-compose exec app bash

# Masuk ke MySQL container
docker-compose exec mysql mysql -u wms_user -p wms_db

# Masuk ke Redis container
docker-compose exec redis redis-cli
```

### Database Operations
```bash
# Run migrations
docker-compose exec app php artisan migrate

# Rollback migrations
docker-compose exec app php artisan migrate:rollback

# Seed database
docker-compose exec app php artisan db:seed

# Create backup
docker-compose exec app php artisan backup:run
```

## Configuration

### Environment Variables
Edit file `.env` untuk mengubah konfigurasi:

```env
APP_NAME="WMS System"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=wms_db
DB_USERNAME=wms_user
DB_PASSWORD=wms_password

REDIS_HOST=redis
REDIS_PORT=6379
```

### PHP Configuration
PHP settings dapat diubah di Dockerfile:
- Memory limit: 512M
- Upload max filesize: 100M
- Max execution time: 300s

### Apache Configuration
- Mod rewrite enabled
- Laravel-specific configuration
- Document root: `/var/www/html/public`

## Production Deployment

### 1. SSL Configuration
```bash
# Generate SSL certificates
mkdir ssl
# Place your SSL certificates in ssl/ directory
# Uncomment HTTPS server block in nginx.conf
```

### 2. Environment Setup
```bash
# Set production environment
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### 3. Security
```bash
# Change default passwords
# Update database credentials
# Configure firewall rules
# Enable HTTPS only
```

### 4. Monitoring
```bash
# Setup log monitoring
# Configure health checks
# Setup backup automation
```

## Troubleshooting

### Common Issues

1. **Permission Denied**
```bash
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

2. **Database Connection Failed**
```bash
# Check if MySQL is running
docker-compose ps mysql

# Check MySQL logs
docker-compose logs mysql
```

3. **Composer Install Failed**
```bash
# Clear composer cache
docker-compose exec app composer clear-cache

# Reinstall dependencies
docker-compose exec app composer install --no-dev
```

4. **Storage Link Failed**
```bash
# Remove existing link
docker-compose exec app rm -f public/storage

# Create new link
docker-compose exec app php artisan storage:link
```

### Performance Optimization

1. **Enable OPcache**
```bash
# Already enabled in Dockerfile
# Check OPcache status
docker-compose exec app php -m | grep opcache
```

2. **Redis Caching**
```bash
# Configure Redis in .env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

3. **Queue Workers**
```bash
# Start queue workers
docker-compose exec app php artisan queue:work

# Monitor queue
docker-compose exec app php artisan queue:monitor
```

## Backup and Restore

### Database Backup
```bash
# Create backup
docker-compose exec mysql mysqldump -u wms_user -p wms_db > backup.sql

# Restore backup
docker-compose exec -T mysql mysql -u wms_user -p wms_db < backup.sql
```

### Application Backup
```bash
# Backup storage
tar -czf storage-backup.tar.gz storage/

# Backup uploads
tar -czf uploads-backup.tar.gz public/storage/
```

## Support

Untuk bantuan lebih lanjut, silakan buat issue di repository atau hubungi tim development. 