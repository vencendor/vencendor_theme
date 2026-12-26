<?php

get_template_part( 'template-parts/landing-intro' );
get_template_part( 'template-parts/landing-companies' );

$skills = array(
	'Frontend' => array(
		'JavaScript / jQuery / ES6+' => array( 75, '' ),
		'TypeScript'                => array( 77, 'Vite · Webpack · npm · Yarn' ),
		'React'                     => array( 76, 'Redux Toolkit · React Query · React Hooks · MUI' ),
		'Vue.js'                    => array( 75, vencendor_landing_text( 'Vue 3 · interfacce a componenti', 'Vue 3 · component-based interfaces' ) ),
		'Angular'                   => array( 64, '' ),
		'HTML / CSS'                => array( 76, 'HTML5 · CSS3 · Bootstrap · CSS Modules' ),
		'Sass'                      => array( 71, 'SCSS' ),
	),
	vencendor_landing_text( 'Backend, API e dati', 'Backend, APIs and data' ) => array(
		'PHP / MySQL'        => array( 77, 'Laravel · Yii · WordPress · OpenCart' ),
		'Node.js'            => array( 73, 'Express.js · NestJS · tRPC' ),
		vencendor_landing_text( 'API e integrazioni', 'APIs and integrations' ) => array( 75, 'REST · OpenAPI / Swagger · JWT · XML · Stripe · PayPal' ),
		vencendor_landing_text( 'Database e cache', 'Databases and caching' ) => array( 72, 'MariaDB · Oracle · SQLite · MongoDB · Redis · Memcached' ),
		'Composer'           => array( 70, '' ),
	),
	vencendor_landing_text( 'DevOps e server', 'DevOps and servers' ) => array(
		'Linux / Apache / Nginx' => array( 74, 'Ubuntu · Bash · reverse proxy' ),
		'Docker'                 => array( 73, vencendor_landing_text( 'Container e ambienti di sviluppo', 'Containers and development environments' ) ),
		vencendor_landing_text( 'Amministrazione Linux', 'Linux administration' ) => array( 70, 'PHP-FPM · SSL · systemd' ),
		'Git'                    => array( 75, 'CI/CD · GitHub Actions · GitLab · Bitbucket' ),
	),
	vencendor_landing_text( 'Mobile, design e web', 'Mobile, design and web' ) => array(
		'React Native'        => array( 74, 'Expo · React Navigation · Android Studio · Xcode' ),
		vencendor_landing_text( 'Funzionalità mobile', 'Mobile features' ) => array( 72, vencendor_landing_text( 'Notifiche push · deep linking · dati offline', 'Push notifications · deep linking · offline data' ) ),
		'Ionic'               => array( 66, '' ),
		vencendor_landing_text( 'Usabilità e design', 'Usability and design' ) => array( 70, vencendor_landing_text( 'Interfacce responsive', 'Responsive interfaces' ) ),
		vencendor_landing_text( 'Grafica', 'Graphic design' ) => array( 65, '' ),
		'SEO / SMM'           => array( 63, '' ),
	),
	vencendor_landing_text( 'Testing e qualità', 'Testing and quality' ) => array(
		vencendor_landing_text( 'Test unitari e di integrazione', 'Unit and integration testing' ) => array( 73, 'Vitest · React Testing Library' ),
		vencendor_landing_text( 'Test end-to-end', 'End-to-end testing' ) => array( 70, 'Cypress' ),
		vencendor_landing_text( 'Componenti e analisi del codice', 'Components and code analysis' ) => array( 72, 'Storybook · SonarQube' ),
		vencendor_landing_text( 'Architettura software', 'Software architecture' ) => array( 74, vencendor_landing_text( 'SOLID · design pattern · refactoring', 'SOLID · design patterns · refactoring' ) ),
	),
	vencendor_landing_text( 'IA e strumenti di sviluppo', 'AI and development tools' ) => array(
		vencendor_landing_text( 'Integrazione di modelli linguistici', 'Language model integration' ) => array( 71, 'OpenAI · Claude' ),
		vencendor_landing_text( 'Sviluppo assistito dall’IA', 'AI-assisted development' ) => array( 74, vencendor_landing_text( 'Prompt engineering · prototipazione · testing', 'Prompt engineering · prototyping · testing' ) ),
	),
);
?>
<section id="abaut" class="vencendor-section vencendor-about vencendor-wave-start" aria-labelledby="vencendor-about-title">
	<div class="vencendor-about__inner">
		<img class="vencendor-about__portrait" src="<?php echo esc_url( get_theme_file_uri( 'images/andrei-ceban.png' ) ); ?>" width="600" height="547" alt="Andrei Ceban" loading="lazy" decoding="async">
		<div class="vencendor-about__bio">
			<h2 id="vencendor-about-title" class="vencendor-section-heading"><?php echo esc_html( vencendor_landing_text( 'Chi sono', 'About me' ) ); ?></h2>
			<p><?php echo esc_html( vencendor_landing_text(
				'Sono Andrei Ceban, sviluppatore full stack. Da oltre quindici anni progetto, sviluppo e mantengo applicazioni web e mobile. Mi occupo soprattutto di interfacce con React, Vue e TypeScript, e lavoro anche su API e servizi backend con Laravel e Node.js.',
				'I’m Andrei Ceban, a full-stack developer. I’ve been designing, building, and maintaining web and mobile applications for over fifteen years. I focus on interfaces built with React, Vue, and TypeScript, and I also build APIs and backend services with Laravel and Node.js.'
			) ); ?></p>
			<p><?php echo esc_html( vencendor_landing_text(
				'Ho lavorato su piattaforme per la pubblica amministrazione, la logistica e l’editoria. Tra le attività che ho seguito ci sono la modernizzazione di applicazioni esistenti, la digitalizzazione dei flussi documentali e lo sviluppo di strumenti per la tracciabilità dei prodotti.',
				'I’ve worked on platforms for public administration, logistics, and publishing. My work has included modernizing existing applications, digitizing document workflows, and developing product traceability tools.'
			) ); ?></p>
			<p><?php echo esc_html( vencendor_landing_text(
				'Collaboro con i team di prodotto e di sviluppo per trasformare i requisiti in funzionalità verificabili. Seguo il lavoro anche dopo il rilascio, quando arrivano le prime osservazioni di chi usa il software e diventa più chiaro dove intervenire.',
				'I work with product and development teams to turn requirements into features we can test. I stay involved after release, when the first user feedback helps identify what needs improvement.'
			) ); ?></p>
			<p><?php echo esc_html( vencendor_landing_text(
				'Ho studiato ingegneria informatica e microelettronica all’Università Tecnica della Moldavia. Porto avanti anche progetti miei, che seguo dalla progettazione alla messa online e alla manutenzione.',
				'I studied computer engineering and microelectronics at the Technical University of Moldova. I also work on my own projects, from design and launch through ongoing maintenance.'
			) ); ?></p>
		</div>
	</div>
</section>

<section id="resume" class="vencendor-section vencendor-skills vencendor-wave-start" aria-labelledby="vencendor-skills-title">
	<canvas class="vencendor-particle-network" data-particles="85" data-background="light" aria-hidden="true"></canvas>
	<h2 id="vencendor-skills-title" class="vencendor-section-heading"><?php echo esc_html( vencendor_landing_text( 'Competenze', 'Skills' ) ); ?></h2>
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
