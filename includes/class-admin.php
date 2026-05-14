<?php
/**
 * Dashboard admin: menu, pagine, impostazioni.
 *
 * @package GEvent
 */

namespace GEvent;

/**
 * Classe per la gestione della dashboard admin.
 */
class Admin {

    /**
     * Registra gli hook WordPress.
     */
    public function init() {
        add_action( 'admin_menu', array( $this, 'register_menu' ) );
        add_action( 'admin_post_cral_save_impostazioni', array( $this, 'handle_save_impostazioni' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
    }

    /**
     * Registra il menu admin del plugin.
     */
    public function register_menu() {
        add_menu_page(
            'G-Event',
            'G-Event',
            'manage_options',
            'g-event',
            array( $this, 'render_dashboard' ),
            'dashicons-calendar-alt',
            30
        );

        add_submenu_page(
            'g-event',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'g-event',
            array( $this, 'render_dashboard' )
        );

        add_submenu_page(
            'g-event',
            'Impostazioni',
            'Impostazioni',
            'manage_options',
            'g-event-impostazioni',
            array( $this, 'render_impostazioni' )
        );

        // Sottopagina nascosta per le prenotazioni di un evento.
        add_submenu_page(
            null,
            'Prenotazioni evento',
            'Prenotazioni evento',
            'manage_options',
            'g-event-prenotazioni-evento',
            array( $this, 'render_prenotazioni_evento' )
        );
    }

    /**
     * Carica gli script e gli stili per le pagine admin del plugin.
     *
     * @param string $hook Hook della pagina corrente.
     */
    public function enqueue_scripts( $hook ) {
        $pages = array(
            'toplevel_page_g-event',
            'g-event_page_g-event-impostazioni',
            'admin_page_g-event-prenotazioni-evento',
        );

        if ( ! in_array( $hook, $pages, true ) ) {
            return;
        }

        wp_enqueue_style(
            'g-event-admin',
            plugins_url( 'assets/css/admin.css', dirname( __FILE__ ) ),
            array(),
            '1.0.0'
        );
    }

    /**
     * Renderizza la pagina dashboard con lista eventi.
     */
    public function render_dashboard() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Accesso negato.' );
        }

        $eventi = get_posts( array(
            'post_type'      => 'evento',
            'posts_per_page' => -1,
            'orderby'        => 'meta_value',
            'meta_key'       => '_cral_evento_data',
            'order'          => 'DESC',
            'post_status'    => array( 'publish', 'draft' ),
        ) );

        $stati_label = array(
            'bozza'      => '<span style="color:#888;">Bozza</span>',
            'pubblicato' => '<span style="color:#46b450;">Pubblicato</span>',
            'concluso'   => '<span style="color:#555;">Concluso</span>',
            'annullato'  => '<span style="color:#dc3232;">Annullato</span>',
        );
        ?>
        <div class="wrap">
            <h1>G-Event — Dashboard</h1>

            <?php if ( empty( $eventi ) ) : ?>
                <p>Nessun evento trovato. <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=evento' ) ); ?>">Crea il primo evento</a>.</p>
            <?php else : ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Titolo evento</th>
                            <th>Data</th>
                            <th>Stato</th>
                            <th>Posti residui</th>
                            <th>Prenotazioni</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $eventi as $evento ) : ?>
                            <?php
                            $data          = get_post_meta( $evento->ID, '_cral_evento_data', true );
                            $stato         = get_post_meta( $evento->ID, '_cral_evento_stato', true );
                            $posti_residui = get_post_meta( $evento->ID, '_cral_evento_posti_residui', true );
                            $posti_totali  = get_post_meta( $evento->ID, '_cral_evento_posti_totali', true );

                            // Conta le prenotazioni per questo evento.
                            $num_prenotazioni = count( get_posts( array(
                                'post_type'      => 'prenotazione',
                                'posts_per_page' => -1,
                                'fields'         => 'ids',
                                'meta_query'     => array(
                                    array(
                                        'key'   => '_cral_pren_evento_id',
                                        'value' => $evento->ID,
                                    ),
                                ),
            ) ) );

                            $url_prenotazioni = add_query_arg(
                                array(
                                    'page'      => 'g-event-prenotazioni-evento',
                                    'evento_id' => $evento->ID,
                                ),
                                admin_url( 'admin.php' )
                            );

