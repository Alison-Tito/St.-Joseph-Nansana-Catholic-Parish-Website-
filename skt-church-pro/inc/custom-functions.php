<?php
/**
 * @package SKT Church
 * Setup the WordPress core custom functions feature.
 *
*/

add_action('skt_church_optionsframework_custom_scripts', 'skt_church_optionsframework_custom_scripts');
function skt_church_optionsframework_custom_scripts() { ?>
	<script type="text/javascript">
    jQuery(document).ready(function() {
    
        jQuery('#example_showhidden').click(function() {
            jQuery('#section-example_text_hidden').fadeToggle(400);
        });
        
        if (jQuery('#example_showhidden:checked').val() !== undefined) {
            jQuery('#section-example_text_hidden').show();
        }
        
    });
    </script><?php
}

// custom javascript for head
add_action('wp_head','hook_custom_javascript');

// get_the_content format text
function get_the_content_format( $str ){
	$raw_content = apply_filters( 'the_content', $str );
	$content = str_replace( ']]>', ']]&gt;', $raw_content );
	return $content;
}
// the_content format text
function the_content_format( $str ){
	echo get_the_content_format( $str );
}

function is_google_font( $font ){
	$notGoogleFont = array( 'Arial', 'Comic Sans MS', 'FreeSans', 'Georgia', 'Lucida Sans Unicode', 'Palatino Linotype', 'Symbol', 'Tahoma', 'Trebuchet MS', 'Verdana' );
	if( in_array($font, $notGoogleFont) ){
		return false;
	}else{
		return true;
	}
}

// subhead section function
function sub_head_section( $more ) {
	$pgs = 0;
	do {
		$pgs++;
	} while ($more > $pgs);
	return $pgs;
}

//[clear]
function clear_func() {
	$clr = '<div class="clear"></div>';
	return $clr;
}
add_shortcode( 'clear', 'clear_func' );

//[separator height="20"]
function separator_shortcode_func($atts ) {
	extract( shortcode_atts( array(
		'height' => '20',
	), $atts ) );
	$sptr = '<div style="clear:both; min-height:20px; height:'.$height.'px; background:url('.get_template_directory_uri().'/images/hr_double.png) no-repeat center center transparent;"></div>';
	return $sptr;
}
add_shortcode( 'separator', 'separator_shortcode_func' );

//[blankspace height="20"]
function blankspace_shortcode_func($atts ) {
	extract( shortcode_atts( array(
		'height' => '20',
	), $atts ) );
	$sptr = '<div style="clear:both; min-height:20px; height:'.$height.'px;"></div>';
	return $sptr;
}
add_shortcode( 'blankspace', 'blankspace_shortcode_func' );


//[column_content]Your content here...[/column_content]
function column_content_func( $atts, $content = null ) {
	extract( shortcode_atts( array(
		'type' => '',
	), $atts ) );
	$colPos = strpos($type, '_last');
	if($colPos === false){
		$cnt = '<div class="'.$type.'">'.do_shortcode($content).'</div>';
	}else{
		$type = substr($type,0,$colPos);
		$cnt = '<div class="'.$type.' last_column">'.do_shortcode($content).'</div>';
	}
	return $cnt;
}
add_shortcode( 'column_content', 'column_content_func' );


//[hr]
function hrule_func() {
	$hrule = '<div class="clear hrule"></div>';
	return $hrule;
}
add_shortcode( 'hr', 'hrule_func' );


//[hr_top]
function hr_top_func() {
	$hr_top = '<div class="clear linktotop"><a title="Top of Page" href="#top">Back to Top</a></div><div class="clear hrule"></div>';
	return $hr_top;
}
add_shortcode( 'hr_top', 'hr_top_func' );


// [searchform]
function searchform_shortcode_func( $atts ){
	return get_search_form( false );
}
add_shortcode( 'searchform', 'searchform_shortcode_func' );

// accordion
function accordion_func( $atts, $content = null ) {
	$acc = '<div style="margin-top:35px;">'.get_the_content_format( do_shortcode($content) ).'<div class="clear"></div></div>';
	return $acc;
}
add_shortcode( 'accordion', 'accordion_func' );
function accordion_content_func( $atts, $content = null ) {
	extract( shortcode_atts( array(
		'title' => 'Accordion Title',
	), $atts ) );
	$content = wpautop(trim($content));
	$acn = '<div class="accordion-box"><h2>'.$title.'</h2>
			<div class="acc-content">'.$content.'</div><div class="clear"></div></div>';
	return $acn;
}
add_shortcode( 'accordion_content', 'accordion_content_func' );


// remove excerpt more
function new_excerpt_more( $more ) {
	return '... ';
}
add_filter('excerpt_more', 'new_excerpt_more');

// get post categories function
function getPostCategories(){
	$categories = get_the_category();
	$catOut = '';
	$separator = ', ';
	$catOutput = '';
	if($categories){
		foreach($categories as $category) {
			$catOutput .= '<a href="'.get_category_link( $category->term_id ).'" title="' . esc_attr( sprintf( __( "View all posts in %s", 'skt-church' ), $category->name ) ) . '">'.$category->cat_name.'</a>'.$separator;
		}
		$catOut = 'Categories: '.trim($catOutput, $separator);
	}
	return $catOut;
}

// replace last occurance of a string.
function str_lreplace($search, $replace, $subject){
	$pos = strrpos($subject, $search);
	if($pos !== false){
		$subject = substr_replace($subject, $replace, $pos, strlen($search));
	}
	return $subject;
}

function pricing_table_shortcode_func( $atts, $content = null ) {
   extract( shortcode_atts( array(
		'columns' => '4',
	), $atts ) );
	$ptbl = '<div class="pricing_table pcol'.$columns.'">'.do_shortcode( str_replace(array('<br />','\t','\n','\r','\0'.'\x0B'), array('','','','','',''), $content) ) .'<div class="clear"></div></div>';
	return $ptbl;
}
add_shortcode( 'pricing_table', 'pricing_table_shortcode_func' );

function price_column_func( $atts, $content = null ) {
   extract( shortcode_atts( array(
		'highlight' => '',
		'bgcolor' => '',
	), $atts ) );
	$pcol = '<div class="price_col '.( (strtolower($highlight) == 'yes') ? 'highlight' : '' ).'" '.( ($bgcolor!='') ? 'style="background-color:'.$bgcolor.' !important;"' : '' ) .'>'.do_shortcode( $content ) .'</div>';
    return $pcol;
}
add_shortcode( 'price_column', 'price_column_func' );

function price_column_header_func( $atts, $content = null ) {
	$pheader = '<div class="th">'.strip_tags($content).'</div>';
    return $pheader;
}
add_shortcode( 'price_header', 'price_column_header_func' );

function price_column_footer_func( $atts, $content = null ) {
   extract( shortcode_atts( array(
		'link' => '#',
	), $atts ) );
	$pfooter = '<div class="tf"><a href="'.$link.'">'.strip_tags($content).'</a></div>';
    return $pfooter;
}
add_shortcode( 'price_footer', 'price_column_footer_func' );

function price_row_footer_func( $atts, $content = null ) {
	$prow = '<div class="td">'.$content.'</div>';
    return $prow;
}
add_shortcode( 'price_row', 'price_row_footer_func' );



//*Time table Shortcode*//
function event_table_shortcode_func( $atts, $content = null ) {
   extract( shortcode_atts( array(
		
	), $atts ) );
	$ttbl = '<div class="event_table">'.do_shortcode( str_replace(array('<br />','\t','\n','\r','\0'.'\x0B'), array('','','','','',''), $content) ) .'<div class="clear"></div></div>';
	return $ttbl;
}
add_shortcode( 'event_table', 'event_table_shortcode_func' );

