/**
 * Modern Food Ordering Application JavaScript
 * Handles UI interactions, cart management, API calls, and user experience
 */

// Global variables
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let currentCategory = null;
let searchQuery = '';
let isLoading = false;

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

/**
 * Initialize the application
 */
function initializeApp() {
    setupTheme();
    setupMobileMenu();
    setupEventListeners();
    loadCategories();
    loadMenu();
    updateCartDisplay();
    setupSearch();
    setupScrollAnimations();

    // Show loading animation on page load
    showLoading(false);
}

/**
 * Setup theme (dark/light mode)
 */
function setupTheme() {
    const theme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', theme);

    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
        updateThemeIcon(theme);
    }
}

/**
 * Toggle between light and dark theme
 */
function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';

    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateThemeIcon(newTheme);

    showToast('Theme changed successfully!', 'success');
}

/**
 * Update theme toggle icon
 */
function updateThemeIcon(theme) {
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.innerHTML = theme === 'light' ? '<i class="fas fa-moon"></i>' : '<i class="fas fa-sun"></i>';
    }
}

/**
 * Setup mobile menu toggle
 */
function setupMobileMenu() {
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const navbarLinks = document.querySelector('.navbar-links');

    if (mobileMenuToggle && navbarLinks) {
        mobileMenuToggle.addEventListener('click', function() {
            navbarLinks.classList.toggle('active');
        });
    }
}

/**
 * Setup event listeners
 */
function setupEventListeners() {
    // Cart quantity controls
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('quantity-btn')) {
            handleQuantityChange(e);
        }
    });

    // Search input
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(handleSearch, 300));
    }

    // Category filters
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('category-btn')) {
            handleCategoryFilter(e);
        }
    });

    // Form submissions
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('ajax-form')) {
            e.preventDefault();
            handleFormSubmit(e.target);
        }
    });
}

/**
 * Setup search functionality
 */
function setupSearch() {
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            searchQuery = e.target.value.trim();
            loadMenu();
        }, 300));
    }
}

/**
 * Setup scroll animations
 */
function setupScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.food-card, .dashboard-card').forEach(card => {
        observer.observe(card);
    });
}

/**
 * Load categories from API
 */
async function loadCategories() {
    try {
        showLoading(true);
        const response = await fetch('api/categories.php');
        const categories = await response.json();

        displayCategories(categories);
    } catch (error) {
        console.error('Error loading categories:', error);
        showToast('Failed to load categories', 'error');
    } finally {
        showLoading(false);
    }
}

/**
 * Display categories
 */
function displayCategories(categories) {
    const categoriesContainer = document.getElementById('categories');
    if (!categoriesContainer) return;

    let html = '<button class="category-btn active" data-category="">All</button>';

    categories.forEach(category => {
        html += `<button class="category-btn" data-category="${category.id}">${category.name}</button>`;
    });

    categoriesContainer.innerHTML = html;
}

/**
 * Load menu items from API
 */
async function loadMenu() {
    try {
        showLoading(true);
        const params = new URLSearchParams();
        if (currentCategory) params.append('category', currentCategory);
        if (searchQuery) params.append('search', searchQuery);

        const response = await fetch(`api/menu.php?${params}`);
        const items = await response.json();

        displayMenu(items);
    } catch (error) {
        console.error('Error loading menu:', error);
        showToast('Failed to load menu items', 'error');
    } finally {
        showLoading(false);
    }
}

/**
 * Display menu items
 */
function displayMenu(items) {
    const menuContainer = document.getElementById('menu');
    if (!menuContainer) return;

    if (items.length === 0) {
        menuContainer.innerHTML = `
            <div class="glass-card" style="text-align: center; padding: 3rem;">
                <h3>No items found</h3>
                <p>Try adjusting your search or filter criteria.</p>
            </div>
        `;
        return;
    }

    let html = '';
    items.forEach(item => {
        const inCart = cart.find(cartItem => cartItem.id == item.id);
        const quantity = inCart ? inCart.quantity : 0;

        html += `
            <div class="food-card">
                <div class="food-image">
                    ${item.image ? `<img src="${item.image}" alt="${item.name}">` : '<i class="fas fa-utensils"></i>'}
                </div>
                <div class="food-content">
                    <h3 class="food-title">${item.name}</h3>
                    <p class="food-description">${item.description || 'Delicious food item'}</p>
                    <div class="food-price">₹${item.price}</div>
                    <div class="food-actions">
                        <div class="quantity-controls">
                            <button class="quantity-btn" data-action="decrease" data-id="${item.id}">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" class="quantity-input" value="${quantity}" min="0" data-id="${item.id}" readonly>
                            <button class="quantity-btn" data-action="increase" data-id="${item.id}">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <button class="btn btn-sm" onclick="addToCart(${item.id}, '${item.name}', ${item.price})">
                            <i class="fas fa-cart-plus"></i> Add
                        </button>
                    </div>
                </div>
            </div>
        `;
    });

    menuContainer.innerHTML = html;
}

