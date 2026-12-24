<?php
/**
 * Own user panel: sign-in, sign-up, password reset, Google sign-in and the member area at /account/.
 *
 * Modes (option negaresh_panel_mode, screen: ابزارها › پنل کاربری):
 *   off      nothing on the public site changes (default)
 *   preview  only administrators can open /account/
 *   live     everyone uses /account/; /login, /register, /panel and the shop's own account page lead to it
 *
 * functions.php loads this file inside try/catch, so an error here cannot take the site down.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NEGARESH_ACC_SLUG    = 'account';
const NEGARESH_ACC_MIN_PWD = 8;

function negaresh_acc_mode() {
	$m = get_option( 'negaresh_panel_mode', 'off' );
	return in_array( $m, array( 'preview', 'live' ), true ) ? $m : 'off';
}

function negaresh_acc_url( $args = array() ) {
	$url = home_url( '/' . NEGARESH_ACC_SLUG . '/' );
	return $args ? add_query_arg( array_map( 'rawurlencode', $args ), $url ) : $url;
}

/** Path of the current request without slashes, e.g. "account". */
function negaresh_acc_path() {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	return strtolower( trim( rawurldecode( (string) wp_parse_url( $uri, PHP_URL_PATH ) ), '/' ) );
}

/** A request value as plain text ('' when missing or not a string). */
function negaresh_acc_in( $key, $from = 'post' ) {
	$src = 'get' === $from ? $_GET : $_POST; // phpcs:ignore WordPress.Security.NonceVerification
	return ( isset( $src[ $key ] ) && is_string( $src[ $key ] ) ) ? sanitize_text_field( wp_unslash( $src[ $key ] ) ) : '';
}

/** A request value untouched except for slashes. sanitize_text_field() would eat the %D8%A7 parts of Persian addresses. */
function negaresh_acc_raw( $key, $src ) {
	return ( isset( $src[ $key ] ) && is_string( $src[ $key ] ) ) ? substr( (string) wp_unslash( $src[ $key ] ), 0, 1800 ) : '';
}

