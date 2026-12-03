<?php get_header(); ?>

<?php pentasync_breadcrumbs(); ?>

<main class="container py-5">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article>
            <h1 class="page-title"><?php esc_html(get_the_title()); ?></h1>
            <div class="page-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>