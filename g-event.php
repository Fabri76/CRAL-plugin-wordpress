<?php
/**
 * Plugin Name: G-Event
 * Plugin URI:  https://www.giolloweb.it
 * Description: Gestione completa delle prenotazioni di eventi: anagrafica soci, autenticazione JWT, biglietteria e notifiche automatiche.Presenti appositi blocchi elementor customizzati per il frontend.
 * Version:     1.2.0
 * Author:      Fabrizio Giollo
 * Author URI:  https://www.giolloweb.it
 * License:     GPL-2.0-or-later
 * Text Domain: g-event
 *
 * @package GEvent
 */

// Blocca l'accesso diretto al file.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Autoloader Composer (Carbon Fields, firebase/php-jwt, TCPDF).
require_once __DIR__ . '/vendor/autoload.php';

// Carica l'installer e registra l'hook di attivazione.
require_once __DIR__ . '/includes/class-installer.php';
register_activation_hook( __FILE__, array( '\GEvent\Installer', 'run' ) );

// Bootstrap Carbon Fields.
add_action( 'after_setup_theme', function() {
    \Carbon_Fields\Carbon_Fields::boot();
} );

// Carica le classi.
require_once __DIR__ . '/includes/class-cpt-socio.php';
require_once __DIR__ . '/includes/class-password-manager.php';
require_once __DIR__ . '/includes/class-import-csv.php';
require_once __DIR__ . '/includes/class-auth.php';
require_once __DIR__ . '/includes/class-auth-frontend.php';
require_once __DIR__ . '/includes/class-password-frontend.php';
require_once __DIR__ . '/includes/class-cpt-evento.php';
require_once __DIR__ . '/includes/class-cpt-prenotazione.php';
require_once __DIR__ . '/includes/class-booking.php';
require_once __DIR__ . '/includes/class-mailer.php';
require_once __DIR__ . '/includes/class-admin.php';
require_once __DIR__ . '/includes/class-export.php';
require_once __DIR__ . '/includes/class-elementor-ajax.php';

// Inizializza tutto dentro plugins_loaded.
add_action( 'plugins_loaded', function() {

    // Carica gli endpoint AJAX Elementor.
    $elementor_ajax = new \GEvent\Elementor_Ajax();
    $elementor_ajax->init();

    // CPT Socio.
    $cpt_socio = new \GEvent\CPT_Socio();
    $cpt_socio->init();

    // Password Manager.
    $password_manager = new \GEvent\Password_Manager();
    $password_manager->init();

    // Import CSV.
    $import_csv = new \GEvent\Import_CSV();
    $import_csv->init();

    // Autenticazione JWT.
    $auth = new \GEvent\Auth();
    $auth->init();

    // Frontend autenticazione.
    $auth_frontend = new \GEvent\Auth_Frontend();
    $auth_frontend->init();

    // Frontend password.
    $password_frontend = new \GEvent\Password_Frontend();
    $password_frontend->init();

    // CPT Evento.
    $cpt_evento = new \GEvent\CPT_Evento();
    $cpt_evento->init();

    // CPT Prenotazione.
    $cpt_prenotazione = new \GEvent\CPT_Prenotazione();
    $cpt_prenotazione->init();

    // Booking e area soci.
    $booking = new \GEvent\Booking();
    $booking->init();

    // Dashboard admin.
    $admin = new \GEvent\Admin();
    $admin->init();
    
    // Export.
    $export = new \GEvent\Export();
    $export->init();
} );

// Cron giornaliero pulizia token scaduti.
add_action( 'cral_cleanup_tokens', array( '\GEvent\Password_Manager', 'cleanup_expired_tokens' ) );
if ( ! wp_next_scheduled( 'cral_cleanup_tokens' ) ) {
    wp_schedule_event( time(), 'daily', 'cral_cleanup_tokens' );
}

// Carica e registra il widget Elementor (G-Event FD) se Elementor è attivo.
add_action( 'elementor/widgets/register', function( $widgets_manager ) {
    require_once __DIR__ . '/includes/class-elementor-widget.php';
    require_once __DIR__ . '/includes/class-elementor-widget-lista.php';
    require_once __DIR__ . '/includes/class-elementor-widget-card.php';
    $widgets_manager->register( new \GEvent\Elementor_Widget() );
    $widgets_manager->register( new \GEvent\Elementor_Widget_Lista() );
    $widgets_manager->register( new \GEvent\Elementor_Widget_Card() );
} );

