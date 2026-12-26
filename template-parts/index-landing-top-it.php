<?php
get_template_part( 'template-parts/landing-intro' );
get_template_part( 'template-parts/landing-companies' );

$skills = array(
	'Frontend' => array(
		'JavaScript / jQuery / ES6+' => array( 75, '' ),
		'TypeScript'                => array( 77, 'Vite · Webpack · npm · Yarn' ),
		'React'                     => array( 76, 'Redux Toolkit · React Query · React Hooks · MUI' ),
		'Vue.js'                    => array( 75, 'Vue 3 · interfacce a componenti' ),
		'Angular'                   => array( 64, '' ),
		'HTML / CSS'                => array( 76, 'HTML5 · CSS3 · Bootstrap · CSS Modules' ),
		'Sass'                      => array( 71, 'SCSS' ),
	),
	'Backend, API e dati' => array(
		'PHP / MySQL'        => array( 77, 'Laravel · Yii · WordPress · OpenCart' ),
		'Node.js'            => array( 73, 'Express.js · NestJS · tRPC' ),
		'API e integrazioni' => array( 75, 'REST · OpenAPI / Swagger · JWT · XML · Stripe · PayPal' ),
		'Database e cache'   => array( 72, 'MariaDB · Oracle · SQLite · MongoDB · Redis · Memcached' ),
		'Composer'           => array( 70, '' ),
	),
	'DevOps e server' => array(
		'Linux / Apache / Nginx' => array( 74, 'Ubuntu · Bash · reverse proxy' ),
		'Docker'                 => array( 73, 'Container e ambienti di sviluppo' ),
		'Amministrazione Linux'  => array( 70, 'PHP-FPM · SSL · systemd' ),
		'Git'                    => array( 75, 'CI/CD · GitHub Actions · GitLab · Bitbucket' ),
	),
	'Mobile, design e web' => array(
		'React Native'        => array( 74, 'Expo · React Navigation · Android Studio · Xcode' ),
		'Funzionalità mobile' => array( 72, 'Notifiche push · deep linking · dati offline' ),
		'Ionic'               => array( 66, '' ),
		'Usabilità e design' => array( 70, 'Interfacce responsive' ),
		'Grafica'             => array( 65, '' ),
		'SEO / SMM'           => array( 63, '' ),
	),
	'Testing e qualità' => array(
		'Test unitari e di integrazione'  => array( 73, 'Vitest · React Testing Library' ),
		'Test end-to-end'                 => array( 70, 'Cypress' ),
		'Componenti e analisi del codice' => array( 72, 'Storybook · SonarQube' ),
		'Architettura software'           => array( 74, 'SOLID · design pattern · refactoring' ),
	),
	'IA e strumenti di sviluppo' => array(
		'Integrazione di modelli linguistici' => array( 71, 'OpenAI · Claude' ),
		'Sviluppo assistito dall’IA'          => array( 74, 'Prompt engineering · prototipazione · testing' ),
	),
);
?>
<section id="abaut" class="vencendor-section vencendor-about vencendor-wave-start" aria-labelledby="vencendor-about-title">
	<div class="vencendor-about__inner">
		<img class="vencendor-about__portrait" src="<?php echo esc_url( get_theme_file_uri( 'images/andrei-ceban.png' ) ); ?>" width="600" height="547" alt="Andrei Ceban" loading="lazy" decoding="async">
		<div class="vencendor-about__bio">
			<h2 id="vencendor-about-title" class="vencendor-section-heading">Chi sono</h2>
			<p>Sono Andrei Ceban, sviluppatore full stack. Da oltre quindici anni progetto, sviluppo e mantengo applicazioni web e mobile. Mi occupo soprattutto di interfacce con React, Vue e TypeScript, e lavoro anche su API e servizi backend con Laravel e Node.js.</p>
			<p>Ho lavorato su piattaforme per la pubblica amministrazione, la logistica e l’editoria. Tra le attività che ho seguito ci sono la modernizzazione di applicazioni esistenti, la digitalizzazione dei flussi documentali e lo sviluppo di strumenti per la tracciabilità dei prodotti.</p>
			<p>Collaboro con i team di prodotto e di sviluppo per trasformare i requisiti in funzionalità verificabili. Seguo il lavoro anche dopo il rilascio, quando arrivano le prime osservazioni di chi usa il software e diventa più chiaro dove intervenire.</p>
			<p>Ho studiato ingegneria informatica e microelettronica all’Università Tecnica della Moldavia. Porto avanti anche progetti miei, che seguo dalla progettazione alla messa online e alla manutenzione.</p>
		</div>
	</div>
</section>

<section id="resume" class="vencendor-section vencendor-skills vencendor-wave-start" aria-labelledby="vencendor-skills-title">
	<canvas class="vencendor-particle-network" data-particles="85" data-background="light" aria-hidden="true"></canvas>
	<h2 id="vencendor-skills-title" class="vencendor-section-heading">Competenze</h2>
	<div class="vencendor-skills__grid">
		<?php foreach ( $skills as $group => $technologies ) : ?>
			<article class="vencendor-skill-group vencendor-card">
				<h3><?php echo esc_html( $group ); ?></h3>
				<?php foreach ( $technologies as $technology => list( $level, $related ) ) : ?>
					<div class="vencendor-skill">
						<span><?php echo esc_html( $technology ); ?></span>
						<span><?php echo esc_html( $level . '%' ); ?></span>
						<meter min="0" max="100" value="<?php echo esc_attr( $level ); ?>" aria-label="<?php echo esc_attr( $technology ); ?>"></meter>
						<?php if ( $related ) : ?>
							<p class="vencendor-skill__related"><?php echo esc_html( $related ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</article>
		<?php endforeach; ?>
	</div>
</section>
<?php get_template_part( 'template-parts/landing-principles' ); ?>
