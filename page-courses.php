<?php
/*
Template Name: Courses Page
*/

get_header(); ?>

<!-- Courses Hero Section -->
<section class="courses-hero" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%), url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="container">
        <div class="courses-hero-content">
            <div class="hero-badge"><?php _e('EXPLORE COURSES', 'papaerboat'); ?></div>
            <h1><?php _e('Discover Your Learning Journey', 'papaerboat'); ?></h1>
            <p><?php _e('Choose from our comprehensive catalog of courses designed to help you achieve your goals and advance your career.', 'papaerboat'); ?></p>
            <div class="course-search">
                <div class="search-container">
                    <input type="text" id="courseSearch" placeholder="<?php _e('Search for courses...', 'papaerboat'); ?>">
                    <button class="search-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="hero-stats">
                <div class="hero-stat-item">
                    <span class="stat-number">150+</span>
                    <span class="stat-label"><?php _e('Courses', 'papaerboat'); ?></span>
                </div>
                <div class="hero-stat-item">
                    <span class="stat-number">50K+</span>
                    <span class="stat-label"><?php _e('Students', 'papaerboat'); ?></span>
                </div>
                <div class="hero-stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label"><?php _e('Instructors', 'papaerboat'); ?></span>
                </div>
                <div class="hero-stat-item">
                    <span class="stat-number">98%</span>
                    <span class="stat-label"><?php _e('Satisfaction', 'papaerboat'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Course Categories Section -->
<section class="course-categories section">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('BROWSE BY CATEGORY', 'papaerboat'); ?></div>
            <h2><?php _e('Find Your Perfect Course', 'papaerboat'); ?></h2>
            <p><?php _e('Explore our diverse range of categories and discover courses tailored to your interests and goals.', 'papaerboat'); ?></p>
        </div>
        
        <div class="categories-filter">
            <button class="category-btn active" data-category="all"><?php _e('All Courses', 'papaerboat'); ?></button>
            <button class="category-btn" data-category="business"><?php _e('Business', 'papaerboat'); ?></button>
            <button class="category-btn" data-category="technology"><?php _e('Technology', 'papaerboat'); ?></button>
            <button class="category-btn" data-category="design"><?php _e('Design', 'papaerboat'); ?></button>
            <button class="category-btn" data-category="marketing"><?php _e('Marketing', 'papaerboat'); ?></button>
            <button class="category-btn" data-category="photography"><?php _e('Photography', 'papaerboat'); ?></button>
            <button class="category-btn" data-category="music"><?php _e('Music', 'papaerboat'); ?></button>
        </div>
    </div>
</section>

<!-- Featured Courses Section -->
<section class="featured-courses section bg-light">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('FEATURED COURSES', 'papaerboat'); ?></div>
            <h2><?php _e('Popular & Recommended', 'papaerboat'); ?></h2>
            <p><?php _e('Hand-picked courses that our students love and recommend.', 'papaerboat'); ?></p>
        </div>
        
        <div class="courses-grid">
            <?php
            $featured_courses = array(
                array(
                    'title' => __('Complete Web Development Bootcamp', 'papaerboat'),
                    'instructor' => __('Sarah Johnson', 'papaerboat'),
                    'category' => 'technology',
                    'level' => __('Beginner to Advanced', 'papaerboat'),
                    'duration' => __('40 hours', 'papaerboat'),
                    'students' => '15,234',
                    'rating' => '4.8',
                    'price' => '$89.99',
                    'original_price' => '$199.99',
                    'image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?q=80&w=600&auto=format&fit=crop',
                    'badge' => __('Bestseller', 'papaerboat'),
                    'description' => __('Learn web development from scratch with HTML, CSS, JavaScript, React, Node.js and more.', 'papaerboat')
                ),
                array(
                    'title' => __('Digital Marketing Masterclass', 'papaerboat'),
                    'instructor' => __('Michael Chen', 'papaerboat'),
                    'category' => 'marketing',
                    'level' => __('Intermediate', 'papaerboat'),
                    'duration' => __('25 hours', 'papaerboat'),
                    'students' => '12,456',
                    'rating' => '4.7',
                    'price' => '$79.99',
                    'original_price' => '$179.99',
                    'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=600&auto=format&fit=crop',
                    'badge' => __('Hot & New', 'papaerboat'),
                    'description' => __('Master digital marketing strategies including SEO, social media, and content marketing.', 'papaerboat')
                ),
                array(
                    'title' => __('UI/UX Design Fundamentals', 'papaerboat'),
                    'instructor' => __('Emily Rodriguez', 'papaerboat'),
                    'category' => 'design',
                    'level' => __('Beginner', 'papaerboat'),
                    'duration' => __('30 hours', 'papaerboat'),
                    'students' => '8,923',
                    'rating' => '4.9',
                    'price' => '$69.99',
                    'original_price' => '$149.99',
                    'image' => 'https://images.unsplash.com/photo-1559028006-333a706c5ca8?q=80&w=600&auto=format&fit=crop',
                    'badge' => __('Top Rated', 'papaerboat'),
                    'description' => __('Learn the principles of user interface and user experience design.', 'papaerboat')
                ),
                array(
                    'title' => __('Python for Data Science', 'papaerboat'),
                    'instructor' => __('David Kim', 'papaerboat'),
                    'category' => 'technology',
                    'level' => __('Intermediate', 'papaerboat'),
                    'duration' => __('35 hours', 'papaerboat'),
                    'students' => '10,567',
                    'rating' => '4.8',
                    'price' => '$94.99',
                    'original_price' => '$189.99',
                    'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=600&auto=format&fit=crop',
                    'badge' => __('Trending', 'papaerboat'),
                    'description' => __('Learn Python programming for data analysis, machine learning, and artificial intelligence.', 'papaerboat')
                ),
                array(
                    'title' => __('Business Strategy & Management', 'papaerboat'),
                    'instructor' => __('Lisa Anderson', 'papaerboat'),
                    'category' => 'business',
                    'level' => __('Advanced', 'papaerboat'),
                    'duration' => __('28 hours', 'papaerboat'),
                    'students' => '6,234',
                    'rating' => '4.6',
                    'price' => '$84.99',
                    'original_price' => '$169.99',
                    'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=600&auto=format&fit=crop',
                    'badge' => __('Expert Level', 'papaerboat'),
                    'description' => __('Develop strategic thinking and management skills for business success.', 'papaerboat')
                ),
                array(
                    'title' => __('Photography Masterclass', 'papaerboat'),
                    'instructor' => __('James Wilson', 'papaerboat'),
                    'category' => 'photography',
                    'level' => __('All Levels', 'papaerboat'),
                    'duration' => '__("22 hours", 'papaerboat')',
                    'students' => '9,876',
                    'rating' => '4.9',
                    'price' => '$74.99',
                    'original_price' => '$159.99',
                    'image' => 'https://images.unsplash.com/photo-1603732553081-2c1b764303a1?q=80&w=600&auto=format&fit=crop',
                    'badge' => __('Award Winning', 'papaerboat'),
                    'description' => __('Master photography techniques from basics to professional level.', 'papaerboat')
                )
            );
            
            foreach ($featured_courses as $index => $course) {
                echo '<div class="course-card fade-in" style="animation-delay: ' . ($index * 0.1) . 's;" data-category="' . $course['category'] . '">';
                echo '<div class="course-image">';
                echo '<img src="' . $course['image'] . '" alt="' . esc_attr($course['title']) . '">';
                echo '<div class="course-badge">' . $course['badge'] . '</div>';
                echo '<div class="course-overlay">';
                echo '<button class="preview-btn" data-course="' . esc_attr($course['title']) . '">';
                echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                echo '<polygon points="5 3 19 12 5 21 5 3"></polygon>';
                echo '</svg>';
                echo __('Preview', 'papaerboat');
                echo '</button>';
                echo '</div>';
                echo '</div>';
                
                echo '<div class="course-content">';
                echo '<div class="course-category">' . ucfirst($course['category']) . '</div>';
                echo '<h3>' . $course['title'] . '</h3>';
                echo '<p>' . $course['description'] . '</p>';
                
                echo '<div class="course-instructor">';
                echo '<img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=40&auto=format&fit=crop" alt="' . esc_attr($course['instructor']) . '">';
                echo '<div class="instructor-info">';
                echo '<span class="instructor-name">' . $course['instructor'] . '</span>';
                echo '<span class="instructor-title">' . __('Expert Instructor', 'papaerboat') . '</span>';
                echo '</div>';
                echo '</div>';
                
                echo '<div class="course-meta">';
                echo '<div class="meta-item">';
                echo '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                echo '<path d="M12 2L2 7l10 5 10-5-10-5z"></path>';
                echo '<path d="M2 17l10 5 10-5"></path>';
                echo '<path d="M2 12l10 5 10-5"></path>';
                echo '</svg>';
                echo '<span>' . $course['level'] . '</span>';
                echo '</div>';
                echo '<div class="meta-item">';
                echo '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                echo '<circle cx="12" cy="12" r="10"></circle>';
                echo '<polyline points="12 6 12 12 16 14"></polyline>';
                echo '</svg>';
                echo '<span>' . $course['duration'] . '</span>';
                echo '</div>';
                echo '<div class="meta-item">';
                echo '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
                echo '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>';
                echo '<circle cx="9" cy="7" r="4"></circle>';
                echo '</svg>';
                echo '<span>' . $course['students'] . ' ' . __('students', 'papaerboat') . '</span>';
                echo '</div>';
                echo '</div>';
                
                echo '<div class="course-rating">';
                echo '<div class="stars">';
                for ($i = 1; $i <= 5; $i++) {
                    $filled = $i <= floor($course['rating']);
                    echo '<span class="star ' . ($filled ? 'filled' : '') . '">'; 
                    echo $filled ? 'â' : 'â';
                    echo '</span>';
                }
                echo '</div>';
                echo '<span class="rating-text">' . $course['rating'] . ' (' . number_format($course['students'] * 0.3) . ')</span>';
                echo '</div>';
                
                echo '<div class="course-footer">';
                echo '<div class="course-price">';
                echo '<span class="current-price">' . $course['price'] . '</span>';
                echo '<span class="original-price">' . $course['original_price'] . '</span>';
                echo '</div>';
                echo '<button class="btn btn-primary enroll-btn" data-course="' . esc_attr($course['title']) . '">';
                echo __('Enroll Now', 'papaerboat');
                echo '</button>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
        
        <div class="load-more-container">
            <button class="btn btn-outline btn-large" id="loadMoreCourses">
                <?php _e('Load More Courses', 'papaerboat'); ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
        </div>
    </div>
</section>

<!-- Learning Paths Section -->
<section class="learning-paths section">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('LEARNING PATHS', 'papaerboat'); ?></div>
            <h2><?php _e('Structured Learning Journeys', 'papaerboat'); ?></h2>
            <p><?php _e('Follow our expert-designed learning paths to achieve specific career goals and skill milestones.', 'papaerboat'); ?></p>
        </div>
        
        <div class="paths-grid">
            <div class="path-card fade-in" style="animation-delay: 0.1s;">
                <div class="path-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
                    </svg>
                </div>
                <h3><?php _e('Full Stack Developer', 'papaerboat'); ?></h3>
                <p><?php _e('Become a complete web developer with front-end and back-end skills.', 'papaerboat'); ?></p>
                <div class="path-details">
                    <div class="path-courses">
                        <span><?php _e('12 Courses', 'papaerboat'); ?></span>
                        <span><?php _e('6 Months', 'papaerboat'); ?></span>
                    </div>
                    <div class="path-level">
                        <span class="level-badge intermediate"><?php _e('Intermediate', 'papaerboat'); ?></span>
                    </div>
                </div>
                <button class="btn btn-outline path-btn"><?php _e('View Path', 'papaerboat'); ?></button>
            </div>
            
            <div class="path-card fade-in" style="animation-delay: 0.2s;">
                <div class="path-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                        <path d="M2 17l10 5 10-5"></path>
                        <path d="M2 12l10 5 10-5"></path>
                    </svg>
                </div>
                <h3><?php _e('Data Science Professional', 'papaerboat'); ?></h3>
                <p><?php _e('Master data analysis, machine learning, and AI technologies.', 'papaerboat'); ?></p>
                <div class="path-details">
                    <div class="path-courses">
                        <span><?php _e('15 Courses', 'papaerboat'); ?></span>
                        <span><?php _e('8 Months', 'papaerboat'); ?></span>
                    </div>
                    <div class="path-level">
                        <span class="level-badge advanced"><?php _e('Advanced', 'papaerboat'); ?></span>
                    </div>
                </div>
                <button class="btn btn-outline path-btn"><?php _e('View Path', 'papaerboat'); ?></button>
            </div>
            
            <div class="path-card fade-in" style="animation-delay: 0.3s;">
                <div class="path-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                        <rect x="2" y="17" width="20" height="2"></rect>
                        <path d="M2 12l10 5 10-5"></path>
                    </svg>
                </div>
                <h3><?php _e('Digital Marketing Expert', 'papaerboat'); ?></h3>
                <p><?php _e('Learn comprehensive digital marketing strategies and tactics.', 'papaerboat'); ?></p>
                <div class="path-details">
                    <div class="path-courses">
                        <span><?php _e('10 Courses', 'papaerboat'); ?></span>
                        <span><?php _e('4 Months', 'papaerboat'); ?></span>
                    </div>
                    <div class="path-level">
                        <span class="level-badge beginner"><?php _e('Beginner', 'papaerboat'); ?></span>
                    </div>
                </div>
                <button class="btn btn-outline path-btn"><?php _e('View Path', 'papaerboat'); ?></button>
            </div>
        </div>
    </div>
</section>

<!-- Student Success Section -->
<section class="student-success section bg-light">
    <div class="container">
        <div class="section-header fade-in">
            <div class="section-badge"><?php _e('STUDENT SUCCESS', 'papaerboat'); ?></div>
            <h2><?php _e('Real Stories, Real Results', 'papaerboat'); ?></h2>
            <p><?php _e('See how our students have transformed their careers and lives through our courses.', 'papaerboat'); ?></p>
        </div>
        
        <div class="success-stories">
            <div class="story-card fade-in" style="animation-delay: 0.1s;">
                <div class="story-image">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop" alt="<?php _e('Student Success Story', 'papaerboat'); ?>">
                </div>
                <div class="story-content">
                    <blockquote>
                        "<?php _e('PaperBoat Academy completely changed my career trajectory. The courses were practical and the instructors were amazing!', 'papaerboat'); ?>"
                    </blockquote>
                    <div class="story-author">
                        <h4><?php _e('Alex Thompson', 'papaerboat'); ?></h4>
                        <p><?php _e('Full Stack Developer at Tech Corp', 'papaerboat'); ?></p>
                    </div>
                    <div class="story-achievement">
                        <span class="achievement-badge"><?php _e('Career Change', 'papaerboat'); ?></span>
                        <span class="achievement-details"><?php _e('Marketing to Development', 'papaerboat'); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="story-card fade-in" style="animation-delay: 0.2s;">
                <div class="story-image">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b332c5ca?q=80&w=400&auto=format&fit=crop" alt="<?php _e('Student Success Story', 'papaerboat'); ?>">
                </div>
                <div class="story-content">
                    <blockquote>
                        "<?php _e('The flexibility of learning at my own pace while working full-time was incredible. I got promoted within 6 months!', 'papaerboat'); ?>"
                    </blockquote>
                    <div class="story-author">
                        <h4><?php _e('Maria Garcia', 'papaerboat'); ?></h4>
                        <p><?php _e('Marketing Manager', 'papaerboat'); ?></p>
                    </div>
                    <div class="story-achievement">
                        <span class="achievement-badge"><?php _e('Promotion', 'papaerboat'); ?></span>
                        <span class="achievement-details"><?php _e('Coordinator to Manager', 'papaerboat'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="courses-cta section">
    <div class="container">
        <div class="cta-content fade-in">
            <div class="cta-badge"><?php _e('START LEARNING TODAY', 'papaerboat'); ?></div>
            <h2><?php _e('Ready to Begin Your Journey?', 'papaerboat'); ?></h2>
            <p><?php _e('Join thousands of students who are already advancing their careers with our courses.', 'papaerboat'); ?></p>
            <div class="cta-features">
                <div class="cta-feature">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1 0-20v-.92a10 10 0 0 1 0 20z"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <span><?php _e('30-Day Money Back Guarantee', 'papaerboat'); ?></span>
                </div>
                <div class="cta-feature">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span><?php _e('Lifetime Access', 'papaerboat'); ?></span>
                </div>
                <div class="cta-feature">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    <span><?php _e('Certificate of Completion', 'papaerboat'); ?></span>
                </div>
            </div>
            <div class="cta-buttons">
                <a href="<?php echo home_url('/signup'); ?>" class="btn btn-primary btn-large">
                    <?php _e('Get Started Free', 'papaerboat'); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
                <a href="<?php echo home_url('/pricing'); ?>" class="btn btn-outline btn-large">
                    <?php _e('View Pricing', 'papaerboat'); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                        <path d="M2 17l10 5 10-5"></path>
                        <path d="M2 12l10 5 10-5"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
