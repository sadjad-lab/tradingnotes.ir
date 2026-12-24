<?php
/**
 * Negaresh Moamelegar theme setup.
 *
 * Visual layer only: content, URLs, categories, SEO metadata and structured data
 * all stay in WordPress / Rank Math. This theme never alters permalinks or <head> SEO output.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NEGARESH_VERSION', '0.8.0' );

require_once get_template_directory() . '/inc/ads.php';

// Own user panel (off until switched on in ابزارها › پنل کاربری). An error in it must never take the site down.
try {
	require_once get_template_directory() . '/inc/account.php';
} catch ( \Throwable $e ) {
	error_log( 'negaresh account panel: ' . $e->getMessage() ); // phpcs:ignore
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'negaresh', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_image_size( 'negaresh-card', 720, 450, true );
	register_nav_menus( array(
		'primary' => 'منوی اصلی',
		'footer'  => 'منوی فوتر',
	) );
} );

// Browsers keep CSS and JS for a year and the cache plugin strips «?ver=…» from their addresses, so on pages it does not
// combine (/account/, signed-in visitors) a changed file would never arrive. This puts the version back on the theme's files.
foreach ( array( 'style_loader_src', 'script_loader_src' ) as $negaresh_hook ) {
	add_filter( $negaresh_hook, function ( $src ) {
		$base = get_template_directory_uri() . '/';
		if ( 0 !== strpos( (string) $src, $base ) || false !== strpos( $src, '?' ) ) {
			return $src;
		}
		$file = get_template_directory() . '/' . substr( $src, strlen( $base ) );
		return is_file( $file ) ? $src . '?v=' . filemtime( $file ) : $src;
	}, 99999 );
}

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	wp_enqueue_style( 'negaresh-style', get_stylesheet_uri(), array(), (string) filemtime( $dir . '/style.css' ) );
	wp_enqueue_script( 'negaresh-main', get_template_directory_uri() . '/assets/js/main.js', array(), (string) filemtime( $dir . '/assets/js/main.js' ), true );
	wp_script_add_data( 'negaresh-main', 'strategy', 'defer' );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/Vazirmatn-Variable.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}, 1 );

/* ---- WooCommerce: no stray default sidebar, content in our own centered wrapper ---- */
add_action( 'init', function () {
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	add_action( 'woocommerce_before_main_content', function () {
		echo '<main id="content" class="container section woo-main">';
	}, 10 );
	add_action( 'woocommerce_after_main_content', function () {
		echo '</main>';
	}, 10 );
} );

/**
 * Checkout for online products only (courses, webinars, downloads): no postal address is needed.
 * A cart with anything that has to be shipped (e.g. a printed book) keeps the full form.
 */
function negaresh_cart_is_digital() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		$product = isset( $item['data'] ) ? $item['data'] : null;
		if ( ! $product ) {
			return false;
		}
		$id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		if ( ! $product->is_virtual() && ! $product->is_downloadable() && ! has_term( 'course', 'product_cat', $id ) ) {
			return false;
		}
	}
	return true;
}

add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	if ( negaresh_cart_is_digital() ) {
		foreach ( array( 'company', 'country', 'state', 'city', 'address_1', 'address_2', 'postcode' ) as $key ) {
			unset( $fields['billing'][ 'billing_' . $key ] );
		}
		unset( $fields['order']['order_comments'] );
	}
	return $fields;
}, 9999 );

add_filter( 'woocommerce_enable_order_notes_field', function ( $enabled ) {
	return negaresh_cart_is_digital() ? false : $enabled;
} );

/** Persian privacy sentence on checkout and registration (the stored default is English). */
add_filter( 'woocommerce_get_privacy_policy_text', function () {
	return 'اطلاعات شما برای ثبت و پیگیری سفارش و مدیریت حساب کاربری استفاده می‌شود. جزئیات در [privacy_policy] آمده است.';
} );

/** Archive titles without the «دسته:» / «برچسب:» prefixes. */
add_filter( 'get_the_archive_title', function ( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_post_type_archive() ) {
		return post_type_archive_title( '', false );
	}
	return $title;
} );


