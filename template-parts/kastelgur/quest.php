<?php
/**
 * Quest step (used by page-quest.php, page-quest-monster.php,
 * page-quest-tower.php and page-quest-end.php).
 *
 * $args comes from kastelgur_get_quest() in configure/kastelgur-fields.php:
 * intro (text), text (HTML from the page editor), choices (label + url), is_end
 */
$intro   = $args['intro'] ?? '';
$text    = $args['text'] ?? '';
$choices = $args['choices'] ?? array();
$is_end  = ! empty( $args['is_end'] );
?>
<main id="main" class="site-main k-quest">
  <div class="k-quest-inner container-lg">

    <h1 class="visually-hidden"><?php echo esc_html( get_the_title() ); ?></h1>

    <?php if ( $intro ) : ?>
      <p class="k-quest-intro"><?php echo esc_html( $intro ); ?></p>
    <?php endif; ?>

    <div class="k-card">
      <div class="k-card-text"><?php echo $text; // phpcs:ignore -- filtered by the_content ?></div>

      <div class="k-choices">
        <?php foreach ( $choices as $choice ) : ?>
          <a
            class="k-btn<?php echo $is_end ? ' k-try-again' : ''; ?>"
            href="<?php echo esc_url( $choice['url'] ); ?>"
          ><?php echo esc_html( $choice['label'] ); ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ( $is_end ) : ?>
      <p class="k-counter-line">times you already tried: <span class="k-counter">0</span></p>
    <?php endif; ?>

  </div>
</main>
