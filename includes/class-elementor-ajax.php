<?php
/**
 * Endpoint AJAX per i widget Elementor G-Event FD.
 *
 * @package GEvent
 */

namespace GEvent;

/**
 * Classe per la gestione degli endpoint AJAX dei widget Elementor.
 */
class Elementor_Ajax {

    /**
     * Registra gli hook WordPress.
     */
    public function init() {
        add_action( 'wp_ajax_nopriv_cral_lista_eventi_page', array( $this, 'handle_lista_eventi_page' ) );
        add_action( 'wp_ajax_cral_lista_eventi_page',        array( $this, 'handle_lista_eventi_page' ) );

        // Fase D — verrà aggiunto qui.
        // add_action( 'wp_ajax_nopriv_cral_card_eventi_page', array( $this, 'handle_card_eventi_page' ) );
        // add_action( 'wp_ajax_cral_card_eventi_page',        array( $this, 'handle_card_eventi_page' ) );
    }

    /**
     * Gestisce la paginazione AJAX della lista eventi.
     */
    public function handle_lista_eventi_page() {
        check_ajax_referer( 'cral_lista_eventi', 'nonce' );

        $pagina   = isset( $_POST['pagina'] ) ? absint( $_POST['pagina'] ) : 1;
        $settings = isset( $_POST['settings'] )
            ? json_decode( sanitize_text_field( wp_unslash( $_POST['settings'] ) ), true )
            : array();

        if ( empty( $settings ) ) {
            wp_send_json_error( array( 'message' => 'Impostazioni non valide.' ) );
        }

        $ids  = \GEvent\Elementor_Widget_Lista::query_eventi( $settings, $pagina );
        $html = \GEvent\Elementor_Widget_Lista::render_lista( $ids, $settings );

        wp_send_json_success( array( 'html' => $html ) );
    }
}