define( 'NEGARESH_TELEGRAM', 'https://t.me/tradingnotes_ir' );

add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#F7F9FC">' . "\n";
}, 2 );

/** Decorative illustrations (blue + the warm accent). Pure SVG, no external files. */
function negaresh_art( $kind = 'orbit' ) {
	$b  = '#2563EB';
	$o  = '#F97316';
	$sv = '<svg viewBox="0 0 360 280" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">';
	$bg = '<rect x="10" y="10" width="340" height="260" rx="36" fill="#fff" fill-opacity=".72" stroke="#E5EAF1"/>';
	if ( 'candles' === $kind ) {
		$out = $sv . $bg . '<g stroke="#E5EAF1"><path d="M40 70h280M40 120h280M40 170h280M40 220h280"/></g>';
		$c   = array( array( 62, 150, 215, 165, 34, $b ), array( 98, 130, 200, 140, 40, $o ), array( 134, 140, 190, 150, 30, $b ), array( 170, 100, 175, 110, 45, $b ), array( 206, 110, 160, 120, 28, $o ), array( 242, 70, 150, 85, 42, $b ), array( 278, 50, 120, 62, 38, $o ) );
		foreach ( $c as $k ) {
			$out .= '<path d="M' . ( $k[0] + 8 ) . ' ' . $k[1] . 'V' . $k[2] . '" stroke="' . $k[5] . '" stroke-width="3" stroke-linecap="round"/><rect x="' . $k[0] . '" y="' . $k[3] . '" width="16" height="' . $k[4] . '" rx="4" fill="' . $k[5] . '"/>';
		}
		return $out . '<path d="M54 205 108 172 150 184 186 138 222 150 258 102 304 70" fill="none" stroke="' . $b . '" stroke-opacity=".35" stroke-width="3" stroke-linecap="round" stroke-dasharray="1 9"/><circle cx="304" cy="70" r="9" fill="' . $o . '"/></svg>';
	}
	if ( 'coins' === $kind ) {
		return $sv . $bg . '<circle cx="150" cy="172" r="70" fill="' . $b . '"/><circle cx="150" cy="172" r="52" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="3"/><path d="M130 172h40M150 150v44" stroke="#fff" stroke-width="6" stroke-linecap="round"/><circle cx="238" cy="120" r="54" fill="' . $o . '"/><circle cx="238" cy="120" r="38" fill="none" stroke="#fff" stroke-opacity=".6" stroke-width="3"/><circle cx="112" cy="86" r="34" fill="#93C5FD"/><circle cx="112" cy="86" r="22" fill="none" stroke="#fff" stroke-opacity=".8" stroke-width="3"/><circle cx="296" cy="216" r="9" fill="' . $b . '"/><circle cx="62" cy="214" r="6" fill="' . $o . '"/></svg>';
	}
	if ( 'globe' === $kind ) {
		return $sv . $bg . '<circle cx="180" cy="140" r="92" fill="#EAF2FF" stroke="' . $b . '" stroke-width="3"/><ellipse cx="180" cy="140" rx="46" ry="92" fill="none" stroke="' . $b . '" stroke-opacity=".5" stroke-width="3"/><path d="M88 140h184M104 90h152M104 190h152" stroke="' . $b . '" stroke-opacity=".5" stroke-width="3" stroke-linecap="round"/><ellipse cx="180" cy="140" rx="128" ry="36" transform="rotate(-22 180 140)" fill="none" stroke="' . $o . '" stroke-width="4" stroke-dasharray="2 10" stroke-linecap="round"/><circle cx="278" cy="100" r="11" fill="' . $o . '"/></svg>';
	}
	return $sv . $bg . '<circle cx="180" cy="140" r="38" fill="' . $b . '"/><circle cx="180" cy="140" r="72" fill="none" stroke="' . $b . '" stroke-opacity=".35" stroke-width="3"/><circle cx="180" cy="140" r="104" fill="none" stroke="' . $b . '" stroke-opacity=".18" stroke-width="3"/><circle cx="252" cy="140" r="11" fill="' . $o . '"/><circle cx="130" cy="214" r="9" fill="#93C5FD"/><circle cx="104" cy="88" r="7" fill="' . $o . '"/></svg>';
}

