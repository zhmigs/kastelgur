<?php
/**
 * Template: Characters
 * WordPress uses this file automatically for the page with the slug "characters".
 * Hover = bow, click / tap = action pose + description.
 *
 * Edit in WP Admin: intro text = the page editor, heroes = the fields below it.
 */
get_header();

$page_id  = get_the_ID();
$defaults = kastelgur_defaults();
?>

<main id="main" class="site-main k-characters">

  <section class="container-lg k-page-intro">
    <h1 class="visually-hidden"><?php echo esc_html( get_the_title() ); ?></h1>
    <?php echo kastelgur_content( $page_id, $defaults['characters_content'] ); // phpcs:ignore -- filtered by the_content ?>
  </section>

  <section class="k-heroes">
    <?php foreach ( kastelgur_get_heroes( $page_id ) as $hero ) : ?>
      <figure class="k-hero" tabindex="0" role="button" aria-pressed="false">
        <div class="k-hero-images">
          <img class="k-default" src="<?php echo esc_url( $hero['default'] ); ?>" alt="<?php echo esc_attr( $hero['alt'] ); ?>" width="920" height="920" loading="lazy">
          <img class="k-bow" src="<?php echo esc_url( $hero['bow'] ); ?>" alt="" aria-hidden="true" width="920" height="920" loading="lazy">
          <img class="k-action" src="<?php echo esc_url( $hero['action'] ); ?>" alt="" aria-hidden="true" width="920" height="920" loading="lazy">
        </div>
        <figcaption>
          <span class="k-hero-name"><?php echo esc_html( $hero['name'] ); ?></span>
          <span class="k-desc"><?php echo esc_html( $hero['desc'] ); ?></span>
        </figcaption>
      </figure>
    <?php endforeach; ?>
  </section>

</main>

<?php get_footer(); ?>
