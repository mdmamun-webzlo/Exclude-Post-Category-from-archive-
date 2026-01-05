function exclude_destinations_from_main_archive_query( $query ) {
    // Only alter front-end main query
    if ( ! is_admin() && $query->is_main_query() ) {
        // Only on post archive pages where you want to exclude
        if ( is_post_type_archive('post') || is_home() || is_archive() ) {
            // Exclude category ID 151 (Destinations)
            $query->set( 'category__not_in', array(151) );
        }
    }
}
add_action( 'pre_get_posts', 'exclude_destinations_from_main_archive_query' );
