<?php
/**
 * Widget Elementor card eventi.
 * G-Event FD — Card eventi
 *
 * @package GEvent
 */

namespace GEvent;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Classe per il widget Elementor Card Eventi.
 */
class Elementor_Widget_Card extends Widget_Base {

    public function get_name() {
        return 'g_event_card';
    }

    public function get_title() {
        return 'G-Event FD — Card eventi';
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return array( 'general' );
    }

    public function get_keywords() {
        return array( 'eventi', 'card', 'griglia', 'cral', 'g-event' );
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
            'colonne_desktop',
            array(
                'label'   => 'Colonne desktop',
                'type'    => Controls_Manager::SELECT,
                'options' => array(
                    '1' => '1 colonna',
                    '2' => '2 colonne',
                    '3' => '3 colonne',
                    '4' => '4 colonne',
                ),
                'default' => '4',
            )
        );

        $this->add_control(
            'colonne_tablet',
            array(
                'label'   => 'Colonne tablet',
                'type'    => Controls_Manager::SELECT,
                'options' => array(
                    '1' => '1 colonna',
                    '2' => '2 colonne',
                    '3' => '3 colonne',
                ),
                'default' => '2',
            )
        );

        $this->add_control(
            'colonne_mobile',
            array(
                'label'   => 'Colonne mobile',
                'type'    => Controls_Manager::SELECT,
                'options' => array(
                    '1' => '1 colonna',
                    '2' => '2 colonne',
                ),
                'default' => '1',
            )
        );