/** Telegram call-to-action card (article end, topic pages, footer). */
function negaresh_cta_card( $class = '' ) {
	?>
	<div class="cta-card <?php echo esc_attr( $class ); ?>">
		<div class="cta-card__text">
			<b>از مطالب تازه جا نمان</b>
			<span>تحلیل‌ها و آموزش‌های جدید را هر روز در کانال تلگرام نگرش معامله‌گر بخوان.</span>
		</div>
		<a class="btn btn--warm" href="<?php echo esc_url( NEGARESH_TELEGRAM ); ?>" target="_blank" rel="noopener">عضویت در کانال</a>
	</div>
	<?php
}

/** Left sidebar of an article: latest articles + channel card. */
function negaresh_aside_end( $current_id = 0 ) {
	$q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 4, 'post__not_in' => array( (int) $current_id ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( ! $q->have_posts() ) {
		return;
	}
	echo '<aside class="article-aside article-aside--end" aria-label="مطالب تازه"><div class="cd mini"><b class="mini__title">تازه‌ترین مقاله‌ها</b>';
	while ( $q->have_posts() ) {
		$q->the_post();
		echo '<a class="mini__item" href="' . esc_url( get_permalink() ) . '"><span class="mini__thumb">' . ( has_post_thumbnail() ? get_the_post_thumbnail( null, 'medium', array( 'loading' => 'lazy', 'sizes' => '80px' ) ) : '' ) . '</span><span class="mini__text">' . esc_html( get_the_title() ) . '</span></a>';
	}
	wp_reset_postdata();
	echo '</div>';
	negaresh_cta_card( 'cta-card--side' );
	echo '</aside>';
}

/** Icon paths (24x24 stroke icons). */
function negaresh_icon_path( $key ) {
	$icons = array(
		'stock'  => 'M4 20V10M10 20V4M16 20v-7M22 20H2',
		'crypto' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM9.5 8h4a2 2 0 0 1 0 4h-4m0 0h4.5a2 2 0 0 1 0 4H9.5M9.5 8v8',
		'forex'  => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18',
		'tech'   => 'M3 17l5-5 4 3 8-9M15 6h5v5',
		'funds'  => 'M12 3v9h9M12 3a9 9 0 1 0 9 9',
		'econ'   => 'M3 10l9-6 9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18',
		'psy'    => 'M12 3a5 5 0 0 0-5 5c0 1.5.6 2.5 1.5 3.5S10 13 10 15v1h4v-1c0-2 .5-2.5 1.5-3.5S17 9.5 17 8a5 5 0 0 0-5-5zM10 19h4M10.5 21h3',
		'wallet' => 'M3 7h18v12H3zM3 7l3-3h12l3 3M16 13h2',
		'eye'    => 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z',
		'calc'   => 'M6 3h12v18H6zM9 7h6M9 12h2M13 12h2M9 16h2M13 16h2',
		'search' => 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-3.5-3.5',
		'arrow'  => 'M19 12H5M11 6l-6 6 6 6',
		'menu'   => 'M4 8h16M4 16h16',
		'check'  => 'M5 12l5 5 9-10',
		'calendar' => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4',
		'clock'  => 'M12 4a8 8 0 1 0 0 16 8 8 0 0 0 0-16zM12 8v4l3 2',
		'refresh' => 'M20 12a8 8 0 1 1-2.3-5.6M20 4v4h-4',
	);
	return isset( $icons[ $key ] ) ? $icons[ $key ] : $icons['stock'];
}

function negaresh_icon( $key, $size = 24, $stroke = '#2563EB' ) {
	return '<svg aria-hidden="true" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="' . esc_attr( $stroke ) . '" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' . esc_attr( negaresh_icon_path( $key ) ) . '"></path></svg>';
}

/** Category id => icon key. Unknown categories get the generic chart icon. */
function negaresh_cat_icon( $term_id ) {
	$map = array( 88 => 'stock', 22 => 'crypto', 46 => 'forex', 33 => 'tech', 149 => 'funds', 61 => 'econ', 48 => 'psy', 36 => 'wallet', 272 => 'eye', 1 => 'tech' );
	return isset( $map[ (int) $term_id ] ) ? $map[ (int) $term_id ] : 'stock';
}

/**
 * The front page is built with Elementor on the old theme, and Elementor forces its own page
 * template. The redesigned homepage lives in front-page.php, so make sure it always wins.
 */
add_filter( 'template_include', function ( $template ) {
	if ( is_front_page() ) {
		$file = get_theme_file_path( 'front-page.php' );
		if ( file_exists( $file ) ) {
			return $file;
		}
	}
	// Course sales landing on «فروشگاه».
	if ( is_page( 1783 ) ) {
		$file = get_theme_file_path( 'templates/courses.php' );
		if ( file_exists( $file ) ) {
			return $file;
		}
	}
	if ( is_page( 'charisma-partners' ) ) { // referral landing
		$file = get_theme_file_path( 'templates/partners.php' );
		if ( file_exists( $file ) ) {
			return $file;
		}
	}
	if ( is_page( 418 ) ) { // تماس با ما
		$file = get_theme_file_path( 'templates/contact.php' );
		if ( file_exists( $file ) ) {
			return $file;
		}
	}
	// The three Elementor "hub" pages in the menu get the redesigned hub template.
	if ( is_page() && negaresh_hub_config( get_queried_object_id() ) ) {
		$file = get_theme_file_path( 'templates/hub.php' );
		if ( file_exists( $file ) ) {
			return $file;
		}
	}
	return $template;
}, 99999 );

/** Hub pages: id => settings. Their text, cards and links are read from the Elementor page's saved data. */
function negaresh_hub_config( $page_id ) {
	$cfg = array(
		2    => array( 'art' => 'orbit',
			'eyebrow'     => 'مرکز آموزش',
			'h1'          => '',
			'cards_title' => 'به دنبال یادگیری چه چیزی هستی؟',
			'groups'      => array( array( 'جدیدترین تحلیل‌ها', array( 272 ) ) ),
		),
		424  => array( 'art' => 'candles',
			'eyebrow'     => 'صندوق‌های سرمایه‌گذاری',
			'h1'          => 'استراتژی صندوق های سرمایه گذاری',
			'cards_title' => 'انواع صندوق‌های سرمایه‌گذاری',
			'chips_title' => 'آموزش ارزهای دیجیتال',
			'groups'      => array(),
		),
		1792 => array( 'art' => 'candles',
			'eyebrow'     => 'تحلیل فنی',
			'h1'          => '',
			'cards_title' => '',
			'groups'      => array( array( 'بورس سهام تهران', array( 88, 272 ) ), array( 'رمزارزها', array( 22 ) ) ),
		),
		// Topic pages: their text (and info boxes) come from Elementor, the article grid from the matching category.
		2637 => array( 'art' => 'candles', 'eyebrow' => 'صندوق‌های سرمایه‌گذاری', 'h1' => '', 'cards_title' => '', 'groups' => array( array( 'جدیدترین مقاله‌های صندوق‌ها', array( 149 ) ) ) ),
		421  => array( 'art' => 'candles', 'eyebrow' => 'آموزش صندوق‌ها', 'h1' => '', 'cards_title' => '', 'groups' => array( array( 'جدیدترین مقاله‌های صندوق‌ها', array( 149 ) ) ) ),
		1471 => array( 'art' => 'orbit', 'eyebrow' => 'اقتصاد', 'h1' => '', 'cards_title' => '', 'groups' => array( array( 'جدیدترین مقاله‌های اقتصاد', array( 61 ) ) ) ),
		1457 => array( 'art' => 'globe', 'eyebrow' => 'فارکس', 'h1' => '', 'cards_title' => '', 'groups' => array( array( 'جدیدترین مقاله‌های فارکس', array( 46 ) ) ) ),
		1337 => array( 'art' => 'orbit', 'eyebrow' => 'روانشناسی معامله', 'h1' => '', 'cards_title' => '', 'groups' => array( array( 'جدیدترین مقاله‌های روانشناسی', array( 48, 1 ) ) ) ),
		11   => array( 'art' => 'coins', 'eyebrow' => 'ارز دیجیتال', 'h1' => '', 'cards_title' => '', 'groups' => array( array( 'جدیدترین مقاله‌های ارز دیجیتال', array( 22 ) ) ) ),
		420  => array( 'art' => 'candles', 'eyebrow' => 'تحلیل تکنیکال', 'h1' => '', 'cards_title' => '', 'groups' => array( array( 'جدیدترین مقاله‌های تحلیل تکنیکال', array( 33 ) ) ) ),
		425  => array( 'art' => 'candles', 'eyebrow' => 'بورس تهران', 'h1' => '', 'cards_title' => '', 'groups' => array( array( 'جدیدترین مقاله‌های بورس', array( 88 ) ) ) ),
	);
	return isset( $cfg[ (int) $page_id ] ) ? $cfg[ (int) $page_id ] : null;
}

/**
 * Read the widgets of an Elementor page (in document order) straight from its saved data.
 * This does not depend on rendering, so it works even though the old theme's custom widgets
 * (Ahura services boxes, colorful titles, post grids) are not available in this theme.
 */
function negaresh_widgets_data( $post_id ) {
	$raw  = get_post_meta( $post_id, '_elementor_data', true );
	$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
	$out  = array();
	$url  = function ( $v ) {
		return ( is_array( $v ) && ! empty( $v['url'] ) ) ? (string) $v['url'] : '';
	};
	$walk = function ( $els ) use ( &$walk, &$out, $url ) {
		foreach ( (array) $els as $el ) {
			if ( isset( $el['elType'], $el['widgetType'] ) && 'widget' === $el['elType'] ) {
				$s    = isset( $el['settings'] ) && is_array( $el['settings'] ) ? $el['settings'] : array();
				$type = (string) $el['widgetType'];
				$g    = function ( $k ) use ( $s ) {
					return ( isset( $s[ $k ] ) && is_string( $s[ $k ] ) ) ? trim( $s[ $k ] ) : '';
				};
				$w = array( 'type' => $type, 'title' => '', 'desc' => '', 'href' => '', 'html' => '', 'text' => '', 'len' => 0 );
				switch ( $type ) {
					case 'ahoora_services_box':
						$w['title'] = $g( 'service_title' );
						$w['desc']  = $g( 'service_description' );
						$w['href']  = $url( isset( $s['service_link'] ) ? $s['service_link'] : '' );
						break;
					case 'image-box':
					case 'icon-box':
					case 'ahura_information_box_1':
					case 'ahura_information_box_2':
					case 'ahura_information_box_3':
						$w['title'] = '' !== $g( 'title_text' ) ? $g( 'title_text' ) : ( '' !== $g( 'title' ) ? $g( 'title' ) : $g( 'box_title' ) );
						$w['desc']  = '' !== $g( 'description_text' ) ? $g( 'description_text' ) : ( '' !== $g( 'description' ) ? $g( 'description' ) : $g( 'box_description' ) );
						$w['href']  = $url( isset( $s['link'] ) ? $s['link'] : '' );
						break;
					case 'text-editor':
						$w['html'] = $g( 'editor' );
						break;
					case 'heading':
						$w['title'] = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $g( 'title' ) ) ) );
						break;
					case 'button':
						$w['title'] = $g( 'text' );
						$w['href']  = $url( isset( $s['link'] ) ? $s['link'] : '' );
						break;
				}
				$w['text'] = ( 'text-editor' === $type ) ? trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $w['html'] ) ) ) : $w['title'];
				$w['len']  = mb_strlen( $w['text'] );
				$out[]     = $w;
			}
			if ( ! empty( $el['elements'] ) ) {
				$walk( $el['elements'] );
			}
		}
	};
	$walk( $data );
	return $out;
}

