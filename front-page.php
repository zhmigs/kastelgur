<?php
/**
 * Template: Main page (homepage)
 * WordPress uses this file automatically for the page set as
 * "Homepage" under Settings > Reading.
 *
 * Edit in WP Admin: the story text = the page editor,
 * button / about section / map places = the fields below it.
 */
get_header();

$page_id  = get_the_ID();
$defaults = kastelgur_defaults();
?>

<main id="main" class="site-main k-main">

  <section class="k-intro container-lg">
    <h1 class="visually-hidden"><?php echo esc_html( get_bloginfo( 'name' ) ); ?> – <?php echo esc_html( get_bloginfo( 'description' ) ); ?></h1>

    <?php echo kastelgur_content( $page_id, $defaults['front_content'] ); // phpcs:ignore -- filtered by the_content ?>

    <p class="k-counter-line">times you came back to try again: <span class="k-counter">0</span></p>

    <a class="k-btn" href="<?php echo esc_url( home_url( '/quest/' ) ); ?>"><?php echo esc_html( kastelgur_field( 'start_label', $page_id, $defaults['start_label'] ) ); ?></a>
  </section>

  <section class="k-map" aria-label="Map of Kastelgur">
    <img
      class="k-map-image"
      src="<?php echo esc_url( kastelgur_img( 'kastelgur-map.jpg' ) ); ?>"
      alt="Hand-drawn map of Kastelgur: mountains with a waterfall, a river, a village, forests, a lake and the dark tower"
      width="1728"
      height="4615"
    >

    <?php foreach ( kastelgur_get_places( $page_id ) as $place ) : ?>
      <button
        class="k-marker k-marker--<?php echo esc_attr( $place['side'] ); ?>"
        type="button"
        style="left: <?php echo esc_attr( $place['x'] ); ?>%; top: <?php echo esc_attr( $place['y'] ); ?>%;"
        aria-label="<?php echo esc_attr( $place['title'] ); ?>"
        aria-expanded="false"
      >
        <span class="k-marker-icon" aria-hidden="true">?</span>
        <span class="k-pop">
          <strong><?php echo esc_html( $place['title'] ); ?></strong>
          <?php echo esc_html( $place['text'] ); ?>
          <small>tap anywhere to close</small>
        </span>
      </button>
    <?php endforeach; ?>
  </section>

  <section class="k-about container-lg">
    <h2><?php echo esc_html( kastelgur_field( 'about_title', $page_id, $defaults['about_title'] ) ); ?></h2>
    <?php echo wp_kses_post( wpautop( kastelgur_field( 'about_text', $page_id, $defaults['about_text'] ) ) ); ?>
  </section>

</main>

<?php get_footer(); ?>
