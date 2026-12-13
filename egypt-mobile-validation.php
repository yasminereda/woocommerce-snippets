<?php
/**
 * Egyptian mobile number validation at checkout.
 *
 * Accepts 01012345678, +201012345678 or 00201012345678 (spaces and dashes
 * are ignored) and shows a clear error for anything else.
 *
 * Add to a child theme's functions.php or a code snippets plugin.
 */

add_action( 'woocommerce_after_checkout_validation', 'yr_validate_egypt_mobile', 10, 2 );

function yr_validate_egypt_mobile( $data, $errors ) {
	if ( empty( $data['billing_phone'] ) ) {
		return; // The required-field check already handles an empty phone.
	}

	$phone = preg_replace( '/[\s\-]/', '', (string) $data['billing_phone'] );
	$phone = preg_replace( '/^(\+|00)20/', '0', $phone );

	// Egyptian mobiles: 010, 011, 012 or 015, then 8 digits.
	if ( ! preg_match( '/^01[0125][0-9]{8}$/', $phone ) ) {
		$errors->add(
			'billing_phone_validation',
			__( 'Please enter a valid Egyptian mobile number, for example 01012345678.', 'yr-snippets' )
		);
	}
}