/**
 * Clean a link coming from old Elementor content. Empty/placeholder links are dropped, known broken
 * internal links are pointed at their real pages, and ?p=ID links become their permalink.
 */
function negaresh_valid_href( $href ) {
	$href = trim( (string) $href );
	if ( '' === $href || '#' === $href || '//' === $href ) {
		return '';
	}
	$href = str_replace( 'http://tradingnotes.ir', 'https://tradingnotes.ir', $href );
	$home = untrailingslashit( home_url() );
	if ( 0 !== strpos( $href, $home ) ) {
		return $href; // external link
	}
	$parts = wp_parse_url( $href );
	if ( ! empty( $parts['query'] ) ) {
		parse_str( $parts['query'], $q );
		if ( ! empty( $q['p'] ) ) {
			$link = get_permalink( (int) $q['p'] );
			return $link ? $link : '';
		}
	}
	$path = isset( $parts['path'] ) ? rawurldecode( $parts['path'] ) : '';
	$key  = untrailingslashit( mb_strtolower( $path ) );
	if ( '' === $key ) {
		return ''; // a link to the bare homepage is a leftover placeholder in these pages
	}
	$map = array(
		'/forex-2'                => '/forex/',
		'/analysis'               => '/آموزش-تحلیل-تکنیکال/',
		'/blogs'                  => '/category/funds/',
		'/bourse'                 => '/bourse/',
		'/economic'               => '/اقتصاد-به-زبان-ساده/',
		'/investing'              => '/آموزش-صندوق-های-سرمایه-گذاری/',
		'/روانشناسی-معامله-گر'  => '/روانشناسی-معامله-گری/',
	);
	if ( isset( $map[ $key ] ) ) {
		return home_url( $map[ $key ] );
	}
	return $href;
}

