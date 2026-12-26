<?php

namespace Reyhane;

class HolidaysPostType
{

    public static function define_hooks(){

        add_action('init',  [__CLASS__,'register_post_type'] );

    }



    public static function register_post_type(){

        $post_types = 'reyhane-holidays';

        if ( post_type_exists($post_types) ){

            return;

        }

        $labels = array(
            'name'                  => _x( 'Holidays', 'Post type general name', 'reyhane-wp-theme' ),
            'singular_name'         => _x( 'Holidays', 'Post type singular name', 'reyhane-wp-theme' ),
            'menu_name'             => _x( 'Holidays', 'Admin Menu text', 'reyhane-wp-theme' ),
            'name_admin_bar'        => _x( 'Holidays', 'Add New on Toolbar', 'reyhane-wp-theme' ),
            'add_new'               => __( 'Add New', 'reyhane-wp-theme' ),
            'add_new_item'          => __( 'Add New Holidays', 'reyhane-wp-theme' ),
            'new_item'              => __( 'New Holidays', 'reyhane-wp-theme' ),
            'edit_item'             => __( 'Edit Holidays', 'reyhane-wp-theme' ),
            'view_item'             => __( 'View Holidays', 'reyhane-wp-theme' ),
            'all_items'             => __( 'All Holidays', 'reyhane-wp-theme' ),
            'search_items'          => __( 'Search Holidays', 'reyhane-wp-theme' ),
            'parent_item_colon'     => __( 'Parent Holidays:', 'reyhane-wp-theme' ),
            'not_found'             => __( 'No Holidays found.', 'reyhane-wp-theme' ),
            'not_found_in_trash'    => __( 'No Holidays found in Trash.', 'reyhane-wp-theme' ),
            'featured_image'        => _x( 'Holidays Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'reyhane-wp-theme' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'reyhane-wp-theme' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'reyhane-wp-theme' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'reyhane-wp-theme' ),
            'archives'              => _x( 'Holidays archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'reyhane-wp-theme' ),
            'insert_into_item'      => _x( 'Insert into Holidays', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'reyhane-wp-theme' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this Holidays', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'reyhane-wp-theme' ),
            'filter_items_list'     => _x( 'Filter Holidays list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'reyhane-wp-theme' ),
            'items_list_navigation' => _x( 'Holidays list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'reyhane-wp-theme' ),
            'items_list'            => _x( 'Holidays list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'reyhane-wp-theme' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => false,
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'menu_icon'          => 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz48IS0tIFVwbG9hZGVkIHRvOiBTVkcgUmVwbywgd3d3LnN2Z3JlcG8uY29tLCBHZW5lcmF0b3I6IFNWRyBSZXBvIE1peGVyIFRvb2xzIC0tPgo8c3ZnIGZpbGw9IiMwMDAwMDAiIHdpZHRoPSI4MDBweCIgaGVpZ2h0PSI4MDBweCIgdmlld0JveD0iMCAwIDUyIDUyIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxwYXRoIGQ9Im0zOC43MSAyNS41OWExMS4zIDExLjMgMCAwIDEgMTEuMjkgMTF2LjI5YTExLjI5IDExLjI5IDAgMCAxIC0xMSAxMS4yOWgtLjI5YTExLjMgMTEuMyAwIDAgMSAtLjMtMjIuNTl6bS0uNDUgMy4wOHYuMWwtMS42NiA1LjMyYS40LjQgMCAwIDEgLS40LjMyaC01LjQzYS41OC41OCAwIDAgMCAtLjM5IDFsLjA3LjA2IDQuMzEgMy4xOGEuNTUuNTUgMCAwIDEgLjIuNTF2LjA5bC0yIDUuNDNhLjUzLjUzIDAgMCAwIC43NC42NWguMDdsNC42Ny0zLjQ1YS41My41MyAwIDAgMSAuNTUtLjA2bC4wOC4wNiA0LjYzIDMuNDVhLjUyLjUyIDAgMCAwIC44My0uNTF2LS4wOWwtMi01LjQzYS41Ni41NiAwIDAgMSAuMTEtLjUzbC4wNy0uMDcgNC4yOS0zLjI3YS41Ny41NyAwIDAgMCAtLjIzLTFoLTUuNDRhLjUyLjUyIDAgMCAxIC0uNDUtLjIzdi0uMDlsLTEuNjctNS4zMWEuNTIuNTIgMCAwIDAgLS45NS0uMTN6bS0xNi40Mi0yNS42N2ExOS44OSAxOS44OSAwIDAgMSAxOS44NCAxOS44NHYuMjRhMTQuMjYgMTQuMjYgMCAwIDAgLTIuNDctLjMxaC0uOXYtLjI1YTE2LjQ3IDE2LjQ3IDAgMSAwIC0xNi40NyAxNi43OSAxNi4zMiAxNi4zMiAwIDAgMCAyLjkxLS4yNiAxNC4xOSAxNC4xOSAwIDAgMCAuOTIgMy4yNiAxOS4zNiAxOS4zNiAwIDAgMSAtMy44My4zNyAxOS44NCAxOS44NCAwIDAgMSAwLTM5LjY4em0uMTYgMTEuM2ExLjA2IDEuMDYgMCAwIDEgMSAxdjYuN2ExLjA2IDEuMDYgMCAwIDAgLjI3Ljc2bDMuODEgMy45M2ExIDEgMCAwIDEgMCAxLjQ1bC0xLjQzIDEuNDRhMSAxIDAgMCAxIC0xLjQzIDBsLTUtNS4xYTEuNCAxLjQgMCAwIDEgLS4yOC0uNzZ2LTguMzhhMS4wNiAxLjA2IDAgMCAxIDEtMWgyLjA2eiIvPjwvc3ZnPg==',
            'supports'           => array( 'title'),
        );

        register_post_type( $post_types , $args );


    }




    public static function get_all_holidays_dates($quantity = -1) {

        $args = array(
            'post_type'      => 'reyhane-holidays',
            'posts_per_page' => $quantity,
            'fields'         => 'ids',
        );


        $dates = [];

        foreach ( get_posts( $args ) as $holiday ) {

            $date = get_post_meta( $holiday, 'holiday_date', true );

            if(!empty($date)) {

                $formatted_date = date_create_from_format('Ymd', $date);

                if($formatted_date) {

                    $dates[] = $formatted_date->format('Y-m-d');

                }

            }

        }

        return $dates;



    }

}