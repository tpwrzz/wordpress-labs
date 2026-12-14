<?php get_header(); ?>

<main class="main-content">

    <h1>
        <?php the_archive_title(); ?>
    </h1>

    <?php the_archive_description(); ?>

    <?php
    if (have_posts()):

        while (have_posts()):
            the_post();
            ?>

            <article class="archive-post">

                <h2>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <p>
                    <?php the_excerpt(); ?>
                </p>

            </article>

            <?php
        endwhile;

        the_posts_pagination();

    else:
        ?>

        <p>No posts found.</p>

    <?php endif; ?>

</main>

<?php get_sidebar(); ?>

<?php get_footer(); ?>