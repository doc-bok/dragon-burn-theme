<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */
?>

    </div><!-- .site-content -->

    <footer id="colophon" class="site-footer" role="contentinfo">
      <?php if ( has_nav_menu( 'primary' ) ) : ?>
        <nav class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Footer Primary Menu', 'twentysixteen' ); ?>">
          <?php
            wp_nav_menu( array(
              'theme_location' => 'primary',
              'menu_class'     => 'primary-menu',
             ) );
          ?>
        </nav><!-- .main-navigation -->
      <?php endif; ?>

      <?php if ( has_nav_menu( 'social' ) ) : ?>
        <nav class="social-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Footer Social Links Menu', 'twentysixteen' ); ?>">
          <?php
            wp_nav_menu( array(
              'theme_location' => 'social',
              'menu_class'     => 'social-links-menu',
              'depth'          => 1,
              'link_before'    => '<span class="screen-reader-text">',
              'link_after'     => '</span>',
            ) );
          ?>
        </nav><!-- .social-navigation -->
      <?php endif; ?>
      <div class="footer-left-content">
        <h1><?php pll_e("Learn More") ?></h1>
        <ul>
          <li><a href="<?php echo get_permalink(pll_get_post(87)); ?>"><?php echo get_the_title(pll_get_post(87)); ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(169)); ?>"><?php echo get_the_title(pll_get_post(169)); ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(173)); ?>"><?php echo get_the_title(pll_get_post(173)); ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(175)); ?>"><?php echo get_the_title(pll_get_post(175)); ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(171)); ?>"><?php echo get_the_title(pll_get_post(171)); ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(130)); ?>"><?php echo get_the_title(pll_get_post(130)); ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(259)); ?>"><?php echo get_the_title(pll_get_post(259)); ?></a></li>
        </ul>
      </div>
      
      <div class="footer-right-content">
        <h1><?php pll_e("Participate!") ?></h1>
        <ul>
          <li><a href="<?php echo get_permalink(pll_get_post(114)); ?>"><?php pll_e("Volunteer for Dragon Burn") ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(116)); ?>"><?php pll_e("Start a Theme Camp") ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(1799)); ?>"><?php pll_e("Run an Event for the Community") ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(1661)); ?>"><?php pll_e("Contribute Images from Dragon Burn Events") ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(3310)); ?>"><?php pll_e("Build an Installation at Dragon Burn") ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(3314)); ?>"><?php pll_e("Host a Workshop at Dragon Burn") ?></a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(3312)); ?>"><?php pll_e("Perform at Dragon Burn") ?></a></li>
        </ul>
      </div>
      
      <div class="footer-bottom-content">
        <p><?php pll_e("Website by Doc Bok") ?></p>
        <p><?php pll_e("Logo by Most Lonely Boy") ?></p>
		  <p><?php pll_e("Additional graphics by Patrick 'Tricky Pa' Sheahan"); ?></p>
        <p>&copy; <?php pll_e("2019 Dragon Burn Organisation") ?></p>
        <p><?php pll_e('Dragon Burn", "龙焰", and the original Dragon Burn Logo are trademarks belonging to Sven Aarne Serrano in China') ?></p>
        <p><?php pll_e("Translated by Elaine 'Panda' Kang and Sueakasu") ?></p>
      </div>
		
    </footer><!-- .site-footer -->
  </div><!-- .site-inner -->
</div><!-- .site -->

<?php wp_footer(); ?>
</body>
</html>
