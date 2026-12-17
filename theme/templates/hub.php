<?php
/**
 * Topic / hub pages (آموزش مالی، آموزش صندوق‌ها، تحلیل فنی، بورس، ارز دیجیتال، فارکس …).
 *
 * Content stays editable in Elementor: cards, links and the SEO text are read from the page's saved
 * data and presented in the new design. The SEO text always sits at the END of the page.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	$cfg = negaresh_hub_config( get_the_ID() );
	$W   = negaresh_widgets_data( get_the_ID() );

	$first_box = PHP_INT_MAX;
	$last_box  = -1;
	foreach ( $W as $i => $w ) {
		if ( in_array( $w['type'], array( 'ahoora_services_box', 'image-box', 'icon-box', 'ahura_information_box_1', 'ahura_information_box_2', 'ahura_information_box_3' ), true ) ) {
			$first_box = min( $first_box, $i );
			$last_box  = $i;
		}
	}

	$lead     = '';
	$cards    = array();
	$chips    = array();
	$services = array();
	$cta      = null;
	$content  = array();

	foreach ( $W as $i => $w ) {
		switch ( $w['type'] ) {
			case 'text-editor':
				$is_shortcode = (bool) preg_match( '/^\s*\[[a-z0-9_]+[^\]]*\]\s*$/is', wp_strip_all_tags( $w['html'] ) );
				if ( '' === $lead && $w['len'] < 100 && ! $is_shortcode ) {
					$lead = $w['text'];
				} elseif ( $w['len'] >= 100 || $is_shortcode ) {
					$content[] = array( 'kind' => $is_shortcode ? 'shortcode' : 'html', 'html' => $w['html'] );
				}
				break;
			case 'ahoora_services_box':
				$cards[] = array( 'title' => $w['title'], 'desc' => $w['desc'], 'href' => negaresh_valid_href( $w['href'] ) );
				break;
			case 'image-box':
				if ( '' !== $w['href'] ) {
					$cards[] = array( 'title' => $w['title'], 'desc' => $w['desc'], 'href' => negaresh_valid_href( $w['href'] ) );
				} else {
					$chips[] = $w['title'];
				}
				break;
			case 'icon-box':
			case 'ahura_information_box_1':
			case 'ahura_information_box_2':
			case 'ahura_information_box_3':
				$services[] = array( 'title' => $w['title'], 'desc' => $w['desc'] );
				break;
			case 'button':
				$href = negaresh_valid_href( $w['href'] );
				if ( '' === $href ) {
					break;
				}
				if ( $i > $first_box && $i < $last_box ) {
					$cta = array( 'text' => $w['title'], 'href' => $href );
				} else {
					$content[] = array( 'kind' => 'button', 'text' => $w['title'], 'href' => $href );
				}
				break;
			case 'heading':
				if ( '' !== $w['title'] ) {
					$content[] = array( 'kind' => 'h2', 'text' => preg_replace( '/\s+/u', ' ', $w['title'] ) );
				}
				break;
		}
	}

	// Elementor keeps a desktop and a mobile copy of some blocks; show each block once.
	$seen    = array();
	$content = array_values( array_filter( $content, function ( $b ) use ( &$seen ) {
		$key = md5( ( isset( $b['html'] ) ? $b['html'] : '' ) . ( isset( $b['text'] ) ? $b['text'] : '' ) . $b['kind'] . ( isset( $b['href'] ) ? $b['href'] : '' ) );
		if ( isset( $seen[ $key ] ) ) {
			return false;
		}
		$seen[ $key ] = true;
		return true;
	} ) );

	$h1 = $cfg['h1'] ? $cfg['h1'] : get_the_title();

	// Article groups. The first group's newest article becomes the featured spotlight.
	$groups   = array();
	$featured = null;
	$stat_cat = null;
	foreach ( $cfg['groups'] as $g ) {
		$q     = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 12, 'category__in' => $g[1], 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
		$posts = $q->posts;
		if ( ! $posts ) {
			continue;
		}
		if ( null === $featured ) {
			$featured = array_shift( $posts );
			$stat_cat = get_term( $g[1][0], 'category' );
		}
		if ( $posts ) {
			$groups[] = array( $g[0], $posts, get_category_link( $g[1][0] ) );
		}
	}
	$art = isset( $cfg['art'] ) ? $cfg['art'] : 'orbit';
	?>
	<main id="content" class="hub">
		<div class="glow" aria-hidden="true"></div>

		<section class="hub-hero container">
			<div class="hub-hero__text">
				<?php negaresh_breadcrumbs(); ?>
				<span class="tag tag--warm"><?php echo esc_html( $cfg['eyebrow'] ); ?></span>
				<h1 class="hub-hero__title"><?php echo esc_html( $h1 ); ?></h1>
				<?php if ( $lead ) : ?><p class="hub-hero__lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
				<div class="hub-stats">
					<?php if ( $stat_cat && ! is_wp_error( $stat_cat ) ) : ?><span class="stat"><b><?php echo esc_html( number_format_i18n( (int) $stat_cat->count ) ); ?></b> مقاله‌ی آموزشی</span><?php endif; ?>
					<?php if ( $featured ) : ?><span class="stat">آخرین به‌روزرسانی: <b><?php echo esc_html( negaresh_post_date( $featured ) ); ?></b></span><?php endif; ?>
				</div>
				<form class="search gl" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo negaresh_icon( 'search', 22, '#526074' ); // phpcs:ignore ?>
					<input type="search" name="s" placeholder="جستجو در مقاله‌ها" aria-label="جستجوی مقالات" required>
					<button type="submit" class="btn btn--primary">جستجو</button>
				</form>
			</div>
			<div class="hub-hero__art" aria-hidden="true"><?php echo negaresh_art( $art ); // phpcs:ignore ?></div>
		</section>

		<?php if ( $featured ) :
			$fc = negaresh_primary_category( $featured->ID );
			?>
		<section class="container section section--tight">
			<a href="<?php echo esc_url( get_permalink( $featured ) ); ?>" class="cd hv spotlight">
				<span class="spotlight__media"><?php echo has_post_thumbnail( $featured ) ? get_the_post_thumbnail( $featured, 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ) : ''; // phpcs:ignore ?></span>
				<span class="spotlight__body">
					<span class="tag tag--warm">تازه‌ترین مقاله<?php echo $fc ? ' · ' . esc_html( $fc->name ) : ''; ?></span>
					<span class="spotlight__title"><?php echo esc_html( get_the_title( $featured ) ); ?></span>
					<span class="spotlight__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $featured ) ), 28, '…' ) ); ?></span>
					<span class="meta"><?php echo esc_html( negaresh_post_date( $featured ) ); ?> · <?php echo esc_html( number_format_i18n( negaresh_reading_minutes( $featured->ID ) ) ); ?> دقیقه مطالعه</span>
					<span class="link">خواندن مقاله ←</span>
				</span>
			</a>
		</section>
		<?php endif; ?>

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
				<?php if ( $cta ) : ?><a class="btn btn--warm" href="<?php echo esc_url( $cta['href'] ); ?>" rel="sponsored nofollow noopener" target="_blank"><?php echo esc_html( $cta['text'] ); ?></a><?php endif; ?>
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

		<?php foreach ( $groups as $g ) : ?>
		<section class="container section">
			<div class="section__head"><div><h2><?php echo esc_html( $g[0] ); ?></h2></div><a class="btn btn--soft" href="<?php echo esc_url( $g[2] ); ?>">همه مقاله‌ها ←</a></div>
			<div class="grid grid--cards"><?php foreach ( $g[1] as $p ) { negaresh_card( $p->ID ); } ?></div>
		</section>
		<?php endforeach; ?>

		<section class="container section">
			<div class="section__head"><div><h2>موضوع‌های دیگر</h2><p>از یک بازار به بازار بعدی؛ هر کدام مسیر یادگیری خودش را دارد.</p></div></div>
			<div class="hub__chips">
				<?php foreach ( array( 88, 22, 46, 33, 149, 61, 48, 36 ) as $tid ) : $t = get_term( $tid, 'category' ); if ( $t && ! is_wp_error( $t ) ) : ?>
					<a class="chip chip--lg" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
				<?php endif; endforeach; ?>
			</div>
		</section>

		<section class="container section"><?php negaresh_cta_card( 'cta-card--wide' ); ?></section>

		<?php if ( $content ) : ?>
		<section class="container section hub__seo">
			<div class="cd hub-content prose">
				<?php foreach ( $content as $b ) :
					if ( 'html' === $b['kind'] ) {
						echo wp_kses_post( wpautop( preg_replace( '/\sstyle="[^"]*"/i', '', $b['html'] ) ) ); // phpcs:ignore
					} elseif ( 'shortcode' === $b['kind'] ) {
						echo '<div class="hub-embed">' . do_shortcode( $b['html'] ) . '</div>'; // phpcs:ignore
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
