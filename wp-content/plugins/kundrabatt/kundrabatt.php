<?php
/**
 * Plugin Name:       Kundrabatt 5% om 1000
 * Description:       Ett plugin som ger kundrabatt på 5% om ordervärdet är över 1000 kr.
 * Version:           1.0.0
 * Author:            Stefan
 * Author URI:        https://github.com/dittanvändarnamn
 

 * */

// Se till att filen inte kan nås direkt

class Kundrabatt{
    private static $instance = null;
    public static function get_instance(){
        if(self::$instance == null){
            self::$instance = new self;
        }
        return self::$instance;
    }
    private function __construct(){
         add_action( 'woocommerce_cart_calculate_fees', array($this, 'woocommerce_anpassad_rabatt') );
    }

    function woocommerce_anpassad_rabatt( $cart ) {
        if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
            return;
        }

        $kund = wp_get_current_user();
        if ( ! $kund || ! $kund->ID ) {
            return;
        }

        $kund_id = $kund->ID;
        $total_spenderat = $this->berakna_kund_spenderat_for_aret( $kund_id );

        if ( $total_spenderat >= 100 ) {
            $rabatt_belopp = $cart->get_cart_contents_total() * 0.05;
            $cart->add_fee( '5% rabatt på ordern', -$rabatt_belopp );
        }
    }

    function berakna_kund_spenderat_for_aret( $kund_id ) {
        $total_spenderat = 0;
        $tidsgrans = strtotime( '-12 months' );

        $kund_bestallningar = wc_get_orders( array(
            'customer_id' => $kund_id,
            'status'      => 'completed',
            'date_created' => '>=' . date( 'Y-m-d H:i:s', $tidsgrans ),
        ) );

        foreach ( $kund_bestallningar as $bestallning ) {
            $total_spenderat += $bestallning->get_total();
        }

        return $total_spenderat;
    }
    

};
Kundrabatt::get_instance();



?>