<?php get_header(); ?>

<main class="main-content">

    <h2>Latest Posts</h2>

    <?php
    $latest_posts = new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => 5
    ));

    if ($latest_posts->have_posts()):

        while ($latest_posts->have_posts()):
            $latest_posts->the_post();
            ?>

            <article class="post">

                <h3>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h3>

                <p>
                    <?php the_excerpt(); ?>
                </p>

            </article>

            <?php
        endwhile;

        wp_reset_postdata();

    else:
        ?>

        <p>No posts found.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>