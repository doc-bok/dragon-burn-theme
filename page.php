<?php
/**
 * The template for displaying pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages and that
 * other "pages" on your WordPress site will use a different template.
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main" role="main">
		<?php
		// Start the loop.
		while ( have_posts() ) : the_post();

			//	Use a special template for the home page.
			if (is_page("Home") === TRUE ||
				is_page("主页") === TRUE) {
				get_template_part('template-parts/content', 'home');
			}
			else {
				get_template_part( 'template-parts/content', 'page' );
			}
			
			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}

			// End of the loop.
		endwhile;
		?>

	</main><!-- .site-main -->

	<?php get_sidebar( 'content-bottom' ); ?>

</div><!-- .content-area -->

<?php 
$lang = pll_current_language();
$slug = str_replace(home_url(),'',get_permalink());
$slug = explode("/", $slug);
$sidebar = $slug[1];
if ($sidebar == "event")
{
	$sidebar = "participate";
}

if ($sidebar == "%e5%8f%82%e4%b8%8e")
{
	$sidebar = "participate";
}

if ($sidebar == "%e5%85%b3%e4%ba%8e")
{
	$sidebar = "about";
}

if ($sidebar == "%e7%87%83%e7%83%a7%e2%80%8b")
{
	$sidebar = "burn";
}

if ($sidebar == "%e5%87%86%e5%a4%87")
{
	$sidebar = "prepare";
}

if ($sidebar == "%e7%85%a7%e7%89%87")
{
	$sidebar = "galleries";
}

if ($sidebar == "%e8%81%94%e7%b3%bb")
{
	$sidebar = "contact";
}

if (is_page("Home") === TRUE ||
	is_page("主页") === TRUE)
{
	$sidebar = "home";
}

get_sidebar($sidebar); 
?>

<?php get_footer(); ?>
