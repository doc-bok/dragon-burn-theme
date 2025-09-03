<?php
/**
 * The template for displaying the header
 *
 * Displays all of the head element and everything up until the "site-content" div.
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen Child
 * @since Twenty Sixteen 1.0
 */
  
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
  <?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
  <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
  <link href="//cdn-images.mailchimp.com/embedcode/slim-10_7.css" rel="stylesheet" type="text/css">
  <?php endif; ?>
  <?php wp_head(); ?>
	
	<title><?php wp_title(); ?></title>
</head>

<body <?php body_class(); ?>>
<div id="page" class="site">

  <?php if ( is_active_sidebar( 'site-outer' ) ) : ?>
  <div class="top-outer" role="complementary">
    <div class="top-cont">
      <div class="top-link">
        <ul><?php dynamic_sidebar( 'site-outer' ); ?></ul>
      </div>
    </div>
  </div>
  <?php endif; ?><!-- #site-outer -->
  
  <div class="site-inner">
    <a class="skip-link screen-reader-text" href="#content"><?php _e( 'Skip to content', 'twentysixteen' ); ?></a>

    <header id="masthead" class="site-header" role="banner">
      <div class="site-header-main">
        
	  <div class="site-branding" style="background: #5f2b82;">
          <?php

          $date = strtotime("May 4, 2025 11:59 PM");
          $remaining = $date - time();
          $days_remaining = floor($remaining / 86400);
          $description = "The Dragon Burns in $days_remaining days!";
          if (function_exists("pll_current_language") &&
              pll_current_language() == "zh")
          {
            $description="龙焰倒计时仅剩" . $days_remaining . "天!";
          }

          if ($days_remaining <= 0)
          {
            $description="DB in 2025!";
          }
  
          if ( $description || is_customize_preview() ) : ?>
            <p class="site-description" style="margin:0; padding:0.75em;"><?php echo $description; ?></p>
          <?php endif; ?>
        </div><!-- .site-branding -->
        
        <div class="site-header-image">
			<img id="soliloquy-image-888" class="soliloquy-image soliloquy-image-1" src="https://www.dragonburn.org/wp-content/uploads/2025/04/DB-Banner-2025.png" alt="DB-Website-Header" style='height:100%; width:100%'>
        </div>

        <?php if ( has_nav_menu( 'primary' ) || has_nav_menu( 'social' ) ) : ?>
        <button id="menu-toggle" class="menu-toggle"><?php _e( 'Menu', 'twentysixteen' ); ?></button>

        <div id="site-header-menu" class="site-header-menu">
          <?php if ( has_nav_menu( 'primary' ) ) : ?>
            <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'twentysixteen' ); ?>">
              <?php
                wp_nav_menu( array(
                  'theme_location' => 'primary',
                  'menu_class'     => 'primary-menu',
                 ) );
              ?>
            </nav><!-- .main-navigation -->
          <?php endif; ?>

          <?php if ( has_nav_menu( 'social' ) ) : ?>
            <nav id="social-navigation" class="social-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Social Links Menu', 'twentysixteen' ); ?>">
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
        </div><!-- .site-header-menu -->
        <?php endif; ?>
      </div><!-- .site-header-main -->

      <?php if ( get_header_image() ) : ?>
        <?php
          /**
           * Filter the default twentysixteen custom header sizes attribute.
           *
           * @since Twenty Sixteen 1.0
           *
           * @param string $custom_header_sizes sizes attribute
           * for Custom Header. Default '(max-width: 709px) 85vw,
           * (max-width: 909px) 81vw, (max-width: 1362px) 88vw, 1200px'.
           */
          $custom_header_sizes = apply_filters( 'twentysixteen_custom_header_sizes', '(max-width: 709px) 85vw, (max-width: 909px) 81vw, (max-width: 1362px) 88vw, 1200px' );
        ?>
        <div class="header-image">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
            <img src="<?php header_image(); ?>" srcset="<?php echo esc_attr( wp_get_attachment_image_srcset( get_custom_header()->attachment_id ) ); ?>" sizes="<?php echo esc_attr( $custom_header_sizes ); ?>" width="<?php echo esc_attr( get_custom_header()->width ); ?>" height="<?php echo esc_attr( get_custom_header()->height ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">
          </a>
        </div><!-- .header-image -->
      <?php endif; // End header image check. ?>
		
      <?php echo db_get_banner(); ?>
    </header><!-- .site-header -->

    <div id="content" class="site-content">
