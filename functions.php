<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

function task1theme_enqueue_tailwind() {
    wp_enqueue_style( 'tailwind', get_template_directory_uri() . '/style.css', array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'task1theme_enqueue_tailwind' );



function mytheme_register_services_cpt() {
    $services_labels = array(
        'name'               => __( 'Services', 'mytheme' ),
        'singular_name'      => __( 'Service', 'mytheme' ),
        'add_new'            => __( 'Add New Service', 'mytheme' ),
        'add_new_item'       => __( 'Add New Service', 'mytheme' ),
        'edit_item'          => __( 'Edit Service', 'mytheme' ),
        'new_item'           => __( 'New Service', 'mytheme' ),
        'view_item'          => __( 'View Service', 'mytheme' ),
        'search_items'       => __( 'Search Services', 'mytheme' ),
        'not_found'          => __( 'No services found', 'mytheme' ),
        'not_found_in_trash' => __( 'No services found in Trash', 'mytheme' ),
        'menu_name'          => __( 'Services', 'mytheme' ),
    );

    $services_args = array(
        'labels'             => $services_labels,
        'public'             => true,
        'show_in_rest'       => true, // enable block editor + API
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-hammer',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'services' ),
    );

    register_post_type( 'services', $services_args );

    $quotes_labels = array(
        'name'               => __( 'Quotes', 'mytheme' ),
        'singular_name'      => __( 'Quote', 'mytheme' ),
        'add_new'            => __( 'Add New Quote', 'mytheme' ),
        'add_new_item'       => __( 'Add New Quote', 'mytheme' ),
        'edit_item'          => __( 'Edit Quote', 'mytheme' ),
        'new_item'           => __( 'New Quote', 'mytheme' ),
        'view_item'          => __( 'View Quote', 'mytheme' ),
        'search_items'       => __( 'Search Quote', 'mytheme' ),
        'not_found'          => __( 'No quotes found', 'mytheme' ),
        'not_found_in_trash' => __( 'No quotes found in Trash', 'mytheme' ),
        'menu_name'          => __( 'Quotes', 'mytheme' ),
    );

        $quotes_args = array(
        'labels'             => $quotes_labels,
        'public'             => true,
        'show_in_rest'       => true, // enable block editor + API
        'menu_position'      => 6,
        'menu_icon'          => 'dashicons-hammer',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'quotes' ),
    );

    register_post_type( 'quotes', $quotes_args );

        $murshids_labels = array(
        'name'               => __( 'Murshids', 'mytheme' ),
        'singular_name'      => __( 'Murshid', 'mytheme' ),
        'add_new'            => __( 'Add New Murshid', 'mytheme' ),
        'add_new_item'       => __( 'Add New Murshid', 'mytheme' ),
        'edit_item'          => __( 'Edit Murshid', 'mytheme' ),
        'new_item'           => __( 'New Murshid', 'mytheme' ),
        'view_item'          => __( 'View Murshid', 'mytheme' ),
        'search_items'       => __( 'Search Murshid', 'mytheme' ),
        'not_found'          => __( 'No murshids found', 'mytheme' ),
        'not_found_in_trash' => __( 'No murshids found in Trash', 'mytheme' ),
        'menu_name'          => __( 'Murshids', 'mytheme' ),
    );

        $murshids_args = array(
        'labels'             => $murshids_labels,
        'public'             => true,
        'show_in_rest'       => true, // enable block editor + API
        'menu_position'      => 7,
        'menu_icon'          => 'dashicons-hammer',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'murshids' ),
    );

    register_post_type( 'murshids', $murshids_args );

        $events_labels = array(
        'name'               => __( 'Events', 'mytheme' ),
        'singular_name'      => __( 'event', 'mytheme' ),
        'add_new'            => __( 'Add New Events', 'mytheme' ),
        'add_new_item'       => __( 'Add New Events', 'mytheme' ),
        'edit_item'          => __( 'Edit Events', 'mytheme' ),
        'new_item'           => __( 'New Events', 'mytheme' ),
        'view_item'          => __( 'View Events', 'mytheme' ),
        'search_items'       => __( 'Search Events', 'mytheme' ),
        'not_found'          => __( 'No events found', 'mytheme' ),
        'not_found_in_trash' => __( 'No events found in Trash', 'mytheme' ),
        'menu_name'          => __( 'Events', 'mytheme' ),
    );

        $events_args = array(
        'labels'             => $events_labels,
        'public'             => true,
        'show_in_rest'       => true, // enable block editor + API
        'menu_position'      => 8,
        'menu_icon'          => 'dashicons-hammer',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'events' ),
    );

    register_post_type( 'events', $events_args );

            $heros_labels = array(
        'name'               => __( 'Heros', 'mytheme' ),
        'singular_name'      => __( 'hero', 'mytheme' ),
        'add_new'            => __( 'Add New Heros', 'mytheme' ),
        'add_new_item'       => __( 'Add New Heros', 'mytheme' ),  
        'edit_item'          => __( 'Edit Heros', 'mytheme' ), 
        'new_item'           => __( 'New Heros', 'mytheme' ),
        'view_item'          => __( 'View Heros', 'mytheme' ),
        'search_items'       => __( 'Search Heros', 'mytheme' ),
        'not_found'          => __( 'No heros found', 'mytheme' ),
        'not_found_in_trash' => __( 'No heros found in Trash', 'mytheme' ),  
        'menu_name'          => __( 'Heros', 'mytheme' ),
    );

        $heros_args = array(
        'labels'             => $heros_labels,
        'public'             => true,
        'show_in_rest'       => true, // enable block editor + API
        'menu_position'      => 9,
        'menu_icon'          => 'dashicons-hammer',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'heros' ),
    );

    register_post_type( 'heros', $heros_args );
}
add_action( 'init', 'mytheme_register_services_cpt' );