/** The «come back to this page» address. Always goes through negaresh_acc_next() before it is used. */
function negaresh_acc_next_in( $from = 'post' ) {
	return esc_url_raw( negaresh_acc_raw( 'next', 'get' === $from ? $_GET : $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * A password exactly as WordPress core treats it. Core's own forms hash the slashed value, so using the
 * same form keeps passwords valid both here and on wp-login.php.
 */
function negaresh_acc_pwd( $key ) {
	return ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ) ? $_POST[ $key ] : ''; // phpcs:ignore
}

/* ---- Protection ---------------------------------------------------------------------------- */

function negaresh_acc_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '0'; // phpcs:ignore
}

/** Counts an event; true when more than $max happened within $minutes. $max = 0 only reads the counter. */
function negaresh_acc_limit( $what, $max, $minutes = 15, $count = true ) {
	$key = 'neg_rl_' . md5( $what );
	$n   = (int) get_transient( $key );
	if ( $n >= $max ) {
		return true;
	}
	if ( $count ) {
		set_transient( $key, $n + 1, $minutes * MINUTE_IN_SECONDS );
	}
	return false;
}

/** The form must come from this site. */
function negaresh_acc_same_origin() {
	$home = wp_parse_url( home_url(), PHP_URL_HOST );
	foreach ( array( 'HTTP_ORIGIN', 'HTTP_REFERER' ) as $h ) {
		if ( ! empty( $_SERVER[ $h ] ) ) {
			return wp_parse_url( (string) wp_unslash( $_SERVER[ $h ] ), PHP_URL_HOST ) === $home; // phpcs:ignore
		}
	}
	return false;
}

/** Signed time stamp for the sign-up form: bots post at once, or replay an old form. */
function negaresh_acc_stamp() {
	$t = (string) time();
	return $t . '.' . wp_hash( 'neg-signup|' . $t );
}

function negaresh_acc_stamp_ok( $v ) {
	$p = explode( '.', $v, 2 );
	if ( 2 !== count( $p ) || ! ctype_digit( $p[0] ) || ! hash_equals( wp_hash( 'neg-signup|' . $p[0] ), $p[1] ) ) {
		return false;
	}
	$age = time() - (int) $p[0];
	return $age >= 2 && $age <= DAY_IN_SECONDS;
}

function negaresh_acc_cookie( $name, $value, $ttl ) {
	setcookie( $name, $value, array(
		'expires'  => $ttl > 0 ? time() + $ttl : 1,
		'path'     => '/',
		'secure'   => is_ssl(),
		'httponly' => true,
		'samesite' => 'Lax',
	) );
}

function negaresh_acc_go( $args = array() ) {
	wp_safe_redirect( negaresh_acc_url( $args ) );
	exit;
}

/** Where to go after sign-in: the page the visitor came from (this site only), or the panel. */
function negaresh_acc_next( $raw ) {
	return $raw ? wp_validate_redirect( $raw, negaresh_acc_url() ) : negaresh_acc_url();
}

/** Failed sign-ins slow down everywhere (this panel, wp-login.php, shop), per address and account. */
add_filter( 'authenticate', function ( $user, $login ) {
	if ( 'live' !== negaresh_acc_mode() || '' === (string) $login ) {
		return $user;
	}
	if ( negaresh_acc_limit( 'fail|' . negaresh_acc_ip() . '|' . strtolower( $login ), 6, 15, false ) || negaresh_acc_limit( 'fail|' . negaresh_acc_ip(), 40, 15, false ) ) {
		return new WP_Error( 'negaresh_locked', 'تلاش ناموفق زیاد بود. ۱۵ دقیقه‌ی دیگر دوباره امتحان کنید.' );
	}
	return $user;
}, 99, 2 );

add_action( 'wp_login_failed', function ( $login ) {
	if ( 'live' === negaresh_acc_mode() ) {
		negaresh_acc_limit( 'fail|' . negaresh_acc_ip() . '|' . strtolower( (string) $login ), 6 );
		negaresh_acc_limit( 'fail|' . negaresh_acc_ip(), 40 );
	}
} );

/* ---- Messages (only these codes can be shown from the address bar) --------------------------- */

function negaresh_acc_messages() {
	return array(
		'saved'    => array( 1, 'تغییرات ذخیره شد.' ),
		'pwd'      => array( 1, 'رمز عبور عوض شد.' ),
		'pwdlogin' => array( 1, 'رمز تازه ثبت شد. حالا با آن وارد شوید.' ),
		'sent'     => array( 1, 'اگر حسابی با این مشخصات باشد، لینک تعیین رمز به ایمیلش فرستاده شد. پوشه‌ی هرزنامه را هم ببینید.' ),
		'welcome'  => array( 1, 'حساب شما ساخته شد. خوش آمدید.' ),
		'others'   => array( 1, 'از دستگاه‌های دیگر خارج شدید.' ),
		'unsaved'  => array( 1, 'از ذخیره‌شده‌ها حذف شد.' ),
		'google'   => array( 0, 'ورود با گوگل انجام نشد. دوباره امتحان کنید یا با ایمیل وارد شوید.' ),
		'badlink'  => array( 0, 'این لینک معتبر نیست یا زمانش گذشته است. لینک تازه بگیرید.' ),
		'expired'  => array( 0, 'این صفحه قدیمی شده بود. دوباره امتحان کنید.' ),
	);
}

/* ---- Routing ------------------------------------------------------------------------------- */

add_action( 'template_redirect', function () {
	$mode = negaresh_acc_mode();
	$path = negaresh_acc_path();
	if ( 'off' === $mode ) {
		return;
	}
	if ( 'live' === $mode ) {
		if ( 'login' === $path && isset( $_GET['google_login'] ) ) { // phpcs:ignore
			negaresh_acc_google_back();
		}
		if ( in_array( $path, array( 'login', 'register', 'panel' ), true ) ) {
			negaresh_acc_go( 'register' === $path ? array( 'v' => 'register' ) : array() );
		}
		negaresh_acc_from_shop();
	}
	if ( NEGARESH_ACC_SLUG !== $path || ( 'preview' === $mode && ! current_user_can( 'manage_options' ) ) ) {
		return;
	}

	global $wp_query;
	$wp_query->is_404 = false;
	status_header( 200 );
	nocache_headers();
	defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
	do_action( 'litespeed_control_set_nocache', 'negaresh account page' );
	header( 'Referrer-Policy: same-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );

	$errors = array();
	if ( 'POST' === ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) {
		if ( ! negaresh_acc_same_origin() ) {
			negaresh_acc_go( array( 'msg' => 'expired' ) );
		}
		$errors = is_user_logged_in() ? negaresh_acc_member_post() : negaresh_acc_guest_post();
	} elseif ( ! is_user_logged_in() ) {
		$view = negaresh_acc_in( 'v', 'get' );
		if ( 'google' === $view ) {
			negaresh_acc_google_start();
		}
		if ( 'reset' === $view && isset( $_GET['key'], $_GET['login'] ) ) { // phpcs:ignore
			// Keep the secret key out of the address bar, history and referrers.
			negaresh_acc_cookie( 'neg_rp', negaresh_acc_in( 'key', 'get' ) . ':' . rawurlencode( negaresh_acc_raw( 'login', $_GET ) ), HOUR_IN_SECONDS );
			negaresh_acc_go( array( 'v' => 'reset' ) );
		}
	}

	add_filter( 'pre_get_document_title', 'negaresh_acc_title', 9999 );
	add_filter( 'rank_math/frontend/title', 'negaresh_acc_title', 9999 );
	add_filter( 'rank_math/frontend/canonical', '__return_empty_string', 9999 );
	add_filter( 'rank_math/frontend/robots', function () {
		return array( 'index' => 'noindex', 'follow' => 'nofollow' );
	}, 9999 );
	add_filter( 'wp_robots', 'wp_robots_no_robots' );
	add_filter( 'body_class', function ( $c ) {
		return array_merge( array_diff( $c, array( 'error404' ) ), array( 'acc-page' ) );
	} );
	add_action( 'wp_enqueue_scripts', function () {
		foreach ( array( 'css', 'js' ) as $t ) {
			$file = '/assets/account.' . $t;
			$ver  = (string) filemtime( get_template_directory() . $file );
			if ( 'css' === $t ) {
				wp_enqueue_style( 'negaresh-account', get_template_directory_uri() . $file, array( 'negaresh-style' ), $ver );
			} else {
				wp_enqueue_script( 'negaresh-account', get_template_directory_uri() . $file, array(), $ver, true );
			}
		}
	}, 20 );

	$negaresh_errors = $errors;
	require get_template_directory() . '/templates/account.php';
	exit;
}, 0 );

/** The shop's «my account» page: its front leads here, its inner pages (one order, addresses, new password) keep working. */
function negaresh_acc_from_shop() {
	if ( ! function_exists( 'is_account_page' ) || ! is_account_page() || 'GET' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : 'GET' ) ) {
		return;
	}
	if ( is_user_logged_in() ) {
		if ( ! is_wc_endpoint_url() ) {
			negaresh_acc_go();
		}
	} elseif ( ! is_wc_endpoint_url( 'lost-password' ) && ! is_wc_endpoint_url( 'customer-logout' ) ) {
		negaresh_acc_go( is_wc_endpoint_url() ? array( 'next' => home_url( esc_url_raw( wp_unslash( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '/' ) ) ) ) : array() );
	}
}

// On those inner pages the shop's own menu shrinks to the two entries our panel does not have.
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	return 'live' === negaresh_acc_mode() ? array( 'dashboard' => 'بازگشت به پنل من', 'edit-address' => 'نشانی' ) : $items;
}, 99 );

