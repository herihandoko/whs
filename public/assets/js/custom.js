// Override Vuexy theme colors
window.colors = {
    solid: {
        primary: '#048001',
        secondary: '#82868b',
        success: '#28C76F',
        info: '#00cfe8',
        warning: '#FF9F43',
        danger: '#EA5455',
        dark: '#4b4b4b',
        black: '#000',
        white: '#fff',
        body: '#f8f8f8'
    },
    light: {
        primary: '#04800115',
        secondary: '#82868b1a',
        success: '#28C76F1a',
        info: '#00cfe81a',
        warning: '#FF9F431a',
        danger: '#EA54551a',
        dark: '#4b4b4b1a'
    }
}; 

// Custom JavaScript for WMS Dashboard

document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on the login page - if so, don't run dashboard code
    if (window.location.pathname === '/login' || window.location.pathname === '/') {
        return;
    }

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Add loading animation to buttons (exclude submit buttons and form buttons)
    document.querySelectorAll('.btn:not([type="submit"]):not(.btn-submit):not(.btn-primary[type="submit"])').forEach(function(button) {
        button.addEventListener('click', function(e) {
            // Only apply to navigation buttons, not form submit buttons
            if (this.type !== 'submit' && !this.closest('form') && !this.classList.contains('btn-primary')) {
                if (!this.classList.contains('btn-sm')) {
                    this.innerHTML = '<span class="loading-spinner"></span> Loading...';
                    this.disabled = true;
                }
            }
        });
    });

    // Animate statistics cards on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe statistics cards
    document.querySelectorAll('.card').forEach(function(card) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease';
        observer.observe(card);
    });

    // Add hover effects to table rows
    document.querySelectorAll('.table-hover tbody tr').forEach(function(row) {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8f9fa';
            this.style.transform = 'scale(1.01)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
            this.style.transform = 'scale(1)';
        });
    });

    // Auto-refresh dashboard data every 5 minutes
    setInterval(function() {
        // You can add AJAX call here to refresh dashboard data
        console.log('Dashboard data refresh interval');
    }, 300000); // 5 minutes

    // Add click tracking for quick actions
    document.querySelectorAll('.quick-action-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            // Track quick action clicks
            console.log('Quick action clicked:', this.textContent.trim());
        });
    });

    // Enhance chart responsiveness
    window.addEventListener('resize', function() {
        // Trigger chart resize if charts exist
        if (typeof ApexCharts !== 'undefined') {
            ApexCharts.exec('orderListTrendChart', 'resize');
            ApexCharts.exec('statusDistributionChart', 'resize');
        }
    });

    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            // Skip if href is just "#" without an ID
            if (href === '#') {
                return;
            }
            
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add notification sound for low stock alerts
    function playNotificationSound() {
        // Create audio element for notification sound
        const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
        audio.volume = 0.3;
        audio.play().catch(function(error) {
            // Audio play failed silently
        });
    }

    // Check for low stock items and show notification
    const lowStockItems = document.querySelectorAll('.badge-light-danger, .badge-light-warning');
    if (lowStockItems.length > 0) {
        // Show browser notification if supported
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('Low Stock Alert', {
                body: `You have ${lowStockItems.length} items with low stock`,
                icon: '/app-assets/images/favicon/favicon-96x96.png'
            });
        }
        
        // Play notification sound
        playNotificationSound();
    }

    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + N for new order list
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            const newOrderListBtn = document.querySelector('a[href*="order-list/create"]');
            if (newOrderListBtn) {
                newOrderListBtn.click();
            }
        }
        
        // Ctrl/Cmd + P for new purchase order
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            const newPOBtn = document.querySelector('a[href*="purchase-order/create"]');
            if (newPOBtn) {
                newPOBtn.click();
            }
        }
        
        // Ctrl/Cmd + I for inventory
        if ((e.ctrlKey || e.metaKey) && e.key === 'i') {
            e.preventDefault();
            const inventoryBtn = document.querySelector('a[href*="inventory"]');
            if (inventoryBtn) {
                inventoryBtn.click();
            }
        }
    });

    // Add search functionality for tables
    function addTableSearch() {
        const tables = document.querySelectorAll('.table');
        tables.forEach(function(table) {
            const searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.className = 'form-control mb-2';
            searchInput.placeholder = 'Search...';
            
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = table.querySelectorAll('tbody tr');
                
                rows.forEach(function(row) {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
            
            table.parentNode.insertBefore(searchInput, table);
        });
    }

    // Initialize table search if needed
    // addTableSearch();

    // Add export functionality
    function exportTableData(tableId, filename) {
        const table = document.getElementById(tableId);
        if (!table) return;
        
        const rows = Array.from(table.querySelectorAll('tr'));
        let csv = [];
        
        rows.forEach(function(row) {
            const cols = Array.from(row.querySelectorAll('td, th'));
            const rowData = cols.map(function(col) {
                return '"' + col.textContent.replace(/"/g, '""') + '"';
            });
            csv.push(rowData.join(','));
        });
        
        const csvContent = csv.join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        
        if (link.download !== undefined) {
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', filename);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    }

    // Add print functionality
    function printDashboard() {
        window.print();
    }

    // Add these functions to window for global access
    window.exportTableData = exportTableData;
    window.printDashboard = printDashboard;

    // Initialize Feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }


}); 

// Fix mobile menu toggle - force menu-open class
$(document).ready(function() {
    // Load saved menu state from localStorage
    function loadMenuState() {
        const savedState = localStorage.getItem('menuCollapsed');
        
        // Get current classes and remove both menu classes first
        let currentClasses = document.body.className;
        currentClasses = currentClasses.replace('menu-collapsed', '').replace('menu-expanded', '').trim();
        
        // Set default state if localStorage is empty
        let shouldBeCollapsed = false;
        if (savedState === 'true') {
            shouldBeCollapsed = true;
        } else if (savedState === 'false') {
            shouldBeCollapsed = false;
        } else {
            // No saved state, use default (expanded)
            shouldBeCollapsed = false;
            localStorage.setItem('menuCollapsed', 'false');
        }
        
        if (shouldBeCollapsed) {
            currentClasses = currentClasses + ' menu-collapsed';
        } else {
            currentClasses = currentClasses + ' menu-expanded';
        }
        
        document.body.className = currentClasses;
        updateToggleIcon();
    }
    
    // Update toggle icon based on menu state
    function updateToggleIcon() {
        // Find the desktop icon (the one with d-none d-xl-block)
        const toggleIcon = $('.modern-nav-toggle svg.d-none.d-xl-block');
        
        if (toggleIcon.length === 0) {
            return;
        }
        
        // Get current classes
        const currentClasses = toggleIcon.attr('class');
        
        if ($('body').hasClass('menu-collapsed')) {
            // Menu collapsed - show disc icon
            toggleIcon.removeClass('feather-circle').addClass('feather-disc');
            toggleIcon.html('<circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="3"></circle>');
        } else {
            // Menu expanded - show circle icon
            toggleIcon.removeClass('feather-disc').addClass('feather-circle');
            toggleIcon.html('<circle cx="12" cy="12" r="10"></circle>');
        }
    }
    
    // Load menu state on page load
    loadMenuState();
    
    // Override menu toggle untuk mobile
    $(document).on('click', '.menu-toggle', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Toggle menu-open class
        $('body').toggleClass('menu-open');
        
        // Toggle sidenav overlay
        if ($('body').hasClass('menu-open')) {
            $('.sidenav-overlay').addClass('show');
        } else {
            $('.sidenav-overlay').removeClass('show');
        }
        
        return false;
    });
    
    // Close menu when clicking overlay
    $(document).on('click', '.sidenav-overlay', function() {
        $('body').removeClass('menu-open');
        $('.sidenav-overlay').removeClass('show');
    });
    
    // Let the original app.js handle modern-nav-toggle clicks
    // Our loadMenuState function will handle loading the saved state
    
    // Override modern-nav-toggle click handler with our own implementation
    $(document).off('click', '.modern-nav-toggle').on('click', '.modern-nav-toggle', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Toggle menu using Vuexy's built-in function
        $.app.menu.toggle();
        
        // Wait a bit then save state
        setTimeout(function() {
            const isCollapsed = $('body').hasClass('menu-collapsed');
            localStorage.setItem('menuCollapsed', isCollapsed.toString());
            
            // Update icon
            updateToggleIcon();
        }, 100);
        
        return false;
    });
}); 

 