                            $url_csv = add_query_arg(
                                array(
                                    'action'    => 'cral_export_csv',
                                    'evento_id' => $evento->ID,
                                    'nonce'     => wp_create_nonce( 'cral_export_csv' ),
                                ),
                                admin_url( 'admin-post.php' )
                            );
                            ?>
                            <tr>
                                <td>
                                    <strong>
                                        <a href="<?php echo esc_url( get_edit_post_link( $evento->ID ) ); ?>">
                                            <?php echo esc_html( $evento->post_title ); ?>
                                        </a>
                                    </strong>
                                </td>
                                <td>
                                    <?php echo esc_html( $data ? wp_date( 'd/m/Y H:i', strtotime( $data ) ) : '—' ); ?>
                                </td>
                                <td>
                                    <?php echo wp_kses( $stati_label[ $stato ] ?? '—', array( 'span' => array( 'style' => array() ) ) ); ?>
                                </td>
                                <td>
                                    <?php echo esc_html( $posti_residui . ' / ' . $posti_totali ); ?>
                                </td>
                                <td>
                                    <a href="<?php echo esc_url( $url_prenotazioni ); ?>">
                                        <?php echo esc_html( $num_prenotazioni ); ?> prenotazioni
                                    </a>
                                </td>
                                <td>
                                    <a href="<?php echo esc_url( $url_csv ); ?>" class="button button-small">
                                        Esporta CSV
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Renderizza la pagina prenotazioni di un evento.
     */
    public function render_prenotazioni_evento() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Accesso negato.' );
        }

        $evento_id = isset( $_GET['evento_id'] ) ? absint( $_GET['evento_id'] ) : 0;

        if ( ! $evento_id ) {
            wp_die( 'Evento non valido.' );
        }

        $evento = get_post( $evento_id );
        if ( ! $evento ) {
            wp_die( 'Evento non trovato.' );
        }

        $prenotazioni = get_posts( array(
            'post_type'      => 'prenotazione',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'   => '_cral_pren_evento_id',
                    'value' => $evento_id,
                ),
            ),
            'orderby' => 'date',
            'order'   => 'DESC',
        ) );

        $stati_label = array(
            'in_attesa'  => '<span style="color:#f0ad4e;">In attesa</span>',
            'confermata' => '<span style="color:#46b450;">Confermata</span>',
            'annullata'  => '<span style="color:#dc3232;">Annullata</span>',
        );

        $url_csv = add_query_arg(
            array(
                'action'    => 'cral_export_csv',
                'evento_id' => $evento_id,
                'nonce'     => wp_create_nonce( 'cral_export_csv' ),
            ),
            admin_url( 'admin-post.php' )
        );
        ?>
        <div class="wrap">
            <h1>
                Prenotazioni — <?php echo esc_html( $evento->post_title ); ?>
            </h1>
            <p>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=g-event' ) ); ?>">
                    &larr; Torna alla dashboard
                </a>
                &nbsp;|&nbsp;
                <a href="<?php echo esc_url( $url_csv ); ?>" class="button button-primary">
                    Esporta CSV
                </a>
            </p>

            <?php if ( empty( $prenotazioni ) ) : ?>
                <p>Nessuna prenotazione trovata per questo evento.</p>
            <?php else : ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Socio</th>
                            <th>Data prenotazione</th>
                            <th>Biglietti</th>
                            <th>Importo</th>
                            <th>Stato</th>
                            <th>Pagamento</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $prenotazioni as $pren ) : ?>
                            <?php
                            $socio_id  = get_post_meta( $pren->ID, '_cral_pren_socio_id', true );
                            $nome      = get_post_meta( $socio_id, '_cral_nome', true );
                            $cognome   = get_post_meta( $socio_id, '_cral_cognome', true );
                            $data      = get_post_meta( $pren->ID, '_cral_pren_data', true );
                            $stato     = get_post_meta( $pren->ID, '_cral_pren_stato', true );
                            $pagamento = get_post_meta( $pren->ID, '_cral_pren_pagamento', true );
                            $biglietti = get_post_meta( $pren->ID, '_cral_pren_totale_biglietti', true );
                            $importo   = get_post_meta( $pren->ID, '_cral_pren_importo_totale', true );
                            ?>
                            <tr>
                                <td><?php echo esc_html( $pren->ID ); ?></td>
                                <td>
                                    <a href="<?php echo esc_url( get_edit_post_link( $socio_id ) ); ?>">
                                        <?php echo esc_html( $cognome . ' ' . $nome ); ?>
                                    </a>
                                </td>
                                <td><?php echo esc_html( $data ? wp_date( 'd/m/Y H:i', strtotime( $data ) ) : '—' ); ?></td>
                                <td><?php echo esc_html( $biglietti ); ?></td>
                                <td><?php echo esc_html( $importo ? '€ ' . number_format( (float) $importo, 2, ',', '.' ) : '—' ); ?></td>
                                <td><?php echo wp_kses( $stati_label[ $stato ] ?? '—', array( 'span' => array( 'style' => array() ) ) ); ?></td>
                                <td><?php echo 'yes' === $pagamento ? '✓ Ricevuto' : 'In attesa'; ?></td>
                                <td>
                                    <a href="<?php echo esc_url( get_edit_post_link( $pren->ID ) ); ?>" class="button button-small">
                                        Modifica
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Renderizza la pagina impostazioni.
     */
    public function render_impostazioni() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Accesso negato.' );
        }

        // Recupera le impostazioni salvate.
        $email_segreteria       = get_option( 'cral_email_segreteria', '' );
        $pagina_login           = get_option( 'cral_pagina_login', 0 );
        $pagina_area_soci       = get_option( 'cral_pagina_area_soci', 0 );
        $pagina_imposta_pwd     = get_option( 'cral_pagina_imposta_password', 0 );
        $pagina_recupera_pwd    = get_option( 'cral_pagina_recupera_password', 0 );

        // Recupera tutte le pagine WordPress.
        $pagine = get_posts( array(
            'post_type'      => 'page',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'post_status'    => 'publish',
        ) );

        $saved = isset( $_GET['saved'] ) && '1' === $_GET['saved'];
        ?>
        <div class="wrap">
            <h1>G-Event — Impostazioni</h1>

            <?php if ( $saved ) : ?>
                <div class="notice notice-success is-dismissible">
                    <p>Impostazioni salvate correttamente.</p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <?php wp_nonce_field( 'cral_save_impostazioni', 'cral_impostazioni_nonce' ); ?>
                <input type="hidden" name="action" value="cral_save_impostazioni">

                <h2>Email</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="cral_email_segreteria">Email segreteria</label>
                        </th>
                        <td>
                            <input
                                type="email"
                                id="cral_email_segreteria"
                                name="cral_email_segreteria"
                                value="<?php echo esc_attr( $email_segreteria ); ?>"
                                class="regular-text"
                            >
                            <p class="description">
                                Indirizzo email che riceve le notifiche di nuova prenotazione.
                            </p>
                        </td>
                    </tr>
                </table>

                <h2>Pagine</h2>
                <p class="description" style="margin-bottom: 15px;">
                    Associa le pagine WordPress agli shortcode del plugin.
                    Le pagine devono contenere i rispettivi shortcode.
                </p>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="cral_pagina_login">Pagina di login</label>
                        </th>
                        <td>
                            <select id="cral_pagina_login" name="cral_pagina_login">
                                <option value="0">— Seleziona pagina —</option>
                                <?php foreach ( $pagine as $pagina ) : ?>
                                    <option value="<?php echo esc_attr( $pagina->ID ); ?>"
                                        <?php selected( $pagina_login, $pagina->ID ); ?>>
                                        <?php echo esc_html( $pagina->post_title ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">Shortcode richiesto: <code>[cral_login]</code></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cral_pagina_area_soci">Pagina area soci</label>
                        </th>
                        <td>
                            <select id="cral_pagina_area_soci" name="cral_pagina_area_soci">
                                <option value="0">— Seleziona pagina —</option>
                                <?php foreach ( $pagine as $pagina ) : ?>
                                    <option value="<?php echo esc_attr( $pagina->ID ); ?>"
                                        <?php selected( $pagina_area_soci, $pagina->ID ); ?>>
                                        <?php echo esc_html( $pagina->post_title ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">Shortcode richiesto: <code>[cral_area_soci]</code></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cral_pagina_imposta_password">Pagina imposta password</label>
                        </th>
                        <td>
                            <select id="cral_pagina_imposta_password" name="cral_pagina_imposta_password">
                                <option value="0">— Seleziona pagina —</option>
                                <?php foreach ( $pagine as $pagina ) : ?>
                                    <option value="<?php echo esc_attr( $pagina->ID ); ?>"
                                        <?php selected( $pagina_imposta_pwd, $pagina->ID ); ?>>
                                        <?php echo esc_html( $pagina->post_title ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">Shortcode richiesto: <code>[cral_imposta_password]</code></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cral_pagina_recupera_password">Pagina recupera password</label>
                        </th>
                        <td>
                            <select id="cral_pagina_recupera_password" name="cral_pagina_recupera_password">
                                <option value="0">— Seleziona pagina —</option>
                                <?php foreach ( $pagine as $pagina ) : ?>
                                    <option value="<?php echo esc_attr( $pagina->ID ); ?>"
                                        <?php selected( $pagina_recupera_pwd, $pagina->ID ); ?>>
                                        <?php echo esc_html( $pagina->post_title ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">Shortcode richiesto: <code>[cral_reset_password]</code></p>
                        </td>
                    </tr>
                </table>

                <?php submit_button( 'Salva impostazioni' ); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Gestisce il salvataggio delle impostazioni.
     */
    public function handle_save_impostazioni() {
        if ( ! isset( $_POST['cral_impostazioni_nonce'] ) ||
             ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cral_impostazioni_nonce'] ) ), 'cral_save_impostazioni' ) ) {
            wp_die( 'Nonce non valido.' );
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Accesso negato.' );
        }

        update_option( 'cral_email_segreteria', sanitize_email( $_POST['cral_email_segreteria'] ?? '' ) );
        update_option( 'cral_pagina_login', absint( $_POST['cral_pagina_login'] ?? 0 ) );
        update_option( 'cral_pagina_area_soci', absint( $_POST['cral_pagina_area_soci'] ?? 0 ) );
        update_option( 'cral_pagina_imposta_password', absint( $_POST['cral_pagina_imposta_password'] ?? 0 ) );
        update_option( 'cral_pagina_recupera_password', absint( $_POST['cral_pagina_recupera_password'] ?? 0 ) );

        wp_redirect( admin_url( 'admin.php?page=g-event-impostazioni&saved=1' ) );
        exit;
    }
}