<?php
/**
 * SKT Church functions and definitions
 *
 * @package SKT Church
 */

/**
 * Set the content width based on the theme's design and stylesheet.
 */
function content($limit) {
$content = explode(' ', get_the_content(), $limit);
if (count($content)>=$limit) {
array_pop($content);
$content = implode(" ",$content).'...';
} else {
$content = implode(" ",$content);
}	
$content = preg_replace('/\[.+\]/','', $content);
$content = apply_filters('the_content', $content);
$content = str_replace(']]>', ']]&gt;', $content);
return $content;
}


if ( ! function_exists( 'skt_church_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which runs
 * before the init hook. The init hook is too late for some features, such as indicating
 * support post thumbnails.
 */
function skt_church_setup() {

	if ( ! isset( $content_width ) )
		$content_width = 640; /* pixels */

	load_theme_textdomain( 'skt-church', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'title-tag' );
	add_image_size('homepage-thumb',240,145,true);	
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'skt-church' ),
		'footer' => __( 'Footer Menu', 'skt-church' ),
	) );
	add_theme_support( 'custom-background', array(
		'default-color' => 'ffffff'
	) );
	add_editor_style( 'editor-style.css' );
}
endif; // skt_church_setup
add_action( 'after_setup_theme', 'skt_church_setup' );

