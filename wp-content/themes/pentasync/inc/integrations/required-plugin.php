<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
|--------------------------------------------------------------------------
| TGMPA
|--------------------------------------------------------------------------
*/

require_once get_template_directory() . '/inc/vendors/class-tgm-plugin-activation.php';

add_action(
	'tgmpa_register',
	'pentasync_register_required_plugins'
);

function pentasync_register_required_plugins() {

	$plugins = [

		[
			'name'     => 'Advanced Custom Fields',
			'slug'     => 'advanced-custom-fields',
			'required' => true,
		],

		[
			'name'     => 'Contact Form 7',
			'slug'     => 'contact-form-7',
			'required' => false,
		],

		[
			'name'     => 'One Click Demo Import',
			'slug'     => 'one-click-demo-import',
			'required' => true,
		],

		[
			'name'     => 'WooCommerce',
			'slug'     => 'woocommerce',
			'required' => false,
		],

		[
			'name'     => 'Elementor',
			'slug'     => 'elementor',
			'required' => false,
		],

        [
			'name'     => 'Yoast SEO',
			'slug'     => 'wordpress-seo',
			'required' => false,
		],

        [
			'name'     => 'LiteSpeed Cache',
			'slug'     => 'litespeed-cache',
			'required' => false,
		],

        [
			'name'     => 'Wordfence Security',
			'slug'     => 'wordfence',
			'required' => false,
		],

        [
			'name'     => 'UpdraftPlus',
			'slug'     => 'updraftplus',
			'required' => false,
		],

	];

	$config = [

		'id'           => 'pentasync',
		'menu'         => 'pentasync-install-plugins',
		'parent_slug'  => 'themes.php',
		'capability'   => 'edit_theme_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'is_automatic' => false,

	];

	tgmpa($plugins, $config);
}