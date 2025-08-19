<?php
/*
Plugin Name: Shortcode IC
Plugin URI: https://example.com/shortcode-ic
Description: A simple plugin to demonstrate shortcode functionality.
Version: 1.0.0
Author: Your Name
Author URI: https://example.com
License: GPL2
Text Domain: shortcode-ic
*/

class Shortcode_IC {
    public function __construct() {
        add_action('init', [$this, 'init']);

    }

    public function init(){
        load_plugin_textdomain('shortcode-ic', false, dirname(plugin_basename(__FILE__)) . '/languages');
        add_shortcode('hello-world', [$this, 'hello_shortcode']);
    }

    public function hello_shortcode($attr, $content = null){
        $attibute = shortcode_atts([
            'name'  => 'world',
            'color' => 'red'
        ], $attr);

        ob_start();
        ?>
            <p  style="color: <?php echo $attibute['color'] ?>"><?php echo $attibute['name'] ?></p>
        <?php
            $data = ob_get_clean();
        return $data;
    }
}

new Shortcode_IC();