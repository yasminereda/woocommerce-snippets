<?php
/**
 * Shipping price per Egyptian governorate.
 *
 * Some shipping plugins can't price by governorate, so this sets the
 * Flat rate cost from the customer's governorate (WooCommerce state code).
 * Governorates not in the list use the default price.
 *
 * Add to a child theme's functions.php or a code snippets plugin.
 */

add_filter( 'woocommerce_package_rates', 'yr_shipping_by_governorate', 10, 2 );

function yr_shipping_by_governorate( $rates, $package ) {
	// WooCommerce state code => shipping price (store currency).
	$prices = array(
		'EGC'   => 50, // Cairo
		'EGGZ'  => 50, // Giza
		'EGALX' => 70, // Alexandria
	);
	$default_price = 90;

	$state = isset( $package['destination']['state'] ) ? $package['destination']['state'] : '';
	$cost  = isset( $prices[ $state ] ) ? $prices[ $state ] : $default_price;

	foreach ( $rates as $rate_id => $rate ) {
		if ( 'flat_rate' === $rate->get_method_id() ) {
			$rates[ $rate_id ]->set_cost( $cost );
		}
	}

	return $rates;
}
