<?php
$language = vencendor_site_language();
$labels = array(
	'it' => array( 'Sviluppo di applicazioni web e mobile moderne', '10+ anni di esperienza · 100+ progetti', 'I miei progetti', 'Contattami' ),
	'en' => array( 'Development of modern web and mobile applications', '10+ years of experience · 100+ projects', 'My projects', 'Contact me' ),
);
list( $description, $experience, $projects, $contact ) = $labels[ $language ];

$title_tag = vencendor_is_landing() ? 'h1' : 'p';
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
	<div class="vencendor-hero__layout">
		<div class="vencendor-hero__panel">
			<?php printf( '<%1$s id="vencendor-hero-title" class="vencendor-hero__title">Web is <span>everyweb</span></%1$s>', $title_tag ); ?>
			<p class="vencendor-hero__description"><?php echo esc_html( $description ); ?></p>
			<p class="vencendor-hero__experience"><?php echo esc_html( $experience ); ?></p>
			<div class="vencendor-hero__actions">
				<a class="vencendor-link vencendor-link--primary" href="<?php echo esc_url( home_url( '/#featured-projects', 'relative' ) ); ?>"><?php echo esc_html( $projects ); ?></a>
				<a class="vencendor-link" href="<?php echo esc_url( home_url( '/#contacts', 'relative' ) ); ?>"><?php echo esc_html( $contact ); ?></a>
			</div>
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
