<?php
/**
 * PaperBoat Academy Theme Functions
 */

// Theme setup
function papaerboat_theme_setup() {
    // Add theme support
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('custom-logo');
    
    // Register menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'papaerboat'),
        'footer' => __('Footer Menu', 'papaerboat'),
    ));
}
add_action('after_setup_theme', 'papaerboat_theme_setup');

// Enqueue scripts and styles
function papaerboat_scripts() {
    wp_enqueue_style('papaerboat-style', get_stylesheet_uri());
    wp_enqueue_script('papaerboat-script', get_template_directory_uri() . '/js/script.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'papaerboat_scripts');

// Register custom post types
function papaerboat_custom_post_types() {
    // Courses Post Type
    register_post_type('course', array(
        'labels' => array(
            'name' => __('Courses', 'papaerboat'),
            'singular_name' => __('Course', 'papaerboat'),
            'add_new' => __('Add New Course', 'papaerboat'),
            'add_new_item' => __('Add New Course', 'papaerboat'),
            'edit_item' => __('Edit Course', 'papaerboat'),
            'new_item' => __('New Course', 'papaerboat'),
            'view_item' => __('View Course', 'papaerboat'),
            'search_items' => __('Search Courses', 'papaerboat'),
            'not_found' => __('No courses found', 'papaerboat'),
            'not_found_in_trash' => __('No courses found in trash', 'papaerboat'),
            'all_items' => __('All Courses', 'papaerboat'),
            'menu_name' => __('Courses', 'papaerboat'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-book-alt',
        'rewrite' => array('slug' => 'courses'),
        'show_in_rest' => true,
    ));
    
    // Lessons Post Type
    register_post_type('lesson', array(
        'labels' => array(
            'name' => __('Lessons', 'papaerboat'),
            'singular_name' => __('Lesson', 'papaerboat'),
            'add_new' => __('Add New Lesson', 'papaerboat'),
            'add_new_item' => __('Add New Lesson', 'papaerboat'),
            'edit_item' => __('Edit Lesson', 'papaerboat'),
            'new_item' => __('New Lesson', 'papaerboat'),
            'view_item' => __('View Lesson', 'papaerboat'),
            'search_items' => __('Search Lessons', 'papaerboat'),
            'not_found' => __('No lessons found', 'papaerboat'),
            'not_found_in_trash' => __('No lessons found in trash', 'papaerboat'),
            'all_items' => __('All Lessons', 'papaerboat'),
            'menu_name' => __('Lessons', 'papaerboat'),
        ),
        'public' => true,
        'has_archive' => false,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-video-alt',
        'show_in_rest' => true,
    ));
}
add_action('init', 'papaerboat_custom_post_types');

// Register taxonomies
function papaerboat_taxonomies() {
    // Course Categories
    register_taxonomy('course_category', array('course'), array(
        'labels' => array(
            'name' => __('Course Categories', 'papaerboat'),
            'singular_name' => __('Course Category', 'papaerboat'),
            'search_items' => __('Search Course Categories', 'papaerboat'),
            'all_items' => __('All Course Categories', 'papaerboat'),
            'parent_item' => __('Parent Course Category', 'papaerboat'),
            'parent_item_colon' => __('Parent Course Category:', 'papaerboat'),
            'edit_item' => __('Edit Course Category', 'papaerboat'),
            'update_item' => __('Update Course Category', 'papaerboat'),
            'add_new_item' => __('Add New Course Category', 'papaerboat'),
            'new_item_name' => __('New Course Category Name', 'papaerboat'),
            'menu_name' => __('Course Categories', 'papaerboat'),
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'course-category'),
        'show_in_rest' => true,
    ));
    
    // Course Levels
    register_taxonomy('course_level', array('course'), array(
        'labels' => array(
            'name' => __('Course Levels', 'papaerboat'),
            'singular_name' => __('Course Level', 'papaerboat'),
            'search_items' => __('Search Course Levels', 'papaerboat'),
            'all_items' => __('All Course Levels', 'papaerboat'),
            'parent_item' => __('Parent Course Level', 'papaerboat'),
            'parent_item_colon' => __('Parent Course Level:', 'papaerboat'),
            'edit_item' => __('Edit Course Level', 'papaerboat'),
            'update_item' => __('Update Course Level', 'papaerboat'),
            'add_new_item' => __('Add New Course Level', 'papaerboat'),
            'new_item_name' => __('New Course Level Name', 'papaerboat'),
            'menu_name' => __('Course Levels', 'papaerboat'),
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'course-level'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'papaerboat_taxonomies');

// Custom fields for courses
function papaerboat_course_meta_boxes() {
    add_meta_box(
        'course_details',
        __('Course Details', 'papaerboat'),
        'papaerboat_course_meta_box_callback',
        'course',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'papaerboat_course_meta_boxes');

function papaerboat_course_meta_box_callback($post) {
    wp_nonce_field('papaerboat_save_course_meta', 'papaerboat_course_meta_nonce');
    
    $lesson_count = get_post_meta($post->ID, '_lesson_count', true);
    $video_url = get_post_meta($post->ID, '_video_url', true);
    
    echo '<label for="lesson_count">' . __('Number of Lessons:', 'papaerboat') . '</label>';
    echo '<input type="number" id="lesson_count" name="lesson_count" value="' . esc_attr($lesson_count) . '" style="width: 100%; margin-bottom: 10px;">';
    
    echo '<label for="video_url">' . __('Video URL:', 'papaerboat') . '</label>';
    echo '<input type="url" id="video_url" name="video_url" value="' . esc_attr($video_url) . '" style="width: 100%;">';
}

function papaerboat_save_course_meta($post_id) {
    if (!isset($_POST['papaerboat_course_meta_nonce']) || !wp_verify_nonce($_POST['papaerboat_course_meta_nonce'], 'papaerboat_save_course_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (isset($_POST['lesson_count'])) {
        update_post_meta($post_id, '_lesson_count', sanitize_text_field($_POST['lesson_count']));
    }
    
    if (isset($_POST['video_url'])) {
        update_post_meta($post_id, '_video_url', esc_url_raw($_POST['video_url']));
    }
}
add_action('save_post', 'papaerboat_save_course_meta');

// Custom fields for lessons
function papaerboat_lesson_meta_boxes() {
    add_meta_box(
        'lesson_details',
        __('Lesson Details', 'papaerboat'),
        'papaerboat_lesson_meta_box_callback',
        'lesson',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'papaerboat_lesson_meta_boxes');

function papaerboat_lesson_meta_box_callback($post) {
    wp_nonce_field('papaerboat_save_lesson_meta', 'papaerboat_lesson_meta_nonce');
    
    $video_url = get_post_meta($post->ID, '_video_url', true);
    $course_id = get_post_meta($post->ID, '_course_id', true);
    
    echo '<label for="video_url">' . __('Video URL:', 'papaerboat') . '</label>';
    echo '<input type="url" id="video_url" name="video_url" value="' . esc_attr($video_url) . '" style="width: 100%; margin-bottom: 10px;">';
    
    echo '<label for="course_id">' . __('Associated Course:', 'papaerboat') . '</label>';
    echo '<select id="course_id" name="course_id" style="width: 100%;">';
    echo '<option value="">' . __('Select a course', 'papaerboat') . '</option>';
    
    $courses = get_posts(array('post_type' => 'course', 'numberposts' => -1));
    foreach ($courses as $course) {
        $selected = selected($course_id, $course->ID, false);
        echo '<option value="' . esc_attr($course->ID) . '" ' . $selected . '>' . esc_html($course->post_title) . '</option>';
    }
    
    echo '</select>';
}

function papaerboat_save_lesson_meta($post_id) {
    if (!isset($_POST['papaerboat_lesson_meta_nonce']) || !wp_verify_nonce($_POST['papaerboat_lesson_meta_nonce'], 'papaerboat_save_lesson_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (isset($_POST['video_url'])) {
        update_post_meta($post_id, '_video_url', esc_url_raw($_POST['video_url']));
    }
    
    if (isset($_POST['course_id'])) {
        update_post_meta($post_id, '_course_id', sanitize_text_field($_POST['course_id']));
    }
}
add_action('save_post', 'papaerboat_save_lesson_meta');

// Theme options
function papaerboat_theme_options() {
    add_theme_support('customize-selective-refresh-widgets');
}
add_action('after_setup_theme', 'papaerboat_theme_options');
