<?php
/**
 * KASTELGUR – editable content in WP Admin
 *
 * - The main texts are written in each page's normal editor.
 *   [gothic]word[/gothic] makes a word red and gothic.
 * - Extra fields (ACF) appear below the editor:
 *   main page: button text, "about" section, map places
 *   characters: the heroes (name, description, images)
 *   quest pages: line above the card, buttons and their links
 * - The first time WP Admin is opened, empty pages are filled
 *   with the Kastelgur texts once, so everything is ready to edit.
 */

/* ------------------------------------------------------------
 * [gothic]three heroes[/gothic] -> red gothic words
 * ------------------------------------------------------------ */
function kastelgur_gothic_shortcode( $atts, $content = '' ) {
	return '<span class="k-gothic">' . do_shortcode( $content ) . '</span>';
}
add_shortcode( 'gothic', 'kastelgur_gothic_shortcode' );

/* Page ID by slug ('front' = the homepage) */
function kastelgur_page_id( $slug ) {
	if ( 'front' === $slug ) {
		return (int) get_option( 'page_on_front' );
	}
	$page = get_page_by_path( $slug );
	return $page ? (int) $page->ID : 0;
}

/* Page content as HTML, or the fallback text if the editor is empty */
function kastelgur_content( $post_id, $fallback = '' ) {
	$raw = get_post_field( 'post_content', $post_id );
	if ( '' === trim( (string) $raw ) ) {
		$raw = $fallback;
	}
	return apply_filters( 'the_content', $raw );
}

/* ACF field value with fallback (works even if ACF is switched off) */
function kastelgur_field( $name, $post_id, $fallback = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $fallback;
	}
	$value = get_field( $name, $post_id );
	return ( null === $value || '' === $value || false === $value || array() === $value ) ? $fallback : $value;
}

/* ------------------------------------------------------------
 * Default texts (used to fill empty pages once, and as fallback)
 * ------------------------------------------------------------ */
function kastelgur_defaults() {
	return array(
		'front_content' => "Once upon a time, a peaceful people lived in the lands of [gothic]Kastelgur[/gothic].\n\nUntil one day, [gothic]Darkness[/gothic] came down from the mountains, and the sun vanished over the fields.\n\nThen, three [gothic]heroes[/gothic] stepped forward to face it: a brave Warrior, a wise Mage, and a wandering Bard. Their path leads to the Tower at the edge of the world.",
		'start_label'   => 'start the quest',
		'about_title'   => 'about this site',
		'about_text'    => "Kastelgur is a small interactive story website made for Web Design and Development at FH JOANNEUM. All drawings of the map and the heroes are hand-drawn by Lia Golubenkova.\n\nFonts: Jacquard 24 and Inter (Google Fonts). Designed in Figma and built with WordPress.",
		'characters_content' => 'Here are the heroes, that are bound to save the lands. Not the best ones, but thats what we get.',
		'imprint_content' => "<h2>media owner &amp; responsible for content</h2>\nLia Golubenkova\n<h2>location</h2>\nGraz, Austria\n<h2>purpose of this website</h2>\nA non-commercial student project for the course Web Design and Development at FH JOANNEUM.\n<h2>copyright</h2>\nAll drawings and texts © 2026 Lia Golubenkova. Fonts: Jacquard 24 and Inter via Google Fonts (SIL Open Font License).",
		'quest' => array(
			'quest'         => array( 'intro' => 'and thus, the adventure begins...', 'text' => "[gothic]three heroes[/gothic] come close to the crossroad.\nwhere should they go?", 'choices' => array( 'mountains' => 'quest-monster', 'forest' => 'quest-monster' ), 'is_end' => false ),
			'quest-monster' => array( 'intro' => '', 'text' => "hark! [gothic]a monster![/gothic]\nwhat should we do?", 'choices' => array( 'fight' => 'quest-tower', 'spare' => 'quest-tower' ), 'is_end' => false ),
			'quest-tower'   => array( 'intro' => '', 'text' => "we are coming closer to the tower...\nbut how do we open it?", 'choices' => array( 'magic' => 'quest-end', 'brawl' => 'quest-end' ), 'is_end' => false ),
			'quest-end'     => array( 'intro' => '', 'text' => 'oops! author forgot to make up any more endings. our heroes find nothing but code. better luck next time!', 'choices' => array( 'try again' => 'front' ), 'is_end' => true ),
		),
	);
}