/** Pick an icon for a hub card from its wording. */
function negaresh_icon_for_text( $t ) {
	$map = array( 'ارز دیجیتال' => 'crypto', 'بیتکوین' => 'crypto', 'بورس' => 'stock', 'اقتصاد' => 'econ', 'فارکس' => 'forex', 'تکنیکال' => 'tech', 'تحلیل' => 'tech', 'استراتژی' => 'tech', 'روان' => 'psy', 'سرمایه' => 'wallet', 'صندوق' => 'funds' );
	foreach ( $map as $k => $v ) {
		if ( false !== mb_strpos( $t, $k ) ) {
			return $v;
		}
	}
	return 'funds';
}

/** Gregorian → Jalali (returns [year, month, day]). */
function negaresh_g2j( $gy, $gm, $gd ) {
	$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$gy2   = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
	$days  = 355666 + ( 365 * $gy ) + (int) ( ( $gy2 + 3 ) / 4 ) - (int) ( ( $gy2 + 99 ) / 100 ) + (int) ( ( $gy2 + 399 ) / 400 ) + $gd + $g_d_m[ $gm - 1 ];
	$jy    = -1595 + ( 33 * (int) ( $days / 12053 ) );
	$days %= 12053;
	$jy   += 4 * (int) ( $days / 1461 );
	$days %= 1461;
	if ( $days > 365 ) {
		$jy  += (int) ( ( $days - 1 ) / 365 );
		$days = ( $days - 1 ) % 365;
	}
	if ( $days < 186 ) {
		$jm = 1 + (int) ( $days / 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + (int) ( ( $days - 186 ) / 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}
	return array( $jy, $jm, $jd );
}

function negaresh_fa_digits( $s ) {
	// Array form on purpose: the Persian digits are multi-byte, so the string form of strtr() would corrupt them.
	return strtr( (string) $s, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
}

/** Localised number with Persian digits and thousands separators. */
function negaresh_num( $n ) {
	return negaresh_fa_digits( number_format_i18n( $n ) );
}

/** Jalali date like «۲۵ آذر ۱۴۰۵» for a timestamp. Display only: schema/meta dates stay as WordPress stores them. */
function negaresh_jdate( $timestamp ) {
	$months = array( 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );
	list( $y, $m, $d ) = negaresh_g2j( (int) wp_date( 'Y', $timestamp ), (int) wp_date( 'n', $timestamp ), (int) wp_date( 'j', $timestamp ) );
	return negaresh_fa_digits( $d ) . ' ' . $months[ $m - 1 ] . ' ' . negaresh_fa_digits( $y );
}

function negaresh_post_date( $post = null, $modified = false ) {
	$post = get_post( $post );
	return negaresh_jdate( get_post_timestamp( $post, $modified ? 'modified' : 'date' ) );
}

function negaresh_jyear() {
	list( $y ) = negaresh_g2j( (int) wp_date( 'Y' ), (int) wp_date( 'n' ), (int) wp_date( 'j' ) );
	return negaresh_fa_digits( $y );
}

/** Primary category of a post (Rank Math primary if set), preferring specific market categories; skips «بلاگ» (17) and uncategorized. */
function negaresh_primary_category( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$primary = (int) get_post_meta( $post_id, 'rank_math_primary_category', true );
	if ( $primary ) {
		$term = get_term( $primary, 'category' );
		if ( $term && ! is_wp_error( $term ) ) {
			return $term;
		}
	}
	$terms = get_the_category( $post_id );
	foreach ( array( 149, 88, 22, 46, 33, 61, 48, 36, 272, 1 ) as $pref ) {
		foreach ( (array) $terms as $term ) {
			if ( (int) $term->term_id === $pref ) {
				return $term;
			}
		}
	}
	foreach ( (array) $terms as $term ) {
		if ( ! in_array( (int) $term->term_id, array( 17, (int) get_option( 'default_category' ) ), true ) ) {
			return $term;
		}
	}
	return ! empty( $terms ) ? $terms[0] : null;
}

/** Reading time in minutes (Persian ~180 wpm). */
function negaresh_reading_minutes( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$text    = wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $post_id ) ) );
	$words   = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
	return max( 1, (int) ceil( count( (array) $words ) / 180 ) );
}

