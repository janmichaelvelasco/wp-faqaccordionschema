<?php
/** 
 * Plugin Name:     PFA Calc
 * Plugin URI:      https://github.com/janmichaelvelasco
 * Description:     PFA Calculator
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

foreach (glob(plugin_dir_path(__FILE__) . 'build/*.php') as $file) {
    include_once $file;
}