/* ------------------------------------------------------------
 * ACF field groups (registered in code, shown under the editor)
 * ------------------------------------------------------------ */
function kastelgur_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// Main page
	acf_add_local_field_group( array(
		'key'      => 'group_kastelgur_main',
		'title'    => 'Kastelgur – main page',
		'location' => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
		'menu_order' => 0,
		'fields'   => array(
			array( 'key' => 'field_kg_start_label', 'name' => 'start_label', 'label' => 'Start button text', 'type' => 'text' ),
			array( 'key' => 'field_kg_about_title', 'name' => 'about_title', 'label' => 'About: heading', 'type' => 'text' ),
			array( 'key' => 'field_kg_about_text', 'name' => 'about_text', 'label' => 'About: text', 'type' => 'textarea', 'new_lines' => 'wpautop' ),
			array(
				'key' => 'field_kg_places', 'name' => 'map_places', 'label' => 'Map places ("?" markers)', 'type' => 'repeater',
				'instructions' => 'x / y = position on the map in % (0 = left/top, 100 = right/bottom). Side = where the popup opens on desktop.',
				'layout' => 'block', 'button_label' => 'Add place',
				'sub_fields' => array(
					array( 'key' => 'field_kg_place_title', 'name' => 'title', 'label' => 'Title', 'type' => 'text' ),
					array( 'key' => 'field_kg_place_text', 'name' => 'text', 'label' => 'Popup text', 'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'field_kg_place_x', 'name' => 'x', 'label' => 'x (%)', 'type' => 'number', 'step' => 0.1, 'wrapper' => array( 'width' => 33 ) ),
					array( 'key' => 'field_kg_place_y', 'name' => 'y', 'label' => 'y (%)', 'type' => 'number', 'step' => 0.1, 'wrapper' => array( 'width' => 33 ) ),
					array( 'key' => 'field_kg_place_side', 'name' => 'side', 'label' => 'Popup side', 'type' => 'select', 'choices' => array( 'right' => 'right', 'left' => 'left' ), 'wrapper' => array( 'width' => 34 ) ),
				),
			),
		),
	) );

	// Characters
	$characters_id = kastelgur_page_id( 'characters' );
	if ( $characters_id ) {
		acf_add_local_field_group( array(
			'key'      => 'group_kastelgur_characters',
			'title'    => 'Kastelgur – heroes',
			'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $characters_id ) ) ),
			'fields'   => array(
				array(
					'key' => 'field_kg_heroes', 'name' => 'heroes', 'label' => 'Heroes', 'type' => 'repeater',
					'instructions' => 'Upload 3 pictures per hero (standing, bow on hover, action on click). If no pictures are uploaded, the images from the theme folder are used (image name + -default.jpg / -bow.jpg / -action.jpg).',
					'layout' => 'block', 'button_label' => 'Add hero',
					'sub_fields' => array(
						array( 'key' => 'field_kg_hero_name', 'name' => 'name', 'label' => 'Name', 'type' => 'text', 'wrapper' => array( 'width' => 50 ) ),
						array( 'key' => 'field_kg_hero_slug', 'name' => 'image_name', 'label' => 'Image name (theme folder)', 'type' => 'text', 'wrapper' => array( 'width' => 50 ) ),
						array( 'key' => 'field_kg_hero_desc', 'name' => 'description', 'label' => 'Description (shown on click)', 'type' => 'textarea', 'rows' => 3 ),
						array( 'key' => 'field_kg_hero_alt', 'name' => 'alt', 'label' => 'Alt text (describes the picture)', 'type' => 'text' ),
						array( 'key' => 'field_kg_hero_img', 'name' => 'img_default', 'label' => 'Picture: standing', 'type' => 'image', 'return_format' => 'url', 'preview_size' => 'thumbnail', 'wrapper' => array( 'width' => 33 ) ),
						array( 'key' => 'field_kg_hero_bow', 'name' => 'img_bow', 'label' => 'Picture: bow (hover)', 'type' => 'image', 'return_format' => 'url', 'preview_size' => 'thumbnail', 'wrapper' => array( 'width' => 33 ) ),
						array( 'key' => 'field_kg_hero_act', 'name' => 'img_action', 'label' => 'Picture: action (click)', 'type' => 'image', 'return_format' => 'url', 'preview_size' => 'thumbnail', 'wrapper' => array( 'width' => 34 ) ),
					),
				),
			),
		) );
	}

	// Quest pages
	$quest_locations = array();
	foreach ( array( 'quest', 'quest-monster', 'quest-tower', 'quest-end' ) as $slug ) {
		$id = kastelgur_page_id( $slug );
		if ( $id ) {
			$quest_locations[] = array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $id ) );
		}
	}
	if ( $quest_locations ) {
		acf_add_local_field_group( array(
			'key'      => 'group_kastelgur_quest',
			'title'    => 'Kastelgur – quest step',
			'location' => $quest_locations,
			'fields'   => array(
				array( 'key' => 'field_kg_quest_intro', 'name' => 'quest_intro', 'label' => 'Line above the card (optional)', 'type' => 'text' ),
				array(
					'key' => 'field_kg_choices', 'name' => 'choices', 'label' => 'Buttons', 'type' => 'repeater',
					'layout' => 'table', 'button_label' => 'Add button',
					'sub_fields' => array(
						array( 'key' => 'field_kg_choice_label', 'name' => 'label', 'label' => 'Button text', 'type' => 'text' ),
						array( 'key' => 'field_kg_choice_link', 'name' => 'link', 'label' => 'Goes to page', 'type' => 'page_link', 'post_type' => array( 'page' ), 'allow_null' => 0 ),
					),
				),
				array( 'key' => 'field_kg_is_end', 'name' => 'is_end', 'label' => 'This is the ending', 'type' => 'true_false', 'ui' => 1, 'instructions' => 'Shows the "times you already tried" counter, and the button adds +1 to it.' ),
			),
		) );
	}
}
add_action( 'acf/init', 'kastelgur_register_fields' );

