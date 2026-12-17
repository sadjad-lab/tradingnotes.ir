<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$learn = array(
	array( 'آموزش بازارهای مالی', '/آموزش-مالی/' ),
	array( 'ورود به بورس', '/bourse/' ),
	array( 'آموزش ارز دیجیتال', '/آموزش-جامع-ارز-دیجیتال/' ),
	array( 'آموزش فارکس', '/forex/' ),
	array( 'تحلیل تکنیکال', '/آموزش-تحلیل-تکنیکال/' ),
	array( 'اقتصاد به زبان ساده', '/اقتصاد-به-زبان-ساده/' ),
	array( 'روانشناسی معامله‌گری', '/روانشناسی-معامله-گری/' ),
);
$funds = array(
	array( 'صندوق‌های سرمایه‌گذاری', '/funds/' ),
	array( 'آموزش صندوق‌ها', '/آموزش-صندوق-های-سرمایه-گذاری/' ),
	array( 'دوره‌های آموزشی', '/shop/' ),
	array( 'تحلیل فنی بازار', '/تحلیل/' ),
);
$topics = array( 88, 22, 46, 33, 149, 61 );
?>
</div><!-- .wrap -->
<footer class="site-footer">
	<div class="container site-footer__top">
		<?php negaresh_cta_card( 'cta-card--wide' ); ?>
	</div>

	<div class="container site-footer__in">
		<div class="site-footer__brand">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">نگرش <span>معامله‌گر</span></a>
			<p>نشریه‌ی آموزشی بازارهای مالی؛ بورس، ارز دیجیتال، فارکس، تحلیل تکنیکال، اقتصاد و روانشناسی معامله، ساده و بی‌اغراق.</p>
			<div class="social" aria-label="راه‌های ارتباطی">
				<a href="<?php echo esc_url( NEGARESH_TELEGRAM ); ?>" target="_blank" rel="noopener" aria-label="کانال تلگرام"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 4 3 11l6 2 2 6 3-4 5 3z"/><path d="M9 13l8-6"/></svg></a>
				<a href="https://wa.me/message/4IHUAQZG366AJ1" target="_blank" rel="noopener" aria-label="واتساپ"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.4-4.2A8 8 0 1 1 8.4 19z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 .5c-.8-.4-1.6-1.2-2-2l.5-1-1-2z"/></svg></a>
				<a href="mailto:info@tradingnotes.ir" aria-label="ایمیل"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18v12H3z"/><path d="m3 7 9 6 9-6"/></svg></a>
			</div>
		</div>

		<div class="site-footer__cols">
			<nav class="site-footer__col" aria-label="آموزش‌ها">
				<b>آموزش‌ها</b>
				<?php foreach ( $learn as $l ) : ?><a href="<?php echo esc_url( home_url( $l[1] ) ); ?>"><?php echo esc_html( $l[0] ); ?></a><?php endforeach; ?>
			</nav>
			<nav class="site-footer__col" aria-label="صندوق‌ها و تحلیل">
				<b>صندوق‌ها و تحلیل</b>
				<?php foreach ( $funds as $l ) : ?><a href="<?php echo esc_url( home_url( $l[1] ) ); ?>"><?php echo esc_html( $l[0] ); ?></a><?php endforeach; ?>
				<a href="https://www.chotqe.ir/">چتکه؛ ماشین‌حساب مالی</a>
			</nav>
			<nav class="site-footer__col" aria-label="موضوعات">
				<b>موضوعات</b>
				<?php foreach ( $topics as $id ) : $t = get_term( $id, 'category' ); if ( $t && ! is_wp_error( $t ) ) : ?>
					<a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
				<?php endif; endforeach; ?>
			</nav>
			<div class="site-footer__col">
				<b>ارتباط با ما</b>
				<a href="<?php echo esc_url( home_url( '/تماس-با-ما/' ) ); ?>">صفحه‌ی تماس</a>
				<a href="https://wa.me/message/4IHUAQZG366AJ1" target="_blank" rel="noopener">واتساپ <span dir="ltr">014145335171</span></a>
				<a href="mailto:info@tradingnotes.ir" dir="ltr">info@tradingnotes.ir</a>
				<span>ایران</span>
			</div>
		</div>

		<div class="site-footer__badges">
			<img src="<?php echo esc_url( content_url( '/uploads/2024/07/enamad_logo-1.webp' ) ); ?>" alt="نماد اعتماد الکترونیکی" width="80" height="80" loading="lazy">
			<img src="<?php echo esc_url( content_url( '/uploads/2024/07/samandehi-ezgif.com-png-to-webp-converter-1.webp' ) ); ?>" alt="نماد ساماندهی" width="80" height="80" loading="lazy">
		</div>

		<div class="site-footer__legal">محتوای این سایت صرفاً آموزشی است و توصیه‌ی سرمایه‌گذاری یا پیشنهاد خرید و فروش نیست. © <?php echo esc_html( negaresh_jyear() ); ?> نگرش معامله‌گر</div>
	</div>
</footer>
<button type="button" class="to-top" id="to-top" aria-label="بازگشت به بالا" hidden><?php echo negaresh_icon( 'arrow', 20, '#fff' ); // phpcs:ignore ?></button>
<?php wp_footer(); ?>
</body>
</html>
