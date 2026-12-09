<?php
/**
 * KASTELGUR
 * Everything specific to the Kastelgur website lives here:
 * fonts, image helper, page content (map places, heroes, quest steps)
 * and small WordPress tweaks for the menu and the quest pages.
 */

/* ------------------------------------------------------------
 * Fonts (Google Fonts): Jacquard 24 + Inter
 * ------------------------------------------------------------ */
function kastelgur_enqueue_fonts() {
	wp_enqueue_style(
		'kastelgur-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400&family=Jacquard+24&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'kastelgur_enqueue_fonts', 5 );

/* ------------------------------------------------------------
 * Image helper: kastelgur_img( 'warrior-default.png' )
 * Images live in assets/images/kastelgur/
 * ------------------------------------------------------------ */
function kastelgur_img( $file ) {
	return get_template_directory_uri() . '/assets/images/kastelgur/' . $file;
}

/* ------------------------------------------------------------
 * Map places (main page). x / y = position on the map in %.
 * side = which side the popup opens to on desktop.
 * ------------------------------------------------------------ */
function kastelgur_map_places() {
	return array(
		array( 'title' => 'The Mountains',        'x' => 31.4, 'y' => 11.3, 'side' => 'right', 'text' => 'Jagged peaks where the Darkness first crept down. Nobody climbs them anymore. Nobody sane, anyway.' ),
		array( 'title' => 'The Waterfall',        'x' => 79.5, 'y' => 11.8, 'side' => 'left',  'text' => 'Cold, loud and very wet. The whole valley drinks from it, and the fish swear it tastes better since the sun went out.' ),
		array( 'title' => 'The River',            'x' => 62.8, 'y' => 25.0, 'side' => 'left',  'text' => "It winds from the waterfall all the way through the fields. Follow it and you can't get lost. Probably." ),
		array( 'title' => 'The Village',          'x' => 27.2, 'y' => 35.0, 'side' => 'right', 'text' => 'Home of the peaceful people of Kastelgur. Good bread, bad gossip, and the inn where our three heroes first met.' ),
		array( 'title' => 'The Whispering Woods', 'x' => 83.7, 'y' => 48.2, 'side' => 'left',  'text' => "The trees here talk at night. Mostly about travellers. Don't listen too closely." ),
		array( 'title' => 'The Lake',             'x' => 90.3, 'y' => 66.6, 'side' => 'left',  'text' => "Still, dark and much deeper than it looks. Fishermen say something big lives at the bottom. The fishermen don't go out anymore." ),
		array( 'title' => 'The Old Forest',       'x' => 25.1, 'y' => 70.1, 'side' => 'right', 'text' => 'Thick, quiet and easy to get lost in. The last stretch of the road before the Tower.' ),
		array( 'title' => 'The Tower',            'x' => 19.8, 'y' => 82.9, 'side' => 'right', 'text' => 'At the very edge of the world. Somewhere inside, the Darkness waits. The door has no handle.' ),
	);
}

/* ------------------------------------------------------------
 * Heroes (characters page)
 * Images: {slug}-default.png, {slug}-bow.png, {slug}-action.png
 * ------------------------------------------------------------ */
function kastelgur_heroes() {
	return array(
		array( 'slug' => 'warrior', 'name' => 'the warrior', 'alt' => 'the warrior, a knight in armor with a cape',       'desc' => 'Strong, loyal and very loud. He has never lost a fight, mostly because he has never finished one. Secretly afraid of spiders.' ),
		array( 'slug' => 'mage',    'name' => 'the mage',    'alt' => 'the mage, a small wizard with a big pointed hat',  'desc' => 'Knows 300 spells and remembers about 4. The hat is bigger than his magic, but he is working on it.' ),
		array( 'slug' => 'bard',    'name' => 'the bard',    'alt' => 'the bard, a jester-like musician',                 'desc' => 'Plays the lute, sings off-key and talks to everyone. Useless in a fight, but somehow everybody likes him.' ),
	);
}

/* ------------------------------------------------------------
 * Quest steps. The key is the page slug.
 * text may contain <span class="k-gothic"> (red gothic words) and <br>.
 * choices: label => slug of the next page ('' = homepage).
 * ------------------------------------------------------------ */
function kastelgur_quest( $step ) {
	$steps = array(
		'quest' => array(
			'intro'   => 'and thus, the adventure begins...',
			'text'    => '<span class="k-gothic">three heroes</span> come close to the crossroad.<br>where should they go?',
			'choices' => array( 'mountains' => 'quest-monster', 'forest' => 'quest-monster' ),
		),
		'quest-monster' => array(
			'text'    => 'hark! <span class="k-gothic">a monster!</span><br>what should we do?',
			'choices' => array( 'fight' => 'quest-tower', 'spare' => 'quest-tower' ),
		),
		'quest-tower' => array(
			'text'    => 'we are coming closer to the tower...<br>but how do we open it?',
			'choices' => array( 'magic' => 'quest-end', 'brawl' => 'quest-end' ),
		),
		'quest-end' => array(
			'text'    => 'oops! author forgot to make up any more endings. our heroes find nothing but code. better luck next time!',
			'choices' => array( 'try again' => '' ),
			'is_end'  => true,
		),
	);

	return $steps[ $step ] ?? $steps['quest'];
}

/* Editable content in WP Admin (fields, [gothic] shortcode, first-time fill) */
require_once __DIR__ . '/kastelgur-fields.php';

/* ------------------------------------------------------------
 * Helper: is the current page one of the quest pages?
 * ------------------------------------------------------------ */
function kastelgur_is_quest_page() {
	if ( ! is_page() ) {
		return false;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	return 0 === strpos( $slug, 'quest' );
}

/* Body class: lets the CSS hide the footer on quest pages (like in Figma) */
function kastelgur_body_class( $classes ) {
	if ( kastelgur_is_quest_page() ) {
		$classes[] = 'k-quest-page';
	}
	return $classes;
}
add_filter( 'body_class', 'kastelgur_body_class' );

/* Menu: keep "quest" underlined on all 4 quest pages */
function kastelgur_menu_current_quest( $classes, $item ) {
	if ( kastelgur_is_quest_page() && untrailingslashit( $item->url ) === untrailingslashit( home_url( '/quest' ) ) ) {
		$classes[] = 'current-menu-item';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'kastelgur_menu_current_quest', 10, 2 );
