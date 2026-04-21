// PaperBoat Academy JavaScript

// Utility Functions
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close" aria-label="Close notification">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        padding: 1rem;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 400px;
    `;
    
    // Set background color based on type
    const colors = {
        success: 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
        error: 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)',
        info: 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)'
    };
    
    notification.style.background = colors[type] || colors.info;
    notification.style.color = 'white';
    
    // Add to DOM
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Add close functionality
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 300);
    });
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

document.addEventListener('DOMContentLoaded', function() {
    // Premium header scroll effect
    const navbar = document.querySelector('.navbar');
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Mobile menu toggle
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            mobileMenuToggle.classList.toggle('active');
            
            // Prevent body scroll when menu is open
            if (navMenu.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });
    }
    
    // Premium search overlay
    const searchToggle = document.querySelector('.search-toggle');
    const searchOverlay = document.querySelector('.search-overlay');
    const searchClose = document.querySelector('.search-close');
    const searchInput = document.querySelector('#search-input');
    
    function openSearch() {
        searchOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            searchInput.focus();
        }, 300);
    }
    
    function closeSearch() {
        searchOverlay.classList.remove('active');
        document.body.style.overflow = '';
        searchInput.value = '';
    }
    
    if (searchToggle) {
        searchToggle.addEventListener('click', openSearch);
    }
    
    if (searchClose) {
        searchClose.addEventListener('click', closeSearch);
    }
    
    // Close search on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && searchOverlay.classList.contains('active')) {
            closeSearch();
        }
    });
    
    // Close search on overlay click
    searchOverlay.addEventListener('click', function(e) {
        if (e.target === searchOverlay) {
            closeSearch();
        }
    });
    
    // Scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    
    // Observe all fade-in elements
    const fadeElements = document.querySelectorAll('.fade-in');
    fadeElements.forEach(element => {
        observer.observe(element);
    });
    
    // Smooth scroll for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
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
    
    // Video play functionality
    const videoThumbnails = document.querySelectorAll('.video-thumbnail');
    videoThumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            // This would open a modal or navigate to the video page
            console.log('Play video clicked');
        });
    });
    
    // Premium Category Card Interactions
    const categoryCards = document.querySelectorAll('.category-card-premium');
    categoryCards.forEach(card => {
        card.addEventListener('click', function(e) {
            // Check if clicked on the link itself
            if (e.target.closest('.category-link')) {
                return; // Let the link handle navigation
            }
            
            // Navigate to category page or filter courses
            const categoryTitle = this.querySelector('h3').textContent;
            const categorySlug = categoryTitle.toLowerCase().replace(/\s+/g, '-');
            window.location.href = `${window.location.origin}/courses?category=${categorySlug}`;
        });
        
        // Add hover effect for background image
        card.addEventListener('mouseenter', function() {
            const bg = this.querySelector('.category-background');
            if (bg) {
                bg.style.transform = 'scale(1.1)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const bg = this.querySelector('.category-background');
            if (bg) {
                bg.style.transform = 'scale(1)';
            }
        });
        
        // Add ripple effect on click
        card.addEventListener('click', function(e) {
            const ripple = document.createElement('div');
            ripple.className = 'ripple';
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple 0.6s linear;
                pointer-events: none;
            `;
            
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    
    // Category Stats Counter Animation
    const statNumbers = document.querySelectorAll('.stat-number');
    const statsObserverOptions = {
        threshold: 0.5,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const statsObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const stat = entry.target;
                const finalText = stat.textContent;
                const hasPlus = finalText.includes('+');
                const hasPercent = finalText.includes('%');
                const finalNumber = parseInt(finalText.replace(/\D/g, ''));
                
                if (!isNaN(finalNumber)) {
                    let currentNumber = 0;
                    const increment = finalNumber / 50;
                    const timer = setInterval(() => {
                        currentNumber += increment;
                        if (currentNumber >= finalNumber) {
                            currentNumber = finalNumber;
                            clearInterval(timer);
                        }
                        
                        let displayText = Math.floor(currentNumber).toString();
                        if (hasPlus) displayText += '+';
                        if (hasPercent) displayText += '%';
                        
                        stat.textContent = displayText;
                    }, 30);
                }
                
                statsObserver.unobserve(stat);
            }
        });
    }, statsObserverOptions);
    
    statNumbers.forEach(stat => {
        statsObserver.observe(stat);
    });
    
    // Premium Feature Cards Interactions
    const premiumFeatureCards = document.querySelectorAll('.feature-card-premium');
    premiumFeatureCards.forEach(card => {
        card.addEventListener('click', function(e) {
            // Check if clicked on the link itself
            if (e.target.closest('.feature-link')) {
                return; // Let the link handle navigation
            }
            
            // Navigate to feature detail page
            const featureTitle = this.querySelector('h3').textContent;
            const featureSlug = featureTitle.toLowerCase().replace(/\s+/g, '-');
            window.location.href = `${window.location.origin}/features#${featureSlug}`;
        });
        
        // Add parallax effect on mouse move
        card.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px) scale(1.02)`;
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(0) scale(1)';
        });
        
        // Add ripple effect on click
        card.addEventListener('click', function(e) {
            const ripple = document.createElement('div');
            ripple.className = 'feature-ripple';
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(102, 126, 234, 0.3);
                transform: scale(0);
                animation: featureRipple 0.8s linear;
                pointer-events: none;
                z-index: 1;
            `;
            
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 800);
        });
    });
    
    // Feature Stats Counter Animation
    const featureStats = document.querySelectorAll('.stat-value');
    const featureObserverOptions = {
        threshold: 0.5,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const featureStatsObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const stat = entry.target;
                const text = stat.textContent;
                
                // Skip if it's not a number or contains special formatting
                if (!/^\d+/.test(text)) return;
                
                const finalText = text;
                const hasPlus = finalText.includes('+');
                const hasPercent = finalText.includes('%');
                const isAI = finalText.toUpperCase() === 'AI';
                
                if (!isAI) {
                    const finalNumber = parseInt(finalText.replace(/\D/g, ''));
                    
                    if (!isNaN(finalNumber)) {
                        let currentNumber = 0;
                        const increment = finalNumber / 40;
                        const timer = setInterval(() => {
                            currentNumber += increment;
                            if (currentNumber >= finalNumber) {
                                currentNumber = finalNumber;
                                clearInterval(timer);
                            }
                            
                            let displayText = Math.floor(currentNumber).toString();
                            if (hasPlus) displayText += '+';
                            if (hasPercent) displayText += '%';
                            
                            stat.textContent = displayText;
                        }, 25);
                    }
                }
                
                featureStatsObserver.unobserve(stat);
            }
        });
    }, featureObserverOptions);
    
    featureStats.forEach(stat => {
        featureStatsObserver.observe(stat);
    });
    
    // Form validation (if needed)
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Basic validation can be added here
        });
    });
    
    // Footer Newsletter Form
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('input[type="email"]');
            const submitBtn = this.querySelector('.btn');
            const email = emailInput.value.trim();
            
            if (!email) {
                showNotification('Please enter your email address', 'error');
                return;
            }
            
            if (!isValidEmail(email)) {
                showNotification('Please enter a valid email address', 'error');
                return;
            }
            
            // Show loading state
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span style="display: inline-block; animation: spin 1s linear infinite;">...</span>';
            submitBtn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                showNotification('Thank you for subscribing! Check your email for confirmation.', 'success');
                emailInput.value = '';
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 1500);
        });
    }
    
    // Footer Social Links Analytics
    const socialLinks = document.querySelectorAll('.social-icon');
    socialLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const platform = this.getAttribute('aria-label');
            if (platform) {
                // Track social media clicks (analytics)
                console.log(`Social media click: ${platform}`);
            }
        });
    });
    
    // Footer Links Tracking
    const footerLinks = document.querySelectorAll('.footer-section a');
    footerLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const linkText = this.textContent.trim();
            // Track footer link clicks (analytics)
            console.log(`Footer link click: ${linkText}`);
        });
    });
    
    // Enhanced Features Section Interactions
    const enhancedFeatureCards = document.querySelectorAll('.feature-card-premium');
    const videoPlayBtns = document.querySelectorAll('.video-play-btn');
    const demoBtns = document.querySelectorAll('.feature-demo-btn');
    
    // Video Play Functionality
    videoPlayBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const card = this.closest('.feature-card-premium');
            const video = card.querySelector('.feature-video');
            const overlay = card.querySelector('.video-overlay');
            
            if (video.paused) {
                video.play();
                overlay.style.opacity = '0';
                this.innerHTML = `
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="6" y="4" width="4" height="16"></rect>
                        <rect x="14" y="4" width="4" height="16"></rect>
                    </svg>
                `;
                this.setAttribute('aria-label', 'Pause video');
            } else {
                video.pause();
                overlay.style.opacity = '1';
                this.innerHTML = `
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                    </svg>
                `;
                this.setAttribute('aria-label', 'Play video');
            }
        });
    });
    
    // Demo Button Functionality
    demoBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const feature = this.getAttribute('data-feature');
            showNotification(`Opening demo for ${feature.replace('-', ' ')}...`, 'info');
            
            // Simulate opening demo modal or page
            setTimeout(() => {
                showNotification('Demo loaded successfully!', 'success');
            }, 1500);
        });
    });
    
    // Enhanced Feature Cards with 3D Effects
    featureCards.forEach(card => {
        card.addEventListener('click', function(e) {
            // Check if clicked on interactive elements
            if (e.target.closest('.video-play-btn') || 
                e.target.closest('.feature-demo-btn') || 
                e.target.closest('.feature-link')) {
                return; // Let those elements handle their own clicks
            }
            
            // Navigate to feature detail page
            const featureTitle = this.querySelector('h3').textContent;
            const featureSlug = featureTitle.toLowerCase().replace(/\s+/g, '-');
            window.location.href = `${window.location.origin}/features#${featureSlug}`;
        });
        
        // Enhanced 3D mouse tracking
        card.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 15;
            const rotateY = (centerX - x) / 15;
            
            this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-12px) scale(1.02)`;
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(0) scale(1)';
        });
        
        // Add advanced ripple effect
        card.addEventListener('click', function(e) {
            const ripple = document.createElement('div');
            ripple.className = 'feature-ripple-enhanced';
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(102, 126, 234, 0.4) 0%, rgba(102, 126, 234, 0.1) 70%, transparent 100%);
                transform: scale(0);
                animation: enhancedRipple 1s ease-out;
                pointer-events: none;
                z-index: 10;
            `;
            
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height) * 2;
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 1000);
        });
    });
    
    // Header Stats Counter Animation
    const headerStats = document.querySelectorAll('.header-stat .stat-number');
    const headerObserverOptions = {
        threshold: 0.5,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const headerStatsObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const stat = entry.target;
                const finalText = stat.textContent;
                const hasPlus = finalText.includes('+');
                const hasPercent = finalText.includes('%');
                
                if (!hasPercent) {
                    const finalNumber = parseInt(finalText.replace(/\D/g, ''));
                    
                    if (!isNaN(finalNumber)) {
                        let currentNumber = 0;
                        const increment = finalNumber / 30;
                        const timer = setInterval(() => {
                            currentNumber += increment;
                            if (currentNumber >= finalNumber) {
                                currentNumber = finalNumber;
                                clearInterval(timer);
                            }
                            
                            let displayText = Math.floor(currentNumber).toString();
                            if (hasPlus) displayText += '+';
                            
                            stat.textContent = displayText;
                        }, 40);
                    }
                }
                
                headerStatsObserver.unobserve(stat);
            }
        });
    }, headerObserverOptions);
    
    headerStats.forEach(stat => {
        headerStatsObserver.observe(stat);
    });
    
    // Contact Page Functionality
    const contactForm = document.getElementById('contactForm');
    const clearFormBtn = document.getElementById('clearForm');
    const messageTextarea = document.getElementById('message');
    const charCount = document.getElementById('charCount');
    const faqItems = document.querySelectorAll('.faq-item');
    const methodBtns = document.querySelectorAll('.method-btn');
    
    // Character counter for message
    if (messageTextarea && charCount) {
        messageTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            if (length > 1000) {
                this.value = this.value.substring(0, 1000);
                charCount.textContent = 1000;
            }
            
            if (length > 900) {
                charCount.style.color = '#ef4444';
            } else if (length > 800) {
                charCount.style.color = '#f59e0b';
            } else {
                charCount.style.color = '#999';
            }
        });
    }
    
    // FAQ Accordion
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');
        
        question.addEventListener('click', function() {
            const isActive = item.classList.contains('active');
            
            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });
            
            // Toggle current item
            item.classList.toggle('active');
        });
    });
    
    // Contact Method Buttons
    methodBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const method = this.getAttribute('data-method');
            
            switch(method) {
                case 'email':
                    window.location.href = 'mailto:support@paperboatacademy.com';
                    break;
                case 'chat':
                    showNotification('Opening live chat...', 'info');
                    setTimeout(() => {
                        showNotification('Chat support is now available!', 'success');
                    }, 1000);
                    break;
                case 'phone':
                    window.location.href = 'tel:+1234567890';
                    break;
            }
        });
    });
    
    // Contact Form Validation and Submission
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear previous errors
            const errorElements = contactForm.querySelectorAll('.form-group.error');
            errorElements.forEach(element => {
                element.classList.remove('error');
            });
            
            let isValid = true;
            
            // Validate required fields
            const requiredFields = ['firstName', 'lastName', 'email', 'subject', 'message'];
            requiredFields.forEach(fieldName => {
                const field = contactForm.querySelector(`[name="${fieldName}"]`);
                if (!field || !field.value.trim()) {
                    field.closest('.form-group').classList.add('error');
                    isValid = false;
                }
            });
            
            // Validate email format
            const emailField = contactForm.querySelector('[name="email"]');
            if (emailField && emailField.value.trim()) {
                if (!isValidEmail(emailField.value.trim())) {
                    emailField.closest('.form-group').classList.add('error');
                    isValid = false;
                }
            }
            
            // Validate phone format (if provided)
            const phoneField = contactForm.querySelector('[name="phone"]');
            if (phoneField && phoneField.value.trim()) {
                const phoneRegex = /^[\d\s\-\+\(\)]+$/;
                if (!phoneRegex.test(phoneField.value.trim())) {
                    phoneField.closest('.form-group').classList.add('error');
                    isValid = false;
                }
            }
            
            if (!isValid) {
                showNotification('Please fill in all required fields correctly.', 'error');
                return;
            }
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <span style="display: inline-block; animation: spin 1s linear infinite;">...</span>
                <?php _e('Sending...', 'papaerboat'); ?>
            `;
            submitBtn.disabled = true;
            
            // Collect form data
            const formData = new FormData(contactForm);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });
            
            // Simulate form submission
            setTimeout(() => {
                showNotification('Message sent successfully! We\'ll get back to you soon.', 'success');
                
                // Reset form
                contactForm.reset();
                if (charCount) {
                    charCount.textContent = '0';
                }
                
                // Restore button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Log form data (in production, this would be sent to a server)
                console.log('Contact form submitted:', data);
            }, 2000);
        });
    }
    
    // Clear Form Button
    if (clearFormBtn) {
        clearFormBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear the form?')) {
                contactForm.reset();
                if (charCount) {
                    charCount.textContent = '0';
                }
                
                // Clear all errors
                const errorElements = contactForm.querySelectorAll('.form-group.error');
                errorElements.forEach(element => {
                    element.classList.remove('error');
                });
                
                showNotification('Form cleared successfully.', 'info');
            }
        });
    }
    
    // Add real-time validation
    const formInputs = document.querySelectorAll('.contact-form input, .contact-form select, .contact-form textarea');
    formInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const formGroup = this.closest('.form-group');
            if (this.hasAttribute('required') && !this.value.trim()) {
                formGroup.classList.add('error');
            } else if (this.type === 'email' && this.value.trim() && !isValidEmail(this.value.trim())) {
                formGroup.classList.add('error');
            } else {
                formGroup.classList.remove('error');
            }
        });
        
        input.addEventListener('input', function() {
            const formGroup = this.closest('.form-group');
            if (formGroup.classList.contains('error')) {
                formGroup.classList.remove('error');
            }
        });
    });
    
    // About Page Functionality
    const aboutStats = document.querySelectorAll('.about-hero .stat-number');
    const aboutObserverOptions = {
        threshold: 0.5,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const aboutStatsObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const stat = entry.target;
                const target = parseInt(stat.getAttribute('data-target'));
                
                if (!isNaN(target)) {
                    let currentNumber = 0;
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        currentNumber += increment;
                        if (currentNumber >= target) {
                            currentNumber = target;
                            clearInterval(timer);
                        }
                        
                        stat.textContent = Math.floor(currentNumber).toLocaleString();
                    }, 40);
                }
                
                aboutStatsObserver.unobserve(stat);
            }
        });
    }, aboutObserverOptions);
    
    aboutStats.forEach(stat => {
        aboutStatsObserver.observe(stat);
    });
    
    // Courses Page Functionality
    const courseSearch = document.getElementById('courseSearch');
    const categoryBtns = document.querySelectorAll('.category-btn');
    const courseCards = document.querySelectorAll('.course-card');
    const loadMoreBtn = document.getElementById('loadMoreCourses');
    const previewBtns = document.querySelectorAll('.preview-btn');
    const enrollBtns = document.querySelectorAll('.enroll-btn');
    const pathBtns = document.querySelectorAll('.path-btn');
    
    // Course Search
    if (courseSearch) {
        courseSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            courseCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const description = card.querySelector('p').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
    
    // Category Filter
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            categoryBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const category = this.getAttribute('data-category');
            
            courseCards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
    
    // Preview Buttons
    previewBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const courseName = this.getAttribute('data-course');
            showNotification(`Opening preview for ${courseName}...`, 'info');
            
            setTimeout(() => {
                showNotification('Course preview loaded!', 'success');
            }, 1500);
        });
    });
    
    // Enroll Buttons
    enrollBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const courseName = this.getAttribute('data-course');
            showNotification(`Enrolling in ${courseName}...`, 'info');
            
            setTimeout(() => {
                showNotification('Successfully enrolled! Check your dashboard.', 'success');
            }, 1500);
        });
    });
    
    // Path Buttons
    pathBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            showNotification('Loading learning path details...', 'info');
            
            setTimeout(() => {
                showNotification('Learning path loaded!', 'success');
            }, 1000);
        });
    });
    
    // Load More Button
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            showNotification('Loading more courses...', 'info');
            
            setTimeout(() => {
                showNotification('More courses loaded!', 'success');
            }, 1500);
        });
    }
    
    // Sticky header shadow on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 10) {
            navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.05)';
        }
    });
    
    // Add loading states for buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.classList.contains('loading')) {
                e.preventDefault();
                return;
            }
            
            // Add loading state if needed
            // this.classList.add('loading');
        });
    });
});

// Additional utility functions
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

// Responsive menu handling
function handleResponsiveMenu() {
    const navMenu = document.querySelector('.nav-menu');
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    
    if (window.innerWidth > 768) {
        navMenu.classList.remove('active');
        mobileMenuToggle.classList.remove('active');
    }
}

window.addEventListener('resize', debounce(handleResponsiveMenu, 250));