function event_tabel_row_func( $atts) {
	extract(shortcode_atts(array(
	'date'		=> '',
	'monthyear'		=> '',
	'title'		=> '',
	'time'		=> '',
	'place'		=> '',
	'link'		=> '',			
	), $atts));
	$trow = '<div class="event_row"><span class="date"><strong>'.$date.'</strong> <span>'.$monthyear.'</span><div class="clear"></div></span> <span class="title">'.$title.'</span><span class="start_time"><i class="fa fa-clock-o"></i>'.$time.'</span><span class="place"><i class="fa fa-map-marker"></i>'.$place.'</span><span class="rdmore"><a href="'.$link.'">Read More</a></span></div>';
    return $trow;
}
add_shortcode( 'event_table_row', 'event_tabel_row_func' );

function readmore_func( $atts) {
	extract(shortcode_atts(array(	
	'button'		=> '',	
	'links'		=> '',			
	), $atts));
	$rrow = '<div class="view-all-btn"><a href="'.$links.'">'.$button.'</a></div>';
    return $rrow;
}
add_shortcode( 'readmore-link', 'readmore_func' );


//custom post type for Sermons
function my_custom_post_sermons() {
	$labels = array(
		'name'               => __( 'Latest Sermons' ),
		'singular_name'      => __( 'Latest Sermons' ),
		'add_new'            => __( 'Add New' ),
		'add_new_item'       => __( 'Add New' ),
		'edit_item'          => __( 'Edit Sermons' ),
		'new_item'           => __( 'New Sermons' ),
		'all_items'          => __( 'All Sermons' ),
		'view_item'          => __( 'View Sermons' ),
		'search_items'       => __( 'Search Sermons' ),
		'not_found'          => __( 'No sermons found' ),
		'not_found_in_trash' => __( 'No sermons found in the Trash' ), 
		'parent_item_colon'  => '',
		'menu_name'          => 'Latest Sermons'
	);
	$args = array(
		'labels'        => $labels,
		'description'   => 'Manage Latest Sermons',
		'public'        => true,
		'menu_position' => null,
		'menu_icon'		=> 'dashicons-groups',
		'supports'      => array( 'title', 'editor', 'thumbnail' ),
		'has_archive'   => true,
	);
	register_post_type( 'sermons', $args );	
}
add_action( 'init', 'my_custom_post_sermons' );

//latest Sermons post type [latest-sermons show="3"]
function latestsermons_func( $atts ) {
   extract( shortcode_atts( array(
		'show' => 3,
	), $atts ) );

	$sermonsposts = '';
	$args = array( 'post_type' => 'sermons', 'posts_per_page' => $show );	
	query_posts( $args );
	$n = 0;
	if ( have_posts() ) {
		while ( have_posts() ) { 
			$n++;
			the_post();			
			$sermonsposts .= '<div class="list_sermons"><a href="'.get_the_permalink().'">'.get_the_post_thumbnail( get_the_ID(), array(65,65) ).'
							<h6>'.get_the_title().'</h6></a>							
							<span>Postd on '.get_the_date('j M Y,').' Pastor: '.get_the_author().'</span>
							<a href="'.get_the_permalink().'">Read More</a>												
					</div>';
		}
	}else{
		$sermonsposts .= '<div class="list_sermons">
							<a href="#"><img src="'.get_template_directory_uri()."/images/thumb_sermons1.jpg".'" alt="" />
							<h6>Praesent aliquamar</h6></a>							
							<span>Postd on 02 Apr 2014, Pastor: John Smith</span>
							<a href="#">Read More</a>												
					     </div>
						 
						 <div class="list_sermons">
							<a href="#"><img src="'.get_template_directory_uri()."/images/thumb_sermons2.jpg".'" alt="" />
							<h6>Praesent aliquamar</h6></a>							
							<span>Postd on 02 Apr 2014, Pastor: John Smith</span>
							<a href="#">Read More</a>												
				  		</div>
					
						<div class="list_sermons">
							<a href="#"><img src="'.get_template_directory_uri()."/images/thumb_sermons3.jpg".'" alt="" />
							<h6>Praesent aliquamar</h6></a>							
							<span>Postd on 02 Apr 2014, Pastor: John Smith</span>
							<a href="#">Read More</a>												
						</div>';
	}
	wp_reset_query();
	$sermonsposts .= '<div class="clear"></div>';
    return $sermonsposts;
}
add_shortcode( 'latest-sermons', 'latestsermons_func' );


//latest Sermons post type [recent-sermons show="1"]
// add meta box to team
add_action( 'admin_init', 'my_sermonspost_admin_function' );
function my_sermonspost_admin_function() {
    add_meta_box( 'sermonspost_meta_box',
        'Member Info',
        'display_sermonspost_meta_box',
        'sermons', 'normal', 'high'
    );
}
// add meta box form to team
function display_sermonspost_meta_box( $sermonspost ) {
    // Retrieve current name of the Director and Movie Rating based on review ID   
    $facebook = get_post_meta( $sermonspost->ID, 'facebook', true );
	$facebooklink = esc_url( get_post_meta( $sermonspost->ID, 'facebooklink', true ) );
    $twitter = get_post_meta( $sermonspost->ID, 'twitter', true );
	$twitterlink = esc_url( get_post_meta( $sermonspost->ID, 'twitterlink', true ) );
    $linkedin = get_post_meta( $sermonspost->ID, 'linkedin', true );
	$linkedinlink = esc_url( get_post_meta( $sermonspost->ID, 'linkedinlink', true ) );
	$pint = get_post_meta( $sermonspost->ID, 'google', true );
	$googlelink = esc_url( get_post_meta( $sermonspost->ID, 'googlelink', true ) );
    $dribbble = get_post_meta( $sermonspost->ID, 'dribbble', true );
	$dribbblelink = get_post_meta( $sermonspost->ID, 'dribbblelink', true );
    ?>
    <table width="100%">       
        <tr>
            <td width="30%">Social link 1</td>
            <td width="35%"><input type="text" name="facebook" value="<?php echo $facebook; ?>" /></td>
            <td width="35%"><input style="width:500px;" type="text" name="facebooklink" value="<?php echo $facebooklink; ?>" /></td>
        </tr>
        <tr>
            <td width="30%">Social Link 2</td>
            <td width="35%"><input type="text" name="twitter" value="<?php echo $twitter; ?>" /></td>
            <td width="35%"><input style="width:500px;" type="text" name="twitterlink" value="<?php echo $twitterlink; ?>" /></td>
        </tr>
        <tr>
            <td width="30%">Social Link 3</td>
            <td width="35%"><input type="text" name="linkedin" value="<?php echo $linkedin; ?>" /></td>
            <td width="35%"><input style="width:500px;" type="text" name="linkedinlink" value="<?php echo $linkedinlink; ?>" /></td>
        </tr>
        <tr>
            <td width="30%">Social Link 4</td>
            <td width="35%"><input type="text" name="dribbble" value="<?php echo $dribbble; ?>" /></td>
            <td width="35%"><input style="width:500px;" type="text" name="dribbblelink" value="<?php echo $dribbblelink; ?>" /></td>
        </tr>
        <tr>
            <td width="30%">Social Link 5</td>
            <td width="35%"><input type="text" name="google" value="<?php echo $pint; ?>" /></td>
            <td width="35%"><input style="width:500px;" type="text" name="googlelink" value="<?php echo $googlelink; ?>" /></td>
        </tr>
        <tr>
        	<td width="100%" colspan="3"><label style="font-size:15px;"><strong>Note: Icon name should be in lowercase without space.</strong></label></td>
        </tr>
    </table>
    <?php
}
// save team meta box form data
add_action( 'save_post', 'add_sermonspost_fields_function', 10, 2 );
function add_sermonspost_fields_function( $sermonspost_id, $sermonspost ) {
    // Check post type for testimonials
    if ( $sermonspost->post_type == 'sermons' ) {
        // Store data in post meta table if present in post data
        if ( isset($_POST['designation']) ) {
            update_post_meta( $sermonspost_id, 'designation', $_POST['designation'] );
        }
        if ( isset($_POST['facebook']) ) {
            update_post_meta( $sermonspost_id, 'facebook', $_POST['facebook'] );
        }
		if ( isset($_POST['facebooklink']) ) {
            update_post_meta( $sermonspost_id, 'facebooklink', $_POST['facebooklink'] );
        }
        if ( isset($_POST['twitter']) ) {
            update_post_meta( $sermonspost_id, 'twitter', $_POST['twitter'] );
        }
		if ( isset($_POST['twitterlink']) ) {
            update_post_meta( $sermonspost_id, 'twitterlink', $_POST['twitterlink'] );
        }
        if ( isset($_POST['linkedin']) ) {
            update_post_meta( $sermonspost_id, 'linkedin', $_POST['linkedin'] );
        }
		if ( isset($_POST['linkedinlink']) ) {
            update_post_meta( $sermonspost_id, 'linkedinlink', $_POST['linkedinlink'] );
        }
        if ( isset($_POST['dribbble']) ) {
            update_post_meta( $sermonspost_id, 'dribbble', $_POST['dribbble'] );
        }
		if ( isset($_POST['dribbblelink']) ) {
            update_post_meta( $sermonspost_id, 'dribbblelink', $_POST['dribbblelink'] );
        }
		if ( isset($_POST['google']) ) {
            update_post_meta( $sermonspost_id, 'google', $_POST['google'] );
        }
		if ( isset($_POST['googlelink']) ) {
            update_post_meta( $sermonspost_id, 'googlelink', $_POST['googlelink'] );
        }
    }
}

