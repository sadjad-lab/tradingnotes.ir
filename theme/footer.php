<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// Footer links: every hub page stays linked site-wide (good for crawling), shown as compact glass chips.
$links = array(
	array( 'آموزش بازارهای مالی', '/آموزش-مالی/' ),
	array( 'ورود به بورس', '/bourse/' ),
	array( 'ارز دیجیتال', '/آموزش-جامع-ارز-دیجیتال/' ),
	array( 'فارکس', '/forex/' ),
	array( 'تحلیل تکنیکال', '/آموزش-تحلیل-تکنیکال/' ),
	array( 'اقتصاد', '/اقتصاد-به-زبان-ساده/' ),
	array( 'روانشناسی معامله', '/روانشناسی-معامله-گری/' ),
	array( 'صندوق‌های سرمایه‌گذاری', '/funds/' ),
	array( 'آموزش صندوق‌ها', '/آموزش-صندوق-های-سرمایه-گذاری/' ),
	array( 'دوره‌های آموزشی', '/shop/' ),
	array( 'تحلیل فنی بازار', '/تحلیل/' ),
	array( 'تماس با ما', '/تماس-با-ما/' ),
);
?>
</div><!-- .wrap -->
<footer class="ft">
	<div class="container">
		<div class="ft__shell">
			<div class="ft__top">
				<a class="brand ft__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">نگرش <span>معامله‌گر</span></a>
				<p class="ft__tag">نشریه‌ی آموزشی بازارهای مالی؛ ساده و بی‌اغراق</p>
			</div>

			<div class="ft__actions">
				<a class="glass-btn glass-btn--icon" href="<?php echo esc_url( NEGARESH_TELEGRAM ); ?>" target="_blank" rel="noopener" aria-label="کانال تلگرام"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 4 3 11l6 2 2 6 3-4 5 3z"/><path d="M9 13l8-6"/></svg></a>
				<a class="glass-btn glass-btn--icon" href="https://wa.me/message/4IHUAQZG366AJ1" target="_blank" rel="noopener" aria-label="واتساپ"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.4-4.2A8 8 0 1 1 8.4 19z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 .5c-.8-.4-1.6-1.2-2-2l.5-1-1-2z"/></svg></a>
				<a class="glass-btn glass-btn--icon" href="mailto:info@tradingnotes.ir" aria-label="ایمیل"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18v12H3z"/><path d="m3 7 9 6 9-6"/></svg></a>
				<a class="glass-btn glass-btn--icon" href="https://t.me/tradingnotes_ir" target="_blank" rel="noopener" aria-label="تلگرام نگرش معامله‌گر"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 4 3 11l6 2 2 6 3-4 5 3z"/><path d="M9 13l8-6"/></svg></a>
				<a class="glass-btn glass-btn--icon" href="https://www.instagram.com/tradingnotes.ir/" target="_blank" rel="noopener" aria-label="اینستاگرام"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6" fill="currentColor"/></svg></a>
				<a class="glass-btn glass-btn--icon" href="https://www.linkedin.com/company/tradingnotes/" target="_blank" rel="noopener" aria-label="لینکدین"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.5 9.5v8M6.5 6.2v.1M10.5 17.5v-8M10.5 12.8c0-2 1.4-3.3 3.1-3.3s2.9 1.1 2.9 3.2v4.8"/><rect x="3" y="3" width="18" height="18" rx="4"/></svg></a>
				<a class="glass-btn glass-btn--warm" href="<?php echo esc_url( NEGARESH_TELEGRAM ); ?>" target="_blank" rel="noopener">عضویت در کانال تلگرام</a>
			</div>

			<nav class="ft__nav" aria-label="پیوندهای سایت">
				<?php foreach ( $links as $l ) : ?>
					<a class="glass-btn glass-btn--chip" href="<?php echo esc_url( home_url( $l[1] ) ); ?>"><?php echo esc_html( $l[0] ); ?></a>
				<?php endforeach; ?>
				<a class="glass-btn glass-btn--chip" href="https://www.chotqe.ir/">چتکه</a>
			</nav>

			<div class="ft__bottom">
				<div class="ft__badges">
					<img src="<?php echo esc_url( content_url( '/uploads/2024/07/enamad_logo-1.webp' ) ); ?>" alt="نماد اعتماد الکترونیکی" width="44" height="44" loading="lazy">
					<img src="<?php echo esc_url( content_url( '/uploads/2024/07/samandehi-ezgif.com-png-to-webp-converter-1.webp' ) ); ?>" alt="نماد ساماندهی" width="44" height="44" loading="lazy">
				</div>
				<p class="ft__legal">محتوای این سایت صرفاً آموزشی است و توصیه‌ی سرمایه‌گذاری یا پیشنهاد خرید و فروش نیست.<br>© <?php echo esc_html( negaresh_jyear() ); ?> نگرش معامله‌گر · <a href="mailto:info@tradingnotes.ir" dir="ltr">info@tradingnotes.ir</a></p>
			</div>
		</div>
	</div>
</footer>
<button type="button" class="to-top" id="to-top" aria-label="بازگشت به بالا" hidden><?php echo negaresh_icon( 'arrow', 20, '#fff' ); // phpcs:ignore ?></button>
<?php wp_footer(); ?>
</body>
</html>
