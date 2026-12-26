<?php
$companies = array(
	array( 'ESIS Italia', vencendor_landing_text( 'Consulenza IT, sviluppo e integrazione di applicazioni.', 'IT consulting, application development, and integration.' ), 'https://www.esis-italia.com/', 'esis.png' ),
	array( 'Diagram Group', vencendor_landing_text( 'Tecnologie digitali per l’agricoltura di precisione.', 'Digital technologies for precision agriculture.' ), 'https://diagramgroup.it/', 'diagram.png' ),
	array( 'Abaco Group', vencendor_landing_text( 'Software per la gestione del territorio e delle filiere agricole.', 'Software for land and agricultural supply chain management.' ), 'https://www.abacogroup.com/', 'abaco.png' ),
	array( 'Net Service', vencendor_landing_text( 'Piattaforme digitali per imprese e pubbliche amministrazioni.', 'Digital platforms for businesses and public administrations.' ), 'https://www.netservice.eu/it/home', 'net-service.svg' ),
	array( 'Temera', vencendor_landing_text( 'Tracciabilità dei prodotti per moda e lusso.', 'Product traceability for fashion and luxury brands.' ), 'https://temera.it/it/soluzioni/stylewhere.html', 'temera.png' ),
	array( 'GELLIFY', vencendor_landing_text( 'Consulenza per l’innovazione e piattaforme digitali.', 'Innovation consulting and digital platforms.' ), 'https://gellify.com/italy/', 'gellify.png' ),
	array( 'Di.Tech', vencendor_landing_text( 'Software per la distribuzione e la logistica.', 'Distribution and logistics software.' ), 'https://www.ditechonline.it/', 'ditech.png' ),
	array( 'Zanichelli', vencendor_landing_text( 'Editoria scolastica e universitaria, dizionari e risorse digitali.', 'School and university publishing, dictionaries, and digital resources.' ), 'https://www.zanichelli.it/', 'zanichelli.png' ),
	array( 'Sogei', vencendor_landing_text( 'Sistemi informativi per la pubblica amministrazione italiana.', 'Information systems for Italy’s public administration.' ), 'https://www.sogei.it/it/sogei-homepage.html', 'sogei.svg' ),
	array( 'VG7', vencendor_landing_text( 'Piattaforma Web-to-Print per tipografie e centri stampa.', 'Web-to-print platform for print shops and print centers.' ), 'https://www.vg7.it/', 'vg7.png' ),
	array( 'Busnet', vencendor_landing_text( 'Software gestionali e servizi digitali per le imprese.', 'Business management software and digital services.' ), 'https://www.busnet.it/', 'busnet.png' ),
	array( 'ISA Software', vencendor_landing_text( 'Piattaforme per media digitali e gestione dei dati.', 'Platforms for digital media and data management.' ), '', '' ),
);
?>
<section id="collaborazioni" class="vencendor-section vencendor-companies vencendor-wave-start" aria-labelledby="vencendor-companies-title">
	<h2 id="vencendor-companies-title" class="vencendor-section-heading"><?php echo esc_html( vencendor_landing_text( 'Aziende con cui ho lavorato', 'Companies I’ve worked with' ) ); ?></h2>
	<div class="vencendor-companies__grid">
		<?php foreach ( $companies as list( $name, $description, $url, $logo ) ) : ?>
			<article class="vencendor-company vencendor-card">
				<?php if ( $logo ) : ?>
					<div class="vencendor-company__logo vencendor-company__logo--<?php echo esc_attr( pathinfo( $logo, PATHINFO_FILENAME ) ); ?>">
						<img src="<?php echo esc_url( get_theme_file_uri( 'images/companies/' . $logo ) ); ?>" alt="" loading="lazy" decoding="async">
					</div>
				<?php endif; ?>
				<h3>
					<?php if ( $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $name ); ?>
					<?php endif; ?>
				</h3>
				<p><?php echo esc_html( $description ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
</section>
