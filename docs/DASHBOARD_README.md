# WMS Dashboard - User Guide

## Getting Started

### Accessing the Dashboard
1. Log in to the WMS system
2. Navigate to the Dashboard from the main menu
3. The dashboard will load with your personalized view

### Dashboard Overview
The WMS Dashboard provides a comprehensive view of your warehouse operations with real-time data and quick access to key functions.

## Dashboard Sections

### 1. Welcome Section
**Location**: Top of the dashboard

**Features**:
- Personalized greeting with your name
- Your current role in the system
- Quick action buttons for common tasks

**Quick Actions Available**:
- **New Order List**: Create a new order list for spareparts
- **New Purchase Order**: Create a new purchase order
- **View Inventory**: Access the inventory management system
- **New Work Order**: Create a new work order request

### 2. Statistics Cards
**Location**: Below the welcome section

**Four main cards showing**:

#### Order List Statistics
- **Total**: Number of all order lists
- **Draft**: Order lists in draft status
- **Pending**: Order lists waiting for processing

#### Purchase Order Statistics
- **Total**: Number of all purchase orders
- **Pending**: Purchase orders awaiting approval
- **Value**: Total monetary value of all POs

#### Inventory Statistics
- **Total Items**: Number of inventory items
- **Low Stock**: Items below minimum stock level
- **Out of Stock**: Items with zero quantity

#### Work Order Statistics
- **Total**: Number of all work orders
- **Draft**: Work orders in draft status
- **Approved**: Work orders that have been approved

### 3. Charts Section
**Location**: Middle section of the dashboard

#### Order List Trend Chart
- Shows order list creation over the last 6 months
- Hover over data points to see exact values
- Responsive design that adapts to screen size

#### Status Distribution Chart
- Donut chart showing the distribution of order list statuses
- Color-coded legend for easy identification
- Click on legend items to highlight specific statuses

### 4. Recent Data Tables
**Location**: Lower section of the dashboard

#### Recent Order Lists Table
- Shows the 5 most recent order lists
- Click on order numbers to view details
- Status badges show current status at a glance
- Includes unit information and creation dates

#### Recent Purchase Orders Table
- Shows the 5 most recent purchase orders
- Click on PO numbers to view details
- Displays supplier information and total amounts
- Status badges indicate approval status

### 5. Low Stock Alerts
**Location**: Bottom section of the dashboard

**Features**:
- **Critical Alerts**: Items that are out of stock (red badges)
- **Warning Alerts**: Items with low stock (orange badges)
- **Quick Actions**: Update stock levels directly from the dashboard
- **Status Indicators**: Clear visual indicators for stock levels

## How to Use the Dashboard

### Viewing Statistics
1. **Hover over cards** to see additional details
2. **Click on card titles** to navigate to detailed views
3. **Monitor trends** using the charts section

### Taking Actions
1. **Quick Actions**: Use the buttons in the welcome section for common tasks
2. **Table Actions**: Click on item names or numbers to view details
3. **Stock Updates**: Use the "Update" buttons in the low stock alerts section

### Navigating Data
1. **Recent Items**: Click "View All" buttons to see complete lists
2. **Filtering**: Use the search and filter options in detailed views
3. **Exporting**: Use export functions to download data

## Interactive Features

### Hover Effects
- **Cards**: Hover over statistics cards for enhanced visual feedback
- **Table Rows**: Hover over table rows to highlight them
- **Buttons**: Hover over buttons to see loading states

### Keyboard Shortcuts
- **Ctrl/Cmd + N**: Create new Order List
- **Ctrl/Cmd + P**: Create new Purchase Order
- **Ctrl/Cmd + I**: View Inventory

### Notifications
- **Browser Notifications**: Enable notifications for low stock alerts
- **Sound Alerts**: Audio notifications for important events
- **Visual Indicators**: Color-coded badges and status indicators

## Data Refresh

### Automatic Refresh
- Dashboard data refreshes every 5 minutes
- Charts automatically update with new data
- Real-time updates for critical information

