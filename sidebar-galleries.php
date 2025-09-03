<?php
/**
 * The template for the sidebar containing the main widget area for pages under the galleries section
 */
?>

<?php if ( is_active_sidebar( 'sidebar-1' )  ) : ?>
  <aside id="secondary" class="sidebar widget-area" role="complementary">
    <div class="generic-sidebar">
      <h1><?php echo get_the_title(pll_get_post(130)); ?></h1>
      <ul>
          <li><a href="<?php echo get_permalink(pll_get_post(3472)); ?>"><?php echo get_the_title(pll_get_post(3472)); ?></a>
		  <ul>
            <li><a href="<?php echo get_permalink(pll_get_post(1296)); ?>"><?php echo get_the_title(pll_get_post(1296)); ?></a></li>
          </ul></li>
          <li><a href="<?php echo get_permalink(pll_get_post(3481)); ?>"><?php echo get_the_title(pll_get_post(3481)); ?></a>
		  <ul>
			  <li><a href="<?php echo get_permalink(pll_get_post(1739)); ?>"><?php echo get_the_title(pll_get_post(1739)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(1295)); ?>"><?php echo get_the_title(pll_get_post(1295)); ?></a></li>
          </ul></li>
          <li><a href="<?php echo get_permalink(pll_get_post(3486)); ?>"><?php echo get_the_title(pll_get_post(3486)); ?></a>
		  <ul>
			  <li><a href="<?php echo get_permalink(pll_get_post(1559)); ?>"><?php echo get_the_title(pll_get_post(1559)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(1737)); ?>"><?php echo get_the_title(pll_get_post(1737)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(1371)); ?>"><?php echo get_the_title(pll_get_post(1371)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(677)); ?>"><?php echo get_the_title(pll_get_post(677)); ?></a></li>
          </ul></li>
          <li><a href="<?php echo get_permalink(pll_get_post(3493)); ?>"><?php echo get_the_title(pll_get_post(3493)); ?></a>
		  <ul>
			  <li><a href="<?php echo get_permalink(pll_get_post(1924)); ?>"><?php echo get_the_title(pll_get_post(1924)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(3962)); ?>"><?php echo get_the_title(pll_get_post(3962)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(3171)); ?>"><?php echo get_the_title(pll_get_post(3171)); ?></a></li>
          </ul></li>
          <li><a href="<?php echo get_permalink(pll_get_post(3536)); ?>"><?php echo get_the_title(pll_get_post(3536)); ?></a>
		  <ul>
			  <li><a href="<?php echo get_permalink(pll_get_post(3547)); ?>"><?php echo get_the_title(pll_get_post(3547)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(4160)); ?>"><?php echo get_the_title(pll_get_post(4160)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(5331)); ?>"><?php echo get_the_title(pll_get_post(5331)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(5604)); ?>"><?php echo get_the_title(pll_get_post(5604)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(5782)); ?>"><?php echo get_the_title(pll_get_post(5782)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(5899)); ?>"><?php echo get_the_title(pll_get_post(5899)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(6157)); ?>"><?php echo get_the_title(pll_get_post(6157)); ?></a></li>
          </ul></li>
          <li><a href="<?php echo get_permalink(pll_get_post(7116)); ?>"><?php echo get_the_title(pll_get_post(7116)); ?></a>
		  <ul>
			  <li><a href="<?php echo get_permalink(pll_get_post(7121)); ?>"><?php echo get_the_title(pll_get_post(7121)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(7712)); ?>"><?php echo get_the_title(pll_get_post(7712)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(8366)); ?>"><?php echo get_the_title(pll_get_post(8366)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(8459)); ?>"><?php echo get_the_title(pll_get_post(8459)); ?></a></li>
			  <li><a href="<?php echo get_permalink(pll_get_post(8644)); ?>"><?php echo get_the_title(pll_get_post(8644)); ?></a></li>
          </ul></li>
          <li><a href="<?php echo get_permalink(pll_get_post(8739)); ?>"><?php echo get_the_title(pll_get_post(8739)); ?></a>
		  <ul>
			  <li><a href="<?php echo get_permalink(pll_get_post(8746)); ?>"><?php echo get_the_title(pll_get_post(8746)); ?></a></li>
          </ul></li>
          <li><a href="<?php echo get_permalink(pll_get_post(1661)); ?>"><?php echo get_the_title(pll_get_post(1661)); ?></a></li>
      </ul>
    </div>
  </aside><!-- .sidebar .widget-area -->
<?php endif; ?>