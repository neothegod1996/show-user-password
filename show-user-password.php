<?php
/**
 * Plugin Name: Show User Password
 * Plugin URI: https://carlosmr.com/show-user-password
 * Description: Display stored password hashes in the Users table.
 * Version: 1.0.1
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: show-user-password
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// The owner explicitly chose to retain the historical hash-display feature.
add_action( 'init', 'cmr_supwd_load_textdomain', 0 );
add_filter( 'manage_users_columns', 'cmr_supwd_add_upwd_col' );
add_filter( 'manage_users_custom_column', 'cmr_supwd_show_upwd_col_data', 10, 3 );

function cmr_supwd_load_textdomain() {
    load_plugin_textdomain( 'show-user-password', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

function cmr_supwd_add_upwd_col( $columns ) {
    $columns['user_pass'] = esc_html__( 'Password hash', 'show-user-password' );
    return $columns;
}

function cmr_supwd_show_upwd_col_data( $value, $column_name, $user_id ) {
    if ( 'user_pass' !== $column_name ) {
        return $value;
    }
    $user = get_userdata( $user_id );
    return $user ? esc_html( $user->user_pass ) : '';
}
