<?php
$email = vencendor_contact_email();
$status = isset( $_GET['contact'] ) && is_string( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
$feedback = array(
	'sent'    => 'Messaggio inviato. Grazie per avermi scritto!',
	'invalid' => 'Controlla i campi e riprova.',
	'wait'    => 'Attendi un minuto prima di inviare un altro messaggio.',
	'error'   => 'Invio non riuscito. Puoi contattarmi via email o Telegram.',
);
?>
<section id="contacts" class="vencendor-section vencendor-contact vencendor-wave-start" aria-labelledby="vencendor-contact-title">
	<canvas class="vencendor-particle-network" data-particles="30" aria-hidden="true"></canvas>
	<div class="vencendor-contact__inner">
		<div class="vencendor-contact__intro">
			<h2 id="vencendor-contact-title" class="vencendor-section-heading">Contatti</h2>
			<p>Hai un progetto in mente? Scrivimi e raccontami cosa vuoi realizzare.</p>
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
				<label for="contact-website">Sito web</label>
				<input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
			</div>
			<div class="vencendor-contact__fields">
				<label for="contact-name">Nome
					<input id="contact-name" name="name" type="text" required maxlength="100" autocomplete="name">
				</label>
				<label for="contact-email">Email
					<input id="contact-email" name="email" type="email" required maxlength="254" autocomplete="email">
				</label>
				<label for="contact-message">Messaggio
					<textarea id="contact-message" name="message" rows="4" required maxlength="3000"></textarea>
				</label>
			</div>
			<button class="vencendor-link vencendor-link--primary" type="submit">Invia messaggio</button>
		</form>
	</div>
</section>