add_action( 'wp_enqueue_scripts', function () {
	if ( 'live' === negaresh_acc_mode() && function_exists( 'is_account_page' ) && is_account_page() ) {
		wp_add_inline_style( 'negaresh-style', '.woocommerce-account .woocommerce-MyAccount-navigation,.woocommerce-account .woocommerce-MyAccount-content{float:none;width:100%}.woocommerce-account .prose .woocommerce-MyAccount-navigation ul{display:flex;flex-direction:row;flex-wrap:wrap;justify-content:center;gap:10px;margin:0 0 32px;padding:0;list-style:none}.woocommerce-MyAccount-navigation li{margin:0;padding:0}.woocommerce-MyAccount-navigation li::before{content:none}.woocommerce-MyAccount-navigation li a{display:inline-flex;align-items:center;min-height:46px;padding:0 22px;border-radius:99px;background:var(--blue-soft);color:var(--blue-d);font-size:15px;font-weight:600;text-decoration:none}.woocommerce-MyAccount-navigation li a:hover{background:var(--blue-soft-h)}.woocommerce-MyAccount-content .button{margin:4px}.woocommerce-account .woocommerce-MyAccount-content table{display:table;width:100%}' );
	}
}, 20 );

/* ---- WordPress's own sign-in links -------------------------------------------------------------- */

// wp-login.php stays as the administrator's own door (and the way back in if this panel is ever switched off).
add_filter( 'login_url', function ( $url, $redirect ) {
	if ( 'live' !== negaresh_acc_mode() || is_admin() || false !== strpos( (string) $redirect, 'wp-admin' ) ) {
		return $url;
	}
	return negaresh_acc_url( $redirect ? array( 'next' => $redirect ) : array() );
}, 20, 2 );

add_filter( 'lostpassword_url', function ( $url ) {
	return 'live' === negaresh_acc_mode() ? negaresh_acc_url( array( 'v' => 'forgot' ) ) : $url;
}, 20 );

// WordPress's bare sign-up form has no protection against bots; ours has.
add_action( 'login_form_register', function () {
	if ( 'live' === negaresh_acc_mode() ) {
		negaresh_acc_go( array( 'v' => 'register' ) );
	}
} );

// Members have no business in the dashboard.
add_filter( 'show_admin_bar', function ( $show ) {
	return ( 'live' === negaresh_acc_mode() && ! current_user_can( 'edit_posts' ) ) ? false : $show;
}, 20 );

add_action( 'admin_init', function () {
	$file = isset( $_SERVER['SCRIPT_NAME'] ) ? basename( (string) $_SERVER['SCRIPT_NAME'] ) : ''; // phpcs:ignore
	if ( 'live' === negaresh_acc_mode() && is_user_logged_in() && ! current_user_can( 'edit_posts' ) && ! wp_doing_ajax() && ! in_array( $file, array( 'admin-ajax.php', 'admin-post.php', 'async-upload.php' ), true ) ) {
		negaresh_acc_go();
	}
} );

function negaresh_acc_title() {
	return ( is_user_logged_in() ? 'حساب من' : 'ورود و ثبت‌نام' ) . ' - نگرش معامله‌گر';
}

/* ---- Guests: sign in, sign up, reset ---------------------------------------------------------- */

function negaresh_acc_sign_in( WP_User $user, $remember, $next ) {
	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, $remember, is_ssl() );
	do_action( 'wp_login', $user->user_login, $user );
	wp_safe_redirect( $next );
	exit;
}

