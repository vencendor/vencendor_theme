<?php
$projects = array(
	array( 'fraseapp', 'FraseApp', '“', 'Google Play', 'Frasi e ispirazione in tasca, con un promemoria ogni giorno.', 'https://play.google.com/store/apps/details?id=com.vencendor.fraseapp' ),
	array( 'quizmoton', 'QuizMoton', '?', '', 'Generatore di quiz con intelligenza artificiale.', '' ),
	array( 'nutedia', 'Nutedia', 'N', '', 'Scansiona un prodotto alimentare e ne valuta la qualità.', '' ),
	array( 'timub', 'Timub', 'T', 'Web · Android', 'Attività e abitudini, sempre sotto controllo.', '' ),
);

?>
<section class="vencendor-hero" aria-labelledby="vencendor-hero-title">
	<pre class="vencendor-hero__code" aria-hidden="true"><span class="code-keyword">public function</span> <span class="code-function">getProjects</span>($filter = [])
{
    $query = <span class="code-type">Project</span>::find()-&gt;where($filter);
    <span class="code-keyword">foreach</span> ($query-&gt;all() <span class="code-keyword">as</span> $item) {
        $url = <span class="code-function">get_attachment_url</span>($item-&gt;id);
        $items[] = [
            <span class="code-string">'title'</span> =&gt; $item-&gt;title,
            <span class="code-string">'image'</span> =&gt; $url,
            <span class="code-string">'date'</span>  =&gt; $item-&gt;created_at,
        ];
    }
    <span class="code-keyword">return</span> $items;
}

<span class="code-keyword">const</span> app = <span class="code-function">createApp</span>({
    data: () =&gt; ({ projects: [] }),
    <span class="code-keyword">async</span> <span class="code-function">mounted</span>() {
        <span class="code-keyword">this</span>.projects = <span class="code-keyword">await</span> api.<span class="code-function">get</span>(<span class="code-string">'/projects'</span>);
    }
});
app.<span class="code-function">mount</span>(<span class="code-string">'#app'</span>);</pre>
	<canvas id="vencendor-hero-network" class="vencendor-particle-network" aria-hidden="true"></canvas>
	<div class="vencendor-hero__tags" aria-hidden="true">
		<?php foreach ( array( 'React', 'Vite', 'Claude', 'Redis', 'Vue', 'Docker', 'OpenAI', 'Expo', 'Ionic', 'Sass' ) as $technology ) : ?>
			<span><?php echo esc_html( $technology ); ?></span>
		<?php endforeach; ?>
	</div>
	<div class="vencendor-hero__panel">
		<h1 id="vencendor-hero-title">Web is <span>everyweb</span></h1>
		<p class="vencendor-hero__description">Sviluppo di applicazioni web e mobile moderne</p>
		<p class="vencendor-hero__experience">10+ anni di esperienza · 100+ progetti</p>
		<div class="vencendor-hero__actions">
			<a class="vencendor-link vencendor-link--primary" href="#featured-projects">I miei progetti</a>
			<a class="vencendor-link" href="#contacts">Contattami</a>
		</div>
	</div>
	<svg class="vencendor-hero__wave" aria-hidden="true" width="100%" height="26">
		<defs>
			<pattern id="vencendor-wave" width="48" height="26" patternUnits="userSpaceOnUse">
				<path d="M0 12Q12 0 24 12T48 12V26H0Z" fill="#2b3037"/>
				<path d="M0 12Q12 0 24 12T48 12" fill="none" stroke="#eef2f8" stroke-width="3"/>
			</pattern>
		</defs>
		<rect width="100%" height="26" fill="url(#vencendor-wave)"/>
	</svg>
</section>

<section id="featured-projects" class="vencendor-projects" aria-labelledby="vencendor-projects-title">
	<h2 id="vencendor-projects-title" class="vencendor-section-heading">I miei progetti</h2>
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
					<a class="vencendor-link" href="<?php echo esc_url( $url ); ?>">FraseApp su Google Play <span aria-hidden="true">→</span></a>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>
</section>