function recent_sermons_posts_func( $atts ) {
   extract( shortcode_atts( array(
		'col' => '',
	), $atts ) );
	  extract( shortcode_atts( array( 'show' => '',), $atts ) ); $postoutput = ''; wp_reset_query();
	$bposts = '';
	$args = array( 'post_type' => 'sermons', 'posts_per_page' => $show, 'post__not_in' => get_option('sticky_posts'), 'orderby' => 'date', 'order' => 'desc' );
	query_posts( $args );
	$n = 0;
	if ( have_posts() ) {
		while ( have_posts() ) { 
			the_post();
			$n++; if( $n%3 == 0 ) $nomargn = ' last'; else $nomargn = '';
			$designation = esc_html( get_post_meta( get_the_ID(), 'designation', true ) );
			$facebook = get_post_meta( get_the_ID(), 'facebook', true );
			$facebooklink = get_post_meta( get_the_ID(), 'facebooklink', true );
			$twitter = get_post_meta( get_the_ID(), 'twitter', true );
			$twitterlink = get_post_meta( get_the_ID(), 'twitterlink', true );
			$linkedin = get_post_meta( get_the_ID(), 'linkedin', true );
			$linkedinlink = get_post_meta( get_the_ID(), 'linkedinlink', true );
			$dribbble = get_post_meta( get_the_ID(), 'dribbble', true );
			$dribbblelink = get_post_meta( get_the_ID(), 'dribbblelink', true );
			$pint = get_post_meta( get_the_ID(), 'google', true );
			$googlelink = get_post_meta( get_the_ID(), 'googlelink', true );
			 
				$bposts .= '<div class="sermons-listing'.$nomargn.'">';
			$bposts .= '<div class="box_first"><a href="'.get_the_permalink().'">'.get_the_post_thumbnail().'
							<h5>'.get_the_title().'</h5></a>							
							<p>'.skt_church_string_limit_words(get_the_excerpt(),5).' Postd on '.get_the_date('j M Y,').' Pastor: '.get_the_author().'</p>							
						</div>';
			$bposts .= '<div class="box_second"><div class="social-links">';
				if( $facebook != '' ){
									$bposts .= '<a href="'.$facebooklink.'" title="'.$facebook.'" target="_blank"><i class="fa fa-'.$facebook.' fa-lg"></i></a>';
								}
								if( $twitter != '' ){
									$bposts .= '<a href="'.$twitterlink.'" title="'.$twitter.'" target="_blank"><i class="fa fa-'.$twitter.' fa-lg"></i></a>';
								}
								if( $linkedin != '' ){
									$bposts .= '<a href="'.$linkedinlink.'" title="'.$linkedin.'" target="_blank"><i class="fa fa-'.$linkedin.' fa-lg"></i></a>';
								}
								if( $dribbble != '' ){
									$bposts .= '<a href="'.$dribbblelink.'" title="'.$dribbble.'" target="_blank"><i class="fa fa-'.$dribbble.' fa-lg"></i></a>';
								}
								if( $pint != '' ){
									$bposts .= '<a href="'.$googlelink.'" title="'.$pint.'" target="_blank"><i class="fa fa-'.$pint.' fa-lg"></i></a>';
								}			
			$bposts .= '</div></div><div class="clear"></div></div>';
		}
	}else{
		$bposts .= '<div class="sermons-listing">
		 <div class="box_first">
			<a href="#"><img src="'.get_template_directory_uri()."/images/thumb01.jpg".'" alt="" />
			<h5>Love the Lord Your God with All Your Heart</h5></a>
			<p> Latest Message from Rodney Stratton. February 12, 2014. Category: Faith </p>
      </div>     
      <div class="box_second">
	   <div class="social-links">
			<a target="_blank" title="facebook" href="#"><i class="fa fa-youtube-play fa-lg"></i></a>
			<a target="_blank" title="twitter" href="#"><i class="fa fa-headphones fa-lg"></i></a>
			<a target="_blank" title="dribbble" href="#"><i class="fa fa-file-pdf-o fa-lg"></i></a>
			<a target="_blank" title="google" href="#"><i class="fa fa-link fa-lg"></i></a>     
     </div>
  </div>';
	}
	wp_reset_query();
	$bposts .= '<div class="clear"></div></div>';
    return $bposts;
}
add_shortcode( 'recent-sermons', 'recent_sermons_posts_func' );


//custom post type for Pastors
function my_custom_post_pastors() {
	$labels = array(
		'name'               => __( 'Our Pastors' ),
		'singular_name'      => __( 'Our Pastors' ),
		'add_new'            => __( 'Add New' ),
		'add_new_item'       => __( 'Add New' ),
		'edit_item'          => __( 'Edit Pastors' ),
		'new_item'           => __( 'New Pastors' ),
		'all_items'          => __( 'All Pastors' ),
		'view_item'          => __( 'View Pastors' ),
		'search_items'       => __( 'Search Pastors' ),
		'not_found'          => __( 'No pastors found' ),
		'not_found_in_trash' => __( 'No pastors found in the Trash' ), 
		'parent_item_colon'  => '',
		'menu_name'          => 'Our Pastors'
	);
	$args = array(
		'labels'        => $labels,
		'description'   => 'Manage Our Pastors',
		'public'        => true,
		'menu_position' => null,
		'menu_icon'		=> 'dashicons-groups',
		'supports'      => array( 'title', 'editor', 'thumbnail' ),
		'has_archive'   => true,
	);
	register_post_type( 'our-pastors', $args );	
}
add_action( 'init', 'my_custom_post_pastors' );

//our Pastors post type [our-pastors show="2"]
function ourpastors_func( $atts ) {
   extract( shortcode_atts( array(
		'show' => 2,
	), $atts ) );

	$pastorposts = '';
	$args = array( 'post_type' => 'our-pastors', 'posts_per_page' => $show );	
	query_posts( $args );
	$n = 0;
	if ( have_posts() ) {
		while ( have_posts() ) { 
			
			the_post();
			$n++;				
			$pastorposts .= '<div class="list_pastors '.(($n%2==0) ? 'lastpost' : '').'"><a href="'.get_the_permalink().'">'.get_the_post_thumbnail().'
							<h6>'.get_the_title().'</h6></a>							
							<span>'.get_post_meta( get_the_ID(), 'pastor_position', true ).'</span>
							<p>'.skt_church_string_limit_words(get_the_excerpt(),10).'</p>										
					</div>';
		}
	}else{
		$pastorposts .= '<div class="list_pastors">
							<a href="#"><img src="'.get_template_directory_uri()."/images/pastor-thumb1.jpg".'" alt="" />
							<h6>Praesent aliquamar</h6></a>	
							<span>Senior Pastor</span>						
							<p>Suspendisse rutrum tincidunt augue sit amet scing. Aliquam ut nulla risus....</p>																
					     </div>
					
						<div class="list_pastors lastpost">
							<a href="#"><img src="'.get_template_directory_uri()."/images/pastor-thumb2.jpg".'" alt="" />
							<h6>Praesent aliquamar</h6></a>	
							<span>Assistant Pastor</span>							
							<p>Suspendisse rutrum tincidunt augue sit amet scing. Aliquam ut nulla risus....</p>				
						</div>';
	}
	wp_reset_query();
	$pastorposts .= '<div class="clear"></div>';
    return $pastorposts;
}
add_shortcode( 'our-pastors', 'ourpastors_func' );