function skt_church_widgets_init() {

	register_sidebar( array(
		'name'          => __( 'Sidebar Main', 'skt-church' ),
		'description'   => __( 'Appears on page sidebar', 'skt-church' ),
		'id'            => 'sidebar-main',
		'before_widget' => '',		
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3><aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
	) );

	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'skt-church' ),
		'description'   => __( 'Appears on blog page sidebar', 'skt-church' ),
		'id'            => 'sidebar-1',
		'before_widget' => '',		
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3><aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
	) );
	
	register_sidebar( array(
		'name'          => __( 'Footer Widget 1', 'skt-church' ),
		'description'   => __( 'Appears on footer', 'skt-church' ),
		'id'            => 'footer-1',
		'before_widget' => '<div id="%1$s" class="cols-4 widget-column-1">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
	
	register_sidebar( array(
		'name'          => __( 'Footer Widget 2', 'skt-church' ),
		'description'   => __( 'Appears on footer', 'skt-church' ),
		'id'            => 'footer-2',
		'before_widget' => '<div id="%1$s" class="cols-4 widget-column-2">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
	
	register_sidebar( array(
		'name'          => __( 'Footer Widget 3', 'skt-church' ),
		'description'   => __( 'Appears on footer', 'skt-church' ),
		'id'            => 'footer-3',
		'before_widget' => '<div id="%1$s" class="cols-4 widget-column-3">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
	
	register_sidebar( array(
		'name'          => __( 'Footer Widget 4', 'skt-church' ),
		'description'   => __( 'Appears on footer', 'skt-church' ),
		'id'            => 'footer-4',
		'before_widget' => '<div id="%1$s" class="cols-4 widget-column-4">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
	
	register_sidebar( array(
		'name'          => __( 'Sidebar Contact Page', 'skt-church' ),
		'description'   => __( 'Appears on contact page', 'skt-church' ),
		'id'            => 'sidebar-contact',
		'before_widget' => '<aside class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	
	register_sidebar( array(
		'name'          => __( 'Header Widget', 'skt-church' ),
		'description'   => __( 'Appears on header', 'skt-church' ),
		'id'            => 'header-widget',
		'before_widget' => '<aside class="head_info">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h6 style="display:none">',
		'after_title'   => '</h6>',
	) );
		

}
add_action( 'widgets_init', 'skt_church_widgets_init' );

define( 'OPTIONS_FRAMEWORK_DIRECTORY', get_template_directory_uri() . '/inc/' );
require_once get_template_directory() . '/inc/options-framework.php';

function skt_church_scripts() {
	
	wp_enqueue_style( 'skt_church-gfonts-roboto', '//fonts.googleapis.com/css?family=Roboto:400,100,300,500,700' );	
	wp_enqueue_style( 'skt_church-gfonts-robotocondensed', '//fonts.googleapis.com/css?family=Roboto+Condensed:400,300,300italic,400italic,700' );	

	if( of_get_option('bodyfontface',true) != '' ){
		wp_enqueue_style( 'skt_church-gfonts-body', '//fonts.googleapis.com/css?family='.rawurlencode(of_get_option('bodyfontface',true)) );
	}
	if( of_get_option('logofontface',true) != '' ){
		wp_enqueue_style( 'skt_church-gfonts-logo', '//fonts.googleapis.com/css?family='.rawurlencode(of_get_option('logofontface',true)) );
	}
	if ( of_get_option('navfontface', true) != '' ) {
		wp_enqueue_style( 'skt_church-gfonts-nav', '//fonts.googleapis.com/css?family='.rawurlencode(of_get_option('navfontface',true)) );
	}
	if ( of_get_option('headfontface', true) != '' ) {
		wp_enqueue_style( 'skt_church-gfonts-heading', '//fonts.googleapis.com/css?family='.rawurlencode(of_get_option('headfontface',true)) );
	}
	

	wp_enqueue_style( 'skt_church-basic-style', get_stylesheet_uri() );
	wp_enqueue_style( 'skt_church-editor-style', get_template_directory_uri().'/editor-style.css' );
	wp_enqueue_style( 'skt_church-base-style', get_template_directory_uri().'/css/style_base.css' );	
	wp_enqueue_style( 'skt_church-nivo-style', get_template_directory_uri().'/css/nivo-slider.css' );
	wp_enqueue_script( 'skt_church-nivo-slider', get_template_directory_uri() . '/js/jquery.nivo.slider.js', array('jquery') );
	wp_enqueue_style( 'skt_church-prettyphoto-style', get_template_directory_uri().'/css/prettyPhoto.css' );
	wp_enqueue_script( 'skt_church-prettyphoto-script', get_template_directory_uri() . '/js/jquery.prettyPhoto.js', array('jquery') );
	wp_enqueue_script( 'skt_church-customscripts', get_template_directory_uri() . '/js/custom.js', array('jquery') );
	wp_enqueue_script( 'skt_church-smooth-scroll', get_template_directory_uri() . '/js/smooth-scroll.js', array('jquery') );
	wp_enqueue_script( 'skt_church-filter-scripts', get_template_directory_uri().'/js/filter-gallery.js' );
	wp_enqueue_style( 'skt_church-font-awesome-style', get_template_directory_uri().'/css/font-awesome.min.css' );	
	wp_enqueue_script( 'skt_church-testimonialsminjs', get_template_directory_uri().'/testimonials-rotator/js/jquery.quovolver.min.js' );
	wp_enqueue_script( 'skt_church-testimonials-bootstrap', get_template_directory_uri().'/testimonials-rotator/js/bootstrap.js' );
	wp_enqueue_style( 'skt_church-testimonialslider-style', get_template_directory_uri().'/testimonials-rotator/js/tm-rotator.css' );		
	wp_enqueue_style( 'skt_church-animation-style', get_template_directory_uri().'/css/animation.css' );
	wp_enqueue_style( 'skt_church-responsive-style', get_template_directory_uri().'/css/theme-responsive.css' );	
	
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'skt_church_scripts' );

function media_css_hook(){
	
	?>
    	
    	<script>
			jQuery(window).bind('scroll', function() {
	var wwd = jQuery(window).width();
	if( wwd > 939 ){
		var navHeight = jQuery( window ).height() - 0;
		<?php if( of_get_option('headstick',true) != true) { ?>
		if (jQuery(window).scrollTop() > navHeight) {
			jQuery(".header").addClass('fixed');
		}else {
			jQuery(".header").removeClass('fixed');
		}
		<?php } ?>
	}
});
		jQuery(document).ready(function() {
        jQuery('#slider').nivoSlider({
        	effect:'<?php echo of_get_option('slideefect',true); ?>', //sliceDown, sliceDownLeft, sliceUp, sliceUpLeft, sliceUpDown, sliceUpDownLeft, fold, fade, random, slideInRight, slideInLeft, boxRandom, boxRain, boxRainReverse, boxRainGrow, boxRainGrowReverse
		  	animSpeed: <?php echo of_get_option('slideanim',true); ?>,
			pauseTime: <?php echo of_get_option('slidepause',true); ?>,
			directionNav: <?php echo of_get_option('slidenav',true); ?>,
			controlNav: <?php echo of_get_option('slidepage',true); ?>,
			pauseOnHover: <?php echo of_get_option('slidepausehover',true); ?>,
    });
});


jQuery(document).ready(function() {
  
  jQuery('.link').on('click', function(event){
    var $this = jQuery(this);
    if($this.hasClass('clicked')){
      $this.removeAttr('style').removeClass('clicked');
    } else{
      $this.css('background','#7fc242').addClass('clicked');
    }
  });
 
});
		</script>
<?php 
}
add_action('wp_head','media_css_hook'); 


function skt_church_custom_head_codes() { 
	if ( function_exists('of_get_option') ){
		if ( of_get_option('style2', true) != '' ) {
			echo "<style>". esc_html( of_get_option('style2', true) ) ."</style>";
		}
		echo "<style>";
		if ( of_get_option('bodyfontface', true) != '') {
			echo 'body, .price-table{font-family:\''. esc_html( of_get_option('bodyfontface', true) ) .'\', sans-serif;}';
		}
		if ( of_get_option('bodyfontcolor', true) != '' ) {
			echo 'body, .contact-form-section .address,  .accordion-box .acc-content{color:'. esc_html( of_get_option('bodyfontcolor', true) ) .';}';
		}
		if( of_get_option('bodyfontsize',true) != ''){
			echo "body{font-size:".of_get_option('bodyfontsize',true)."}";
		}
		if( of_get_option('logofontface',true) != '' || of_get_option('logofontcolor',true) != '' || of_get_option('logofontsize',true) != ''){
			echo ".header .header-inner .logo h1, .logo a, .footer-logo h1 {font-family:".of_get_option('logofontface').";color:".of_get_option('logofontcolor',true).";font-size:".of_get_option('logofontsize',true)."}";
		}
		if( of_get_option('logofontcolor',true) != '' ){
			echo ".header span.tagline{color:".of_get_option('logofontcolor',true).";}";
		}
		
		if ( of_get_option('navfontface', true) != '' || of_get_option('navfontsize',true) != '' ) {
			echo '.header .header-inner .nav ul{font-family:\''. esc_html( of_get_option('navfontface', true) ) .'\', sans-serif;font-size:'.of_get_option('navfontsize',true).'}';
		}
		if ( of_get_option('navfontcolor', true) != '' ) {
			echo '.header .header-inner .nav ul li a, .header .header-inner .nav ul li ul li a{color:'. esc_html( of_get_option('navfontcolor', true) ) .';}';
		}
		if ( of_get_option('navbgcolor', true) != '' || of_get_option('navhovercolor', true) != '') {
			echo '.header .header-inner .nav ul li a:hover, .header .header-inner .nav ul li.current_page_item a{background-color:'. esc_html( of_get_option('navbgcolor', true) ) .'; color:'. esc_html( of_get_option('navhovercolor', true) ) .';}';
		}			
		if( of_get_option('sectitlesize',true) != '' ){
			echo "h2.section_title{font-size:".of_get_option('sectitlesize',true)."}";
		}		
		if ( of_get_option('headfontface', true) != '' || of_get_option('sectitlecolor',true) != '' ) {
			echo 'h1, h2, h3, h4, h5, h6, h2.section_title, .news-box h5{font-family:\''. esc_html( of_get_option('headfontface', true) ) .'\', sans-serif;color:'.of_get_option('sectitlecolor',true).'}';
		}				
		if ( of_get_option('linkcolor', true) != '' ) {
			echo 'a{color:'. esc_html( of_get_option('linkcolor', true) ) .';}';
		}
		if ( of_get_option('linkhovercolor', true) != '' ) {
			echo 'a:hover{color:'. esc_html( of_get_option('linkhovercolor', true) ) .';}';
		}			
		if( of_get_option('foottitlecolor', true) != '' || of_get_option('ftfontsize', true) != '' ){
			echo ".cols-4 h5{color:".of_get_option('foottitlecolor', true)."; font-size:".of_get_option('ftfontsize', true)."; }";
		}		
		if( of_get_option('footdesccolor', true) != ''){
			echo ".cols-4{color:".of_get_option('footdesccolor', true).";}";
		}					
		if( of_get_option('copycolor', true) != ''){
			echo ".copyright-txt{color:".of_get_option('copycolor',true)."}";
		}
		if( of_get_option('designcolor', true) != ''){
			echo ".design-by{color:".of_get_option('designcolor',true)."}";
		}		
		
		$hdrhex = of_get_option('headerbg',true); 
		list($r,$g,$b) = sscanf($hdrhex,'#%02x%02x%02x');
		if ( of_get_option('headerbg', true) != '' ) {
			echo ".header, .header .header-inner .nav ul li:hover > ul{background-color:rgba(".$r.",".$g.",".$b.",".of_get_option('headerbgopacity',true).");}";
		}				
			
		if( of_get_option('socialbgcolor',true) != '' ){
			echo ".social-icons a{background-color:".of_get_option('socialbgcolor',true)."; color:".of_get_option('socialfontcolor',true).";}";
		}
		if( of_get_option('socialbghvcolor',true) != ''){
			echo ".social-icons a:hover{background-color:".of_get_option('socialbghvcolor',true)."; color:".of_get_option('socialfonthvcolor',true)."; }";
		}	
			
		if( of_get_option('btncolor',true) != '' || of_get_option('btntxtcolor', true) != ''){
			echo ".button, #commentform input#submit, input.search-submit, .post-password-form input[type=submit], .pagination ul li .current, .pagination ul li a:hover, .view-all-btn a, p.read-more a span, .photobooth .filter-gallery{background-color:".of_get_option('btncolor',true)."; color:". of_get_option('btntxtcolor', true) ."; }";
		}
		if( of_get_option('btnhvcolor',true) != '' || of_get_option('btntxthvcolor', true) != ''){
			echo ".button:hover, #commentform input#submit:hover, input.search-submit:hover, .post-password-form input[type=submit]:hover, .pagination ul li span, .pagination ul li a, .view-all-btn a:hover, p.read-more a span:hover{background-color:".of_get_option('btnhvcolor',true)."; color:". esc_html( of_get_option('btntxthvcolor', true) ) .";}";
		}					
		if ( of_get_option('wdgttitleccolor', true) != '' ) {
			echo "h3.widget-title{color:".of_get_option('wdgttitleccolor', true).";}";
		}
		if ( of_get_option('footerbgcolor', true) != '' ) {
			echo "#footer-wrapper{background-color:".of_get_option('footerbgcolor', true)."; }";
		}			
		if ( of_get_option('footermenucolor', true) != '' || of_get_option('flisticon', true) != '' ) {
			echo ".cols-4 ul li a{color:".of_get_option('footermenucolor', true)."; background:url(".of_get_option('flisticon', true).") no-repeat 0 2px; }";
		}
		
		if ( of_get_option('footermenucurrent', true) != '' ) {
			echo ".cols-4 ul li a:hover, .cols-4 ul li.current_page_item a{color:".of_get_option('footermenucurrent', true)."; }";
		}
			
		if ( of_get_option('copybgcolor', true) != '' ) {
			echo '.copyright-wrapper{background-color:'. esc_html( of_get_option('copybgcolor', true) ) .';}';
		}
		if( of_get_option('galhvcolor',true) != ''){
			echo ".photobooth .gallery ul li:hover{ background:".of_get_option('galhvcolor',true)."; float:left; background:url(".get_template_directory_uri()."/images/camera-icon.png) 50% 50% no-repeat ".of_get_option('galhvcolor',true)."; }";
		}
				
		if( of_get_option('sldnavbg',true) != ''){
			echo ".nivo-directionNav a{background:url(".get_template_directory_uri()."/images/slide-nav.png) no-repeat scroll 0 0 ".of_get_option('sldnavbg',true).";}";
		}
		if( of_get_option('sldpagebg',true) != ''){
			echo ".nivo-controlNav a{background-color:".of_get_option('sldpagebg',true)."}";
		}
		if( of_get_option('sldpagehvbg',true) != ''){
			echo ".nivo-controlNav a.active{background-color:".of_get_option('sldpagehvbg',true)."}";
		}
				
		if( of_get_option('sidebarfontcolor',true) != '' || of_get_option('sidebarliaborder', true) != '' ){
			echo "#sidebar ul li a{color:".of_get_option('sidebarfontcolor',true)."; border-bottom:1px dashed ".of_get_option('sidebarliaborder',true)."}";
		}	
		
		if( of_get_option('sidebarfonthvcolor',true) != '' ){
			echo "#sidebar ul li a:hover{color:".of_get_option('sidebarfonthvcolor',true)."; }";
		}	
			
		if (  of_get_option('slidetitlecolor', true) != '' || of_get_option('slidetitlefontsize', true) != '') {
		echo ".slide_info h2{ color:".of_get_option('slidetitlecolor', true)."; font-size:".of_get_option('slidetitlefontsize', true).";}";
		}
		
		if ( of_get_option('slidedesccolor', true) != '' || of_get_option('slidedescfontsize', true) != '') {
		echo ".slide_info p{ color:".of_get_option('slidedesccolor', true)."; font-size:".of_get_option('slidedescfontsize', true).";}";
		}
		
		if ( of_get_option('lstsermonbgcolor', true) != '' || of_get_option('bxborder', true) != '') {
		echo ".sermons-listing{background-color:".of_get_option('lstsermonbgcolor',true)."; border:1px solid".of_get_option('bxborder', true).";}";
		}
		
		if ( of_get_option('linkbgcolor', true) != '' || of_get_option('linkfontcolor', true) != '' || of_get_option('linkbordercolor', true) != '') {
		echo ".social-links a{ background-color:".of_get_option('linkbgcolor', true)."; color:".of_get_option('linkfontcolor', true)."; border:1px solid".of_get_option('linkbordercolor', true).";}";
		}
		
		if ( of_get_option('linkbghovercolor', true) != '' || of_get_option('linkfonthovercolor', true) != '' || of_get_option('linkborderhovercolor', true) != '') {
		echo ".social-links a:hover{ background-color:".of_get_option('linkbghovercolor', true)."; color:".of_get_option('linkfonthovercolor', true)."; border:1px solid".of_get_option('linkborderhovercolor', true).";}";
		}
		
		if ( of_get_option('sermonimgbdr', true) != '' ) {
		echo ".box_first img{ border:8px solid".of_get_option('sermonimgbdr', true).";}";
		}
		
		if ( of_get_option('imgborder', true) != '' ) {
		echo ".list_sermons img{ border:4px solid".of_get_option('imgborder', true).";}";
		}
		if ( of_get_option('newsbx_bgcolor', true) != '' ) {
		echo ".news-box{ background-color:".of_get_option('newsbx_bgcolor', true)."; }";
		}
		
		if ( of_get_option('pmimgbg', true) != '' || of_get_option('pmimgborder', true) != '' ) {
		echo ".list_pastors img, .news-box .imbbox img{ background-color:".of_get_option('pmimgbg', true)."; border:1px solid".of_get_option('pmimgborder', true).";}";
		}		
		if ( of_get_option('pmbgcolor', true) != '' ) {
		echo ".pmbox{ background-color:".of_get_option('pmbgcolor', true)."; }";
		}		
		if ( of_get_option('headingspancolor', true) != '' ) {
		echo "h1 span, h2 span, h3 span, h4 span, h5 span, h6 span, .phone-no strong{ color:".of_get_option('headingspancolor', true)."; }";
		}
		
		if ( of_get_option('newsl_form_bg', true) != '' || of_get_option('newsl_form_border', true) != '' ) {
		echo ".signup-newsletter{ background-color:".of_get_option('newsl_form_bg', true)."; border:7px solid ".of_get_option('newsl_form_border', true)."; }";
		}
		
		if( of_get_option('newsl_form_input',true) != '' || of_get_option('newsl_form_inputborder', true) != '' || of_get_option('newsl_form_inputfontc', true) != ''){
			echo ".newsletter-form input[type=text], .newsletter-form input[type=email]{background-color:".of_get_option('newsl_form_input',true)."; border:1px solid". of_get_option('newsl_form_inputborder', true) ."; color:". of_get_option('newsl_form_inputfontc', true) ."; }";
		}
		
		if( of_get_option('newsl_form_submitbgc',true) != '' || of_get_option('newsl_form_submitfc', true) != '' ){
			echo ".newsletter-form input[type=submit]{background-color:".of_get_option('newsl_form_submitbgc',true)."; color:". of_get_option('newsl_form_submitfc', true) ."; }";
		}
		
		if ( of_get_option('newsl_form_title', true) != '' ) {
		echo ".newsletter h2, .newsletter h2 span{ color:".of_get_option('newsl_form_title', true)."; }";
		}
		
		if ( of_get_option('newsl_form_para', true) != '' ) {
		echo ".newsletter p{ color:".of_get_option('newsl_form_para', true)."; }";
		}
		
		$eventhex = of_get_option('event_bgcolor',true); 
		list($r,$g,$b) = sscanf($eventhex,'#%02x%02x%02x');
		if ( of_get_option('event_bgcolor', true) != '' || of_get_option('event_fontcolor', true) != '' ) {
			echo ".event_table .event_row{background-color:rgba(".$r.",".$g.",".$b.",".of_get_option('event_bg_opacity',true)."); color:".of_get_option('event_fontcolor', true)."; }";
		}
		
		if ( of_get_option('event_bghover', true) != '' ) {
		echo ".event_table .event_row:hover, .event_row .date, .event_row .rdmore a{ background-color:".of_get_option('event_bghover', true)."; }";
		}
		
		if ( of_get_option('event_readmore', true) != '' || of_get_option('event_readmorehfc', true) != '') {
		echo ".event_table .event_row:hover .rdmore a{ background-color:".of_get_option('event_readmore', true)."; color:".of_get_option('event_readmorehfc', true)."; }";
		}		
		if ( of_get_option('event_bc', true) != '') {
		echo ".event_row .start_time{ border-left:1px solid ".of_get_option('event_bc', true)."; border-right:1px solid ".of_get_option('event_bc', true)."; }";
		}		
		if ( of_get_option('event_bc', true) != '') {
		echo ".event_row .place{ border-right:1px solid ".of_get_option('event_bc', true)."; }";
		}				
		if ( of_get_option('tmnimgborder', true) != '' ) {
		echo "#testimonials ul li img{ border:12px solid ".of_get_option('tmnimgborder', true)."; }";
		}		
		if ( of_get_option('tmn_titlefontcolor', true) != '' ) {
		echo "#testimonials ul li .tm_description h6{ color: ".of_get_option('tmn_titlefontcolor', true)."; }";
		}		
		if ( of_get_option('copylinks', true) != '' ) {
		echo ".copyright-wrapper a{ color: ".of_get_option('copylinks', true)."; }";
		}		
		if ( of_get_option('footerpostborder', true) != '' ) {
		echo ".recent-post{ border-bottom:1px dashed ".of_get_option('footerpostborder', true)."; }";
		}
		if ( of_get_option('footerpoststitle', true) != '' ) {
		echo ".recent-post h6{ color: ".of_get_option('footerpoststitle', true)."; }";
		}	
		
		if ( of_get_option('footerpoststitlehv', true) != '' ) {
		echo ".recent-post h6:hover, .news-box h5:hover, .list_pastors h6:hover, .list_sermons h6:hover{ color: ".of_get_option('footerpoststitlehv', true)."; }";
		}	
		if ( of_get_option('teamimgborder', true) != '' ) {
		echo ".teammember-list img{ border:8px solid ".of_get_option('teamimgborder', true)."; }";
		}		
		if ( of_get_option('teamtitlecolor', true) != '' ) {
		echo ".teammember-list h5{ color:".of_get_option('teamtitlecolor', true)."; }";
		}		
		if ( of_get_option('teamtitlehovercolor', true) != '' ) {
		echo ".teammember-list:hover h5{ color:".of_get_option('teamtitlehovercolor', true)."; }";
		}		
		if ( of_get_option('teamsocialbghover', true) != '' ) {
		echo ".teammember-list:hover .member-social-icon{ color:".of_get_option('teamsocialbghover', true)."; }";
		}		
		if ( of_get_option('teamsicolor', true) != '' ) {
		echo ".member-social-icon a{ color:".of_get_option('teamsicolor', true)."; }";
		}
		if ( of_get_option('teamsiconborder', true) != '' ) {
		echo ".member-social-icon{ border-top:1px solid ".of_get_option('teamsiconborder', true)."; }";
		}		
		if ( of_get_option('iframeborder', true) != '') {
		echo "iframe{ border:1px solid ".of_get_option('iframeborder', true)."; }";
		}
		
		if ( of_get_option('headinfo', true) != '' ) {
		echo ".head_info, .head_info h6{ color:".of_get_option('headinfo', true)."; }";
		}
		
		if ( of_get_option('sidebarbgcolor', true) != '' ) {
		echo "aside.widget{ background-color:".of_get_option('sidebarbgcolor', true)."; }";
		}
		if ( of_get_option('pastor_position', true) != '' ) {
		echo ".list_pastors span, .news-box .date-time, .list_sermons span{ color:".of_get_option('pastor_position', true)."; }";
		}
		
		
		
		echo "</style>";
	}
}
add_action('wp_head', 'skt_church_custom_head_codes');


function skt_church_pagination() {
	global $wp_query;
	$big = 12345678;
	$page_format = paginate_links( array(
	    'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
	    'format' => '?paged=%#%',
	    'current' => max( 1, get_query_var('paged') ),
	    'total' => $wp_query->max_num_pages,
	    'type'  => 'array'
	) );
	if( is_array($page_format) ) {
		$paged = ( get_query_var('paged') == 0 ) ? 1 : get_query_var('paged');
		echo '<div class="pagination"><div><ul>';
		echo '<li><span>'. $paged . ' of ' . $wp_query->max_num_pages .'</span></li>';
		foreach ( $page_format as $page ) {
			echo "<li>$page</li>";
		}
		echo '</ul></div></div>';
	}
}
/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
require get_template_directory() . '/inc/jetpack.php';


/**
 * Load custom functions file.
 */
require get_template_directory() . '/inc/custom-functions.php';

function excerpt($num) {
        $limit = $num+1;
        $excerpt = explode(' ', get_the_excerpt(), $limit);
        array_pop($excerpt);
        $excerpt = implode(" ",$excerpt)."...";
        echo $excerpt;
    }
	
function skt_church_string_limit_words($string, $word_limit){
  $words = explode(' ', $string, ($word_limit + 1));
  if(count($words) > $word_limit)
  array_pop($words);
  return implode(' ', $words);
}	

function skt_church_custom_blogpost_pagination( $wp_query ){
	$big = 999999999; // need an unlikely integer
	if ( get_query_var('paged') ) { $pageVar = 'paged'; }
	elseif ( get_query_var('page') ) { $pageVar = 'page'; }
	else { $pageVar = 'paged'; }
	$pagin = paginate_links( array(
		'base' 			=> str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
		'format' 		=> '?'.$pageVar.'=%#%',
		'current' 		=> max( 1, get_query_var($pageVar) ),
		'total' 		=> $wp_query->max_num_pages,
		'prev_text'		=> '&laquo; Prev',
		'next_text' 	=> 'Next &raquo;',
		'type'  => 'array'
	) ); 
	if( is_array($pagin) ) {
		$paged = ( get_query_var('paged') == 0 ) ? 1 : get_query_var('paged');
		echo '<div class="pagination"><div><ul>';
		echo '<li><span>'. $paged . ' of ' . $wp_query->max_num_pages .'</span></li>';
		foreach ( $pagin as $page ) {
			echo "<li>$page</li>";
		}
		echo '</ul></div></div>';
	} 
}

// get slug by id
function skt_church_get_slug_by_id($id) {
	$post_data = get_post($id, ARRAY_A);
	$slug = $post_data['post_name'];
	return $slug; 
}