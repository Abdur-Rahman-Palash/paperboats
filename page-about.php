<?php
/*
Template Name: About Page
*/

get_header(); ?>

<!-- About Hero Section -->
<section class="about-hero" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="container">
        <div class="about-hero-content">
            <div class="hero-badge"><?php _e('ABOUT PAPERBOAT ACADEMY', 'papaerboat'); ?></div>
            <h1><?php _e('Transforming Education Through Innovation', 'papaerboat'); ?></h1>
            <p><?php _e('We are on a mission to make quality education accessible to everyone, everywhere. Join us in revolutionizing the way people learn and grow.', 'papaerboat'); ?></p>
            <div class="hero-stats">
                <div class="hero-stat-item">
                    <span class="stat-number" data-target="50000">0</span>
                    <span class="stat-label"><?php _e('Students', 'papaerboat'); ?></span>
                </div>
                <div class="hero-stat-item">
                    <span class="stat-number" data-target="150">0</span>
                    <span class="stat-label"><?php _e('Courses', 'papaerboat'); ?></span>
                </div>
                <div class="hero-stat-item">
                    <span class="stat-number" data-target="98">0</span>
                    <span class="stat-label"><?php _e('Success Rate %', 'papaerboat'); ?></span>
                </div>
                <div class="hero-stat-item">
                    <span class="stat-number" data-target="25">0</span>
                    <span class="stat-label"><?php _e('Countries', 'papaerboat'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section class="our-story section">
    <div class="container">
        <div class="story-container">
            <div class="story-content fade-in">
                <div class="section-badge"><?php _e('OUR STORY', 'papaerboat'); ?></div>
                <h2><?php _e('From Vision to Reality', 'papaerboat'); ?></h2>
                <p><?php _e('Founded in 2020, PaperBoat Academy emerged from a simple yet powerful idea: education should be accessible, engaging, and effective for everyone. Our founders, a team of educators and technologists, saw the gaps in traditional learning systems and decided to build something better.', 'papaerboat'); ?></p>
                <p><?php _e('What started as a small initiative has grown into a global learning platform serving thousands of students across multiple countries. We\'ve combined cutting-edge technology with proven teaching methods to create an educational experience that truly works.', 'papaerboat'); ?></p>
                <div class="story-highlights">
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"></path>
                            </svg>
                        </div>
                        <div class="highlight-content">
                            <h4><?php _e('Trusted Platform', 'papaerboat'); ?></h4>
                            <p><?php _e('Secure and reliable learning environment', 'papaerboat'); ?></p>
                        </div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                            </svg>
                        </div>
                        <div class="highlight-content">
                            <h4><?php _e('Expert-Led', 'papaerboat'); ?></h4>
                            <p><?php _e('Learn from industry professionals', 'papaerboat'); ?></p>
                        </div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
                            </svg>
                        </div>
                        <div class="highlight-content">
                            <h4><?php _e('Innovative', 'papaerboat'); ?></h4>
                            <p><?php _e('Cutting-edge learning technology', 'papaerboat'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="story-image fade-in">
                <div class="image-container">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=600&auto=format&fit=crop" alt="<?php _e('Our Story', 'papaerboat'); ?>">
                    <div class="image-overlay"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="mission-vision section bg-light">
    <div class="container">
        <div class="mission-vision-grid">
            <div class="mission-card fade-in">
                <div class="card-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <h3><?php _e('Our Mission', 'papaerboat'); ?></h3>
                <p><?php _e('To democratize education by providing high-quality, affordable, and accessible learning opportunities that empower individuals to achieve their full potential and transform their lives.', 'papaerboat'); ?></p>
                <div class="mission-points">
                    <div class="point-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span><?php _e('Accessible to everyone', 'papaerboat'); ?></span>
                    </div>
                    <div class="point-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span><?php _e('High-quality content', 'papaerboat'); ?></span>
                    </div>
                    <div class="point-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span><?php _e('Affordable pricing', 'papaerboat'); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="vision-card fade-in">
                <div class="card-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </div>
                <h3><?php _e('Our Vision', 'papaerboat'); ?></h3>
                <p><?php _e('To become the world\'s leading online learning platform, recognized for innovation, excellence, and impact in transforming education and creating opportunities for learners globally.', 'papaerboat'); ?></p>
                <div class="vision-points">
                    <div class="point-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span><?php _e('Global reach', 'papaerboat'); ?></span>
                    </div>
                    <div class="point-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span><?php _e('Industry leadership', 'papaerboat'); ?></span>
                    </div>
                    <div class="point-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span><?php _e('Educational innovation', 'papaerboat'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="values-section section">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('OUR VALUES', 'papaerboat'); ?></div>
            <h2><?php _e('The Principles That Guide Us', 'papaerboat'); ?></h2>
            <p><?php _e('Our core values shape everything we do, from how we design our courses to how we support our students.', 'papaerboat'); ?></p>
        </div>
        
        <div class="values-grid">
            <div class="value-card fade-in" style="animation-delay: 0.1s;">
                <div class="value-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                        <path d="M2 17l10 5 10-5"></path>
                        <path d="M2 12l10 5 10-5"></path>
                    </svg>
                </div>
                <h3><?php _e('Excellence', 'papaerboat'); ?></h3>
                <p><?php _e('We strive for the highest standards in everything we do, from content quality to user experience.', 'papaerboat'); ?></p>
            </div>
            
            <div class="value-card fade-in" style="animation-delay: 0.2s;">
                <div class="value-icon" style="background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <h3><?php _e('Community', 'papaerboat'); ?></h3>
                <p><?php _e('We believe in the power of collaborative learning and building supportive educational communities.', 'papaerboat'); ?></p>
            </div>
            
            <div class="value-card fade-in" style="animation-delay: 0.3s;">
                <div class="value-icon" style="background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 11l-6 6v3h9l3-3"></path>
                        <path d="M22 12l-4-6-3 6"></path>
                        <path d="M17 20l-4-6h-6"></path>
                    </svg>
                </div>
                <h3><?php _e('Innovation', 'papaerboat'); ?></h3>
                <p><?php _e('We constantly explore new technologies and methods to enhance the learning experience.', 'papaerboat'); ?></p>
            </div>
            
            <div class="value-card fade-in" style="animation-delay: 0.4s;">
                <div class="value-icon" style="background: linear-gradient(135deg, #96CEB4 0%, #88D8B0 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                </div>
                <h3><?php _e('Integrity', 'papaerboat'); ?></h3>
                <p><?php _e('We operate with transparency, honesty, and ethical principles in all our interactions.', 'papaerboat'); ?></p>
            </div>
            
            <div class="value-card fade-in" style="animation-delay: 0.5s;">
                <div class="value-icon" style="background: linear-gradient(135deg, #DDA0DD 0%, #9B59B6 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                </div>
                <h3><?php _e('Accessibility', 'papaerboat'); ?></h3>
                <p><?php _e('We are committed to making education accessible to learners of all backgrounds and abilities.', 'papaerboat'); ?></p>
            </div>
            
            <div class="value-card fade-in" style="animation-delay: 0.6s;">
                <div class="value-icon" style="background: linear-gradient(135deg, #FFB347 0%, #FFCC33 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 6v6l4 2"></path>
                    </svg>
                </div>
                <h3><?php _e('Growth', 'papaerboat'); ?></h3>
                <p><?php _e('We foster continuous learning and personal growth for our students and team members.', 'papaerboat'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section section bg-light">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('MEET OUR TEAM', 'papaerboat'); ?></div>
            <h2><?php _e('The Minds Behind PaperBoat Academy', 'papaerboat'); ?></h2>
            <p><?php _e('Our diverse team of educators, technologists, and innovators is passionate about transforming education.', 'papaerboat'); ?></p>
        </div>
        
        <div class="team-grid">
            <div class="team-member fade-in" style="animation-delay: 0.1s;">
                <div class="member-image">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop" alt="<?php _e('Team Member', 'papaerboat'); ?>">
                    <div class="member-overlay">
                        <div class="social-links">
                            <a href="#" aria-label="LinkedIn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                                    <rect x="2" y="9" width="4" height="12"></rect>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg>
                            </a>
                            <a href="#" aria-label="Twitter">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="member-info">
                    <h3><?php _e('Dr. Sarah Johnson', 'papaerboat'); ?></h3>
                    <p class="member-title"><?php _e('CEO & Founder', 'papaerboat'); ?></p>
                    <p class="member-bio"><?php _e('Former Harvard professor with 15+ years in educational technology and a passion for making learning accessible.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="team-member fade-in" style="animation-delay: 0.2s;">
                <div class="member-image">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop" alt="<?php _e('Team Member', 'papaerboat'); ?>">
                    <div class="member-overlay">
                        <div class="social-links">
                            <a href="#" aria-label="LinkedIn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                                    <rect x="2" y="9" width="4" height="12"></rect>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg>
                            </a>
                            <a href="#" aria-label="Twitter">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="member-info">
                    <h3><?php _e('Michael Chen', 'papaerboat'); ?></h3>
                    <p class="member-title"><?php _e('CTO', 'papaerboat'); ?></p>
                    <p class="member-bio"><?php _e('MIT graduate and former Google engineer specializing in AI and machine learning for educational platforms.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="team-member fade-in" style="animation-delay: 0.3s;">
                <div class="member-image">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b332c5ca?q=80&w=400&auto=format&fit=crop" alt="<?php _e('Team Member', 'papaerboat'); ?>">
                    <div class="member-overlay">
                        <div class="social-links">
                            <a href="#" aria-label="LinkedIn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                                    <rect x="2" y="9" width="4" height="12"></rect>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg>
                            </a>
                            <a href="#" aria-label="Twitter">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="member-info">
                    <h3><?php _e('Emily Rodriguez', 'papaerboat'); ?></h3>
                    <p class="member-title"><?php _e('Head of Curriculum', 'papaerboat'); ?></p>
                    <p class="member-bio"><?php _e('Stanford PhD in Education with expertise in curriculum design and personalized learning methodologies.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="team-member fade-in" style="animation-delay: 0.4s;">
                <div class="member-image">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop" alt="<?php _e('Team Member', 'papaerboat'); ?>">
                    <div class="member-overlay">
                        <div class="social-links">
                            <a href="#" aria-label="LinkedIn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                                    <rect x="2" y="9" width="4" height="12"></rect>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg>
                            </a>
                            <a href="#" aria-label="Twitter">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="member-info">
                    <h3><?php _e('David Kim', 'papaerboat'); ?></h3>
                    <p class="member-title"><?php _e('Head of Student Success', 'papaerboat'); ?></p>
                    <p class="member-bio"><?php _e('Dedicated to ensuring student success through innovative support systems and community building.', 'papaerboat'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="achievements-section section">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('OUR ACHIEVEMENTS', 'papaerboat'); ?></div>
            <h2><?php _e('Milestones That Matter', 'papaerboat'); ?></h2>
            <p><?php _e('We\'re proud of what we\'ve accomplished and excited about what\'s next.', 'papaerboat'); ?></p>
        </div>
        
        <div class="achievements-timeline">
            <div class="timeline-item fade-in" style="animation-delay: 0.1s;">
                <div class="timeline-year">2020</div>
                <div class="timeline-content">
                    <h3><?php _e('Foundation', 'papaerboat'); ?></h3>
                    <p><?php _e('PaperBoat Academy founded with a vision to transform online education.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="timeline-item fade-in" style="animation-delay: 0.2s;">
                <div class="timeline-year">2021</div>
                <div class="timeline-content">
                    <h3><?php _e('First 1000 Students', 'papaerboat'); ?></h3>
                    <p><?php _e('Reached our first major milestone with 1000+ enrolled students from 15 countries.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="timeline-item fade-in" style="animation-delay: 0.3s;">
                <div class="timeline-year">2022</div>
                <div class="timeline-content">
                    <h3><?php _e('Platform Expansion', 'papaerboat'); ?></h3>
                    <p><?php _e('Launched mobile app and AI-powered personalized learning features.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="timeline-item fade-in" style="animation-delay: 0.4s;">
                <div class="timeline-year">2023</div>
                <div class="timeline-content">
                    <h3><?php _e('Global Recognition', 'papaerboat'); ?></h3>
                    <p><?php _e('Awarded "Best Online Learning Platform" and reached 25,000+ students worldwide.', 'papaerboat'); ?></p>
                </div>
            </div>
            
            <div class="timeline-item fade-in" style="animation-delay: 0.5s;">
                <div class="timeline-year">2024</div>
                <div class="timeline-content">
                    <h3><?php _e('Innovation Leadership', 'papaerboat'); ?></h3>
                    <p><?php _e('Pioneered VR learning experiences and corporate partnership programs.', 'papaerboat'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="partners-section section bg-light">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('TRUSTED BY', 'papaerboat'); ?></div>
            <h2><?php _e('Our Partners & Supporters', 'papaerboat'); ?></h2>
            <p><?php _e('We\'re proud to collaborate with leading organizations in education and technology.', 'papaerboat'); ?></p>
        </div>
        
        <div class="partners-grid">
            <div class="partner-logo fade-in" style="animation-delay: 0.1s;">
                <div class="logo-placeholder">
                    <span><?php _e('Tech Corp', 'papaerboat'); ?></span>
                </div>
            </div>
            <div class="partner-logo fade-in" style="animation-delay: 0.2s;">
                <div class="logo-placeholder">
                    <span><?php _e('Edu Foundation', 'papaerboat'); ?></span>
                </div>
            </div>
            <div class="partner-logo fade-in" style="animation-delay: 0.3s;">
                <div class="logo-placeholder">
                    <span><?php _e('Global Institute', 'papaerboat'); ?></span>
                </div>
            </div>
            <div class="partner-logo fade-in" style="animation-delay: 0.4s;">
                <div class="logo-placeholder">
                    <span><?php _e('Innovation Lab', 'papaerboat'); ?></span>
                </div>
            </div>
            <div class="partner-logo fade-in" style="animation-delay: 0.5s;">
                <div class="logo-placeholder">
                    <span><?php _e('Learning Alliance', 'papaerboat'); ?></span>
                </div>
            </div>
            <div class="partner-logo fade-in" style="animation-delay: 0.6s;">
                <div class="logo-placeholder">
                    <span><?php _e('Future Academy', 'papaerboat'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="about-cta section">
    <div class="container">
        <div class="cta-content fade-in">
            <div class="cta-badge"><?php _e('JOIN OUR MISSION', 'papaerboat'); ?></div>
            <h2><?php _e('Ready to Be Part of Our Story?', 'papaerboat'); ?></h2>
            <p><?php _e('Whether you\'re looking to learn, teach, or partner with us, there\'s a place for you at PaperBoat Academy.', 'papaerboat'); ?></p>
            <div class="cta-buttons">
                <a href="<?php echo home_url('/courses'); ?>" class="btn btn-primary btn-large">
                    <?php _e('Start Learning', 'papaerboat'); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
                <a href="<?php echo home_url('/contact'); ?>" class="btn btn-outline btn-large">
                    <?php _e('Contact Us', 'papaerboat'); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
