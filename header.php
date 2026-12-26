<?php
/**
 * The template for displaying the header
 *
 * Displays all of the head element and everything up until the "site-content" div.
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */
 

$show_landing = vencendor_is_landing();
wp_enqueue_style( 'vencendor-landing', get_theme_file_uri( 'css/landing.css' ), array(), filemtime( get_theme_file_path( 'css/landing.css' ) ) );
wp_enqueue_script( 'vencendor-landing', get_theme_file_uri( 'js/landing.js' ), array(), filemtime( get_theme_file_path( 'js/landing.js' ) ), true );
?><!DOCTYPE html>
<html <?php language_attributes(); ?> ><head>
	
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!-----------------------coded by---------------------------+
	|                                                           |
    |     __      __                           _                |
    |     \ \    / /                          | |               |
    |      \ \  / /__ _ __   ___ ___ _ __   __| | ___  _ __     |
    |       \ \/ / _ \ '_ \ / __/ _ \ '_ \ / _` |/ _ \| '__|    |
	|        \  /  __/ | | | (_|  __/ | | | (_| | (_) | |       |
	|         \/ \___|_| |_|\___\___|_| |_|\__,_|\___/|_|       |
    |                                                           |
    |                                                           |
    +----------------------------------------------------------->
	
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php endif; ?>
	
        <link rel="icon" href="<? echo bloginfo('template_url'); ?>/favicon.png" type="image/png">
        <link rel="shortcut icon" href="<? echo bloginfo('template_url'); ?>/favicon.png" type="image/png">

		<?php wp_head(); ?>
		
        <link href="<? echo bloginfo('template_url'); ?>/css/style-responsive.css" rel="stylesheet">
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/jquery-1.js"></script>
		
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">

        <link href="<? echo bloginfo('template_url'); ?>/css/css.css" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orestbida/cookieconsent@3.0.1/dist/cookieconsent.css">
        <!--[if lt IE 9]>
                        <script src="/media/jui/js/html5.js"></script>
        <![endif]-->
        <script>
            var base_url = ''
        </script>
        <script type="text/javascript" src="<? echo bloginfo('template_url'); ?>/js/openapi_002.js"></script>
    </head>
    <body id="homepage"<?php if ( $show_landing ) { echo ' class="vencendor-front"'; } ?>>
        <header id="header" class="night">
            <?php get_template_part( 'template-parts/site-navigation' ); ?>
            <?php get_template_part( 'template-parts/site-hero' ); ?>
        </header>

        <section id="content">
            <article class="article">
                <?php
                if ( $show_landing ) {
                    if ( ( $_COOKIE['admin_debug'] ?? '' ) === 'yes' ) {
                        echo "<pre style='font-size:12px'>";
                        var_dump( get_locale() );
                        echo "</pre>";
                    }

                    get_template_part( 'template-parts/landing-top' );
                }
                ?>

                <?php if ( ! $show_landing ) : ?>
                    <div class="whiteblock">
                        <div>
                <?php endif; ?>
