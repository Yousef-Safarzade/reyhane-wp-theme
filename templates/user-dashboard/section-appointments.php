<?php

use Reyhane\Appointments;

$user_id = get_current_user_id();

$user_appointments = \Reyhane\Appointments::get_user_appointments($user_id);

$extra_class = empty( $user_appointments ) ? 'no-appointments' : '';

$status_labels = Appointments::get_appointment_status_labels();

?>

<div class="reyhane-user-appointments-container <?php echo $extra_class; ?>">

        <?php if ( empty( $user_appointments ) ){ ?>


            <p class="reyhane-no-appointment-found-message"> هیچ نوبتی برای شما ثبت نشده است </p>


        <?php } else { ?>

            <?php foreach ($user_appointments as $appointment) { ?>

                <?php

                $appointment_data = get_post_meta($appointment);

                $is_error = in_array( $appointment_data['status'][0] , ['rejected', 'cancelled']);

                $appointment_date = \Reyhane\helper::convert_date_to_shamsi($appointment_data['start_date'][0]);

                $product_object = wc_get_product( $appointment_data['service_name'][0]);

                ?>

                <div class="reyhane-user-appointment-item">

                    <div class="appointment-data-column">

                        <div class="column-title">زمان نوبت</div>

                        <div class="column-value">

                            <?php echo \Reyhane\helper::englishToPersianNumber($appointment_date); ?>

                        </div>

                    </div>


                    <div class="appointment-data-column">

                        <div class="column-title">نوع خدمات</div>

                        <div class="column-value">

                            <?php echo $product_object->get_title(); ?>

                        </div>

                    </div>

                    <div class="appointment-data-column">

                        <div class="column-title">وضعیت</div>

                        <div class="column-value <?php echo $is_error ? 'canceled-value' : 'success-value' ?>">

                        <span>

                            <?php echo $status_labels[ $appointment_data['status'][0] ]; ?>

                        </span>


                        </div>

                    </div>


                    <div class="appointment-data-column">

                        <div class="column-title">هزینه</div>

                        <div class="column-value">

                            <?php printf('%s %s' ,
                                    \Reyhane\helper::englishToPersianNumber( $product_object->get_display_price() ) ,
                                    get_woocommerce_currency_symbol()
                            ) ?>

                        </div>

                    </div>


                </div>

            <?php } ?>


        <?php } ?>

</div>
