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

    // Add loading animation to buttons (exclude submit buttons, form buttons, and ANY buttons inside modals)
    document.querySelectorAll('.btn:not([type="submit"]):not(.btn-submit):not(.btn-primary[type="submit"])').forEach(function(button) {
        button.addEventListener('click', function(e) {
            // Ignore any button inside Bootstrap modals to prevent blocking modal close actions
            const isInModal = !!this.closest('.modal');
            if (isInModal) {
                return;
            }

            // Only apply to navigation buttons, not form submit buttons
            if (this.type !== 'submit' && !this.closest('form') && !this.classList.contains('btn-primary')) {
                if (!this.classList.contains('btn-sm')) {
                    // Skip buttons that use SweetAlert2 confirmation
                    if (this.onclick && this.onclick.toString().includes('confirm')) {
                        return;
                    }

                    // Also skip explicit modal dismiss buttons
                    if (this.getAttribute('data-dismiss') === 'modal' || this.getAttribute('data-bs-dismiss') === 'modal' || this.classList.contains('close') || this.classList.contains('btn-close')) {
                        return;
                    }

                    // Store original content
                    this.setAttribute('data-original-content', this.innerHTML);
                    // this.innerHTML = '<span class="loading-spinner"></span> Loading...';
                    this.innerHTML = '<span class="loading-spinner"></span> ...';
                    this.disabled = true;

                    // Reset button after a short delay for links that open in new window
                    if (this.tagName === 'A' && (this.getAttribute('target') === '_blank' || (this.getAttribute('href') || '').includes('print'))) {
                        setTimeout(() => {
                            this.innerHTML = this.getAttribute('data-original-content');
                            this.disabled = false;
                        }, 1000);
                    }
                }
            }
        });
    });
    
    // Handle dropdown menu items (like print links)
    document.querySelectorAll('.dropdown-item[href*="print"], .dropdown-item[target="_blank"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            // Store original content
            this.setAttribute('data-original-content', this.innerHTML);
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
            this.style.pointerEvents = 'none';
            
            // Reset after delay
            setTimeout(() => {
                this.innerHTML = this.getAttribute('data-original-content');
                this.style.pointerEvents = '';
            }, 1000);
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

    // Feather icons are initialized in layout admin
    // No need to initialize here to avoid conflicts


});

// Fix mobile menu toggle - force menu-open class
$(document).ready(function() {
    // Let Vuexy handle menu state naturally

    // Let Vuexy handle icon updates naturally

    // Let Vuexy handle everything naturally
    
    // Select2 Safe Initialization Helper
    function safeSelect2(selector, options) {
        if (typeof $.fn.select2 !== 'undefined') {
            return $(selector).select2(options);
        } else {
            console.warn('Select2 library not loaded. Skipping Select2 initialization for:', selector);
            return $(selector);
        }
    }
    
    // Select2 initialization with error handling
    if (typeof $.fn.select2 !== 'undefined') {
        $(document).on('select2:open', () => {
            const searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) {
                searchField.focus();
            }
        });

        safeSelect2('.select-two', {
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: function() {
                return $(this).data('placeholder') || 'Pilih opsi...';
            }
        });
    } else {
        console.warn('Select2 library not loaded. Select2 functionality will be disabled.');
    }
    
    // Make safeSelect2 available globally for other scripts
    window.safeSelect2 = safeSelect2;
});

