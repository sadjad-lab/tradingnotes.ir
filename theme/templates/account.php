<?php
/**
 * /account/ page: sign-in screen for guests, member area for signed-in visitors.
 * Loaded by inc/account.php, which has already handled the request and set $negaresh_errors.
 */
if ( ! defined( 'ABSPATH' ) || ! function_exists( 'negaresh_acc_url' ) ) {
	exit;
}
$errors = isset( $negaresh_errors ) ? (array) $negaresh_errors : array();
$msgs   = negaresh_acc_messages();
$code   = negaresh_acc_in( 'msg', 'get' );
$notice = function () use ( $errors, $msgs, $code ) {
	if ( $errors ) {
		echo '<div class="msg msg--bad" role="alert">' . esc_html( implode( ' ', $errors ) ) . '</div>';
	} elseif ( isset( $msgs[ $code ] ) ) {
		echo '<div class="msg ' . ( $msgs[ $code ][0] ? 'msg--ok" role="status"' : 'msg--bad" role="alert"' ) . '>' . esc_html( $msgs[ $code ][1] ) . '</div>';
	}
};
$pwd = function ( $id, $name, $label, $auto, $hint = '' ) {
	echo '<label class="fld-t" for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label><span class="inp-w fld"><input class="inp" dir="ltr" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" type="password" autocomplete="' . esc_attr( $auto ) . '" required' . ( 'new-password' === $auto ? ' minlength="' . (int) NEGARESH_ACC_MIN_PWD . '"' : '' ) . '><button type="button" class="eye" aria-pressed="false" aria-label="نمایش رمز">' . negaresh_acc_icon( 'eye' ) . '</button>' . ( $hint ? '<small>' . esc_html( $hint ) . '</small>' : '' ) . '</span>'; // phpcs:ignore
};
get_header();

