<?php
/**
 * Front page template (landing page).
 *
 * @package Jasa_Barcode_Pertamina
 */

get_header();

$jbp_sections = array( 'hero', 'why', 'services', 'easier', 'steps', 'pricing', 'video', 'cta', 'faq' );
foreach ( $jbp_sections as $jbp_section ) {
	get_template_part( 'template-parts/' . $jbp_section );
}

get_footer();
