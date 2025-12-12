// Enhanced slider functionality
document.addEventListener('DOMContentLoaded', function() {
    // Slider functionality
    const slidesWrapper = document.querySelector('.slides-wrapper');
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.querySelector('.nav-button.prev');
    const nextBtn = document.querySelector('.nav-button.next');
    const dots = document.querySelectorAll('.dot');
    
    if (slidesWrapper && slides.length > 0) {
        let currentSlide = 0;
        const totalSlides = slides.length;
        
        function updateSlider() {
            const slideWidth = slides[0].offsetWidth + 20; // Include gap
            slidesWrapper.style.transform = `translateX(-${currentSlide * slideWidth}px)`;
            
            // Update dots
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }
        
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                updateSlider();
            });
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlider();
            });
        }
        
        // Dot navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                updateSlider();
            });
        });
        
        // Auto-slide
        setInterval(() => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }, 5000);
    }
    
    // Quick view functionality
    const quickViewBtns = document.querySelectorAll('.quick-view-btn');
    quickViewBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productCard = this.closest('.product-card');
            const productImage = productCard.querySelector('.product-image img').src;
            const productBrand = productCard.querySelector('.product-brand').textContent;
            const productCategory = productCard.querySelector('.product-category').textContent;
            const productPrice = productCard.querySelector('.product-price').textContent;
            
            showQuickViewModal(productImage, productBrand, productCategory, productPrice);
        });
    });
    
    // Wishlist functionality
    const wishlistBtns = document.querySelectorAll('.wishlist-btn');
    wishlistBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            this.classList.toggle('active');
            const icon = this.querySelector('i');
            if (this.classList.contains('active')) {
                icon.style.color = '#ff4757';
                showNotification('お気に入りに追加しました');
            } else {
                icon.style.color = '';
                showNotification('お気に入りから削除しました');
            }
        });
    });
    
    // Category sidebar hover effects
    const categoryItems = document.querySelectorAll('.category-list li.has-sub-categories');
    categoryItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.querySelector('i').style.transform = 'rotate(90deg)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.querySelector('i').style.transform = 'rotate(0deg)';
        });
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Quick view modal
function showQuickViewModal(image, brand, category, price) {
    const modal = document.createElement('div');
    modal.className = 'quick-view-modal';
    modal.innerHTML = `
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <button class="modal-close">&times;</button>
            <div class="modal-body">
                <div class="modal-image">
                    <img src="${image}" alt="${brand}">
                </div>
                <div class="modal-info">
                    <h3>${brand}</h3>
                    <p class="category">${category}</p>
                    <p class="price">${price}</p>
                    <div class="modal-actions">
                        <button class="add-to-cart">カートに追加</button>
                        <button class="add-to-wishlist">お気に入りに追加</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Close modal functionality
    const closeBtn = modal.querySelector('.modal-close');
    const overlay = modal.querySelector('.modal-overlay');
    
    function closeModal() {
        modal.remove();
    }
    
    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', closeModal);
    
    // ESC key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
}

// Notification system
function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add CSS for modal and notification
const style = document.createElement('style');
style.textContent = `
    .quick-view-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }
    
    .modal-content {
        position: relative;
        background-color: white;
        border-radius: 10px;
        max-width: 600px;
        width: 90%;
        max-height: 80vh;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    
    .modal-close {
        position: absolute;
        top: 15px;
        right: 15px;
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #666;
        z-index: 1;
    }
    
    .modal-close:hover {
        color: #333;
    }
    
    .modal-body {
        display: flex;
        flex-direction: column;
    }
    
    .modal-image {
        width: 100%;
        height: 300px;
        overflow: hidden;
    }
    
    .modal-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .modal-info {
        padding: 20px;
    }
    
    .modal-info h3 {
        margin: 0 0 10px 0;
        font-size: 20px;
        color: #333;
    }
    
    .modal-info .category {
        color: #666;
        margin: 0 0 10px 0;
    }
    
    .modal-info .price {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin: 0 0 20px 0;
    }
    
    .modal-actions {
        display: flex;
        gap: 10px;
    }
    
    .modal-actions button {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        transition: background-color 0.3s ease;
    }
    
    .add-to-cart {
        background-color: #007bff;
        color: white;
    }
    
    .add-to-cart:hover {
        background-color: #0056b3;
    }
    
    .add-to-wishlist {
        background-color: #f8f9fa;
        color: #333;
        border: 1px solid #ddd;
    }
    
    .add-to-wishlist:hover {
        background-color: #e9ecef;
    }
    
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #333;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        z-index: 10001;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .wishlist-btn.active i {
        color: #ff4757 !important;
    }
    
    @media (max-width: 768px) {
        .modal-body {
            flex-direction: column;
        }
        
        .modal-image {
            height: 200px;
        }
        
        .modal-actions {
            flex-direction: column;
        }
    }
`;

document.head.appendChild(style); 