/* ============================== Guests ============================== */
if ( ! is_user_logged_in() || ( 'preview' === negaresh_acc_mode() && isset( $_GET['guest'] ) ) ) : // phpcs:ignore
	$view = negaresh_acc_in( 'v', 'get' );
	$view = in_array( $view, array( 'register', 'forgot', 'reset' ), true ) ? $view : 'login';
	if ( 'reset' === $view && ! negaresh_acc_reset_user() ) {
		$view   = 'forgot';
		$errors = array( $msgs['badlink'][1] );
		$notice = function () use ( $errors ) {
			echo '<div class="msg msg--bad" role="alert">' . esc_html( $errors[0] ) . '</div>';
		};
	}
	$next = negaresh_acc_next_in( 'get' );
	$link = function ( $v ) use ( $next ) {
		return esc_url( negaresh_acc_url( array_filter( array( 'v' => $v, 'next' => $next ) ) ) );
	};
	$head = array(
		'login'    => array( 'خوش برگشتید', '' ),
		'register' => array( 'حساب رایگان بسازید', '' ),
		'forgot'   => array( 'رمز را فراموش کردید؟', 'ایمیل حسابتان را بنویسید تا لینک تعیین رمز را بفرستیم.' ),
		'reset'    => array( 'یک رمز تازه', 'یک رمز تازه برای حسابتان انتخاب کنید.' ),
	);
	?>
	<main id="content" class="auth">
		<div class="glow" aria-hidden="true"></div>
		<section class="cd auth__card">
			<span class="icon-tile icon-tile--lg auth__icon"><?php echo negaresh_acc_icon( 'profile', 28 ); // phpcs:ignore ?></span>
			<h1><?php echo esc_html( $head[ $view ][0] ); ?></h1>
			<?php if ( $head[ $view ][1] ) : ?><p class="auth__lead"><?php echo esc_html( $head[ $view ][1] ); ?></p><?php endif; ?>
			<?php if ( in_array( $view, array( 'login', 'register' ), true ) ) : ?>
				<nav class="seg" aria-label="ورود یا ثبت‌نام">
					<a href="<?php echo $link( 'login' ); // phpcs:ignore ?>"<?php echo 'login' === $view ? ' aria-current="page"' : ''; ?>>ورود</a>
					<a href="<?php echo $link( 'register' ); // phpcs:ignore ?>"<?php echo 'register' === $view ? ' aria-current="page"' : ''; ?>>ثبت‌نام</a>
				</nav>
			<?php endif; ?>
			<?php $notice(); ?>

			<?php if ( in_array( $view, array( 'login', 'register' ), true ) && negaresh_acc_google() ) : ?>
				<a class="goog" rel="nofollow" href="<?php echo $link( 'google' ); // phpcs:ignore ?>"><svg width="22" height="22" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.600 20.500H42V20H24v8h11.300A12 12 0 1 1 24 12c3 0 5.800 1.200 7.900 3l5.700-5.700A20 20 0 1 0 44 24c0-1.300-.1-2.400-.4-3.500z"/><path fill="#FF3D00" d="m6.300 14.700 6.600 4.800A12 12 0 0 1 24 12c3 0 5.800 1.200 7.900 3l5.700-5.700A20 20 0 0 0 6.300 14.700z"/><path fill="#4CAF50" d="M24 44c5.200 0 9.900-2 13.400-5.200l-6.200-5.200A12 12 0 0 1 12.700 28l-6.500 5A20 20 0 0 0 24 44z"/><path fill="#1976D2" d="M43.600 20.500H42V20H24v8h11.300a12 12 0 0 1-4.100 5.600l6.200 5.200C37 39.200 44 34 44 24c0-1.300-.1-2.400-.4-3.500z"/></svg>ادامه با گوگل</a>
				<div class="or">یا با ایمیل</div>
			<?php endif; ?>

			<form method="post" action="<?php echo $link( $view ); // phpcs:ignore ?>">
				<input type="hidden" name="do" value="<?php echo esc_attr( $view ); ?>">
				<input type="hidden" name="next" value="<?php echo esc_attr( $next ); ?>">
				<?php if ( 'register' === $view ) : ?>
					<input type="hidden" name="st" value="<?php echo esc_attr( negaresh_acc_stamp() ); ?>">
					<p class="hp" aria-hidden="true"><label>وب‌سایت<input name="website" tabindex="-1" autocomplete="off"></label></p>
					<label class="fld"><span>نام</span><input class="inp" name="name" maxlength="50" autocomplete="name" value="<?php echo esc_attr( negaresh_acc_in( 'name' ) ); ?>"></label>
					<label class="fld"><span>ایمیل</span><input class="inp" dir="ltr" type="email" name="email" autocomplete="email" required value="<?php echo esc_attr( negaresh_acc_in( 'email' ) ); ?>"></label>
					<?php $pwd( 'pw', 'pwd', 'رمز عبور', 'new-password', 'دست‌کم ۸ نویسه' ); ?>
					<button class="acc-btn" type="submit">ساخت حساب</button>
				<?php elseif ( 'login' === $view ) : ?>
					<label class="fld"><span>ایمیل یا نام کاربری</span><input class="inp" dir="ltr" name="log" autocomplete="username" required value="<?php echo esc_attr( negaresh_acc_in( 'log' ) ); ?>"></label>
					<?php $pwd( 'pw', 'pwd', 'رمز عبور', 'current-password' ); ?>
					<div class="auth__row"><label><input type="checkbox" name="remember" value="1" checked>مرا به خاطر بسپار</label><a href="<?php echo $link( 'forgot' ); // phpcs:ignore ?>">فراموشی رمز</a></div>
					<button class="acc-btn" type="submit">ورود</button>
				<?php elseif ( 'forgot' === $view ) : ?>
					<label class="fld"><span>ایمیل</span><input class="inp" dir="ltr" name="log" autocomplete="username" required></label>
					<button class="acc-btn" type="submit">فرستادن لینک</button>
				<?php else : ?>
					<?php $pwd( 'pw', 'pwd', 'رمز تازه', 'new-password', 'دست‌کم ۸ نویسه' ); ?>
					<button class="acc-btn" type="submit">ثبت رمز</button>
				<?php endif; ?>
			</form>
			<?php if ( in_array( $view, array( 'forgot', 'reset' ), true ) ) : ?>
				<p class="auth__note"><a href="<?php echo $link( 'login' ); // phpcs:ignore ?>">بازگشت به ورود</a></p>
			<?php endif; ?>
		</section>
		<ul class="auth__why">
			<li><?php echo negaresh_acc_icon( 'saved', 19 ); // phpcs:ignore ?>ذخیره‌ی مقاله‌های مهم</li>
			<li><?php echo negaresh_acc_icon( 'book', 19 ); // phpcs:ignore ?>ادامه از همان جا که ماندید</li>
			<li><?php echo negaresh_acc_icon( 'star', 19 ); // phpcs:ignore ?>هر روز یک اصطلاح تازه</li>
			<li><?php echo negaresh_acc_icon( 'courses', 19 ); // phpcs:ignore ?>دوره‌ها و فایل‌های شما</li>
		</ul>
	</main>
	<?php
	get_footer();
	return;
