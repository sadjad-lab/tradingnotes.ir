<?php
/**
 * Referral landing for Charisma Partners (page slug: charisma-partners).
 * Every number below comes from charisma.ir/partners and learning.charisma.ir (checked in Dey 1405).
 * When Charisma changes a rate or a condition, update it here.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$ref  = NEGARESH_CHARISMA_REF;
$img  = get_template_directory_uri() . '/assets/partners/';
$rel  = 'target="_blank" rel="sponsored nofollow noopener"';
$rate = array(
	array( 'طرح طلا، نقره، مس، ملک و استاکس', 'مبلغ خرید مشتری', 'تا ۰٫۴٪' ),
	array( 'طرح مگاسود و درآمد ثابت', 'میانگین مانده‌ی سالانه‌ی مشتری', 'تا ۱٪' ),
	array( 'صندوق اهرم، کاریس و هم‌تراز', 'میانگین مانده‌ی سالانه‌ی مشتری', 'تا ۰٫۳۸٪' ),
	array( 'صندوق کهربا و نقران', 'میانگین مانده‌ی سالانه‌ی مشتری', 'تا ۰٫۲۵٪' ),
	array( 'صندوق کارا و کمند', 'میانگین مانده‌ی سالانه‌ی مشتری', 'تا ۰٫۱۳٪' ),
	array( 'خدمات کارگزاری', 'کارمزد کارگزاری مشتری', 'تا ۲۵٪' ),
);
?>
<main id="content" class="lp cp">
	<div class="container">

		<header class="cp-hero">
			<div class="cp-hero__text">
				<h1><span>معرفی کن، کمیسیون بگیر</span> <span>با <span class="hl">کاریزما پارتنرز</span></span></h1>
				<p>لینک اختصاصی‌ات را بساز و طرح‌ها، صندوق‌ها و خدمات کارگزاری کاریزما را معرفی کن. برای هر مشتری تازه‌ای که فعال شود، تا <b>۳۰۰ هزار تومان</b> پاداش می‌گیری و از فعالیت‌های بعدی‌اش هم کمیسیون حساب می‌شود.</p>
				<div class="lp-hero__cta">
					<a class="btn btn--warm" href="<?php echo esc_url( $ref ); ?>" <?php echo $rel; // phpcs:ignore ?>>ثبت‌نام و شروع همکاری</a>
					<a class="btn btn--soft" href="#rates">نرخ کمیسیون‌ها</a>
				</div>
				<p class="cp-note">این لینک معرفی ماست؛ اگر با آن ثبت‌نام کنی، نگرش معامله‌گر از کاریزما پاداش می‌گیرد.</p>
			</div>
			<img class="cp-hero__img" src="<?php echo esc_url( $img . 'hero.svg' ); ?>" width="647" height="487" alt="تصویر کاریزما پارتنرز: صندوق، نمودار و سکه‌ها" fetchpriority="high">
		</header>

		<section class="section">
			<div class="section__head"><h2>درآمد از دو جا می‌آید</h2></div>
			<div class="cp-two">
				<div class="cp-pay cd">
					<h3>پاداش معرفی</h3>
					<p class="cp-pay__num">تا ۳۰۰٬۰۰۰ <small>تومان برای هر مشتری فعال</small></p>
					<p>بخشی از آن با کامل شدن احراز هویت مشتری و بخش دیگر با اولین تراکنش مالی او ثبت می‌شود. ده مشتری فعال یعنی تا ۳ میلیون تومان.</p>
				</div>
				<div class="cp-pay cd">
					<h3>کمیسیون فعالیت مشتری</h3>
					<p class="cp-pay__num">تا ۱٪ <small>بسته به محصول و سطح همکاری</small></p>
					<p>برای نمونه، اگر مشتری ۱۰۰ میلیون تومان طرح طلا بخرد، سقف کمیسیون آن خرید ۴۰۰ هزار تومان است.</p>
				</div>
			</div>
			<?php echo negaresh_partner_banner( 'reward' ); // phpcs:ignore ?>
		</section>

		<section id="rates" class="section">
			<div class="section__head"><h2>سقف کمیسیون هر محصول</h2><p>نرخ دقیق به سطح همکاری تو بستگی دارد و در پنل پارتنرز دیده می‌شود.</p></div>
			<div class="cp-table cd">
				<table>
					<thead><tr><th scope="col">محصول</th><th scope="col">مبنای محاسبه</th><th scope="col">سقف</th></tr></thead>
					<tbody>
						<?php foreach ( $rate as $r ) : ?>
							<tr><th scope="row"><?php echo esc_html( $r[0] ); ?></th><td><?php echo esc_html( $r[1] ); ?></td><td class="cp-table__max"><?php echo esc_html( $r[2] ); ?></td></tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<p class="cp-note cp-note--center">نرخ‌ها در دی ۱۴۰۵ از <a href="https://charisma.ir/partners" target="_blank" rel="nofollow noopener">صفحه‌ی رسمی کاریزما پارتنرز</a> برداشته شده‌اند و ممکن است تغییر کنند.</p>
		</section>

		<section id="start" class="section">
			<div class="section__head"><h2>از ثبت‌نام تا اولین معرفی</h2></div>
			<ol class="cp-steps">
				<li><b>ثبت‌نام و احراز هویت</b><span>با لینک همین صفحه در کاریزما ثبت‌نام کن و احراز هویتت را کامل کن.</span></li>
				<li><b>ورود به بخش پارتنرز</b><span>در اپلیکیشن کاریزما «پارتنرز» را باز کن و مسیر سرمایه یا بیمه را انتخاب کن.</span></li>
				<li><b>ساخت لینک اختصاصی</b><span>یک لینک کلی یا لینک یک محصول مشخص بساز. برای هر کانال، لینک جدا بساز.</span></li>
				<li><b>معرفی و پیگیری</b><span>لینک را بفرست و کلیک‌ها، ثبت‌نام‌ها و درآمدت را در پنل ببین.</span></li>
			</ol>
			<div class="cp-cta"><a class="btn btn--warm" href="<?php echo esc_url( $ref ); ?>" <?php echo $rel; // phpcs:ignore ?>>ثبت‌نام و شروع همکاری</a></div>
		</section>

		<section class="section">
			<div class="section__head"><h2>سه سطح همکاری</h2><p>این بخش را پیش از شروع بخوان، چون زمان دریافت کمیسیون به سطح تو بستگی دارد.</p></div>
			<div class="cp-table cd">
				<table>
					<thead><tr><th scope="col">امکان</th><th scope="col">مارکتر</th><th scope="col">پارتنر</th><th scope="col">پارتنر پرایم</th></tr></thead>
					<tbody>
						<tr><th scope="row">پاداش معرفی</th><td>دارد</td><td>دارد</td><td>دارد</td></tr>
						<tr><th scope="row">دریافت کمیسیون مشتری مستقیم</th><td>بعد از ارتقا</td><td>دارد</td><td>دارد، با نرخ بالاتر</td></tr>
						<tr><th scope="row">تقسیم کمیسیون با مشتری</th><td>ندارد</td><td>دارد</td><td>دارد</td></tr>
						<tr><th scope="row">کمیسیون مشتری لایه‌ی دوم</th><td>ندارد</td><td>ندارد</td><td>دارد</td></tr>
					</tbody>
				</table>
			</div>
			<div class="cp-callout"><b>همه از سطح مارکتر شروع می‌کنند.</b> در این سطح کمیسیون‌ها حساب و ذخیره می‌شوند، ولی بعد از ارتقا به پارتنر قابل دریافت‌اند. برای ارتقا یکی از این سه کافی است: ۱۵ مشتری احرازشده، ۷ مشتری فعال یا یک میلیون تومان کمیسیون ساخته‌شده؛ به‌علاوه‌ی امضای الکترونیکی قرارداد.</div>
		</section>

		<section class="section">
			<div class="section__head"><h2>ابزارهای پنل پارتنرز</h2></div>
			<div class="cp-tools">
				<?php
				$tools = array(
					array( 'tool-link', 'لینک اختصاصی', 'برای معرفی کلی یا یک محصول مشخص، با تعیین مدت اعتبار.' ),
					array( 'tool-report', 'گزارش عملکرد', 'کلیک، ثبت‌نام، فعالیت مشتری و درآمد در بازه‌ی زمانی دلخواه.' ),
					array( 'tool-share', 'تقسیم کمیسیون', 'بخشی از کمیسیونت را به مشتری بده؛ از سطح پارتنر به بالا.' ),
					array( 'tool-assistant', 'دستیار هوشمند', 'برای شناخت محصول‌ها و آماده شدن برای معرفی.' ),
				);
				foreach ( $tools as $t ) : ?>
					<div class="cp-tool">
						<img src="<?php echo esc_url( $img . $t[0] . '.svg' ); ?>" width="125" height="100" alt="" loading="lazy" decoding="async">
						<h3><?php echo esc_html( $t[1] ); ?></h3>
						<p><?php echo esc_html( $t[2] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
			<?php echo negaresh_partner_banner( 'income' ); // phpcs:ignore ?>
		</section>

		<section class="section lp-faq">
			<div class="section__head"><h2>پیش از شروع بدان</h2></div>
			<details class="cd"><summary>کلیک روی لینک یا ثبت‌نام مشتری برای پاداش کافی است؟</summary><p>نه. مشتری باید تازه باشد، با لینک تو ثبت‌نام کند و احراز هویت و اولین تراکنش مالی‌اش را انجام دهد.</p></details>
			<details class="cd"><summary>درآمد چطور به دستم می‌رسد؟</summary><p>مبالغ آزادشده به طرح درآمد ثابت پارتنرز منتقل می‌شود و سود روزشمار می‌گیرد. وقتی موجودی به حداقل برداشت برسد، می‌توانی آن را به شبای خودت بفرستی. حداقل برداشت را در پنل ببین.</p></details>
			<details class="cd"><summary>مشتری معرفی‌شده همیشه به نام من می‌ماند؟</summary><p>اگر مشتری شش ماه پشت سر هم هیچ تراکنش مالی کارمزددار نداشته باشد، انتساب او به تو غیرفعال می‌شود.</p></details>
			<details class="cd"><summary>فرق پارتنرز سرمایه و پارتنرز بیمه چیست؟</summary><p>در مسیر سرمایه، طرح‌ها، صندوق‌ها و خدمات کارگزاری را معرفی می‌کنی و در مسیر بیمه، بیمه‌نامه‌ها را. قرارداد، کمیسیون و تسویه‌ی هر مسیر جداست و عضویت در یکی به معنی عضویت در دیگری نیست.</p></details>
			<details class="cd"><summary>این صفحه، صفحه‌ی رسمی کاریزماست؟</summary><p>نه. این صفحه را نگرش معامله‌گر برای معرفی همکاری نوشته است. شرایط نهایی همان است که در پنل و قرارداد کاریزما می‌بینی.</p></details>
		</section>

		<section class="section cp-end cd">
			<h2>اولین لینکت را امروز بساز</h2>
			<p>ثبت‌نام و احراز هویت را کامل کن، بعد در اپلیکیشن کاریزما وارد بخش پارتنرز شو.</p>
			<a class="btn btn--warm" href="<?php echo esc_url( $ref ); ?>" <?php echo $rel; // phpcs:ignore ?>>ثبت‌نام و شروع همکاری</a>
		</section>

		<p class="lp-risk">درآمد هر نفر به تعداد و فعالیت مشتریانش بستگی دارد و تضمینی نیست. سرمایه‌گذاری با ریسک همراه است؛ هنگام معرفی محصول‌ها، سود قطعی وعده نده.</p>
	</div>
</main>
<?php
get_footer();
