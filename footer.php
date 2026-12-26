<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */
$show_landing = vencendor_is_landing();
?>
<?php if ( ! $show_landing ) : ?>
	</div>
</div>
<?php endif; ?>
			</article>
</section>
<footer class="vencendor-footer vencendor-wave-start">
    <div class="vencendor-footer__inner">
        <a class="vencendor-footer__brand" href="<?php echo esc_url( home_url( '/', 'relative' ) ); ?>" aria-label="Vencendor.com">
            <?php get_template_part( 'template-parts/site-logo' ); ?>
        </a>
        <div class="vencendor-footer__details">
            <div class="vencendor-footer__policies">
                <a>Privacy Policy</a>
                <a>Cookie Policy</a>
            </div>
            <small>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Andrei Ceban</small>
        </div>
        <a class="vencendor-footer__top" href="#homepage"><?php echo esc_html( vencendor_landing_text( 'Torna su', 'Back to top' ) ); ?> <span aria-hidden="true">↑</span></a>
    </div>
</footer>
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/openapi.js"></script>

        <!-- VK Widget -->
        <div id="vk_community_messages" style="height: 80px; width: 60px; position: fixed; z-index: 10000; right: 20px; bottom: 0px; background: transparent none repeat scroll 0% 0%;"></div>
		
		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-8537213-5"></script>



        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/json-2.js"></script>  
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/bootstrap.js"></script> 
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/form.js"></script> 
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/raphael-min.js"></script> 
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/livicons-wp-1.js"></script> 
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/slick.js"></script>
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/jquery.js"></script> 
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/jquery_002.js"></script> 
        <script type="text/javascript" src="<?php echo esc_url( add_query_arg( 'ver', filemtime( get_theme_file_path( 'js/script.js' ) ), get_theme_file_uri( 'js/script.js' ) ) ); ?>"></script>
        <!-- body content -->
        <script type="module" src="<? echo bloginfo('template_url'); ?>/js/cookieconsent-config.js"></script>
<?php wp_footer(); ?>
</body></html>
