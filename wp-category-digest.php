<?php
/**
 * Plugin Name: Category Digest
 * Description: Embed recent articles from a chosen category.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined( 'ABSPATH' ) || exit;

add_shortcode( 'category_digest', function ( $attrs ) {
    $options = shortcode_atts( array( 'category' => '', 'limit' => 5 ), $attrs );
    $category = get_category_by_slug( sanitize_title( $options['category'] ) );
    if ( ! $category ) {
        return '<p>Category unavailable.</p>';
    }
    $posts = get_posts( array(
        'cat' => $category->term_id, 'post_status' => 'publish', 'has_password' => false,
        'posts_per_page' => max( 1, min( 12, (int) $options['limit'] ) ),
    ) );
    $items = array();
    foreach ( $posts as $post ) {
        $items[] = '<li><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></li>';
    }
    return $items ? '<ul>' . implode( '', $items ) . '</ul>' : '<p>No articles yet.</p>';
} );
