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

// All ten topic categories (the generic «بلاگ» is left out): two clean rows of five.
$cat_ids = array( 88, 22, 46, 33, 149, 61, 48, 36, 272, 1 );

$paths = array(
	array( 'مبتدی', 'شروع از صفر: الفبای بورس', array( 'بازار سرمایه چیست؟', 'تفاوت بورس و فرابورس', 'اولین خرید سهم' ), 88 ),
	array( 'متوسط', 'تحلیل تکنیکال: خواندن بازار', array( 'نمودار و کندل', 'روند، حمایت و مقاومت', 'ساخت یک استراتژی ساده' ), 33 ),
	array( 'پیشرفته', 'روانشناسی و مدیریت ریسک', array( 'ترس و طمع در معامله', 'مدیریت سرمایه', 'ژورنال‌نویسی معاملات' ), 48 ),
);
$tools = array( 'ماشین‌حساب سود مرکب', 'ماشین‌حساب بازده سرمایه‌گذاری', 'ماشین‌حساب سود و زیان معامله', 'ماشین‌حساب ریسک به ریوارد', 'ماشین‌حساب حجم پوزیشن', 'ماشین‌حساب میانگین قیمت خرید' );
?>
<main id="content" class="home">
	<div class="glow" aria-hidden="true"></div>

	<section class="hero container" id="hub">
		<div class="hero__deco hero__deco--chart" aria-hidden="true"><?php echo negaresh_art( 'candles' ); // phpcs:ignore ?></div>
		<div class="hero__deco hero__deco--path gl" aria-hidden="true">
			<b>مسیر یادگیری</b>
			<span><i>۱</i>الفبای بورس</span>
			<span><i>۲</i>تحلیل تکنیکال</span>
			<span><i>۳</i>روانشناسی معامله</span>
		</div>
		<h1 class="hero__title"><span class="eyebrow">آموزش سرمایه‌گذاری با نگرش معامله‌گر</span> بازارهای مالی را <em>عمیق‌تر</em> بشناس</h1>
		<p class="hero__sub">هوشمندانه‌تر تصمیم بگیر و آگاهانه سرمایه‌گذاری کن؛ از الفبای بورس تا روانشناسی معامله، ساده و بی‌اغراق.</p>
		<form class="search gl" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo negaresh_icon( 'search', 22, '#526074' ); // phpcs:ignore ?>
			<input type="search" name="s" placeholder="جستجو در مقاله‌ها" aria-label="جستجوی مقالات" required>
			<button type="submit" class="btn btn--primary">جستجو</button>
		</form>
		<div class="popular">
			<span>پرجستجو:</span>
			<?php foreach ( array( 88, 33, 22, 149 ) as $id ) : $t = get_term( $id, 'category' ); if ( $t && ! is_wp_error( $t ) ) : ?>
				<a class="chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
			<?php endif; endforeach; ?>
		</div>
	</section>

	<section class="container section" id="cats">
		<div class="section__head"><div><h2>بازارها و موضوعات</h2><p>از هر جا که هستی شروع کن؛ همه‌چیز بر اساس بازار دسته‌بندی شده است.</p></div></div>
		<div class="grid grid--cats">
			<?php foreach ( $cat_ids as $id ) : $t = get_term( $id, 'category' ); if ( ! $t || is_wp_error( $t ) ) { continue; } ?>
				<a href="<?php echo esc_url( get_term_link( $t ) ); ?>" class="cd hv cat">
					<span class="icon-tile"><?php echo negaresh_icon( negaresh_cat_icon( $id ), 24 ); // phpcs:ignore ?></span>
					<span class="cat__name"><?php echo esc_html( $t->name ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>

	<?php if ( $featured ) : ?>
	<section class="container section">
		<div class="section__head"><div><h2>مقاله‌های ویژه</h2></div></div>
		<div class="featured">
			<?php $f = $featured[0]; $fc = negaresh_primary_category( $f->ID ); ?>
			<a href="<?php echo esc_url( get_permalink( $f ) ); ?>" class="cd hv featured__main">
				<span class="featured__media">
					<?php if ( has_post_thumbnail( $f ) ) { echo get_the_post_thumbnail( $f, 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); } ?>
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
		<div class="section__head"><div><h2>تازه‌ترین مقاله‌ها</h2></div><a class="btn btn--soft" href="<?php echo esc_url( home_url( '/آموزش-مالی/' ) ); ?>">همه مقاله‌ها ←</a></div>
		<div class="grid grid--cards">
			<?php foreach ( $latest as $p ) { negaresh_card( $p->ID ); } ?>
		</div>
	</section>
	<?php endif; ?>

	<section class="container section" id="paths">
		<div class="section__head"><div><h2>مسیرهای یادگیری</h2><p>قدم‌به‌قدم، از مبتدی تا حرفه‌ای؛ بدون این‌که گم شوی.</p></div></div>
		<div class="grid grid--paths">
			<?php foreach ( $paths as $p ) : $t = get_term( $p[3], 'category' ); $link = ( $t && ! is_wp_error( $t ) ) ? get_term_link( $t ) : home_url( '/' ); ?>
				<div class="cd path">
					<span class="tag tag--soft"><?php echo esc_html( $p[0] ); ?></span>
					<h3><?php echo esc_html( $p[1] ); ?></h3>
					<ol><?php foreach ( $p[2] as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?></ol>
					<a class="link" href="<?php echo esc_url( $link ); ?>">شروع مسیر ←</a>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="container section">
		<div class="psy">
			<div class="psy__text">
				<span class="psy__kicker">روانشناسی معامله‌گری</span>
				<h2>بازار را نمودار نمی‌بازد؛ ذهن می‌بازد.</h2>
				<p>ترس، طمع و خطاهای ذهنی بیشتر از هر اندیکاتوری روی نتیجه‌ی معامله اثر می‌گذارند. اینجا یاد می‌گیری آن‌ها را بشناسی و مدیریت کنی.</p>
				<?php $pt = get_term( 48, 'category' ); if ( $pt && ! is_wp_error( $pt ) ) : ?><a class="btn btn--primary" href="<?php echo esc_url( get_term_link( $pt ) ); ?>">مقاله‌های روانشناسی</a><?php endif; ?>
			</div>
			<div class="psy__cards">
				<div class="gl"><b>ترس</b><span>چرا بعد از یک ضرر، فرصت‌های خوب را از دست می‌دهیم.</span></div>
				<div class="gl"><b>طمع</b><span>چرا سود کوچک را نگه نمی‌داریم و به دنبال بیشتر می‌رویم.</span></div>
				<div class="gl"><b>خطاهای ذهنی</b><span>سوگیری‌هایی که بی‌صدا تصمیم‌های ما را عوض می‌کنند.</span></div>
			</div>
		</div>
	</section>

	<section class="container section" id="tools">
		<div class="section__head"><div><h2>ماشین‌حساب‌ها و ابزارها</h2><p>محاسبه‌های رایج سرمایه‌گذاری و معامله، در چتکه.</p></div><a class="btn btn--soft" href="https://www.chotqe.ir/">ورود به چتکه ←</a></div>
		<div class="grid grid--tools">
			<?php foreach ( $tools as $t ) : ?>
				<a href="https://www.chotqe.ir/" class="cd hv tool"><span class="icon-tile icon-tile--lg"><?php echo negaresh_icon( 'calc', 26 ); // phpcs:ignore ?></span><span><?php echo esc_html( $t ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="container section about" id="about">
		<div class="about__text">
			<h2>درباره‌ی نگرش معامله‌گر</h2>
			<p>ما باور داریم موفقیت در بازار، پیش از هر ابزار و فرمولی، به نگرش برمی‌گردد. نگرش معامله‌گر جایی است برای یادگیری ساده، دقیق و بی‌اغراق بازارهای مالی؛ از مفاهیم پایه‌ی اقتصاد و بورس تا تحلیل تکنیکال و روانشناسی معامله.</p>
			<a class="link" href="<?php echo esc_url( home_url( '/تماس-با-ما/' ) ); ?>">تماس با ما ←</a>
		</div>
		<div class="about__vals">
			<div class="cd"><b>ساده</b><span>مفاهیم را قدم‌به‌قدم می‌خوانی.</span></div>
			<div class="cd"><b>دقیق</b><span>با مثال و منبع.</span></div>
			<div class="cd"><b>بی‌اغراق</b><span>بدون وعده‌ی سود تضمینی.</span></div>
		</div>
	</section>
</main>
<?php
get_footer();
