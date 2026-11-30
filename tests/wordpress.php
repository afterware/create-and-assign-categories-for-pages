<?php
// Exercise category assignment and a real frontend category archive.
san_add_taxonomies_to_pages();
if ( ! is_object_in_taxonomy( 'page', 'category' ) || ! is_object_in_taxonomy( 'page', 'post_tag' ) ) throw new RuntimeException( 'Page taxonomies were not registered.' );
$term = wp_insert_term( 'Afterware page category fixture', 'category', array( 'slug' => 'afterware-page-category-fixture' ) );
if ( is_wp_error( $term ) ) throw new RuntimeException( 'Could not create category fixture.' );
$page = wp_insert_post( array( 'post_title' => 'Categorized page fixture', 'post_type' => 'page', 'post_status' => 'publish' ), true );
$post = wp_insert_post( array( 'post_title' => 'Categorized post fixture', 'post_type' => 'post', 'post_status' => 'publish' ), true );
$other = wp_insert_post( array( 'post_title' => 'Other page fixture', 'post_type' => 'page', 'post_status' => 'publish' ), true );
if ( is_wp_error( $page ) || is_wp_error( $post ) || is_wp_error( $other ) ) throw new RuntimeException( 'Could not create post fixtures.' );
wp_set_object_terms( $page, (int) $term['term_id'], 'category' );
wp_set_object_terms( $post, (int) $term['term_id'], 'category' );
$query = new WP_Query( array( 'category_name' => 'afterware-page-category-fixture', 'fields' => 'ids', 'posts_per_page' => -1 ) );
$ids = array_map( 'intval', $query->posts );
if ( ! in_array( $page, $ids, true ) || ! in_array( $post, $ids, true ) || in_array( $other, $ids, true ) ) throw new RuntimeException( 'Category archive did not return the expected page and post.' );
$tag = wp_insert_term( 'Afterware page tag fixture', 'post_tag', array( 'slug' => 'afterware-page-tag-fixture' ) );
if ( is_wp_error( $tag ) ) throw new RuntimeException( 'Could not create tag fixture.' );
wp_set_object_terms( $page, (int) $tag['term_id'], 'post_tag' );
$tag_query = new WP_Query( array( 'tag' => 'afterware-page-tag-fixture', 'fields' => 'ids' ) );
if ( ! in_array( $page, array_map( 'intval', $tag_query->posts ), true ) ) throw new RuntimeException( 'Tag archive omitted the tagged page.' );
if ( ! get_taxonomy( 'category' )->show_in_rest || ! get_taxonomy( 'post_tag' )->show_in_rest ) throw new RuntimeException( 'Page taxonomies are unavailable to the block editor REST API.' );
echo "PASS page taxonomies, category and tag archives, and REST visibility\n";
