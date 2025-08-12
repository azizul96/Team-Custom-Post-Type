<?php

function oceanwp_child_enqueue_parent_style() {
     wp_enqueue_style( 'child-animate', get_stylesheet_directory_uri() . '/inc/animate.min.css' );
     wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'oceanwp-style' ), rand(111,999) );

     wp_enqueue_script( 'child-wow', get_stylesheet_directory_uri() . '/inc/wow.min.js', array('jquery'), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'oceanwp_child_enqueue_parent_style' );


function custom_add_scripts_in_footer(){
    ?>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css" />
     <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

    <script>

     new WOW({
         animateClass: 'animate__animated',
          offset: 0 
     }).init();

    jQuery(document).ready(function($) {
        // Load cll team member Popup
        jQuery('.popup-trigger-class').magnificPopup({
            type: 'inline',
            preloader: false,
            modal: true,
            mainClass: 'animated fadeIn'
        });

        jQuery(document).on('click', '.team-close', function(e) {
            e.preventDefault();
            $.magnificPopup.close();
        });
    });


  </script>
    <?php
    }
add_action('wp_footer', 'custom_add_scripts_in_footer', 100);


// cll team  Custom Post Type
function cll_custom_team_post_type() {

     $labels = array(
          'name'                  => _x( 'Teams', 'Post Type General Name', 'oceanwp' ),
          'singular_name'         => _x( 'Team', 'Post Type Singular Name', 'oceanwp' ),
          'menu_name'             => __( 'Teams', 'oceanwp' ),
          'name_admin_bar'        => __( 'Team', 'oceanwp' ),
          'archives'              => __( 'Team Archives', 'oceanwp' ),
          'attributes'            => __( 'Team Attributes', 'oceanwp' ),
          'parent_item_colon'     => __( 'Parent Item:', 'oceanwp' ),
          'all_items'             => __( 'All Items', 'oceanwp' ),
          'add_new_item'          => __( 'Add New Item', 'oceanwp' ),
          'add_new'               => __( 'Add New', 'oceanwp' ),
          'new_item'              => __( 'New Item', 'oceanwp' ),
          'edit_item'             => __( 'Edit Item', 'oceanwp' ),
          'update_item'           => __( 'Update Item', 'oceanwp' ),
          'view_item'             => __( 'View Item', 'oceanwp' ),
          'view_items'            => __( 'View Items', 'oceanwp' ),
          'search_items'          => __( 'Search Item', 'oceanwp' ),
          'not_found'             => __( 'Not found', 'oceanwp' ),
          'not_found_in_trash'    => __( 'Not found in Trash', 'oceanwp' ),
          'featured_image'        => __( 'Featured Image', 'oceanwp' ),
          'set_featured_image'    => __( 'Set featured image', 'oceanwp' ),
          'remove_featured_image' => __( 'Remove featured image', 'oceanwp' ),
          'use_featured_image'    => __( 'Use as featured image', 'oceanwp' ),
          'insert_into_item'      => __( 'Insert into item', 'oceanwp' ),
          'uploaded_to_this_item' => __( 'Uploaded to this item', 'oceanwp' ),
          'items_list'            => __( 'Items list', 'oceanwp' ),
          'items_list_navigation' => __( 'Items list navigation', 'oceanwp' ),
          'filter_items_list'     => __( 'Filter items list', 'oceanwp' ),
     );
     $args = array(
          'label'                 => __( 'Team', 'oceanwp' ),
          'labels'                => $labels,
          'supports'              => array( 'title', 'editor', 'thumbnail' ),
          'taxonomies'            => array( 'team-category' ),
          'hierarchical'          => false,
          'public'                => true,
          'show_ui'               => true,
          'show_in_menu'          => true,
          'menu_position'         => 5,
          'menu_icon'             => 'dashicons-groups',
          'show_in_admin_bar'     => true,
          'show_in_nav_menus'     => true,
          'can_export'            => true,
          'has_archive'           => true,
          'exclude_from_search'   => false,
          'publicly_queryable'    => true,
          'capability_type'       => 'page',
     );
     register_post_type( 'cll_team', $args );

}
add_action( 'init', 'cll_custom_team_post_type', 0 );

// Register Custom team Taxonomy
  function cll_custom_team_category() {
  
     $labels = array(
       'name'                       => _x( 'Team Category', 'Taxonomy General Name', 'oceanwp' ),
       'singular_name'              => _x( 'Team Category', 'Taxonomy Singular Name', 'oceanwp' ),
       'menu_name'                  => __( 'Team Category', 'oceanwp' ),
       'all_items'                  => __( 'All Items', 'oceanwp' ),
       'parent_item'                => __( 'Parent Item', 'oceanwp' ),
       'parent_item_colon'          => __( 'Parent Item:', 'oceanwp' ),
       'new_item_name'              => __( 'New Item Name', 'oceanwp' ),
       'add_new_item'               => __( 'Add New Item', 'oceanwp' ),
       'edit_item'                  => __( 'Edit Item', 'oceanwp' ),
       'update_item'                => __( 'Update Item', 'oceanwp' ),
       'view_item'                  => __( 'View Item', 'oceanwp' ),
       'separate_items_with_commas' => __( 'Separate items with commas', 'oceanwp' ),
       'add_or_remove_items'        => __( 'Add or remove items', 'oceanwp' ),
       'choose_from_most_used'      => __( 'Choose from the most used', 'oceanwp' ),
       'popular_items'              => __( 'Popular Items', 'oceanwp' ),
       'search_items'               => __( 'Search Items', 'oceanwp' ),
       'not_found'                  => __( 'Not Found', 'oceanwp' ),
       'no_terms'                   => __( 'No items', 'oceanwp' ),
       'items_list'                 => __( 'Items list', 'oceanwp' ),
       'items_list_navigation'      => __( 'Items list navigation', 'oceanwp' ),
     );
     $rewrite = array(
       'slug'                       => 'team-category',
       'with_front'                 => true,
       'hierarchical'               => false,
     );
     $args = array(
       'labels'                     => $labels,
       'hierarchical'               => true,
       'public'                     => true,
       'show_ui'                    => true,
       'show_admin_column'          => true,
       'show_in_nav_menus'          => true,
       'show_tagcloud'              => true,
       'rewrite'                    => $rewrite,
     );
     register_taxonomy( 'team-category', array( 'cll_team' ), $args );
  
  }
  add_action( 'init', 'cll_custom_team_category', 0 );


  //cll team custom shortcode

