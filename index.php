<?php
/**
 * Fallback template (blog index / archive / search).
 *
 * @package Jasa_Barcode_Pertamina
 */

get_header();
?>
<div class="jbp-content">
	<?php if ( have_posts() ) : ?>

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<h1><?php single_post_title(); ?></h1>
		<?php elseif ( is_search() ) : ?>
			<h1><?php printf( esc_html__( 'Hasil pencarian: %s', 'jasa-barcode-pertamina' ), esc_html( get_search_query() ) ); ?></h1>
		<?php elseif ( is_archive() ) : ?>
			<h1><?php the_archive_title(); ?></h1>
		<?php endif; ?>

		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'mb-10' ); ?>>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<p class="text-sm text-slate-500"><?php echo esc_html( get_the_date() ); ?></p>
				<div><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>

		<?php the_posts_pagination(); ?>

	<?php else : ?>
		<h1><?php esc_html_e( 'Tidak ada konten', 'jasa-barcode-pertamina' ); ?></h1>
		<p><?php esc_html_e( 'Belum ada artikel yang dipublikasikan.', 'jasa-barcode-pertamina' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
