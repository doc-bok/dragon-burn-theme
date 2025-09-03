<?php
/**
 * The template for the sidebar containing the main widget area for pages under the Prepare section
 */

$strings = [
	["Prepare", "准备"],
	["Tickets", "门票"],
	["Survival Guide", "生存指南"],
	["What to Bring", "生存装备"],
	["Leave No Trace", "不留痕迹"],
	["Consent", "同意"],
	["Getting There", "Getting There"],
	["Frequently Asked Questions", "Frequently Asked Questions"],
];

$language_index = 0;

if (function_exists("pll_current_language") &&
	pll_current_language() == "zh")
{
	$language_index = 1;
}

?>

<?php if ( is_active_sidebar( 'sidebar-1' )  ) : ?>
  <aside id="secondary" class="sidebar widget-area" role="complementary">
    <div class="generic-sidebar">
      <h1><?php echo get_the_title(pll_get_post(175)); ?></h1>
      <ul>
		<li><a href="<?php echo get_permalink(pll_get_post(134)); ?>"><?php echo get_the_title(pll_get_post(134)); ?></a></li>
		<li><a href="<?php echo get_permalink(pll_get_post(138)); ?>"><?php echo get_the_title(pll_get_post(138)); ?></a></li>
		<li><a href="<?php echo get_permalink(pll_get_post(140)); ?>"><?php echo get_the_title(pll_get_post(140)); ?></a></li>
		<li><a href="<?php echo get_permalink(pll_get_post(142)); ?>"><?php echo get_the_title(pll_get_post(142)); ?></a></li>
		<li><a href="<?php echo get_permalink(pll_get_post(144)); ?>"><?php echo get_the_title(pll_get_post(144)); ?></a></li>
		<li><a href="<?php echo get_permalink(pll_get_post(148)); ?>"><?php echo get_the_title(pll_get_post(148)); ?></a></li>
		<li><a href="<?php echo get_permalink(pll_get_post(2092)); ?>"><?php echo get_the_title(pll_get_post(2092)); ?></a></li>
      </ul>
    </div>
  </aside><!-- .sidebar .widget-area -->
<?php endif; ?>