/* ------------------------------------------------------------
 * Fill empty pages once with the Kastelgur texts
 * ------------------------------------------------------------ */
function kastelgur_seed_content() {
	if ( get_option( 'kastelgur_seeded_v1' ) || ! function_exists( 'update_field' ) || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$d = kastelgur_defaults();

	$fill_content = function ( $id, $text ) {
		if ( $id && '' === trim( (string) get_post_field( 'post_content', $id ) ) ) {
			wp_update_post( array( 'ID' => $id, 'post_content' => $text ) );
		}
	};

	// Main page
	$front = kastelgur_page_id( 'front' );
	if ( $front ) {
		$fill_content( $front, $d['front_content'] );
		if ( ! get_field( 'start_label', $front ) ) { update_field( 'field_kg_start_label', $d['start_label'], $front ); }
		if ( ! get_field( 'about_title', $front ) ) { update_field( 'field_kg_about_title', $d['about_title'], $front ); }
		if ( ! get_field( 'about_text', $front ) )  { update_field( 'field_kg_about_text', $d['about_text'], $front ); }
		if ( ! get_field( 'map_places', $front ) ) {
			$rows = array();
			foreach ( kastelgur_map_places() as $p ) {
				$rows[] = array( 'field_kg_place_title' => $p['title'], 'field_kg_place_text' => $p['text'], 'field_kg_place_x' => $p['x'], 'field_kg_place_y' => $p['y'], 'field_kg_place_side' => $p['side'] );
			}
			update_field( 'field_kg_places', $rows, $front );
		}
	}

	// Characters
	$chars = kastelgur_page_id( 'characters' );
	if ( $chars ) {
		$fill_content( $chars, $d['characters_content'] );
		if ( ! get_field( 'heroes', $chars ) ) {
			$rows = array();
			foreach ( kastelgur_heroes() as $h ) {
				$rows[] = array( 'field_kg_hero_name' => $h['name'], 'field_kg_hero_slug' => $h['slug'], 'field_kg_hero_desc' => $h['desc'], 'field_kg_hero_alt' => $h['alt'] );
			}
			update_field( 'field_kg_heroes', $rows, $chars );
		}
	}

	// Quest pages
	foreach ( $d['quest'] as $slug => $q ) {
		$id = kastelgur_page_id( $slug );
		if ( ! $id ) {
			continue;
		}
		$fill_content( $id, $q['text'] );
		if ( $q['intro'] && ! get_field( 'quest_intro', $id ) ) { update_field( 'field_kg_quest_intro', $q['intro'], $id ); }
		if ( ! get_field( 'choices', $id ) ) {
			$rows = array();
			foreach ( $q['choices'] as $label => $target ) {
				$rows[] = array( 'field_kg_choice_label' => $label, 'field_kg_choice_link' => kastelgur_page_id( $target ) );
			}
			update_field( 'field_kg_choices', $rows, $id );
		}
		update_field( 'field_kg_is_end', $q['is_end'] ? 1 : 0, $id );
	}

	// Imprint
	$fill_content( kastelgur_page_id( 'imprint' ), $d['imprint_content'] );

	update_option( 'kastelgur_seeded_v1', 1 );
}
add_action( 'admin_init', 'kastelgur_seed_content' );

/* ------------------------------------------------------------
 * Data for the templates (from WP Admin, with fallbacks)
 * ------------------------------------------------------------ */
function kastelgur_get_places( $post_id ) {
	$rows = kastelgur_field( 'map_places', $post_id, array() );
	if ( ! $rows ) {
		return kastelgur_map_places();
	}
	$places = array();
	foreach ( $rows as $r ) {
		$places[] = array( 'title' => $r['title'] ?? '', 'text' => $r['text'] ?? '', 'x' => (float) ( $r['x'] ?? 50 ), 'y' => (float) ( $r['y'] ?? 50 ), 'side' => ( $r['side'] ?? 'right' ) === 'left' ? 'left' : 'right' );
	}
	return $places;
}

function kastelgur_get_heroes( $post_id ) {
	$rows = kastelgur_field( 'heroes', $post_id, array() );
	$heroes = array();
	if ( ! $rows ) {
		foreach ( kastelgur_heroes() as $h ) {
			$rows[] = array( 'name' => $h['name'], 'image_name' => $h['slug'], 'description' => $h['desc'], 'alt' => $h['alt'] );
		}
	}
	foreach ( $rows as $r ) {
		$slug = sanitize_title( $r['image_name'] ?? '' );
		$heroes[] = array(
			'name'    => $r['name'] ?? '',
			'desc'    => $r['description'] ?? '',
			'alt'     => $r['alt'] ?? '',
			'default' => ! empty( $r['img_default'] ) ? $r['img_default'] : kastelgur_img( $slug . '-default.jpg' ),
			'bow'     => ! empty( $r['img_bow'] ) ? $r['img_bow'] : kastelgur_img( $slug . '-bow.jpg' ),
			'action'  => ! empty( $r['img_action'] ) ? $r['img_action'] : kastelgur_img( $slug . '-action.jpg' ),
		);
	}
	return $heroes;
}

function kastelgur_get_quest( $post_id, $slug ) {
	$d   = kastelgur_defaults();
	$def = $d['quest'][ $slug ] ?? $d['quest']['quest'];

	$choices = array();
	$rows    = kastelgur_field( 'choices', $post_id, array() );
	if ( $rows ) {
		foreach ( $rows as $r ) {
			$choices[] = array( 'label' => $r['label'] ?? '', 'url' => $r['link'] ?: home_url( '/' ) );
		}
	} else {
		foreach ( $def['choices'] as $label => $target ) {
			$choices[] = array( 'label' => $label, 'url' => 'front' === $target ? home_url( '/' ) : home_url( '/' . $target . '/' ) );
		}
	}

	$is_end = function_exists( 'get_field' ) && null !== get_field( 'is_end', $post_id ) && '' !== get_field( 'is_end', $post_id )
		? (bool) get_field( 'is_end', $post_id )
		: $def['is_end'];

	return array(
		'intro'   => kastelgur_field( 'quest_intro', $post_id, $def['intro'] ),
		'text'    => kastelgur_content( $post_id, $def['text'] ),
		'choices' => $choices,
		'is_end'  => $is_end,
	);
}
