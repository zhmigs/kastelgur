<?php
/**
 * Site logo component.
 * Kastelgur uses the site title as a gothic text logo (no image needed).
 */

$site_name = get_bloginfo( 'name' );
?>
  <a class="site-logo-text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
    <?php echo esc_html( $site_name ); ?>
  </a>
