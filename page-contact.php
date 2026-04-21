<?php
/*
Template Name: Contact Page
*/

get_header(); ?>

<!-- Enhanced Contact Hero Section -->
<section class="contact-hero" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%), url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed;">
    <!-- Animated Background Elements -->
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
    </div>
    
    <div class="container">
        <div class="contact-hero-content fade-in">
            <div class="contact-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                <?php _e('GET IN TOUCH', 'papaerboat'); ?>
            </div>
            <h1><?php _e('We\'re Here to Help You Succeed', 'papaerboat'); ?></h1>
            <p><?php _e('Connect with our award-winning support team and discover why thousands of students trust PaperBoat Academy for their educational journey.', 'papaerboat'); ?></p>
            
            <div class="contact-hero-features">
                <div class="hero-feature">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3><?php _e('24/7 Support', 'papaerboat'); ?></h3>
                        <p><?php _e('Round-the-clock assistance', 'papaerboat'); ?></p>
                    </div>
                </div>
                <div class="hero-feature">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1 0-20v-.92a10 10 0 0 1 0 20z"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3><?php _e('Quick Response', 'papaerboat'); ?></h3>
                        <p><?php _e('Under 1 hour response time', 'papaerboat'); ?></p>
                    </div>
                </div>
                <div class="hero-feature">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3><?php _e('Expert Team', 'papaerboat'); ?></h3>
                        <p><?php _e('98% satisfaction rate', 'papaerboat'); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="hero-cta">
                <div class="cta-item">
                    <div class="cta-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <div class="cta-text">
                        <strong><?php _e('Email Us', 'papaerboat'); ?></strong>
                        <span>support@paperboatacademy.com</span>
                    </div>
                </div>
                <div class="cta-item">
                    <div class="cta-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div class="cta-text">
                        <strong><?php _e('Call Us', 'papaerboat'); ?></strong>
                        <span>+1 (234) 567-890</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Contact Options Section -->
