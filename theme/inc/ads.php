<?php
/**
 * Advertising and referral placements.
 *
 * The ads and links below are the ones the old theme already showed (sidebar widgets and the
 * 1200x70 banner used on the Bourse page). To add, remove or reorder an ad, edit this list.
 * Every ad link is marked rel="sponsored nofollow noopener" so it never passes SEO value.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function negaresh_ads() {
	$u = content_url( '/uploads' );
	return array(
		// Wide banner shown under the site header on every content page.
		'header'  => array(
			array(
				'href' => 'https://axon.charisma.ir/l?cRef=104hlt',
				'img'  => $u . '/2025/05/1200-70-1747054409.gif',
				'alt'  => 'تبلیغات: اپلیکیشن کاریزما',
				'w'    => 1200,
				'h'    => 70,
			),
			array(
				'href' => 'https://l.charisma.ir/2u0r',
				'img'  => $u . '/2025/05/1200-70-1747054409.gif',
				'alt'  => 'تبلیغات: کاریزما',
				'w'    => 1200,
				'h'    => 70,
			),
		),
		// Boxes in the article sidebar (referral links).
		'sidebar' => array(
			array(
				'href' => 'https://nobitex.ir/signup/?refcode=1975968',
				'img'  => $u . '/2024/09/share-banner-low.gif',
				'alt'  => 'ثبت‌نام در نوبیتکس',
				'w'    => 600,
				'h'    => 309,
			),
			array(
				'href' => 'https://l.charisma.ir/2u0r',
				'img'  => $u . '/2025/05/%DB%8C%DA%A9%D8%AA%D8%A7%D9%86%D8%AA_%DA%A9%D8%A7%D8%B1%D8%A7_300_100_%D8%A7%D9%81%D9%82%DB%8C_4_e57dd259-17f4-4113-bf67-b09b648dbc0f__1hLYhi1lbY.gif',
				'alt'  => 'تبلیغات: کاریزما',
				'w'    => 300,
				'h'    => 100,
			),
			array(
				'href' => 'https://dabi.kiangroup.com/a/6f8a601f',
				'img'  => $u . '/2022/01/96eba16cdaba9777fa5be8479473c7c5-1.gif',
				'alt'  => 'تبلیغات: کیان',
				'w'    => 300,
				'h'    => 250,
			),
		),
	);
}

function negaresh_ad_link( $ad, $loading = 'lazy' ) {
	return '<a class="ad" href="' . esc_url( $ad['href'] ) . '" target="_blank" rel="sponsored nofollow noopener"><img src="' . esc_url( $ad['img'] ) . '" alt="' . esc_attr( $ad['alt'] ) . '" width="' . (int) $ad['w'] . '" height="' . (int) $ad['h'] . '" loading="' . esc_attr( $loading ) . '" decoding="async"></a>';
}

/** Pages where an ad would get in the way of a transaction or account task. */
function negaresh_ads_allowed() {
	if ( is_404() ) {
		return false;
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return false;
	}
	if ( is_page( 1494 ) ) { // user panel
		return false;
	}
	return true;
}

/** Banner under the header. All variants are printed; main.js shows one at random (first one without JS). */
function negaresh_header_ad() {
	if ( ! negaresh_ads_allowed() ) {
		return;
	}
	$ads = negaresh_ads();
	if ( empty( $ads['header'] ) ) {
		return;
	}
	echo '<aside class="ad-bar" aria-label="تبلیغات"><span class="ad-label">تبلیغات</span>';
	foreach ( $ads['header'] as $i => $ad ) {
		echo '<div class="ad-bar__item" data-ad' . ( $i ? ' hidden' : '' ) . '>' . negaresh_ad_link( $ad, 0 === $i ? 'eager' : 'lazy' ) . '</div>'; // phpcs:ignore
	}
	echo '</aside>';
}

/** Referral/advertising boxes for the article sidebar. $class = ads--aside (desktop) or ads--inline (mobile, after the text). */
function negaresh_sidebar_ads( $class = 'ads--aside' ) {
	if ( ! negaresh_ads_allowed() ) {
		return;
	}
	$ads = negaresh_ads();
	if ( empty( $ads['sidebar'] ) ) {
		return;
	}
	echo '<div class="ads ' . esc_attr( $class ) . '" aria-label="تبلیغات"><span class="ads__title">تبلیغات</span>';
	foreach ( $ads['sidebar'] as $ad ) {
		echo negaresh_ad_link( $ad ); // phpcs:ignore
	}
	echo '</div>';
}