/** Returns error texts; on success it redirects. */
function negaresh_acc_guest_post() {
	$do   = negaresh_acc_in( 'do' );
	$next = negaresh_acc_next( negaresh_acc_next_in() );

	if ( 'login' === $do ) {
		$login = negaresh_acc_in( 'log' );
		$pass  = negaresh_acc_pwd( 'pwd' );
		if ( '' === $login || '' === $pass ) {
			return array( 'ایمیل و رمز عبور را وارد کنید.' );
		}
		$user = wp_signon( array( 'user_login' => $login, 'user_password' => $pass, 'remember' => '' !== negaresh_acc_in( 'remember' ) ), is_ssl() );
		if ( is_wp_error( $user ) ) {
			// One answer for a wrong name and a wrong password, so accounts cannot be guessed here.
			return array( 'negaresh_locked' === $user->get_error_code() ? $user->get_error_message() : 'ایمیل یا رمز عبور درست نیست.' );
		}
		wp_safe_redirect( $next );
		exit;
	}

	if ( 'register' === $do ) {
		if ( '' !== negaresh_acc_in( 'website' ) || ! negaresh_acc_stamp_ok( negaresh_acc_in( 'st' ) ) ) {
			return array( 'فرم کامل ارسال نشد. یک بار دیگر دکمه را بزنید.' );
		}
		$email = sanitize_email( negaresh_acc_in( 'email' ) );
		$pass  = negaresh_acc_pwd( 'pwd' );
		$name  = negaresh_acc_clean_name( negaresh_acc_in( 'name' ) );
		if ( ! is_email( $email ) ) {
			return array( 'ایمیل درست نیست. نمونه‌ی درست: name@gmail.com' );
		}
		if ( mb_strlen( $pass ) < NEGARESH_ACC_MIN_PWD ) {
			return array( 'رمز عبور باید دست‌کم ۸ نویسه باشد.' );
		}
		if ( null === $name ) {
			return array( 'این نام قابل استفاده نیست. نام دیگری بنویسید.' );
		}
		if ( negaresh_acc_limit( 'signup|' . negaresh_acc_ip(), 8, 60 ) ) {
			return array( 'تعداد ثبت‌نام از این اینترنت زیاد بود. یک ساعت دیگر دوباره امتحان کنید.' );
		}
		if ( email_exists( $email ) ) {
			return array( 'با این ایمیل قبلاً حساب ساخته شده است. وارد شوید یا رمز را بازیابی کنید.' );
		}
		$user = negaresh_acc_create( $email, $pass, $name, '0' );
		if ( ! $user ) {
			return array( 'حساب ساخته نشد. چند دقیقه‌ی دیگر دوباره امتحان کنید.' );
		}
		negaresh_acc_sign_in( $user, true, negaresh_acc_next_in() ? $next : negaresh_acc_url( array( 'msg' => 'welcome' ) ) );
	}

	if ( 'forgot' === $do ) {
		$login = negaresh_acc_in( 'log' );
		if ( '' === $login ) {
			return array( 'ایمیل حسابتان را وارد کنید.' );
		}
		if ( ! negaresh_acc_limit( 'forgot|' . negaresh_acc_ip(), 6, 60 ) ) {
			$user = is_email( $login ) ? get_user_by( 'email', $login ) : get_user_by( 'login', $login );
			if ( $user && ! negaresh_acc_limit( 'forgot|' . $user->ID, 3, 60 ) ) {
				negaresh_acc_send_reset( $user );
			}
		}
		negaresh_acc_go( array( 'v' => 'forgot', 'msg' => 'sent' ) );
	}

	if ( 'reset' === $do ) {
		$user = negaresh_acc_reset_user();
		if ( ! $user ) {
			negaresh_acc_cookie( 'neg_rp', '', 0 );
			negaresh_acc_go( array( 'v' => 'forgot', 'msg' => 'badlink' ) );
		}
		$pass = negaresh_acc_pwd( 'pwd' );
		if ( mb_strlen( $pass ) < NEGARESH_ACC_MIN_PWD ) {
			return array( 'رمز عبور باید دست‌کم ۸ نویسه باشد.' );
		}
		reset_password( $user, $pass );
		update_user_meta( $user->ID, 'negaresh_email_ok', '1' ); // the link reached this mailbox
		WP_Session_Tokens::get_instance( $user->ID )->destroy_all();
		negaresh_acc_cookie( 'neg_rp', '', 0 );
		negaresh_acc_go( array( 'msg' => 'pwdlogin' ) );
	}

	return array( 'درخواست نامعتبر بود.' );
}

/** Trimmed display name; null when it is the name of someone who writes for the site. */
function negaresh_acc_clean_name( $name ) {
	$name = trim( mb_substr( preg_replace( '/\s+/u', ' ', (string) $name ), 0, 50 ) );
	if ( '' === $name ) {
		return '';
	}
	$key = mb_strtolower( str_replace( array( ' ', "\xE2\x80\x8C" ), '', $name ) );
	foreach ( get_users( array( 'capability' => 'edit_posts', 'exclude' => array( get_current_user_id() ), 'fields' => array( 'display_name' ) ) ) as $u ) {
		if ( mb_strtolower( str_replace( array( ' ', "\xE2\x80\x8C" ), '', $u->display_name ) ) === $key ) {
			return null;
		}
	}
	return $name;
}

/** New member. The role is fixed on purpose: it never follows the site's «default role» setting. */
function negaresh_acc_create( $email, $pass, $name, $email_ok ) {
	do {
		$login = 'tn' . wp_rand( 100000, 99999999 );
	} while ( username_exists( $login ) );
	$id = wp_insert_user( array(
		'user_login'   => $login,
		'user_email'   => wp_slash( $email ),
		'user_pass'    => $pass,
		'display_name' => wp_slash( '' !== $name ? $name : 'کاربر نگرش' ),
		'nickname'     => wp_slash( '' !== $name ? $name : 'کاربر نگرش' ),
		'role'         => 'subscriber',
	) );
	if ( is_wp_error( $id ) ) {
		return null;
	}
	update_user_meta( $id, 'negaresh_email_ok', $email_ok );
	if ( '' !== $name ) {
		update_user_meta( $id, 'negaresh_named', '1' );
	}
	return get_user_by( 'id', $id );
}