/**
 * Handle quantity change
 */
function handleQuantityChange(e) {
    const button = e.target.closest('.quantity-btn');
    if (!button) return;

    const action = button.dataset.action;
    const itemId = button.dataset.id;
    const input = document.querySelector(`.quantity-input[data-id="${itemId}"]`);

    if (!input) return;

    let quantity = parseInt(input.value) || 0;

    if (action === 'increase') {
        quantity++;
    } else if (action === 'decrease' && quantity > 0) {
        quantity--;
    }

    input.value = quantity;

    // Update cart
    updateCartItem(itemId, quantity);
}

/**
 * Add item to cart
 */
function addToCart(itemId, name, price) {
    const input = document.querySelector(`.quantity-input[data-id="${itemId}"]`);
    const quantity = parseInt(input.value) || 0;

    if (quantity <= 0) {
        showToast('Please select quantity first', 'info');
        return;
    }

    const existingItem = cart.find(item => item.id == itemId);

    if (existingItem) {
        existingItem.quantity = quantity;
    } else {
        cart.push({
            id: itemId,
            name: name,
            price: price,
            quantity: quantity
        });
    }

    saveCart();
    updateCartDisplay();
    showToast(`${name} added to cart!`, 'success');

    // Animate cart icon
    animateCartIcon();
}

/**
 * Update cart item quantity
 */
function updateCartItem(itemId, quantity) {
    const itemIndex = cart.findIndex(item => item.id == itemId);

    if (quantity > 0) {
        if (itemIndex >= 0) {
            cart[itemIndex].quantity = quantity;
        } else {
            // This shouldn't happen in normal flow, but handle it
            const item = getItemById(itemId);
            if (item) {
                cart.push({...item, quantity: quantity});
            }
        }
    } else {
        if (itemIndex >= 0) {
            cart.splice(itemIndex, 1);
        }
    }

    saveCart();
    updateCartDisplay();
}

/**
 * Remove item from cart
 */
function removeFromCart(itemId) {
    cart = cart.filter(item => item.id != itemId);
    saveCart();
    updateCartDisplay();
    showToast('Item removed from cart', 'info');
}

/**
 * Save cart to localStorage
 */
function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
}

/**
 * Update cart display
 */
function updateCartDisplay() {
    updateCartBadge();
    updateCartItems();
    updateCartTotal();
}

/**
 * Update cart badge
 */
function updateCartBadge() {
    const cartBadge = document.getElementById('cart-count');
    if (cartBadge) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartBadge.textContent = totalItems;
        cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
}

/**
 * Update cart items display
 */
