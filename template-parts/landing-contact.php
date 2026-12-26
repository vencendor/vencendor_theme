<?php
$email = vencendor_contact_email();
$status = isset( $_GET['contact'] ) && is_string( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
$feedback = array(
	'sent'    => vencendor_landing_text( 'Messaggio inviato. Grazie per avermi scritto!', 'Message sent. Thanks for getting in touch!' ),
	'invalid' => vencendor_landing_text( 'Controlla i campi e riprova.', 'Check the fields and try again.' ),
	'wait'    => vencendor_landing_text( 'Attendi un minuto prima di inviare un altro messaggio.', 'Wait a minute before sending another message.' ),
	'error'   => vencendor_landing_text( 'Invio non riuscito. Puoi contattarmi via email o Telegram.', 'The message could not be sent. You can reach me by email or on Telegram.' ),
);
?>
<section id="contacts" class="vencendor-section vencendor-contact vencendor-wave-start" aria-labelledby="vencendor-contact-title">
	<canvas class="vencendor-particle-network" data-particles="30" aria-hidden="true"></canvas>
	<div class="vencendor-contact__inner">
		<div class="vencendor-contact__intro">
			<h2 id="vencendor-contact-title" class="vencendor-section-heading"><?php echo esc_html( vencendor_landing_text( 'Contatti', 'Contact' ) ); ?></h2>
			<p><?php echo esc_html( vencendor_landing_text( 'Hai un progetto in mente? Scrivimi e raccontami cosa vuoi realizzare.', 'Have a project in mind? Get in touch and tell me what you’d like to build.' ) ); ?></p>
			<div class="vencendor-contact__links">
				<a class="vencendor-link" href="https://t.me/vencendor">Telegram</a>
				<a class="vencendor-link" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
			</div>
		</div>
		<form class="vencendor-contact__form" method="post" action="<?php echo esc_url( wp_make_link_relative( admin_url( 'admin-post.php' ) ) ); ?>">
			<input type="hidden" name="action" value="vencendor_contact">
			<?php wp_nonce_field( 'vencendor_contact', 'contact_nonce', false ); ?>
			<?php if ( isset( $feedback[ $status ] ) ) : ?>
				<p id="contact-feedback" class="vencendor-contact__feedback" role="status"><?php echo esc_html( $feedback[ $status ] ); ?></p>
			<?php endif; ?>
			<div hidden>
				<label for="contact-website"><?php echo esc_html( vencendor_landing_text( 'Sito web', 'Website' ) ); ?></label>
				<input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
			</div>
			<div class="vencendor-contact__fields">
				<label for="contact-name"><?php echo esc_html( vencendor_landing_text( 'Nome', 'Name' ) ); ?>
					<input id="contact-name" name="name" type="text" required maxlength="100" autocomplete="name">
				</label>
				<label for="contact-email">Email
					<input id="contact-email" name="email" type="email" required maxlength="254" autocomplete="email">
				</label>
				<label for="contact-message"><?php echo esc_html( vencendor_landing_text( 'Messaggio', 'Message' ) ); ?>
					<textarea id="contact-message" name="message" rows="4" required maxlength="3000"></textarea>
				</label>
			</div>
			<button class="vencendor-link vencendor-link--primary" type="submit"><?php echo esc_html( vencendor_landing_text( 'Invia messaggio', 'Send message' ) ); ?></button>
		</form>
	</div>
</section>
