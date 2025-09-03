<?php
/**
 * The template for the sidebar containing the main widget area for pages under the about section
 */
?>

<?php if ( is_active_sidebar( 'sidebar-1' )  ) : ?>
  <aside id="secondary" class="sidebar widget-area" role="complementary">
    <div class="generic-sidebar">
      <h1><?php echo get_the_title(pll_get_post(173)); ?></h1>
      <ul>
        <li><a href="<?php echo get_permalink(pll_get_post(128)); ?>"><?php echo get_the_title(pll_get_post(128)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(146)); ?>"><?php echo get_the_title(pll_get_post(146)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(104)); ?>"><?php echo get_the_title(pll_get_post(104)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(106)); ?>"><?php echo get_the_title(pll_get_post(106)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(124)); ?>"><?php echo get_the_title(pll_get_post(124)); ?></a></li>
      </ul>
    </div>
  </aside><!-- .sidebar .widget-area -->
<?php endif; ?>