/** Persian reset e-mail whose link opens our own page. */
function negaresh_acc_send_reset( WP_User $user ) {
	$title = function () {
		return 'تعیین رمز تازه در نگرش معامله‌گر';
	};
	$body = function ( $message, $key, $user_login ) {
		$link = add_query_arg( array( 'v' => 'reset', 'key' => rawurlencode( $key ), 'login' => rawurlencode( $user_login ) ), negaresh_acc_url() );
		return "سلام،\n\nبرای حساب شما در نگرش معامله‌گر درخواست رمز تازه ثبت شد.\nبرای تعیین رمز، این لینک را باز کنید:\n\n" . $link . "\n\nلینک تا یک روز کار می‌کند. اگر شما درخواست نداده‌اید، این ایمیل را نادیده بگیرید؛ رمزتان عوض نمی‌شود.\n\nنگرش معامله‌گر\n" . home_url( '/' );
	};
	add_filter( 'retrieve_password_title', $title, 9999 );
	add_filter( 'retrieve_password_message', $body, 9999, 3 );
	$sent = retrieve_password( $user->user_login );
	remove_filter( 'retrieve_password_title', $title, 9999 );
	remove_filter( 'retrieve_password_message', $body, 9999 );
	return true === $sent;
}

/** The user of the reset link held in the cookie, if the link is still valid. */
function negaresh_acc_reset_user() {
	$raw = negaresh_acc_raw( 'neg_rp', $_COOKIE );
	if ( false === strpos( $raw, ':' ) ) {
		return null;
	}
	list( $key, $login ) = explode( ':', $raw, 2 );
	$user = check_password_reset_key( $key, rawurldecode( $login ) );
	return $user instanceof WP_User ? $user : null;
}

/* ---- Google ---------------------------------------------------------------------------------- */

/** Own copy first; until it exists, the values already saved by the old panel plugin. */
function negaresh_acc_google() {
	$g = get_option( 'negaresh_google', array() );
	if ( empty( $g['id'] ) || empty( $g['secret'] ) ) {
		$g = array( 'id' => (string) get_option( 'login_with_google_client_id', '' ), 'secret' => (string) get_option( 'login_with_google_client_secret', '' ) );
	}
	return ( '' !== $g['id'] && '' !== $g['secret'] ) ? $g : null;
}

/** Same address that is already registered in the Google console, so nothing has to change there. */
function negaresh_acc_google_redirect() {
	return home_url( '/login?google_login=1' );
}

function negaresh_acc_google_start() {
	$g = negaresh_acc_google();
	if ( ! $g || 'live' !== negaresh_acc_mode() ) {
		negaresh_acc_go( array( 'msg' => 'google' ) );
	}
	$state = wp_generate_password( 40, false );
	$nonce = wp_generate_password( 40, false );
	negaresh_acc_cookie( 'neg_g', $state . '.' . $nonce . '.' . rawurlencode( negaresh_acc_next_in( 'get' ) ), 10 * MINUTE_IN_SECONDS );
	wp_redirect( 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query( array( // phpcs:ignore WordPress.Security.SafeRedirect
		'client_id'     => $g['id'],
		'redirect_uri'  => negaresh_acc_google_redirect(),
		'response_type' => 'code',
		'scope'         => 'openid email profile',
		'state'         => $state,
		'nonce'         => $nonce,
		'prompt'        => 'select_account',
	) ) );
	exit;
}

function negaresh_acc_google_back() {
	$c = explode( '.', negaresh_acc_raw( 'neg_g', $_COOKIE ), 3 );
	negaresh_acc_cookie( 'neg_g', '', 0 );
	$claims = ( 3 === count( $c ) && 40 === strlen( $c[0] ) && hash_equals( $c[0], negaresh_acc_in( 'state', 'get' ) ) ) ? negaresh_acc_google_claims( negaresh_acc_raw( 'code', $_GET ), $c[1] ) : null; // phpcs:ignore
	if ( ! $claims ) {
		negaresh_acc_go( array( 'msg' => 'google' ) );
	}

	$sub   = $claims['sub'];
	$email = $claims['email'];
	$found = get_users( array( 'meta_key' => 'negaresh_google_sub', 'meta_value' => $sub, 'number' => 1 ) ); // phpcs:ignore
	$user  = $found ? $found[0] : get_user_by( 'email', $email );
	if ( ! $user ) {
		$user = negaresh_acc_create( $email, wp_generate_password( 40 ), (string) negaresh_acc_clean_name( $claims['name'] ), '1' );
	} elseif ( ! $found && '0' === get_user_meta( $user->ID, 'negaresh_email_ok', true ) ) {
		// Someone signed up with this address but never proved it is theirs. Google just proved who the
		// owner is, so the earlier password and sessions stop working.
		wp_set_password( wp_generate_password( 40 ), $user->ID );
		WP_Session_Tokens::get_instance( $user->ID )->destroy_all();
		update_user_meta( $user->ID, 'negaresh_email_ok', '1' );
		$user = get_user_by( 'id', $user->ID );
	}
	if ( ! $user ) {
		negaresh_acc_go( array( 'msg' => 'google' ) );
	}
	update_user_meta( $user->ID, 'negaresh_google_sub', $sub );
	negaresh_acc_sign_in( $user, true, negaresh_acc_next( rawurldecode( $c[2] ) ) );
}

