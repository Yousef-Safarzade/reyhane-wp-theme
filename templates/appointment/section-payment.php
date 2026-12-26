<?php

$user = wp_get_current_user();

$cart = WC()->cart;

$items = $cart->get_cart();

if ( empty( $items ) ) {

    return;

}

$product_data = $items[ array_key_first($items) ];

$product_object = wc_get_product($product_data['product_id']);

if ( empty( $product_data['expires_at'] ) ) {

    return;

}

$expiration_timer = (int)$product_data['expires_at'] - time() ;

?>


<section id="payment" <?php echo !$args['payment'] ? "style='display: none;'" : '';  ?>>

    <div class="section-top-bar">

        <h2 class="reyhane-appointment-section-title">

            ثبت نوبت

        </h2>

        <p class="appointment-expiration-timer" data-expiration ='<?php echo $expiration_timer ?>' ></p>

    </div>

    <div class="section-content">

        <div class="right-col appointment-info-column">

            <div class="appointment-info-detail">

                    <div class="appointment-info-item">

                        <span class="appointment-info-item-label">
                            نام بیمار :
                        </span>

                        <span class="appointment-info-item-value">

                            <?php echo $user->first_name . " " . $user->last_name; ?>

                        </span>

                    </div>


                    <div class="appointment-info-item">

                        <span class="appointment-info-item-label">

                            نوع خدمات :

                        </span>

                        <span class="appointment-info-item-value">

                            <?php echo $product_object->get_title(); ?>

                        </span>

                    </div>


                    <div class="appointment-info-item">

                        <span class="appointment-info-item-label">

                            زمان نوبت :

                        </span>

                        <span class="appointment-info-item-value">

                            <?php echo \Reyhane\helper::englishToPersianNumber( \Reyhane\helper::convert_date_to_shamsi($product_data['starting_date']) ) ?>

                        </span>

                </div>

            </div>

        </div>


        <div class="left-col appointment-payment-info">


                <div class="appointment-payment-detail">

                    <div class="appointment-payment-item">

                    <span class="appointment-payment-item-label">
                        مبلغ بیعانه :
                    </span>

                    <span class="appointment-payment-item-value">

                        <?php printf('%s %s' , \Reyhane\helper::englishToPersianNumber($cart->get_subtotal()) , get_woocommerce_currency_symbol()) ?>

                    </span>

                    </div>


                    <div class="appointment-payment-item">

                    <span class="appointment-payment-item-label">
                        10% مالیات بر ارزش افزوده :
                    </span>

                        <span class="appointment-payment-item-value">

                          <?php printf('%s %s' , \Reyhane\helper::englishToPersianNumber($cart->get_total_tax()) , get_woocommerce_currency_symbol()) ?>

                        </span>

                    </div>


                    <div class="appointment-payment-item">

                    <span class="appointment-payment-item-label">
                        هزینه کل :
                    </span>

                    <span class="appointment-payment-item-value total-value">

                         <?php printf('%s %s' , \Reyhane\helper::englishToPersianNumber($cart->get_total('edit') ) , get_woocommerce_currency_symbol() ) ?>

                    </span>

                    </div>

                </div>


                <div class="payment-description">

                    <span class="payment-description-label">
                        روش پرداخت : به صورت حضوری
                    </span>

                    <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/check-square-svgrepo-com.svg") ?>

                </div>


                <button class="appointment-payment-pay-button">

                    <span class="doing-ajax-animation">

                        <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/button-doing-ajax-animation.svg"); ?>

                    </span>

                    <p class="button-title">

                        ثبت نوبت

                    </p>

                </button>


                <button class="appointment-payment-cancel-button">

                    انصراف از نوبت

                </button>

        </div>

    </div>

</section>