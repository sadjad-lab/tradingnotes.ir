<?php
/**
 * Homepage.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$q = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 9,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
$posts    = $q->posts;
$featured = array_slice( $posts, 0, 3 );
$latest   = array_slice( $posts, 3, 6 );

// All ten topic categories (the generic «بلاگ» is left out) and the drawing each one gets on the map.
$cat_art = array( 88 => 'candles', 22 => 'chain', 46 => 'pair', 33 => 'trend', 149 => 'basket', 61 => 'globe', 48 => 'mind', 36 => 'stack', 272 => 'lens', 1 => 'trade' );
$topics  = array();
foreach ( array_keys( $cat_art ) as $id ) {
	$t = get_term( $id, 'category' );
	if ( $t && ! is_wp_error( $t ) ) {
		$topics[] = $t;
	}
}
usort( $topics, function ( $a, $b ) { return $b->count - $a->count; } );
$tiles = negaresh_treemap( wp_list_pluck( $topics, 'count' ), 1180, 600 );

$paths = array(
	array( 'مبتدی', 'شروع از صفر: الفبای بورس', array( 'بازار سرمایه چیست؟', 'تفاوت بورس و فرابورس', 'اولین خرید سهم' ), 88 ),
	array( 'متوسط', 'تحلیل تکنیکال: خواندن بازار', array( 'نمودار و کندل', 'روند، حمایت و مقاومت', 'ساخت یک استراتژی ساده' ), 33 ),
	array( 'پیشرفته', 'روانشناسی و مدیریت ریسک', array( 'ترس و طمع در معامله', 'مدیریت سرمایه', 'ژورنال‌نویسی معاملات' ), 48 ),
);
// Calculator name + its own small drawing (d = drawn line, w = thick, a = amber, g = guide line).
$tools = array(
	array( 'ماشین‌حساب سود مرکب', '<path class="g" d="M4 36h76"/><path class="d" d="M4 35C42 34 64 26 80 4"/>' ),
	array( 'ماشین‌حساب بازده سرمایه‌گذاری', '<path class="g" d="M4 36h76"/><path class="d w" d="M14 35v-8"/><path class="d w" d="M32 35V22"/><path class="d w" d="M50 35V15"/><path class="d w" d="M68 35V6"/>' ),
	array( 'ماشین‌حساب سود و زیان معامله', '<path class="g" d="M4 20h76"/><path class="d" d="M4 20 18 9l16 17 14 8 16-20L80 5"/>' ),
	array( 'ماشین‌حساب ریسک به ریوارد', '<path class="g" d="M4 27h76"/><path class="d w a" d="M30 28v9"/><path class="d w" d="M54 26V4"/>' ),
	array( 'ماشین‌حساب حجم پوزیشن', '<circle class="d" cx="13" cy="31" r="5"/><circle class="d" cx="34" cy="26" r="10"/><circle class="d" cx="65" cy="20" r="16"/>' ),
	array( 'ماشین‌حساب میانگین قیمت خرید', '<path class="d" d="M8 8l15 22 15-13 15 17 15-24"/><path class="d a" d="M4 21h76"/>' ),
);
?>
<main id="content" class="home">
	<!-- The lens: canvas drawn by assets/js/home.js. Without it, the text simply sits on the dark stage. -->
	<section class="lens-hero" id="lens-hero">
		<div class="lens-hero__pin">
			<canvas id="lens" aria-hidden="true"></canvas>
			<div class="lens-hero__text" id="hub">
				<h1><span class="eyebrow">آموزش سرمایه‌گذاری با نگرش معامله‌گر</span> بازارهای مالی را <em>عمیق‌تر</em> بشناس</h1>
				<p class="lens-hero__sub">هوشمندانه‌تر تصمیم بگیر و آگاهانه سرمایه‌گذاری کن؛ از الفبای بورس تا روانشناسی معامله، ساده و بی‌اغراق.</p>
				<form class="search gl" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo negaresh_icon( 'search', 22, '#9DBDFF' ); // phpcs:ignore ?>
					<input type="search" name="s" placeholder="جستجو در مقاله‌ها" aria-label="جستجوی مقالات" required>
					<button type="submit" class="btn btn--primary">جستجو</button>
				</form>
				<div class="popular">
					<span>پرجستجو:</span>
					<?php foreach ( array( 88, 33, 22, 149 ) as $id ) : $t = get_term( $id, 'category' ); if ( $t && ! is_wp_error( $t ) ) : ?>
						<a class="chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
					<?php endif; endforeach; ?>
				</div>
			</div>
			<p class="lens-hero__say"><span>نویز را کنار بزن؛ <b>روند را ببین.</b></span></p>
		</div>
	</section>

	<section class="container section" id="cats">
		<div class="section__head"><div><h2>بازارها و <b>موضوعات</b></h2><p>از هر جا که هستی شروع کن؛ هر خانه که بزرگ‌تر است، مقاله‌ی بیشتری دارد.</p></div></div>
		<nav class="map" aria-label="موضوعات">
			<?php foreach ( $topics as $i => $t ) : $r = $tiles[ $i ]; $n = negaresh_num( (int) $t->count ); ?>
				<a href="<?php echo esc_url( get_term_link( $t ) ); ?>" data-art="<?php echo esc_attr( $cat_art[ $t->term_id ] ); ?>" style="--x:<?php echo esc_attr( $r[0] ); ?>%;--y:<?php echo esc_attr( $r[1] ); ?>%;--w:<?php echo esc_attr( $r[2] ); ?>%;--h:<?php echo esc_attr( $r[3] ); ?>%;--a:<?php echo esc_attr( round( 0.1 + 0.36 * $t->count / max( 1, $topics[0]->count ), 2 ) ); ?>;--i:<?php echo (int) $i; ?>"><b><?php echo esc_html( $t->name ); ?></b><small><?php echo esc_html( $n ); ?> مقاله</small></a>
			<?php endforeach; ?>
		</nav>
	</section>

	<?php if ( $featured ) : ?>
	<section class="container section" id="featured">
		<div class="section__head"><div><h2>مقاله‌های <b>ویژه</b></h2></div></div>
		<div class="featured">
			<?php $f = $featured[0]; $fc = negaresh_primary_category( $f->ID ); ?>
			<a href="<?php echo esc_url( get_permalink( $f ) ); ?>" class="cd hv featured__main">
				<span class="featured__media">
					<?php if ( has_post_thumbnail( $f ) ) { echo get_the_post_thumbnail( $f, 'large', array( 'loading' => 'lazy', 'sizes' => '(max-width: 1000px) 92vw, 700px' ) ); } ?>
				</span>
				<span class="featured__body">
					<?php if ( $fc ) : ?><span class="card__tag"><?php echo esc_html( $fc->name ); ?></span><?php endif; ?>
					<span class="featured__title"><?php echo esc_html( get_the_title( $f ) ); ?></span>
					<span class="meta"><?php echo esc_html( negaresh_post_date( $f ) ); ?> · <?php echo esc_html( negaresh_num( negaresh_reading_minutes( $f->ID ) ) ); ?> دقیقه مطالعه</span>
				</span>
			</a>
			<div class="featured__side">
				<?php foreach ( array_slice( $featured, 1 ) as $f ) : $fc = negaresh_primary_category( $f->ID ); ?>
					<a href="<?php echo esc_url( get_permalink( $f ) ); ?>" class="cd hv row">
						<span class="row__media"><?php if ( has_post_thumbnail( $f ) ) { echo get_the_post_thumbnail( $f, 'medium_large', array( 'loading' => 'lazy', 'sizes' => '(max-width: 640px) 40vw, 220px' ) ); } ?></span>
						<span class="row__body">
							<?php if ( $fc ) : ?><span class="card__tag"><?php echo esc_html( $fc->name ); ?></span><?php endif; ?>
							<span class="row__title"><?php echo esc_html( get_the_title( $f ) ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $latest ) : ?>
	<section class="container section" id="latest">
		<div class="section__head"><div><h2>تازه‌ترین <b>مقاله‌ها</b></h2></div><a class="btn btn--soft" href="<?php echo esc_url( home_url( '/آموزش-مالی/' ) ); ?>">همه مقاله‌ها ←</a></div>
		<div class="grid grid--cards">
			<?php foreach ( $latest as $p ) { negaresh_card( $p->ID ); } ?>
		</div>
	</section>
	<?php endif; ?>

	<section class="container section" id="paths">
		<div class="section__head"><div><h2>مسیرهای <b>یادگیری</b></h2><p>قدم‌به‌قدم، از مبتدی تا حرفه‌ای؛ بدون این‌که گم شوی.</p></div></div>
		<div class="steps">
			<?php foreach ( $paths as $i => $p ) : $t = get_term( $p[3], 'category' ); $link = ( $t && ! is_wp_error( $t ) ) ? get_term_link( $t ) : home_url( '/' ); ?>
				<div class="step" style="--i:<?php echo (int) $i; ?>">
					<span class="step__lvl"><?php echo esc_html( $p[0] ); ?></span>
					<h3><?php echo esc_html( $p[1] ); ?></h3>
					<ol><?php foreach ( $p[2] as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?></ol>
					<a class="pill-d" href="<?php echo esc_url( $link ); ?>" aria-label="شروع مسیر <?php echo esc_attr( $p[0] ); ?>">شروع مسیر ←</a>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- One scene, three feelings: the same price line under fear, greed and bias (canvas in home.js). Without it: three columns. -->
	<section class="section mind" id="mind">
		<div class="mind__pin">
			<canvas id="strands" aria-hidden="true"></canvas>
			<div class="mind__open">
				<span class="tag tag--warm">روانشناسی معامله‌گری</span>
				<h2 data-words>بازار را نمودار نمی‌بازد؛ <em>ذهن می‌بازد.</em></h2>
				<p class="mind__lead">ترس، طمع و خطاهای ذهنی بیشتر از هر اندیکاتوری روی نتیجه‌ی معامله اثر می‌گذارند.</p>
			</div>
			<div class="mind__cols">
				<div><b>ترس</b><span>چرا بعد از یک ضرر، فرصت‌های خوب را از دست می‌دهیم.</span></div>
				<div><b>طمع</b><span>چرا سود کوچک را نگه نمی‌داریم و به دنبال بیشتر می‌رویم.</span></div>
				<div><b>خطاهای ذهنی</b><span>سوگیری‌هایی که بی‌صدا تصمیم‌های ما را عوض می‌کنند.</span></div>
			</div>
			<p class="mind__end">اینجا یاد می‌گیری آن‌ها را بشناسی و مدیریت کنی.</p>
			<?php $pt = get_term( 48, 'category' ); if ( $pt && ! is_wp_error( $pt ) ) : ?><div class="mind__cta"><a class="pill-d pill-d--main" href="<?php echo esc_url( get_term_link( $pt ) ); ?>">مقاله‌های روانشناسی</a></div><?php endif; ?>
		</div>
	</section>

	<section class="container section" id="tools">
		<div class="section__head"><div><h2>ماشین‌حساب‌ها و <b>ابزارها</b></h2><p>محاسبه‌های رایج سرمایه‌گذاری و معامله، در چتکه.</p></div><a class="btn btn--soft" href="https://www.chotqe.ir/">ورود به چتکه ←</a></div>
		<div class="lab">
			<!-- Live example of compound growth; needs JavaScript, so it stays hidden without it. -->
			<div class="lab__box" id="lab" hidden>
				<p class="lab__say">اگر ماهی <b data-out="m"></b> کنار بگذاری، بعد از <b data-out="y"></b> می‌شود</p>
				<strong class="lab__num" data-out="sum"></strong>
				<div class="lab__chart"><svg aria-hidden="true" focusable="false"><defs><linearGradient id="lab-fill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#5B8CFF" stop-opacity=".5"/><stop offset="1" stop-color="#5B8CFF" stop-opacity="0"/></linearGradient></defs><path class="lab__area" fill="url(#lab-fill)"/><path class="lab__paid"/><path class="lab__line"/><circle class="lab__halo" r="13"/><circle class="lab__dot" r="5"/></svg></div>
				<p class="lab__key"><span><i></i>کل پول <b data-out="sum2"></b></span><span><i class="is-paid"></i>پولی که خودت گذاشته‌ای <b data-out="paid"></b></span></p>
				<div class="lab__set">
					<label><span>پس‌انداز ماهانه: <b data-out="m2"></b></span><input type="range" name="m" min="1" max="50" step="1" value="5"></label>
					<label><span>مدت: <b data-out="y2"></b></span><input type="range" name="y" min="1" max="30" step="1" value="10"></label>
					<label><span>سود سالانه‌ی فرضی: <b data-out="r"></b></span><input type="range" name="r" min="0" max="40" step="1" value="20"></label>
				</div>
				<p class="lab__note">این یک مثال آموزشی است: نرخ سود فرضی است و تورم حساب نشده.</p>
			</div>
			<div class="calc">
				<?php foreach ( $tools as $i => $t ) : ?>
					<a href="https://www.chotqe.ir/" style="--i:<?php echo (int) $i; ?>"><svg viewBox="0 0 84 40" width="84" height="40" aria-hidden="true" focusable="false"><?php echo str_replace( 'class="d', 'pathLength="1" class="d', $t[1] ); // phpcs:ignore WordPress.Security.EscapeOutput -- fixed drawings above. ?></svg><span><?php echo esc_html( $t[0] ); ?></span></a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="container section about" id="about">
		<div class="about__text">
			<h2>درباره‌ی <b>نگرش معامله‌گر</b></h2>
			<p data-words>ما باور داریم موفقیت در بازار، پیش از هر ابزار و فرمولی، به نگرش برمی‌گردد. نگرش معامله‌گر جایی است برای یادگیری ساده، دقیق و بی‌اغراق بازارهای مالی؛ از مفاهیم پایه‌ی اقتصاد و بورس تا تحلیل تکنیکال و روانشناسی معامله.</p>
			<a class="link" href="<?php echo esc_url( home_url( '/تماس-با-ما/' ) ); ?>">تماس با ما ←</a>
		</div>
		<div class="about__vals">
			<div><b>ساده</b><span>مفاهیم را قدم‌به‌قدم می‌خوانی.</span></div>
			<div><b>دقیق</b><span>با مثال و منبع.</span></div>
			<div><b>بی‌اغراق</b><span>بدون وعده‌ی سود تضمینی.</span></div>
		</div>
	</section>
</main>
<?php
get_footer();
