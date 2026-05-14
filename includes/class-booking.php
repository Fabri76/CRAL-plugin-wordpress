<?php
/**
 * Logica prenotazione: validazione, creazione, aggiornamento posti.
 *
 * @package GEvent
 */

namespace GEvent;

/**
 * Classe per la gestione delle prenotazioni frontend.
 */
class Booking {

    /**
     * Registra gli hook WordPress.
     */
    public function init() {
        add_shortcode( 'cral_evento', array( $this, 'render_evento' ) );
        add_shortcode( 'cral_area_soci', array( $this, 'render_area_soci' ) );
        add_action( 'wp_ajax_nopriv_cral_prenota', array( $this, 'handle_prenota' ) );
        add_action( 'wp_ajax_cral_prenota', array( $this, 'handle_prenota' ) );
        add_action( 'wp_ajax_cral_disiscrivi', array( $this, 'handle_disiscrivi' ) );
    }

    /**
     * Renderizza la card evento con form di prenotazione.
     *
     * @param array $atts Attributi dello shortcode.
     * @return string HTML della card evento.
     */
    public function render_evento( $atts ) {
        $atts = shortcode_atts( array(
            'id' => get_the_ID(),
        ), $atts );

        $evento_id = absint( $atts['id'] );

        if ( ! $evento_id ) {
            return '<p class="cral-msg cral-msg--error">Evento non trovato.</p>';
        }

        $evento = get_post( $evento_id );
        if ( ! $evento || 'evento' !== $evento->post_type ) {
            return '<p class="cral-msg cral-msg--error">Evento non trovato.</p>';
        }

        $data          = get_post_meta( $evento_id, '_cral_evento_data', true );
        $luogo         = get_post_meta( $evento_id, '_cral_evento_luogo', true );
        $stato         = get_post_meta( $evento_id, '_cral_evento_stato', true );
        $descrizione   = get_post_meta( $evento_id, '_cral_evento_descrizione', true );
        $posti_residui = (int) get_post_meta( $evento_id, '_cral_evento_posti_residui', true );
        $tickets       = carbon_get_post_meta( $evento_id, 'cral_tickets' );

        // Recupro dati relativi al range valido per le iscrizioni 
        // e confronto con la data odierna per determinare lo stato dell'iscrizione:
        
        // Recupera le date di iscrizione.
        $iscrizioni_dal   = get_post_meta( $evento_id, '_cral_evento_iscrizioni_dal', true );
        $iscrizioni_al    = get_post_meta( $evento_id, '_cral_evento_iscrizioni_al', true );
        $ora_corrente     = current_time( 'timestamp' );

        // Determina lo stato delle iscrizioni.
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

        $auth     = new \GEvent\Auth();
        $socio_id = $auth->get_current_socio();
        $nonce    = wp_create_nonce( 'cral_prenota_nonce' );

        ob_start();
        ?>
        <div class="cral-evento-wrap">

            <?php if ( has_post_thumbnail( $evento_id ) ) : ?>
                <div class="cral-evento__immagine">
                    <?php echo get_the_post_thumbnail( $evento_id, 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="cral-evento__dettagli">
                <?php if ( $data ) : ?>
                    <p class="cral-evento__data">
                        <strong>Data:</strong>
                        <?php echo esc_html( wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $data ) ) ); ?>
                    </p>
                <?php endif; ?>

                <?php if ( $luogo ) : ?>
                    <p class="cral-evento__luogo">
                        <strong>Luogo:</strong>
                        <?php echo esc_html( $luogo ); ?>
                    </p>
                <?php endif; ?>

                <?php if ( $descrizione ) : ?>
                    <div class="cral-evento__descrizione">
                        <?php echo wp_kses_post( $descrizione ); ?>
                    </div>
                <?php endif; ?>
            </div>

                <?php
            // Mostra date iscrizione e disiscrizione se impostate.
            $disiscrizione_entro = get_post_meta( $evento_id, '_cral_evento_disiscrizione_entro', true );
            ?>