/**
 * Trades the code for the ID token over a direct TLS call to Google and checks its claims.
 * Returns array( sub, email, name ) or null.
 */
function negaresh_acc_google_claims( $code, $nonce ) {
	$g = negaresh_acc_google();
	if ( ! $g || '' === $code ) {
		return null;
	}
	$res = wp_remote_post( 'https://oauth2.googleapis.com/token', array(
		'timeout' => 15,
		'body'    => array(
			'code'          => $code,
			'client_id'     => $g['id'],
			'client_secret' => $g['secret'],
			'redirect_uri'  => negaresh_acc_google_redirect(),
			'grant_type'    => 'authorization_code',
		),
	) );
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		return null;
	}
	$body  = json_decode( wp_remote_retrieve_body( $res ), true );
	$parts = explode( '.', isset( $body['id_token'] ) && is_string( $body['id_token'] ) ? $body['id_token'] : '' );
	if ( 3 !== count( $parts ) ) {
		return null;
	}
	$c = json_decode( (string) base64_decode( strtr( $parts[1], '-_', '+/' ) ), true ); // phpcs:ignore
	$ok = is_array( $c )
		&& isset( $c['aud'], $c['iss'], $c['exp'], $c['nonce'], $c['sub'], $c['email'], $c['email_verified'] )
		&& $c['aud'] === $g['id']
		&& in_array( $c['iss'], array( 'https://accounts.google.com', 'accounts.google.com' ), true )
		&& (int) $c['exp'] > time()
		&& hash_equals( $nonce, (string) $c['nonce'] )
		&& in_array( $c['email_verified'], array( true, 'true' ), true )
		&& is_email( $c['email'] );
	return $ok ? array( 'sub' => sanitize_text_field( (string) $c['sub'] ), 'email' => sanitize_email( $c['email'] ), 'name' => isset( $c['name'] ) ? sanitize_text_field( (string) $c['name'] ) : '' ) : null;
}

/* ---- Members ----------------------------------------------------------------------------------- */

/** Topics a member can follow: category id => label. */
function negaresh_acc_topics() {
	return array( 88 => 'بورس', 149 => 'صندوق‌ها', 22 => 'ارز دیجیتال', 46 => 'فارکس', 33 => 'تحلیل تکنیکال', 61 => 'اقتصاد', 48 => 'روانشناسی معامله' );
}

function negaresh_acc_user_topics( $uid ) {
	return array_values( array_intersect( array_keys( negaresh_acc_topics() ), array_map( 'intval', (array) get_user_meta( $uid, 'negaresh_topics', true ) ) ) );
}

function negaresh_acc_saved( $uid ) {
	return array_values( array_unique( array_filter( array_map( 'intval', (array) get_user_meta( $uid, 'negaresh_saved', true ) ) ) ) );
}

/** Returns error texts; on success it redirects. */
function negaresh_acc_member_post() {
	$uid  = get_current_user_id();
	$user = wp_get_current_user();
	$do   = negaresh_acc_in( 'do' );
	if ( ! wp_verify_nonce( negaresh_acc_in( '_n' ), 'negaresh_acc_' . $do ) ) {
		negaresh_acc_go( array( 'msg' => 'expired' ) );
	}

	if ( 'name' === $do || 'profile' === $do ) {
		$name = negaresh_acc_clean_name( negaresh_acc_in( 'name' ) );
		if ( '' === $name || null === $name ) {
			return array( null === $name ? 'این نام قابل استفاده نیست. نام دیگری بنویسید.' : 'نام را وارد کنید.' );
		}
		$r = wp_update_user( array( 'ID' => $uid, 'display_name' => wp_slash( $name ), 'nickname' => wp_slash( $name ) ) );
		if ( is_wp_error( $r ) ) {
			return array( 'ذخیره نشد. دوباره امتحان کنید.' );
		}
		update_user_meta( $uid, 'negaresh_named', '1' );
		if ( 'profile' === $do ) {
			$in = isset( $_POST['topics'] ) && is_array( $_POST['topics'] ) ? array_map( 'intval', $_POST['topics'] ) : array(); // phpcs:ignore
			update_user_meta( $uid, 'negaresh_topics', array_values( array_intersect( array_keys( negaresh_acc_topics() ), $in ) ) );
		}
		negaresh_acc_go( 'profile' === $do ? array( 'tab' => 'profile', 'msg' => 'saved' ) : array( 'msg' => 'saved' ) );
	}

	if ( 'password' === $do ) {
		if ( negaresh_acc_limit( 'pwd|' . $uid, 6 ) ) {
			return array( 'تلاش زیاد بود. ۱۵ دقیقه‌ی دیگر دوباره امتحان کنید.' );
		}
		if ( ! wp_check_password( negaresh_acc_pwd( 'cur' ), $user->user_pass, $uid ) ) {
			return array( 'رمز فعلی درست نیست.' );
		}
		if ( mb_strlen( negaresh_acc_pwd( 'pwd' ) ) < NEGARESH_ACC_MIN_PWD ) {
			return array( 'رمز تازه باید دست‌کم ۸ نویسه باشد.' );
		}
		$r = wp_update_user( array( 'ID' => $uid, 'user_pass' => negaresh_acc_pwd( 'pwd' ) ) ); // keeps this device signed in, signs the others out
		if ( is_wp_error( $r ) ) {
			return array( 'رمز عوض نشد. دوباره امتحان کنید.' );
		}
		negaresh_acc_go( array( 'tab' => 'profile', 'msg' => 'pwd' ) );
	}

	if ( 'sendreset' === $do ) {
		if ( ! negaresh_acc_limit( 'forgot|' . $uid, 3, 60 ) ) {
			negaresh_acc_send_reset( $user );
		}
		negaresh_acc_go( array( 'tab' => 'profile', 'msg' => 'sent' ) );
	}

	if ( 'others' === $do ) {
		WP_Session_Tokens::get_instance( $uid )->destroy_others( wp_get_session_token() );
		negaresh_acc_go( array( 'tab' => 'profile', 'msg' => 'others' ) );
	}

	if ( 'unsave' === $do ) {
		update_user_meta( $uid, 'negaresh_saved', array_values( array_diff( negaresh_acc_saved( $uid ), array( (int) negaresh_acc_in( 'id' ) ) ) ) );
		negaresh_acc_go( array( 'tab' => 'saved', 'msg' => 'unsaved' ) );
	}

	return array( 'درخواست نامعتبر بود.' );
}

