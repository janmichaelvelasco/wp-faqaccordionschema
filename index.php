<?php
/** 
 * Plugin Name:     FAQ Block Plugin
 * Plugin URI:      https://github.com/janmichaelvelasco
 * Description:      Custom FAQ accordion block with schema markup using ACF.
 * Version:         1
 * Author:          Mike
 * Author URI:      https://github.com/janmichaelvelasco
 * License:         GPLv2 or later
 * Text Domain:     mike-sample
 * Domain Path:     /language/en
*/
if (! defined('WPINC')) {
    die;
}
// Register the block on ACF initialization.
add_action('acf/init', 'register_faq_accordion_block');
function register_faq_accordion_block() {
    // Bail out if ACF isn't active.
    if( ! function_exists('acf_register_block_type') ) return;

    acf_register_block_type(array(
        'name'              => 'faq-accordion',
        'title'             => __('FAQ Accordion'),
        'description'       => __('An accordion FAQ block with FAQPage schema markup'),
        'render_template'   => plugin_dir_path(__FILE__) . 'build/block-template.php',
        'category'          => 'formatting',
        'icon'              => 'list-view',
        'keywords'          => array('faq', 'accordion', 'schema'),
        'mode'              => 'edit',
        'supports'          => array(
            'align' => false,
            'multiple' => true,
        ),
    ));
}

// foreach (glob(plugin_dir_path(__FILE__) . 'build/*.php') as $file) {
//     include_once $file;
// }