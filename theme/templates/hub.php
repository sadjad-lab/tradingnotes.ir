<?php
/**
 * Hub page template (menu pages: آموزش مالی، آموزش صندوق‌ها، تحلیل فنی).
 *
 * Content stays editable in Elementor: cards, links and the SEO text are read from the page itself
 * and re-presented in the new design, so nothing is lost and nothing is hard-coded twice.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	$cfg = negaresh_hub_config( get_the_ID() );
	$W   = negaresh_widgets( apply_filters( 'the_content', get_the_content() ) );

	$last_box = -1;
	foreach ( $W as $i => $w ) {
		if ( in_array( $w['type'], array( 'ahoora_services_box', 'image-box', 'icon-box' ), true ) ) {
			$last_box = $i;
		}
	}

	$lead     = '';
	$titles   = array();
	$cards    = array();
	$chips    = array();
	$services = array();
	$cta      = null;
	$content  = array();

	foreach ( $W as $i => $w ) {
		switch ( $w['type'] ) {
			case 'ahura_colorful_title':
				$titles[] = $w['text'];
				break;
			case 'text-editor':
				if ( '' === $lead && $w['len'] < 100 ) {
					$lead = $w['text'];
				} elseif ( $w['len'] >= 100 && $i > $last_box ) {
					$content[] = array( 'kind' => 'html', 'html' => $w['html'] );
				}
				break;
			case 'ahoora_services_box':
				$cards[] = array( 'title' => $w['title'] ? $w['title'] : $w['text'], 'desc' => $w['desc'], 'href' => negaresh_valid_href( $w['href'] ) );
				break;
			case 'image-box':
				if ( '' !== $w['href'] ) {
					$cards[] = array( 'title' => $w['title'] ? $w['title'] : $w['text'], 'desc' => '', 'href' => negaresh_valid_href( $w['href'] ) );
				} else {
					$chips[] = $w['title'] ? $w['title'] : $w['text'];
				}
				break;
			case 'icon-box':
				$services[] = array( 'title' => $w['title'], 'desc' => $w['desc'] );
				break;
			case 'button':
				$href = negaresh_valid_href( $w['href'] );
				if ( '' === $href ) {
					break;
				}
				if ( $i < $last_box ) {
					$cta = array( 'text' => $w['text'], 'href' => $href );
				} else {
					$content[] = array( 'kind' => 'button', 'text' => $w['text'], 'href' => $href );
				}
				break;
			case 'heading':
				if ( $i > $last_box && '' !== $w['text'] ) {
					$content[] = array( 'kind' => 'h2', 'text' => $w['text'] );
				}
				break;
		}
	}

	$h1 = ( 'colorful0' === $cfg['h1'] && ! empty( $titles[0] ) ) ? $titles[0] : get_the_title();

	$posts = array();
	if ( ! empty( $cfg['posts_cats'] ) ) {
		$q     = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 6, 'category__in' => $cfg['posts_cats'], 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
		$posts = $q->posts;
	}
	?>
	<main id="content" class="hub">
		<div class="glow" aria-hidden="true"></div>

		<section class="hero container hub__hero">
			<span class="tag tag--soft"><?php echo esc_html( $cfg['eyebrow'] ); ?></span>
			<h1 class="hero__title hub__title"><?php echo esc_html( $h1 ); ?></h1>
			<?php if ( $lead ) : ?><p class="hero__sub"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			<form class="search gl" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo negaresh_icon( 'search', 22, '#526074' ); // phpcs:ignore ?>
				<input type="search" name="s" placeholder="جستجو در مقاله‌ها" aria-label="جستجوی مقالات" required>
				<button type="submit" class="btn btn--primary">جستجو</button>
			</form>
		</section>

		<?php if ( $cards ) : ?>
		<section class="container section">
			<?php if ( ! empty( $cfg['cards_title'] ) ) : ?><div class="section__head"><div><h2><?php echo esc_html( $cfg['cards_title'] ); ?></h2></div></div><?php endif; ?>
			<div class="grid hub__cards<?php echo ( count( $cards ) % 4 && 0 === count( $cards ) % 3 ) ? ' hub__cards--3' : ''; ?>">
				<?php foreach ( $cards as $c ) :
					$tag = $c['href'] ? 'a' : 'div';
					?>
					<<?php echo $tag; // phpcs:ignore ?> <?php echo $c['href'] ? 'href="' . esc_url( $c['href'] ) . '"' : ''; ?> class="cd<?php echo $c['href'] ? ' hv' : ''; ?> hub-card">
						<span class="icon-tile icon-tile--lg"><?php echo negaresh_icon( negaresh_icon_for_text( $c['title'] ), 26 ); // phpcs:ignore ?></span>
						<span class="hub-card__title"><?php echo esc_html( $c['title'] ); ?></span>
						<?php if ( $c['desc'] ) : ?><span class="hub-card__desc"><?php echo esc_html( $c['desc'] ); ?></span><?php endif; ?>
					</<?php echo $tag; // phpcs:ignore ?>>
				<?php endforeach; ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( $chips ) : ?>
		<section class="container section">
			<div class="section__head"><div><h2><?php echo esc_html( ! empty( $cfg['chips_title'] ) ? $cfg['chips_title'] : '' ); ?></h2></div>
				<?php if ( $cta ) : ?><a class="btn btn--primary" href="<?php echo esc_url( $cta['href'] ); ?>" rel="nofollow sponsored noopener" target="_blank"><?php echo esc_html( $cta['text'] ); ?></a><?php endif; ?>
			</div>
			<div class="hub__chips"><?php foreach ( $chips as $c ) : ?><span class="chip chip--lg"><?php echo esc_html( $c ); ?></span><?php endforeach; ?></div>
		</section>
		<?php endif; ?>

		<?php if ( $services ) : ?>
		<section class="container section">
			<div class="grid hub__services">
				<?php foreach ( $services as $s ) : ?>
					<div class="cd hub-card hub-card--static">
						<span class="hub-card__title"><?php echo esc_html( $s['title'] ); ?></span>
						<?php if ( $s['desc'] ) : ?><span class="hub-card__desc"><?php echo esc_html( $s['desc'] ); ?></span><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( $posts ) : ?>
		<section class="container section">
			<div class="section__head"><div><h2><?php echo esc_html( $cfg['posts_title'] ); ?></h2></div></div>
			<div class="grid grid--cards"><?php foreach ( $posts as $p ) { negaresh_card( $p->ID ); } ?></div>
		</section>
		<?php endif; ?>

		<?php if ( $content ) : ?>
		<section class="container section">
			<div class="cd hub-content prose">
				<?php foreach ( $content as $b ) :
					if ( 'html' === $b['kind'] ) {
						echo wp_kses_post( preg_replace( '/\sstyle="[^"]*"/i', '', $b['html'] ) ); // phpcs:ignore
					} elseif ( 'h2' === $b['kind'] ) {
						echo '<h2>' . esc_html( $b['text'] ) . '</h2>';
					} elseif ( 'button' === $b['kind'] ) {
						echo '<p><a class="btn btn--soft" href="' . esc_url( $b['href'] ) . '">' . esc_html( $b['text'] ) . '</a></p>';
					}
				endforeach; ?>
			</div>
		</section>
		<?php endif; ?>
	</main>
<?php endwhile;

get_footer();
