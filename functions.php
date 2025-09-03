<?php

/*
 * Inherit from the Twenty Sixteen theme.
 */  

function dragon_enqueue_styles() {

    $parent_style = 'parent-style'; // This is 'twentysixteen-style' for the Twenty Sixteen theme.

    wp_enqueue_style( $parent_style, get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'dragon_enqueue_styles' );

/*
 * Add a widget area to the header
 */

function dragon_widgets_init() {
    register_sidebar( array(
    'name'          => 'Top Bar',
    'id'            => 'site-outer'
  ) );
}
add_action( 'widgets_init', 'dragon_widgets_init');

/*
 * Remove references to Google fonts from the theme (we are based in China).
 */

function dragon_dequeue_google_fonts() {
    wp_dequeue_style( 'twentysixteen-fonts' );
}
add_action( 'wp_enqueue_scripts', 'dragon_dequeue_google_fonts', 20 );


function closetags($html) {
    preg_match_all('#<(?!meta|img|br|hr|input\b)\b([a-z]+)(?: .*)?(?<![/|/ ])>#iU', $html, $result);
    $openedtags = $result[1];
    preg_match_all('#</([a-z]+)>#iU', $html, $result);
    $closedtags = $result[1];
    $len_opened = count($openedtags);
    if (count($closedtags) == $len_opened) {
        return $html;
    }
    $openedtags = array_reverse($openedtags);
    for ($i=0; $i < $len_opened; $i++) {
        if (!in_array($openedtags[$i], $closedtags)) {
            $html .= '</'.$openedtags[$i].'>';
        } else {
            unset($closedtags[array_search($openedtags[$i], $closedtags)]);
        }
    }
    return $html;
} 

/*
 *  Function that creates much nicer article excerpts. 
 */

function improved_trim_excerpt($text) {
        global $post;
        if ( '' == $text ) {
      	//  Get default content.
           $text = get_the_content('');
			$text = apply_filters('the_content', $text);
		}
			$text = str_replace('\]\]\>', ']]&gt;', $text);

			//  Don't display anything past the first subheading.
			$h3pos = strpos($text, "<h3");
			if ($h3pos != FALSE)
			{
				$text = substr($text, 0, $h3pos);
			}			

			//  Filter out any scripts.
			$text = preg_replace('@<script[^>]*?>.*?</script>@si', '', $text);

			//  Filter out any figures (and their captions).
			$text = preg_replace('@<figure[^>]*?>.*?</figure>@si', '', $text);

			//  Strip out HTML but keep subheadings and paragraphs.
			$text = strip_tags($text, '<p><em><strong><h3>');

			//  Increase the length to 50 words.
			$excerpt_length = 35;

			if (function_exists("pll_current_language") &&
				pll_current_language() == "zh")
			{
				$text = mb_substr($text, 0, $excerpt_length);
			}
			else
			{
				$words = explode(' ', $text, $excerpt_length + 1);
				if (count($words)> $excerpt_length) {
					array_pop($words);
					$text = implode(' ', $words);
				}
			}

			//  Cut off after the last complete sentence.
			$sentences = explode('.', $text);    
			if (sizeof($sentences) > 1)
			{
				array_pop($sentences);
				$text = implode('.', $sentences);
			}
			else
			{
				$text .= "...";
			}

			//  Add a 'Read More...' link.
			$text = $text.'.</p>';

			$text = closetags($text);
			$text = $text.'<p><a href="'.get_permalink().'">Read More...</a></p>';

   return $text;
}

//  Replace default excerpt filter with our custom filter.
remove_filter('get_the_excerpt', 'wp_trim_excerpt');
add_filter('get_the_excerpt', 'improved_trim_excerpt');

/*
 * Helper function to get base site url.
 */

function db_get_base_url() {
  if (function_exists("pll_current_language") &&
      pll_current_language() == "zh")
  {
    return esc_url( site_url( '/' ) . pll_current_language() );
  }
  else
  {
    return esc_url( site_url());
  }
}

/*
 * Function to help display posts by category.
 */
  
function db_event_posts() {
	// the query
	$the_query = new WP_Query( array( 'category_name' => 'events', 'posts_per_page' => 10 ) ); 

	// The Loop
	if ( $the_query->have_posts() ) {
	  $string = '';
	  while ( $the_query->have_posts() ) {
		$the_query->the_post();
			$string .= '<h2>'.get_the_title().'</h2>';
			$string .= '<div class="post-thumbnail"><a href="'.get_the_permalink().'">'.get_the_post_thumbnail().'</a></div>';
			$string .= '<div class="entry-content">'.improved_trim_excerpt('').'</div>';
			wp_reset_postdata();
		  }
	  } else {
	  // no posts found
	}
	$string .= '</ul>';

	return $string;

	/* Restore original Post Data */
	wp_reset_postdata();
}
// Add a shortcode
add_shortcode('eventposts', 'db_event_posts');

// Enable shortcodes in text widgets
add_filter('widget_text', 'do_shortcode');
  
/*
 * Function to get a random principle
 */
  
function db_random_principle() {
  $index = rand( 1, 10);
  if (function_exists("pll_current_language") &&
      pll_current_language() == "zh")
  {
    if ($index == 1)
    {
      return "<h1>彻底的包容性</h1><p>任何人都可以成为龙焰的一份子；我们欢迎并尊重新加入的成员；新成员无需任何条件便可加入。</p>";
    }
    
    if ($index == 2)
    {
      return "<h1>馈赠</h1><p>龙焰致力于互赠礼物；礼物的价值在于“无条件给予”，并不要求回报或等价交换</p>";
    }
    
    if ($index == 3)
    {
      return "<h1>拒绝商品化</h1><p>为了保持“给予”的精神，我们团体努力争取营造一个良好的环境，这里没有商业赞助，也没有交易，没有广告。我们时刻准备着保护自身文化不会受到商业行为的同化，我们抵制以消费代替参与经历的行为。</p>";
    }
    
    if ($index == 4)
    {
      return "<h1>彻底的自力更生</h1><p>龙焰鼓励自我发现、锻炼并依靠自身力量。</p>";
    }
    
    if ($index == 5)
    {
      return "<h1>彻底的自我表现</h1><p>彻底的自我表现来自于每个人与众不同的礼物。除了自己或所在的团队以外，没人能决定自己要表现的内容。这些自我表现以礼物的形式献给他人。在这种精神的指导下，给予人需尊重接受人的权利和由。</p>";
    }
    
    if ($index == 6)
    {
      return "<h1>共同努力</h1><p>我们社区注重创意合作，我们努力创造、推动并保护社会网络、公共空间、艺术品以及交流方式，以此来相互支持、相互交流。</p>";
    }
    
    if ($index == 7)
    {
      return "<h1>公民责任</h1><p>我们重视民间团体。团体成员在组织活动时应意识到自身对社会公益负有责任，并努力向参与者传达这种责任。他们还必须在遵守当地和国家的法律前提下进行活动。</p>";
    }
    
    if ($index == 8)
    {
      return "<h1>不留痕迹</h1><p>我们团体尊重环境。我们承诺在我们离开时，活动场所不会留下任何物理痕迹。我们会自己打扫。如果可能的话，我们会努力将此地保持原样，甚至会更好。</p>";
    }
    
    if ($index == 9)
    {
      return "<h1>参与性</h1><p>我们社区拥有一个彻底参与性的信念。我们坚信若想要改变，无论是个人改变还是社会变革，都必须依靠人们的深度参与。为了得到， 我们付出。我们邀请所有人来和我们一起合作一起参与。通过敞开心扉的行动，我们让这个世界更加真实。</p>";
    }
    
    return "<h1>直接性</h1><p>直接经验，在很多情况下是我们文化中检验价值的最重要标准；我们寻求不断突破障碍，这些障碍存在于我们自身和内在认知之间，存在于自身和现实之间，存在于自身和社会参与之间，存在于自身和自然界之间。这种直接性参与是无法被替代的。</p>";
  }
  else
  {
    if ($index == 1)
    {
      return "<h1>Radical Inclusion</h1><p>Anyone may be a part of Burning Man. We welcome and respect the stranger. No prerequisites exist for participation in our community.</p>";
    }
    
    if ($index == 2)
    {
      return "<h1>Gifting</h1><p>Burning Man is devoted to acts of gift giving. The value of a gift is unconditional. Gifting does not contemplate a return or an exchange for something of equal value.</p>";
    }
    
    if ($index == 3)
    {
      return "<h1>Decommodification</h1><p>In order to preserve the spirit of gifting, our community seeks to create social environments that are unmediated by commercial sponsorships, transactions, or advertising. We stand ready to protect our culture from such exploitation. We resist the substitution of consumption for participatory experience.</p>";
    }
    
    if ($index == 4)
    {
      return "<h1>Self-reliance</h1><p>Burning Man encourages the individual to discover, exercise and rely on his or her inner resources.</p>";
    }
    
    if ($index == 5)
    {
      return "<h1>Self-expression</h1><p>Radical self-expression arises from the unique gifts of the individual. No one other than the individual or a collaborating group can determine its content. It is offered as a gift to others. In this spirit, the giver should respect the rights and liberties of the recipient.</p>";
    }
    
    if ($index == 6)
    {
      return "<h1>Communal Effort</h1><p>Our community values creative cooperation and collaboration. We strive to produce, promote and protect social networks, public spaces, works of art, and methods of communication that support such interaction.</p>";
    }
    
    if ($index == 7)
    {
      return "<h1>Civic Responsibility</h1><p>We value civil society. Community members who organize events should assume responsibility for public welfare and endeavor to communicate civic responsibilities to participants. They must also assume responsibility for conducting events in accordance with local, state and federal laws.</p>";
    }
    
    if ($index == 8)
    {
      return "<h1>Leaving No Trace</h1><p>Our community respects the environment. We are committed to leaving no physical trace of our activities wherever we gather. We clean up after ourselves and endeavor, whenever possible, to leave such places in a better state than when we found them.</p>";
    }
    
    if ($index == 9)
    {
      return "<h1>Participation</h1><p>Our community is committed to a radically participatory ethic. We believe that transformative change, whether in the individual or in society, can occur only through the medium of deeply personal participation. We achieve being through doing. Everyone is invited to work. Everyone is invited to play. We make the world real through actions that open the heart.</p>";
    }
    
    return "<h1>Immediacy</h1><p>Immediate experience is, in many ways, the most important touchstone of value in our culture. We seek to overcome barriers that stand between us and a recognition of our inner selves, the reality of those around us, participation in society, and contact with a natural world exceeding human powers. No idea can substitute for this experience.</p>";
  } 
}
  
/*
 * Function creates post duplicate as a draft and redirects then to the edit post screen
 */
  
function rd_duplicate_post_as_draft(){
  global $wpdb;
  if (! ( isset( $_GET['post']) || isset( $_POST['post'])  || ( isset($_REQUEST['action']) && 'rd_duplicate_post_as_draft' == $_REQUEST['action'] ) ) ) {
    wp_die('No post to duplicate has been supplied!');
  }
 
  /*
   * Nonce verification
   */
  if ( !isset( $_GET['duplicate_nonce'] ) || !wp_verify_nonce( $_GET['duplicate_nonce'], basename( __FILE__ ) ) )
    return;
 
  /*
   * get the original post id
   */
  $post_id = (isset($_GET['post']) ? absint( $_GET['post'] ) : absint( $_POST['post'] ) );
  /*
   * and all the original post data then
   */
  $post = get_post( $post_id );
 
  /*
   * if you don't want current user to be the new post author,
   * then change next couple of lines to this: $new_post_author = $post->post_author;
   */
  $current_user = wp_get_current_user();
  $new_post_author = $current_user->ID;
 
  /*
   * if post data exists, create the post duplicate
   */
  if (isset( $post ) && $post != null) {
 
    /*
     * new post data array
     */
    $args = array(
      'comment_status' => $post->comment_status,
      'ping_status'    => $post->ping_status,
      'post_author'    => $new_post_author,
      'post_content'   => $post->post_content,
      'post_excerpt'   => $post->post_excerpt,
      'post_name'      => $post->post_name,
      'post_parent'    => $post->post_parent,
      'post_password'  => $post->post_password,
      'post_status'    => 'draft',
      'post_title'     => $post->post_title,
      'post_type'      => $post->post_type,
      'to_ping'        => $post->to_ping,
      'menu_order'     => $post->menu_order
    );
 
    /*
     * insert the post by wp_insert_post() function
     */
    $new_post_id = wp_insert_post( $args );
 
    /*
     * get all current post terms ad set them to the new post draft
     */
    $taxonomies = get_object_taxonomies($post->post_type); // returns array of taxonomy names for post type, ex array("category", "post_tag");
    foreach ($taxonomies as $taxonomy) {
      $post_terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'slugs'));
      wp_set_object_terms($new_post_id, $post_terms, $taxonomy, false);
    }
 
    /*
     * duplicate all post meta just in two SQL queries
     */
    $post_meta_infos = $wpdb->get_results("SELECT meta_key, meta_value FROM $wpdb->postmeta WHERE post_id=$post_id");
    if (count($post_meta_infos)!=0) {
      $sql_query = "INSERT INTO $wpdb->postmeta (post_id, meta_key, meta_value) ";
      foreach ($post_meta_infos as $meta_info) {
        $meta_key = $meta_info->meta_key;
        $meta_value = addslashes($meta_info->meta_value);
        $sql_query_sel[]= "SELECT $new_post_id, '$meta_key', '$meta_value'";
      }
      $sql_query.= implode(" UNION ALL ", $sql_query_sel);
      $wpdb->query($sql_query);
    }
 
 
    /*
     * finally, redirect to the edit post screen for the new draft
     */
    wp_redirect( admin_url( 'post.php?action=edit&post=' . $new_post_id ) );
    exit;
  } else {
    wp_die('Post creation failed, could not find original post: ' . $post_id);
  }
}
  