### Manual Refresh
- Use the refresh button in the header
- Press F5 to reload the entire page
- Navigate away and back to refresh data

## Troubleshooting

### Common Issues

#### Charts Not Loading
**Problem**: Charts appear blank or don't display
**Solution**:
1. Check your internet connection
2. Refresh the page (F5)
3. Clear browser cache
4. Try a different browser

#### Data Not Updating
**Problem**: Statistics show old data
**Solution**:
1. Click the refresh button
2. Wait for automatic refresh (5 minutes)
3. Check if you have the latest permissions
4. Contact system administrator

#### Slow Loading
**Problem**: Dashboard takes too long to load
**Solution**:
1. Check your internet connection
2. Close other browser tabs
3. Clear browser cache
4. Try accessing during off-peak hours

### Getting Help
1. **System Administrator**: Contact your IT department
2. **User Manual**: Refer to the complete system documentation
3. **Online Help**: Check the help section in the system
4. **Training**: Request additional training if needed

## Best Practices

### Daily Usage
1. **Start your day** by checking the dashboard
2. **Monitor low stock alerts** regularly
3. **Review recent orders** for any issues
4. **Use quick actions** for efficiency

### Data Management
1. **Update stock levels** when receiving items
2. **Process orders** in a timely manner
3. **Monitor trends** using the charts
4. **Export data** for reporting purposes

### System Maintenance
1. **Log out** when finished using the system
2. **Report issues** to system administrators
3. **Keep browser updated** for best performance
4. **Use supported browsers** only

## Security Notes

### Access Control
- Dashboard access is based on your user role
- Data is filtered by your assigned location
- Sensitive information is protected
- Report any security concerns immediately

### Data Privacy
- Don't share your login credentials

## Database Management

### Backup & Restore
Sistem WMS menyediakan console commands untuk backup dan restore database:

#### Quick Backup Commands
```bash
# Full backup (recommended)
php artisan db:backup

# Structure only
php artisan db:backup --type=structure

# Compressed backup
php artisan db:backup --compress

# Custom filename
php artisan db:backup --filename=wms_backup_$(date +%Y%m%d)
```

#### Quick Restore Commands
```bash
# Restore dengan konfirmasi
php artisan db:restore backup_file.sql

# Force restore
php artisan db:restore backup_file.sql --force

# Dry run (preview)
php artisan db:restore backup_file.sql --dry-run
```

**📖 Dokumentasi Lengkap**: Lihat [Database Backup & Restore Guide](DATABASE_BACKUP_RESTORE.md) untuk informasi detail.
- Log out when using shared computers
- Don't leave the dashboard open unattended
- Follow company data protection policies

## Updates and Changes

### System Updates
- Dashboard features may be updated periodically
- New features will be announced via notifications
- Training sessions may be offered for new features
- Documentation will be updated accordingly

### Feedback
- Provide feedback on dashboard features
- Report bugs or issues promptly
- Suggest improvements for future updates
- Participate in user surveys when available

---

## Quick Reference

### Dashboard Layout
```
┌─────────────────────────────────────┐
│ Welcome Section + Quick Actions     │
├─────────────────────────────────────┤
│ Statistics Cards (4 cards)          │
├─────────────────────────────────────┤
│ Charts Section (Trend + Status)     │
├─────────────────────────────────────┤
│ Recent Data Tables (2 tables)       │
├─────────────────────────────────────┤
│ Low Stock Alerts                    │
└─────────────────────────────────────┘
```

### Color Coding
- **Green**: Success/Approved status
- **Orange**: Warning/Low stock
- **Red**: Danger/Out of stock
- **Blue**: Info/Processing
- **Gray**: Secondary/Neutral

### Status Meanings
- **Draft**: Initial creation, not submitted
- **Submitted**: Sent for review/approval
- **Pending**: Awaiting action
- **Approved**: Authorized for processing
- **Processed**: Currently being handled
- **Closed**: Completed
- **Cancelled**: Terminated

---

*For technical support, contact your system administrator*
*Last updated: January 2025* 