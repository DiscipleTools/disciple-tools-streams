<?php
if ( !defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly.

/**
 * Streams tab in Extensions (D.T).
 */
class DT_Streams_Settings_Tab {
    public $token = 'disciple_tools_streams';

    public function __construct() {
        add_action( 'dt_extensions_tab_menu', [ $this, 'tab_menu' ], 99, 1 );
        add_action( 'dt_extensions_tab_content', [ $this, 'tab_content' ], 99, 1 );
    }

    public function tab_menu( $tab ) {
        $class = ( $tab === $this->token ) ? ' nav-tab-active' : '';
        echo '<a href="' . esc_url( admin_url( 'admin.php?page=dt_extensions&tab=' . $this->token ) ) . '" class="nav-tab' . esc_attr( $class ) . '">' . esc_html__( 'Streams', 'disciple-tools-streams' ) . '</a>';
    }

    public function tab_content( $tab ) {
        if ( $tab !== $this->token || ! current_user_can( 'manage_dt' ) ) {
            return;
        }

        if ( isset( $_POST['dt_streams_settings_nonce'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dt_streams_settings_nonce'] ) ), 'dt_streams_settings' ) ) {
            if ( ! empty( $_POST['public_map_enabled'] ) ) {
                update_option( 'dt_streams_public_map_enabled', true );
            } else {
                delete_option( 'dt_streams_public_map_enabled' );
            }
        }
        ?>
        <form method="post">
            <?php wp_nonce_field( 'dt_streams_settings', 'dt_streams_settings_nonce' ); ?>
            <table class="widefat striped" style="max-width:800px;margin-top:1em;">
                <thead><tr><th><?php esc_html_e( 'Public reports map', 'disciple-tools-streams' ); ?></th></tr></thead>
                <tbody>
                <tr>
                    <td>
                        <label>
                            <input type="checkbox" name="public_map_enabled" value="1" <?php checked( DT_Streams_Map::is_enabled() ); ?>>
                            <?php esc_html_e( 'Show stream report totals on a public map that anyone with the link can open.', 'disciple-tools-streams' ); ?>
                        </label>
                        <p class="description"><?php esc_html_e( 'Totals are shown per area (county or district), not at the locations reporters entered.', 'disciple-tools-streams' ); ?></p>
                        <p><code><?php echo esc_html( site_url( '/streams_app/public_map/' ) ); ?></code></p>
                    </td>
                </tr>
                </tbody>
            </table>
            <p><button type="submit" class="button button-primary"><?php esc_html_e( 'Save', 'disciple-tools-streams' ); ?></button></p>
        </form>
        <?php
    }
}
new DT_Streams_Settings_Tab();
