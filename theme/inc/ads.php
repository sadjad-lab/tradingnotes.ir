<?php
/**
 * Advertising and referral placements.
 *
 * The ads and links below are the ones the old theme already showed in its article sidebar.
 * (The wide banner under the header was removed on purpose.) To add, remove or reorder an ad, edit this list.
 * Every ad link is marked rel="sponsored nofollow noopener" so it never passes SEO value.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function negaresh_ads() {
	$u = content_url( '/uploads' );
	return array(
		// Boxes in the article sidebar (referral links).
		'sidebar' => array(
			array(
				'href' => 'https://nobitex.ir/signup/?refcode=1975968',
				'img'  => $u . '/2024/09/share-banner-low.gif',
				'alt'  => 'ثبت‌نام در نوبیتکس',
				'w'    => 600,
				'h'    => 309,
			),
			'charisma', // current Charisma banner, picked per article (see negaresh_sidebar_partner)
			array(
				'href' => 'https://dabi.kiangroup.com/a/6f8a601f',
				'img'  => $u . '/2022/01/96eba16cdaba9777fa5be8479473c7c5-1.gif',
				'alt'  => 'کیان',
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

/** Referral/advertising boxes for the article sidebar. $class = ads--aside (desktop) or ads--inline (mobile, after the text). */
function negaresh_sidebar_ads( $class = 'ads--aside', $post_id = 0, $cat_id = 0 ) {
	if ( ! negaresh_ads_allowed() ) {
		return;
	}
	$ads = negaresh_ads();
	if ( empty( $ads['sidebar'] ) ) {
		return;
	}
	echo '<div class="ads ' . esc_attr( $class ) . '">';
	foreach ( $ads['sidebar'] as $ad ) {
		echo 'charisma' === $ad ? negaresh_sidebar_partner( $post_id, $cat_id ) : negaresh_ad_link( $ad ); // phpcs:ignore
	}
	echo '</div>';
}

/* ---- Charisma referral banners (images in assets/partners) ---- */

define( 'NEGARESH_CHARISMA_REF', 'https://l.charisma.ir/9anc' );

/** key => file, still frame for visitors who prefer reduced motion, alt text. */
function negaresh_partner_banners() {
	return array(
		'reward'   => array( 'reward.gif', 'reward-still.webp', '۳۰۰ هزار تومان پاداش با معرفی و شروع فعالیت هر کاربر جدید در کاریزما پارتنرز' ),
		'income'   => array( 'income.gif', 'income-still.webp', 'از خرید و فعالیت مشتری‌هایی که معرفی کردی کمیسیون بگیر؛ کاریزما پارتنرز' ),
		'products' => array( 'products.gif', 'products-still.webp', 'از طلا و نقره تا درآمد ثابت؛ مشاهده‌ی محصولات کاریزما' ),
		'club'     => array( 'club.gif', 'club-still.webp', 'کاریزما کلاب؛ کارمزد کمتر و درآمد بیشتر' ),
		'loan'     => array( 'loan.gif', 'loan-still.webp', 'تا ۳ میلیارد وام نقدی بدون ضامن، به پشتوانه‌ی صندوق‌های ETF و طرح‌های سرمایه‌گذاری کاریزما' ),
		'pay'      => array( 'pay.webp', '', 'کاریزما پی؛ تا ۵۰ میلیون اعتبار بدون ضامن و چک' ),
	);
}

function negaresh_partner_banner( $key ) {
	$all = negaresh_partner_banners();
	if ( empty( $all[ $key ] ) ) {
		return '';
	}
	list( $file, $still, $alt ) = $all[ $key ];
	$base = get_template_directory_uri() . '/assets/partners/';
	return '<div class="promo"><a class="promo__link" href="' . esc_url( NEGARESH_CHARISMA_REF ) . '" target="_blank" rel="sponsored nofollow noopener"><picture>'
		. ( $still ? '<source media="(prefers-reduced-motion: reduce)" srcset="' . esc_url( $base . $still ) . '">' : '' )
		. '<img src="' . esc_url( $base . $file ) . '" alt="' . esc_attr( $alt ) . '" width="1632" height="612" loading="lazy" decoding="async"></picture></a></div>';
}

/** Banners that suit an article's topic. */
function negaresh_banner_pool( $cat_id ) {
	$pools = array(
		149 => array( 'products', 'loan', 'reward' ),   // funds
		88  => array( 'club', 'loan', 'income' ),       // Tehran stock market
		61  => array( 'pay', 'loan', 'products' ),      // economy
	);
	return isset( $pools[ $cat_id ] ) ? $pools[ $cat_id ] : array( 'reward', 'products', 'income', 'club', 'pay', 'loan' );
}

/** One banner at the end of every article: picked by topic, then spread evenly by post id (so cached pages stay stable). */
function negaresh_article_banner( $post_id, $cat_id = 0 ) {
	if ( ! negaresh_ads_allowed() ) {
		return '';
	}
	$pool = negaresh_banner_pool( $cat_id );
	return negaresh_partner_banner( $pool[ $post_id % count( $pool ) ] );
}

/** The sidebar's banner: the next one in the same pool, so it never repeats the one at the end of the article. Uses the light 680px copies. */
function negaresh_sidebar_partner( $post_id, $cat_id = 0 ) {
	$pool = negaresh_banner_pool( $cat_id );
	$key  = $pool[ ( $post_id + 1 ) % count( $pool ) ];
	list( , $still, $alt ) = negaresh_partner_banners()[ $key ];
	$base = get_template_directory_uri() . '/assets/partners/';
	return '<a class="ad" href="' . esc_url( NEGARESH_CHARISMA_REF ) . '" target="_blank" rel="sponsored nofollow noopener"><picture>'
		. ( $still ? '<source media="(prefers-reduced-motion: reduce)" srcset="' . esc_url( $base . $still ) . '">' : '' )
		. '<img src="' . esc_url( $base . $key . '-side.webp' ) . '" alt="' . esc_attr( $alt ) . '" width="680" height="255" loading="lazy" decoding="async"></picture></a>';
}