// add meta box to Pastor
add_action( 'admin_init', 'my_pastors_admin' );
function my_pastors_admin() {
    add_meta_box( 'pastors_meta_box',
        'Our Pastors Info',
        'display_pastors_meta_box',
        'our-pastors', 'normal', 'high'
    );
}

// add meta box form to teammember
function display_pastors_meta_box( $pastor ) {
    // Retrieve current name of the Director and Movie Rating based on review ID
    $position = esc_html( get_post_meta( $pastor->ID, 'pastor_position', true ) );	
    ?>
    <table width="100%">
        <tr>
            <td width="20%">Pastor Position</td>
            <td width="80%"><input type="text" size="80" name="pastor_position" value="<?php echo $position; ?>" /></td>
        </tr>        
    </table>
    <?php 
}

// save team meta box form data
add_action( 'save_post', 'add_pastor_fields', 10, 2 );
function add_pastor_fields( $pastor_id, $pastor ) {
    // Check post type for team
    if ( $pastor->post_type == 'our-pastors' ) {
        // Store data in post meta table if present in post data
        if ( isset( $_POST['pastor_position'] ) && $_POST['pastor_position'] != '' ) {
            update_post_meta( $pastor_id, 'pastor_position', $_POST['pastor_position'] );
        }
		
    }
}


//custom post type Our Ministries
function my_custom_post_ministries() {
	$labels = array(
		'name'               => __( 'Our Ministries' ),
		'singular_name'      => __( 'Our Ministries' ),
		'add_new'            => __( 'Add New' ),
		'add_new_item'       => __( 'Add New' ),
		'edit_item'          => __( 'Edit Ministries' ),
		'new_item'           => __( 'New Ministries' ),
		'all_items'          => __( 'All Ministries' ),
		'view_item'          => __( 'View Ministries' ),
		'search_items'       => __( 'Search Ministries' ),
		'not_found'          => __( 'No ministries found' ),
		'not_found_in_trash' => __( 'No ministries found in the Trash' ), 
		'parent_item_colon'  => '',
		'menu_name'          => 'Our Ministries'
	);
	$args = array(
		'labels'        => $labels,
		'description'   => 'Manage Ministries',
		'public'        => true,
		'menu_position' => null,
		'menu_icon'		=> 'dashicons-groups',
		'supports'      => array( 'title', 'editor', 'thumbnail' ),
		'has_archive'   => true,
	);
	register_post_type( 'our-ministries', $args );	
}
add_action( 'init', 'my_custom_post_ministries' );

//our Pastors post type [our-pastors show="2"]
function ministries_func( $atts ) {
   extract( shortcode_atts( array(
		'show' => 2,
	), $atts ) );

	$miniposts = '';
	$args = array( 'post_type' => 'our-ministries', 'posts_per_page' => $show );	
	query_posts( $args );
	$n = 0;
	if ( have_posts() ) {
		while ( have_posts() ) { 
			
			the_post();
			$n++;				
			$miniposts .= '<div class="list_pastors '.(($n%2==0) ? 'lastpost' : '').'"><a href="'.get_the_permalink().'">'.get_the_post_thumbnail().'
							<h6>'.get_the_title().'</h6></a>							
							<p>'.skt_church_string_limit_words(get_the_excerpt(),10).'</p>	
							<a href="'.get_the_permalink().'">Read More</a>	
					</div>';
		}
	}else{
		$miniposts .= '<div class="list_pastors">
							<a href="#"><img src="'.get_template_directory_uri()."/images/ministries-thumb1.jpg".'" alt="" />
							<h6>Praesent aliquamar</h6></a>												
							<p>Suspendisse rutrum tincidunt augue sit amet scing. Aliquam ut nulla risus....</p>
							<a href="#">Read More</a>																	
					     </div>
					
						<div class="list_pastors lastpost">
							<a href="#"><img src="'.get_template_directory_uri()."/images/ministries-thumb2.jpg".'" alt="" />
							<h6>Praesent aliquamar</h6></a>														
							<p>Suspendisse rutrum tincidunt augue sit amet scing. Aliquam ut nulla risus....</p>
							<a href="#">Read More</a>					
						</div>';
	}
	wp_reset_query();
	$miniposts .= '<div class="clear"></div>';
    return $miniposts;
}
add_shortcode( 'our-ministries', 'ministries_func' );



// custom post type for Success Story
function my_custom_post_success_story() {
	$labels = array(
		'name'               => __( 'Success Story','skt-church'),
		'singular_name'      => __( 'Success Story','skt-church'),
		'add_new'            => __( 'Add Success Story','skt-church'),
		'add_new_item'       => __( 'Add New Success Story','skt-church'),
		'edit_item'          => __( 'Edit Success Story','skt-church'),
		'new_item'           => __( 'New Success Story','skt-church'),
		'all_items'          => __( 'All Success Story','skt-church'),
		'view_item'          => __( 'View Success Story','skt-church'),
		'search_items'       => __( 'Search Success Story','skt-church'),
		'not_found'          => __( 'No success story found','skt-church'),
		'not_found_in_trash' => __( 'No success story found in the Trash','skt-church'), 
		'parent_item_colon'  => '',
		'menu_name'          => 'Success Story'
	);
	$args = array(
		'labels'        => $labels,
		'description'   => 'Manage Success Story',
		'public'        => true,
		'menu_icon'		=> 'dashicons-format-quote',
		'menu_position' => null,
		'supports'      => array( 'title', 'editor', 'thumbnail'),
		'has_archive'   => true,
	);
	register_post_type( 'success-story', $args );	
}
add_action( 'init', 'my_custom_post_success_story' );

//Testimonials function
function success_story_output_func( $atts ){
	$testimonialoutput = '<div id="testimonials"><div class="quotes">
            <ul>';
	wp_reset_query();
	query_posts('post_type=success-story');
	if ( have_posts() ) :
		while ( have_posts() ) : the_post();
			$testimonialoutput .= '
  			 <li>
			 	<div class="tm_thumb">'.get_the_post_thumbnail( get_the_ID(), array(136,136) ).'</div>
				<div class="tm_description">
				  '.content(60).'
				  <h6> '.get_the_title().'</h6>				  
				</div>				
              </li>
			';
		endwhile;
		 $testimonialoutput .= '</ul></div></div>';
	else:
	  $testimonialoutput = '<div id="testimonials">
          <div class="quotes">
            <ul>
              <li>
                 <div class="tm_thumb"><img src="'.get_template_directory_uri()."/images/testimonial.jpg".'" alt="" /></div>
                  <div class="tm_description">
				   <p>Aliquam et varius orci, ut ornare justo. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque augue metus, blandit vel nibh sed, sollicitudin placerat quam. Quisque id scelerisque nibh. Phasellus in orci et felis tristique finibus non quis erat. Quisque nec congue nunc, sagittis aliquet orci. Quisque pulvinar feugiat sodales. Nam fermentum tempus odio sed euismod Quisque pulvinar feugiat sodales. Nam fermentum tempus odio sed euismod.</p>
                   <h6>Eficitur Sodale</h6>				  
				  </div>              
              </li>
			  
              <li>
                 <div class="tm_thumb"><img src="'.get_template_directory_uri()."/images/testimonial.jpg".'" alt="" /></div>
                  <div class="tm_description">
				   <p>That which can be asserted Aliquam et varius orci, ut ornare justo. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque augue metus, blandit vel nibh sed, sollicitudin placerat quam. Quisque id scelerisque nibh. Phasellus in orci et felis tristique finibus non quiserat. Quisque nec congue nunc, sagittis aliquet orci. Quisque pulvinar feugiat sodales euismod Quisque pulvinar feugiat sodales. Nam fermentum tempus odio sed euismod.</p>
                   <h6>Christopher Hitchens </h6>				  
				  </div>              
              </li>
			               
            </ul>         
    </div>  
  </div> ';			
	  endif;  
	wp_reset_query();
	$testimonialoutput .= '</div>';
	
	return $testimonialoutput;
}
add_shortcode( 'success-story', 'success_story_output_func' );

