/**
 * Cart.js - Xử lý giỏ hàng với AJAX và Animation
 * Không reload trang khi thao tác với giỏ hàng
 */

// Toast notification
function showToast(message, type = 'success') {
    // Xóa toast cũ nếu có
    const existingToast = document.querySelector('.toast-notification');
    if (existingToast) {
        existingToast.remove();
    }

    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    
    let icon = '';
    switch(type) {
        case 'success':
            icon = '<i class="fas fa-check-circle"></i>';
            break;
        case 'error':
            icon = '<i class="fas fa-exclamation-circle"></i>';
            break;
        case 'warning':
            icon = '<i class="fas fa-exclamation-triangle"></i>';
            break;
        case 'info':
            icon = '<i class="fas fa-info-circle"></i>';
            break;
    }
    
    toast.innerHTML = `
        <div class="toast-content">
            ${icon}
            <span>${message}</span>
        </div>
        <div class="toast-progress"></div>
    `;
    
    document.body.appendChild(toast);
    
    // Animation xuất hiện
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Tự động ẩn sau 3 giây
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Animation khi thêm vào giỏ hàng
function flyToCart(element) {
    const cart = document.querySelector('.fa-bag-shopping');
    if (!cart) return;

    const productImg = element.closest('.prod')?.querySelector('img') || element;
    const imgRect = productImg.getBoundingClientRect();
    const cartRect = cart.getBoundingClientRect();

    // Tạo clone của ảnh để bay
    const flyingImg = document.createElement('img');
    flyingImg.src = productImg.src || './assets/img/products/default.jpg';
    flyingImg.className = 'flying-img';
    flyingImg.style.cssText = `
        position: fixed;
        z-index: 10000;
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 50%;
        left: ${imgRect.left}px;
        top: ${imgRect.top}px;
        transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    `;
    
    document.body.appendChild(flyingImg);

    // Animation bay đến giỏ hàng
    setTimeout(() => {
        flyingImg.style.left = `${cartRect.left}px`;
        flyingImg.style.top = `${cartRect.top}px`;
        flyingImg.style.width = '20px';
        flyingImg.style.height = '20px';
        flyingImg.style.opacity = '0.5';
    }, 10);

    // Xóa ảnh bay sau khi animation kết thúc
    setTimeout(() => {
        flyingImg.remove();
        // Animation cho icon giỏ hàng
        cart.classList.add('cart-bounce');
        setTimeout(() => cart.classList.remove('cart-bounce'), 500);
    }, 800);
}

// Cập nhật số lượng trong header (badge)
function updateCartBadge(count) {
    let badge = document.querySelector('.cart-badge');
    const cartIcon = document.querySelector('.fa-bag-shopping');
    
    if (!cartIcon) return;
    
    if (count > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            cartIcon.parentElement.style.position = 'relative';
            cartIcon.parentElement.appendChild(badge);
        }
        badge.textContent = count;
        badge.classList.add('badge-bounce');
        setTimeout(() => badge.classList.remove('badge-bounce'), 300);
    } else if (badge) {
        badge.remove();
    }
}

