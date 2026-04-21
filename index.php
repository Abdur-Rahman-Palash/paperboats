<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?> <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php get_header(); ?>

<main>
    <div class="container">
        <div class="section">
            <h1><?php _e('Welcome to PaperBoat Academy', 'papaerboat'); ?></h1>
            <p><?php _e('Your journey to quality education starts here.', 'papaerboat'); ?></p>
        </div>
    </div>
</main>

<?php get_footer(); ?>

</body>
</html>
