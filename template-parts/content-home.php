<?php
/**
 * The template used for displaying the home page
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */
?>

<article id="post-<?php the_ID(); ?>">
  <div class="home-content">    
    <div class="home-content-bottom">
		
		<?php
		  $posts_per_page = 'posts_per_page=5';
		  $args = array(
			  'eventDisplay'   => 'custom',
			  'posts_per_page' => 1,
			  'meta_query'     => array(
				  'start_date' => array(
					  'key'     => '_EventStartDate',
					  'value'   => current_time( 'mysql' ),
					  'compare' => '>=',
					  'type'    => 'DATETIME',
				  ),
			  ),
			  'orderby'        => array(
				  'start_date' => 'ASC',
			  ),
		  );
		  $events = tribe_get_events($args);
		  if (count($events) > 0)
		  {
		  	$posts_per_page = 'posts_per_page=2';
			  foreach ($events as $post) 
			  {
		  ?>
		
	  <h1>Next Event</h1>
	  <ul>
        <li>
          <a href="<?php the_permalink() ?>"><h2><?php the_title(); ?></h2></a>
			<a href="<?php the_permalink() ?>"><?php twentysixteen_post_thumbnail(); ?></a>
			<div class="entry-content">
				<p><b><?php echo tribe_get_start_date($post->ID); ?></b></p>
				<p><em><?php echo tribe_get_venue(); ?>, <?php echo tribe_get_full_address(); ?></em></p>
				<p>
					<?php
										  $content = get_post_field('post_content', $event_id);
										  $content = preg_replace("/<h2>[^>]+>/", "", $content);
										  echo improved_trim_excerpt($content); 
					?>
				</p>
			</div>
        </li>
	  </ul>
      
      <div class="home-content-bottom-links">
        <ul>
          <li><a href="http://www.dragonburn.org/events-calendar/">See more events</a></li>
        </ul>
      </div>  
        <?php
		  		}
			}
		  
        	wp_reset_postdata();
        ?> 
		
      <h1>Latest News</h1>
      <ul>
        <?php $the_query = new WP_Query( $posts_per_page ); ?>
        <?php while ($the_query -> have_posts()) : $the_query -> the_post(); ?>
        <li>
          <a href="<?php the_permalink() ?>"><h2><?php the_title(); ?></h2></a>
          <a href="<?php the_permalink() ?>"><?php twentysixteen_post_thumbnail(); ?></a>
          <div class="entry-content"><?php the_excerpt(__('(more�)')); ?></div>
        </li>
        <?php 
        endwhile;
        wp_reset_postdata();
        ?>
      </ul>
      
      <div class="home-content-bottom-links">
        <ul>
          <li><a href="<?php echo get_permalink(pll_get_post(128)); ?>">Read More News</a></li>
          <li><a href="<?php echo get_permalink(pll_get_post(259)); ?>">Tell Us Your News</a></li>
        </ul>
      </div>      
    </div>
    
    <?php
    wp_link_pages( array(
      'before'      => '<div class="page-links"><span class="page-links-title">' . __( 'Pages:', 'twentysixteen' ) . '</span>',
      'after'       => '</div>',
      'link_before' => '<span>',
      'link_after'  => '</span>',
      'pagelink'    => '<span class="screen-reader-text">' . __( 'Page', 'twentysixteen' ) . ' </span>%',
      'separator'   => '<span class="screen-reader-text">, </span>',
    ) );
    ?>
  </div><!-- .entry-content -->

</article><!-- #post-## -->