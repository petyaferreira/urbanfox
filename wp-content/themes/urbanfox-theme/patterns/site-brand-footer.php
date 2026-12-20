<?php
/**
 * Title: Site Brand (Footer)
 * Slug: urbanfox-theme/site-brand-footer
 * Categories: urbanfox
 * Inserter: no
 * Description: The mark on its own, larger, linked to the homepage. Used in the footer. Swap the file for a full logo with wordmark if the project has one.
 *
 * @package urbanfox-theme
 */

?>
<!-- wp:html -->
<a
	class="site-brand site-brand-footer"
	href="<?php echo esc_url( home_url( '/' ) ); ?>"
	rel="home"
	aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
>
	<?php
	/* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG file. */
	echo urbanfox_inline_svg( 'assets/img/site-mark.svg' );
	?>
</a>
<!-- /wp:html -->
