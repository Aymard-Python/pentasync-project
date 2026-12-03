<?php
require_once('wp-load.php');

$secret_key = '1swKjY@20261991';
if (!isset($_GET['key']) || $_GET['key'] !== $secret_key) {
    header('HTTP/1.0 403 Forbidden');
    die('Accès non autorisé.');
}

global $wpdb;
$table_name = $wpdb->prefix . 'pentasync_orders';

// MODIFICATION CLÉ : On ne récupère que les commandes avec le statut 'validee'
$results = $wpdb->get_results("SELECT * FROM $table_name WHERE statut = 'validee' ORDER BY date_heure DESC", ARRAY_A);

$dossier_cible = __DIR__ . '/exports-data/';
if (!file_exists($dossier_cible)) {
    mkdir($dossier_cible, 0755, true);
}

$chemin_fichier = $dossier_cible . 'ventes-live.json';
$json_data = json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
file_put_contents($chemin_fichier, $json_data);

header('Content-Type: application/json; charset=utf-8');
echo $json_data;
exit;