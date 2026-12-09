<?php
/**
 * Template: Imprint (Impressum)
 * Used automatically for the page with the slug "imprint".
 * Edit in WP Admin: the imprint text = the page editor.
 */
get_header();
$defaults = kastelgur_defaults();
?>

<main id="main" class="site-main k-imprint">
  <section class="container-lg">
    <h1><?php echo esc_html( strtolower( get_the_title() ) ); ?></h1>
    <p class="k-imprint-sub">Impressum &middot; Offenlegung gem&auml;&szlig; &sect; 25 Mediengesetz</p>
    <?php echo kastelgur_content( get_the_ID(), $defaults['imprint_content'] ); // phpcs:ignore -- filtered by the_content ?>
  </section>
</main>

<?php get_footer(); ?>