/** One article card (used on home, archives, search, related). */
function negaresh_card( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$cat     = negaresh_primary_category( $post_id );
	?>
	<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="cd hv card">
		<span class="card__media">
			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'medium_large', array( 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 640px) 92vw, (max-width: 1000px) 46vw, 380px' ) ); ?>
			<?php else : ?>
				<span class="card__ph"><?php echo negaresh_icon( $cat ? negaresh_cat_icon( $cat->term_id ) : 'stock', 34 ); // phpcs:ignore ?></span>
			<?php endif; ?>
		</span>
		<span class="card__body">
			<?php if ( $cat ) : ?><span class="card__tag"><?php echo esc_html( $cat->name ); ?></span><?php endif; ?>
			<span class="card__title"><?php echo esc_html( get_the_title( $post_id ) ); ?></span>
		</span>
	</a>
	<?php
}

/** Breadcrumb: Home / Category / Title (schema comes from Rank Math). */
function negaresh_breadcrumbs() {
	$cat = is_singular( 'post' ) ? negaresh_primary_category() : null;
	echo '<nav class="crumbs" aria-label="مسیر صفحه"><a href="' . esc_url( home_url( '/' ) ) . '">خانه</a>';
	if ( $cat ) {
		echo '<span aria-hidden="true">/</span><a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	if ( is_singular() ) {
		echo '<span aria-hidden="true">/</span><span class="crumbs__cur">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_archive() ) {
		echo '<span aria-hidden="true">/</span><span class="crumbs__cur">' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span aria-hidden="true">/</span><span class="crumbs__cur">نتایج جستجو</span>';
	}
	echo '</nav>';
}

