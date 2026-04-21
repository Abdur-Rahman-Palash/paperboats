<?php get_header(); ?>

<main>
    <!-- Hero Section -->
    <section class="hero section-large" style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed;">
        <div class="container">
            <div class="fade-in" style="color: white;">
                <h1 style="color: white;"><?php _e('Quality Education for Bright Futures', 'papaerboat'); ?></h1>
                <p style="color: rgba(255, 255, 255, 0.9);"><?php _e('Discover our comprehensive online learning platform designed to help students excel in their academic journey with engaging courses and expert instruction.', 'papaerboat'); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo home_url('/courses'); ?>" class="btn btn-primary btn-large">
                        <?php _e('Explore Courses', 'papaerboat'); ?>
                    </a>
                    <a href="<?php echo home_url('/about'); ?>" class="btn btn-outline btn-large" style="border-color: white; color: white;">
                        <?php _e('Learn More', 'papaerboat'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Categories Section -->
    <section class="section bg-light">
        <div class="container">
            <div class="section-header fade-in">
                <h2><?php _e('Course Categories', 'papaerboat'); ?></h2>
                <p><?php _e('Explore our diverse range of subjects designed for different learning levels.', 'papaerboat'); ?></p>
            </div>
            
            <div class="categories-showcase">
                <?php
                $categories = array(
                    array(
                        'title' => __('Mathematics', 'papaerboat'),
                        'description' => __('From algebra to calculus, master mathematical concepts step by step', 'papaerboat'),
                        'icon' => 'calculator',
                        'color' => '#FF6B6B',
                        'course_count' => '45',
                        'level' => __('All Levels', 'papaerboat'),
                        'image' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?q=80&w=400&auto=format&fit=crop'
                    ),
                    array(
                        'title' => __('Science', 'papaerboat'),
                        'description' => __('Explore physics, chemistry, biology and beyond through interactive experiments', 'papaerboat'),
                        'icon' => 'flask',
                        'color' => '#4ECDC4',
                        'course_count' => '38',
                        'level' => __('All Levels', 'papaerboat'),
                        'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?q=80&w=400&auto=format&fit=crop'
                    ),
                    array(
                        'title' => __('Language Arts', 'papaerboat'),
                        'description' => __('Develop reading, writing, and communication skills with expert guidance', 'papaerboat'),
                        'icon' => 'book',
                        'color' => '#45B7D1',
                        'course_count' => '52',
                        'level' => __('All Levels', 'papaerboat'),
                        'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=400&auto=format&fit=crop'
                    ),
                    array(
                        'title' => __('Social Studies', 'papaerboat'),
                        'description' => __('Understand history, geography, and civic education through engaging content', 'papaerboat'),
                        'icon' => 'globe',
                        'color' => '#96CEB4',
                        'course_count' => '31',
                        'level' => __('All Levels', 'papaerboat'),
                        'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=400&auto=format&fit=crop'
                    ),
                    array(
                        'title' => __('Computer Science', 'papaerboat'),
                        'description' => __('Learn programming, web development, and computer science fundamentals', 'papaerboat'),
                        'icon' => 'code',
                        'color' => '#DDA0DD',
                        'course_count' => '67',
                        'level' => __('All Levels', 'papaerboat'),
                        'image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?q=80&w=400&auto=format&fit=crop'
                    ),
                    array(
                        'title' => __('Arts & Music', 'papaerboat'),
                        'description' => __('Express creativity through visual arts, music theory, and performance', 'papaerboat'),
                        'icon' => 'palette',
                        'color' => '#FFB347',
                        'course_count' => '29',
                        'level' => __('All Levels', 'papaerboat'),
                        'image' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?q=80&w=400&auto=format&fit=crop'
                    ),
                );
                
                foreach ($categories as $index => $category) {
                    echo '<div class="category-card-premium fade-in" style="animation-delay: ' . ($index * 0.1) . 's;">';
                    echo '<div class="category-background" style="background-image: url(\'' . $category['image'] . '\');"></div>';
                    echo '<div class="category-overlay" style="background: linear-gradient(135deg, ' . $category['color'] . '22 0%, ' . $category['color'] . '44 100%);"></div>';
                    echo '<div class="category-content">';
                    echo '<div class="category-icon-premium" style="background: ' . $category['color'] . ';">';
                    echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                    
                    // Different icons for each category
                    switch($category['icon']) {
                        case 'calculator':
                            echo '<rect x="4" y="2" width="16" height="20" rx="2"></rect><line x1="8" y1="6" x2="16" y2="6"></line><line x1="8" y1="10" x2="16" y2="10"></line><line x1="8" y1="14" x2="10" y2="14"></line><line x1="14" y1="14" x2="16" y2="14"></line><line x1="8" y1="18" x2="10" y2="18"></line><line x1="14" y1="18" x2="16" y2="18"></line>';
                            break;
                        case 'flask':
                            echo '<path d="M9 2L6 9H18L15 2"></path><path d="M6 9L4 21H20L18 9"></path><line x1="6" y1="14" x2="18" y2="14"></line>';
                            break;
                        case 'book':
                            echo '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>';
                            break;
                        case 'globe':
                            echo '<circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>';
                            break;
                        case 'code':
                            echo '<polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline>';
                            break;
                        case 'palette':
                            echo '<circle cx="13.5" cy="6.5" r=".5"></circle><circle cx="17.5" cy="10.5" r=".5"></circle><circle cx="8.5" cy="7.5" r=".5"></circle><circle cx="6.5" cy="12.5" r=".5"></circle><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"></path>';
                            break;
                    }
                    
                    echo '</svg>';
                    echo '</div>';
                    echo '<div class="category-info">';
                    echo '<h3>' . $category['title'] . '</h3>';
                    echo '<p>' . $category['description'] . '</p>';
                    echo '<div class="category-meta">';
                    echo '<span class="course-count">' . $category['course_count'] . ' ' . __('Courses', 'papaerboat') . '</span>';
                    echo '<span class="course-level">' . $category['level'] . '</span>';
                    echo '</div>';
                    echo '<a href="' . home_url('/courses?category=' . strtolower(str_replace(' ', '-', $category['title']))) . '" class="category-link">';
                    echo __('Explore Category', 'papaerboat');
                    echo '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                    echo '<line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline>';
                    echo '</svg>';
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
            
            <div class="categories-stats fade-in">
                <div class="stat-item">
                    <div class="stat-number">262</div>
                    <div class="stat-label"><?php _e('Total Courses', 'papaerboat'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">15K+</div>
                    <div class="stat-label"><?php _e('Active Students', 'papaerboat'); ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label"><?php _e('Success Rate', 'papaerboat'); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section-large features-section-premium" style="background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%); position: relative; overflow: hidden;">
        <!-- Animated Background Elements -->
        <div class="features-background">
            <div class="floating-shape shape-1"></div>
            <div class="floating-shape shape-2"></div>
            <div class="floating-shape shape-3"></div>
            <div class="floating-shape shape-4"></div>
        </div>
        
        <div class="container">
            <div class="section-header fade-in">
                <div class="section-badge"><?php _e('PREMIUM FEATURES', 'papaerboat'); ?></div>
                <h2><?php _e('Why Choose PaperBoat Academy?', 'papaerboat'); ?></h2>
                <p><?php _e('We provide the best learning experience with innovative teaching methods and world-class educational resources that transform education.', 'papaerboat'); ?></p>
                <div class="header-stats">
                    <div class="header-stat">
                        <span class="stat-number">98%</span>
                        <span class="stat-text"><?php _e('Student Satisfaction', 'papaerboat'); ?></span>
                    </div>
                    <div class="header-stat">
                        <span class="stat-number">50K+</span>
                        <span class="stat-text"><?php _e('Active Learners', 'papaerboat'); ?></span>
                    </div>
                    <div class="header-stat">
                        <span class="stat-number">150+</span>
                        <span class="stat-text"><?php _e('Countries', 'papaerboat'); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="features-showcase">
                <?php
                $features = array(
                    array(
                        'title' => __('Expert Instructors', 'papaerboat'),
                        'description' => __('Learn from experienced educators who are passionate about teaching and dedicated to student success. Our instructors hold advanced degrees and have real-world teaching experience from top universities.', 'papaerboat'),
                        'icon' => 'graduation-cap',
                        'color' => '#FF6B6B',
                        'stats' => array('500+' => __('Expert Instructors', 'papaerboat'), '95%' => __('Satisfaction Rate', 'papaerboat'), '4.8/5' => __('Average Rating', 'papaerboat')),
                        'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=600&auto=format&fit=crop',
                        'badge' => __('Top Rated', 'papaerboat'),
                        'video' => 'https://assets.mixkit.co/videos/preview/mixkit-teacher-in-a-classroom-527-large.mp4',
                        'features' => array(__('PhD & Master\'s Degree Holders', 'papaerboat'), __('Industry Experience', 'papaerboat'), __('24/7 Support', 'papaerboat'))
                    ),
                    array(
                        'title' => __('Flexible Learning', 'papaerboat'),
                        'description' => __('Study at your own pace with our self-paced courses and flexible scheduling options. Access content 24/7 from any device, anywhere in the world. Learn on your schedule.', 'papaerboat'),
                        'icon' => 'clock',
                        'color' => '#4ECDC4',
                        'stats' => array('24/7' => __('Access', 'papaerboat'), '100%' => __('Mobile Friendly', 'papaerboat'), 'Offline' => __('Download Available', 'papaerboat')),
                        'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=600&auto=format&fit=crop',
                        'badge' => __('Self-Paced', 'papaerboat'),
                        'video' => 'https://assets.mixkit.co/videos/preview/mixkit-student-working-at-a-desk-in-her-dorm-room-4038-large.mp4',
                        'features' => array(__('Learn Anytime', 'papaerboat'), __('Any Device', 'papaerboat'), __('Offline Mode', 'papaerboat'))
                    ),
                    array(
                        'title' => __('Interactive Content', 'papaerboat'),
                        'description' => __('Engage with interactive lessons, videos, and assignments that make learning fun and effective. Hands-on projects and real-world applications for deeper understanding.', 'papaerboat'),
                        'icon' => 'play-circle',
                        'color' => '#45B7D1',
                        'stats' => array('10K+' => __('Video Lessons', 'papaerboat'), '500+' => __('Interactive Exercises', 'papaerboat'), '1000+' => __('Projects', 'papaerboat')),
                        'image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?q=80&w=600&auto=format&fit=crop',
                        'badge' => __('Engaging', 'papaerboat'),
                        'video' => 'https://assets.mixkit.co/videos/preview/mixkit-woman-learning-on-her-laptop-426-large.mp4',
                        'features' => array(__('HD Videos', 'papaerboat'), __('Interactive Quizzes', 'papaerboat'), __('Hands-on Projects', 'papaerboat'))
                    ),
                    array(
                        'title' => __('Personalized Learning', 'papaerboat'),
                        'description' => __('Our AI-powered platform adapts to your learning style and pace, providing personalized recommendations and targeted support. Machine learning algorithms optimize your path.', 'papaerboat'),
                        'icon' => 'brain',
                        'color' => '#96CEB4',
                        'stats' => array('AI' => __('Powered', 'papaerboat'), '1M+' => __('Learning Paths', 'papaerboat'), '85%' => __('Completion Rate', 'papaerboat')),
                        'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=600&auto=format&fit=crop',
                        'badge' => __('Smart Learning', 'papaerboat'),
                        'video' => 'https://assets.mixkit.co/videos/preview/mixkit-man-using-a-touchscreen-digital-tablet-3852-large.mp4',
                        'features' => array(__('Adaptive Learning', 'papaerboat'), __('Smart Recommendations', 'papaerboat'), __('Progress Tracking', 'papaerboat'))
                    ),
                    array(
                        'title' => __('Community Support', 'papaerboat'),
                        'description' => __('Join a vibrant community of learners, collaborate on projects, participate in discussions, and get help from peers and mentors. Network with 50,000+ students worldwide.', 'papaerboat'),
                        'icon' => 'users',
                        'color' => '#DDA0DD',
                        'stats' => array('50K+' => __('Active Students', 'papaerboat'), '24/7' => __('Community Support', 'papaerboat'), '1000+' => __('Study Groups', 'papaerboat')),
                        'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=600&auto=format&fit=crop',
                        'badge' => __('Collaborative', 'papaerboat'),
                        'video' => 'https://assets.mixkit.co/videos/preview/mixkit-team-collaboration-in-a-meeting-404-large.mp4',
                        'features' => array(__('Discussion Forums', 'papaerboat'), __('Study Groups', 'papaerboat'), __('Peer Support', 'papaerboat'))
                    ),
                    array(
                        'title' => __('Certification', 'papaerboat'),
                        'description' => __('Earn recognized certificates upon course completion. Our certificates are valued by employers and educational institutions worldwide. Share your achievements on LinkedIn.', 'papaerboat'),
                        'icon' => 'award',
                        'color' => '#FFB347',
                        'stats' => array('100%' => __('Verified', 'papaerboat'), '200+' => __('Corporate Partners', 'papaerboat'), 'LinkedIn' => __('Shareable', 'papaerboat')),
                        'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=600&auto=format&fit=crop',
                        'badge' => __('Industry Recognized', 'papaerboat'),
                        'video' => 'https://assets.mixkit.co/videos/preview/mixkit-graduation-hat-in-the-air-401-large.mp4',
                        'features' => array(__('Verified Certificates', 'papaerboat'), __('LinkedIn Integration', 'papaerboat'), __('Employer Recognition', 'papaerboat'))
                    )
                );
                
                foreach ($features as $index => $feature) {
                    echo '<div class="feature-card-premium fade-in" style="animation-delay: ' . ($index * 0.1) . 's;" data-feature="' . strtolower(str_replace(' ', '-', $feature['title'])) . '">';
                    echo '<div class="feature-header">';
                    echo '<div class="feature-icon-premium" style="background: linear-gradient(135deg, ' . $feature['color'] . ' 0%, ' . $feature['color'] . 'cc 100%);">';
                    echo '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                    
                    // Different icons for each feature
                    switch($feature['icon']) {
                        case 'graduation-cap':
                            echo '<path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path>';
                            break;
                        case 'clock':
                            echo '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>';
                            break;
                        case 'play-circle':
                            echo '<circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon>';
                            break;
                        case 'brain':
                            echo '<path d="M9.5 2A2.5 2.5 0 0 1 12 4.5c0 1.38-.5 2.5-1.5 2.5s-2.5-1.12-2.5-2.5c0-.61.23-1.21.62-1.61"></path><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5c0 1.38.5 2.5 1.5 2.5s2.5-1.12 2.5-2.5c0-.61-.23-1.21-.62-1.61"></path><path d="M12 19v-6"></path><path d="M12 13a2 2 0 0 1 2-2h1.5a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2H14a2 2 0 0 1-2-2z"></path><path d="M12 13a2 2 0 0 0-2-2H8.5a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2H10a2 2 0 0 0 2-2z"></path>';
                            break;
                        case 'users':
                            echo '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>';
                            break;
                        case 'award':
                            echo '<circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>';
                            break;
                    }
                    
                    echo '</svg>';
                    echo '</div>';
                    echo '<div class="feature-badge" style="background: ' . $feature['color'] . '; color: white;">' . $feature['badge'] . '</div>';
                    echo '<div class="feature-rating">';
                    for ($i = 1; $i <= 5; $i++) {
                        echo '<span class="star ' . ($i <= 4 ? 'filled' : '') . '">★</span>';
                    }
                    echo '</div>';
                    echo '</div>';
                    
                    echo '<div class="feature-media">';
                    echo '<div class="feature-video-container">';
                    echo '<video class="feature-video" muted loop autoplay playsinline>';
                    echo '<source src="' . $feature['video'] . '" type="video/mp4">';
                    echo '</video>';
                    echo '<div class="video-overlay"></div>';
                    echo '<button class="video-play-btn" aria-label="' . __('Play video', 'papaerboat') . '">';
                    echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                    echo '<polygon points="5 3 19 12 5 21 5 3"></polygon>';
                    echo '</svg>';
                    echo '</button>';
                    echo '</div>';
                    echo '<div class="feature-image" style="background-image: url(\'' . $feature['image'] . '\');"></div>';
                    echo '</div>';
                    
                    echo '<div class="feature-content">';
                    echo '<h3>' . $feature['title'] . '</h3>';
                    echo '<p>' . $feature['description'] . '</p>';
                    
                    echo '<div class="feature-features-list">';
                    foreach ($feature['features'] as $feature_item) {
                        echo '<div class="feature-item">';
                        echo '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                        echo '<polyline points="20 6 9 17 4 12"></polyline>';
                        echo '</svg>';
                        echo '<span>' . $feature_item . '</span>';
                        echo '</div>';
                    }
                    echo '</div>';
                    
                    echo '<div class="feature-stats">';
                    foreach ($feature['stats'] as $value => $label) {
                        echo '<div class="stat-item-premium">';
                        echo '<span class="stat-value" style="color: ' . $feature['color'] . ';">' . $value . '</span>';
                        echo '<span class="stat-label">' . $label . '</span>';
                        echo '</div>';
                    }
                    echo '</div>';
                    
                    echo '<div class="feature-actions">';
                    echo '<a href="' . home_url('/features#' . strtolower(str_replace(' ', '-', $feature['title']))) . '" class="feature-link">';
                    echo __('Learn More', 'papaerboat');
                    echo '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                    echo '<line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline>';
                    echo '</svg>';
                    echo '</a>';
                    echo '<button class="feature-demo-btn" data-feature="' . strtolower(str_replace(' ', '-', $feature['title'])) . '">';
                    echo __('Try Demo', 'papaerboat');
                    echo '</button>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
            
            <div class="features-cta fade-in">
                <div class="cta-content">
                    <div class="cta-badge"><?php _e('LIMITED TIME OFFER', 'papaerboat'); ?></div>
                    <h3><?php _e('Ready to Transform Your Learning Journey?', 'papaerboat'); ?></h3>
                    <p><?php _e('Join thousands of students who are already achieving their educational goals with PaperBoat Academy. Start your free trial today!', 'papaerboat'); ?></p>
                    <div class="cta-features">
                        <div class="cta-feature">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1 0-20v-.92a10 10 0 0 1 0 20z"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            <span><?php _e('7-Day Free Trial', 'papaerboat'); ?></span>
                        </div>
                        <div class="cta-feature">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="2" y1="17" x2="6" y2="17"></line>
                            </svg>
                            <span><?php _e('No Credit Card Required', 'papaerboat'); ?></span>
                        </div>
                        <div class="cta-feature">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <path d="M12 12l8-3"></path>
                            </svg>
                            <span><?php _e('Cancel Anytime', 'papaerboat'); ?></span>
                        </div>
                    </div>
                    <div class="cta-buttons">
                        <a href="<?php echo home_url('/signup'); ?>" class="btn btn-primary btn-large">
                            <?php _e('Start Free Trial', 'papaerboat'); ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <a href="<?php echo home_url('/demo'); ?>" class="btn btn-outline btn-large">
                            <?php _e('Watch Demo', 'papaerboat'); ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="5 3 19 12 5 21 5 3"></polygon>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Parent-Focused Section -->
    <section class="section bg-light">
        <div class="container">
            <div class="two-column">
                <div class="fade-in">
                    <h2><?php _e('Supporting Parents in Education', 'papaerboat'); ?></h2>
                    <p><?php _e('We understand the important role parents play in their children\'s education. Our platform provides tools and resources to help you support your child\'s learning journey.', 'papaerboat'); ?></p>
                    <p><?php _e('Track progress, monitor performance, and stay involved every step of the way with our comprehensive parent dashboard.', 'papaerboat'); ?></p>
                    <a href="<?php echo home_url('/parent-portal'); ?>" class="btn btn-primary">
                        <?php _e('Parent Portal', 'papaerboat'); ?>
                    </a>
                </div>
                
                <div class="fade-in">
                    <div class="image-placeholder" style="background-image: url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=800&auto=format&fit=crop'); background-size: cover; background-position: center; height: 400px; border-radius: 12px; position: relative; overflow: hidden;">
                        <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(102, 126, 234, 0.8) 0%, rgba(118, 75, 162, 0.8) 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: 600;">
                            <?php _e('Parent Dashboard', 'papaerboat'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="section-large">
        <div class="container">
            <div class="pricing-card fade-in">
                <h2><?php _e('Simple, Affordable Pricing', 'papaerboat'); ?></h2>
                <div class="price">
                    $29<span class="price-period">/<?php _e('month', 'papaerboat'); ?></span>
                </div>
                <p><?php _e('Get unlimited access to all courses, lessons, and features. Cancel anytime.', 'papaerboat'); ?></p>
                <a href="<?php echo home_url('/signup'); ?>" class="btn btn-primary btn-large">
                    <?php _e('Start Free Trial', 'papaerboat'); ?>
                </a>
                <p style="margin-top: 1rem; font-size: 0.9rem; color: #666;">
                    <?php _e('14-day free trial. No credit card required.', 'papaerboat'); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Teaching Approach Section -->
    <section class="section bg-light" style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed; position: relative;">
        <div style="position: absolute; inset: 0; background: rgba(248, 249, 250, 0.95);"></div>
        <div class="container" style="position: relative; z-index: 1;">
            <div class="section-header fade-in">
                <h2><?php _e('Our Teaching Approach', 'papaerboat'); ?></h2>
                <p><?php _e('We believe in making education accessible, engaging, and effective for every student.', 'papaerboat'); ?></p>
            </div>
            
            <div class="grid grid-2">
                <div class="card fade-in">
                    <h3><?php _e('Personalized Learning', 'papaerboat'); ?></h3>
                    <p><?php _e('Our adaptive learning technology adjusts to each student\'s pace and style, ensuring optimal comprehension and retention.', 'papaerboat'); ?></p>
                </div>
                
                <div class="card fade-in">
                    <h3><?php _e('Real-World Applications', 'papaerboat'); ?></h3>
                    <p><?php _e('Connect classroom concepts to real-world scenarios through practical examples and hands-on projects.', 'papaerboat'); ?></p>
                </div>
                
                <div class="card fade-in">
                    <h3><?php _e('Continuous Assessment', 'papaerboat'); ?></h3>
                    <p><?php _e('Regular quizzes and assignments help track progress and identify areas for improvement.', 'papaerboat'); ?></p>
                </div>
                
                <div class="card fade-in">
                    <h3><?php _e('Collaborative Learning', 'papaerboat'); ?></h3>
                    <p><?php _e('Join study groups and discussion forums to learn with peers and share knowledge.', 'papaerboat'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Breakdown Section -->
    <section class="section-large" style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed; position: relative;">
        <div style="position: absolute; inset: 0; background: rgba(255, 255, 255, 0.95);"></div>
        <div class="container" style="position: relative; z-index: 1;">
            <div class="section-header fade-in">
                <h2><?php _e('Courses by Level', 'papaerboat'); ?></h2>
                <p><?php _e('Find the perfect courses for your educational journey.', 'papaerboat'); ?></p>
            </div>
            
            <div class="course-levels">
                <div class="level-section fade-in">
                    <h3><?php _e('Elementary School', 'papaerboat'); ?></h3>
                    <p><?php _e('Building strong foundations in core subjects with engaging, age-appropriate content.', 'papaerboat'); ?></p>
                    <div class="course-stats">
                        <span class="stat"><?php _e('25+ Courses', 'papaerboat'); ?></span>
                        <span class="stat"><?php _e('500+ Lessons', 'papaerboat'); ?></span>
                    </div>
                </div>
                
                <div class="level-section fade-in">
                    <h3><?php _e('Middle School', 'papaerboat'); ?></h3>
                    <p><?php _e('Developing critical thinking skills and deeper understanding of complex topics.', 'papaerboat'); ?></p>
                    <div class="course-stats">
                        <span class="stat"><?php _e('30+ Courses', 'papaerboat'); ?></span>
                        <span class="stat"><?php _e('750+ Lessons', 'papaerboat'); ?></span>
                    </div>
                </div>
                
                <div class="level-section fade-in">
                    <h3><?php _e('High School', 'papaerboat'); ?></h3>
                    <p><?php _e('Advanced coursework preparing students for college and career success.', 'papaerboat'); ?></p>
                    <div class="course-stats">
                        <span class="stat"><?php _e('40+ Courses', 'papaerboat'); ?></span>
                        <span class="stat"><?php _e('1000+ Lessons', 'papaerboat'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Preview Section -->
    <section class="section bg-light">
        <div class="container">
            <div class="section-header fade-in">
                <h2><?php _e('Sample Lessons', 'papaerboat'); ?></h2>
                <p><?php _e('Get a glimpse of our high-quality video content.', 'papaerboat'); ?></p>
            </div>
            
            <div class="grid grid-4">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="video-card fade-in">
                        <div class="video-thumbnail" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 200px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; cursor: pointer;">
                            <?php _e('Play', 'papaerboat'); ?>
                        </div>
                        <h4><?php _e('Sample Lesson', 'papaerboat'); ?> <?php echo $i; ?></h4>
                        <p><?php _e('Introduction to the topic', 'papaerboat'); ?></p>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section-large">
        <div class="container">
            <div class="section-header fade-in">
                <h2><?php _e('What Parents and Students Say', 'papaerboat'); ?></h2>
                <p><?php _e('Real experiences from our learning community.', 'papaerboat'); ?></p>
            </div>
            
            <div class="testimonials">
                <div class="testimonial fade-in">
                    <div class="testimonial-text">
                        "<?php _e('PaperBoat Academy has transformed my child\'s learning experience. The interactive lessons and expert instructors have made a significant difference in their academic performance.', 'papaerboat'); ?>"
                    </div>
                    <div class="testimonial-author">
                        <?php _e('Sarah Johnson', 'papaerboat'); ?> - <?php _e('Parent', 'papaerboat'); ?>
                    </div>
                </div>
                
                <div class="testimonial fade-in">
                    <div class="testimonial-text">
                        "<?php _e('I love how I can learn at my own pace. The video lessons are clear and engaging, and the practice exercises really help me understand the concepts better.', 'papaerboat'); ?>"
                    </div>
                    <div class="testimonial-author">
                        <?php _e('Michael Chen', 'papaerboat'); ?> - <?php _e('Student', 'papaerboat'); ?>
                    </div>
                </div>
                
                <div class="testimonial fade-in">
                    <div class="testimonial-text">
                        "<?php _e('The parent dashboard gives me great insights into my children\'s progress. I can see exactly where they need help and celebrate their achievements.', 'papaerboat'); ?>"
                    </div>
                    <div class="testimonial-author">
                        <?php _e('Emily Davis', 'papaerboat'); ?> - <?php _e('Parent', 'papaerboat'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="section bg-gray" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed;">
        <div class="container">
            <div class="final-cta fade-in" style="text-align: center;">
                <h2 style="color: white;"><?php _e('Ready to Start Learning?', 'papaerboat'); ?></h2>
                <p style="color: rgba(255, 255, 255, 0.9);"><?php _e('Join thousands of students who are already excelling with PaperBoat Academy.', 'papaerboat'); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo home_url('/signup'); ?>" class="btn btn-primary btn-large" style="background-color: white; color: #333;">
                        <?php _e('Start Free Trial', 'papaerboat'); ?>
                    </a>
                    <a href="<?php echo home_url('/courses'); ?>" class="btn btn-outline btn-large" style="border-color: white; color: white;">
                        <?php _e('Browse Courses', 'papaerboat'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