/** «ذخیره‌ی مقاله» button under an article's title (called from single.php). */
function negaresh_acc_save_button( $post_id ) {
	if ( 'live' !== negaresh_acc_mode() ) {
		return;
	}
	$icon = negaresh_acc_icon( 'saved', 18 );
	if ( ! is_user_logged_in() ) {
		echo '<a class="meta-pill save-btn" rel="nofollow" href="' . esc_url( negaresh_acc_url( array( 'next' => get_permalink( $post_id ) ) ) ) . '">' . $icon . 'ذخیره برای بعد</a>'; // phpcs:ignore
		return;
	}
	$on = in_array( (int) $post_id, negaresh_acc_saved( get_current_user_id() ), true );
	echo '<button type="button" class="meta-pill save-btn" aria-pressed="' . ( $on ? 'true' : 'false' ) . '" data-id="' . (int) $post_id . '" data-n="' . esc_attr( wp_create_nonce( 'negaresh_save' ) ) . '" data-url="' . esc_url( admin_url( 'admin-ajax.php' ) ) . '">' . $icon . '<span>' . ( $on ? 'ذخیره شد' : 'ذخیره برای بعد' ) . '</span></button>'; // phpcs:ignore
}

add_action( 'wp_enqueue_scripts', function () {
	if ( 'live' === negaresh_acc_mode() && is_singular( 'post' ) ) {
		$file = '/assets/account-read.js';
		wp_enqueue_script( 'negaresh-read', get_template_directory_uri() . $file, array(), (string) filemtime( get_template_directory() . $file ), true );
		wp_add_inline_style( 'negaresh-style', '.save-btn{position:relative;border-color:transparent;background:var(--blue-soft);color:var(--blue-d);font:inherit;font-weight:600;cursor:pointer;transition:background .2s}.save-btn::after{content:"";position:absolute;inset:-6px 0}.save-btn svg{color:inherit}.save-btn:hover{background:var(--blue-soft-h)}.save-btn[aria-pressed=true] svg{fill:currentColor}.save-btn[aria-busy=true]{opacity:.6}' );
	}
}, 20 );

add_action( 'wp_ajax_negaresh_save', function () {
	check_ajax_referer( 'negaresh_save', 'n' );
	$id = (int) negaresh_acc_in( 'id' );
	if ( 'post' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
		wp_send_json_error( null, 400 );
	}
	$uid   = get_current_user_id();
	$saved = negaresh_acc_saved( $uid );
	$on    = ! in_array( $id, $saved, true );
	$saved = $on ? array_slice( array_merge( array( $id ), $saved ), 0, 300 ) : array_values( array_diff( $saved, array( $id ) ) );
	update_user_meta( $uid, 'negaresh_saved', $saved );
	wp_send_json_success( array( 'on' => $on ) );
} );

/** Today's term from the glossary page: array( id, term, english, definition ) or null. */
function negaresh_acc_word() {
	$all = get_transient( 'negaresh_words' );
	if ( ! is_array( $all ) ) {
		$all  = array();
		$page = get_page_by_path( 'اصطلاحات-بورس' );
		if ( $page && preg_match_all( '~<div class="tng-i" id="([^"]+)"[^>]*><dt><dfn>(.*?)</dfn>\s*<span[^>]*>(.*?)</span></dt><dd>(.*?)(?:<a |</dd>)~s', $page->post_content, $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $w ) {
				$all[] = array( $w[1], wp_strip_all_tags( $w[2] ), wp_strip_all_tags( $w[3] ), trim( wp_strip_all_tags( $w[4] ) ) );
			}
		}
		set_transient( 'negaresh_words', $all, DAY_IN_SECONDS );
	}
	return $all ? $all[ ( (int) wp_date( 'z' ) * 37 + (int) wp_date( 'Y' ) ) % count( $all ) ] : null;
}

