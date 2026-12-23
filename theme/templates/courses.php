<?php
/**
 * Course sales landing for the «فروشگاه» page.
 * Nothing to edit here when a new course starts: publish a WooCommerce product in the
 * «دوره‌ی آموزشی» category (slug: course). The newest one becomes the featured course,
 * the rest are listed below it. With no product, a "coming soon" card is shown.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$courses = function_exists( 'wc_get_products' ) ? wc_get_products( array(
	'status'   => 'publish',
	'category' => array( 'course' ),
	'limit'    => 12,
	'orderby'  => 'date',
	'order'    => 'DESC',
) ) : array();
$featured = $courses ? array_shift( $courses ) : null;
?>
<main id="content" class="lp">
	<div class="container">

		<header class="lp-hero stage">
			<span class="tag tag--warm">دوره‌ی آموزشی بورس</span>
			<h1>بورس را اصولی یاد بگیر، <span class="hl">بعد تصمیم بگیر</span></h1>
			<p>از الفبای بازار سرمایه تا تحلیل و مدیریت ریسک؛ مرحله‌به‌مرحله و به زبان ساده.</p>
			<div class="lp-hero__cta">
				<a class="btn btn--warm" href="#course"><?php echo $featured ? 'مشاهده‌ی دوره' : 'دوره‌ی بعدی'; ?></a>
				<a class="btn btn--soft" href="#topics">سرفصل‌ها</a>
			</div>
		</header>

		<section id="course" class="section">
			<?php if ( $featured ) : ?>
				<article class="lp-featured cd">
					<a class="lp-featured__media" href="<?php echo esc_url( $featured->get_permalink() ); ?>"><?php echo wp_kses_post( $featured->get_image( 'large' ) ); ?></a>
					<div class="lp-featured__body">
						<h2><?php echo esc_html( $featured->get_name() ); ?></h2>
						<div class="lp-featured__desc"><?php echo wp_kses_post( wpautop( $featured->get_short_description() ) ); ?></div>
						<p class="lp-price"><?php echo wp_kses_post( $featured->get_price_html() ); ?></p>
						<div class="lp-hero__cta">
							<?php if ( $featured->is_purchasable() && $featured->is_in_stock() ) : ?>
								<a class="btn btn--warm" href="<?php echo esc_url( add_query_arg( 'add-to-cart', $featured->get_id(), wc_get_cart_url() ) ); ?>">ثبت‌نام در دوره</a>
							<?php else : ?>
								<span class="btn btn--soft">ثبت‌نام بسته است</span>
							<?php endif; ?>
							<a class="btn btn--soft" href="<?php echo esc_url( $featured->get_permalink() ); ?>">جزئیات کامل</a>
						</div>
					</div>
				</article>
			<?php else : ?>
				<div class="lp-soon cd">
					<h2>دوره‌ی بعدی به‌زودی</h2>
					<p>ثبت‌نام هنوز باز نشده است. برای باخبر شدن از زمان شروع، کانال تلگرام را دنبال کن.</p>
					<a class="btn btn--warm" href="<?php echo esc_url( NEGARESH_TELEGRAM ); ?>" target="_blank" rel="noopener">خبرم کن (کانال تلگرام)</a>
				</div>
			<?php endif; ?>

			<?php if ( $courses ) : ?>
				<h2 class="section__title lp-more">دوره‌های دیگر</h2>
				<div class="lp-grid">
					<?php foreach ( $courses as $c ) : ?>
						<a class="cd hv card" href="<?php echo esc_url( $c->get_permalink() ); ?>">
							<span class="card__media"><?php echo wp_kses_post( $c->get_image( 'medium_large' ) ); ?></span>
							<span class="card__body">
								<span class="card__title"><?php echo esc_html( $c->get_name() ); ?></span>
								<span class="lp-price lp-price--sm"><?php echo wp_kses_post( $c->get_price_html() ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>

		<section id="topics" class="section">
			<div class="section__head"><h2>در این مسیر چه یاد می‌گیری؟</h2></div>
			<div class="lp-grid">
				<?php
				$topics = array(
					array( 'آشنایی با بازار سرمایه', 'بورس و فرابورس، نمادها، کارگزاری و ثبت اولین سفارش.' ),
					array( 'تحلیل بنیادی', 'خواندن صورت‌های مالی و سنجیدن ارزش یک شرکت.' ),
					array( 'تحلیل تکنیکال', 'روند، حمایت و مقاومت، حجم و ابزارهای پرکاربرد نمودار.' ),
					array( 'صندوق‌های سرمایه‌گذاری', 'انواع صندوق، تفاوت ریسک آن‌ها و جایشان در سبد.' ),
					array( 'مدیریت ریسک و سرمایه', 'اندازه‌ی موقعیت، حد ضرر و پرهیز از تمرکز روی یک دارایی.' ),
					array( 'روانشناسی معامله', 'کنترل هیجان و پایبندی به برنامه‌ی معاملاتی.' ),
				);
				foreach ( $topics as $i => $t ) : ?>
					<div class="lp-topic cd">
						<span class="lp-num"><?php echo esc_html( negaresh_num( $i + 1 ) ); ?></span>
						<h3><?php echo esc_html( $t[0] ); ?></h3>
						<p><?php echo esc_html( $t[1] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="section">
			<div class="section__head"><h2>ثبت‌نام در سه قدم</h2></div>
			<div class="lp-grid">
				<div class="lp-topic cd"><span class="lp-num">۱</span><h3>دوره را انتخاب کن</h3><p>سرفصل‌ها، زمان‌بندی و قیمت را در صفحه‌ی دوره بخوان.</p></div>
				<div class="lp-topic cd"><span class="lp-num">۲</span><h3>پرداخت آنلاین</h3><p>ثبت‌نام را از سبد خرید و درگاه پرداخت سایت کامل کن.</p></div>
				<div class="lp-topic cd"><span class="lp-num">۳</span><h3>شروع یادگیری</h3><p>جزئیات دسترسی به دوره را طبق توضیح صفحه‌ی همان دوره دریافت می‌کنی.</p></div>
			</div>
		</section>

		<section class="section lp-faq">
			<div class="section__head"><h2>سؤال‌های پرتکرار</h2></div>
			<details class="cd"><summary>برای شرکت در دوره پیش‌زمینه لازم است؟</summary><p>مسیر دوره از مفاهیم پایه شروع می‌شود. اگر دوره‌ای پیش‌نیاز داشته باشد، در صفحه‌ی همان دوره نوشته می‌شود.</p></details>
			<details class="cd"><summary>دوره سیگنال خرید و فروش می‌دهد؟</summary><p>نه. هدف دوره آموزش روش تصمیم‌گیری است، نه پیشنهاد خرید یا فروش.</p></details>
			<details class="cd"><summary>سؤالم را از کجا بپرسم؟</summary><p>از <a href="<?php echo esc_url( get_permalink( 418 ) ); ?>">صفحه‌ی تماس با ما</a> پیام بده.</p></details>
		</section>

		<p class="lp-risk">سرمایه‌گذاری در بورس با ریسک همراه است. مطالب دوره آموزشی است و سود تضمین‌شده‌ای وعده نمی‌دهد.</p>
	</div>
</main>
<?php
get_footer();
