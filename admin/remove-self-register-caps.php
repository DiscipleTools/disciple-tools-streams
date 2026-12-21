<?php
if ( !defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly.

/**
 * Removes the capabilities that self-registration used to save on the calling user,
 * from any user whose roles don't grant them. Runs once per site.
 */
function dt_streams_remove_self_register_caps() {
    $option = 'dt_streams_removed_self_register_caps';
    if ( get_option( $option ) ) {
        return;
    }

    global $wpdb;
    $caps = [ 'create_users', 'access_contacts', 'create_contacts', 'update_any_contacts' ];
    $meta_query = [ 'relation' => 'OR' ];
    foreach ( $caps as $cap ) {
        $meta_query[] = [
            'key' => $wpdb->get_blog_prefix() . 'capabilities',
            'value' => '"' . $cap . '"',
            'compare' => 'LIKE',
        ];
    }
    $users = get_users( [ 'meta_query' => $meta_query ] );

    foreach ( $users as $user ) {
        foreach ( $caps as $cap ) {
            if ( empty( $user->caps[ $cap ] ) ) {
                continue;
            }
            $granted_by_role = false;
            foreach ( $user->roles as $role_name ) {
                $role = get_role( $role_name );
                if ( $role && $role->has_cap( $cap ) ) {
                    $granted_by_role = true;
                }
            }
            if ( ! $granted_by_role ) {
                $user->remove_cap( $cap );
            }
        }
    }

    update_option( $option, time(), false );
}
add_action( 'init', 'dt_streams_remove_self_register_caps' );