/** Paid shop orders, courses bought and files to download. Empty when WooCommerce is off. */
function negaresh_acc_shop( $uid ) {
	$out = array( 'orders' => array(), 'courses' => array(), 'files' => array() );
	if ( ! function_exists( 'wc_get_orders' ) ) {
		return $out;
	}
	$out['orders'] = wc_get_orders( array(
		'customer_id' => $uid,
		'type'        => 'shop_order',
		'status'      => array_values( array_diff( array_keys( wc_get_order_statuses() ), array( 'wc-checkout-draft' ) ) ),
		'limit'       => 30,
		'orderby'     => 'date',
		'order'       => 'DESC',
	) );
	foreach ( $out['orders'] as $o ) {
		if ( ! $o->is_paid() ) {
			continue;
		}
		foreach ( $o->get_items() as $item ) {
			$p = $item->get_product();
			if ( $p ) {
				$out['courses'][ $p->get_id() ] = array( 'name' => $item->get_name(), 'url' => $p->get_permalink(), 'date' => $o->get_date_created() );
			}
		}
	}
	$out['files'] = wc_get_customer_available_downloads( $uid );
	return $out;
}

/* ---- Icons (24x24, stroke) ---------------------------------------------------------------------- */

function negaresh_acc_icon( $key, $size = 21 ) {
	$i = array(
		'home'     => 'M4 4h7v7H4zM13 4h7v4h-7zM13 12h7v8h-7zM4 15h7v5H4z',
		'saved'    => 'M6 4h12v17l-6-4-6 4z',
		'courses'  => 'M2 9l10-5 10 5-10 5zM6 11v5c3 3 9 3 12 0v-5M22 9v6',
		'comments' => 'M4 5h16v11H9l-5 4zM8 9h8M8 12h5',
		'profile'  => 'M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4 21c0-4 4-6 8-6s8 2 8 6',
		'days'     => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4M9 15l2 2 4-4',
		'orders'   => 'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6',
		'file'     => 'M12 4v11M7 11l5 5 5-5M5 20h14',
		'out'      => 'M14 4H5v16h9M10 12h11M17 8l4 4-4 4',
		'send'     => 'M21 4 3 11l6 2 2 6 3-4 5 3zM9 13l8-6',
		'help'     => 'M4 13a8 8 0 0 1 16 0M4 13h3v6H4zM17 13h3v6h-3zM18.500 19c0 2-2.500 2.500-5 2.500',
		'star'     => 'M12 3l2.700 5.700 6.300.8-4.600 4.300 1.200 6.200L12 17l-5.600 3 1.200-6.200L3 9.500l6.300-.8z',
		'eye'      => 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z',
		'x'        => 'M6 6l12 12M18 6 6 18',
		'book'     => 'M12 6c-2-2-5-2-9-2v14c4 0 7 0 9 2 2-2 5-2 9-2V4c-4 0-7 0-9 2zM12 6v14',
	);
	$d = isset( $i[ $key ] ) ? $i[ $key ] : $i['home'];
	return '<svg aria-hidden="true" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' . $d . '"/></svg>';
}

/* ---- Settings screen: ابزارها › پنل کاربری ------------------------------------------------------- */

add_action( 'admin_menu', function () {
	add_management_page( 'پنل کاربری', 'پنل کاربری', 'manage_options', 'negaresh-panel', 'negaresh_acc_admin' );
} );

function negaresh_acc_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['negaresh_panel'] ) && check_admin_referer( 'negaresh_panel' ) ) {
		$mode = negaresh_acc_in( 'mode' );
		update_option( 'negaresh_panel_mode', in_array( $mode, array( 'off', 'preview', 'live' ), true ) ? $mode : 'off' );
		$own = get_option( 'negaresh_google', array() );
		$g   = negaresh_acc_google();
		$gid = negaresh_acc_in( 'gid' );
		$gse = negaresh_acc_in( 'gse' );
		if ( '' !== $gid && '' !== $gse ) {
			update_option( 'negaresh_google', array( 'id' => $gid, 'secret' => $gse ), false );
		} elseif ( $g && empty( $own['id'] ) ) { // own copy, so removing the old plugin does not break Google sign-in
			update_option( 'negaresh_google', $g, false );
		}
		echo '<div class="notice notice-success"><p>ذخیره شد.</p></div>';
	}
	$own  = get_option( 'negaresh_google', array() );
	$mode = negaresh_acc_mode();
	echo '<div class="wrap"><h1>پنل کاربری نگرش</h1><form method="post">';
	wp_nonce_field( 'negaresh_panel' );
	foreach ( array( 'off' => 'خاموش (سایت مثل قبل کار می‌کند)', 'preview' => 'پیش‌نمایش (فقط مدیر سایت می‌بیند)', 'live' => 'روشن برای همه' ) as $k => $label ) {
		echo '<p><label><input type="radio" name="mode" value="' . esc_attr( $k ) . '"' . checked( $mode, $k, false ) . '> ' . esc_html( $label ) . '</label></p>';
	}
	echo '<p>ورود با گوگل: <b>' . ( ! empty( $own['id'] ) ? 'آماده؛ به افزونه‌ی قبلی وابسته نیست' : ( negaresh_acc_google() ? 'تنظیمش پیدا شد؛ با ذخیره‌ی همین فرم کپی می‌شود' : 'تنظیم نشده' ) ) . '</b></p>';
	echo '<details><summary>وارد کردن دستی تنظیم گوگل</summary><p><label>Client ID<br><input class="regular-text" dir="ltr" name="gid" autocomplete="off"></label></p><p><label>Client Secret<br><input class="regular-text" dir="ltr" type="password" name="gse" autocomplete="new-password"></label></p></details>';
	echo '<p><button class="button button-primary" name="negaresh_panel" value="1">ذخیره</button> <a class="button" href="' . esc_url( negaresh_acc_url() ) . '" target="_blank" rel="noopener">دیدن پنل</a></p></form></div>';
}
