<?php get_header(); ?>

<main>
    <?php while (have_posts()) : the_post(); ?>
        <section class="section">
            <div class="container">
                <div class="course-header">
                    <h1><?php the_title(); ?></h1>
                    <?php if (get_the_excerpt()): ?>
                        <p><?php the_excerpt(); ?></p>
                    <?php endif; ?>
                    
                    <div class="course-meta">
                        <?php
                        $lesson_count = get_post_meta(get_the_ID(), '_lesson_count', true);
                        if ($lesson_count) {
                            echo '<span class="lesson-count">' . sprintf(_n('%d Lesson', '%d Lessons', $lesson_count, 'papaerboat'), $lesson_count) . '</span>';
                        }
                        ?>
                        
                        <?php
                        $categories = get_the_terms(get_the_ID(), 'course_category');
                        if ($categories && !is_wp_error($categories)) {
                            echo '<div class="course-categories">';
                            foreach ($categories as $category) {
                                echo '<span class="category-tag">' . esc_html($category->name) . '</span>';
                            }
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
                
                <div class="course-content">
                    <div class="course-description">
                        <?php the_content(); ?>
                    </div>
                    
                    <?php
                    $video_url = get_post_meta(get_the_ID(), '_video_url', true);
                    if ($video_url):
                    ?>
                        <div class="course-video">
                            <h3><?php _e('Course Introduction', 'papaerboat'); ?></h3>
                            <div class="video-container">
                                <?php
                                $video_id = '';
                                if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) {
                                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/', $video_url, $matches);
                                    $video_id = isset($matches[1]) ? $matches[1] : '';
                                }
                                
                                if ($video_id) {
                                    echo '<iframe width="100%" height="500" src="https://www.youtube.com/embed/' . esc_attr($video_id) . '" frameborder="0" allowfullscreen></iframe>';
                                } else {
                                    echo '<video width="100%" height="500" controls><source src="' . esc_url($video_url) . '" type="video/mp4">' . __('Your browser does not support the video tag.', 'papaerboat') . '</video>';
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        
        <!-- Lessons Section -->
        <section class="section bg-light">
            <div class="container">
                <h2><?php _e('Course Lessons', 'papaerboat'); ?></h2>
                
                <?php
                $lessons = get_posts(array(
                    'post_type' => 'lesson',
                    'meta_key' => '_course_id',
                    'meta_value' => get_the_ID(),
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order',
                    'order' => 'ASC'
                ));
                
                if ($lessons):
                ?>
                    <div class="lessons-list">
                        <?php foreach ($lessons as $lesson): ?>
                            <div class="lesson-item">
                                <h3><?php echo esc_html($lesson->post_title); ?></h3>
                                <div class="lesson-meta">
                                    <span class="lesson-number"><?php printf(__('Lesson %d', 'papaerboat'), $lesson->menu_order + 1); ?></span>
                                </div>
                                
                                <?php
                                $lesson_video_url = get_post_meta($lesson->ID, '_video_url', true);
                                if ($lesson_video_url):
                                ?>
                                    <div class="lesson-video">
                                        <?php
                                        $lesson_video_id = '';
                                        if (strpos($lesson_video_url, 'youtube.com') !== false || strpos($lesson_video_url, 'youtu.be') !== false) {
                                            preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/', $lesson_video_url, $matches);
                                            $lesson_video_id = isset($matches[1]) ? $matches[1] : '';
                                        }
                                        
                                        if ($lesson_video_id) {
                                            echo '<iframe width="100%" height="315" src="https://www.youtube.com/embed/' . esc_attr($lesson_video_id) . '" frameborder="0" allowfullscreen></iframe>';
                                        } else {
                                            echo '<video width="100%" height="315" controls><source src="' . esc_url($lesson_video_url) . '" type="video/mp4">' . __('Your browser does not support the video tag.', 'papaerboat') . '</video>';
                                        }
                                        ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="lesson-content">
                                    <?php echo wpautop(wp_kses_post($lesson->post_content)); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p><?php _e('No lessons available for this course yet.', 'papaerboat'); ?></p>
                <?php endif; ?>
            </div>
        </section>
        
        <!-- Related Courses -->
        <section class="section">
            <div class="container">
                <h2><?php _e('Related Courses', 'papaerboat'); ?></h2>
                
                <?php
                $related_courses = get_posts(array(
                    'post_type' => 'course',
                    'posts_per_page' => 3,
                    'post__not_in' => array(get_the_ID()),
                    'orderby' => 'rand'
                ));
                
                if ($related_courses):
                ?>
                    <div class="grid grid-3">
                        <?php foreach ($related_courses as $course): ?>
                            <div class="card">
                                <h3><a href="<?php echo get_permalink($course->ID); ?>"><?php echo esc_html($course->post_title); ?></a></h3>
                                <p><?php echo wp_trim_words($course->post_content, 20, '...'); ?></p>
                                <a href="<?php echo get_permalink($course->ID); ?>" class="btn btn-outline">
                                    <?php _e('View Course', 'papaerboat'); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
