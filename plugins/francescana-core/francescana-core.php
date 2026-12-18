<?php
/**
 * Plugin Name: La Francescana – Contenuti
 * Description: Tipi di contenuto della Ciclovia La Francescana (Tappe, Luoghi, Itinerari, Anelli), tassonomia Comune e campi delle schede. Resta attivo anche se cambi tema: i contenuti non dipendono dalla grafica.
 * Version: 1.1.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Ciclovia La Francescana
 * Text Domain: francescana
 */

defined( 'ABSPATH' ) || exit;

define( 'FR_CORE_URL', plugin_dir_url( __FILE__ ) );
define( 'FR_CORE_VERSION', '1.0.0' );

require_once __DIR__ . '/inc/tipi.php';
require_once __DIR__ . '/inc/campi.php';

register_activation_hook( __FILE__, function () {
	fr_registra_tipi();
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
