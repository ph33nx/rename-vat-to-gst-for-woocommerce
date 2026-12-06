<?php
/**
 * wp-env mu-plugin. WP-CLI runs as an admin, so WooCommerce's first load after activation
 * redirects to its setup wizard, WP-CLI exits 0 on the redirect, and the next setup command
 * (activating plugin-check) silently never runs.
 */

add_filter( 'woocommerce_enable_setup_wizard', '__return_false' );
