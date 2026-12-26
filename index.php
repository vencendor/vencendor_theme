<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */

get_header();

if ( vencendor_is_italian_landing() ) {
	get_template_part( 'template-parts/landing-blog' );
	get_template_part( 'template-parts/landing-contact' );
	get_footer();
	return;
}
?>
<div id="blog" class="whitebl">
	<div>
		<div>
			<div class="center">
				<div class="moduletable">
					<h4><span  style="width: 32px; height: 32px;"></span><? _e("My blog"); ?></h4>
						<ul class="bloglatestnews">
							<?php
							// Вывод постов из категории "Работы"
							$id=-48; // ID заданной рубрики
							$n=4;   // количество выводимых записей
							$recent = new WP_Query("cat=$id&showposts=$n"); 
							while($recent->have_posts()) {
							$recent->the_post();
							get_template_part("template-parts/front-blog");
							} ?>
						</ul>
					<div class="allportf"><a href="/blog/"><span  style="width: 19px; height: 19px;"></span><? _e("Open blog"); ?></a></div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
