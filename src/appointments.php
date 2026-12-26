<?php

namespace Reyhane;

class Appointments
{

    private static int $appointment_duration = 2;

    private static string $date_format = 'Y-m-d H:i';




    public static function define_hooks(){


        add_action('wp_ajax_add_appointment_to_cart', [__CLASS__,'add_appointment_to_cart'] );

        add_filter('woocommerce_get_item_data', [__CLASS__,'display_custom_meta_in_cart_and_checkout'], 10, 2);

        add_action('woocommerce_checkout_create_order_line_item', [__CLASS__,'save_custom_meta_to_order_items'], 10, 4);

        add_action('woocommerce_cart_loaded_from_session',[__CLASS__,'check_for_expired_cart_item'] );

        add_action('wp_ajax_check_appointment_confirm_code', [__CLASS__,'check_appointment_confirm_code'] );

        add_action('wp_ajax_generate_confirm_appointment_code', [__CLASS__,'generate_confirm_appointment_code'] );

        add_action('wp_ajax_cancel_appointment', [__CLASS__,'cancel_appointment'] );

        add_action('wp_ajax_change_appointment_status_to_draft', [__CLASS__,'change_appointment_status_to_draft'] );

        add_action('delete_expired_appointments', [__CLASS__,'delete_expired_appointments'] );

        add_action('delete_pending_appointments_orders', [__CLASS__,'delete_pending_appointments_orders'] );

        add_action('wp_ajax_send_appointment_taken_sms', [__CLASS__,'send_appointment_taken_sms'] );

        add_action('updated_post_meta', [__CLASS__,'appointment_status_changed'] , 10 , 4 );

        add_action('init', function () {


            if (!wp_next_scheduled('delete_expired_appointments')) {

                wp_schedule_event(time(), 'every_minute', 'delete_expired_appointments');

            }


            if (!wp_next_scheduled('delete_pending_appointments_orders')) {

                wp_schedule_event(time(), 'hourly', 'delete_pending_appointments_orders');

            }

        });


    }







    public static function check_appointment_by_date($date_time){

        if ( empty( $date_time ) ){

            return false;

        }

        $startDate = new \DateTime($date_time);

        $endDate = clone $startDate;

        $endDate->modify('+2 hours');

        $query = new \WP_Query([
            'post_type'      => 'reyhane-appointment',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_query' => [
                'relation' => 'AND',
                [
                    'key'     => 'start_date',
                    'value'   => $endDate->format( self::$date_format  ),
                    'compare' => '<',
                    'type'    => 'DATETIME',
                ],

                [
                    'key'     => 'end_date',
                    'value'   => $startDate->format(self::$date_format  ),
                    'compare' => '>',
                    'type'    => 'DATETIME',
                ],
            ],
        ]);

