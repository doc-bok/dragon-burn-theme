<?php
/**
 * The template for the sidebar containing the main widget area for pages under the about section
 */
?>

<?php if ( is_active_sidebar( 'sidebar-1' )  ) : ?>
  <aside id="secondary" class="sidebar widget-area" role="complementary">
    <div class="generic-sidebar">
      <h1><?php echo get_the_title(pll_get_post(169)); ?></h1>
      <ul>
        <li><a href="<?php echo get_permalink(pll_get_post(98)); ?>"><?php echo get_the_title(pll_get_post(98)); ?></a>
        <ul>
			<li><a href="<?php echo get_permalink(pll_get_post(1793)); ?>"><?php echo get_the_title(pll_get_post(1793)); ?></a></li>
        </ul>
        </li>
        <li><a href="<?php echo get_permalink(pll_get_post(100)); ?>"><?php echo get_the_title(pll_get_post(100)); ?></a>
        <ul>
			<li><a href="<?php echo get_permalink(pll_get_post(1634)); ?>"><?php echo get_the_title(pll_get_post(1634)); ?></a></li>
			<li><a href="<?php echo get_permalink(pll_get_post(124)); ?>"><?php echo get_the_title(pll_get_post(124)); ?></a></li>
        </ul>
        </li>
        <li><a href="<?php echo get_permalink(pll_get_post(102)); ?>"><?php echo get_the_title(pll_get_post(102)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(108)); ?>"><?php echo get_the_title(pll_get_post(108)); ?></a></li>
      </ul>
    </div>
  </aside><!-- .sidebar .widget-area -->
<?php endif; ?>