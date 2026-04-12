/**
 * MONOCHROME POD Store - Snipcart Integration
 * Cart functionality and event handlers
 */

// Snipcart Events
document.addEventListener('snipcart.ready', function() {
    // Listen for item added to cart
    Snipcart.events.on('item.added', function(item) {
        console.log('Item added:', item.name);
        showNotification('Added to cart: ' + item.name);
    });

    // Listen for item removed from cart
    Snipcart.events.on('item.removed', function(item) {
        console.log('Item removed:', item.name);
    });

    // Listen for order completed
    Snipcart.events.on('order.completed', function(order) {
        console.log('Order completed:', order.token);
        // You can add analytics tracking here
        // gtag('event', 'purchase', { ... });
    });

    // Update cart count in navbar
    updateCartCount();
    Snipcart.events.on('cart.updated', updateCartCount);
});

/**
 * Updates the cart item count badge in the navigation
 */
function updateCartCount() {
    const countElements = document.querySelectorAll('.snipcart-items-count');
    if (typeof Snipcart !== 'undefined') {
        const count = Snipcart.store.getItemCount();
        countElements.forEach(el => {
            el.textContent = count > 0 ? count : '0';
        });
    }
}

/**
 * Shows a temporary notification
 * @param {string} message - Message to display
 */
function showNotification(message) {
    // Remove any existing notification
    const existing = document.querySelector('.cart-notification');
    if (existing) {
        existing.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = 'cart-notification';
    notification.innerHTML = `
        <span>${message}</span>
        <button class="notification-close">&times;</button>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #000;
        color: #fff;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 10000;
        animation: slideIn 0.3s ease;
        font-family: 'Inter', sans-serif;
        font-size: 0.875rem;
    `;

    // Add animation styles
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .notification-close {
            background: transparent;
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: 1.25rem;
            padding: 0;
            line-height: 1;
        }
    `;
    document.head.appendChild(style);

    // Add to DOM
    document.body.appendChild(notification);

    // Close button handler
    notification.querySelector('.notification-close').addEventListener('click', () => {
        notification.remove();
    });

    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 300);
        }
    }, 3000);
}

/**
 * Handles Add to Cart button clicks with custom options
 */
function initAddToCartButtons() {
    const addToCartButtons = document.querySelectorAll('.snipcart-add-item');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Get size if applicable
            const sizeBtn = document.querySelector('.size-btn.active');
            const colorBtn = document.querySelector('.color-btn.active');
            const quantityInput = document.getElementById('quantity');
            
            // Build custom fields for Snipcart
            if (sizeBtn) {
                const size = sizeBtn.dataset.size;
                this.setAttribute('data-item-custom1-value', size);
            }
            
            if (colorBtn) {
                const color = colorBtn.dataset.color;
                this.setAttribute('data-item-custom2-value', color);
            }
            
            if (quantityInput) {
                const quantity = parseInt(quantityInput.value, 10) || 1;
                this.setAttribute('data-item-quantity', quantity);
            }
        });
    });
}

/**
 * Initialize filter buttons on shop page
 */
function initFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productsGrid = document.getElementById('products-grid');
    
    if (!filterButtons.length || !productsGrid) return;
    
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active state
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            const products = productsGrid.querySelectorAll('.product-card');
            
            products.forEach(product => {
                if (filter === 'all') {
                    product.style.display = 'block';
                } else {
                    const category = product.dataset.category;
                    product.style.display = category === filter ? 'block' : 'none';
                }
            });
        });
    });
}

/**
 * Initialize sorting on shop page
 */
function initSorting() {
    const sortSelect = document.getElementById('sort');
    const productsGrid = document.getElementById('products-grid');
    
    if (!sortSelect || !productsGrid) return;
    
    sortSelect.addEventListener('change', function() {
        const sortBy = this.value;
        const products = Array.from(productsGrid.querySelectorAll('.product-card'));
        
        products.sort((a, b) => {
            switch (sortBy) {
                case 'price-low':
                    return parseInt(a.dataset.price) - parseInt(b.dataset.price);
                case 'price-high':
                    return parseInt(b.dataset.price) - parseInt(a.dataset.price);
                case 'newest':
                    // Assuming products are in DOM order for newest
                    return 0;
                default:
                    return 0;
            }
        });
        
        // Re-append in sorted order
        products.forEach(product => productsGrid.appendChild(product));
    });
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    initAddToCartButtons();
    initFilters();
    initSorting();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        updateCartCount,
        showNotification,
        initAddToCartButtons,
        initFilters,
        initSorting
    };
}