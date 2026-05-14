<?php
/**
 * Template email notifica disiscrizione alla segreteria.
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
    <title>Disiscrizione evento</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
        <tr>
            <td style="background-color: #ffffff; padding: 40px; border-radius: 8px;">

                <h2 style="color: #1A3A5C; margin-top: 0;">Disiscrizione ricevuta</h2>

                <p style="color: #333333; line-height: 1.6;">
                    <?php if ( $dati['disiscrizione_totale'] ) : ?>
                        Il socio <strong><?php echo esc_html( $dati['socio_nome'] . ' ' . $dati['socio_cognome'] ); ?></strong>
                        ha annullato completamente la prenotazione per l'evento
                        <strong><?php echo esc_html( $dati['evento_titolo'] ); ?></strong>.
                    <?php else : ?>
                        Il socio <strong><?php echo esc_html( $dati['socio_nome'] . ' ' . $dati['socio_cognome'] ); ?></strong>
                        ha rimosso <?php echo esc_html( $dati['biglietti_rimossi'] ); ?>
                        <?php echo $dati['biglietti_rimossi'] === 1 ? 'partecipante' : 'partecipanti'; ?>
                        dalla prenotazione per l'evento
                        <strong><?php echo esc_html( $dati['evento_titolo'] ); ?></strong>.
                    <?php endif; ?>
                </p>

                <h3 style="color: #1A3A5C;">Dati socio</h3>
                <table width="100%" cellpadding="8" cellspacing="0"
                       style="border-collapse: collapse; margin: 20px 0;">
                    <tr style="background-color: #f8f8f8;">
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Matricola</td>
                        <td style="border: 1px solid #dddddd;"><?php echo esc_html( $dati['socio_id_matricola'] ); ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Nome</td>
                        <td style="border: 1px solid #dddddd;"><?php echo esc_html( $dati['socio_nome'] . ' ' . $dati['socio_cognome'] ); ?></td>
                    </tr>
                    <tr style="background-color: #f8f8f8;">
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Email</td>
                        <td style="border: 1px solid #dddddd;">
                            <a href="mailto:<?php echo esc_attr( $dati['socio_email'] ); ?>">
                                <?php echo esc_html( $dati['socio_email'] ); ?>
                            </a>
                        </td>
                    </tr>
                </table>

                <h3 style="color: #1A3A5C;">Riepilogo disiscrizione</h3>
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
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Biglietti rimossi</td>
                        <td style="border: 1px solid #dddddd;"><?php echo esc_html( $dati['biglietti_rimossi'] ); ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Importo stornato</td>
                        <td style="border: 1px solid #dddddd;">
                            € <?php echo esc_html( number_format( $dati['importo_stornato'], 2, ',', '.' ) ); ?>
                        </td>
                    </tr>
                    <tr style="background-color: #f8f8f8;">
                        <td style="border: 1px solid #dddddd; font-weight: bold;">Tipo disiscrizione</td>
                        <td style="border: 1px solid #dddddd;">
                            <?php echo $dati['disiscrizione_totale'] ? 'Completa — prenotazione eliminata' : 'Parziale — prenotazione aggiornata'; ?>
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

                <?php if ( ! $dati['disiscrizione_totale'] ) : ?>
                    <p style="color: #333333; line-height: 1.6;">
                        <a href="<?php echo esc_url( admin_url( 'post.php?post=' . $dati['prenotazione_id'] . '&action=edit' ) ); ?>">
                            Visualizza la prenotazione aggiornata nel backend
                        </a>
                    </p>
                <?php endif; ?>

            </td>
        </tr>
    </table>
</body>
</html>