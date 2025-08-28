<?php
/**
 * Plugin Name:       Uppercase Content
 * Description:       Ett plugin som gör inläggstext till Uppercase.
 * Version:           1.0.0
 * Author:            Stefan
 * Author URI:        https://github.com/dittanvändarnamn
 

 * */

// Se till att filen inte kan nås direkt

class Uppercasecontent{
    private static $instance = null;
    public static function get_instance(){
        if(self::$instance == null){
            self::$instance = new self;
        }
        return self::$instance;
    }
    private function __construct(){
        add_filter( 'the_content', array($this, 'uppercase') );
    }

     public function uppercase( $content ) {
        $oversatt_text = strtoupper($content);
        return $oversatt_text;
     }
};
Uppercasecontent::get_instance();



?>