function updateCartItems() {
    const cartContainer = document.getElementById('cart-items');
    if (!cartContainer) return;

    if (cart.length === 0) {
        cartContainer.innerHTML = `
            <div class="glass-card" style="text-align: center; padding: 3rem;">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: var(--gray-500); margin-bottom: 1rem;"></i>
                <h3>Your cart is empty</h3>
                <p>Add some delicious items to get started!</p>
            </div>
        `;
        return;
    }

    let html = '';
    cart.forEach(item => {
        const total = item.price * item.quantity;
        html += `
            <div class="cart-item">
                <div class="cart-item-image">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="cart-item-details">
                    <h4 class="cart-item-title">${item.name}</h4>
                    <div class="cart-item-price">₹${item.price} × ${item.quantity} = ₹${total}</div>
                </div>
                <div class="cart-item-controls">
                    <button class="quantity-btn" onclick="updateCartQuantity(${item.id}, ${item.quantity - 1})">
                        <i class="fas fa-minus"></i>
                    </button>
                    <span>${item.quantity}</span>
                    <button class="quantity-btn" onclick="updateCartQuantity(${item.id}, ${item.quantity + 1})">
                        <i class="fas fa-plus"></i>
                    </button>
                    <button class="btn btn-sm btn-outline" onclick="removeFromCart(${item.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });

    cartContainer.innerHTML = html;
}

/**
 * Update cart quantity
 */
function updateCartQuantity(itemId, newQuantity) {
    if (newQuantity <= 0) {
        removeFromCart(itemId);
        return;
    }

    const item = cart.find(item => item.id == itemId);
    if (item) {
        item.quantity = newQuantity;
        saveCart();
        updateCartDisplay();
    }
}

/**
 * Update cart total
 */
function updateCartTotal() {
    const cartTotal = document.getElementById('cart-total');
    if (!cartTotal) return;

    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    cartTotal.innerHTML = `
        <div class="cart-total">
            <h3>Total Amount</h3>
            <div class="amount">₹${total}</div>
        </div>
    `;
}

/**
 * Handle category filter
 */
function handleCategoryFilter(e) {
    const categoryBtn = e.target.closest('.category-btn');
    if (!categoryBtn) return;

    // Remove active class from all buttons
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    // Add active class to clicked button
    categoryBtn.classList.add('active');

    // Update current category
    currentCategory = categoryBtn.dataset.category || null;

    // Reload menu
    loadMenu();
}

/**
 * Handle search
 */
function handleSearch(e) {
    searchQuery = e.target.value.trim();
    loadMenu();
}

/**
 * Handle form submission
 */
async function handleFormSubmit(form) {
    const formData = new FormData(form);
    const action = form.action;

    try {
        showLoading(true);

        const response = await fetch(action, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showToast(result.message, 'success');

            // Handle redirects
            if (result.redirect) {
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 1500);
            }

            // Reset form
            form.reset();
        } else {
            showToast(result.message || 'An error occurred', 'error');
        }
    } catch (error) {
        console.error('Form submission error:', error);
        showToast('An error occurred. Please try again.', 'error');
    } finally {
        showLoading(false);
    }
}

/**
 * Place order
 */
async function placeOrder() {
    if (cart.length === 0) {
        showToast('Your cart is empty!', 'info');
        return;
    }

    // Get delivery address if required
    const deliveryAddress = document.getElementById('delivery-address')?.value;
    const paymentMethod = document.getElementById('payment-method')?.value || 'cash';

    try {
        showLoading(true);

        const response = await fetch('api/place_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                cart: cart,
                delivery_address: deliveryAddress,
                payment_method: paymentMethod
            })
        });

        const result = await response.json();

        if (result.success) {
            showToast('Order placed successfully!', 'success');

            // Clear cart
            cart = [];
            saveCart();
            updateCartDisplay();

            // Redirect to order tracking
            setTimeout(() => {
                window.location.href = `order_tracking.php?order_id=${result.order_id}`;
            }, 1500);
        } else {
            showToast(result.message || 'Failed to place order', 'error');
        }
    } catch (error) {
        console.error('Order placement error:', error);
        showToast('Failed to place order. Please try again.', 'error');
    } finally {
        showLoading(false);
    }
}

/**
 * Show loading animation
 */
function showLoading(show) {
    const loadingElements = document.querySelectorAll('.loading');
    loadingElements.forEach(el => {
        el.style.display = show ? 'inline-block' : 'none';
    });

    isLoading = show;
}

/**
 * Show toast notification
 */
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        // Create toast container if it doesn't exist
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <div class="toast-message">${message}</div>
        <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
    `;

    document.getElementById('toast-container').appendChild(toast);

    // Show toast
    setTimeout(() => toast.classList.add('show'), 100);

    // Auto remove after 5 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

/**
 * Animate cart icon
 */
function animateCartIcon() {
    const cartIcon = document.querySelector('.cart-badge');
    if (cartIcon) {
        cartIcon.classList.add('pulse');
        setTimeout(() => cartIcon.classList.remove('pulse'), 1000);
    }
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
    };
}

/**
 * Get item by ID (helper function)
 */
function getItemById(itemId) {
    // This would normally come from the menu data
    // For now, return a placeholder
    return {
        id: itemId,
        name: 'Unknown Item',
        price: 0
    };
}

/**
 * Initialize cart from localStorage on page load
 */
function initializeCart() {
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    updateCartDisplay();
}

// Export functions for global use
window.addToCart = addToCart;
window.removeFromCart = removeFromCart;
window.updateCartQuantity = updateCartQuantity;
window.placeOrder = placeOrder;
window.toggleTheme = toggleTheme;