<?php get_header(); ?>

<main>
    <section class="section">
        <div class="container">
            <div class="archive-header">
                <h1><?php _e('All Courses', 'papaerboat'); ?></h1>
                <p><?php _e('Explore our comprehensive course catalog.', 'papaerboat'); ?></p>
            </div>
            
            <?php if (have_posts()): ?>
                <div class="courses-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="course-card card">
                            <?php if (has_post_thumbnail()): ?>
                                <div class="course-thumbnail">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="course-info">
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                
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
                                        $category_names = array();
                                        foreach ($categories as $category) {
                                            $category_names[] = esc_html($category->name);
                                        }
                                        echo '<span class="category-list">' . implode(', ', $category_names) . '</span>';
                                    }
                                    ?>
                                </div>
                                
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                                    <?php _e('View Course', 'papaerboat'); ?>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                
                <?php the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => __('&laquo; Previous', 'papaerboat'),
                    'next_text' => __('Next &raquo;', 'papaerboat'),
                )); ?>
                
            <?php else: ?>
                <p><?php _e('No courses found.', 'papaerboat'); ?></p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
