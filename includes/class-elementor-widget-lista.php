<?php
/**
 * Widget Elementor lista eventi con paginazione AJAX.
 * G-Event FD — Lista eventi
 *
 * @package GEvent
 */

namespace GEvent;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Classe per il widget Elementor Lista Eventi.
 */
class Elementor_Widget_Lista extends Widget_Base {

    public function get_name() {
        return 'g_event_lista';
    }

    public function get_title() {
        return 'G-Event FD — Lista eventi';
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return array( 'general' );
    }

    public function get_keywords() {
        return array( 'eventi', 'lista', 'cral', 'g-event' );
    }

    protected function register_controls() {

        // SEZIONE — Filtri.
        $this->start_controls_section(
            'section_filtri',
            array(
                'label' => 'Filtri',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $categorie = array( '0' => 'Tutte le categorie' );
        $termini   = get_terms( array(
            'taxonomy'   => 'categoria_evento',
            'hide_empty' => false,
        ) );
        if ( ! is_wp_error( $termini ) && ! empty( $termini ) ) {
            foreach ( $termini as $termine ) {
                $categorie[ $termine->term_id ] = $termine->name;
            }
        }

        $this->add_control(
            'categoria_id',
            array(
                'label'   => 'Categoria',
                'type'    => Controls_Manager::SELECT,
                'options' => $categorie,
                'default' => '0',
            )
        );

        $this->add_control(
            'stati',
            array(
                'label'    => 'Stati da mostrare',
                'type'     => Controls_Manager::SELECT2,
                'multiple' => true,
                'options'  => array(
                    'publish'   => 'Pubblicato',
                    'concluso'  => 'Concluso',
                    'annullato' => 'Annullato',
                    'draft'     => 'Bozza',
                ),
                'default'  => array( 'publish' ),
            )
        );

        $this->add_control(
            'per_pagina',
            array(
                'label'   => 'Elementi per pagina',
                'type'    => Controls_Manager::NUMBER,
                'default' => 10,
                'min'     => 1,
                'max'     => 50,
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
                'label'        => 'Immagine',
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
            'mostra_data',
            array(
                'label'        => 'Data',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'mostra_ora',
            array(
                'label'        => 'Mostra orario nella data',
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
                'label'        => 'Posti disponibili / Sold out',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'mostra_link',
            array(
                'label'        => 'Pulsante Scopri di più',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'Sì',
                'label_off'    => 'No',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->end_controls_section();

        // SEZIONE — Etichette.
        $this->start_controls_section(
            'section_etichette',
            array(
                'label' => 'Etichette',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'testo_link',
            array(
                'label'   => 'Testo pulsante',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Scopri di più',
            )
        );

        $this->add_control(
            'testo_sold_out',
            array(
                'label'   => 'Testo posti esauriti',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Sold out',
            )
        );

        $this->add_control(
            'testo_nessun_evento',
            array(
                'label'   => 'Testo nessun evento',
                'type'    => Controls_Manager::TEXT,
                'default' => 'Nessun evento disponibile.',
            )
        );

        $this->end_controls_section();
    }

    /**
     * Esegue la query degli eventi con ordinamento prioritario.
     * Prima gli eventi con iscrizioni aperte, poi gli altri.
     * Entrambi i gruppi ordinati per data evento crescente.
     *
     * @param array $settings Impostazioni del widget.
     * @param int   $pagina   Numero di pagina corrente.
     * @param bool  $count    Se true restituisce solo il conteggio totale.
     * @return array|int
     */
    public static function query_eventi( $settings, $pagina = 1, $count = false ) {
        $per_pagina = absint( $settings['per_pagina'] ?? 10 );
        $categoria  = absint( $settings['categoria_id'] ?? 0 );
        $stati_raw  = $settings['stati'] ?? array( 'publish' );
        $ora        = current_time( 'timestamp' );

        // Normalizza gli stati.
        $stati_wp     = array();
        $stati_cf     = array();
        $stati_cf_map = array( 'concluso' => 'concluso', 'annullato' => 'annullato' );

        foreach ( (array) $stati_raw as $stato ) {
            if ( isset( $stati_cf_map[ $stato ] ) ) {
                $stati_cf[] = $stato;
            } else {
                $stati_wp[] = $stato;
            }
        }

        if ( empty( $stati_wp ) ) {
            $stati_wp = array( 'publish' );
        }

        $args_base = array(
            'post_type'      => 'evento',
            'post_status'    => $stati_wp,
            'posts_per_page' => -1,
            'meta_key'       => '_cral_evento_data',
            'orderby'        => 'meta_value',
            'order'          => 'ASC',
            'fields'         => 'ids',
        );

        if ( $categoria ) {
            $args_base['tax_query'] = array( array(
                'taxonomy' => 'categoria_evento',
                'field'    => 'term_id',
                'terms'    => $categoria,
            ) );
        }

        $tutti_ids = get_posts( $args_base );

        if ( empty( $tutti_ids ) ) {
            return $count ? 0 : array();
        }

        // Filtra per stati Carbon Fields.
        if ( ! empty( $stati_cf ) ) {
            $tutti_ids = array_filter( $tutti_ids, function( $id ) use ( $stati_cf, $stati_wp ) {
                $stato_cf = get_post_meta( $id, '_cral_evento_stato', true );
                if ( $stato_cf && in_array( $stato_cf, $stati_cf, true ) ) {
                    return true;
                }
                if ( in_array( 'draft', $stati_wp, true ) ) {
                    return true;
                }
                if ( in_array( 'publish', $stati_wp, true ) ) {
                    return ! $stato_cf || $stato_cf === 'pubblicato';
                }
                return false;
            } );
        } elseif ( in_array( 'publish', $stati_wp, true ) ) {
            $tutti_ids = array_filter( $tutti_ids, function( $id ) {
                $stato_cf = get_post_meta( $id, '_cral_evento_stato', true );
                return ! $stato_cf || $stato_cf === 'pubblicato';
            } );
        }

        $tutti_ids = array_values( $tutti_ids );

        if ( $count ) {
            return count( $tutti_ids );
        }

        // Separa eventi con iscrizioni aperte dagli altri.
        $con_iscrizioni   = array();
        $senza_iscrizioni = array();

        foreach ( $tutti_ids as $id ) {
            $iscr_dal = get_post_meta( $id, '_cral_evento_iscrizioni_dal', true );
            $iscr_al  = get_post_meta( $id, '_cral_evento_iscrizioni_al', true );

            $aperte = true;
            if ( $iscr_dal && strtotime( $iscr_dal ) > $ora ) {
                $aperte = false;
            }
            if ( $iscr_al && strtotime( $iscr_al ) < $ora ) {
                $aperte = false;
            }

            if ( $aperte ) {
                $con_iscrizioni[] = $id;
            } else {
                $senza_iscrizioni[] = $id;
            }
        }

        $ordinati = array_merge( $con_iscrizioni, $senza_iscrizioni );

        $offset = ( $pagina - 1 ) * $per_pagina;
        return array_slice( $ordinati, $offset, $per_pagina );
    }

    /**
     * Renderizza la lista degli eventi.
     *
     * @param array $ids      Array di post ID da mostrare.
     * @param array $settings Impostazioni del widget.
     * @return string HTML della lista.
     */
    public static function render_lista( $ids, $settings ) {
        $mostra_immagine    = 'yes' === ( $settings['mostra_immagine'] ?? 'yes' );
        $mostra_categoria   = 'yes' === ( $settings['mostra_categoria'] ?? 'no' );
        $mostra_data        = 'yes' === ( $settings['mostra_data'] ?? 'yes' );
        $mostra_ora         = 'yes' === ( $settings['mostra_ora'] ?? 'yes' );
        $mostra_luogo       = 'yes' === ( $settings['mostra_luogo'] ?? 'yes' );
        $mostra_descrizione = 'yes' === ( $settings['mostra_descrizione'] ?? 'yes' );
        $mostra_posti       = 'yes' === ( $settings['mostra_posti'] ?? 'yes' );
        $mostra_link        = 'yes' === ( $settings['mostra_link'] ?? 'yes' );

        $testo_link     = ! empty( $settings['testo_link'] ) ? $settings['testo_link'] : 'Scopri di più';
        $testo_sold_out = ! empty( $settings['testo_sold_out'] ) ? $settings['testo_sold_out'] : 'Sold out';
        $testo_nessun   = ! empty( $settings['testo_nessun_evento'] ) ? $settings['testo_nessun_evento'] : 'Nessun evento disponibile.';
        $formato_data   = $mostra_ora ? 'd/m/Y \a\l\l\e H:i' : 'd/m/Y';

        if ( empty( $ids ) ) {
            return '<p class="cral-lista-eventi__nessun-evento">' . esc_html( $testo_nessun ) . '</p>';
        }

        ob_start();
        ?>
        <div class="cral-lista-eventi">
            <?php foreach ( $ids as $id ) :
                $data          = get_post_meta( $id, '_cral_evento_data', true );
                $luogo         = get_post_meta( $id, '_cral_evento_luogo', true );
                $descrizione   = get_post_meta( $id, '_cral_evento_descrizione', true );
                $posti_residui = (int) get_post_meta( $id, '_cral_evento_posti_residui', true );
                $termini       = get_the_terms( $id, 'categoria_evento' );
                $permalink     = get_permalink( $id );
            ?>
                <div class="cral-lista-eventi__item">

                    <?php if ( $mostra_immagine && has_post_thumbnail( $id ) ) : ?>
                        <div class="cral-lista-eventi__immagine">
                            <a href="<?php echo esc_url( $permalink ); ?>">
                                <?php echo get_the_post_thumbnail( $id, 'medium' ); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="cral-lista-eventi__corpo">

                        <?php if ( $mostra_categoria && ! empty( $termini ) && ! is_wp_error( $termini ) ) : ?>
                            <div class="cral-lista-eventi__categoria">
                                <?php foreach ( $termini as $termine ) : ?>
                                    <span><?php echo esc_html( $termine->name ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <h3 class="cral-lista-eventi__titolo">
                            <a href="<?php echo esc_url( $permalink ); ?>">
                                <?php echo esc_html( get_the_title( $id ) ); ?>
                            </a>
                        </h3>

                        <?php if ( $mostra_data && $data ) : ?>
                            <p class="cral-lista-eventi__data">
                                <?php echo esc_html( wp_date( $formato_data, strtotime( $data ) ) ); ?>
                            </p>
                        <?php endif; ?>

                        <?php if ( $mostra_luogo && $luogo ) : ?>
                            <p class="cral-lista-eventi__luogo">
                                <?php echo esc_html( $luogo ); ?>
                            </p>
                        <?php endif; ?>

                        <?php if ( $mostra_descrizione && $descrizione ) : ?>
                            <div class="cral-lista-eventi__descrizione">
                                <?php echo wp_kses_post( $descrizione ); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $mostra_posti ) : ?>
                            <p class="cral-lista-eventi__posti<?php echo $posti_residui <= 0 ? ' cral-lista-eventi__posti--esauriti' : ''; ?>">
                                <?php if ( $posti_residui <= 0 ) : ?>
                                    <?php echo esc_html( $testo_sold_out ); ?>
                                <?php else : ?>
                                    <?php echo esc_html( $posti_residui ); ?> posti disponibili
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>

                        <?php if ( $mostra_link ) : ?>
                            <a href="<?php echo esc_url( $permalink ); ?>" class="cral-lista-eventi__link">
                                <?php echo esc_html( $testo_link ); ?>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Renderizza il widget nel frontend.
     */
    protected function render() {
        $settings   = $this->get_settings_for_display();
        $pagina     = 1;
        $per_pagina = absint( $settings['per_pagina'] ?? 10 );

        $ids           = self::query_eventi( $settings, $pagina );
        $totale        = self::query_eventi( $settings, $pagina, true );
        $totale_pagine = $totale > 0 ? ceil( $totale / $per_pagina ) : 1;

        $settings_json = esc_attr( wp_json_encode( $settings ) );
        $widget_id     = 'cral-lista-' . uniqid();
        ?>
        <div class="cral-lista-eventi-wrap"
             id="<?php echo esc_attr( $widget_id ); ?>"
             data-settings="<?php echo $settings_json; ?>"
             data-per-pagina="<?php echo esc_attr( $per_pagina ); ?>"
             data-totale-pagine="<?php echo esc_attr( $totale_pagine ); ?>"
             data-pagina-corrente="1">

            <div class="cral-lista-eventi-content">
                <?php echo self::render_lista( $ids, $settings ); ?>
            </div>

            <?php if ( $totale_pagine > 1 ) : ?>
                <div class="cral-lista-eventi__paginazione">
                    <?php for ( $i = 1; $i <= $totale_pagine; $i++ ) : ?>
                        <button
                            type="button"
                            class="cral-lista-eventi__pagina<?php echo $i === 1 ? ' cral-lista-eventi__pagina--attiva' : ''; ?>"
                            data-pagina="<?php echo esc_attr( $i ); ?>"
                        >
                            <?php echo esc_html( $i ); ?>
                        </button>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

        </div>

        <script>
        (function() {
            document.addEventListener('DOMContentLoaded', function() {
                const wrap = document.getElementById('<?php echo esc_js( $widget_id ); ?>');
                if ( ! wrap ) return;

                const paginazione = wrap.querySelector('.cral-lista-eventi__paginazione');
                if ( ! paginazione ) return;

                paginazione.addEventListener('click', function(e) {
                    const btn = e.target.closest('.cral-lista-eventi__pagina');
                    if ( ! btn ) return;

                    const pagina   = parseInt( btn.dataset.pagina );
                    const settings = wrap.dataset.settings;
                    const content  = wrap.querySelector('.cral-lista-eventi-content');

                    paginazione.querySelectorAll('.cral-lista-eventi__pagina').forEach(function(b) {
                        b.classList.remove('cral-lista-eventi__pagina--attiva');
                    });
                    btn.classList.add('cral-lista-eventi__pagina--attiva');

                    content.style.opacity = '0.5';

                    fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({
                            action:   'cral_lista_eventi_page',
                            nonce:    '<?php echo esc_js( wp_create_nonce( 'cral_lista_eventi' ) ); ?>',
                            pagina:   pagina,
                            settings: settings,
                        })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if ( data.success ) {
                            content.innerHTML = data.data.html;
                        }
                        content.style.opacity = '1';
                        wrap.dataset.paginaCorrente = pagina;
                    })
                    .catch(function() {
                        content.style.opacity = '1';
                    });
                });
            });
        })();
        </script>
        <?php
    }
}