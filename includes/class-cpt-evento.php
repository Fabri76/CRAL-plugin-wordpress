<?php
/**
 * Registrazione CPT Evento e campi Carbon Fields.
 *
 * @package GEvent
 */

namespace GEvent;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

/**
 * Classe per la gestione del Custom Post Type Evento.
 */
class CPT_Evento {

    /**
     * Registra gli hook WordPress.
     */
    public function init() {
        add_action( 'init', array( $this, 'register_cpt' ) );
        add_action( 'init', array( $this, 'register_taxonomy' ) );
        add_action( 'carbon_fields_register_fields', array( $this, 'register_fields' ) );
        add_action( 'carbon_fields_post_meta_container_saved', array( $this, 'init_posti_residui' ), 10, 2 );

        // Lista admin personalizzata.
        add_filter( 'manage_evento_posts_columns', array( $this, 'set_columns' ) );
        add_action( 'manage_evento_posts_custom_column', array( $this, 'render_column' ), 10, 2 );
    }

    /**
     * Registra il Custom Post Type evento.
     */
    public function register_cpt() {
        $labels = array(
            'name'               => 'Eventi',
            'singular_name'      => 'Evento',
            'add_new'            => 'Aggiungi evento',
            'add_new_item'       => 'Aggiungi nuovo evento',
            'edit_item'          => 'Modifica evento',
            'new_item'           => 'Nuovo evento',
            'view_item'          => 'Visualizza evento',
            'search_items'       => 'Cerca eventi',
            'not_found'          => 'Nessun evento trovato',
            'not_found_in_trash' => 'Nessun evento nel cestino',
        );

        $args = array(
            'labels'          => $labels,
            'public'          => true,
            'has_archive'     => true,
            'show_ui'         => true,
            'show_in_menu'    => true,
            'menu_icon'       => 'dashicons-calendar-alt',
            'supports'        => array( 'title', 'editor', 'thumbnail' ),
            'capability_type' => 'post',
            'rewrite'         => array( 'slug' => 'eventi' ),
        );

        register_post_type( 'evento', $args );
    }

    /**
     * Registra la tassonomia categoria_evento.
     */
    public function register_taxonomy() {
        $labels = array(
            'name'          => 'Categorie evento',
            'singular_name' => 'Categoria evento',
            'search_items'  => 'Cerca categorie',
            'all_items'     => 'Tutte le categorie',
            'edit_item'     => 'Modifica categoria',
            'update_item'   => 'Aggiorna categoria',
            'add_new_item'  => 'Aggiungi nuova categoria',
            'new_item_name' => 'Nome nuova categoria',
            'menu_name'     => 'Categorie',
        );

        $args = array(
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'rewrite'           => array( 'slug' => 'categoria-evento' ),
        );

        register_taxonomy( 'categoria_evento', array( 'evento' ), $args );
    }

    /**
     * Registra i campi Carbon Fields per il CPT evento.
     */
    public function register_fields() {
        Container::make( 'post_meta', 'Dettagli Evento' )
            ->where( 'post_type', '=', 'evento' )
            ->add_fields( array(

                Field::make( 'date_time', 'cral_evento_data', 'Data e ora evento' )
                    ->set_required( true )
                    ->set_help_text( 'Data e ora di inizio evento.' ),
                
                Field::make( 'date_time', 'cral_evento_iscrizioni_dal', 'Iscrizioni dal' )
                    ->set_help_text( 'Data e ora di apertura delle iscrizioni. Lascia vuoto per nessun limite.' )
                    ->set_width( 33 ),

                Field::make( 'date_time', 'cral_evento_iscrizioni_al', 'Iscrizioni al' )
                    ->set_help_text( 'Data e ora di chiusura delle iscrizioni. Lascia vuoto per nessun limite.' )
                    ->set_width( 33 ),

                Field::make( 'date_time', 'cral_evento_disiscrizione_entro', 'Disiscrizione entro' )
                    ->set_help_text( 'Data e ora entro cui il socio puo\' annullare la prenotazione. Lascia vuoto per nessun limite.' )
                    ->set_width( 33 ),

                Field::make( 'text', 'cral_evento_luogo', 'Luogo' )
                    ->set_required( true ),

                Field::make( 'select', 'cral_evento_stato', 'Stato' )
                    ->set_required( true )
                    ->set_options( array(
                        'bozza'      => 'Bozza',
                        'pubblicato' => 'Pubblicato',
                        'concluso'   => 'Concluso',
                        'annullato'  => 'Annullato',
                    ) ),

                Field::make( 'rich_text', 'cral_evento_descrizione', 'Descrizione breve' )
                    ->set_help_text( 'Breve descrizione dell\'evento mostrata nel box di prenotazione.' ),

                Field::make( 'text', 'cral_evento_posti_totali', 'Posti totali' )
                    ->set_attribute( 'type', 'number' )
                    ->set_attribute( 'min', '1' )
                    ->set_required( true )
                    ->set_help_text( 'Numero massimo assoluto di biglietti vendibili per questo evento.' ),

                Field::make( 'text', 'cral_evento_posti_residui', 'Posti residui' )
                    ->set_attribute( 'type', 'number' )
                    ->set_attribute( 'min', '0' )
                    ->set_attribute( 'readOnly', 'readOnly' )
                    ->set_help_text( 'Aggiornato automaticamente dal plugin. Non modificare.' ),

            ) );

        // Container separato per i biglietti.
        Container::make( 'post_meta', 'Tipologie Biglietti' )
            ->where( 'post_type', '=', 'evento' )
            ->add_fields( array(

                Field::make( 'complex', 'cral_tickets', 'Tipologie biglietti' )
                    ->set_help_text( 'Aggiungi una o più tipologie di biglietto per questo evento.' )
                    ->add_fields( array(

                        Field::make( 'text', 'ticket_nome', 'Nome tipologia' )
                            ->set_required( true )
                            ->set_help_text( 'Es. Socio, Accompagnatore, Under 14' ),

                        Field::make( 'text', 'ticket_prezzo', 'Prezzo (€)' )
                            ->set_attribute( 'type', 'number' )
                            ->set_attribute( 'min', '0' )
                            ->set_attribute( 'step', '0.01' )
                            ->set_required( true ),

                        Field::make( 'text', 'ticket_max_per_socio', 'Max biglietti per socio' )
                            ->set_attribute( 'type', 'number' )
                            ->set_attribute( 'min', '1' )
                            ->set_required( true )
                            ->set_help_text( 'Numero massimo di biglietti di questa tipologia acquistabili da un singolo socio.' ),

                    ) ),

            ) );
    }

