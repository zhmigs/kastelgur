<?php
/**
 * Template: Quest step "quest-tower"
 * Used automatically for the page with the slug "quest-tower".
 * Text = the page editor, buttons + intro line = the fields below it (WP Admin).
 */
get_header();
get_template_part( 'template-parts/kastelgur/quest', null, kastelgur_get_quest( get_the_ID(), 'quest-tower' ) );
get_footer();
