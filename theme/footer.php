<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$cats = array( 88, 22, 33, 149 );
?>
</div><!-- .wrap -->
<footer class="site-footer">
	<div class="container site-footer__in">
		<div class="site-footer__cols">
			<div class="site-footer__brand">
				<span class="brand">نگرش <span>معامله‌گر</span></span>
				<p>نشریه‌ی آموزشی بازارهای مالی؛ بورس، ارز دیجیتال، فارکس، تحلیل تکنیکال، اقتصاد و روانشناسی معامله.</p>
			</div>
			<div class="site-footer__col">
				<b>موضوعات</b>
				<?php foreach ( $cats as $id ) : $t = get_term( $id, 'category' ); if ( $t && ! is_wp_error( $t ) ) : ?>
					<a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
				<?php endif; endforeach; ?>
			</div>
			<div class="site-footer__col">
				<b>منابع</b>
				<a href="<?php echo esc_url( home_url( '/آموزش-مالی/' ) ); ?>">مطالب آموزشی</a>
				<a href="<?php echo esc_url( home_url( '/تحلیل/' ) ); ?>">تحلیل تکنیکال بازارها</a>
				<a href="https://www.chotqe.ir/">چتکه</a>
			</div>
			<div class="site-footer__col">
				<b>ارتباط</b>
				<a href="<?php echo esc_url( home_url( '/تماس-با-ما/' ) ); ?>">تماس با ما</a>
				<a href="https://wa.me/message/4IHUAQZG366AJ1" rel="noopener" target="_blank">واتساپ: <span dir="ltr">014145335171</span></a>
				<a href="mailto:info@tradingnotes.ir" dir="ltr">info@tradingnotes.ir</a>
				<a href="https://t.me/aTraderNotesChannel" rel="noopener" target="_blank">کانال تلگرام</a>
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
<?php wp_footer(); ?>
</body>
</html>