<section class="contact-options section">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('CONTACT OPTIONS', 'papaerboat'); ?></div>
            <h2><?php _e('How Can We Help You Today?', 'papaerboat'); ?></h2>
            <p><?php _e('Choose the perfect way to connect with our award-winning support team. We\'re here to help you succeed.', 'papaerboat'); ?></p>
        </div>
        
        <div class="contact-methods-enhanced">
            <div class="contact-method-enhanced fade-in" style="animation-delay: 0.1s;">
                <div class="method-header">
                    <div class="method-icon-enhanced">
                        <div class="icon-background">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div class="method-status-indicator online"></div>
                    </div>
                    <div class="method-title">
                        <h3><?php _e('Email Support', 'papaerboat'); ?></h3>
                        <span class="method-subtitle"><?php _e('Get detailed help via email', 'papaerboat'); ?></span>
                    </div>
                </div>
                
                <div class="method-content">
                    <div class="method-features">
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span><?php _e('24/7 Availability', 'papaerboat'); ?></span>
                        </div>
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1 0-20v-.92a10 10 0 0 1 0 20z"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            <span><?php _e('< 2 hour response', 'papaerboat'); ?></span>
                        </div>
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <span><?php _e('Secure & Private', 'papaerboat'); ?></span>
                        </div>
                    </div>
                    
                    <div class="method-details-enhanced">
                        <div class="method-contact-info">
                            <strong><?php _e('Email Address', 'papaerboat'); ?></strong>
                            <a href="mailto:support@paperboatacademy.com" class="method-link-enhanced">support@paperboatacademy.com</a>
                        </div>
                        <div class="method-stats">
                            <div class="stat-item">
                                <span class="stat-number">98%</span>
                                <span class="stat-label"><?php _e('Satisfaction', 'papaerboat'); ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">15K+</span>
                                <span class="stat-label"><?php _e('Tickets/Month', 'papaerboat'); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary method-btn-enhanced" data-method="email">
                        <?php _e('Send Email', 'papaerboat'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13"></polygon>
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="contact-method-enhanced fade-in" style="animation-delay: 0.2s;">
                <div class="method-header">
                    <div class="method-icon-enhanced">
                        <div class="icon-background">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </div>
                        <div class="method-status-indicator online pulse"></div>
                    </div>
                    <div class="method-title">
                        <h3><?php _e('Live Chat', 'papaerboat'); ?></h3>
                        <span class="method-subtitle"><?php _e('Instant real-time support', 'papaerboat'); ?></span>
                    </div>
                </div>
                
                <div class="method-content">
                    <div class="method-features">
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <span><?php _e('Instant Response', 'papaerboat'); ?></span>
                        </div>
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                            </svg>
                            <span><?php _e('Screen Sharing', 'papaerboat'); ?></span>
                        </div>
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                            <span><?php _e('Chat History', 'papaerboat'); ?></span>
                        </div>
                    </div>
                    
                    <div class="method-details-enhanced">
                        <div class="method-contact-info">
                            <strong><?php _e('Current Status', 'papaerboat'); ?></strong>
                            <span class="status-enhanced online"><?php _e('Available Now', 'papaerboat'); ?></span>
                        </div>
                        <div class="method-stats">
                            <div class="stat-item">
                                <span class="stat-number">< 2min</span>
                                <span class="stat-label"><?php _e('Avg Wait', 'papaerboat'); ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">8.5K+</span>
                                <span class="stat-label"><?php _e('Chats/Day', 'papaerboat'); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary method-btn-enhanced" data-method="chat">
                        <?php _e('Start Chat', 'papaerboat'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13"></polygon>
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="contact-method-enhanced fade-in" style="animation-delay: 0.3s;">
                <div class="method-header">
                    <div class="method-icon-enhanced">
                        <div class="icon-background">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div class="method-status-indicator available"></div>
                    </div>
                    <div class="method-title">
                        <h3><?php _e('Phone Support', 'papaerboat'); ?></h3>
                        <span class="method-subtitle"><?php _e('Speak with our experts', 'papaerboat'); ?></span>
                    </div>
                </div>
                
                <div class="method-content">
                    <div class="method-features">
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span><?php _e('Priority Support', 'papaerboat'); ?></span>
                        </div>
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 01-1-1v-4a1 1 0 011-1h2m4 0a1 1 0 011 1v4a1 1 0 01-1 1h-2"></path>
                            </svg>
                            <span><?php _e('Call Recording', 'papaerboat'); ?></span>
                        </div>
                        <div class="method-feature">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                                <path d="M2 17l10 5 10-5"></path>
                                <path d="M2 12l10 5 10-5"></path>
                            </svg>
                            <span><?php _e('Multi-language', 'papaerboat'); ?></span>
                        </div>
                    </div>
                    
                    <div class="method-details-enhanced">
                        <div class="method-contact-info">
                            <strong><?php _e('Phone Number', 'papaerboat'); ?></strong>
                            <a href="tel:+1234567890" class="method-link-enhanced">+1 (234) 567-890</a>
                        </div>
                        <div class="method-stats">
                            <div class="stat-item">
                                <span class="stat-number">9AM-6PM</span>
                                <span class="stat-label"><?php _e('Business Hours', 'papaerboat'); ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">3.2K+</span>
                                <span class="stat-label"><?php _e('Calls/Day', 'papaerboat'); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary method-btn-enhanced" data-method="phone">
                        <?php _e('Call Now', 'papaerboat'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13"></polygon>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="contact-form-section section bg-light">
    <div class="container">
        <div class="contact-form-container">
            <div class="form-info fade-in">
                <div class="form-badge"><?php _e('SEND US A MESSAGE', 'papaerboat'); ?></div>
                <h2><?php _e('We\'d Love to Hear From You', 'papaerboat'); ?></h2>
                <p><?php _e('Fill out the form below and we\'ll get back to you as soon as possible. Whether you have questions about our courses, need technical support, or want to explore partnership opportunities, we\'re here to help.', 'papaerboat'); ?></p>
                
                <div class="form-features">
                    <div class="form-feature">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1 0-20v-.92a10 10 0 0 1 0 20z"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span><?php _e('Quick Response', 'papaerboat'); ?></span>
                    </div>
                    <div class="form-feature">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <span><?php _e('Secure & Private', 'papaerboat'); ?></span>
                    </div>
                    <div class="form-feature">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                        <span><?php _e('Expert Support', 'papaerboat'); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper fade-in">
                <form class="contact-form" id="contactForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName"><?php _e('First Name', 'papaerboat'); ?> *</label>
                            <input type="text" id="firstName" name="firstName" required>
                            <span class="form-error"><?php _e('Please enter your first name', 'papaerboat'); ?></span>
                        </div>
                        <div class="form-group">
                            <label for="lastName"><?php _e('Last Name', 'papaerboat'); ?> *</label>
                            <input type="text" id="lastName" name="lastName" required>
                            <span class="form-error"><?php _e('Please enter your last name', 'papaerboat'); ?></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><?php _e('Email Address', 'papaerboat'); ?> *</label>
                        <input type="email" id="email" name="email" required>
                        <span class="form-error"><?php _e('Please enter a valid email address', 'papaerboat'); ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone"><?php _e('Phone Number', 'papaerboat'); ?></label>
                        <input type="tel" id="phone" name="phone">
                        <span class="form-error"><?php _e('Please enter a valid phone number', 'papaerboat'); ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject"><?php _e('Subject', 'papaerboat'); ?> *</label>
                        <select id="subject" name="subject" required>
                            <option value=""><?php _e('Select a topic', 'papaerboat'); ?></option>
                            <option value="general"><?php _e('General Inquiry', 'papaerboat'); ?></option>
                            <option value="support"><?php _e('Technical Support', 'papaerboat'); ?></option>
                            <option value="billing"><?php _e('Billing & Payments', 'papaerboat'); ?></option>
                            <option value="courses"><?php _e('Course Information', 'papaerboat'); ?></option>
                            <option value="partnership"><?php _e('Partnership Opportunities', 'papaerboat'); ?></option>
                            <option value="feedback"><?php _e('Feedback & Suggestions', 'papaerboat'); ?></option>
                        </select>
                        <span class="form-error"><?php _e('Please select a subject', 'papaerboat'); ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="message"><?php _e('Message', 'papaerboat'); ?> *</label>
                        <textarea id="message" name="message" rows="6" required placeholder="<?php _e('Tell us how we can help you...', 'papaerboat'); ?>"></textarea>
                        <span class="form-error"><?php _e('Please enter your message', 'papaerboat'); ?></span>
                        <div class="char-count">
                            <span id="charCount">0</span> / 1000
                        </div>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="newsletter" name="newsletter">
                            <span class="checkmark"></span>
                            <?php _e('I\'d like to receive updates and special offers from PaperBoat Academy', 'papaerboat'); ?>
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-large">
                            <?php _e('Send Message', 'papaerboat'); ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13"></polygon>
                            </svg>
                        </button>
                        <button type="button" class="btn btn-outline btn-large" id="clearForm">
                            <?php _e('Clear Form', 'papaerboat'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="contact-faq section">
    <div class="container">
        <div class="section-header fade-in">
            <h2><?php _e('Frequently Asked Questions', 'papaerboat'); ?></h2>
            <p><?php _e('Find quick answers to common questions about our services.', 'papaerboat'); ?></p>
        </div>
        
        <div class="faq-container">
            <div class="faq-item fade-in">
                <div class="faq-question">
                    <h3><?php _e('How quickly will I receive a response?', 'papaerboat'); ?></h3>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p><?php _e('We typically respond to emails within 24 hours and live chat within 2-5 minutes. For urgent matters, phone support is available during business hours.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="faq-item fade-in">
                <div class="faq-question">
                    <h3><?php _e('What information should I include in my message?', 'papaerboat'); ?></h3>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p><?php _e('Please include your full name, email address, and a detailed description of your inquiry. For technical issues, mention your device type and browser for faster resolution.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="faq-item fade-in">
                <div class="faq-question">
                    <h3><?php _e('Do you offer support in multiple languages?', 'papaerboat'); ?></h3>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p><?php _e('Yes, we offer support in English, Spanish, French, and German. Please indicate your preferred language when contacting us.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="faq-item fade-in">
                <div class="faq-question">
                    <h3><?php _e('Can I schedule a call with your team?', 'papaerboat'); ?></h3>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p><?php _e('Absolutely! For partnership inquiries or enterprise solutions, you can request a scheduled call through our contact form or by calling our business line.', 'papaerboat'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Office Locations Section -->
<section class="office-locations section bg-light">
    <div class="container">
        <div class="section-header fade-in">
            <h2><?php _e('Our Global Offices', 'papaerboat'); ?></h2>
            <p><?php _e('Visit us or connect with our teams around the world.', 'papaerboat'); ?></p>
        </div>
        
        <div class="locations-grid">
            <div class="location-card fade-in">
                <div class="location-image" style="background-image: url('https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?q=80&w=600&auto=format&fit=crop');"></div>
                <div class="location-content">
                    <h3><?php _e('Headquarters', 'papaerboat'); ?></h3>
                    <p class="location-address">
                        <?php _e('123 Education Street<br>New York, NY 10001<br>United States', 'papaerboat'); ?>
                    </p>
                    <div class="location-details">
                        <div class="location-detail">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>+1 (234) 567-890</span>
                        </div>
                        <div class="location-detail">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <span>nyc@paperboatacademy.com</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="location-card fade-in">
                <div class="location-image" style="background-image: url('https://images.unsplash.com/photo-1514565131-fce0801e5785?q=80&w=600&auto=format&fit=crop');"></div>
                <div class="location-content">
                    <h3><?php _e('European Office', 'papaerboat'); ?></h3>
                    <p class="location-address">
                        <?php _e('45 Learning Avenue<br>London, EC1A 1BB<br>United Kingdom', 'papaerboat'); ?>
                    </p>
                    <div class="location-details">
                        <div class="location-detail">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>+44 20 7123 4567</span>
                        </div>
                        <div class="location-detail">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <span>london@paperboatacademy.com</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="location-card fade-in">
                <div class="location-image" style="background-image: url('https://images.unsplash.com/photo-1513407030348-c983a97b98d8?q=80&w=600&auto=format&fit=crop');"></div>
                <div class="location-content">
                    <h3><?php _e('Asia Pacific Office', 'papaerboat'); ?></h3>
                    <p class="location-address">
                        <?php _e('78 Innovation Road<br>Singapore 238896<br>Singapore', 'papaerboat'); ?>
                    </p>
                    <div class="location-details">
                        <div class="location-detail">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>+65 6234 5678</span>
                        </div>
                        <div class="location-detail">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <span>asia@paperboatacademy.com</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Social Media Section -->
<section class="contact-social section">
    <div class="container">
        <div class="section-header fade-in">
            <h2><?php _e('Connect With Us', 'papaerboat'); ?></h2>
            <p><?php _e('Follow us on social media for updates, tips, and community discussions.', 'papaerboat'); ?></p>
        </div>
        
        <div class="social-grid">
            <a href="#" class="social-card fade-in" style="animation-delay: 0.1s;">
                <div class="social-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                    </svg>
                </div>
                <h3>Facebook</h3>
                <p><?php _e('Join our community for updates and discussions', 'papaerboat'); ?></p>
                <span class="social-handle">@paperboatacademy</span>
            </a>
            
            <a href="#" class="social-card fade-in" style="animation-delay: 0.2s;">
                <div class="social-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                    </svg>
                </div>
                <h3>Twitter</h3>
                <p><?php _e('Follow for real-time updates and educational tips', 'papaerboat'); ?></p>
                <span class="social-handle">@paperboat_edu</span>
            </a>
            
            <a href="#" class="social-card fade-in" style="animation-delay: 0.3s;">
                <div class="social-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect x="2" y="9" width="4" height="12"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg>
                </div>
                <h3>LinkedIn</h3>
                <p><?php _e('Professional network and career opportunities', 'papaerboat'); ?></p>
                <span class="social-handle">paperboat-academy</span>
            </a>
            
            <a href="#" class="social-card fade-in" style="animation-delay: 0.4s;">
                <div class="social-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </div>
                <h3>Instagram</h3>
                <p><?php _e('Visual stories and student achievements', 'papaerboat'); ?></p>
                <span class="social-handle">@paperboatacademy</span>
            </a>
            
            <a href="#" class="social-card fade-in" style="animation-delay: 0.5s;">
                <div class="social-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.4 20c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"></path>
                    </svg>
                </div>
                <h3>YouTube</h3>
                <p><?php _e('Video tutorials and course previews', 'papaerboat'); ?></p>
                <span class="social-handle">PaperBoat Academy</span>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
