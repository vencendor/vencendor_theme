<?php

function vencendor_is_landing() {
	return is_front_page() && is_home();
}

function vencendor_site_language() {
	return 'it' === substr( get_locale(), 0, 2 ) ? 'it' : 'en';
}

function vencendor_landing_text( $italian, $english ) {
	return 'it' === vencendor_site_language() ? $italian : $english;
}

function vencendor_project_sites() {
	return array(
		'Timub'     => 'https://timub.com/',
		'Nutedia'   => 'https://nutedia.vencendor.com/',
		'QuizMoton' => 'https://quizmoton.vencendor.com/',
	);
}

function vencendor_contact_email() {
	return 'master@vencendor.com';
}

function vencendor_send_landing_message() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		status_header( 405 );
		exit;
	}

	$fields = array();
	foreach ( array( 'name', 'email', 'message', 'website', 'contact_nonce' ) as $key ) {
		$fields[ $key ] = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] )
			? wp_unslash( $_POST[ $key ] )
			: '';
	}

	$name = sanitize_text_field( $fields['name'] );
	$email = sanitize_email( $fields['email'] );
	$message = sanitize_textarea_field( $fields['message'] );
	$status = 'invalid';

	if ( wp_verify_nonce( $fields['contact_nonce'], 'vencendor_contact' ) && '' === $fields['website'] &&
		$name && is_email( $email ) && $message &&
		strlen( $name ) <= 400 && strlen( $message ) <= 12000 ) {
		$rate_key = 'vencendor_contact_' . wp_hash( $_SERVER['REMOTE_ADDR'] ?? '' );
		if ( get_transient( $rate_key ) ) {
			$status = 'wait';
		} else {
			set_transient( $rate_key, true, MINUTE_IN_SECONDS );
			$sent = wp_mail(
				vencendor_contact_email(),
				'Nuovo messaggio da Vencendor.com',
				"Nome: $name\nEmail: $email\n\n$message",
				array( 'Reply-To: ' . $email )
			);
			$status = $sent ? 'sent' : 'error';
		}
	}

	wp_safe_redirect( add_query_arg( 'contact', $status, home_url( '/', 'relative' ) ) . '#contact-feedback', 303 );
	exit;
}
add_action( 'admin_post_vencendor_contact', 'vencendor_send_landing_message' );
add_action( 'admin_post_nopriv_vencendor_contact', 'vencendor_send_landing_message' );