/*Latest news Function*/
function latestpostsoutput_func( $atts ){
   extract( shortcode_atts( array(
		'show' => 4,
	), $atts ) );
	$postoutput = '';
	wp_reset_query();
	$n = 0;
	query_posts(  array( 'posts_per_page'=>$show, 'post__not_in' => get_option('sticky_posts') )  );
	if ( have_posts() ) :
		while ( have_posts() ) : the_post();
			$n++;
			if( $n%2==0 ) 
			$nomgn = 'last';
			else
			$nomgn = ' ';
			if ( has_post_thumbnail()) {
				$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full');
				$imgUrl = $large_image_url[0];
			}else{
				$imgUrl = get_template_directory_uri().'/images/img_404.png';
			} 
			
			$postoutput .= '<div class="news-box '.$nomgn.'">
							  <div class="imbbox">
								<a href="'.get_the_permalink().'"><img src="'.$imgUrl.'" alt="" /></a>																				
							 </div>
							 <a href="'.get_the_permalink().'"><h5>'.get_the_title().'</h5></a>	
							 <span class="date-time">'.get_the_date('j F Y').'</span>	
							 <p>'.skt_church_string_limit_words(get_the_excerpt(),18).'</p>							
							<div class="clear"></div>
                        </div>';		
		endwhile;
	endif;
	wp_reset_query();
	$postoutput .= '<div class="clear"></div>';
	
	return $postoutput;
}
add_shortcode( 'latest-news', 'latestpostsoutput_func' );



/*Latest news Function*/
function footer_recent_posts_func( $atts ){
   extract( shortcode_atts( array(
		'show' => 4,
	), $atts ) );
	$frp = '';
	wp_reset_query();
	$n = 0;
	query_posts(  array( 'posts_per_page'=>$show, 'post__not_in' => get_option('sticky_posts') )  );
	if ( have_posts() ) :
		while ( have_posts() ) : the_post();
			$n++;
			if( $n%2==0 ) 
			$nomgn = 'last';
			else
			$nomgn = ' ';
			if ( has_post_thumbnail()) {
				$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full');
				$imgUrl = $large_image_url[0];
			}else{
				$imgUrl = get_template_directory_uri().'/images/img_404.png';
			} 
			
			$frp .= '<div class="recent-post '.$nomgn.'">
							 <a href="'.get_the_permalink().'"><img src="'.$imgUrl.'" alt="" /></a>						 
							 <a href="'.get_the_permalink().'"><h6>'.get_the_title().'</h6></a>								
							 <p>'.skt_church_string_limit_words(get_the_excerpt(),12).'</p>							
							<div class="clear"></div>
                        </div>';		
		endwhile;
	endif;
	wp_reset_query();
	$frp .= '<div class="clear"></div>';
	
	return $frp;
}
add_shortcode( 'footer-posts', 'footer_recent_posts_func' );


//custom post type for Our Team
function my_custom_post_team() {
	$labels = array(
		'name'               => __( 'Our Team', 'skt-church' ),
		'singular_name'      => __( 'Our Team', 'skt-church' ),
		'add_new'            => __( 'Add New', 'skt-church' ),
		'add_new_item'       => __( 'Add New Team Member', 'skt-church' ),
		'edit_item'          => __( 'Edit Team Member', 'skt-church' ),
		'new_item'           => __( 'New Member', 'skt-church' ),
		'all_items'          => __( 'All Members', 'skt-church' ),
		'view_item'          => __( 'View Members', 'skt-church' ),
		'search_items'       => __( 'Search Team Members', 'skt-church' ),
		'not_found'          => __( 'No Team members found', 'skt-church' ),
		'not_found_in_trash' => __( 'No Team members found in the Trash', 'skt-church' ), 
		'parent_item_colon'  => '',
		'menu_name'          => 'Our Team'
	);
	$args = array(
		'labels'        => $labels,
		'description'   => 'Manage Team',
		'public'        => true,
		'menu_position' => null,
		'menu_icon'		=> 'dashicons-groups',
		'supports'      => array( 'title', 'editor', 'thumbnail' ),
		'rewrite' => array('slug' => 'our-team'),
		'has_archive'   => true,
	);
	register_post_type( 'team', $args );
}
add_action( 'init', 'my_custom_post_team' );

// add meta box to team
add_action( 'admin_init', 'my_team_admin_function' );
function my_team_admin_function() {
    add_meta_box( 'team_meta_box',
        'Member Info',
        'display_team_meta_box',
        'team', 'normal', 'high'
    );
}
// add meta box form to team
function display_team_meta_box( $team ) {
    // Retrieve current name of the Director and Movie Rating based on review ID
    $designation = esc_html( get_post_meta( $team->ID, 'designation', true ) );
    $facebook = get_post_meta( $team->ID, 'facebook', true );
	$facebooklink = esc_url( get_post_meta( $team->ID, 'facebooklink', true ) );
    $twitter = get_post_meta( $team->ID, 'twitter', true );
	$twitterlink = esc_url( get_post_meta( $team->ID, 'twitterlink', true ) );
    $linkedin = get_post_meta( $team->ID, 'linkedin', true );
	$linkedinlink = esc_url( get_post_meta( $team->ID, 'linkedinlink', true ) );
	$pint = get_post_meta( $team->ID, 'google', true );
	$googlelink = esc_url( get_post_meta( $team->ID, 'googlelink', true ) );
    $dribbble = get_post_meta( $team->ID, 'dribbble', true );
	$dribbblelink = get_post_meta( $team->ID, 'dribbblelink', true );
    ?>
    <table width="100%">
        <tr>
            <td width="20%">Designation </td>
            <td width="80%"><input type="text" name="designation" value="<?php echo $designation; ?>" /></td>
        </tr>
        <tr>
            <td width="20%">Social link 1</td>
            <td width="40%"><input type="text" name="facebook" value="<?php echo $facebook; ?>" /></td>
            <td width="40%"><input style="width:500px;" type="text" name="facebooklink" value="<?php echo $facebooklink; ?>" /></td>
        </tr>
        <tr>
            <td width="20%">Social Link 2</td>
            <td width="40%"><input type="text" name="twitter" value="<?php echo $twitter; ?>" /></td>
            <td width="40%"><input style="width:500px;" type="text" name="twitterlink" value="<?php echo $twitterlink; ?>" /></td>
        </tr>
        <tr>
            <td width="20%">Social Link 3</td>
            <td width="40%"><input type="text" name="linkedin" value="<?php echo $linkedin; ?>" /></td>
            <td width="40%"><input style="width:500px;" type="text" name="linkedinlink" value="<?php echo $linkedinlink; ?>" /></td>
        </tr>
        <tr>
            <td width="20%">Social Link 4</td>
            <td width="40%"><input type="text" name="dribbble" value="<?php echo $dribbble; ?>" /></td>
            <td width="40%"><input style="width:500px;" type="text" name="dribbblelink" value="<?php echo $dribbblelink; ?>" /></td>
        </tr>
        <tr>
            <td width="20%">Social Link 5</td>
            <td width="40%"><input type="text" name="google" value="<?php echo $pint; ?>" /></td>
            <td width="40%"><input style="width:500px;" type="text" name="googlelink" value="<?php echo $googlelink; ?>" /></td>
        </tr>
        <tr>
        	<td width="100%" colspan="3"><label style="font-size:12px;"><strong>Note:</strong> Icon name should be in lowercase without space. More social icons can be found at: http://fortawesome.github.io/Font-Awesome/icons/</label> </td>
        </tr>
    </table>
    <?php   
}
// save team meta box form data
add_action( 'save_post', 'add_team_fields_function', 10, 2 );
function add_team_fields_function( $team_id, $team ) {
    // Check post type for testimonials
    if ( $team->post_type == 'team' ) {
        // Store data in post meta table if present in post data
        if ( isset($_POST['designation']) ) {
            update_post_meta( $team_id, 'designation', $_POST['designation'] );
        }
        if ( isset($_POST['facebook']) ) {
            update_post_meta( $team_id, 'facebook', $_POST['facebook'] );
        }
		if ( isset($_POST['facebooklink']) ) {
            update_post_meta( $team_id, 'facebooklink', $_POST['facebooklink'] );
        }
        if ( isset($_POST['twitter']) ) {
            update_post_meta( $team_id, 'twitter', $_POST['twitter'] );
        }
		if ( isset($_POST['twitterlink']) ) {
            update_post_meta( $team_id, 'twitterlink', $_POST['twitterlink'] );
        }
        if ( isset($_POST['linkedin']) ) {
            update_post_meta( $team_id, 'linkedin', $_POST['linkedin'] );
        }
		if ( isset($_POST['linkedinlink']) ) {
            update_post_meta( $team_id, 'linkedinlink', $_POST['linkedinlink'] );
        }
        if ( isset($_POST['dribbble']) ) {
            update_post_meta( $team_id, 'dribbble', $_POST['dribbble'] );
        }
		if ( isset($_POST['dribbblelink']) ) {
            update_post_meta( $team_id, 'dribbblelink', $_POST['dribbblelink'] );
        }
		if ( isset($_POST['google']) ) {
            update_post_meta( $team_id, 'google', $_POST['google'] );
        }
		if ( isset($_POST['googlelink']) ) {
            update_post_meta( $team_id, 'googlelink', $_POST['googlelink'] );
        }
    }
}

