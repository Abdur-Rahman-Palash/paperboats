<?php get_header(); ?>

<main>
    <?php while (have_posts()) : the_post(); ?>
        <section class="section">
            <div class="container">
                <div class="page-header">
                    <h1><?php the_title(); ?></h1>
                </div>
                
                <div class="page-content">
                    <?php the_content(); ?>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
