<?php
$recent = new WP_Query( array(
	'posts_per_page'      => 3,
	'post_status'         => 'publish',
	'category__not_in'    => array( 48 ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

if ( ! $recent->have_posts() ) {
	return;
}
?>
<section id="blog" class="vencendor-section vencendor-blog vencendor-wave-start" aria-labelledby="vencendor-blog-title">
	<h2 id="vencendor-blog-title" class="vencendor-section-heading">Blog</h2>
	<div class="vencendor-blog__grid">
		<?php while ( $recent->have_posts() ) : ?>
			<?php $recent->the_post(); ?>
			<article class="vencendor-blog__post vencendor-card">
				<h3><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ?: vencendor_landing_text( 'Articolo', 'Article' ) ); ?></a></h3>
				<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 18, '…' ) ); ?></p>
			</article>
		<?php endwhile; ?>
		<?php wp_reset_postdata(); ?>
	</div>
	<a class="vencendor-link vencendor-blog__more" href="<?php echo esc_url( home_url( '/blog', 'relative' ) ); ?>"><?php echo esc_html( vencendor_landing_text( 'Tutti gli articoli', 'All articles' ) ); ?> <span aria-hidden="true">→</span></a>
</section>
