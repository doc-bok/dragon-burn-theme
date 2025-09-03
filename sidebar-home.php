<?php
/**
 * The template for the sidebar containing the main widget area for the home page
 */
?>

<?php if ( is_active_sidebar( 'sidebar-1' )  ) : ?>
  <aside id="secondary" class="sidebar widget-area" role="complementary">
	  
	<div class="home-sidebar-bottom">
		<h1><?php pll_e("What is Dragon Burn?") ?></h1>
		<p><?php pll_e("Dragon Burn is a Shanghai-based community focusing on interactive art, music, fire and pop-up participatory imagination!") ?></p>
		<div class="home-sidebar-bottom-link">
			<a href="https://www.facebook.com/dragonburnchina/">
				<img width="20px" height="20px" src="http://www.dragonburn.org/wp-content/themes/twentysixteen-child/images/color-facebook-128.png"> <?php pll_e("Dragon Burn Facebook") ?>
			</a>
		</div>
		<div class="home-sidebar-bottom-link">
			<a href="https://www.instagram.com/dragonburnchina/">
				<img width="20px" height="20px" src="http://www.dragonburn.org/wp-content/themes/twentysixteen-child/images/color-instagram-128.png"> <?php pll_e("Dragon Burn on Instagram") ?>
			</a>
		</div>
	  </div>
	  
    <div class="home-sidebar-top">
      <h1>From the Gallery</h1>
      <!--?php if ( function_exists( 'soliloquy' ) ) { soliloquy( '679' ); } ?-->
      <?php echo do_shortcode('[ngg_images source="recent" display_type="photocrati-nextgen_basic_singlepic" gallery_width="214" gallery_height="214"]'); ?>
      <div class="home-sidebar-top-link">
        <a href="<?php echo get_permalink(pll_get_post(130)); ?>"><?php pll_e("Visit the Image Galleries") ?></a>
      </div>
    </div>
    
    <div class="home-sidebar-bottom">
      <?php echo db_random_principle(); ?>
      <div class="home-sidebar-bottom-link">
        <a href="<?php echo get_permalink(pll_get_post(102)); ?>#principles"><?php pll_e("See Our Guiding Principles") ?></a>
      </div>
    </div>
  </aside><!-- .sidebar .widget-area -->

  <div class="home-content-left">
      <div class="home-content-left-description">
        <h1><?php pll_e("Volunteer for Dragon Burn") ?></h1>
        <p><?php pll_e("Dragon Burn is a created and run by participants just like you. Dragon Burn won't happen without your participation!") ?></p>
      </div>
      <div class="home-content-left-links">
        <ul>
          <li><?php pll_e("Become a participant:") ?></li>
          <li><a href="<?php echo get_permalink(pll_get_post(114)); ?>"><?php pll_e("Volunteer Now!") ?></a></li>        
        </ul>
      </div>
    </div>
    
    <div class="home-content-right">
      <div class="home-content-right-description">
        <h1><?php pll_e("Newsletter") ?></h1>
        <p><?php pll_e("Sign up for Dragon Burn's monthly newsletter!") ?></p>
      </div>
      
      <!-- Begin MailChimp Signup Form -->
      <div id="mc_embed_signup">
      <form action="//dragonburn.us6.list-manage.com/subscribe/post?u=a9591edb36fd58206d592da28&amp;id=f58c37bac5" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank" novalidate>
          <div id="mc_embed_signup_scroll">
        
        <input type="email" value="" name="EMAIL" class="email" id="mce-EMAIL" placeholder="email address" required>
          <!-- real people should not fill this in and expect good things - do not remove this or risk form bot signups-->
          <div style="position: absolute; left: -5000px;" aria-hidden="true"><input type="text" name="b_a9591edb36fd58206d592da28_f58c37bac5" tabindex="-1" value=""></div>
          <div class="clear"><input type="submit" value="Subscribe" name="subscribe" id="mc-embedded-subscribe" class="button"></div>
          </div>
      </form>
      </div>
      <!--End MailChimp Signup Form -->
      
    </div>
<?php endif; ?>
