<aside class="sidebar">

    <?php if (is_active_sidebar('main-sidebar')): ?>

        <?php dynamic_sidebar('main-sidebar'); ?>

    <?php else: ?>

        <h3>Sidebar</h3>
        <p>No widgets added yet.</p>

    <?php endif; ?>

</aside>