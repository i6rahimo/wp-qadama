<?php get_header(); ?>

<?php
$mainTitle = carbon_get_theme_option('main_title');
$subTitle = carbon_get_theme_option('main_subtitle');

?>

<main class="main">
        <div class="hero">
                <div class="container">
                        <div class="hero__wrapper">
                                <div class="hero__text">
                                        <h1 class="hero__title"><?php echo $mainTitle; ?></h1>
                                        <p class="hero__subtitle"><?php echo $subTitle; ?></p>

                                        <div class="hero__btns"><a href="#" class="hero__btn btn btn-full">Shop Now</a>
                                                <a href="#" class="hero__btn btn">More <img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/svg/arrow-btn.svg"
                                                                class="image" width="9px" height="9px" alt=""></a>
                                        </div>
                                </div>
                                <div class="hero__swiper-wrapper">
                                        <div class="swiper hero__swiper">
                                                <div class="swiper-wrapper">
                                                        <?php
                                                        $imgs = carbon_get_theme_option('main_gallery');

                                                        foreach ($imgs as $img) {
                                                                $img_id = $img['main_image'];
                                                                $img_url = wp_get_attachment_image_url($img_id, 'large');

                                                                ?>

                                                                <div class="swiper-slide hero__swiper-slide">
                                                                        <picture><img loading="lazy"
                                                                                        src="<?php echo $img_url; ?>"
                                                                                        class="image hero__swiper-img"
                                                                                        alt="картинка слайдера"></picture>
                                                                </div>
                                                                <?php
                                                        }
                                                        ?>
                                                </div>
                                        </div>
                                </div>
                                <div class="swiper-pagination"></div>
                        </div>
                </div>
                <div class="hero__text-bg"><span>AirJordans AirJordans</span> <span>Jordans Jordans</span></div>
        </div>
        <section class="popular">
                <div class="container">
                        <div class="popular__header">
                                <h2 class="popular__title section-title">Our Popular Products</h2><a href="#"
                                        class="btn popular__btn"><span
                                                class="popular__btn-text section__btn-text">Explore More
                                        </span><img loading="lazy"
                                                src="<?php echo get_template_directory_uri() ?>/img/svg/arrow-btn.svg"
                                                class="image" alt="Explore more"></a>
                        </div>
                        <div class="cards">
                        <?php 
                                        $args = array(
                                        'post_type'      => 'product',
                                        //     'posts_per_page' => -1,
                                        );

                                        $query = new WP_Query( $args );

                                        if ( $query->have_posts() ) {
                                        while ( $query->have_posts() ) {
                                                $query->the_post();
                                                $image_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );

?>
                                                <div class="card">
                                                        <a href="<?php echo esc_url( get_permalink() ); ?>" class="card__img">
                                                                <picture>
                                                                        <img loading="lazy"
                                                                                src="<?php echo esc_url($image_url); ?>"
                                                                                class="image" alt="<?php the_title(); ?>">
                                                                </picture>
                                                        </a>
                                                        <div class="card__desc">
                                                                <p class="card__name"><?php the_title(); ?></p><span
                                                                        class="card__price"><?php woocommerce_template_single_price(); ?></span>
                                                        </div>
                                                        <div class="s">
                                                                <?php custom_wishlist_button(get_the_ID()); ?>
                                                                <!-- <svg width="18" height="16" viewBox="0 0 18 16"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                                stroke="#424242" stroke-width="1.25"
                                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                                </svg> -->
                                                        </div>
                                                        <?php 


                                                        global $product;
echo apply_filters('woocommerce_loop_add_to_cart_link',
    sprintf('<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
        esc_url($product->add_to_cart_url()),
        esc_attr(1),
        esc_attr('button add_to_cart_button'),
        wc_implode_html_attributes(array(
            'data-product_id' => $product->get_id(),
            'data-product_sku' => $product->get_sku(),
            'aria-label' => $product->add_to_cart_description(),
            'rel' => 'nofollow'
        )),
        esc_html($product->add_to_cart_text())
    ),
$product);

?>
                                                </div>
<?php
                                        }


                                        }
                        ?>
 
                        </div>
                </div>
        </section>
        <section class="poster">
                <div class="container">
                        <div class="poster__wrapper">
                                <div class="poster__text">
                                        <h2 class="poster__title">Air Jordan</h2>
                                        <p class="poster__subtitle">Unmistakable. Iconic. Essential. The Air Jordan 1
                                                delivers
                                                classic style and a bold presence, perfect for those who write their own
                                                rules.</p>
                                        <div class="poster__btns hero__btns"><a href="#"
                                                        class="poster__btn btn btn-full">Shop
                                                        Now</a> <a href="#" class="poster__btn btn">More <img
                                                                loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/svg/arrow-btn.svg"
                                                                class="image" alt="Arrow"></a></div>
                                </div>
                                <div class="poster__bg">
                                        <picture><img loading="lazy"
                                                        src="<?php echo get_template_directory_uri() ?>/img/poster-bg.png"
                                                        class="image" alt="Air Jordan in poster"></picture>
                                </div>
                        </div>
                </div>
        </section>
        <section class="new">
                <div class="container">
                        <div class="new__header section__header">
                                <h2 class="new__header section-title">New Arrivals</h2><a href="#"
                                        class="btn popular__btn"><span
                                                class="popular__btn-text section__btn-text">Explore More
                                        </span><img loading="lazy"
                                                src="<?php echo get_template_directory_uri() ?>/img/svg/arrow-btn.svg"
                                                class="image" alt="Explore more"></a>
                        </div>
                        <div class="cards">
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h1.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h2.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h3.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h4.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h1.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h2.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h3.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h4.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h1.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h2.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h3.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h4.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h1.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h2.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h3.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                                <div class="card"><a href="#" class="card__img">
                                                <picture><img loading="lazy"
                                                                src="<?php echo get_template_directory_uri() ?>/img/h4.png"
                                                                class="image" alt=""></picture>
                                        </a>
                                        <div class="card__desc">
                                                <p class="card__name">Air Jordan Silver Red</p><span
                                                        class="card__price">$380.00</span>
                                        </div>
                                        <div class="card__favorite"><svg width="18" height="16" viewBox="0 0 18 16"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                stroke="#424242" stroke-width="1.25"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                </svg></div>
                                </div>
                        </div>
                </div>
        </section>
        <section class="ask">
                <div class="container">
                        <h2 class="ask__header section-title">Frequently Asked Questions</h2>

                <div class="tab" data-tabs="ask">
                        <ul class="list-reset tabs__nav">
                                <?php
                                $fqs = carbon_get_theme_option('main_fq');
                                foreach ($fqs as $fq) {
                                        ?>
                                        <li class="tabs__nav-item">
                                                <button class="btn-reset tabs__nav-btn"
                                                        type="button"><?php echo $fq['question']; ?></button>+
                                        </li>
                                        <div class="tabs__panel">
                                                <?php echo $fq['answer']; ?>
                                        </div>
                                        <?php
                                }
                                ?>

                        </ul>
                        <div class="tabs__content"></div>
                </div>
                                </div>
                </div>
        </section>
</main>

<?php get_footer(); ?>