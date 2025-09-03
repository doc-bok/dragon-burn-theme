<?php
/**
 * The template for the sidebar containing the main widget area for pages under the Prepare section
 */
?>

<?php if ( is_active_sidebar( 'sidebar-1' )  ) : ?>
  <aside id="secondary" class="sidebar widget-area" role="complementary">
    <div class="generic-sidebar">
      <h1><?php echo get_the_title(pll_get_post(171)); ?></h1>
      <ul>
        <li><a href="<?php echo get_permalink(pll_get_post(114)); ?>"><?php echo get_the_title(pll_get_post(114)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(3310)); ?>"><?php echo get_the_title(pll_get_post(3310)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(3312)); ?>"><?php echo get_the_title(pll_get_post(3312)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(3314)); ?>"><?php echo get_the_title(pll_get_post(3314)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(116)); ?>"><?php echo get_the_title(pll_get_post(116)); ?></a>
          <ul>
        	<li><a href="<?php echo get_permalink(pll_get_post(3447)); ?>"><?php echo get_the_title(pll_get_post(3447)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(6278)); ?>"><?php echo get_the_title(pll_get_post(6278)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(6287)); ?>"><?php echo get_the_title(pll_get_post(6287)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(3444)); ?>"><?php echo get_the_title(pll_get_post(3444)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(6490)); ?>"><?php echo get_the_title(pll_get_post(6490)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(3465)); ?>"><?php echo get_the_title(pll_get_post(3465)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(3826)); ?>"><?php echo get_the_title(pll_get_post(3826)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(3450)); ?>"><?php echo get_the_title(pll_get_post(3450)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(4181)); ?>"><?php echo get_the_title(pll_get_post(4181)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(3456)); ?>"><?php echo get_the_title(pll_get_post(3456)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(3453)); ?>"><?php echo get_the_title(pll_get_post(3453)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(6582)); ?>"><?php echo get_the_title(pll_get_post(6582)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(3460)); ?>"><?php echo get_the_title(pll_get_post(3460)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(3442)); ?>"><?php echo get_the_title(pll_get_post(3442)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(6602)); ?>"><?php echo get_the_title(pll_get_post(6602)); ?></a></li>
        	<li><a href="<?php echo get_permalink(pll_get_post(6594)); ?>"><?php echo get_the_title(pll_get_post(6594)); ?></a></li>
          </ul></li>
        <li><a href="http://www.dragonburn.org/events-calendar/"><?php echo get_the_title(pll_get_post(120)); ?></a>
          <ul>
        	<li><a href="<?php echo get_permalink(pll_get_post(8591)); ?>"><?php echo get_the_title(pll_get_post(8591)); ?></a></li>
          </ul></li>
        <li><a href="<?php echo get_permalink(pll_get_post(110)); ?>"><?php echo get_the_title(pll_get_post(110)); ?></a></li>
        <li><a href="<?php echo get_permalink(pll_get_post(8695)); ?>"><?php echo get_the_title(pll_get_post(8695)); ?></a></li>
      </ul>
    </div>
  </aside><!-- .sidebar .widget-area -->
<?php endif; ?>