/**
 * Single posts: give every <h2> an id and collect a table of contents.
 * Existing ids are kept. Content is otherwise untouched.
 */
/**
 * The «مطالب مرتبط» block written inside many articles is a bare grid of linked images.
 * Re-present it as image cards with a title; the links (and the heading above it) are unchanged.
 */
function negaresh_rewrite_related( $content ) {
	return preg_replace_callback( '/<div class="tn-related"[^>]*>(.*?)<\/div>/is', function ( $m ) {
		if ( ! preg_match_all( '/<a\s[^>]*href="([^"]+)"[^>]*>(.*?)<\/a>/is', $m[1], $links, PREG_SET_ORDER ) ) {
			return $m[0];
		}
		$out = '<div class="tn-related">';
		foreach ( $links as $l ) {
			$href = html_entity_decode( $l[1] );
			$src  = '';
			$alt  = '';
			if ( preg_match( '/<img\s[^>]*src="([^"]+)"/i', $l[2], $s ) ) {
				$src = $s[1];
			}
			if ( preg_match( '/<img\s[^>]*alt="([^"]*)"/i', $l[2], $a ) ) {
				$alt = html_entity_decode( $a[1] );
			}
			$pid   = url_to_postid( $href );
			$title = $pid ? get_the_title( $pid ) : $alt;
			if ( $pid && has_post_thumbnail( $pid ) ) {
				$thumb = get_the_post_thumbnail_url( $pid, 'medium_large' );
				if ( $thumb ) {
					$src = $thumb;
				}
			}
			$title = $title ? $title : $alt;
			$out  .= '<a class="tn-card" href="' . esc_url( $href ) . '">' . ( $src ? '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $title ) . '" loading="lazy" decoding="async">' : '' ) . '<span class="tn-card__cap">' . esc_html( $title ) . '</span></a>';
		}
		return $out . '</div>';
	}, $content );
}

function negaresh_prepare_content( $content ) {
	$content = negaresh_rewrite_related( $content );
	// The title above the article is the page's only h1; older articles carry more of them inside the text.
	$content = preg_replace( '~<h1[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</h1>~i', '', $content );
	$content = preg_replace( array( '~<h1(?=[\s>])~i', '~</h1>~i' ), array( '<h2', '</h2>' ), $content );
	$toc     = array();
	$i   = 0;
	$content = preg_replace_callback( '/<h2([^>]*)>(.*?)<\/h2>/is', function ( $m ) use ( &$toc, &$i ) {
		$i++;
		$attrs = $m[1];
		if ( preg_match( '/\sid=["\']([^"\']+)["\']/i', $attrs, $idm ) ) {
			$id = $idm[1];
		} else {
			$id     = 'section-' . $i;
			$attrs .= ' id="' . $id . '"';
		}
		$label = trim( wp_strip_all_tags( $m[2] ) );
		if ( '' !== $label ) {
			$toc[] = array( 'id' => $id, 'label' => $label );
		}
		return '<h2' . $attrs . '>' . $m[2] . '</h2>';
	}, $content );
	return array( $content, $toc );
}

/** Menu helper with a fallback that points at the site's existing URLs. */
/** Header sign-in button: array( address, label ). Follows the site's own user panel once that is switched on. */
function negaresh_login_link() {
	if ( function_exists( 'negaresh_acc_mode' ) && 'live' === negaresh_acc_mode() ) {
		return array( negaresh_acc_url(), is_user_logged_in() ? 'پنل من' : 'ورود یا ثبت نام' );
	}
	return array( home_url( '/login' ), 'ورود یا ثبت نام' );
}

function negaresh_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav__list', 'depth' => 1, 'fallback_cb' => false ) );
		return;
	}
	$items = array(
		array( 'تحلیل تکنیکال بازارها', home_url( '/تحلیل/' ) ),
		array( 'مطالب آموزشی', home_url( '/آموزش-مالی/' ) ),
		array( 'آموزش صندوق‌ها', home_url( '/shop/' ) ),
		array( 'چتکه', 'https://www.chotqe.ir/' ),
	);
	echo '<ul class="nav__list">';
	foreach ( $items as $it ) {
		echo '<li><a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a></li>';
	}
	echo '</ul>';
}
