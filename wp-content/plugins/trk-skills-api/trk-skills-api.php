<?php
/**
 * Plugin Name: TRK Skills API
 * Plugin URI: https://example.com/trk-skills-api
 * Description: A WordPress plugin demonstrating Gutenberg Block development with REST API integration for managing and displaying skills.
 * Version: 1.0.0
 * Author: Tarikul
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: trk-skills-api
 * Domain Path: /languages
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'TRK_SKILLS_VERSION', '1.0.0' );
define( 'TRK_SKILLS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TRK_SKILLS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Register Custom Post Type for Skills
 */
function trk_register_skills_post_type() {
    $labels = array(
        'name'               => _x( 'Skills', 'post type general name', 'trk-skills-api' ),
        'singular_name'      => _x( 'Skill', 'post type singular name', 'trk-skills-api' ),
        'menu_name'          => _x( 'Skills', 'admin menu', 'trk-skills-api' ),
        'add_new'            => _x( 'Add New', 'skill', 'trk-skills-api' ),
        'add_new_item'       => __( 'Add New Skill', 'trk-skills-api' ),
        'new_item'           => __( 'New Skill', 'trk-skills-api' ),
        'edit_item'          => __( 'Edit Skill', 'trk-skills-api' ),
        'view_item'          => __( 'View Skill', 'trk-skills-api' ),
        'all_items'          => __( 'All Skills', 'trk-skills-api' ),
        'search_items'       => __( 'Search Skills', 'trk-skills-api' ),
        'not_found'          => __( 'No skills found.', 'trk-skills-api' ),
        'not_found_in_trash' => __( 'No skills found in Trash.', 'trk-skills-api' )
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'skill' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-awards',
        'show_in_rest'       => true, // Enable Gutenberg editor and REST API
        'rest_base'          => 'skills',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'custom-fields' )
    );

    register_post_type( 'skill', $args );
}
add_action( 'init', 'trk_register_skills_post_type' );

/**
 * Register custom meta fields for skills
 */
function trk_register_skill_meta() {
    register_post_meta( 'skill', 'skill_level', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'default'      => 'beginner',
        'description'  => 'Skill proficiency level'
    ) );

    register_post_meta( 'skill', 'skill_percentage', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'number',
        'default'      => 0,
        'description'  => 'Skill percentage (0-100)'
    ) );

    register_post_meta( 'skill', 'skill_category', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'default'      => 'general',
        'description'  => 'Skill category'
    ) );
}
add_action( 'init', 'trk_register_skill_meta' );

/**
 * Register Custom REST API Endpoints
 */
function trk_register_rest_routes() {
    // Get all skills with custom data
    register_rest_route( 'trk/v1', '/skills', array(
        'methods'  => 'GET',
        'callback' => 'trk_get_skills',
        'permission_callback' => '__return_true'
    ) );

    // Get single skill by ID
    register_rest_route( 'trk/v1', '/skills/(?P<id>\d+)', array(
        'methods'  => 'GET',
        'callback' => 'trk_get_skill',
        'permission_callback' => '__return_true',
        'args' => array(
            'id' => array(
                'validate_callback' => function( $param ) {
                    return is_numeric( $param );
                }
            )
        )
    ) );

    // Create new skill
    register_rest_route( 'trk/v1', '/skills', array(
        'methods'  => 'POST',
        'callback' => 'trk_create_skill',
        'permission_callback' => function() {
            return current_user_can( 'edit_posts' );
        }
    ) );

    // Update skill
    register_rest_route( 'trk/v1', '/skills/(?P<id>\d+)', array(
        'methods'  => 'PUT',
        'callback' => 'trk_update_skill',
        'permission_callback' => function() {
            return current_user_can( 'edit_posts' );
        }
    ) );

    // Delete skill
    register_rest_route( 'trk/v1', '/skills/(?P<id>\d+)', array(
        'methods'  => 'DELETE',
        'callback' => 'trk_delete_skill',
        'permission_callback' => function() {
            return current_user_can( 'delete_posts' );
        }
    ) );
}
add_action( 'rest_api_init', 'trk_register_rest_routes' );

/**
 * Get all skills
 */
