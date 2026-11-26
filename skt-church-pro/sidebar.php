<?php
/**
 * The Sidebar containing the main widget areas.
 *
 * @package SKT Church
 */
?>
<?php if( function_exists('is_woocommerce') && is_woocommerce() ) { ?>
		</div>
<?php } ?>
<div id="sidebar" <?php if( is_page_template('blog-post-left-sidebar.php')){?> style="float:left;"<?php } ?>>
    
    <?php if ( ! dynamic_sidebar( 'sidebar-main' ) ) : ?>
     <h3 class="widget-title">Latest Sermons</h3>
        <aside id="archives" class="widget">           
            <?php echo do_shortcode('[latest-sermons show="3"]'); ?>
        </aside>
        <h3 class="widget-title">Success Stories</h3>
        <aside id="meta" class="widget">           
             <?php echo do_shortcode('[success-story]'); ?>
        </aside>
    <?php endif; // end sidebar widget area ?>
	
</div><!-- sidebar -->

<?php if( function_exists('is_woocommerce') && is_woocommerce() ) { ?>
		</div>
	</div>
    <div class="clear"></div>
<?php } ?>