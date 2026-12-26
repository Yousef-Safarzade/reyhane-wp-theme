<?php

namespace Reyhane;

class AppointmentPostType
{

    public static function define_hooks(){

        add_action('init',  [__CLASS__,'register_post_type'] );

    }



    public static function register_post_type(){

        $post_types = 'reyhane-appointment';

        if ( post_type_exists($post_types) ){

            return;

        }

        $labels = array(
            'name'                  => _x( 'Appointments', 'Post type general name', 'reyhane-wp-theme' ),
            'singular_name'         => _x( 'Appointments', 'Post type singular name', 'reyhane-wp-theme' ),
            'menu_name'             => _x( 'Appointments', 'Admin Menu text', 'reyhane-wp-theme' ),
            'name_admin_bar'        => _x( 'Appointments', 'Add New on Toolbar', 'reyhane-wp-theme' ),
            'add_new'               => __( 'Add New', 'reyhane-wp-theme' ),
            'add_new_item'          => __( 'Add New Appointments', 'reyhane-wp-theme' ),
            'new_item'              => __( 'New Appointments', 'reyhane-wp-theme' ),
            'edit_item'             => __( 'Edit Appointments', 'reyhane-wp-theme' ),
            'view_item'             => __( 'View Appointments', 'reyhane-wp-theme' ),
            'all_items'             => __( 'All Appointments', 'reyhane-wp-theme' ),
            'search_items'          => __( 'Search Appointments', 'reyhane-wp-theme' ),
            'parent_item_colon'     => __( 'Parent Appointments:', 'reyhane-wp-theme' ),
            'not_found'             => __( 'No Appointments found.', 'reyhane-wp-theme' ),
            'not_found_in_trash'    => __( 'No Appointments found in Trash.', 'reyhane-wp-theme' ),
            'featured_image'        => _x( 'Appointments Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'reyhane-wp-theme' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'reyhane-wp-theme' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'reyhane-wp-theme' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'reyhane-wp-theme' ),
            'archives'              => _x( 'Appointments archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'reyhane-wp-theme' ),
            'insert_into_item'      => _x( 'Insert into Appointments', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'reyhane-wp-theme' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this Appointments', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'reyhane-wp-theme' ),
            'filter_items_list'     => _x( 'Filter Appointments list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'reyhane-wp-theme' ),
            'items_list_navigation' => _x( 'Appointments list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'reyhane-wp-theme' ),
            'items_list'            => _x( 'Appointments list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'reyhane-wp-theme' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => false,
            'rewrite'            => array( 'slug' => 'appointment' ),
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => null,
            'menu_icon'         =>  'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIFVwbG9hZGVkIHRvOiBTVkcgUmVwbywgd3d3LnN2Z3JlcG8uY29tLCBHZW5lcmF0b3I6IFNWRyBSZXBvIE1peGVyIFRvb2xzIC0tPgo8c3ZnIGZpbGw9IiMwMDAwMDAiIGhlaWdodD0iODAwcHgiIHdpZHRoPSI4MDBweCIgdmVyc2lvbj0iMS4xIiBpZD0iTGF5ZXJfMSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgCgkgdmlld0JveD0iMCAwIDUxMi4wMDEgNTEyLjAwMSIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxnPgoJPGc+CgkJPGc+CgkJCTxwYXRoIGQ9Ik0zMDQuNDI3LDE0Ny4zOTlIMjc1LjM4di0yOS4wNDZjMC0xMC43MDYtOC42OC0xOS4zODYtMTkuMzg2LTE5LjM4NmMtMTAuNzA2LDAtMTkuMzg2LDguNjgtMTkuMzg2LDE5LjM4NlYxNDcuNGgtMjkuMDQ3CgkJCQljLTEwLjcwNiwwLTE5LjM4Niw4LjY4LTE5LjM4NiwxOS4zODZzOC42OCwxOS4zODYsMTkuMzg2LDE5LjM4NmgyOS4wNDd2MjkuMDQ2YzAsMTAuNzA2LDguNjgsMTkuMzg2LDE5LjM4NiwxOS4zODYKCQkJCWMxMC43MDYsMCwxOS4zODYtOC42OCwxOS4zODYtMTkuMzg2di0yOS4wNDZoMjkuMDQ3YzEwLjcwNiwwLDE5LjM4Ni04LjY4LDE5LjM4Ni0xOS4zODYKCQkJCUMzMjMuODEzLDE1Ni4wNzksMzE1LjEzNSwxNDcuMzk5LDMwNC40MjcsMTQ3LjM5OXoiLz4KCQkJPHBhdGggZD0iTTQ0Ni43MDQsMTkuMzg2QzQ0Ni43MDQsOC42OCw0MzguMDI0LDAsNDI3LjMxOCwwSDg0LjY3MkM3My45NjYsMCw2NS4yODYsOC42OCw2NS4yODYsMTkuMzg2CgkJCQljMCwxOS42MzQtMC4wMDQsMzk1Ljk5MS0wLjAwNCw0MTUuNzhjMCwxMC43MDYsOC42OCwxOS4zODYsMTkuMzg2LDE5LjM4Nmg1Ni4wNnYzOC4wNDVjMCwxNy4yMzYsMjAuOTA5LDI1Ljg4OCwzMy4wOTEsMTMuNzEKCQkJCWwzMy43NDYtMzMuNzM2bDMzLjczNSwzMy43MzNjMTIuMTA5LDEyLjExNCwzMy4wOTQsMy42NjUsMzMuMDk0LTEzLjcwN3YtMzguMDQ1aDE1Mi45MzhjMTAuNzA2LDAsMTkuMzg2LTguNjgsMTkuMzg2LTE5LjM4NgoJCQkJQzQ0Ni43Miw0MjMuMTMsNDQ2LjcwNCwyMzQuNDI2LDQ0Ni43MDQsMTkuMzg2eiBNMTA0LjA1OSwzOC43NzNoMzAzLjg3M3YyNTYuMDI2SDEwNC4wNTlWMzguNzczeiBNMjM1LjYyMyw0NDUuNzkzCgkJCQlsLTE0LjM0Ni0xNC4zNDVjLTcuNTY4LTcuNTcxLTE5Ljg0Mi03LjU3MS0yNy40MTMtMC4wMDNsLTE0LjM2MywxNC4zNTdjMC0yMi41MzUsMC0yOS4yMiwwLTUxLjczNGg1Ni4xMjIKCQkJCUMyMzUuNjIzLDQxNi41OTUsMjM1LjYyMyw0MjMuMjg1LDIzNS42MjMsNDQ1Ljc5M3ogTTQwNy45NDcsNDE1Ljc4SDI3NC4zOTV2LTIxLjcxNGg5NC45OTNjMTAuNzA2LDAsMTkuMzg2LTguNjgsMTkuMzg2LTE5LjM4NgoJCQkJYzAtMTAuNzA2LTguNjgtMTkuMzg2LTE5LjM4Ni0xOS4zODZIMTQyLjYxNGMtMTAuNzA2LDAtMTkuMzg2LDguNjgtMTkuMzg2LDE5LjM4NmMwLDEwLjA3MSw3LjY4LDE4LjM0MiwxNy41MDEsMTkuMjkxdjIxLjgxCgkJCQloLTM2LjY3NHYtODIuMjA3aDMwMy44OTJWNDE1Ljc4eiIvPgoJCTwvZz4KCTwvZz4KPC9nPgo8L3N2Zz4=' ,
            'supports'           => array( 'title' ),
        );

        register_post_type( $post_types , $args );

    }



    public static function get_all_appointments() {

        $args = array(
            'post_type'      => 'reyhane-appointment',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        );

        return get_posts( $args );

    }


    public static function get_all_appointment_with_data() {

        $appointments = self::get_all_appointments();

        $result = array();

        foreach ($appointments as $appointment) {



        }

        return $result;

    }

}