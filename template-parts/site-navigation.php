<?php
$language = strtolower( substr( get_locale(), 0, 2 ) );
$labels = array(
	'it' => array( 'Navigazione principale', 'Lingua', 'Chi sono', 'Progetti', 'Competenze', 'Collaborazioni', 'Blog', 'Contatti' ),
	'en' => array( 'Main navigation', 'Language', 'About', 'My apps', 'Projects', 'Partners', 'Blog', 'Contact' ),
	'ru' => array( 'Основная навигация', 'Язык', 'Обо мне', 'Мои приложения', 'Проекты', 'Партнёры', 'Блог', 'Контакты' ),
);
list( $navigation_label, $language_label, $about, $apps, $projects, $partners, $blog, $contact ) = $labels[ $language ] ?? $labels['en'];

$italian = 'it' === $language;
$links = array(
	'about' => array( $about, '/#abaut', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4 21c1-5 4-7 8-7s7 2 8 7' ),
	'apps' => array( $apps, '/#featured-projects', 'M9 2h6a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3ZM11 18h2' ),
	'projects' => array( $projects, $italian ? '/#resume' : '/#portfolio', $italian ? 'M4 20v-6m5 6V9m5 11V5m5 15V3' : 'M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2ZM4 17l5-5 4 4 3-3 4 4' ),
	'partners' => array( $partners, $italian ? '/#collaborazioni' : '/cooperation', 'M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm8 .5a2.5 2.5 0 1 0 0-5M2 20c1-5 3-7 7-7s6 2 7 7m0-6c4 0 5 2 6 5' ),
	'blog' => array( $blog, '/#blog', 'M5 3h14v18H5zM9 8h6M9 12h6M9 16h4' ),
	'contact' => array( $contact, '/#contacts', 'M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm-2 2 9 7 9-7' ),
);
$link_order = $italian ? array( 'apps', 'partners', 'about', 'projects', 'blog', 'contact' ) : array_keys( $links );
?>
<div class="vencendor-header">
	<div class="vencendor-header__inner">
		<a class="vencendor-header__brand" href="<?php echo esc_url( home_url( '/', 'relative' ) ); ?>" aria-label="Vencendor.com">
			<?php get_template_part( 'template-parts/site-logo' ); ?>
		</a>

		<nav class="vencendor-header__nav" aria-label="<?php echo esc_attr( $navigation_label ); ?>">
			<?php foreach ( $link_order as $key ) : ?>
				<?php list( $label, $path, $icon ) = $links[ $key ]; ?>
				<a href="<?php echo esc_url( home_url( $path, 'relative' ) ); ?>">
					<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo esc_attr( $icon ); ?>"/></svg>
					<span><?php echo esc_html( $label ); ?></span>
				</a>
			<?php endforeach; ?>
		</nav>

		<nav class="vencendor-header__languages" aria-label="<?php echo esc_attr( $language_label ); ?>">
			<?php foreach ( array( 'it' => 'It', 'en' => 'En', 'ru' => 'Ru' ) as $code => $label ) : ?>
				<a href="<?php echo esc_url( '/' . $code . '/' ); ?>" hreflang="<?php echo esc_attr( $code ); ?>" lang="<?php echo esc_attr( $code ); ?>"<?php if ( $code === $language ) { echo ' aria-current="true"'; } ?>><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
</div>
