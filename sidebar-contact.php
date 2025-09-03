<?php
/**
 * The template for the sidebar containing the main widget area for pages under the contact section
 */
?>

<?php if ( is_active_sidebar( 'sidebar-1' )  ) : ?>
  <aside id="secondary" class="sidebar widget-area" role="complementary">
    <div class="generic-sidebar">
      <h1><?php echo get_the_title(pll_get_post(259)); ?></h1>
      <ul>
        <li><a href="https://www.facebook.com/dragonburnchina/"><img width="20px" height="20px" src="http://www.dragonburn.org/wp-content/themes/twentysixteen-child/images/color-facebook-128.png" /> Dragon Burn on Facebook</a></li> 
        <li><a href="https://twitter.com/dragonburnchina"><img width="20px" height="20px" src="http://www.dragonburn.org/wp-content/themes/twentysixteen-child/images/color-twitter-128.png" /> Dragon Burn on Twitter</a></li>
        <li><a href="#">Other Contact Forms:</a>
          <ul>
            <li><a href="<?php echo get_permalink(pll_get_post(1799)); ?>"><?php echo get_the_title(pll_get_post(1799)); ?></li>
            <li><a href="<?php echo get_permalink(pll_get_post(1661)); ?>"><?php echo get_the_title(pll_get_post(1661)); ?></a></li>
          </ul>
        </li>
    </div>
  </aside><!-- .sidebar .widget-area -->
<?php endif; ?>