function trk_get_skills( $request ) {
    $args = array(
        'post_type'      => 'skill',
        'posts_per_page' => -1,
        'post_status'    => 'publish'
    );

    $skills = get_posts( $args );
    $data = array();

    foreach ( $skills as $skill ) {
        $data[] = array(
            'id'         => $skill->ID,
            'title'      => $skill->post_title,
            'content'    => $skill->post_content,
            'level'      => get_post_meta( $skill->ID, 'skill_level', true ),
            'percentage' => (int) get_post_meta( $skill->ID, 'skill_percentage', true ),
            'category'   => get_post_meta( $skill->ID, 'skill_category', true ),
            'thumbnail'  => get_the_post_thumbnail_url( $skill->ID, 'thumbnail' )
        );
    }

    return new WP_REST_Response( $data, 200 );
}

/**
 * Get single skill
 */
function trk_get_skill( $request ) {
    $skill_id = $request['id'];
    $skill = get_post( $skill_id );

    if ( ! $skill || $skill->post_type !== 'skill' ) {
        return new WP_Error( 'not_found', 'Skill not found', array( 'status' => 404 ) );
    }

    $data = array(
        'id'         => $skill->ID,
        'title'      => $skill->post_title,
        'content'    => $skill->post_content,
        'level'      => get_post_meta( $skill->ID, 'skill_level', true ),
        'percentage' => (int) get_post_meta( $skill->ID, 'skill_percentage', true ),
        'category'   => get_post_meta( $skill->ID, 'skill_category', true ),
        'thumbnail'  => get_the_post_thumbnail_url( $skill->ID, 'full' )
    );

    return new WP_REST_Response( $data, 200 );
}

/**
 * Create new skill
 */
function trk_create_skill( $request ) {
    $params = $request->get_json_params();

    $post_data = array(
        'post_type'    => 'skill',
        'post_title'   => sanitize_text_field( $params['title'] ),
        'post_content' => wp_kses_post( $params['content'] ),
        'post_status'  => 'publish'
    );

    $post_id = wp_insert_post( $post_data );

    if ( is_wp_error( $post_id ) ) {
        return new WP_Error( 'creation_failed', 'Failed to create skill', array( 'status' => 500 ) );
    }

    // Update meta fields
    if ( isset( $params['level'] ) ) {
        update_post_meta( $post_id, 'skill_level', sanitize_text_field( $params['level'] ) );
    }
    if ( isset( $params['percentage'] ) ) {
        update_post_meta( $post_id, 'skill_percentage', absint( $params['percentage'] ) );
    }
    if ( isset( $params['category'] ) ) {
        update_post_meta( $post_id, 'skill_category', sanitize_text_field( $params['category'] ) );
    }

    return new WP_REST_Response( array( 'id' => $post_id, 'message' => 'Skill created successfully' ), 201 );
}

/**
 * Update skill
 */
function trk_update_skill( $request ) {
    $skill_id = $request['id'];
    $params = $request->get_json_params();

    $skill = get_post( $skill_id );

    if ( ! $skill || $skill->post_type !== 'skill' ) {
        return new WP_Error( 'not_found', 'Skill not found', array( 'status' => 404 ) );
    }

    $post_data = array(
        'ID' => $skill_id
    );

    if ( isset( $params['title'] ) ) {
        $post_data['post_title'] = sanitize_text_field( $params['title'] );
    }
    if ( isset( $params['content'] ) ) {
        $post_data['post_content'] = wp_kses_post( $params['content'] );
    }

    wp_update_post( $post_data );

    // Update meta fields
    if ( isset( $params['level'] ) ) {
        update_post_meta( $skill_id, 'skill_level', sanitize_text_field( $params['level'] ) );
    }
    if ( isset( $params['percentage'] ) ) {
        update_post_meta( $skill_id, 'skill_percentage', absint( $params['percentage'] ) );
    }
    if ( isset( $params['category'] ) ) {
        update_post_meta( $skill_id, 'skill_category', sanitize_text_field( $params['category'] ) );
    }

    return new WP_REST_Response( array( 'message' => 'Skill updated successfully' ), 200 );
}

/**
 * Delete skill
 */
