<?php
/**
 * Widget Elementor per la visualizzazione dei campi del CPT Evento.
 * G-Event FD — For Dummies
 *
 * @package GEvent
 */

namespace GEvent;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Classe per il widget Elementor G-Event FD.
 */
class Elementor_Widget extends Widget_Base {

    /**
     * Restituisce il nome univoco del widget.
     *
     * @return string
     */
    public function get_name() {
        return 'g_event_fd';
    }

    /**
     * Restituisce il titolo del widget mostrato nel pannello Elementor.
     *
     * @return string
     */
    public function get_title() {
        return 'G-Event FD — Campo Evento';
    }

    /**
     * Restituisce l'icona del widget.
     *
     * @return string
     */
    public function get_icon() {
        return 'eicon-calendar';
    }

    /**
     * Restituisce la categoria del widget nel pannello Elementor.
     *
     * @return array
     */
    public function get_categories() {
        return array( 'general' );
    }

    /**
     * Restituisce i tag del widget per la ricerca.
     *
     * @return array
     */
    public function get_keywords() {
        return array( 'evento', 'cral', 'prenotazione', 'g-event' );
    }

    /**
     * Registra i controlli del widget nel pannello Elementor.
     */
    protected function register_controls() {

        // SEZIONE — Selezione evento.
        $this->start_controls_section(
            'section_evento',
            array(
                'label' => 'Evento',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'evento_id',
            array(
                'label'       => 'ID Evento',
                'type'        => Controls_Manager::NUMBER,
                'placeholder' => 'Lascia vuoto per usare il post corrente',
                'description' => 'Inserisci l\'ID numerico dell\'evento. Lascia vuoto nel template del CPT Evento — leggerà automaticamente l\'evento corrente.',
                'min'         => 0,
            )
        );

        $this->end_controls_section();

        // SEZIONE — Campi da mostrare.
        $this->start_controls_section(
            'section_campi',
            array(
                'label' => 'Campi da mostrare',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'mostra_immagine',
            array(
                'label'        => 'Immagine in evidenza',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'mostra_data',
            array(
                'label'        => 'Data e ora',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'mostra_luogo',
            array(
                'label'        => 'Luogo',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'mostra_categoria',
            array(
                'label'        => 'Categoria',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'no',
            )
        );

        $this->add_control(
            'mostra_descrizione',
            array(
                'label'        => 'Descrizione breve',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'mostra_posti',
            array(
                'label'        => 'Posti disponibili',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'mostra_date_iscrizione',
            array(
                'label'        => 'Stato iscrizioni',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => 'Mostra il messaggio di apertura/chiusura iscrizioni quando applicabile.',
            )
        );

        $this->add_control(
            'mostra_iscrizioni_dal',
            array(
                'label'        => 'Data apertura iscrizioni',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'no',
                'description'  => 'Mostra la data di apertura iscrizioni se impostata.',
            )
        );

        $this->add_control(
            'mostra_iscrizioni_al',
            array(
                'label'        => 'Data chiusura iscrizioni',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'no',
                'description'  => 'Mostra la data di chiusura iscrizioni se impostata.',
            )
        );

        $this->add_control(
            'mostra_disiscrizione_entro',
            array(
                'label'        => 'Data limite disiscrizione',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'no',
                'description'  => 'Mostra la data entro cui il socio puo\' annullare la prenotazione.',
            )
        );

        $this->add_control(
            'mostra_tipologie',
            array(
                'label'        => 'Tipologie biglietti con prezzi',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => 'Mostra la lista delle tipologie con prezzi e limiti. Solo visualizzazione, senza form di prenotazione.',
            )
        );

        $this->add_control(
            'mostra_form',
            array(
                'label'        => 'Form di prenotazione',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'no',
                'description'  => 'Mostra il form completo con selettori quantità e campi partecipanti. Visibile solo ai soci loggati.',
            )
        );

        $this->end_controls_section();

        // SEZIONE — Etichette personalizzabili.
        $this->start_controls_section(
            'section_etichette',
            array(
                'label' => 'Etichette',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'etichetta_data',
            array(
                'label'   => 'Etichetta Data',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Data',
            )
        );
        $this->add_control(
            'etichetta_iscrizioni_dal',
            array(
                'label'   => 'Etichetta apertura iscrizioni',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Iscrizioni aperte dal',
            )
        );

        $this->add_control(
            'etichetta_iscrizioni_al',
            array(
                'label'   => 'Etichetta chiusura iscrizioni',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Iscrizioni aperte fino al',
            )
        );

        $this->add_control(
            'etichetta_disiscrizione_entro',
            array(
                'label'   => 'Etichetta data limite disiscrizione',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Disiscrizione entro il',
            )
        );

        $this->add_control(
            'etichetta_luogo',
            array(
                'label'   => 'Etichetta Luogo',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Luogo',
            )
        );

        $this->add_control(
            'etichetta_posti',
            array(
                'label'   => 'Etichetta Posti disponibili',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Posti disponibili',
            )
        );

        $this->add_control(
            'etichetta_tipologie',
            array(
                'label'   => 'Etichetta Tipologie biglietti',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Tipologie biglietti',
            )
        );

        $this->add_control(
            'etichetta_form',
            array(
                'label'   => 'Etichetta Form prenotazione',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Prenota i biglietti',
            )
        );

        $this->end_controls_section();
    }

    /**
     * Renderizza il widget nel frontend.
     */
    protected function render() {
        $settings  = $this->get_settings_for_display();

        // Determina l'ID dell'evento.
        $evento_id = ! empty( $settings['evento_id'] )
            ? absint( $settings['evento_id'] )
            : get_the_ID();

        if ( ! $evento_id ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div style="padding:20px;background:#f7fafb;border:2px dashed #ccc;text-align:center;color:#888;">
                    <strong>G-Event FD</strong><br>Inserisci un ID evento nel pannello laterale oppure usa questo widget nel template del CPT Evento.
                </div>';
            }
            return;
        }

        $evento = get_post( $evento_id );
        if ( ! $evento || 'evento' !== $evento->post_type ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div style="padding:20px;background:#fff0f0;border:2px dashed #dc3232;text-align:center;color:#dc3232;">
                    <strong>G-Event FD</strong><br>Nessun evento trovato con ID ' . esc_html( $evento_id ) . '.
                </div>';
            }
            return;
        }

        // Recupera i dati dell'evento.
        $data          = get_post_meta( $evento_id, '_cral_evento_data', true );
        $luogo         = get_post_meta( $evento_id, '_cral_evento_luogo', true );
        $stato         = get_post_meta( $evento_id, '_cral_evento_stato', true );
        $descrizione   = get_post_meta( $evento_id, '_cral_evento_descrizione', true );
        $posti_residui = (int) get_post_meta( $evento_id, '_cral_evento_posti_residui', true );
        $posti_totali  = (int) get_post_meta( $evento_id, '_cral_evento_posti_totali', true );
        $tickets       = carbon_get_post_meta( $evento_id, 'cral_tickets' );
        $termini       = get_the_terms( $evento_id, 'categoria_evento' );
        // Date iscrizione.
        $iscrizioni_dal    = get_post_meta( $evento_id, '_cral_evento_iscrizioni_dal', true );
        $iscrizioni_al     = get_post_meta( $evento_id, '_cral_evento_iscrizioni_al', true );
        $ora_corrente      = current_time( 'timestamp' );
        $iscrizioni_aperte = true;
        $msg_iscrizioni    = '';

if ( $iscrizioni_dal && strtotime( $iscrizioni_dal ) > $ora_corrente ) {
    $iscrizioni_aperte = false;
    $msg_iscrizioni    = 'Le iscrizioni saranno aperte dal ' .
        wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $iscrizioni_dal ) );
}

if ( $iscrizioni_al && strtotime( $iscrizioni_al ) < $ora_corrente ) {
    $iscrizioni_aperte = false;
    $msg_iscrizioni    = 'Periodo iscrizioni terminato.';
}

$mostra_date_iscrizione = 'yes' === $settings['mostra_date_iscrizione'];

        // Recupera le impostazioni del widget.
        $mostra_immagine   = 'yes' === $settings['mostra_immagine'];
        $mostra_data       = 'yes' === $settings['mostra_data'];
        $mostra_luogo      = 'yes' === $settings['mostra_luogo'];
        $mostra_categoria  = 'yes' === $settings['mostra_categoria'];
        $mostra_descrizione = 'yes' === $settings['mostra_descrizione'];
        $mostra_posti      = 'yes' === $settings['mostra_posti'];
        $mostra_tipologie  = 'yes' === $settings['mostra_tipologie'];
        $mostra_form       = 'yes' === $settings['mostra_form'];

        $mostra_iscrizioni_dal      = 'yes' === $settings['mostra_iscrizioni_dal'];
        $mostra_iscrizioni_al       = 'yes' === $settings['mostra_iscrizioni_al'];
        $mostra_disiscrizione_entro = 'yes' === $settings['mostra_disiscrizione_entro'];

        $disiscrizione_entro = get_post_meta( $evento_id, '_cral_evento_disiscrizione_entro', true );

        // Etichette personalizzate.
        $etichetta_data      = ! empty( $settings['etichetta_data'] ) ? $settings['etichetta_data'] : 'Data';
        $etichetta_luogo     = ! empty( $settings['etichetta_luogo'] ) ? $settings['etichetta_luogo'] : 'Luogo';
        $etichetta_posti     = ! empty( $settings['etichetta_posti'] ) ? $settings['etichetta_posti'] : 'Posti disponibili';
        $etichetta_tipologie = ! empty( $settings['etichetta_tipologie'] ) ? $settings['etichetta_tipologie'] : 'Tipologie biglietti';
        $etichetta_form      = ! empty( $settings['etichetta_form'] ) ? $settings['etichetta_form'] : 'Prenota i biglietti';

        $etichetta_iscrizioni_dal      = ! empty( $settings['etichetta_iscrizioni_dal'] ) ? $settings['etichetta_iscrizioni_dal'] : 'Iscrizioni aperte dal';
        $etichetta_iscrizioni_al       = ! empty( $settings['etichetta_iscrizioni_al'] ) ? $settings['etichetta_iscrizioni_al'] : 'Iscrizioni aperte fino al';
        $etichetta_disiscrizione_entro = ! empty( $settings['etichetta_disiscrizione_entro'] ) ? $settings['etichetta_disiscrizione_entro'] : 'Disiscrizione entro il';

        // Verifica se il socio è loggato.
        $auth     = new \GEvent\Auth();
        $socio_id = $auth->get_current_socio();
        $nonce    = wp_create_nonce( 'cral_prenota_nonce' );

        // Messaggio di stato evento.
        $stato_msg  = '';
        $stato_tipo = '';
        if ( 'annullato' === $stato ) {
            $stato_msg  = 'Questo evento è stato annullato.';
            $stato_tipo = 'error';
        } elseif ( 'concluso' === $stato ) {
            $stato_msg  = 'Questo evento si è concluso.';
            $stato_tipo = 'info';
        }
        ?>

        <div class="cral-evento-wrap cral-fd-wrap">

            <?php if ( $stato_msg ) : ?>
                <div class="cral-msg cral-msg--<?php echo esc_attr( $stato_tipo ); ?>">
                    <?php echo esc_html( $stato_msg ); ?>
                </div>
            <?php endif; ?>

            <?php if ( $mostra_immagine && has_post_thumbnail( $evento_id ) ) : ?>
                <div class="cral-evento__immagine cral-fd__immagine">
                    <?php echo get_the_post_thumbnail( $evento_id, 'large' ); ?>
                </div>
            <?php endif; ?>

            <?php if ( $mostra_categoria && ! empty( $termini ) && ! is_wp_error( $termini ) ) : ?>
                <div class="cral-fd__categoria">
                    <?php foreach ( $termini as $termine ) : ?>
                        <span class="cral-fd__categoria-tag">
                            <?php echo esc_html( $termine->name ); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ( $mostra_data && $data ) : ?>
                <div class="cral-evento__data cral-fd__campo">
                    <span class="cral-fd__etichetta">
                        <?php echo esc_html( $etichetta_data ); ?>
                    </span>
                    <span class="cral-fd__valore">
                        <?php echo esc_html( wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $data ) ) ); ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if ( $mostra_luogo && $luogo ) : ?>
                <div class="cral-evento__luogo cral-fd__campo">
                    <span class="cral-fd__etichetta">
                        <?php echo esc_html( $etichetta_luogo ); ?>
                    </span>
                    <span class="cral-fd__valore">
                        <?php echo esc_html( $luogo ); ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if ( $mostra_descrizione && $descrizione ) : ?>
                <div class="cral-evento__descrizione cral-fd__descrizione">
                    <?php echo wp_kses_post( $descrizione ); ?>
                </div>
            <?php endif; ?>

            <?php if ( $mostra_posti && 'annullato' !== $stato && 'concluso' !== $stato ) : ?>
                <div class="cral-posti-residui cral-fd__campo">
                    <span class="cral-fd__etichetta">
                        <?php echo esc_html( $etichetta_posti ); ?>
                    </span>
                    <span class="cral-fd__valore">
                        <?php if ( $posti_residui <= 0 ) : ?>
                            <strong style="color:#dc3232;">Esauriti</strong>
                        <?php else : ?>
                            <strong><?php echo esc_html( $posti_residui ); ?></strong>
                            <?php if ( $posti_totali ) : ?>
                                <span style="color:#888;"> / <?php echo esc_html( $posti_totali ); ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </span>
                </div>
            <?php endif; ?>

        <?php if ( $mostra_iscrizioni_dal && $iscrizioni_dal ) : ?>
            <div class="cral-fd__campo cral-fd__campo--iscrizioni-dal">
                <span class="cral-fd__etichetta">
                    <?php echo esc_html( $etichetta_iscrizioni_dal ); ?>
                </span>
                <span class="cral-fd__valore">
                    <?php echo esc_html( wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $iscrizioni_dal ) ) ); ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if ( $mostra_iscrizioni_al && $iscrizioni_al ) : ?>
            <div class="cral-fd__campo cral-fd__campo--iscrizioni-al">
                <span class="cral-fd__etichetta">
                    <?php echo esc_html( $etichetta_iscrizioni_al ); ?>
                </span>
                <span class="cral-fd__valore">
                    <?php echo esc_html( wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $iscrizioni_al ) ) ); ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if ( $mostra_disiscrizione_entro && $disiscrizione_entro ) : ?>
            <div class="cral-fd__campo cral-fd__campo--disiscrizione">
                <span class="cral-fd__etichetta">
                    <?php echo esc_html( $etichetta_disiscrizione_entro ); ?>
                </span>
                <span class="cral-fd__valore">
                    <?php echo esc_html( wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $disiscrizione_entro ) ) ); ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if ( $mostra_date_iscrizione && ! $iscrizioni_aperte && $msg_iscrizioni ) : ?>
            <div class="cral-msg cral-msg--info cral-msg--iscrizioni">
                <?php echo esc_html( $msg_iscrizioni ); ?>
            </div>
        <?php endif; ?>            
            
            <?php if ( $mostra_date_iscrizione && ! $iscrizioni_aperte && $msg_iscrizioni ) : ?>
                <div class="cral-msg cral-msg--info cral-msg--iscrizioni cral-fd__campo">
                    <?php echo esc_html( $msg_iscrizioni ); ?>
                </div>
            <?php endif; ?>

            <?php if ( $mostra_tipologie && ! empty( $tickets ) && 'annullato' !== $stato ) : ?>
                <div class="cral-fd__tipologie">
                    <span class="cral-fd__etichetta cral-fd__etichetta--sezione">
                        <?php echo esc_html( $etichetta_tipologie ); ?>
                    </span>
                    <div class="cral-tickets-info">
                        <?php foreach ( $tickets as $ticket ) : ?>
                            <div class="cral-ticket__info">
                                <span class="cral-ticket__nome">
                                    <?php echo esc_html( $ticket['ticket_nome'] ); ?>
                                </span>
                                <span class="cral-ticket__prezzo">
                                    € <?php echo esc_html( number_format( (float) $ticket['ticket_prezzo'], 2, ',', '.' ) ); ?>
                                </span>
                                <span class="cral-ticket__max">
                                    (max <?php echo esc_html( $ticket['ticket_max_per_socio'] ); ?> per socio)
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( $mostra_form && 'annullato' !== $stato && 'concluso' !== $stato ) : ?>
                <div class="cral-fd__form-wrap">
                    <span class="cral-fd__etichetta cral-fd__etichetta--sezione">
                        <?php echo esc_html( $etichetta_form ); ?>
                    </span>

                    <?php if ( $posti_residui <= 0 ) : ?>
                        <div class="cral-msg cral-msg--warning">
                            Spiacenti, i posti disponibili sono esauriti.
                        </div>

                    <?php elseif ( ! $socio_id ) : ?>
                        <div class="cral-msg cral-msg--info">
                            <a href="<?php echo esc_url( get_permalink( get_option( 'cral_pagina_login' ) ) ); ?>">Accedi</a>
                            per prenotare i biglietti.
                        </div>

                    <?php else : ?>
                        <form id="cral-prenota-form" class="cral-form">
                            <input type="hidden" name="evento_id" value="<?php echo esc_attr( $evento_id ); ?>">

                            <?php if ( ! empty( $tickets ) ) : ?>
                                <div class="cral-tickets">
                                    <?php foreach ( $tickets as $index => $ticket ) : ?>
                                        <div class="cral-ticket" data-index="<?php echo esc_attr( $index ); ?>">
                                            <span class="cral-ticket__nome">
                                                <?php echo esc_html( $ticket['ticket_nome'] ); ?>
                                            </span>
                                            <div class="cral-ticket__quantita">
                                                <label for="ticket-qty-<?php echo esc_attr( $index ); ?>">
                                                    Quantità:
                                                </label>
                                                <input
                                                    type="number"
                                                    id="ticket-qty-<?php echo esc_attr( $index ); ?>"
                                                    name="tickets[<?php echo esc_attr( $index ); ?>][quantita]"
                                                    value="0"
                                                    min="0"
                                                    max="<?php echo esc_attr( $ticket['ticket_max_per_socio'] ); ?>"
                                                    data-nome="<?php echo esc_attr( $ticket['ticket_nome'] ); ?>"
                                                    data-prezzo="<?php echo esc_attr( $ticket['ticket_prezzo'] ); ?>"
                                                    data-max="<?php echo esc_attr( $ticket['ticket_max_per_socio'] ); ?>"
                                                    class="cral-ticket__qty-input"
                                                >
                                                <input type="hidden"
                                                    name="tickets[<?php echo esc_attr( $index ); ?>][nome]"
                                                    value="<?php echo esc_attr( $ticket['ticket_nome'] ); ?>">
                                                <input type="hidden"
                                                    name="tickets[<?php echo esc_attr( $index ); ?>][prezzo]"
                                                    value="<?php echo esc_attr( $ticket['ticket_prezzo'] ); ?>">
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div id="cral-partecipanti-wrap"></div>
                            <div id="cral-prenota-msg" class="cral-form__msg" style="display:none;"></div>

                            <div class="cral-form__field">
                                <button type="submit" id="cral-prenota-btn"
                                    class="cral-btn cral-btn--primary" disabled>
                                    Prenota
                                </button>
                            </div>
                        </form>

                        <script>
                        (function() {
                            document.addEventListener('DOMContentLoaded', function() {
                                const form      = document.getElementById('cral-prenota-form');
                                const partWrap  = document.getElementById('cral-partecipanti-wrap');
                                const btn       = document.getElementById('cral-prenota-btn');
                                const msg       = document.getElementById('cral-prenota-msg');
                                const qtyInputs = document.querySelectorAll('.cral-ticket__qty-input');

                                if ( ! form ) return;

                                function updatePartecipanti() {
                                    partWrap.innerHTML = '';
                                    let totale = 0;
                                    qtyInputs.forEach(function(input) {
                                        const qty   = parseInt(input.value) || 0;
                                        const nome  = input.dataset.nome;
                                        const index = input.closest('.cral-ticket').dataset.index;
                                        totale += qty;
                                        for (let i = 0; i < qty; i++) {
                                            const div = document.createElement('div');
                                            div.className = 'cral-partecipante';
                                            div.innerHTML =
                                                '<h4>' + nome + ' ' + (i + 1) + '</h4>' +
                                                '<div class="cral-form__field"><label>Nome</label>' +
                                                '<input type="text" name="partecipanti[' + index + '_' + i + '][nome]" required></div>' +
                                                '<div class="cral-form__field"><label>Cognome</label>' +
                                                '<input type="text" name="partecipanti[' + index + '_' + i + '][cognome]" required></div>' +
                                                '<input type="hidden" name="partecipanti[' + index + '_' + i + '][tipologia]" value="' + nome + '">' +
                                                '<input type="hidden" name="partecipanti[' + index + '_' + i + '][prezzo]" value="' + input.dataset.prezzo + '">';
                                            partWrap.appendChild(div);
                                        }
                                    });
                                    btn.disabled = totale === 0;
                                }

                                qtyInputs.forEach(function(input) {
                                    input.addEventListener('change', updatePartecipanti);
                                    input.addEventListener('input', updatePartecipanti);
                                });

                                form.addEventListener('submit', function(e) {
                                    e.preventDefault();
                                    btn.disabled = true;
                                    btn.textContent = 'Prenotazione in corso...';
                                    msg.style.display = 'none';
                                    const formData = new FormData(form);
                                    formData.append('action', 'cral_prenota');
                                    formData.append('nonce', '<?php echo esc_js( $nonce ); ?>');
                                    fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
                                        method: 'POST', body: formData
                                    })
                                    .then(r => r.json())
                                    .then(data => {
                                        if (data.success) {
                                            window.location.href = data.data.redirect;
                                        } else {
                                            msg.style.display = 'block';
                                            msg.style.color = '#dc3232';
                                            msg.textContent = data.data.message;
                                            btn.disabled = false;
                                            btn.textContent = 'Prenota';
                                        }
                                    })
                                    .catch(function() {
                                        msg.style.display = 'block';
                                        msg.style.color = '#dc3232';
                                        msg.textContent = 'Errore di connessione. Riprova.';
                                        btn.disabled = false;
                                        btn.textContent = 'Prenota';
                                    });
                                });
                            });
                        })();
                        </script>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
        <?php
    }
}