        return $query->have_posts();

    }




    public static function add_appointment(
        $user_id ,
        $order_id ,
        $product_id ,
        $start_date ,
        $status = 'draft'
    ){



       if ( self::check_appointment_by_date( $start_date ) ){

            return array(
                'success' => false,
                'message' => 'این نوبت از قبل رزرو شده است'
            );

        }

        $startDate_object = new \DateTime($start_date);

        $endDate_object = clone $startDate_object;

        $endDate_object->modify('+2 hours');

        $uuid = wp_generate_uuid4();

        $args = array(
            'post_title' => $uuid,
            'post_type' => 'reyhane-appointment',
            'post_name' => $uuid,
            'post_status' => $status,
            'meta_input' => array(
                'appointment_uuid'  => $uuid,
                'user_id'           => $user_id,
                'order_id'          => $order_id,
                'service_name'      => $product_id,
                'start_date'        => $startDate_object->format( self::$date_format  ),
                'end_date'          => $endDate_object->format(self::$date_format  ),
                'status'            => 'reserved'
            )
        );

        $appointment = wp_insert_post($args);

        if ( is_wp_error($appointment) || !$appointment ){

            return array(
                'success' => false,
                'message' => 'Database insertion failed: '
            );

        }

        return array(
            'success' => true,
            'message' => 'نوبت با موفقیت ثبت شد',
            'appointment_id' => $uuid
        );


    }



    public static function get_user_appointments( $user_id ){

        if ( empty( $user_id ) ){

            return [];

        }

        $user_id = absint( $user_id );

        return get_posts([
            'post_type'      => 'reyhane-appointment',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query' => [
                [
                    'key'     => 'user_id',
                    'value'   => $user_id,
                    'compare' => '=',
                    'type'    => 'STRING',
                ],
            ],
        ]);


    }




    public static function get_all_services(){

        $products = wc_get_products([
            'status' => 'publish',
            'limit'  => -1,
            'return' => 'objects',
        ]);

        $result = [];

        foreach ( $products as $product ) {
            // Get the featured image attachment ID (returns int or 0 if none)
            $thumbnail_id = (int) $product->get_image_id();

            $result[] = [
                'id'            => $product->get_id(),
                'title'         => $product->get_name(),
                'attachment_id' => $thumbnail_id > 0 ? $thumbnail_id : null,
            ];
        }

        return $result;

    }





    public static function get_all_appointments_dates(){

        $current_date = new \DateTime('now', wp_timezone() );

        $appointments = get_posts([
            'post_type'      => 'reyhane-appointment',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query' => [
                [
                    'key'     => 'end_date',
                    'value'   => $current_date->format(self::$date_format  ),
                    'compare' => '>',
                    'type'    => 'DATETIME',
                ],
            ],
        ]);


        $final_result = [];

        foreach ( $appointments as $appointment_id ) {

            $post_meta_date = get_post_meta($appointment_id , 'start_date', true);

            if( !empty($post_meta_date) ){

                $date = new \DateTime( $post_meta_date );

                $final_result[ $date->format('Y-m-d') ][] = $date->format('H:i');

            }

        }

        return $final_result;

    }








    public static function get_appointment_status_labels(){

        return array(
            'done' => 'انجام شده',
            'paid' => 'پرداخت شده',
            'reserved' => 'در حال رزرو',
            'approved' => 'تایید شده',
            'rejected' => 'عدم تایید',
            'cancelled' => 'کنسل شده',
            'draft' => 'در حال بررسی',
            'confirmed' => 'تایید شده'
        );

    }


    public static function get_user_appointments_invoices($user_id){

        if ( empty( $user_id ) ){

            return [];

        }

        return wc_get_orders([
            'customer_id' => $user_id,
            'limit'       => -1, // Get all
            'orderby'     => 'date',
            'order'       => 'DESC',
        ]);

    }


    public static function get_invoices_status_labels(){

        return array(
            'completed' => 'پرداخت شده',
            'approved' => 'تایید شده',
            'cancelled' => 'لفو شده',
            'rejected' => 'عدم تایید',
            'pending' => 'در انتظار پرداخت',
            'processing' => 'در حال بررسی'
        );

    }



    public static function add_appointment_to_cart(){

        if (!function_exists('WC') || !WC()->cart) {

            wp_send_json_error(array('message' => 'WooCommerce cart not available.'));

        }

        // Sanitize inputs
        $product_id   = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;

        $quantity     = isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : 1;

        $variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;

        $variations   = isset($_POST['variations']) && is_array($_POST['variations']) ? array_map('sanitize_text_field', $_POST['variations']) : array();

        if ($product_id <= 0) {

            wp_send_json_error(array('message' => 'Invalid product ID.'));

        }


        if ($quantity <= 0) {

            $quantity = 1;

        }


        // CLEAR THE CART BEFORE ADDING

        WC()->cart->empty_cart();


        $cart_item_data = array();

        if (!empty($_POST['order_meta']) && is_array($_POST['order_meta'])) {

            foreach ($_POST['order_meta'] as $key => $value) {

                // Sanitize key and value

                $clean_key   = sanitize_key($key);

                $clean_value = sanitize_text_field(wp_unslash($value));


                if (!empty($clean_value)) {

                    $cart_item_data[$clean_key] = $clean_value;

                }

            }

        }




        // Creating order

        $order = wc_create_order([
            'customer_id' => !empty($_POST['user_id']) ? $_POST['user_id'] : 1,
        ]);

        $product = wc_get_product($product_id);

        if ($product && $order) {

            // Add product to order
            $order->add_product($product, 1);

            // Calculate totals (including taxes)
            $order->calculate_totals();

            // Set order status
            $order->set_status('processing');

            // Save order
            $order->save();

            $order_id = $order->get_id();

        } else {

            wp_send_json(
                [
                    'success' => false,
                    'appointment_id' => false,
                    'message' => 'خطایی رخ داده لطفا دوباره تلاش کنید',
                ],
                200
            );

        }

        // Creating Appointment By give Order ID , Customer ID , Product ID
        $create_appointment_request = self::add_appointment(
            $_POST['user_id'],
            $order->get_id(),
            $product_id,
            $_POST['order_meta']['starting_date']
        );




        if ( $create_appointment_request['success'] ) {

            // Set Order Appointment ID meta data

            $order->update_meta_data( 'appointment_id' , $create_appointment_request['appointment_id']  );

            $order->save();

            // Set Cart Item Expiration Time ( 15 Minutes )

            $cart_item_data['expires_at'] =  time() + ( 15 * MINUTE_IN_SECONDS );

            // Set Cart Item Appointment ID

            $cart_item_data['appointment_id'] =  $create_appointment_request['appointment_id'];

            $cart_item_key = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variations,$cart_item_data);

            if ($cart_item_key) {

                // Trigger standard WooCommerce action

                do_action('woocommerce_ajax_added_to_cart', $product_id);

                // Fetch refreshed fragments (for mini-cart / header count updates)

                wp_send_json(
                    [
                        'success' => true,
                        'appointment_id' => $create_appointment_request['appointment_id'],
                        'order_id' =>$order_id,
                    ],
                    200
                );

                // Note: get_refreshed_fragments() outputs JSON and calls wp_die() automatically.

            } else {

                // If adding failed (e.g. out of stock, purchase limit exceeded)

                $notices = wc_get_notices('error');

                $error_message = !empty($notices) ? strip_tags($notices[0]['notice']) : 'Could not add product to cart.';

                wc_clear_notices();

                wp_send_json_error(array('message' => $error_message));

            }

            wp_die();


        } else {

            $order->delete(true);

            wp_send_json_error(array('message' => $create_appointment_request['message']));

        }


    }


    public static function display_custom_meta_in_cart_and_checkout($item_data, $cart_item){

        // Map your keys to user-friendly labels
        $labels = array(
            'starting_date' => 'تاریخ و ساعت نوبت',
        );

        foreach ($labels as $key => $label) {

            if (!empty($cart_item[$key])) {

                $item_data[] = array(

                    'key'   => $label,

                    'value' => esc_html($cart_item[$key]),

                );

            }

        }

        return $item_data;

    }



    public static function save_custom_meta_to_order_items($item, $cart_item_key, $values, $order){

        $labels = array(
            'starting_date' => 'تاریخ و ساعت نوبت',
            'appointment_id'  => 'شناسه نوبت',
        );

        foreach ($labels as $key => $label) {

            if (!empty($values[$key])) {

                $item->add_meta_data($label, $values[$key], true);

            }

        }

    }





    public static function check_for_expired_cart_item($cart){

        foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {

            if (
                isset( $cart_item['expires_at'] ) &&
                time() >= $cart_item['expires_at']
            ) {

                $cart->remove_cart_item( $cart_item_key );

            }

        }


    }



    public static function delete_expired_appointments(){

        $fifteenMinutesAgo = new \DateTime('now', wp_timezone());

        $fifteenMinutesAgo->modify('-15 minutes');

        $expired_appointments = get_posts([
            'post_type'      => 'reyhane-appointment',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'date_query'     => [
                [
                    'before'    => $fifteenMinutesAgo->format(self::$date_format  ),
                    'inclusive' => true,
                ],
            ],
            'meta_query'     => [
                [
                    'key'     => 'status',
                    'value'   => 'reserved',
                    'compare' => '=',
                ],
            ],
        ]);

        foreach ($expired_appointments as $expired_appointment_id) {

            wp_delete_post( $expired_appointment_id , true );

        }

    }



    public static function check_appointment_confirm_code(){

        if ( empty( $_POST['code'] )  ){

            wp_send_json(['success' => false, 'message' =>  'code parameter is missing.'], 400);

        }


        if ( empty( $_POST['phoneNumber'] )  ){

            wp_send_json(['success' => false, 'message' =>  'phoneNumber parameter is missing.'], 400);

        }


        $provided_code = $_POST['code'];

        $generated_confirm_code = get_transient('confirm_appointment_code_'.md5( $_POST['phoneNumber'] ));

        if(false && empty( $generated_confirm_code)){

            wp_send_json(['success' => false, 'message' =>  'لطفا دوباره درخواست ارسال کد کنید'], 200);

        }


        if( $generated_confirm_code !== $provided_code ){

            wp_send_json(['success' => false, 'message' =>  'کد وارد شده صحیح نمی باشد'], 200);

        }

        wp_send_json(['success' => true, 'message' =>  'کد شما تایید شد'], 200);

    }







    public static function generate_confirm_appointment_code(){

        if ( empty( $_POST['phoneNumber'] )  ){

            wp_send_json(['success' => false, 'message' =>  'phoneNumber parameter is missing.'], 400);

        }

        $key =  'confirm_appointment_code_' . md5($_POST['phoneNumber']);

        $value =  wp_rand(1000, 9999);

        set_transient($key, $value, 60);

        $meliPayamaClient = new MeliPaymakHelper();

        $meliPayamaClient->send_confirm_code($_POST['phoneNumber'],$value);

        wp_send_json(['success' => true, 'message' =>  'Confirm Code Generated Successfully '], 200);

    }




    public static function cancel_appointment(){

        if ( empty( $_POST['orderID'] )  ){

            wp_send_json(['success' => false, 'message' =>  'orderID parameter is missing.'], 400);

        }


        if ( empty( $_POST['appointmentID'] )  ){

            wp_send_json(['success' => false, 'message' =>  'appointmentID parameter is missing.'], 400);


        }


        WC()->cart->empty_cart();

        $order = wc_get_order( $_POST['orderID'] );

        if ($order) {

            // Cancel the order

            $order->update_status('cancelled', 'Order cancelled.');

            // Permanently delete it

            $order->delete(true);

        }


        $appointment =  get_posts([
            'post_type'      => 'reyhane-appointment',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_query' => [
                [
                    'key'     => 'appointment_uuid',
                    'value'   => $_POST['appointmentID'],
                    'compare' => '=',
                    'type'    => 'STRING',
                ],
            ],
        ]);

        if( !empty($appointment) ){

            wp_delete_post( $appointment[0] ,true );

        }

    }



    public static function change_appointment_status_to_draft(){

        if ( empty( $_POST['orderID'] )  ){

            wp_send_json(['success' => false, 'message' =>  'orderID parameter is missing.'], 400);

        }


        if ( empty( $_POST['appointmentID'] )  ){

            wp_send_json(['success' => false, 'message' =>  'appointmentID parameter is missing.'], 400);


        }

        WC()->cart->empty_cart();

        $order = wc_get_order( $_POST['orderID'] );

        if ($order) {

            $order->update_status('pending', 'Waiting For User Payment');

        }


        $appointment =  get_posts([
            'post_type'      => 'reyhane-appointment',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_query' => [
                [
                    'key'     => 'appointment_uuid',
                    'value'   => $_POST['appointmentID'],
                    'compare' => '=',
                    'type'    => 'STRING',
                ],
            ],
        ]);

        if ( !empty($appointment) ){

            update_post_meta( $appointment[0], 'status', 'draft' );

        }

        wp_send_json_success();


    }



    public static function delete_pending_appointments_orders(){

        $cutoff = gmdate('Y-m-d H:i:s', time() - (15 * MINUTE_IN_SECONDS));

        $orders = wc_get_orders(array(
            'status'       => 'processing',
            'date_created' => '<' . $cutoff,
            'limit'        => -1,
            'return'       => 'objects',
        ));

        foreach ($orders as $order) {
            $order->delete(true);
        }

    }



    public static function send_appointment_taken_sms(){

        if ( empty( $_POST['phoneNumber'] )  ){

            wp_send_json(['success' => false, 'message' =>  'phoneNumber parameter is missing.'], 400);

        }


        if ( empty( $_POST['startingDate'] )  ){

            wp_send_json(['success' => false, 'message' =>  'startingDate parameter is missing.'], 400);

        }

        $meliPayamaClient = new MeliPaymakHelper();

        $meliPayamaClient->send_appointment_taken_sms_to_customer($_POST['phoneNumber'],$_POST['startingDate']);

        wp_send_json(['success' => true, 'message' =>  'Message Has Ben Sent.'], 200);


    }



    public static function appointment_status_changed($meta_id, $post_id, $meta_key, $meta_value){

        if ( get_post_type( $post_id ) !== 'reyhane-appointment' || $meta_key !== 'status' ) {

            return;

        }

        $appointment_user_id = get_post_meta($post_id, 'user_id', true);

        $appointment_date = get_post_meta($post_id, 'start_date', true);

        $user_phone_number = get_user_meta($appointment_user_id,'digits_phone',true);

        $appointment_order_id = get_post_meta($post_id, 'order_id', true);


        if ( empty($appointment_date) || empty($appointment_status) || empty($user_phone_number) || empty($appointment_order_id) ) {

            return;

        }


        $meliPayamaClient = new MeliPaymakHelper();


        if ( $meta_value === 'approved' ||  $meta_value === 'confirmed'){

            $meliPayamaClient->send_appointment_confirmed_sms_to_customer($user_phone_number,$appointment_date);

            self::change_appointment_order_status($appointment_order_id , 'pending' );

            return;

        }


        if ( $meta_value === 'rejected' ){

            $meliPayamaClient->send_appointment_rejected_sms_to_customer($user_phone_number,$appointment_date);

            self::change_appointment_order_status($appointment_order_id , 'cancelled');

            return;

        }



        if ( $meta_value === 'paid' ){

            self::change_appointment_order_status($appointment_order_id , 'completed');

        }


    }





    public static function change_appointment_order_status($order_id,$status,$description = '') {

        $valid_statuses = array_keys(wc_get_order_statuses());

        $status = 'wc-' . str_replace('wc-', '', $status);

        if (!in_array($status, $valid_statuses, true)) {

            return false;

        }

        $order = wc_get_order($order_id);

        if (!$order) {

            return false;

        }




        if ($order->get_status() === $status) {

            return true;

        }

        $order->update_status(
            $status,
            $description
        );

        return true;

    }





}



