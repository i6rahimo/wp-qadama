<?php

/**
 * Подключение скриптов и стилей.
 *
 */

// Подключение Carbon Fields
use Carbon_Fields\Container;
use Carbon_Fields\Field;

function theme_scripts_and_styles()
{

  wp_enqueue_style('swiper-css', get_stylesheet_directory_uri() . '/styles/swiper-bundle.min.css', array(), null);
  wp_enqueue_style('custom-css', get_stylesheet_directory_uri() . '/styles/vendor.css', array(), '1.00');
  wp_enqueue_style('main-styles', get_stylesheet_directory_uri() . '/styles/main.css', array(), null);
  wp_enqueue_style('main-css', get_stylesheet_uri());
  wp_enqueue_script('jquery'); 
  wp_enqueue_script('swiper-js', get_stylesheet_directory_uri() . '/js/swiper-bundle.min.js', array(), '1.13', true);
  wp_enqueue_script('main-js', get_stylesheet_directory_uri() . '/js/main.js', array(), '1.13', true);
  wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/js/custom.js', array('jquery'), '1.13', true);
}
add_action('wp_enqueue_scripts', 'theme_scripts_and_styles');



// functions.php
function add_swiper_assets()
{
  // Swiper CSS
  // wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');

  // Swiper JS
  // wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);

  // Ваш custom script
}
add_action('wp_enqueue_scripts', 'add_swiper_assets');





add_action('after_setup_theme', 'crb_load');
function crb_load()
{
  require_once('vendor/autoload.php'); // Если установлен через Composer
  \Carbon_Fields\Carbon_Fields::boot();
}

// Добавление полей
add_action('carbon_fields_register_fields', 'crb_attach_theme_options');
function crb_attach_theme_options()
{
  // Ваши поля здесь
  Container::make('theme_options', _('Theme Options'))
    ->add_tab('General', array(
      Field::make('text', 'main_title', 'Заголовок'),
      Field::make('text', 'main_subtitle', 'Подзаголовок')
    ))
    ->add_tab('Gallery', array(
      Field::make('complex', 'main_gallery', 'FQ')
        ->add_fields(array(
          Field::make('image', 'main_image', 'Image for gallery'),
        ))
    ))
    ->add_tab('FQ', array(
      Field::make('complex', 'main_fq', 'FQ')
        ->add_fields(array(
          Field::make('text', 'question', 'Question'),
          Field::make('text', 'answer', 'Answer'),
        ))
    ));
}




function custom_wishlist_button($product_id = null) {
    if (!function_exists('YITH_WCWL')) return;
    
    $product_id = $product_id ?: get_the_ID();
    $exists = YITH_WCWL()->is_product_in_wishlist($product_id);
    $url = YITH_WCWL()->get_wishlist_url();
    $add_url = YITH_WCWL()->get_add_to_wishlist_url($product_id);
    
    if ($exists) {
        echo '<a href="' . esc_url($url) . '" class="card__favorite">
                Added
              </a>';
    } else {
        echo '<a href="' . esc_url($add_url) . '" class="card__favorite" data-product-id="' . $product_id . '">
                <svg width="18" height="16" viewBox="0 0 18 16"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M7.67554 14.6398C5.32448 12.8817 0.666626 8.86233 0.666626 5.24537C0.666626 2.85469 2.42101 0.916668 4.83329 0.916668C6.08329 0.916668 7.33329 1.33333 8.99996 3C10.6666 1.33333 11.9166 0.916668 13.1666 0.916668C15.5789 0.916668 17.3333 2.85469 17.3333 5.24537C17.3333 8.86233 12.6755 12.8817 10.3244 14.6398C9.53321 15.2313 8.46671 15.2313 7.67554 14.6398Z"
                                                                                stroke="#424242" stroke-width="1.25"
                                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                                </svg>
              </a>';
    }
}


// Хук для залогиненных пользователей
add_action('wp_ajax_test_ajax_function', 'test_ajax_function');
// Хук для всех пользователей
add_action('wp_ajax_nopriv_test_ajax_function', 'test_ajax_function');

function test_ajax_function() {
    $inputText = sanitize_text_field($_POST['value']);

    $args = array(
      'post_type' => 'product',
      's' => $inputText,
    );

    $products = new WP_Query($args);
    ob_start();
    if($products->have_posts()) {
        while($products->have_posts()) {
        $products->the_post();
        global $product;
        $product_url = get_permalink();
        echo '<a href="' . $product_url . '" class="product">';
        echo '<h3>' . get_the_title() . '</h3>';
        echo '<p>Цена: ' . $product->get_price_html() . '</p>';
        echo '</>';
      }
    }
    $html = ob_get_clean();

    wp_send_json_success(['html' => $html]);
    wp_die();
}


add_action('after_setup_theme', function() {
  add_theme_support('menus');
});