function ourteamposts_func( $atts ) {
   extract( shortcode_atts( array(
		'col' => '',
	), $atts ) );
	  extract( shortcode_atts( array( 'show' => '',), $atts ) ); $postoutput = ''; wp_reset_query();
	$bposts = '<div class="section-teammember">';
	$args = array( 'post_type' => 'team', 'posts_per_page' => $show, 'post__not_in' => get_option('sticky_posts'), 'orderby' => 'date', 'order' => 'desc' );
	query_posts( $args );
	$n = 0;
	if ( have_posts() ) {
		while ( have_posts() ) { 
			the_post();
			$n++; if( $n%4 == 0 ) $nomargn = ' last'; else $nomargn = '';
			$designation = esc_html( get_post_meta( get_the_ID(), 'designation', true ) );
			$facebook = get_post_meta( get_the_ID(), 'facebook', true );
			$facebooklink = get_post_meta( get_the_ID(), 'facebooklink', true );
			$twitter = get_post_meta( get_the_ID(), 'twitter', true );
			$twitterlink = get_post_meta( get_the_ID(), 'twitterlink', true );
			$linkedin = get_post_meta( get_the_ID(), 'linkedin', true );
			$linkedinlink = get_post_meta( get_the_ID(), 'linkedinlink', true );
			$dribbble = get_post_meta( get_the_ID(), 'dribbble', true );
			$dribbblelink = get_post_meta( get_the_ID(), 'dribbblelink', true );
			$pint = get_post_meta( get_the_ID(), 'google', true );
			$googlelink = get_post_meta( get_the_ID(), 'googlelink', true );
			 
				$bposts .= '<div class="teammember-list'.$nomargn.'">';
			$bposts .= '<a href="'.get_permalink().'" title="'.get_the_title().'">'.get_the_post_thumbnail( get_the_ID(), array(150,150) ).'</a>
				<h5>'.get_the_title().'</h5>
				<div class="member-desination">'.$designation.'</div>';
			$bposts .= '<div class="member-social-icon">';
								if( $facebook != '' ){
									$bposts .= '<a href="'.$facebooklink.'" title="'.$facebook.'" target="_blank"><i class="fa fa-'.$facebook.' fa-lg"></i></a>';
								}
								if( $twitter != '' ){
									$bposts .= '<a href="'.$twitterlink.'" title="'.$twitter.'" target="_blank"><i class="fa fa-'.$twitter.' fa-lg"></i></a>';
								}
								if( $linkedin != '' ){
									$bposts .= '<a href="'.$linkedinlink.'" title="'.$linkedin.'" target="_blank"><i class="fa fa-'.$linkedin.' fa-lg"></i></a>';
								}
								if( $dribbble != '' ){
									$bposts .= '<a href="'.$dribbblelink.'" title="'.$dribbble.'" target="_blank"><i class="fa fa-'.$dribbble.' fa-lg"></i></a>';
								}
								if( $pint != '' ){
									$bposts .= '<a href="'.$googlelink.'" title="'.$pint.'" target="_blank"><i class="fa fa-'.$pint.' fa-lg"></i></a><div class="clear"></div>';
								}
				$bposts .= '</div>';
			$bposts .= '</div>';
		}
	}else{
		$bposts .= 'There area no found team member';
	}
	wp_reset_query();
	$bposts .= '<div class="clear"></div></div>';
    return $bposts;
}
add_shortcode( 'ourteam', 'ourteamposts_func' );


// shortcode for custom width
function skt_church_custom_width_func($atts, $content = null){
		extract(shortcode_atts(array(
			'width'		=> 'width',						
			'class'		=> null
		), $atts));
		return '<div class="'.$class.'" style="width:'.$width.';">'.do_shortcode($content).'</div>';		
}

add_shortcode('area','skt_church_custom_width_func');


// Social Icon Shortcodes

function skt_church_social_area($atts,$content = null){
  return '<div class="social-icons">'.do_shortcode($content).'</div>';
 }
add_shortcode('social_area','skt_church_social_area');

function skt_church_social($atts){
 extract(shortcode_atts(array(
  'icon' => '',
  'link' => ''
 ),$atts));
  return '<a href="'.$link.'" target="_blank" class="fa fa-'.$icon.' fa-1x" title="'.$icon.'"></a>';
 }
add_shortcode('social','skt_church_social');


