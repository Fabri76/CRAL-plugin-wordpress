<?php
/**
 * Template email conferma disiscrizione al socio.
 *
 * @package GEvent
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Disiscrizione confermata</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
        <tr>
            <td style="background-color: #ffffff; padding: 40px; border-radius: 8px;">

                <h2 style="color: #1A3A5C; margin-top: 0;">Disiscrizione confermata</h2>

                <p style="color: #333333; line-height: 1.6;">
                    Ciao <strong><?php echo esc_html( $dati['socio_nome'] . ' ' . $dati['socio_cognome'] ); ?></strong>,
                </p>

                <p style="color: #333333; line-height: 1.6;">
                    <?php if ( $dati['disiscrizione_totale'] ) : ?>
                        La tua prenotazione per l'evento <strong><?php echo esc_html( $dati['evento_titolo'] ); ?></strong>
                        è stata annullata completamente.
                    <?php else : ?>
                        Hai rimosso <?php echo esc_html( $dati['biglietti_rimossi'] ); ?>
                        <?php echo $dati['biglietti_rimossi'] === 1 ? 'partecipante' : 'partecipanti'; ?>
                        dalla tua prenotazione per l'evento <strong><?php echo esc_html( $dati['evento_titolo'] ); ?></strong>.
                    <?php endif; ?>
                </p>

                <table width="100%" cellpadding="8" cellspacing="0"
                       style="border-collapse: collapse; margin: 20px 0;">
                    <tr style="background-color: #f8f8f8;">
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Evento</td>
                        <td style="border: 1px solid #dddddd;"><?php echo esc_html( $dati['evento_titolo'] ); ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Data evento</td>
                        <td style="border: 1px solid #dddddd;">
                            <?php echo esc_html( $dati['evento_data'] ? wp_date( 'd/m/Y \a\l\l\e H:i', strtotime( $dati['evento_data'] ) ) : '—' ); ?>
                        </td>
                    </tr>
                    <tr style="background-color: #f8f8f8;">
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Luogo</td>
                        <td style="border: 1px solid #dddddd;"><?php echo esc_html( $dati['evento_luogo'] ); ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Biglietti rimossi</td>
                        <td style="border: 1px solid #dddddd;"><?php echo esc_html( $dati['biglietti_rimossi'] ); ?></td>
                    </tr>
                    <tr style="background-color: #f8f8f8;">
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Importo stornato</td>
                        <td style="border: 1px solid #dddddd;">
                            € <?php echo esc_html( number_format( $dati['importo_stornato'], 2, ',', '.' ) ); ?>
                        </td>
                    </tr>
                </table>

                <?php if ( ! empty( $dati['partecipanti_rimossi'] ) ) : ?>
                    <h3 style="color: #1A3A5C;">Partecipanti rimossi</h3>
                    <table width="100%" cellpadding="8" cellspacing="0"
                           style="border-collapse: collapse; margin: 20px 0;">
                        <thead>
                            <tr style="background-color: #1A3A5C; color: #ffffff;">
                                <th style="border: 1px solid #dddddd; text-align: left;">Nome</th>
                                <th style="border: 1px solid #dddddd; text-align: left;">Cognome</th>
                                <th style="border: 1px solid #dddddd; text-align: left;">Tipologia</th>
                                <th style="border: 1px solid #dddddd; text-align: left;">Prezzo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $dati['partecipanti_rimossi'] as $i => $part ) : ?>
                                <tr style="background-color: <?php echo $i % 2 === 0 ? '#f8f8f8' : '#ffffff'; ?>;">
                                    <td style="border: 1px solid #dddddd;"><?php echo esc_html( $part['partecipante_nome'] ); ?></td>
                                    <td style="border: 1px solid #dddddd;"><?php echo esc_html( $part['partecipante_cognome'] ); ?></td>
                                    <td style="border: 1px solid #dddddd;"><?php echo esc_html( $part['partecipante_tipologia'] ); ?></td>
                                    <td style="border: 1px solid #dddddd;">€ <?php echo esc_html( number_format( (float) $part['partecipante_prezzo'], 2, ',', '.' ) ); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <p style="color: #777777; font-size: 13px; margin-top: 30px;
                          border-top: 1px solid #eeeeee; padding-top: 20px;">
                    Per informazioni contatta la segreteria CRAL.
                </p>

            </td>
        </tr>
    </table>
</body>
</html>