add_action( 'admin_action_rd_duplicate_post_as_draft', 'rd_duplicate_post_as_draft' );
 
/*
 * Add the duplicate link to action list for post_row_actions
 */
  
function rd_duplicate_post_link( $actions, $post ) {
  if (current_user_can('edit_posts')) {
    $actions['duplicate'] = '<a href="' . wp_nonce_url('admin.php?action=rd_duplicate_post_as_draft&post=' . $post->ID, basename(__FILE__), 'duplicate_nonce' ) . '" title="Duplicate this item" rel="permalink">Duplicate</a>';
  }
  return $actions;
}
 
add_filter( 'post_row_actions', 'rd_duplicate_post_link', 10, 2 );
  
function db_get_banner()
{
	$banner_messages = [
		[
			"<a href=\"https://www.dragonburn.org/event/dragon-burn-intergalactic-harmony/\">龙焰回来了，今年五一我们再次点燃！</a>",
			"<a href=\"https://www.dragonburn.org/event/dragon-burn-intergalactic-harmony/\">Dragon Burn will return on May Bank Holiday!</a>"
		],
		[
			"<a href=\"http://www.dragonburn.org/2018/02/23/theme-camp-quick-start-guide/\">Want to start a theme camp? Here’s a quick guide to help you get started!</a>",
			"<a href=\"http://www.dragonburn.org/2018/02/23/theme-camp-quick-start-guide/\">Want to start a theme camp? Here’s a quick guide to help you get started!</a>"
		],
		[
			"<img width=\"20px\" height=\"20px\" src=\"http://www.dragonburn.org/wp-content/themes/twentysixteen-child/images/color-instagram-128.png\"><a href=\"https://www.instagram.com/dragonburnchina/\" target=\"_blank\" rel=\"noopener\">&nbsp;关注龙焰Instagram</a>",
			"<img width=\"20px\" height=\"20px\" src=\"http://www.dragonburn.org/wp-content/themes/twentysixteen-child/images/color-instagram-128.png\"><a href=\"https://www.instagram.com/dragonburnchina/\" target=\"_blank\" rel=\"noopener\">&nbsp;Follow us on Instagram!</a>"
		],
		[
			"<img width=\"20px\" height=\"20px\" src=\"http://www.dragonburn.org/wp-content/themes/twentysixteen-child/images/color-facebook-128.png\"><a href=\"https://twitter.com/dragonburnchina\" target=\"_blank\" rel=\"noopener\">&nbsp;关注龙焰Facebook</a>",
			"<img width=\"20px\" height=\"20px\" src=\"http://www.dragonburn.org/wp-content/themes/twentysixteen-child/images/color-facebook-128.png\"><a href=\"https://www.facebook.com/dragonburnchina/\" target=\"_blank\" rel=\"noopener\">&nbsp;Like us on Facebook!</a>"
		]
	];
	
	$index = rand(0, count($banner_messages) - 1);
	$banner_message = "";
  	if (function_exists("pll_current_language") &&
      	pll_current_language() == "zh")
  	{	
	  	$banner_message = $banner_messages[$index][0];
  	}
	else
	{		
	  	$banner_message = $banner_messages[$index][1];
	}
	
	return "<div class=\"banner\">".$banner_message."</div>";
}