        $this->add_control(
            'righe',
            array(
                'label'   => 'Numero di righe',
                'type'    => Controls_Manager::NUMBER,
                'default' => 1,
                'min'     => 1,
                'max'     => 10,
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
     * Renderizza il widget nel frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $colonne_desktop = absint( $settings['colonne_desktop'] ?? 4 );
        $colonne_tablet  = absint( $settings['colonne_tablet'] ?? 2 );
        $colonne_mobile  = absint( $settings['colonne_mobile'] ?? 1 );
        $righe           = absint( $settings['righe'] ?? 1 );
        $limite          = $colonne_desktop * $righe;
        $categoria       = absint( $settings['categoria_id'] ?? 0 );
        $stati_raw       = $settings['stati'] ?? array( 'publish' );
        $ora             = current_time( 'timestamp' );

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

        $args = array(
            'post_type'      => 'evento',
            'post_status'    => $stati_wp,
            'posts_per_page' => $limite * 3, // prendi più eventi per avere margine dopo i filtri
            'meta_key'       => '_cral_evento_data',
            'orderby'        => 'meta_value',
            'order'          => 'ASC',
            'fields'         => 'ids',
        );

        if ( $categoria ) {
            $args['tax_query'] = array( array(
                'taxonomy' => 'categoria_evento',
                'field'    => 'term_id',
                'terms'    => $categoria,
            ) );
        }

        $tutti_ids = get_posts( $args );

        // Filtra per stati Carbon Fields.
        if ( ! empty( $stati_cf ) ) {
            $tutti_ids = array_filter( $tutti_ids, function( $id ) use ( $stati_cf, $stati_wp ) {
                $stato_cf = get_post_meta( $id, '_cral_evento_stato', true );
                if ( $stato_cf && in_array( $stato_cf, $stati_cf, true ) ) {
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

        $ids = array_slice(
            array_merge( $con_iscrizioni, $senza_iscrizioni ),
            0,
            $limite
        );

        // Impostazioni campi.
        $mostra_immagine    = 'yes' === ( $settings['mostra_immagine'] ?? 'yes' );
        $mostra_categoria   = 'yes' === ( $settings['mostra_categoria'] ?? 'no' );
        $mostra_data        = 'yes' === ( $settings['mostra_data'] ?? 'yes' );
        $mostra_ora         = 'yes' === ( $settings['mostra_ora'] ?? 'yes' );
        $mostra_luogo       = 'yes' === ( $settings['mostra_luogo'] ?? 'no' );
        $mostra_descrizione = 'yes' === ( $settings['mostra_descrizione'] ?? 'yes' );
        $mostra_posti       = 'yes' === ( $settings['mostra_posti'] ?? 'yes' );
        $mostra_link        = 'yes' === ( $settings['mostra_link'] ?? 'yes' );

        $testo_link     = ! empty( $settings['testo_link'] ) ? $settings['testo_link'] : 'Scopri di più';
        $testo_sold_out = ! empty( $settings['testo_sold_out'] ) ? $settings['testo_sold_out'] : 'Sold out';
        $testo_nessun   = ! empty( $settings['testo_nessun_evento'] ) ? $settings['testo_nessun_evento'] : 'Nessun evento disponibile.';
        $formato_data   = $mostra_ora ? 'd/m/Y \a\l\l\e H:i' : 'd/m/Y';

        // ID univoco per i CSS responsivi inline.
        $widget_id = 'cral-card-' . uniqid();
        ?>

        <style>
            #<?php echo esc_attr( $widget_id ); ?> .cral-card-eventi {
                grid-template-columns: repeat(<?php echo esc_attr( $colonne_desktop ); ?>, 1fr);
            }
            @media ( max-width: 1024px ) {
                #<?php echo esc_attr( $widget_id ); ?> .cral-card-eventi {
                    grid-template-columns: repeat(<?php echo esc_attr( $colonne_tablet ); ?>, 1fr);
                }
            }
            @media ( max-width: 768px ) {
                #<?php echo esc_attr( $widget_id ); ?> .cral-card-eventi {
                    grid-template-columns: repeat(<?php echo esc_attr( $colonne_mobile ); ?>, 1fr);
                }
            }
        </style>

        <div id="<?php echo esc_attr( $widget_id ); ?>">

            <?php if ( empty( $ids ) ) : ?>
                <p class="cral-card-eventi__nessun-evento">
                    <?php echo esc_html( $testo_nessun ); ?>
                </p>

            <?php else : ?>
                <div class="cral-card-eventi">
                    <?php foreach ( $ids as $id ) :
                        $data          = get_post_meta( $id, '_cral_evento_data', true );
                        $luogo         = get_post_meta( $id, '_cral_evento_luogo', true );
                        $descrizione   = get_post_meta( $id, '_cral_evento_descrizione', true );
                        $posti_residui = (int) get_post_meta( $id, '_cral_evento_posti_residui', true );
                        $termini       = get_the_terms( $id, 'categoria_evento' );
                        $permalink     = get_permalink( $id );
                    ?>
                        <div class="cral-card">

                            <?php if ( $mostra_immagine && has_post_thumbnail( $id ) ) : ?>
                                <div class="cral-card__immagine">
                                    <a href="<?php echo esc_url( $permalink ); ?>">
                                        <?php echo get_the_post_thumbnail( $id, 'medium' ); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="cral-card__corpo">

                                <?php if ( $mostra_categoria && ! empty( $termini ) && ! is_wp_error( $termini ) ) : ?>
                                    <div class="cral-card__categoria">
                                        <?php foreach ( $termini as $termine ) : ?>
                                            <span><?php echo esc_html( $termine->name ); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <h3 class="cral-card__titolo">
                                    <a href="<?php echo esc_url( $permalink ); ?>">
                                        <?php echo esc_html( get_the_title( $id ) ); ?>
                                    </a>
                                </h3>

                                <?php if ( $mostra_data && $data ) : ?>
                                    <p class="cral-card__data">
                                        <?php echo esc_html( wp_date( $formato_data, strtotime( $data ) ) ); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ( $mostra_luogo && $luogo ) : ?>
                                    <p class="cral-card__luogo">
                                        <?php echo esc_html( $luogo ); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ( $mostra_descrizione && $descrizione ) : ?>
                                    <div class="cral-card__descrizione">
                                        <?php echo wp_kses_post( $descrizione ); ?>
                                    </div>
                                <?php endif; ?>

                            </div>

                            <?php if ( $mostra_posti || $mostra_link ) : ?>
                                <div class="cral-card__footer">
                                    <?php if ( $mostra_posti ) : ?>
                                        <span class="cral-card__posti<?php echo $posti_residui <= 0 ? ' cral-card__posti--esauriti' : ''; ?>">
                                            <?php if ( $posti_residui <= 0 ) : ?>
                                                <?php echo esc_html( $testo_sold_out ); ?>
                                            <?php else : ?>
                                                <?php echo esc_html( $posti_residui ); ?> posti
                                            <?php endif; ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if ( $mostra_link ) : ?>
                                        <a href="<?php echo esc_url( $permalink ); ?>" class="cral-card__link">
                                            <?php echo esc_html( $testo_link ); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
        <?php
    }
}