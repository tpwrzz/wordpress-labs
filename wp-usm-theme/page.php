<?php get_header(); ?>

<main class="main-content">

    <?php
    if (have_posts()):

        while (have_posts()):
            the_post();
            ?>

            <article class="page-content">

                <h1><?php the_title(); ?></h1>

                <?php the_content(); ?>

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