    /**
     * Inizializza i posti residui al primo salvataggio dell'evento.
     *
     * @param int                                          $post_id   ID del post.
     * @param \Carbon_Fields\Container\Post_Meta_Container $container Container CF.
     */
    public function init_posti_residui( $post_id, $container ) {
        if ( get_post_type( $post_id ) !== 'evento' ) {
            return;
        }

        $posti_totali  = get_post_meta( $post_id, '_cral_evento_posti_totali', true );
        $posti_residui = get_post_meta( $post_id, '_cral_evento_posti_residui', true );

        if ( ! empty( $posti_totali ) && empty( $posti_residui ) ) {
            update_post_meta( $post_id, '_cral_evento_posti_residui', $posti_totali );
        }
    }

    /**
     * Definisce le colonne della lista admin del CPT evento.
     *
     * @param array $columns Colonne predefinite.
     * @return array
     */
    public function set_columns( $columns ) {
        return array(
            'cb'                        => $columns['cb'],
            'title'                     => 'Titolo',
            'cral_evento_data'          => 'Data',
            'cral_evento_luogo'         => 'Luogo',
            'cral_evento_stato'         => 'Stato',
            'cral_evento_posti_res'     => 'Posti residui',
            'taxonomy-categoria_evento' => 'Categoria',
            'date'                      => 'Data inserimento',
        );
    }

    /**
     * Renderizza il contenuto delle colonne custom.
     *
     * @param string $column  Nome della colonna.
     * @param int    $post_id ID del post.
     */
    public function render_column( $column, $post_id ) {
        switch ( $column ) {
            case 'cral_evento_data':
                $data = get_post_meta( $post_id, '_cral_evento_data', true );
                echo esc_html( $data ? wp_date( 'd/m/Y H:i', strtotime( $data ) ) : '—' );
                break;
            case 'cral_evento_luogo':
                echo esc_html( get_post_meta( $post_id, '_cral_evento_luogo', true ) );
                break;
            case 'cral_evento_stato':
                $stato  = get_post_meta( $post_id, '_cral_evento_stato', true );
                $labels = array(
                    'bozza'      => '<span style="color:#888;">Bozza</span>',
                    'pubblicato' => '<span style="color:#46b450;">Pubblicato</span>',
                    'concluso'   => '<span style="color:#555;">Concluso</span>',
                    'annullato'  => '<span style="color:#dc3232;">Annullato</span>',
                );
                echo wp_kses( $labels[ $stato ] ?? '—', array( 'span' => array( 'style' => array() ) ) );
                break;
            case 'cral_evento_posti_res':
                $residui = get_post_meta( $post_id, '_cral_evento_posti_residui', true );
                $totali  = get_post_meta( $post_id, '_cral_evento_posti_totali', true );
                echo esc_html( $residui . ' / ' . $totali );
                break;
        }
    }
}