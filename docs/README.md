# WMS System Documentation

Dokumentasi lengkap untuk sistem Warehouse Management System (WMS).

## 📚 Daftar Dokumentasi

### 🏠 User Guides
- **[Dashboard Guide](DASHBOARD_README.md)** - Panduan lengkap penggunaan dashboard WMS
- **[Dashboard Features](DASHBOARD_FEATURES.md)** - Fitur-fitur dashboard yang tersedia
- **[Documentation Access](DOCUMENTATION_ACCESS.md)** - Cara mengakses dokumentasi

### 🗄️ Database Management
- **[Database Backup & Restore](DATABASE_BACKUP_RESTORE.md)** - Panduan backup dan restore database

### 🔧 System Administration
- **[System Setup](SYSTEM_SETUP.md)** - Panduan setup dan instalasi sistem
- **[Configuration](CONFIGURATION.md)** - Konfigurasi sistem dan environment

## 🚀 Quick Start

### Backup Database
```bash
# Full backup dengan compression
php artisan db:backup --compress

# Structure only untuk development
php artisan db:backup --type=structure
```

### Restore Database
```bash
# Restore dengan safety confirmation
php artisan db:restore backup_file.sql

# Dry run untuk test
php artisan db:restore backup_file.sql --dry-run
```

## 📋 System Overview

### Core Modules
- **Dashboard** - Real-time monitoring dan quick actions
- **Order Management** - Purchase orders dan order lists
- **Inventory Management** - Stock tracking dan management
- **Work Orders** - Maintenance dan repair requests
- **User Management** - Roles, permissions, dan access control

### Key Features
- ✅ **Real-time Dashboard** - Monitoring operasional real-time
- ✅ **Multi-location Support** - Support untuk multiple warehouse
- ✅ **Role-based Access** - Access control berdasarkan role
- ✅ **Automated Backup** - Backup database otomatis
- ✅ **Reporting** - Laporan dan analytics
- ✅ **Mobile Responsive** - Interface yang responsive

## 🔧 Technical Stack

### Backend
- **Framework**: Laravel 10.x
- **Database**: MySQL 8.0+
- **PHP**: 8.1+

### Frontend
- **UI Framework**: Bootstrap 5
- **Charts**: Chart.js
- **Icons**: Feather Icons

### Tools
- **Backup**: Custom Artisan Commands
- **Logging**: Laravel Activity Log
- **Permissions**: Spatie Laravel Permission

## 📞 Support

### Getting Help
1. **Check Documentation** - Lihat dokumentasi yang relevan
2. **System Logs** - Check `storage/logs/laravel.log`
3. **Database Backup** - Backup sebelum troubleshooting
4. **Contact Admin** - Hubungi administrator sistem

### Common Commands
```bash
# Clear cache
php artisan optimize:clear

# Check system status
php artisan about

# List all commands
php artisan list

# Database backup
php artisan db:backup --help

# Database restore
php artisan db:restore --help
```

## 🔄 Version History

### v1.0 - Initial Release
- Basic WMS functionality
- Dashboard dengan real-time data
- Order management system
- Inventory tracking

### v1.1 - Enhanced Features
- Database backup/restore commands
- Improved dashboard analytics
- Better user experience
- Enhanced security features

## 📝 Contributing

### Documentation Updates
1. Update file yang relevan di folder `docs/`
2. Test commands dan features yang didokumentasikan
3. Update version history jika diperlukan
4. Review dan approve perubahan

### Code Changes
1. Follow Laravel coding standards
2. Add proper documentation
3. Test thoroughly
4. Update related documentation

## 🔒 Security

### Best Practices
- Regular database backups
- Role-based access control
- Secure authentication
- Data encryption
- Audit logging

### Maintenance
- Monitor system logs
- Regular security updates
- Database optimization
- Performance monitoring

---

**Last Updated**: July 21, 2025  
**Version**: 1.1  
**Maintainer**: WMS Development Team 