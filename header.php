<!DOCTYPE html>
<html lang="ru" class="page">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#111111">
    <title>MaxGraph New Site</title>
    <?php wp_head(); ?>
</head>

<body class="page__body">
    <div class="site-container">

        <header class="header">
            <div class="container">
                <div class="header__wrapper"><a href="<?php echo home_url(); ?>" class="header__logo logo"><img loading="lazy"
                            src="<?php echo get_template_directory_uri() ?>/img/svg/logo.svg' ?>" class="image"
                            alt="Лого"></a>
                    <nav class="header__nav" data-menu>
                        <!-- <ul class="header__ul"> -->
                            <?php 
                            $menu = wp_nav_menu( [
                                'theme_location'  => 'my_location',

                                'container'       => 'ul',
                                'container_class' => 'nav header__nav',
                                'menu_class'      => 'header__ul',
                                'menu_id'         => 'my-id',

                            ] );

                            ?>

                            <li class="header__li">
                                
                                </li>
                                <!-- <li class="header__li"><a href="#" class="header__link">About</a></li>
                                <li class="header__li"><a href="#" class="header__link">Shoes Collection</a></li>
                            <li class="header__li"><a href="#" class="header__link">Shop</a></li>
                            <li class="header__li"><a href="#" class="header__link">FAQ</a></li> -->
                        <!-- </ul> -->
                    </nav>
                    <div class="header__btns">
                        <div class="header__search header__btn">
                            <img loading="lazy" src="<?php echo get_template_directory_uri() ?>/img/svg/search.svg"
                            class="image" alt="Поиск">
                            <input type="text" id="search-input" class="search-input" data-url="<?php echo admin_url( 'admin-ajax.php' ); ?>">
                            <div id="result" class="result"></div>
                        </div>
                        <a href="<?php echo YITH_WCWL()->get_wishlist_url(); ?>" class="header__favorite header__btn">
                            <span class="favorite__count">
                                <?php $count = YITH_WCWL()->count_products(); echo $count; ?>    
                            </span>
                        <img loading="lazy"
                                src="<?php echo get_template_directory_uri() ?>/img/svg/favorite.svg" class="image"
                                alt="Избранные"> </a>

                        <a href="<?php echo $cart_url = wc_get_cart_url(); ?>" class="header__cart header__btn">
                            <img loading="lazy" src="<?php echo get_template_directory_uri() ?>/img/svg/cart.svg"
                                class="image" alt="Корзина">
                        </a>
                        <a href="#" class="header__login">
                            <img src="<?php echo get_template_directory_uri() ?>/img/svg/ava.svg" alt="Войти">
                        </a>
                    </div>
                    <button class="btn-reset burger" aria-label="Открыть меню" aria-expanded="false" data-burger>
                        <span class="burger__line"></span>
                    </button>
                </div>
            </div>
        </header>