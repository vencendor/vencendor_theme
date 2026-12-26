<?php
$companies = array(
	array( 'ESIS Italia', 'Consulenza IT, sviluppo e integrazione di applicazioni.', 'https://www.esis-italia.com/', 'esis.png' ),
	array( 'Diagram Group', 'Tecnologie digitali per l’agricoltura di precisione.', 'https://diagramgroup.it/', 'diagram.png' ),
	array( 'Abaco Group', 'Software per la gestione del territorio e delle filiere agricole.', 'https://www.abacogroup.com/', 'abaco.png' ),
	array( 'Net Service', 'Piattaforme digitali per imprese e pubbliche amministrazioni.', 'https://www.netservice.eu/it/home', 'net-service.svg' ),
	array( 'Temera', 'Tracciabilità dei prodotti per moda e lusso.', 'https://temera.it/it/soluzioni/stylewhere.html', 'temera.png' ),
	array( 'GELLIFY', 'Consulenza per l’innovazione e piattaforme digitali.', 'https://gellify.com/italy/', 'gellify.png' ),
	array( 'Di.Tech', 'Software per la distribuzione e la logistica.', 'https://www.ditechonline.it/', 'ditech.png' ),
	array( 'Zanichelli', 'Editoria scolastica e universitaria, dizionari e risorse digitali.', 'https://www.zanichelli.it/', 'zanichelli.png' ),
	array( 'Sogei', 'Sistemi informativi per la pubblica amministrazione italiana.', 'https://www.sogei.it/it/sogei-homepage.html', 'sogei.svg' ),
	array( 'VG7', 'Piattaforma Web-to-Print per tipografie e centri stampa.', 'https://www.vg7.it/', 'vg7.png' ),
	array( 'Busnet', 'Software gestionali e servizi digitali per le imprese.', 'https://www.busnet.it/', 'busnet.png' ),
	array( 'ISA Software', 'Piattaforme per media digitali e gestione dei dati.', '', '' ),
);
?>
<section id="collaborazioni" class="vencendor-section vencendor-companies vencendor-wave-start" aria-labelledby="vencendor-companies-title">
	<h2 id="vencendor-companies-title" class="vencendor-section-heading">Aziende con cui ho lavorato</h2>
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