//[cll_team_member]
function cll_team_custom_shortcode( $atts ){
     ob_start();
    $args = array(
        'post_type' => 'cll_team',
        'posts_per_page' => -1,
    );
    $query = new WP_Query( $args );

    // The Loop
    if ( $query->have_posts() ) { ?>
        <div class=cll-team-main-wrapper>
        <?php 
        while ( $query->have_posts() ) {
            $query->the_post(); 
               
               $team_designation = get_field('cll_team_designation');
               $team_phone = get_field('cll_team_phone_number');
               $team_email = get_field('cll_team_email');
               $team_linkedin_link   = get_field('cll_team_linkedin');
               $team_twitter_link    = get_field('cll_team_twitter');
               
               ?>
                <div class="cll-team-member-item wow animate__fadeInUp">
                    <div class="cll-team-member-item-inner">
                        <div class="cll-team-member-item-img">
                                   <?php if ( has_post_thumbnail() ) : ?>
                                        <?php the_post_thumbnail('full'); ?>
                                        <?php else: ?>
                                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/placeholder-default-img.jpg" alt="<?php the_title(); ?>">
                                   <?php endif; ?>
                        </div>
                        <div class="cll-team-member-info-wrapper">
                                   <div class="cll-team-member-info-inner">
                                        <span class="cll-team-member-name"><?php the_title(); ?></span>
                                        <?php if (!empty($team_designation)): ?>
                                             <span class="cll-team-member-designation"><?php the_field('cll_team_designation'); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($team_phone)): ?>
                                             <div class="cll-team-member-phone-wrapper svg-img"><a href="tel:+<?php the_field('cll_team_phone_number'); ?>"><img src="https://www.cll.net.nz/wp-content/uploads/2023/03/phone-svg-1.svg" alt="phone icon"><?php the_field('cll_team_phone_number'); ?></a></div>
                                        <?php endif; ?>
                                        <?php if (!empty($team_email)): ?>
                                             <div class="cll-team-member-email-wrapper svg-img"><a href="mailto:<?php the_field('cll_team_email'); ?>"><img src="https://www.cll.net.nz/wp-content/uploads/2023/03/email-svg.svg" alt="email icon"><?php the_field('cll_team_email'); ?></a></div>
                                        <?php endif; ?>
                                   </div>
                                   <ul class="cll-team-member-social-icon-wrapper">
                                   <?php if (!empty($team_linkedin_link)): ?>
                                        <li><a href="<?php echo $team_linkedin_link; ?>" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                                   <?php endif; ?>
                                           <?php if (!empty($team_twitter_link)): ?>
                                        <li><a href="<?php echo $team_twitter_link; ?>" target="_blank"><i class="fab fa-twitter-square"></i></a></li>
                                   <?php endif; ?>
                                     </ul>
                        </div>
                        <div class="cll-team-member-view-more-btn">
                              <div href="#team-popup-<?php echo get_the_ID(); ?>" class="popup-trigger-class">View More</div>
                                     
                        </div> 
                    </div>
                         <div id="team-popup-<?php echo get_the_ID(); ?>" class="cll-team-member-popup-item mfp-hide">
                              <div class="cll-team-member-popup-inner">
                                   <span class="team-close">x</span>
                                   <div class="cll-team-member-popup-imag-col">
                                        <div class="cll-team-member-item-img">
                                             <?php if ( has_post_thumbnail() ) : ?>
                                                  <?php the_post_thumbnail('full'); ?>
                                                  <?php else: ?>
                                                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/placeholder-default-img.jpg" alt="<?php the_title(); ?>">
                                             <?php endif; ?>
                                   </div>
                              </div>
                              <div class="cll-team-member-popup-info-col">
                                             <span class="cll-team-member-name"><?php the_title(); ?></span>
                                           <?php if (!empty($team_designation)): ?>
                                                  <span class="cll-team-member-designation"><?php the_field('cll_team_designation'); ?></span>
                                             <?php endif; ?>
                                             <ul class="cll-team-member-social-icon-wrapper">
                                                  <?php if (!empty($team_linkedin_link)): ?>
                                                            <li><a href="<?php echo $team_linkedin_link; ?>" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                                                  <?php endif; ?>
                                                  <?php if (!empty($team_twitter_link)): ?>
                                                            <li><a href="<?php echo $team_twitter_link; ?>" target="_blank"><i class="fab fa-twitter-square"></i></a></li>
                                                  <?php endif; ?>
                                             </ul>
                                   <div class="cll-team-member-content">
                                             <?php the_content() ?>
                                   </div>
                              </div>
                         </div>
                    </div>
                </div>
        <?php
        } ?>
        </div>
        <?php
    } else {
        // no posts found
    }
    /* Restore original Post Data */
    wp_reset_postdata();
     return ob_get_clean();
}
add_shortcode( 'cll_team_member', 'cll_team_custom_shortcode' );

