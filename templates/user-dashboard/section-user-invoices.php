<?php

use Reyhane\Appointments;

$user_id =  get_current_user_id();

$invoices = \Reyhane\Appointments::get_user_appointments_invoices( $user_id );

$first_item = true;

$extra_class = empty( $invoices ) ? ' no-invoice ' : ' ';

$status_labels = Appointments::get_invoices_status_labels( );



?>

<div class="reyhane-user-invoices-container <?php echo $extra_class; ?>">

    <?php if( empty( $invoices ) ) { ?>

        <p class="reyhane-no-invoice-found-message"> هیچ تراکنشی برای شما ثبت نشده است </p>

    <?php } else { ?>

        <?php foreach( $invoices as $invoice ) { ?>

            <?php $is_free = $invoice->get_total() == 0; ?>

            <?php $status = $invoice->get_status(); ?>

            <div class="reyhane-user-invoice-item <?php echo !$first_item ? 'hide-column-title' : '' ?>">

                <div class="invoice-data-column">

                    <div class="column-title">وضعیت تراکنش</div>

                    <div class="column-value <?php echo $status  === 'completed' ||$is_free ? 'success' : 'error' ?>">

                        <span>  <?php echo $is_free ? 'پرداخت شده' : $status_labels[ $status ] ?> </span>

                    </div>

                </div>

                <div class="invoice-data-column">

                    <div class="column-title">مبلغ</div>

                    <div class="column-value">

                        <?php

                            if ( $is_free ) {

                                printf ('رایگان') ;

                            } else {

                                printf ('%s %s' ,
                                        \Reyhane\helper::englishToPersianNumber( $invoice->get_total() ) ,
                                        get_woocommerce_currency_symbol()

                                ) ;

                            }

                        ?>

                    </div>

                </div>

                <div class="invoice-data-column">

                    <div class="column-title">تاریخ</div>

                    <div class="column-value">

                        <?php echo   \Reyhane\helper::englishToPersianNumber( \Reyhane\helper::convert_date_to_shamsi( $invoice->get_date_created() , 'j  F , Y' ) ) ?>

                    </div>

                </div>

            </div>

            <?php $first_item = false; ?>

        <?php } ?>

    <?php } ?>

</div>