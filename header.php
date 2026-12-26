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
    <body id="homepage">
        <header id="header" class="night">
            <div class="head">
                <div class="tophead">
                    <div class="center">
                        <nav class="mainmenu">
                            <div class="mobmenu"><span  style="width: 28px; height: 28px;"></span><? _e("Menu"); ?></div>
                            <div class="lang_selector"><a href="/it/">It</a><a href="/en/">En</a><a href="/ru/">Ru</a></div>
                            <ul class="nav menu">
                                <li class="logo_v"><a href="/" title="Vencendor home page"></a></li>
								<li class="item-102">
									<a href="/#abaut" title="Vencendor about page"><span class="livicon shadowed" data-s="28" data-color="#fff" data-name="address-book" data-hc="#fff" data-onparent="true"  style="width: 28px; height: 28px;"></span><span class="name"><? _e('About', "vencendortheme"); ?></span></a></li>
								<li class="item-103">
									<a href="/#portfolio" title="Vencendor portfolio page"><span class="livicon shadowed" data-name="image" data-hc="#fff" data-s="28" data-color="#fff" data-onparent="true"  style="width: 28px; height: 28px;"></span><span class="name">Gli ultimi progetti</span></a></li>
								<li class="item-104"><a href="/service" title="Vencendor services "><span class="livicon shadowed" data-name="gears" data-hc="#fff" data-s="28" data-color="#fff" data-onparent="true"  style="width: 28px; height: 28px;"></span><span class="name">Servizi</span></a></li>
								<li class="item-105"><a href="/cooperation" title="Vencendor cooperation"><span class="livicon shadowed" data-name="users" data-hc="#fff" data-s="28" data-color="#fff" data-onparent="true" style="width: 28px; height: 28px;"></span><span class="name"><? _e("Cooperation", "vencendortheme"); ?></span></a></li>
								<li class="item-106"><a href="/#blog"  title="Vencendor contacts"><span class="livicon shadowed" data-name="notebook" data-hc="#fff" data-s="28" data-color="#fff" data-onparent="true" style="width: 28px; height: 28px;"></span><span class="name"><? _e("Blog", "vencendortheme"); ?></span></a></li><li class="item-107"><a href="/#contacts"><span class="livicon shadowed" data-name="cellphone" data-hc="#fff" data-s="28" data-color="#fff" data-onparent="true"  style="width: 28px; height: 28px;"></span><span class="name"><? _e("Contact", "vencendortheme"); ?></span></a></li>
							</ul>
                        </nav>
                    </div>
                </div>
                <div class="mhead">
                    <div class="center">
						<div class="icons"> PHP </div>
						<div class="icons"> MySQL </div>
						<div class="icons"> HTML5 </div>
						<div class="icons"> JS </div>
						<div class="icons"> JQuery </div>
						<div class="icons"> Nginx </div>
						<div class="icons"> SEO </div>
						<div class="icons"> SMM </div>
						<div class="icons"> Java </div>
						<div class="icons"> UX </div>
						<div class="icons"> API </div>
						<div class="icons"> CMS </div>
						<div class="icons"> CSS </div>
						<div class="icons"> Ajax </div>
						<div class="icons"> Git </div>
						<div class="icons"> App </div>
						<div class="icons"> PHP </div>
						<div class="icons"> MySQL </div>
						<div class="icons"> HTML5 </div>
						<div class="icons"> JS </div>
						<div class="icons"> JQuery </div>
						<div class="icons"> Nginx </div>
						<div class="icons"> SEO </div>
						<div class="icons"> SMM </div>
						<div class="icons"> Java </div>
						<div class="icons"> UX </div>
						<div class="icons"> API </div>
						<div class="icons"> CMS </div>
						<div class="icons"> CSS </div>
						<div class="icons"> Ajax </div>
						<div class="icons"> Git </div>
						<div class="icons"> App </div>


						<div class="head-title" >
							Web is everyweb
							<h3> <? _e("Development of modern web applications", "vencendortheme"); ?> </h3>
						</div> 
						
                    </div>
                </div>
            </div>

        </header>
        

		
		<section id="content">
		    <article class="article">
			
				<?php if ( is_front_page() && is_home() ){
                
                
                if($_COOKIE['admin_debug']==="yes"){
                    echo "<pre style='font-size:12px'>";
                    var_dump( get_locale()  );
                    echo "</pre>";
                   }
                
                    switch( get_locale() ) {
                        case "ru_RU" : get_template_part( 'template-parts/index-landing-top-ru'); break;
                        case "it_IT" : get_template_part( 'template-parts/index-landing-top-it'); break;
                        case "en_US" : get_template_part( 'template-parts/index-landing-top-en'); break;
                    } ?>
                    
                
                <script src="<? echo bloginfo('template_url'); ?>/js/particles/particles.min.js"></script>
                <script src="<? echo bloginfo('template_url'); ?>/js/particles/app.js"></script>
			
				<? } ?>
		
		
				<div class="whiteblock">
					<div>

