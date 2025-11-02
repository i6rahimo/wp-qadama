<?php get_header(); ?>


<div class="container">

    <?php 
$cart_items = WC()->cart->get_cart();

foreach ($cart_items as $cart_item_key => $cart_item) {
    $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
    $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
    
    $product_name = $_product->get_name();
    $product_price = WC()->cart->get_product_price($_product);
    $quantity = $cart_item['quantity'];
    $subtotal = WC()->cart->get_product_subtotal($_product, $cart_item['quantity']);
    
    echo "Товар: $product_name<br>";
    echo "Цена: $product_price<br>";
    echo "Количество: $quantity<br>";
    echo "Сумма: $subtotal<br><br>";
    }
    
    
    
    ?>

</div>
<?php get_footer(); ?>
