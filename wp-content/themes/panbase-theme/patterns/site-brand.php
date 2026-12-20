<?php
/**
 * Title: Site Brand
 * Slug: panbase-theme/site-brand
 * Categories: panbase
 * Inserter: no
 * Description: The mark and the site name, together inside a single link to the homepage. Used in the header.
 *
 * @package panbase-theme
 */

?>
<!-- wp:html -->
<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
	<?php
	/* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG file. */
	echo panbase_inline_svg( 'assets/img/site-mark.svg' );
	?>
	<span class="site-brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
</a>
<!-- /wp:html -->