function contactform_func( $atts ) {
    $atts = shortcode_atts( array(
        'to_email' => get_bloginfo('admin_email'),
		'title' => 'Contact enquiry - '.home_url( '/' ),
    ), $atts );

	$cform = "<div class=\"main-form-area\" id=\"contactform_main\">";

	$cerr = array();
	if( isset($_POST['c_submit']) && $_POST['c_submit']=='Submit' ){
		$name 			= trim( $_POST['c_name'] );
		$email 			= trim( $_POST['c_email'] );
		$phone 			= trim( $_POST['c_phone'] );
		$website		= trim( $_POST['c_website'] );
		$comments 		= trim( $_POST['c_comments'] );
		$captcha 		= trim( $_POST['c_captcha'] );
		$captcha_cnf	= trim( $_POST['c_captcha_confirm'] );

		if( !$name )
			$cerr['name'] = 'Please enter your name.';
		if( ! filter_var($email, FILTER_VALIDATE_EMAIL) ) 
			$cerr['email'] = 'Please enter a valid email.';
		if( !$phone )
			$cerr['phone'] = 'Please enter your phone number.';
		if( !$comments )
			$cerr['comments'] = 'Please enter your message.';
		if( !$captcha || (md5($captcha) != $captcha_cnf) )
			$cerr['captcha'] = 'Please enter the correct answer.';

		if( count($cerr) == 0 ){
			$subject = $atts['title'];
			$headers = "From: ".$name." <" . strip_tags($email) . ">\r\n";
			$headers .= "MIME-Version: 1.0\r\n";
			$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";

			$message = '<html><body>
							<table>
								<tr><td>Name: </td><td>'.$name.'</td></tr>
								<tr><td>Email: </td><td>'.$email.'</td></tr>
								<tr><td>Phone: </td><td>'.$phone.'</td></tr>
								<tr><td>Website: </td><td>'.$website.'</td></tr>
								<tr><td>Message: </td><td>'.$comments.'</td></tr>
							</table>
						</body>
					</html>';
			mail( $atts['to_email'], $subject, $message, $headers);
			$cform .= '<div class="success_msg">Thank you! A representative will get back to you very shortly.</div>';
			unset( $name, $email, $phone, $website, $comments, $captcha );
		}else{
			$cform .= '<div class="error_msg">';
			$cform .= implode('<br />',$cerr);
			$cform .= '</div>';
		}
	}

	$capNum1 	= rand(1,4);
	$capNum2 	= rand(1,5);
	$capSum		= $capNum1 + $capNum2;
	$sumStr		= $capNum1." + ".$capNum2 ." = ";

	$cform .= "<form name=\"contactform\" action=\"#contactform_main\" method=\"post\">
			<p><input type=\"text\" name=\"c_name\" value=\"". ( ( empty($name) == false ) ? $name : "" ) ."\" placeholder=\"Name\" /></p>
			<p><input type=\"email\" name=\"c_email\" value=\"". ( ( empty($email) == false ) ? $email : "" ) ."\" placeholder=\"Email\" /></p><div class=\"clear\"></div>
			<p><input type=\"tel\" name=\"c_phone\" value=\"". ( ( empty($phone) == false ) ? $phone : "" ) ."\" placeholder=\"Phone\" /></p>
			<p><input type=\"url\" name=\"c_website\" value=\"". ( ( empty($website) == false ) ? $website : "" ) ."\" placeholder=\"Website with prefix http://\" /></p><div class=\"clear\"></div>
			<p><textarea name=\"c_comments\" placeholder=\"Message\">". ( ( empty($comments) == false ) ? $comments : "" ) ."</textarea></p><div class=\"clear\"></div>";
	$cform .= "<p><span class=\"capcode\">$sumStr</span><input style=\"width:200px;\" type=\"text\" placeholder=\"Captcha\" value=\"". ( ( empty($captcha) == false ) ? $captcha : "" ) ."\" name=\"c_captcha\" /><input type=\"hidden\" name=\"c_captcha_confirm\" value=\"". md5($capSum)."\"></p><div class=\"clear\"></div>";
	$cform .= "<p class=\"sub\"><input type=\"submit\" name=\"c_submit\" value=\"Submit\" class=\"search-submit\" /></p>
		</form>
	</div>";

    return $cform;
}
add_shortcode( 'contactform', 'contactform_func' );

//custom post type for Our photogallery
function my_custom_post_photogallery() {
	$labels = array(
		'name'               => __( 'Photo Gallery','skt-church' ),
		'singular_name'      => __( 'Photo Gallery','skt-church' ),
		'add_new'            => __( 'Add New','skt-church' ),
		'add_new_item'       => __( 'Add New Image','skt-church' ),
		'edit_item'          => __( 'Edit Image','skt-church' ),
		'new_item'           => __( 'New Image','skt-church' ),
		'all_items'          => __( 'All Images','skt-church' ),
		'view_item'          => __( 'View Image','skt-church' ),
		'search_items'       => __( 'Search Images','skt-church' ),
		'not_found'          => __( 'No images found','skt-church' ),
		'not_found_in_trash' => __( 'No images found in the Trash','skt-church' ), 
		'parent_item_colon'  => '',
		'menu_name'          => 'Photo Gallery'
	);
	$args = array(
		'labels'        => $labels,
		'description'   => 'Manage Photo Gallery',
		'public'        => true,
		'menu_icon'		=> 'dashicons-format-image',
		'menu_position' => null,
		'supports'      => array( 'title', 'editor', 'thumbnail' ),
		'has_archive'   => true,
	);
	register_post_type( 'photogallery', $args );
}
add_action( 'init', 'my_custom_post_photogallery' );


//  register gallery taxonomy
register_taxonomy( "gallerycategory", 
	array("photogallery"), 
	array(
		"hierarchical" => true, 
		"label" => "Gallery Category", 
		"singular_label" => "Photo Gallery", 
		"rewrite" => true
	)
);

add_action("manage_posts_custom_column",  "photogallery_custom_columns");
add_filter("manage_edit-photogallery_columns", "photogallery_edit_columns");
function photogallery_edit_columns($columns){
	$columns = array(
		"cb" => '<input type="checkbox" />',
		"title" => "Gallery Title",
		"pcategory" => "Gallery Category",
		"view" => "Image",
		"date" => "Date",
	);
	return $columns;
}
function photogallery_custom_columns($column){
	global $post;
	switch ($column) {
		case "pcategory":
			echo get_the_term_list($post->ID, 'gallerycategory', '', ', ','');
		break;
		case "view":
			the_post_thumbnail('thumbnail');
		break;
		case "date":

		break;
	}
}


//[photogallery filter="false"]
function photogallery_shortcode_func( $atts ) {
	extract( shortcode_atts( array(
		'show' => -1,
		'filter' => 'true'
	), $atts ) );
	$pfStr = '';

	$pfStr .= '<div class="photobooth">';
	if( $filter == 'true' ){
		$pfStr .= '<div class="filter-gallery"><ul class="clean" id="filter"><li class="current"><a href="javascript:void(0)">All</a></li>';
		$categories = get_categories( array('taxonomy' => 'gallerycategory') );
		foreach ($categories as $category) {
			$pfStr .= '<li><a href="javascript:void(0)">'.$category->name.'</a></li>';
		}
		$pfStr .= '</ul></div>';
	}

	$pfStr .= '<div class="gallery"><ul class="clean" id="portfolio">';
	$j=0;
	query_posts('post_type=photogallery&posts_per_page='.$show); 
	if ( have_posts() ) : while ( have_posts() ) : the_post(); 
	$j++;
		$videoUrl = get_post_meta( get_the_ID(), 'video_file_url', true);
		$imgSrc = wp_get_attachment_image_src( get_post_thumbnail_id(), array(274, 237));
		$terms = wp_get_post_terms( get_the_ID(), 'gallerycategory', array("fields" => "all"));
		$slugAr = array();
		foreach( $terms as $tv ){
			$slugAr[] = $tv->slug;
		}
		if ( $imgSrc[0]!='' ) {
			$imgUrl = $imgSrc[0];
		}else{
			$imgUrl = get_template_directory_uri().'/images/img_404.png';
		}
		$pfStr .= '<li class="'.implode(' ', $slugAr).'" '.( ($j%4==0) ? 'style="margin-right:0"' : '' ).'>
                <strong>'.get_the_title().'</strong>                
 <a href="'.( ($videoUrl) ? $videoUrl : $imgSrc[0] ).'" rel="prettyPhoto[pp_gal]"><img src="'.$imgSrc[0].'"/></a>
            </li>';
		unset( $slugAr );
	endwhile; else: 
		$pfStr .= '<p>Sorry, photo gallery is empty.</p>';
	endif; 
	wp_reset_query();
	$pfStr .= '</ul></div>';
	$pfStr .= '<div class="clear"></div></div>';
	return $pfStr;
}
add_shortcode( 'photogallery', 'photogallery_shortcode_func' );

/*toggle function*/
function toggle_func( $atts, $content = null ) {
	extract( shortcode_atts( array(
		'title' => 'Click here to toggle content',
	), $atts ) );
	$tog_content = "<div class=\"toggle_holder\"><h3 class=\"slide_toggle\"><a href=\"#\">{$title}</a></h3>
					<div class=\"slide_toggle_content\">".get_the_content_format( $content )."</div></div>";

	return $tog_content;
}
add_shortcode( 'toggle_content', 'toggle_func' );

