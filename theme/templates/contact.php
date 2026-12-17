<?php
/**
 * Contact page. The page's own text and links are read from Elementor and kept at the end of the page.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	$W    = negaresh_widgets_data( get_the_ID() );
	$html = '';
	foreach ( $W as $w ) {
		if ( 'text-editor' === $w['type'] && '' !== $w['html'] ) {
			$html .= $w['html'];
		}
	}
	$telegram = '';
	if ( preg_match( '#https?://t\.me/[A-Za-z0-9_]+#', $html, $m ) ) {
		$telegram = $m[0];
	}
	$email = 'info@tradingnotes.ir';
	if ( preg_match( '/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/', $html, $m ) ) {
		$email = $m[0];
	}
	$ways = array();
	if ( $telegram ) {
		$ways[] = array( 'تلگرام', 'پیام مستقیم به پشتیبانی', $telegram, 'tg', true );
	}
	$ways[] = array( 'واتساپ', 'پاسخ‌گویی در ساعات کاری', 'https://wa.me/message/4IHUAQZG366AJ1', 'wa', true );
	$ways[] = array( 'ایمیل', $email, 'mailto:' . $email, 'mail', false );
	$ways[] = array( 'کانال تلگرام', 'تحلیل‌ها و آموزش‌های تازه', NEGARESH_TELEGRAM, 'tg', true );
	$svg = array(
		'tg'   => '<path d="M21 4 3 11l6 2 2 6 3-4 5 3z"/><path d="M9 13l8-6"/>',
		'wa'   => '<path d="M4 20l1.4-4.2A8 8 0 1 1 8.4 19z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 .5c-.8-.4-1.6-1.2-2-2l.5-1-1-2z"/>',
		'mail' => '<path d="M3 6h18v12H3z"/><path d="m3 7 9 6 9-6"/>',
	);
	?>
	<main id="content" class="contact">
		<div class="glow" aria-hidden="true"></div>
		<section class="hub-hero hub-hero--center container">
			<div class="hub-hero__text">
				<?php negaresh_breadcrumbs(); ?>
				<span class="tag tag--warm">ارتباط با ما</span>
				<h1 class="hub-hero__title"><?php the_title(); ?></h1>
				<p class="hub-hero__lead">پیشنهاد، پرسش یا درخواست همکاری داری؟ از هر راهی که راحت‌تری برایمان بنویس.</p>
			</div>
		</section>

		<section class="container section section--tight">
			<div class="grid contact__cards">
				<?php foreach ( $ways as $i => $w ) : ?>
					<a class="cd hv contact-card<?php echo 1 === $i % 2 ? ' contact-card--warm' : ''; ?>" href="<?php echo esc_url( $w[2] ); ?>"<?php echo $w[4] ? ' target="_blank" rel="noopener"' : ''; ?>>
						<span class="icon-tile icon-tile--lg"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $svg[ $w[3] ]; // phpcs:ignore ?></svg></span>
						<span class="contact-card__title"><?php echo esc_html( $w[0] ); ?></span>
						<span class="contact-card__desc"<?php echo 'mail' === $w[3] ? ' dir="ltr"' : ''; ?>><?php echo esc_html( $w[1] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>

		<?php if ( $html ) : ?>
		<section class="container section">
			<div class="cd hub-content prose"><?php echo wp_kses_post( wpautop( preg_replace( '/\sstyle="[^"]*"/i', '', $html ) ) ); // phpcs:ignore ?></div>
		</section>
		<?php endif; ?>

		<section class="container section"><?php negaresh_cta_card( 'cta-card--wide' ); ?></section>
	</main>
<?php endwhile;

get_footer();