// Remove Emojis
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Add strings for translation
// 
// HOME SIDEBAR
if (function_exists("pll_register_string"))
{
    pll_register_string('What is Dragon Burn?', 'What is Dragon Burn?');
    pll_register_string('Dragon Burn is a Shanghai-based community focusing on interactive art, music, fire and pop-up participatory imagination!',
                        'Dragon Burn is a Shanghai-based community focusing on interactive art, music, fire and pop-up participatory imagination!');
    pll_register_string('Dragon Burn Facebook', 'Dragon Burn Facebook');
    pll_register_string('Dragon Burn on Twitter', 'Dragon Burn on Twitter');
    pll_register_string('Dragon Burn on Instagram', 'Dragon Burn on Instagram');
    pll_register_string('From the Gallery', 'From the Gallery');
    pll_register_string('Visit the Image Galleries', 'Visit the Image Galleries');
    pll_register_string('See Our Guiding Principles', 'See Our Guiding Principles');
    pll_register_string('Volunteer for Dragon Burn', 'Volunteer for Dragon Burn');
    pll_register_string('Dragon Burn is a created and run by participants just like you. Dragon Burn won\'t happen without your participation!', 
                        'Dragon Burn is a created and run by participants just like you. Dragon Burn won\'t happen without your participation!');
    pll_register_string('Become a participant:', 'Become a participant:');
    pll_register_string('Volunteer Now!', 'Volunteer Now!');
    pll_register_string('Newsletter', 'Newsletter');
    pll_register_string('Sign up for Dragon Burn\'s monthly newsletter!', 'Sign up for Dragon Burn\'s monthly newsletter!');

    //	FOOTER
    pll_register_string('Participate!', 'Participate!');
    pll_register_string('Volunteer for Dragon Burn', 'Volunteer for Dragon Burn');
    pll_register_string('Start a Theme Camp', 'Start a Theme Camp');
    pll_register_string('Run an Event for the Community', 'Run an Event for the Community');
    pll_register_string('Contribute Images from Dragon Burn Events', 'Contribute Images from Dragon Burn Events');
    pll_register_string('Build an Installation at Dragon Burn', 'Build an Installation at Dragon Burn');
    pll_register_string('Host a Workshop at Dragon Burn', 'Host a Workshop at Dragon Burn');
    pll_register_string('Perform at Dragon Burn', 'Perform at Dragon Burn');
    pll_register_string('Website by Doc Bok', 'Website by Doc Bok');
    pll_register_string('Logo by Most Lonely Boy', 'Logo by Most Lonely Boy');
    pll_register_string('2018 Dragon Burn Organisation', '2017 Dragon Burn Organisation');
    pll_register_string('"Dragon Burn", "龙焰", and the original Dragon Burn Logo are trademarks belonging to Sven Aarne Serrano in China', 
                        '"Dragon Burn", "龙焰", and the original Dragon Burn Logo are trademarks belonging to Sven Aarne Serrano in China');
    pll_register_string('Translated by Elaine \'Panda\' Kang and Sueakasu', 'Translated by Elaine \'Panda\' Kang and Sueakasu');
    //pll_register_string('', '');
}

// Disable administration email verification
add_filter( 'admin_email_check_interval', '__return_false' );

?>