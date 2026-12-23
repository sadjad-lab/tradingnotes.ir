<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<?php /* Runs before anything is painted; pages are cached, so the choice has to be read in the browser. */ ?>
<script data-no-optimize="1" data-no-defer="1" data-no-minify="1" data-cfasync="false">(function(d){d.classList.add('can-switch');try{if(localStorage.getItem('negaresh-theme')==='dark'){d.setAttribute('data-theme','dark')}}catch(e){}})(document.documentElement);</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#content">رفتن به محتوا</a>
<?php if ( is_singular( 'post' ) ) : ?>
	<div class="progress" aria-hidden="true"><div class="progress__bar" id="progress-bar"></div></div>
<?php endif; ?>
<div class="wrap">
	<?php $negaresh_login = negaresh_login_link(); ?>
	<header class="site-header gl" id="site-header">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">نگرش <span>معامله‌گر</span></a>
		<nav class="nav" id="site-nav" aria-label="منوی اصلی"><?php negaresh_primary_menu(); ?><a class="btn btn--primary nav__login" href="<?php echo esc_url( $negaresh_login[0] ); ?>"><?php echo esc_html( $negaresh_login[1] ); ?></a></nav>
		<div class="site-header__end">
			<button type="button" class="search-btn" id="search-btn" aria-label="جستجو" aria-expanded="false" aria-controls="site-search"><?php echo negaresh_icon( 'search', 21, '#DCE7FF' ); // phpcs:ignore ?></button>
			<button type="button" class="theme-btn" id="theme-btn" aria-label="تم تاریک" aria-pressed="false"><?php echo str_replace( '<svg', '<svg class="is-moon"', negaresh_icon( 'moon', 21, '#DCE7FF' ) ) . str_replace( '<svg', '<svg class="is-sun"', negaresh_icon( 'sun', 21, '#DCE7FF' ) ); // phpcs:ignore ?></button>
			<a class="btn btn--primary btn--sm" href="<?php echo esc_url( $negaresh_login[0] ); ?>"><?php echo esc_html( $negaresh_login[1] ); ?></a>
			<button type="button" class="menu-btn" id="menu-btn" aria-label="منو" aria-expanded="false" aria-controls="site-nav"><?php echo negaresh_icon( 'menu', 22, '#DCE7FF' ); // phpcs:ignore ?></button>
		</div>
		<form class="site-search" id="site-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" hidden>
			<input type="search" name="s" placeholder="جستجو در مقاله‌ها" aria-label="جستجو در مقاله‌ها" required>
			<button type="submit" class="btn btn--primary btn--sm">جستجو</button>
		</form>
	</header>