function tabs_func( $atts, $content = null ) {
	$tabs = '<div class="tabs-wrapper"><ul class="tabs">'.do_shortcode($content).'</ul></div>';
	return $tabs;
}
add_shortcode( 'tabs', 'tabs_func' );

function tab_func( $atts, $content = null ) {
	extract( shortcode_atts( array(
		'title' => 'Tab Title',
	), $atts ) );
	$rand = rand(100,999);
	$tab = '<li><a rel="tab'.$rand.'" href="javascript:void(0)"><span>'.$title.'</span></a><div id="tab'.$rand.'" class="tab-content">'.get_the_content_format($content).'</div></li>';
	return $tab;
}
add_shortcode( 'tab', 'tab_func' );

function gradient_button_func( $atts ) {
	extract( shortcode_atts( array(
		'size' => 'small',
		'bg_color' => '#636b74',
		'color' => '#fff',
		'text' => 'More',
		'title' => 'Click',
		'url' => '',
		'position' => 'center',
	), $atts ) );
	$btn  = "<div class=\"clear\"></div>";
	$btn .= "<a href=\"{$url}\" "; 
	$btn .= ($title != "") ? " title=\"{$title}\" " : "";
	$btn .= "class=\"grad-btn-{$size} btn-align-{$position}\" style=\"background-color:{$bg_color}; color:{$color}\">";
	$btn .= "{$text}</a>";
	$btn  .= "<div class=\"clear\"></div>";

	return $btn;
}
add_shortcode( 'gradient_button', 'gradient_button_func' );

function simple_button_func( $atts ) {
	extract( shortcode_atts( array(
		'size' => 'small',
		'bg_color' => '#636b74',
		'color' => '#fff',
		'text' => 'More',
		'title' => 'Click',
		'url' => '',
		'position' => 'left',
	), $atts ) );
	$btn  = "<div class=\"clear\"></div>";
	$btn .= "<a href=\"{$url}\" ";  
	$btn .= ($title != "") ? " title=\"{$title}\" " : "";
	$btn .= "class=\"simple-btn-{$size} btn-align-{$position}\" style=\"background-color:{$bg_color}; color:{$color}\">";
	$btn .= "{$text}</a>";
	$btn  .= "<div class=\"clear\"></div>";

	return $btn;
}
add_shortcode( 'simple_button', 'simple_button_func' );

function round_button_func( $atts ) {
	extract( shortcode_atts( array(
		'style' => 'dark',
		'text' => 'More',
		'title' => 'Click',
		'url' => '',
		'position' => 'left',
	), $atts ) );
	$btn  = "<div class=\"clear\"></div>";
	$btn .= "<a href=\"{$url}\" ";
	$btn .= ($title != "") ? " title=\"{$title}\" " : "";
	$btn .= "class=\"round-btn-{$style} round-btn btn-align-{$position}\">";
	$btn .= "<span>{$text}</span></a>";
	$btn  .= "<div class=\"clear\"></div>";

	return $btn;
}
add_shortcode( 'round_button', 'round_button_func' );

function msg_box_func( $atts, $content = null ) {
	extract( shortcode_atts( array(
		'type' => 'info',
		'bg_color' => '#f6f6f6',
		'color' => '#333',
		'start_color' => "#fff",
		'end_color' => "#eee",
		'border' => "#ccc",
		'align' => '',
		'width' => '100%',
	), $atts ) );
	$msg = '';

	if($type == 'success'){
		$msg  = '<div class="msg-success"><div class="msg-box-icon">';
		$msg .= ($content == '') ? "This is a sample of the 'success' style message box shortcode. To use this style use the following shortcode" : $content;
		$msg .= '</div></div>';
	}elseif($type == 'error'){
		$msg  = '<div class="msg-error"><div class="msg-box-icon">';
		$msg .= ($content == '') ? "This is a sample of the 'error' style message box shortcode. To use this style use the following shortcode." : $content;
		$msg .= '</div></div>';
	}elseif($type == 'warning'){
		$msg  = '<div class="msg-warning"><div class="msg-box-icon">';
		$msg .= ($content == '') ? "This is a sample of the 'warning' style message box shortcode. To use this style use the following shortcode." : $content;
		$msg .= '</div></div>';
	}elseif($type == 'info'){
		$msg  = '<div class="msg-info"><div class="msg-box-icon">';
		$msg .= ($content == '') ? "This is a sample of the 'info' style message box shortcode. To use this style use the following shortcode." : $content;
		$msg .= '</div></div>';
	}elseif($type == 'about'){
		$msg  = '<div class="msg-about"><div class="msg-box-icon">';
		$msg .= ($content == '') ? "This is a sample of the 'about' style message box shortcode. To use this style use the following shortcode." : $content;
		$msg .= '</div></div>';
	}elseif($type == 'custom'){
		$msg  = "<div style=\"width:{$width};\" class=\"msg-align-{$align}\"><div class=\"msg-custom\" style=\"background-color:{$end_color}; background: -moz-linear-gradient(center top , {$start_color}, {$end_color}); background: -webkit-gradient(linear, 0% 0%, 0% 100%, from({$start_color}), to({$end_color})); background: -webkit-linear-gradient(top, {$start_color}, {$end_color}); background: -ms-linear-gradient(top, {$start_color}, {$end_color}); background: -o-linear-gradient(top, {$start_color}, {$end_color}); border:1px {$border} solid; color:{$color};\">";
		$msg .= ($content == '') ? "This is a sample of the 'simple' style message box shortcode." : $content;
		$msg .= '</div></div><div class="clear"></div>';
	}elseif($type == 'simple'){
		$msg  = "<div class=\"msg-simple\" style=\"background-color:{$bg_color}; color:{$color};\">";
		$msg .= ($content == '') ? "This is a sample of the 'simple' style message box shortcode." : $content;
		$msg .= '</div>';
	}
	return $msg;
}
add_shortcode( 'message', 'msg_box_func' );


function unorderedlist_func( $atts, $content = null ) {
	extract( shortcode_atts( array(
		'style' => 'list-1',
	), $atts ) );
	$content = wpautop(trim($content));
	$ulist = '<ul class="'.$style.'">'.$content.'</ul>';
	return $ulist;
}
add_shortcode( 'unordered_list', 'unorderedlist_func' );


function heading_title_func( $atts, $content = null ) {
   extract( shortcode_atts( array(	
	'underline'	=> '',
	'align'		=> ''	
	), $atts ) );
	$hdntitle = '<h2 class="heading '.( (strtolower($underline) == 'yes') ? 'underline' : '' ).'" '.( ($align!='') ? 'style="text-align:'.$align.' !important;"' : '' ) .'>'.do_shortcode( $content ) .'</h2>';
    return $hdntitle;
}
add_shortcode( 'heading', 'heading_title_func' );


/*newsletter shortcodes*/
function skt_church_newsletter($atts, $content){
	extract(shortcode_atts(array(
		'title'		=> '',
		'highlight'	=> '',
	),$atts));
	return '<div class="signup-newsletter">
			<div class="newsletter">
				<h2>'.$title.' <span>'.$highlight.'</span></h2>
				<p>'.$content.'</p>
			</div>
			<div class="newsletter-form">
				<form method="post" action="">
                	<input type="text" title="Name" autocomplete="off" placeholder="Name" id="name" name="name" required="required">
                    <input type="email" title="Email" autocomplete="off" placeholder="Email" id="email" name="email" required="required">
                    <input type="submit" value="SIGN UP" />
				</form>
                </div>
                <div class="clear"></div>
				</div></div>';
	}
add_shortcode('newsletter','skt_church_newsletter');	

define('SKT_THEME_DOC','http://sktthemesdemo.net/documentation/skt-church-doc/');