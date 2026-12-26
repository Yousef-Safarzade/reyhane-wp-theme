<?php /* Template Name: Appointment */ ?>

<?php get_header(); ?>

<?php if ( !get_current_user_id() ){

    wp_safe_redirect( \Reyhane\config::$websiteUrl . "/login" );

} ?>

<?php

$cart = WC()->cart;

$items = $cart->get_cart();

?>


<div class="reyhane-appointment-form-container reyhane-container reyhane-center-container">

    <?php get_template_part('/templates/appointment/section','top-bar' , [ 'payment' => !empty($items) ]); ?>

    <div class="reyhane-appointment-main-container">

        <?php get_template_part('/templates/appointment/section','services' , [ 'payment' => empty($items) ]);  ?>

        <?php get_template_part('/templates/appointment/section','calendar' ); ?>

        <?php get_template_part('/templates/appointment/section','payment' , [ 'payment' => !empty($items)  ] ); ?>

        <?php get_template_part('/templates/appointment/section','finish'); ?>

    </div>

</div>

<?php get_template_part('/templates/appointment/section','confirm-appointment-popup'); ?>

<?php get_footer('appointment'); ?>