<?php get_header(); ?>


<div class="container">

    <?php
    the_content();
    $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
    ?>
    <img loading="lazy" src="<?php echo esc_url($image_url); ?>" class="image" alt="<?php the_title(); ?>">
</div>

<?php get_footer(); ?>