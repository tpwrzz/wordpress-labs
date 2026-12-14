<?php get_header(); ?>

<main class="main-content">

    <?php
    if (have_posts()):

        while (have_posts()):
            the_post();
            ?>

            <article class="single-post">

                <h1><?php the_title(); ?></h1>

                <p class="post-meta">
                    Published on <?php echo get_the_date(); ?>
                </p>

                <div class="post-content">
                    <?php the_content(); ?>
                </div>

            </article>

            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>

            <?php
        endwhile;

    endif;
    ?>

</main>

<?php get_sidebar(); ?>

<?php get_footer(); ?>