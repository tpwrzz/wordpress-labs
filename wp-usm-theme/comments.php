<?php

if (post_password_required()) {
    return;
}
?>

<div class="comments-area">

    <?php if (have_comments()): ?>

        <h3>
            Comments (<?php echo get_comments_number(); ?>)
        </h3>

        <ol class="comment-list">

            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'short_ping' => true,
            ));
            ?>

        </ol>

    <?php endif; ?>

    <?php
    comment_form();
    ?>

</div>