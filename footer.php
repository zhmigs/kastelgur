
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="footer-content container-lg">
      <a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
      <p class="footer-tagline">a tiny adventure in black &amp; white</p>
      <p class="footer-text">&copy; 2026 &middot; made by Lia Golubenkova for Web Design and Development</p>
      <?php
      wp_nav_menu(
        array(
          'theme_location' => 'menu-footer',
          'menu_id'        => 'menu-footer',
          'container'      => false,
          'fallback_cb'    => false,
        )
      );
      ?>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
