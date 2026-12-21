<?php
/**
 * Title: Site Brand
 * Slug: urbanfox-theme/site-brand
 * Categories: urbanfox
 * Inserter: no
 * Description: The fox's head and the site name, together inside a single link to the homepage. Used in the header, where the full fox is too small to read.
 *
 * @package urbanfox-theme
 */

?>
<!-- wp:html -->
<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
	<?php
	/* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG file. */
	echo urbanfox_inline_svg( 'assets/img/site-mark-head.svg' );
	?>
	<span class="site-brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
</a>
<!-- /wp:html -->