            <?php if ( $iscrizioni_dal || $iscrizioni_al || $disiscrizione_entro ) : ?>
                <div class="cral-evento__date-iscrizione">

                    <?php if ( $iscrizioni_dal ) : ?>
                        <p class="cral-evento__iscrizioni-dal">
                            <strong>Iscrizioni aperte dal:</strong>
                            <?php echo esc_html( wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $iscrizioni_dal ) ) ); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ( $iscrizioni_al ) : ?>
                        <p class="cral-evento__iscrizioni-al">
                            <strong>Iscrizioni aperte fino al:</strong>
                            <?php echo esc_html( wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $iscrizioni_al ) ) ); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ( $disiscrizione_entro ) : ?>
                        <p class="cral-evento__disiscrizione-entro">
                            <strong>Disiscrizione entro il:</strong>
                            <?php echo esc_html( wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $disiscrizione_entro ) ) ); ?>
                        </p>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

            <?php if ( 'annullato' === $stato ) : ?>
                <div class="cral-msg cral-msg--error">
                    Questo evento è stato annullato.
                </div>

            <?php elseif ( 'concluso' === $stato ) : ?>
                <div class="cral-msg cral-msg--info">
                    Questo evento si è concluso.
                </div>

            <?php elseif ( $posti_residui <= 0 ) : ?>
                <div class="cral-msg cral-msg--warning">
                    Spiacenti, i posti disponibili sono esauriti.
                </div>

        <?php else : ?>
            <div class="cral-prenotazione-wrap">

                <?php if ( ! empty( $tickets ) ) : ?>
                    <h3>Tipologie biglietti</h3>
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
                <?php endif; ?>

                <?php if ( ! $iscrizioni_aperte ) : ?>
                    <div class="cral-msg cral-msg--info">
                        <?php echo esc_html( $msg_iscrizioni ); ?>
                    </div>

                <?php elseif ( ! $socio_id ) : ?>
                    <div class="cral-msg cral-msg--info">
                        <a href="<?php echo esc_url( get_permalink( get_option( 'cral_pagina_login' ) ) ); ?>">Accedi</a>
                        per prenotare i biglietti.
                    </div>

                <?php else : ?>
                    <form id="cral-prenota-form" class="cral-form">
                        <input type="hidden" name="evento_id" value="<?php echo esc_attr( $evento_id ); ?>">

                        <p class="cral-posti-residui">
                            Posti disponibili: <strong><?php echo esc_html( $posti_residui ); ?></strong>
                        </p>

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
                <?php endif; ?>

            </div>
        <?php endif; ?>

        </div>

        <script>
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
                    const qty   = parseInt( input.value ) || 0;
                    const nome  = input.dataset.nome;
                    const index = input.closest('.cral-ticket').dataset.index;
                    totale += qty;

                    for ( let i = 0; i < qty; i++ ) {
                        const div = document.createElement('div');
                        div.className = 'cral-partecipante';
                        div.innerHTML =
                            '<h4>' + nome + ' ' + (i + 1) + '</h4>' +
                            '<div class="cral-form__field">' +
                                '<label>Nome</label>' +
                                '<input type="text" name="partecipanti[' + index + '_' + i + '][nome]" required>' +
                            '</div>' +
                            '<div class="cral-form__field">' +
                                '<label>Cognome</label>' +
                                '<input type="text" name="partecipanti[' + index + '_' + i + '][cognome]" required>' +
                            '</div>' +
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

                btn.disabled      = true;
                btn.textContent   = 'Prenotazione in corso...';
                msg.style.display = 'none';

                const formData = new FormData(form);
                formData.append('action', 'cral_prenota');
                formData.append('nonce', '<?php echo esc_js( $nonce ); ?>');

                fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
                    method: 'POST',
                    body: formData,
                })
                .then(r => r.json())
                .then(data => {
                    if ( data.success ) {
                        window.location.href = data.data.redirect;
                    } else {
                        msg.style.display = 'block';
                        msg.style.color   = '#dc3232';
                        msg.textContent   = data.data.message;
                        btn.disabled      = false;
                        btn.textContent   = 'Prenota';
                    }
                })
                .catch(function() {
                    msg.style.display = 'block';
                    msg.style.color   = '#dc3232';
                    msg.textContent   = 'Errore di connessione. Riprova.';
                    btn.disabled      = false;
                    btn.textContent   = 'Prenota';
                });
            });
        });
        </script>
        <?php
        return ob_get_clean();
    }

    /**
     * Renderizza l'area soci con elenco prenotazioni.
     *
     * @return string HTML dell'area soci.
     */
    public function render_area_soci() {
        $auth     = new \GEvent\Auth();
        $socio_id = $auth->get_current_socio();

        if ( ! $socio_id ) {
            return '<p class="cral-msg cral-msg--error">Devi essere loggato per accedere all\'area soci. ' .
                   '<a href="' . esc_url( get_permalink( get_option( 'cral_pagina_login' ) ) ) . '">Accedi</a></p>';
        }

        $nome    = get_post_meta( $socio_id, '_cral_nome', true );
        $cognome = get_post_meta( $socio_id, '_cral_cognome', true );

        $prenotazioni = get_posts( array(
            'post_type'      => 'prenotazione',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'   => '_cral_pren_socio_id',
                    'value' => $socio_id,
                ),
            ),
            'orderby' => 'date',
            'order'   => 'DESC',
        ) );

        $conferma = isset( $_GET['prenotazione'] ) && 'confermata' === $_GET['prenotazione'];

        ob_start();
        ?>
        <div class="cral-area-soci">

            <h2>Benvenuto, <?php echo esc_html( $nome . ' ' . $cognome ); ?>!</h2>

            <?php if ( $conferma ) : ?>
                <div class="cral-msg cral-msg--success">
                    La tua prenotazione è stata ricevuta correttamente.
                    Riceverai una email di conferma a breve.
                </div>
            <?php endif; ?>

            <div class="cral-logout-wrap">
                <?php echo do_shortcode( '[cral_logout]' ); ?>
            </div>

            <h3>Le mie prenotazioni</h3>

            <?php if ( empty( $prenotazioni ) ) : ?>
                <p>Non hai ancora effettuato nessuna prenotazione.</p>
            <?php else : ?>
                <table class="cral-prenotazioni-table">
                    <thead>
                        <tr>
                            <th>Evento</th>
                            <th>Data evento</th>
                            <th>Biglietti</th>
                            <th>Importo</th>
                            <th>Stato</th>
                            <th>Pagamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $prenotazioni as $pren ) : ?>
                            <?php
                            $evento_id          = get_post_meta( $pren->ID, '_cral_pren_evento_id', true );
                            $evento_data        = get_post_meta( $evento_id, '_cral_evento_data', true );
                            $stato              = get_post_meta( $pren->ID, '_cral_pren_stato', true );
                            $pagamento          = get_post_meta( $pren->ID, '_cral_pren_pagamento', true );
                            $biglietti          = get_post_meta( $pren->ID, '_cral_pren_totale_biglietti', true );
                            $importo            = get_post_meta( $pren->ID, '_cral_pren_importo_totale', true );
                            $partecipanti       = carbon_get_post_meta( $pren->ID, 'cral_partecipanti' );
                            $disiscrizione_entro = get_post_meta( $evento_id, '_cral_evento_disiscrizione_entro', true );
                            $ora_corrente       = current_time( 'timestamp' );

                            // Determina se la disiscrizione è possibile.
                            $puo_disiscriversi = false;
                            $msg_disiscrizione = '';

                            if ( in_array( $stato, array( 'in_attesa', 'confermata' ), true ) ) {
                                if ( empty( $disiscrizione_entro ) ) {
                                    $puo_disiscriversi = true;
                                } elseif ( strtotime( $disiscrizione_entro ) > $ora_corrente ) {
                                    $puo_disiscriversi = true;
                                } else {
                                    $msg_disiscrizione = 'Termine per la disiscrizione superato.';
                                }
                            }

                            $stati_label = array(
                                'in_attesa'  => '<span style="color:#f0ad4e;">In attesa</span>',
                                'confermata' => '<span style="color:#46b450;">Confermata</span>',
                                'annullata'  => '<span style="color:#dc3232;">Annullata</span>',
                            );

                            $nonce_disiscrivi = wp_create_nonce( 'cral_disiscrivi_' . $pren->ID );
                            ?>
                            <tr>
                                <td><?php echo esc_html( get_the_title( $evento_id ) ); ?></td>
                                <td><?php echo esc_html( $evento_data ? wp_date( 'd/m/Y H:i', strtotime( $evento_data ) ) : '—' ); ?></td>
                                <td><?php echo esc_html( $biglietti ); ?></td>
                                <td><?php echo esc_html( $importo ? '€ ' . number_format( (float) $importo, 2, ',', '.' ) : '—' ); ?></td>
                                <td><?php echo wp_kses( $stati_label[ $stato ] ?? '—', array( 'span' => array( 'style' => array() ) ) ); ?></td>
                                <td><?php echo 'yes' === $pagamento ? '✓ Ricevuto' : 'In attesa'; ?></td>
                                <td>
                                    <?php if ( $puo_disiscriversi && ! empty( $partecipanti ) ) : ?>
                                        <button
                                            type="button"
                                            class="cral-disiscrivi-btn"
                                            data-pren-id="<?php echo esc_attr( $pren->ID ); ?>"
                                            data-nonce="<?php echo esc_attr( $nonce_disiscrivi ); ?>"
                                        >
                                            Disdici
                                        </button>

                                        <div class="cral-disiscrivi-panel" id="cral-disiscrivi-panel-<?php echo esc_attr( $pren->ID ); ?>" style="display:none;">
                                            <p><strong>Seleziona i partecipanti da rimuovere:</strong></p>
                                            <?php foreach ( $partecipanti as $i => $part ) : ?>
                                                <div class="cral-disiscrivi__partecipante">
                                                    <label>
                                                        <input
                                                            type="checkbox"
                                                            class="cral-disiscrivi__checkbox"
                                                            data-index="<?php echo esc_attr( $i ); ?>"
                                                            data-prezzo="<?php echo esc_attr( $part['partecipante_prezzo'] ); ?>"
                                                            value="<?php echo esc_attr( $i ); ?>"
                                                        >
                                                        <?php echo esc_html( $part['partecipante_nome'] . ' ' . $part['partecipante_cognome'] ); ?>
                                                        — <?php echo esc_html( $part['partecipante_tipologia'] ); ?>
                                                        (€ <?php echo esc_html( number_format( (float) $part['partecipante_prezzo'], 2, ',', '.' ) ); ?>)
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>

                                            <div class="cral-disiscrivi__importo">
                                                Importo da stornare: <strong>€ <span class="cral-disiscrivi__importo-valore">0,00</span></strong>
                                            </div>

                                            <div class="cral-disiscrivi__azioni">
                                                <button
                                                    type="button"
                                                    class="cral-disiscrivi-conferma-btn cral-btn cral-btn--primary"
                                                    data-pren-id="<?php echo esc_attr( $pren->ID ); ?>"
                                                    data-nonce="<?php echo esc_attr( $nonce_disiscrivi ); ?>"
                                                    disabled
                                                >
                                                    Conferma disiscrizione
                                                </button>
                                                <button
                                                    type="button"
                                                    class="cral-disiscrivi-annulla-btn"
                                                    data-pren-id="<?php echo esc_attr( $pren->ID ); ?>"
                                                >
                                                    Annulla
                                                </button>
                                            </div>

                                            <div class="cral-disiscrivi__msg" id="cral-disiscrivi-msg-<?php echo esc_attr( $pren->ID ); ?>" style="display:none;"></div>
                                        </div>

                                    <?php elseif ( $msg_disiscrizione ) : ?>
                                        <span class="cral-disiscrivi__termine-superato">
                                            <?php echo esc_html( $msg_disiscrizione ); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <script>
            document.addEventListener('DOMContentLoaded', function() {

                // Apre il pannello disiscrizione.
                document.querySelectorAll('.cral-disiscrivi-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const prenId = btn.dataset.prenId;
                        const panel  = document.getElementById('cral-disiscrivi-panel-' + prenId);
                        if ( panel ) {
                            panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
                        }
                    });
                });

                // Chiude il pannello disiscrizione.
                document.querySelectorAll('.cral-disiscrivi-annulla-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const prenId = btn.dataset.prenId;
                        const panel  = document.getElementById('cral-disiscrivi-panel-' + prenId);
                        if ( panel ) {
                            panel.style.display = 'none';
                        }
                    });
                });

                // Aggiorna l'importo da stornare al cambio delle checkbox.
                document.querySelectorAll('.cral-disiscrivi-panel').forEach(function(panel) {
                    const checkboxes  = panel.querySelectorAll('.cral-disiscrivi__checkbox');
                    const importoSpan = panel.querySelector('.cral-disiscrivi__importo-valore');
                    const confermaBtn = panel.querySelector('.cral-disiscrivi-conferma-btn');

                    checkboxes.forEach(function(cb) {
                        cb.addEventListener('change', function() {
                            let totale = 0;
                            let checked = 0;
                            checkboxes.forEach(function(c) {
                                if ( c.checked ) {
                                    totale += parseFloat( c.dataset.prezzo ) || 0;
                                    checked++;
                                }
                            });
                            importoSpan.textContent = totale.toFixed(2).replace('.', ',');
                            confermaBtn.disabled = checked === 0;
                        });
                    });
                });

                // Gestisce la conferma disiscrizione.
                document.querySelectorAll('.cral-disiscrivi-conferma-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const prenId    = btn.dataset.prenId;
                        const nonce     = btn.dataset.nonce;
                        const panel     = document.getElementById('cral-disiscrivi-panel-' + prenId);
                        const msg       = document.getElementById('cral-disiscrivi-msg-' + prenId);
                        const checkboxes = panel.querySelectorAll('.cral-disiscrivi__checkbox:checked');

                        if ( checkboxes.length === 0 ) return;

                        const indici = Array.from(checkboxes).map(c => c.value);

                        btn.disabled    = true;
                        btn.textContent = 'Elaborazione...';

                        fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: new URLSearchParams({
                                action:       'cral_disiscrivi',
                                nonce:        nonce,
                                prenotazione_id: prenId,
                                indici:       JSON.stringify(indici),
                            })
                        })
                        .then(r => r.json())
                        .then(data => {
                            msg.style.display = 'block';
                            if ( data.success ) {
                                msg.style.color = '#46b450';
                                msg.textContent = data.data.message;
                                setTimeout(function() {
                                    window.location.reload();
                                }, 2000);
                            } else {
                                msg.style.color   = '#dc3232';
                                msg.textContent   = data.data.message;
                                btn.disabled      = false;
                                btn.textContent   = 'Conferma disiscrizione';
                            }
                        })
                        .catch(function() {
                            msg.style.display = 'block';
                            msg.style.color   = '#dc3232';
                            msg.textContent   = 'Errore di connessione. Riprova.';
                            btn.disabled      = false;
                            btn.textContent   = 'Conferma disiscrizione';
                        });
                    });
                });

            });
            </script>

        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Gestisce la richiesta AJAX di prenotazione.
     */
    public function handle_prenota() {
        $nonce = isset( $_POST['nonce'] )
            ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) )
            : '';

        if ( ! wp_verify_nonce( $nonce, 'cral_prenota_nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Richiesta non valida.' ) );
        }

        $auth     = new \GEvent\Auth();
        $socio_id = $auth->get_current_socio();

        if ( ! $socio_id ) {
            wp_send_json_error( array( 'message' => 'Devi essere loggato per prenotare.' ) );
        }

        $evento_id = isset( $_POST['evento_id'] )
            ? absint( $_POST['evento_id'] )
            : 0;

        if ( ! $evento_id ) {
            wp_send_json_error( array( 'message' => 'Evento non valido.' ) );
        }

        $tickets = isset( $_POST['tickets'] ) && is_array( $_POST['tickets'] )
            ? $_POST['tickets'] // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
            : array();

        $partecipanti = isset( $_POST['partecipanti'] ) && is_array( $_POST['partecipanti'] )
            ? $_POST['partecipanti'] // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
            : array();

        if ( empty( $tickets ) || empty( $partecipanti ) ) {
            wp_send_json_error( array( 'message' => 'Seleziona almeno un biglietto.' ) );
        }

        $tickets_evento   = carbon_get_post_meta( $evento_id, 'cral_tickets' );
        $totale_biglietti = 0;
        $importo_totale   = 0.0;

        foreach ( $tickets as $index => $ticket ) {
            $qty = absint( $ticket['quantita'] ?? 0 );
            if ( $qty === 0 ) continue;

            $ticket_evento = $tickets_evento[ $index ] ?? null;
            if ( ! $ticket_evento ) continue;

            $max = absint( $ticket_evento['ticket_max_per_socio'] );
            if ( $qty > $max ) {
                wp_send_json_error( array(
                    'message' => 'Hai superato il limite massimo per la tipologia "' . esc_html( $ticket_evento['ticket_nome'] ) . '".',
                ) );
            }

            $totale_biglietti += $qty;
            $importo_totale   += $qty * (float) $ticket_evento['ticket_prezzo'];
        }

        if ( $totale_biglietti === 0 ) {
            wp_send_json_error( array( 'message' => 'Seleziona almeno un biglietto.' ) );
        }

        global $wpdb;

        $updated = $wpdb->query(
            $wpdb->prepare(
                "UPDATE {$wpdb->postmeta}
                 SET meta_value = meta_value - %d
                 WHERE post_id = %d
                 AND meta_key = '_cral_evento_posti_residui'
                 AND CAST(meta_value AS UNSIGNED) >= %d",
                $totale_biglietti,
                $evento_id,
                $totale_biglietti
            )
        );

        if ( ! $updated ) {
            wp_send_json_error( array( 'message' => 'Spiacenti, i posti disponibili sono esauriti.' ) );
        }

        $partecipanti_clean = array();
        foreach ( $partecipanti as $part ) {
            $partecipanti_clean[] = array(
                'partecipante_nome'      => sanitize_text_field( $part['nome'] ?? '' ),
                'partecipante_cognome'   => sanitize_text_field( $part['cognome'] ?? '' ),
                'partecipante_tipologia' => sanitize_text_field( $part['tipologia'] ?? '' ),
                'partecipante_prezzo'    => sanitize_text_field( $part['prezzo'] ?? '' ),
            );
        }

        $socio_nome    = get_post_meta( $socio_id, '_cral_nome', true );
        $socio_cognome = get_post_meta( $socio_id, '_cral_cognome', true );
        $evento_titolo = get_the_title( $evento_id );

        $post_id = wp_insert_post( array(
            'post_type'   => 'prenotazione',
            'post_title'  => $socio_cognome . ' ' . $socio_nome . ' — ' . $evento_titolo,
            'post_status' => 'publish',
        ) );

        if ( is_wp_error( $post_id ) ) {
            $wpdb->query(
                $wpdb->prepare(
                    "UPDATE {$wpdb->postmeta}
                     SET meta_value = meta_value + %d
                     WHERE post_id = %d
                     AND meta_key = '_cral_evento_posti_residui'",
                    $totale_biglietti,
                    $evento_id
                )
            );
            wp_send_json_error( array( 'message' => 'Errore durante la prenotazione. Riprova.' ) );
        }

        update_post_meta( $post_id, '_cral_pren_socio_id', $socio_id );
        update_post_meta( $post_id, '_cral_pren_evento_id', $evento_id );
        update_post_meta( $post_id, '_cral_pren_data', current_time( 'mysql' ) );
        update_post_meta( $post_id, '_cral_pren_stato', 'in_attesa' );
        update_post_meta( $post_id, '_cral_pren_totale_biglietti', $totale_biglietti );
        update_post_meta( $post_id, '_cral_pren_importo_totale', $importo_totale );

        carbon_set_post_meta( $post_id, 'cral_partecipanti', $partecipanti_clean );

        $mailer = new \GEvent\Mailer();
        $mailer->send_conferma_socio( $post_id, $socio_id, $evento_id );
        $mailer->send_notifica_segreteria( $post_id, $socio_id, $evento_id );

        $redirect = add_query_arg(
            array( 'prenotazione' => 'confermata' ),
            get_permalink( get_option( 'cral_pagina_area_soci' ) )
        );

        wp_send_json_success( array( 'redirect' => $redirect ) );
    }

    /**
     * Gestisce la disiscrizione di un socio da una prenotazione.
     */
    public function handle_disiscrivi() {
        // Verifica nonce e JWT.
        $nonce = isset( $_POST['nonce'] )
            ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) )
            : '';

        $prenotazione_id = isset( $_POST['prenotazione_id'] )
            ? absint( $_POST['prenotazione_id'] )
            : 0;

        if ( ! wp_verify_nonce( $nonce, 'cral_disiscrivi_' . $prenotazione_id ) ) {
            wp_send_json_error( array( 'message' => 'Richiesta non valida.' ) );
        }

        $auth     = new \GEvent\Auth();
        $socio_id = $auth->get_current_socio();

        if ( ! $socio_id ) {
            wp_send_json_error( array( 'message' => 'Devi essere loggato.' ) );
        }

        if ( ! $prenotazione_id ) {
            wp_send_json_error( array( 'message' => 'Prenotazione non valida.' ) );
        }

        // Verifica che la prenotazione appartenga al socio loggato.
        $pren_socio_id = get_post_meta( $prenotazione_id, '_cral_pren_socio_id', true );
        if ( (int) $pren_socio_id !== $socio_id ) {
            wp_send_json_error( array( 'message' => 'Non sei autorizzato.' ) );
        }

        // Verifica che la disiscrizione sia ancora possibile.
        $evento_id           = get_post_meta( $prenotazione_id, '_cral_pren_evento_id', true );
        $disiscrizione_entro = get_post_meta( $evento_id, '_cral_evento_disiscrizione_entro', true );

        if ( $disiscrizione_entro && strtotime( $disiscrizione_entro ) < current_time( 'timestamp' ) ) {
            wp_send_json_error( array( 'message' => 'Termine per la disiscrizione superato.' ) );
        }

        // Recupera gli indici dei partecipanti da rimuovere.
        $indici_raw = isset( $_POST['indici'] )
            ? sanitize_text_field( wp_unslash( $_POST['indici'] ) )
            : '[]';

        $indici = json_decode( $indici_raw, true );

        if ( empty( $indici ) || ! is_array( $indici ) ) {
            wp_send_json_error( array( 'message' => 'Seleziona almeno un partecipante.' ) );
        }

        // Recupera i partecipanti attuali.
        $partecipanti = carbon_get_post_meta( $prenotazione_id, 'cral_partecipanti' );

        if ( empty( $partecipanti ) ) {
            wp_send_json_error( array( 'message' => 'Nessun partecipante trovato.' ) );
        }

        // Calcola biglietti da liberare e importo da stornare.
        $biglietti_rimossi = 0;
        $importo_stornato  = 0.0;
        $partecipanti_rimossi = array();

        foreach ( $indici as $indice ) {
            $i = (int) $indice;
            if ( isset( $partecipanti[ $i ] ) ) {
                $importo_stornato    += (float) $partecipanti[ $i ]['partecipante_prezzo'];
                $partecipanti_rimossi[] = $partecipanti[ $i ];
                $biglietti_rimossi++;
            }
        }

        if ( $biglietti_rimossi === 0 ) {
            wp_send_json_error( array( 'message' => 'Nessun partecipante valido selezionato.' ) );
        }

        // Costruisce la lista aggiornata dei partecipanti.
        $partecipanti_rimasti = array();
        foreach ( $partecipanti as $i => $part ) {
            if ( ! in_array( (string) $i, array_map( 'strval', $indici ), true ) ) {
                $partecipanti_rimasti[] = $part;
            }
        }

        // Ripristina i posti residui con query atomica.
        global $wpdb;
        $wpdb->query(
            $wpdb->prepare(
                "UPDATE {$wpdb->postmeta}
                SET meta_value = meta_value + %d
                WHERE post_id = %d
                AND meta_key = '_cral_evento_posti_residui'",
                $biglietti_rimossi,
                $evento_id
            )
        );

        $disiscrizione_totale = empty( $partecipanti_rimasti );

        if ( $disiscrizione_totale ) {
            // Elimina completamente la prenotazione.
            wp_delete_post( $prenotazione_id, true );
        } else {
            // Aggiorna la prenotazione con i partecipanti rimasti.
            $totale_biglietti_nuovo = (int) get_post_meta( $prenotazione_id, '_cral_pren_totale_biglietti', true ) - $biglietti_rimossi;
            $importo_totale_nuovo   = (float) get_post_meta( $prenotazione_id, '_cral_pren_importo_totale', true ) - $importo_stornato;

            update_post_meta( $prenotazione_id, '_cral_pren_totale_biglietti', $totale_biglietti_nuovo );
            update_post_meta( $prenotazione_id, '_cral_pren_importo_totale', $importo_totale_nuovo );
            carbon_set_post_meta( $prenotazione_id, 'cral_partecipanti', $partecipanti_rimasti );
        }

        // Prepara i dati per le email.
        $dati_email = array(
            'evento_titolo'       => get_the_title( $evento_id ),
            'evento_data'         => get_post_meta( $evento_id, '_cral_evento_data', true ),
            'evento_luogo'        => get_post_meta( $evento_id, '_cral_evento_luogo', true ),
            'socio_nome'          => get_post_meta( $socio_id, '_cral_nome', true ),
            'socio_cognome'       => get_post_meta( $socio_id, '_cral_cognome', true ),
            'socio_email'         => get_post_meta( $socio_id, '_cral_email', true ),
            'socio_id_matricola'  => get_post_meta( $socio_id, '_cral_socio_id', true ),
            'partecipanti_rimossi' => $partecipanti_rimossi,
            'biglietti_rimossi'   => $biglietti_rimossi,
            'importo_stornato'    => $importo_stornato,
            'disiscrizione_totale' => $disiscrizione_totale,
            'prenotazione_id'     => $prenotazione_id,
        );

        // Invia email al socio.
        $this->send_email_disiscrizione_socio( $dati_email );

        // Invia email alla segreteria.
        $this->send_email_disiscrizione_segreteria( $dati_email );

        wp_send_json_success( array(
            'message' => $disiscrizione_totale
                ? 'Prenotazione annullata correttamente.'
                : 'Partecipanti rimossi correttamente.',
        ) );
    }

    /**
     * Invia email di conferma disiscrizione al socio.
     *
     * @param array $dati Dati della disiscrizione.
     */
    private function send_email_disiscrizione_socio( $dati ) {
        $email   = $dati['socio_email'];
        $subject = 'Disiscrizione confermata — ' . $dati['evento_titolo'];

        ob_start();
        $template = plugin_dir_path( dirname( __FILE__ ) ) . 'templates/email-disiscrizione-socio.php';
        if ( file_exists( $template ) ) {
            include $template;
        }
        $body = ob_get_clean();

        wp_mail( $email, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
    }

    /**
     * Invia email di notifica disiscrizione alla segreteria.
     *
     * @param array $dati Dati della disiscrizione.
     */
    private function send_email_disiscrizione_segreteria( $dati ) {
        $email   = get_option( 'cral_email_segreteria', get_option( 'admin_email' ) );
        $subject = 'Disiscrizione evento — ' . $dati['evento_titolo'];

        ob_start();
        $template = plugin_dir_path( dirname( __FILE__ ) ) . 'templates/email-disiscrizione-segreteria.php';
        if ( file_exists( $template ) ) {
            include $template;
        }
        $body = ob_get_clean();

        wp_mail( $email, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
    }
}