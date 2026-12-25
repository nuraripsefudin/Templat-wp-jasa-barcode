<?php
/**
 * Single post template.
 *
 * @package Jasa_Barcode_Pertamina
 */

get_header();
?>
<div class="jbp-content">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>
			<p class="text-sm text-slate-500"><?php echo esc_html( get_the_date() ); ?></p>
			<div><?php the_content(); ?></div>
		</article>
		<?php
		the_post_navigation();
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();
