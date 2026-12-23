<?php
/**
 * 404.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="content">
	<div class="stage stage--tall">
		<div class="stage__in">
			<span class="tag tag--warm">خطای ۴۰۴</span>
			<h1>این صفحه پیدا نشد</h1>
			<p>ممکن است آدرس تغییر کرده باشد یا مقاله حذف شده باشد. از جستجو استفاده کن یا به صفحه‌ی اصلی برگرد.</p>
			<form class="search gl" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo negaresh_icon( 'search', 22, '#9DBDFF' ); // phpcs:ignore ?>
				<input type="search" name="s" placeholder="جستجو در مقاله‌ها" aria-label="جستجو" required>
				<button type="submit" class="btn btn--primary">جستجو</button>
			</form>
			<a class="pill-d" href="<?php echo esc_url( home_url( '/' ) ); ?>">بازگشت به صفحه‌ی اصلی</a>
		</div>
	</div>
</main>
<?php
get_footer();
