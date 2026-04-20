<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use NKDigital\CommerceDisplay\WhiteLabel\Branding;
use NKDigital\CommerceDisplay\Licensing\Local_License;

$tabs = [
    'general' => __( 'Général', 'nk-commerce-display' ),
    'licence' => __( 'Licence', 'nk-commerce-display' ),
    'branding' => __( 'Branding', 'nk-commerce-display' ),
];
?>
<div class="wrap nkcd-admin-wrap">
    <h1><?php echo esc_html( Branding::name() ); ?> <span class="nkcd-version">v<?php echo esc_html( NKCD_VERSION ); ?></span></h1>

    <nav class="nav-tab-wrapper nkcd-tabs">
        <?php foreach ( $tabs as $key => $label ) : ?>
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=nk-commerce-display&tab=' . $key ) ); ?>"
               class="nav-tab <?php echo $tab === $key ? 'nav-tab-active' : ''; ?>">
                <?php echo esc_html( $label ); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="nkcd-tab-content">
        <?php if ( 'general' === $tab ) : ?>
            <div class="nkcd-card">
                <h2><?php esc_html_e( 'Informations', 'nk-commerce-display' ); ?></h2>
                <table class="nkcd-info-table">
                    <tr><td><?php esc_html_e( 'Version', 'nk-commerce-display' ); ?></td><td><?php echo esc_html( NKCD_VERSION ); ?></td></tr>
                    <tr><td><?php esc_html_e( 'Licence', 'nk-commerce-display' ); ?></td>
                        <td><?php echo Local_License::is_active()
                            ? '<span class="nkcd-badge nkcd-badge--active">' . esc_html__( 'Active', 'nk-commerce-display' ) . '</span>'
                            : '<span class="nkcd-badge nkcd-badge--inactive">' . esc_html__( 'Non activée', 'nk-commerce-display' ) . '</span>'; ?>
                        </td></tr>
                    <tr><td><?php esc_html_e( 'Support', 'nk-commerce-display' ); ?></td>
                        <td><a href="<?php echo esc_url( Branding::support_url() ); ?>" target="_blank"><?php echo esc_url( Branding::support_url() ); ?></a></td></tr>
                </table>
            </div>

        <?php elseif ( 'licence' === $tab ) : ?>
            <div class="nkcd-card">
                <h2><?php esc_html_e( 'Clé de licence', 'nk-commerce-display' ); ?></h2>
                <p><?php esc_html_e( 'Entrez votre clé de licence au format NKCD-XXXX-XXXX-XXXX-XXXX.', 'nk-commerce-display' ); ?></p>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <?php wp_nonce_field( 'nkcd_license_action' ); ?>
                    <input type="hidden" name="action" value="nkcd_activate_license">
                    <input type="hidden" name="nkcd_license_action" value="<?php echo Local_License::is_active() ? 'deactivate' : 'activate'; ?>">
                    <div class="nkcd-field-row">
                        <input type="text" name="nkcd_license_key" value="<?php echo esc_attr( get_option( 'nkcd_license_key', '' ) ); ?>"
                               placeholder="NKCD-XXXX-XXXX-XXXX-XXXX" class="regular-text"
                               <?php echo Local_License::is_active() ? 'disabled' : ''; ?>>
                        <button type="submit" class="button <?php echo Local_License::is_active() ? 'button-secondary' : 'button-primary'; ?>">
                            <?php echo Local_License::is_active()
                                ? esc_html__( 'Désactiver', 'nk-commerce-display' )
                                : esc_html__( 'Activer', 'nk-commerce-display' ); ?>
                        </button>
                    </div>
                </form>
            </div>

        <?php elseif ( 'branding' === $tab ) : ?>
            <?php if ( isset( $_GET['saved'] ) ) : ?>
                <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Réglages enregistrés.', 'nk-commerce-display' ); ?></p></div>
            <?php endif; ?>
            <div class="nkcd-card">
                <h2><?php esc_html_e( 'White-label', 'nk-commerce-display' ); ?></h2>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <?php wp_nonce_field( 'nkcd_save_settings' ); ?>
                    <input type="hidden" name="action" value="nkcd_save_settings">
                    <table class="form-table">
                        <tr>
                            <th><?php esc_html_e( 'Nom affiché', 'nk-commerce-display' ); ?></th>
                            <td><input type="text" name="nkcd_branding_name" value="<?php echo esc_attr( Branding::name() ); ?>" class="regular-text"></td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Logo (URL)', 'nk-commerce-display' ); ?></th>
                            <td><input type="url" name="nkcd_branding_logo_url" value="<?php echo esc_url( get_option( 'nkcd_branding_logo_url', '' ) ); ?>" class="regular-text">
                                <p class="description"><?php esc_html_e( 'Laissez vide pour utiliser le logo NK Digital par défaut.', 'nk-commerce-display' ); ?></p></td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Couleur primaire', 'nk-commerce-display' ); ?></th>
                            <td><input type="color" name="nkcd_branding_color_primary" value="<?php echo esc_attr( Branding::color_primary() ); ?>"></td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Couleur sombre', 'nk-commerce-display' ); ?></th>
                            <td><input type="color" name="nkcd_branding_color_dark" value="<?php echo esc_attr( Branding::color_dark() ); ?>"></td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'URL support', 'nk-commerce-display' ); ?></th>
                            <td><input type="url" name="nkcd_branding_support_url" value="<?php echo esc_url( Branding::support_url() ); ?>" class="regular-text"></td>
                        </tr>
                    </table>
                    <?php submit_button( __( 'Enregistrer', 'nk-commerce-display' ) ); ?>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
