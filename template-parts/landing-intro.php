<?php
$project_sites = vencendor_project_sites();
$projects = array(
	array( 'fraseapp', 'FraseApp', '“', 'Google Play', vencendor_landing_text( 'Frasi e ispirazione in tasca, con un promemoria ogni giorno.', 'Quotes and inspiration in your pocket, with a daily reminder.' ), 'https://play.google.com/store/apps/details?id=com.vencendor.fraseapp' ),
	array( 'quizmoton', 'QuizMoton', '?', '', vencendor_landing_text( 'Generatore di quiz con intelligenza artificiale.', 'AI-powered quiz generator.' ), $project_sites['QuizMoton'] ),
	array( 'nutedia', 'Nutedia', 'N', '', vencendor_landing_text( 'Scansiona un prodotto alimentare e ne valuta la qualità.', 'Scan a food product to assess its quality.' ), $project_sites['Nutedia'] ),
	array( 'timub', 'Timub', 'T', 'Web · Android', vencendor_landing_text( 'Attività e abitudini, sempre sotto controllo.', 'Keep track of your tasks and habits.' ), $project_sites['Timub'] ),
);

?>
<section id="featured-projects" class="vencendor-projects" aria-labelledby="vencendor-projects-title">
	<h2 id="vencendor-projects-title" class="vencendor-section-heading"><?php echo esc_html( vencendor_landing_text( 'I miei progetti', 'My projects' ) ); ?></h2>
	<div class="vencendor-projects__grid">
		<?php foreach ( $projects as list( $slug, $name, $mark, $platform, $description, $url ) ) : ?>
			<section class="vencendor-card">
				<div class="vencendor-projects__art vencendor-projects__art--<?php echo esc_attr( $slug ); ?>" aria-hidden="true">
					<span><?php echo esc_html( $mark ); ?></span>
				</div>
				<h3><?php echo esc_html( $name ); ?></h3>
				<?php if ( $platform ) : ?>
					<span class="vencendor-projects__platform"><?php echo esc_html( $platform ); ?></span>
				<?php endif; ?>
				<p><?php echo esc_html( $description ); ?></p>
				<?php if ( $url ) : ?>
					<?php
					$link_label = 'fraseapp' === $slug
						? vencendor_landing_text( 'FraseApp su Google Play', 'FraseApp on Google Play' )
						: sprintf( vencendor_landing_text( 'Visita %s', 'Visit %s' ), $name );
					?>
					<a class="vencendor-link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $link_label ); ?> <span aria-hidden="true">→</span></a>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>
</section>