endif;

/* ============================== Members ============================== */
$user  = wp_get_current_user();
$uid   = (int) $user->ID;
$named = get_user_meta( $uid, 'negaresh_named', true ) || ( $user->display_name !== $user->user_login && 'کاربر نگرش' !== $user->display_name );
$name  = $named ? $user->display_name : 'کاربر نگرش';
$saved = negaresh_acc_saved( $uid );
$shop  = negaresh_acc_shop( $uid );
$n_cm  = (int) get_comments( array( 'user_id' => $uid, 'count' => true ) );
$tabs  = array(
	'home'     => array( 'پیشخوان', 'پیشخوان', 0 ),
	'saved'    => array( 'ذخیره‌شده‌ها', 'ذخیره‌ها', count( $saved ) ),
	'courses'  => array( 'دوره‌ها و سفارش‌ها', 'دوره‌ها', count( $shop['orders'] ) ),
	'comments' => array( 'نظرهای من', 'نظرها', $n_cm ),
	'profile'  => array( 'حساب من', 'حساب', 0 ),
);
$s     = negaresh_acc_in( 'tab', 'get' );
$s     = isset( $tabs[ $s ] ) ? $s : 'home';
$url   = function ( $k ) {
	return esc_url( negaresh_acc_url( 'home' === $k ? array() : array( 'tab' => $k ) ) );
};
$form  = function ( $do, $s = 'home', $attr = '' ) {
	echo '<form method="post" action="' . esc_url( negaresh_acc_url( 'home' === $s ? array() : array( 'tab' => $s ) ) ) . '"' . $attr . '><input type="hidden" name="do" value="' . esc_attr( $do ) . '"><input type="hidden" name="_n" value="' . esc_attr( wp_create_nonce( 'negaresh_acc_' . $do ) ) . '">'; // phpcs:ignore
};
$card  = function ( $id, $remove = false ) use ( $form ) {
	$cat = negaresh_primary_category( $id );
	echo '<article class="acc-card">' . ( has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ) : '<span class="ph"></span>' ) . '<div class="acc-card__b">' . ( $cat ? '<small>' . esc_html( $cat->name ) . '</small>' : '' ) . '<a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></div>'; // phpcs:ignore
	if ( $remove ) {
		$form( 'unsave', 'saved' );
		echo '<input type="hidden" name="id" value="' . (int) $id . '"><button type="submit" class="acc-x" aria-label="حذف از ذخیره‌شده‌ها: ' . esc_attr( get_the_title( $id ) ) . '">' . negaresh_acc_icon( 'x', 20 ) . '</button></form>'; // phpcs:ignore
	}
	echo '</article>';
};
$empty = function ( $icon, $tone, $title, $text, $href, $label ) {
	echo '<div class="acc-empty"><i class="' . esc_attr( $tone ) . '">' . negaresh_acc_icon( $icon, 38 ) . '</i><b>' . esc_html( $title ) . '</b><p>' . esc_html( $text ) . '</p><a class="acc-btn acc-btn--soft" href="' . esc_url( $href ) . '">' . esc_html( $label ) . '</a></div>'; // phpcs:ignore
};
?>
<?php
$hour  = (int) wp_date( 'G' );
$hello = $hour < 5 ? 'شب بخیر' : ( $hour < 11 ? 'صبح بخیر' : ( $hour < 16 ? 'روز بخیر' : ( $hour < 20 ? 'عصر بخیر' : 'شب بخیر' ) ) );
$posts = 'home' === $s ? get_posts( array( 'numberposts' => 3, 'category__in' => negaresh_acc_user_topics( $uid ) ? negaresh_acc_user_topics( $uid ) : array_keys( negaresh_acc_topics() ), 'suppress_filters' => false ) ) : array();
$leads = array(
	'saved'    => 'مقاله‌هایی که برای بعد نگه داشته‌اید.',
	'courses'  => 'هرچه خریده‌اید همیشه همین‌جا در دسترس است.',
	'comments' => 'سؤال‌ها و نظرهایتان، با پاسخ آن‌ها.',
	'profile'  => $user->user_email,
);
?>
<main id="content" class="acc<?php echo 'home' === $s ? ' is-home' : ''; ?>">
	<div class="glow" aria-hidden="true"></div>
	<section class="hub-hero hub-hero--center acc-top">
		<div class="hub-hero__text">
			<?php if ( 'home' === $s ) : ?>
				<div class="acc-ava" aria-hidden="true"><?php echo esc_html( mb_substr( $name, 0, 1 ) ); ?></div>
				<h1 class="hub-hero__title"><?php echo esc_html( $hello . ( $named ? '، ' . $name : '' ) ); ?></h1>
				<p class="hub-hero__lead">امروز <?php echo esc_html( negaresh_jdate( time() ) ); ?> است. یک مقاله‌ی کوتاه بخوانید؟</p>
				<div class="acc-top__row">
					<a class="btn btn--primary acc-continue" href="<?php echo esc_url( $posts ? get_permalink( $posts[0] ) : home_url( '/' ) ); ?>">خواندن مقاله‌ی امروز</a>
					<a class="glass-btn" href="<?php echo esc_url( home_url( '/اصطلاحات-بورس/#tng-z' ) ); ?>">آزمون ده‌سؤالی</a>
				</div>
			<?php else : ?>
				<h1 class="hub-hero__title"><?php echo esc_html( $tabs[ $s ][0] ); ?></h1>
				<p class="hub-hero__lead"><bdi><?php echo esc_html( $leads[ $s ] ); ?></bdi></p>
			<?php endif; ?>
		</div>
	</section>
	<nav class="acc-nav" aria-label="بخش‌های حساب"><ul class="gl">
		<?php foreach ( $tabs as $k => $t ) : ?>
			<li><a href="<?php echo $url( $k ); // phpcs:ignore ?>"<?php echo $k === $s ? ' aria-current="page"' : ''; ?>><?php echo negaresh_acc_icon( $k, 19 ); // phpcs:ignore ?><?php echo esc_html( $t[0] ); ?><?php echo $t[2] ? '<em>' . esc_html( negaresh_num( $t[2] ) ) . '</em>' : ''; ?></a></li>
		<?php endforeach; ?>
	</ul></nav>

		<div class="acc-main">
			<?php $notice(); ?>

			<?php
			/* ---------- Dashboard ---------- */
			if ( 'home' === $s ) :
				$days  = max( 1, (int) floor( ( time() - strtotime( $user->user_registered . ' UTC' ) ) / DAY_IN_SECONDS ) );
				$word  = negaresh_acc_word();
				$mine  = negaresh_acc_user_topics( $uid );
				?>
				<?php if ( ! $named ) : ?>
					<section class="acc-ask">
						<span class="icon-tile icon-tile--lg"><?php echo negaresh_acc_icon( 'profile', 26 ); // phpcs:ignore ?></span>
						<div><b>شما را چه صدا کنیم؟</b><span>این نام کنار نظرهایتان هم می‌آید.</span></div>
						<?php $form( 'name' ); ?><input class="inp" name="name" maxlength="50" required aria-label="نام شما" autocomplete="name" placeholder="نام شما"><button class="acc-btn" type="submit">ذخیره</button></form>
					</section>
				<?php endif; ?>

				<section class="acc-stats" aria-label="آمار حساب">
					<div><b><?php echo esc_html( negaresh_fa_digits( $days ) ); ?></b><span>روز همراهی</span></div>
					<a href="<?php echo $url( 'saved' ); // phpcs:ignore ?>"><b><?php echo esc_html( negaresh_num( count( $saved ) ) ); ?></b><span>مقاله‌ی ذخیره‌شده</span></a>
					<a href="<?php echo $url( 'comments' ); // phpcs:ignore ?>"><b><?php echo esc_html( negaresh_num( $n_cm ) ); ?></b><span>نظر ثبت‌شده</span></a>
					<a href="<?php echo $url( 'courses' ); // phpcs:ignore ?>"><b><?php echo esc_html( negaresh_num( count( $shop['orders'] ) ) ); ?></b><span>سفارش</span></a>
				</section>

				<div class="acc-row">
					<section class="acc-box"><h2 class="acc-h">ادامه‌ی مطالعه</h2>
						<div class="acc-read"><?php $empty( 'book', 't-blue', 'هنوز مقاله‌ای باز نکرده‌اید', 'هر مقاله‌ای که در این مرورگر بخوانید، با درصد پیشرفتش اینجا می‌آید.', home_url( '/آموزش-مالی/' ), 'شروع خواندن' ); ?></div>
					</section>
					<section class="acc-box acc-goal"><h2 class="acc-h">هدف این هفته</h2>
						<div class="acc-ring">
							<svg viewBox="0 0 40 40" aria-hidden="true"><circle class="bg" cx="20" cy="20" r="15.915"/><circle class="fg" cx="20" cy="20" r="15.915"/></svg>
							<b>۰ از ۳</b>
						</div>
						<p>سه مقاله در هفت روز</p>
					</section>
				</div>

				<?php if ( $word ) : ?>
					<section class="acc-word">
						<span class="tag tag--warm">اصطلاح امروز</span>
						<b><?php echo esc_html( $word[1] ); ?></b><em dir="ltr" lang="en"><?php echo esc_html( $word[2] ); ?></em>
						<p><?php echo esc_html( $word[3] ); ?></p>
						<a class="btn btn--soft" href="<?php echo esc_url( home_url( '/اصطلاحات-بورس/#' . $word[0] ) ); ?>">دیدن در واژه‌نامه</a>
					</section>
				<?php endif; ?>

				<?php if ( $posts ) : ?>
					<section class="acc-box"><h2 class="acc-h"><?php echo $mine ? 'تازه‌ها برای شما' : 'تازه‌ترین مقاله‌ها'; ?></h2>
						<?php if ( ! $mine ) : ?><p class="acc-sub">موضوع‌های دلخواهتان را در «حساب من» انتخاب کنید تا اینجا همان‌ها را ببینید.</p><?php endif; ?>
						<div class="acc-cards"><?php foreach ( $posts as $p ) { $card( $p->ID ); } ?></div>
					</section>
				<?php endif; ?>

				<section class="cta-card"><div class="cta-card__text"><b>کاریزما پارتنرز</b><span>با معرفی محصولات مالی کاریزما، درآمد خودتان را بسازید.</span></div><a class="btn btn--warm" href="<?php echo esc_url( home_url( '/charisma-partners/' ) ); ?>">راهنمای شروع</a></section>

				<?php
			/* ---------- Saved ---------- */
			elseif ( 'saved' === $s ) :
				$list = $saved ? get_posts( array( 'post__in' => $saved, 'orderby' => 'post__in', 'numberposts' => 60 ) ) : array();
				?>
				<section class="acc-box">
					<?php if ( $list ) : ?>
						<div class="acc-cards"><?php foreach ( $list as $p ) { $card( $p->ID, true ); } ?></div>
					<?php else : ?>
						<?php $empty( 'saved', 't-blue', 'هنوز چیزی ذخیره نکرده‌اید', 'بالای هر مقاله دکمه‌ی «ذخیره برای بعد» را بزنید تا اینجا جمع شود.', home_url( '/آموزش-مالی/' ), 'دیدن مقاله‌ها' ); ?>
					<?php endif; ?>
				</section>

				<?php
			/* ---------- Courses, files, orders ---------- */
			elseif ( 'courses' === $s ) :
				?>
				<section class="acc-box"><h2 class="acc-h">دوره‌ها و فایل‌ها</h2>
					<?php if ( $shop['courses'] || $shop['files'] ) : ?>
						<ul class="acc-list">
							<?php foreach ( $shop['courses'] as $c ) : ?>
								<li class="acc-item"><i class="t-blue"><?php echo negaresh_acc_icon( 'courses', 24 ); // phpcs:ignore ?></i><div class="acc-item__t"><b><?php echo esc_html( $c['name'] ); ?></b><?php if ( $c['date'] ) : ?><span>خرید در <?php echo esc_html( negaresh_jdate( $c['date']->getTimestamp() ) ); ?></span><?php endif; ?></div><a class="acc-btn acc-btn--soft" href="<?php echo esc_url( $c['url'] ); ?>">صفحه‌ی دوره</a></li>
							<?php endforeach; ?>
							<?php foreach ( $shop['files'] as $f ) : ?>
								<li class="acc-item"><i class="t-blue"><?php echo negaresh_acc_icon( 'file', 24 ); // phpcs:ignore ?></i><div class="acc-item__t"><b><?php echo esc_html( $f['download_name'] ); ?></b><span><?php echo esc_html( $f['product_name'] ); ?></span></div><a class="acc-btn" href="<?php echo esc_url( $f['download_url'] ); ?>">دانلود</a></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<?php $empty( 'courses', 't-blue', 'هنوز دوره‌ای ندارید', 'دوره‌ها و فایل‌هایی که بخرید همیشه همین‌جا در دسترس‌اند.', home_url( '/shop/' ), 'دیدن دوره‌ها' ); ?>
					<?php endif; ?>
				</section>
				<?php if ( $shop['orders'] ) : ?>
					<section class="acc-box"><h2 class="acc-h">سفارش‌ها</h2><ul class="acc-list">
						<?php
						foreach ( $shop['orders'] as $o ) :
							$tone = $o->is_paid() ? ' pill--ok' : ( $o->has_status( array( 'pending', 'on-hold' ) ) ? ' pill--wait' : '' );
							$date = $o->get_date_created();
							?>
							<li class="acc-item"><i class="t-orange"><?php echo negaresh_acc_icon( 'orders', 24 ); // phpcs:ignore ?></i><div class="acc-item__t"><b>سفارش <?php echo esc_html( negaresh_fa_digits( $o->get_order_number() ) ); ?></b><span><?php echo esc_html( $date ? negaresh_jdate( $date->getTimestamp() ) : '' ); ?> · <?php echo wp_kses_post( $o->get_formatted_order_total() ); ?></span></div><span class="pill<?php echo esc_attr( $tone ); ?>"><?php echo esc_html( wc_get_order_status_name( $o->get_status() ) ); ?></span><a class="acc-btn acc-btn--soft" href="<?php echo esc_url( $o->get_view_order_url() ); ?>">جزئیات</a></li>
						<?php endforeach; ?>
					</ul></section>
				<?php endif; ?>

				<?php
			/* ---------- Comments ---------- */
			elseif ( 'comments' === $s ) :
				$cms = get_comments( array( 'user_id' => $uid, 'number' => 30, 'status' => 'all' ) );
				$rep = array();
				if ( $cms ) {
					foreach ( get_comments( array( 'parent__in' => wp_list_pluck( $cms, 'comment_ID' ), 'status' => 'approve', 'order' => 'ASC' ) ) as $r ) {
						$rep[ (int) $r->comment_parent ][] = $r;
					}
				}
				?>
				<section class="acc-box">
					<?php if ( $cms ) : ?>
						<div class="acc-list">
							<?php foreach ( $cms as $c ) : ?>
								<article class="acc-cm">
									<header><a href="<?php echo esc_url( '1' === $c->comment_approved ? get_comment_link( $c ) : get_permalink( $c->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $c->comment_post_ID ) ); ?></a><span class="pill <?php echo '1' === $c->comment_approved ? 'pill--ok">منتشر شده' : 'pill--wait">در انتظار بررسی'; ?></span></header>
									<p><?php echo nl2br( esc_html( $c->comment_content ) ); ?></p>
									<small><?php echo esc_html( negaresh_jdate( strtotime( $c->comment_date_gmt . ' UTC' ) ) ); ?></small>
									<?php foreach ( isset( $rep[ (int) $c->comment_ID ] ) ? $rep[ (int) $c->comment_ID ] : array() as $r ) : ?>
										<div class="acc-rep"><b>پاسخ <?php echo esc_html( $r->comment_author ); ?></b><p><?php echo nl2br( esc_html( wp_strip_all_tags( $r->comment_content ) ) ); ?></p></div>
									<?php endforeach; ?>
								</article>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<?php $empty( 'comments', 't-blue', 'هنوز نظری ننوشته‌اید', 'زیر هر مقاله سؤالتان را بپرسید؛ پاسخ را همین‌جا می‌بینید.', home_url( '/آموزش-مالی/' ), 'دیدن مقاله‌ها' ); ?>
					<?php endif; ?>
				</section>

				<?php
			/* ---------- Profile and security ---------- */
			else :
				$mine = negaresh_acc_user_topics( $uid );
				$n_se = count( WP_Session_Tokens::get_instance( $uid )->get_all() );
				?>
				<section class="acc-box"><h2 class="acc-h">نام و موضوع‌ها</h2><div class="acc-form">
					<?php $form( 'profile', 'profile' ); ?>
						<label class="fld"><span>نام نمایشی</span><input class="inp" name="name" maxlength="50" required autocomplete="name" value="<?php echo esc_attr( $named ? $user->display_name : '' ); ?>"><small>کنار نظرهایتان دیده می‌شود.</small></label>
						<label class="fld"><span>ایمیل</span><input class="inp" dir="ltr" readonly value="<?php echo esc_attr( $user->user_email ); ?>"><small>برای تغییر ایمیل به پشتیبانی پیام بدهید.</small></label>
						<fieldset class="chips"><legend>به چه موضوع‌هایی علاقه دارید؟</legend>
							<?php foreach ( negaresh_acc_topics() as $id => $label ) : ?>
								<label class="acc-chip"><input type="checkbox" name="topics[]" value="<?php echo (int) $id; ?>"<?php checked( in_array( $id, $mine, true ) ); ?>><span><?php echo esc_html( $label ); ?></span></label>
							<?php endforeach; ?>
						</fieldset>
						<div class="acc-form__end"><button class="acc-btn" type="submit">ذخیره‌ی تغییرات</button></div>
					</form>
				</div></section>
				<section class="acc-box"><h2 class="acc-h">تغییر رمز</h2><div class="acc-form">
					<?php $form( 'password', 'profile' ); ?>
						<?php $pwd( 'p1', 'cur', 'رمز فعلی', 'current-password' ); ?>
						<?php $pwd( 'p2', 'pwd', 'رمز تازه', 'new-password', 'دست‌کم ۸ نویسه' ); ?>
						<div class="acc-form__end"><button class="acc-btn" type="submit">تغییر رمز</button></div>
					</form>
					<?php $form( 'sendreset', 'profile' ); ?><p class="acc-sub" style="margin:22px auto 10px">با گوگل وارد شده‌اید یا رمز فعلی یادتان نیست؟</p><div class="acc-form__end"><button class="acc-btn acc-btn--soft" type="submit">فرستادن لینک تعیین رمز</button></div></form>
				</div></section>
				<section class="acc-box"><h2 class="acc-h">دستگاه‌های واردشده</h2>
					<p class="acc-sub">حساب شما الان روی <?php echo esc_html( negaresh_num( $n_se ) ); ?> دستگاه باز است.</p>
					<?php if ( $n_se > 1 ) : ?>
						<?php $form( 'others', 'profile', ' data-ask="از همه‌ی دستگاه‌های دیگر خارج شوید؟"' ); ?><div class="acc-form__end"><button class="acc-btn acc-btn--bad" type="submit">خروج از دستگاه‌های دیگر</button></div></form>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<nav class="acc-foot" aria-label="پیوندهای حساب">
				<a class="acc-btn acc-btn--soft" href="<?php echo esc_url( NEGARESH_TELEGRAM ); ?>" target="_blank" rel="noopener"><?php echo negaresh_acc_icon( 'send', 19 ); // phpcs:ignore ?>کانال تلگرام</a>
				<a class="acc-btn acc-btn--soft" href="https://t.me/EQR_Admin" target="_blank" rel="noopener"><?php echo negaresh_acc_icon( 'help', 19 ); // phpcs:ignore ?>پشتیبانی</a>
				<a class="acc-btn acc-btn--bad" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php echo negaresh_acc_icon( 'out', 19 ); // phpcs:ignore ?>خروج از حساب</a>
			</nav>
		</div>
	<nav class="acc-tabs" aria-label="بخش‌های حساب">
		<?php foreach ( $tabs as $k => $t ) : ?>
			<a href="<?php echo $url( $k ); // phpcs:ignore ?>"<?php echo $k === $s ? ' aria-current="page"' : ''; ?>><?php echo negaresh_acc_icon( $k, 22 ); // phpcs:ignore ?><?php echo esc_html( $t[1] ); ?></a>
		<?php endforeach; ?>
	</nav>
</main>
<?php
get_footer();
