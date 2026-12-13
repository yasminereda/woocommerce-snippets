<?php
/**
 * Free shipping over a set order amount.
 *
 * When the cart subtotal reaches the threshold, every shipping rate
 * shown at checkout becomes free. Below it, normal prices apply.
 *
 * Runs after the governorate pricing snippet (priority 20), so the
 * free shipping rule wins when both are active.
 *
 * Add to a child theme's functions.php or a code snippets plugin.
 */

add_filter( 'woocommerce_package_rates', 'yr_free_shipping_over_threshold', 20, 2 );

function yr_free_shipping_over_threshold( $rates, $package ) {
	$threshold = 1000; // Store currency, e.g. 1000 EGP.

	$subtotal = WC()->cart ? (float) WC()->cart->get_displayed_subtotal() : 0;

	if ( $subtotal < $threshold ) {
		return $rates;
	}

	foreach ( $rates as $rate_id => $rate ) {
		$rates[ $rate_id ]->set_cost( 0 );
		$rates[ $rate_id ]->set_taxes( array() );
	}

	return $rates;
}