function trk_delete_skill( $request ) {
    $skill_id = $request['id'];

    $skill = get_post( $skill_id );

    if ( ! $skill || $skill->post_type !== 'skill' ) {
        return new WP_Error( 'not_found', 'Skill not found', array( 'status' => 404 ) );
    }

    $result = wp_delete_post( $skill_id, true );

    if ( ! $result ) {
        return new WP_Error( 'deletion_failed', 'Failed to delete skill', array( 'status' => 500 ) );
    }

    return new WP_REST_Response( array( 'message' => 'Skill deleted successfully' ), 200 );
}

/**
 * Register Gutenberg Block
 */
function trk_register_skills_block() {
    // Register block script
    wp_register_script(
        'trk-skills-block-editor',
        TRK_SKILLS_PLUGIN_URL . 'build/index.js',
        array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-data', 'wp-api-fetch' ),
        TRK_SKILLS_VERSION
    );

    // Register block style
    wp_register_style(
        'trk-skills-block-style',
        TRK_SKILLS_PLUGIN_URL . 'build/style.css',
        array(),
        TRK_SKILLS_VERSION
    );

    // Register the block
    register_block_type( 'trk/skills-display', array(
        'editor_script'   => 'trk-skills-block-editor',
        'style'           => 'trk-skills-block-style',
        'render_callback' => 'trk_render_skills_block',
        'attributes'      => array(
            'displayStyle' => array(
                'type'    => 'string',
                'default' => 'grid'
            ),
            'showLevel' => array(
                'type'    => 'boolean',
                'default' => true
            ),
            'showPercentage' => array(
                'type'    => 'boolean',
                'default' => true
            ),
            'category' => array(
                'type'    => 'string',
                'default' => 'all'
            )
        )
    ) );
}
add_action( 'init', 'trk_register_skills_block' );

/**
 * Render skills block on frontend
 */
function trk_render_skills_block( $attributes ) {
    $display_style = isset( $attributes['displayStyle'] ) ? $attributes['displayStyle'] : 'grid';
    $show_level = isset( $attributes['showLevel'] ) ? $attributes['showLevel'] : true;
    $show_percentage = isset( $attributes['showPercentage'] ) ? $attributes['showPercentage'] : true;
    $category = isset( $attributes['category'] ) ? $attributes['category'] : 'all';

    $args = array(
        'post_type'      => 'skill',
        'posts_per_page' => -1,
        'post_status'    => 'publish'
    );

    if ( $category !== 'all' ) {
        $args['meta_query'] = array(
            array(
                'key'   => 'skill_category',
                'value' => $category
            )
        );
    }

    $skills = get_posts( $args );

    if ( empty( $skills ) ) {
        return '<p>' . __( 'No skills found.', 'trk-skills-api' ) . '</p>';
    }

    $output = '<div class="trk-skills-container trk-skills-' . esc_attr( $display_style ) . '">';

    foreach ( $skills as $skill ) {
        $level = get_post_meta( $skill->ID, 'skill_level', true );
        $percentage = get_post_meta( $skill->ID, 'skill_percentage', true );
        $thumbnail = get_the_post_thumbnail_url( $skill->ID, 'thumbnail' );

        $output .= '<div class="trk-skill-item">';
        
        if ( $thumbnail ) {
            $output .= '<div class="trk-skill-thumbnail">';
            $output .= '<img src="' . esc_url( $thumbnail ) . '" alt="' . esc_attr( $skill->post_title ) . '">';
            $output .= '</div>';
        }
        
        $output .= '<h3 class="trk-skill-title">' . esc_html( $skill->post_title ) . '</h3>';
        $output .= '<div class="trk-skill-content">' . wp_kses_post( $skill->post_content ) . '</div>';
        
        if ( $show_level ) {
            $output .= '<div class="trk-skill-level">';
            $output .= '<span class="trk-skill-level-label">' . __( 'Level:', 'trk-skills-api' ) . '</span> ';
            $output .= '<span class="trk-skill-level-value">' . esc_html( ucfirst( $level ) ) . '</span>';
            $output .= '</div>';
        }
        
        if ( $show_percentage && $percentage ) {
            $output .= '<div class="trk-skill-progress">';
            $output .= '<div class="trk-skill-progress-bar" style="width: ' . esc_attr( $percentage ) . '%"></div>';
            $output .= '</div>';
            $output .= '<div class="trk-skill-percentage">' . esc_html( $percentage ) . '%</div>';
        }
        
        $output .= '</div>';
    }

    $output .= '</div>';

    return $output;
}