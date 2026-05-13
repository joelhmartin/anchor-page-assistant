<?php
/**
 * Plugin Name:       Anchor Page Assistant
 * Plugin URI:        https://github.com/joelhmartin/anchor-page-assistant
 * Description:       DEPRECATED — functionality has moved into the Anchor Framework parent theme. Please deactivate and delete this plugin.
 * Version:           1.0.0-deprecated
 * Author:            Anchor
 * License:           GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_notices', function() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Anchor Page Assistant</strong> is deprecated. Its functionality has merged into the Anchor Framework theme. Please deactivate and delete this plugin.</p></div>';
} );