// AJAX request helper
async function ajaxRequest(action, data = {}) {
    const formData = new FormData();
    formData.append('action', action);
    formData.append('ajax', '1');
    
    for (let key in data) {
        formData.append(key, data[key]);
    }
    
    try {
        const response = await fetch('index.php', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        return await response.json();
    } catch (error) {
        console.error('AJAX Error:', error);
        return { success: false, message: 'Lỗi kết nối!' };
    }
}

// Thêm sản phẩm vào giỏ hàng
async function addToCart(productId, quantity = 1, element = null) {
    // Hiển thị loading
    if (element) {
        element.disabled = true;
        const originalHTML = element.innerHTML;
        element.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        // Animation bay vào giỏ
        flyToCart(element);
        
        const result = await ajaxRequest('add_cart', {
            product_id: productId,
            quantity: quantity
        });
        
        // Khôi phục button
        setTimeout(() => {
            element.innerHTML = originalHTML;
            element.disabled = false;
        }, 500);
        
        if (result.success) {
            showToast(result.message, 'success');
            if (result.cart_count !== undefined) {
                updateCartBadge(result.cart_count);
            }
        } else {
            showToast(result.message, 'error');
        }
    }
}

// Cập nhật số lượng trong giỏ hàng
async function updateCartItem(productId, quantity, row = null) {
    if (row) {
        row.style.opacity = '0.5';
    }
    
    const result = await ajaxRequest('update_cart', {
        product_id: productId,
        quantity: quantity
    });
    
    if (result.success) {
        showToast(result.message, 'success');
        
        // Cập nhật UI mà không reload
        if (result.data) {
            updateCartUI(result.data);
        }
        
        if (row) {
            row.style.opacity = '1';
            row.classList.add('row-updated');
            setTimeout(() => row.classList.remove('row-updated'), 500);
        }
    } else {
        showToast(result.message, 'error');
        if (row) {
            row.style.opacity = '1';
        }
    }
}

// Xóa sản phẩm khỏi giỏ hàng
async function removeCartItem(productId, row = null) {
    if (row) {
        row.classList.add('row-removing');
    }
    
    const result = await ajaxRequest('remove_cart', {
        product_id: productId
    });
    
    if (result.success) {
        showToast(result.message, 'success');
        
        if (row) {
            // Animation xóa row
            row.style.transform = 'translateX(-100%)';
            row.style.opacity = '0';
            setTimeout(() => {
                row.remove();
                // Cập nhật UI
                if (result.data) {
                    updateCartUI(result.data);
                }
                // Kiểm tra nếu giỏ hàng trống
                checkEmptyCart();
            }, 300);
        }
        
        if (result.cart_count !== undefined) {
            updateCartBadge(result.cart_count);
        }
    } else {
        showToast(result.message, 'error');
        if (row) {
            row.classList.remove('row-removing');
        }
    }
}

// Xóa toàn bộ giỏ hàng
async function clearCart() {
    const result = await ajaxRequest('clear_cart');
    
    if (result.success) {
        showToast(result.message, 'success');
        
        // Animation xóa tất cả
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach((row, index) => {
            setTimeout(() => {
                row.style.transform = 'translateX(-100%)';
                row.style.opacity = '0';
            }, index * 100);
        });
        
        setTimeout(() => {
            location.reload();
        }, rows.length * 100 + 300);
        
        updateCartBadge(0);
    } else {
        showToast(result.message, 'error');
    }
}

// Áp dụng mã giảm giá
async function applyCoupon(code) {
    const result = await ajaxRequest('apply_coupon', {
        coupon_code: code
    });
    
    if (result.success) {
        showToast(result.message, 'success');
        if (result.data) {
            updateCartUI(result.data);
        }
        // Reload để hiện coupon đã áp dụng
        setTimeout(() => location.reload(), 500);
    } else {
        showToast(result.message, 'error');
    }
}

// Xóa mã giảm giá
async function removeCoupon() {
    const result = await ajaxRequest('remove_coupon');
    
    if (result.success) {
        showToast(result.message, 'success');
        setTimeout(() => location.reload(), 500);
    } else {
        showToast(result.message, 'error');
    }
}

// Cập nhật UI giỏ hàng
function updateCartUI(data) {
    // Cập nhật tổng tiền
    if (data.total !== undefined) {
        const totalElements = document.querySelectorAll('.cart-total');
        totalElements.forEach(el => {
            el.textContent = formatMoney(data.total);
        });
    }
    
    // Cập nhật final total
    if (data.final_total !== undefined) {
        const finalElements = document.querySelectorAll('.cart-final-total');
        finalElements.forEach(el => {
            el.textContent = formatMoney(data.final_total);
        });
    }
    
    // Cập nhật số lượng sản phẩm
    if (data.count !== undefined) {
        const countElements = document.querySelectorAll('.cart-count');
        countElements.forEach(el => {
            el.textContent = data.count;
        });
        updateCartBadge(data.count);
    }
}

// Format tiền VNĐ
function formatMoney(amount) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
    }).format(amount);
}

// Kiểm tra giỏ hàng trống
function checkEmptyCart() {
    const tbody = document.querySelector('tbody');
    if (tbody && tbody.children.length === 0) {
        setTimeout(() => location.reload(), 300);
    }
}

// Initialize khi DOM loaded
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý form thêm vào giỏ hàng
    document.querySelectorAll('form[data-ajax="add-cart"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const productId = this.querySelector('[name="product_id"]').value;
            const quantity = this.querySelector('[name="quantity"]')?.value || 1;
            const button = this.querySelector('button[type="submit"]');
            addToCart(productId, quantity, button);
        });
    });
    
    // Xử lý nút thêm vào giỏ (không có form)
    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const quantity = this.dataset.quantity || 1;
            addToCart(productId, quantity, this);
        });
    });
    
    // Xử lý nút tăng/giảm số lượng trong cart page
    document.querySelectorAll('.btn-qty-minus').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const input = this.parentElement.querySelector('.qty-input');
            const row = this.closest('tr');
            const productId = this.closest('form').querySelector('[name="product_id"]').value;
            let value = parseInt(input.value) - 1;
            
            if (value >= 1) {
                input.value = value;
                updateCartItem(productId, value, row);
            }
        });
    });

    document.querySelectorAll('.btn-qty-plus').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const input = this.parentElement.querySelector('.qty-input');
            const row = this.closest('tr');
            const productId = this.closest('form').querySelector('[name="product_id"]').value;
            let value = parseInt(input.value) + 1;
            
            if (value <= 99) {
                input.value = value;
                updateCartItem(productId, value, row);
            }
        });
    });
    
    // Xử lý thay đổi input số lượng
    document.querySelectorAll('.qty-input').forEach(input => {
        let timeout;
        input.addEventListener('change', function(e) {
            e.preventDefault();
            clearTimeout(timeout);
            const row = this.closest('tr');
            const productId = this.closest('form').querySelector('[name="product_id"]').value;
            const value = parseInt(this.value);
            
            if (value >= 1 && value <= 99) {
                timeout = setTimeout(() => {
                    updateCartItem(productId, value, row);
                }, 300);
            }
        });
    });
    
    // Xử lý nút xóa sản phẩm
    document.querySelectorAll('.btn-remove-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const row = this.closest('tr');
            const productId = this.closest('form')?.querySelector('[name="product_id"]')?.value || this.dataset.productId;
            removeCartItem(productId, row);
        });
    });
    
    // Xử lý nút xóa tất cả
    document.querySelectorAll('.btn-clear-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')) {
                clearCart();
            }
        });
    });
    
    // Xử lý form coupon
    document.querySelectorAll('form[data-ajax="coupon"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const code = this.querySelector('[name="coupon_code"]').value;
            if (code) {
                applyCoupon(code);
            }
        });
    });
    
    // Xử lý nút xóa coupon
    document.querySelectorAll('.btn-remove-coupon').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            removeCoupon();
        });
    });
});
