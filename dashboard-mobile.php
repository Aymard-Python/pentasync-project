<?php
// Charger les données du fichier JSON généré par la tâche Cron
$json_file = __DIR__ . '/exports-data/ventes-live.json';

$total_ca = 0;
$commandes_resto = 0;
$commandes_hotel = 0;
$ca_mobile = 0;
$ca_cash = 0;
$commandes_recentes = [];
$ids_uniques = []; // Tableau pour stocker les ID uniques de commandes

$ca_par_canal = [];
$ca_par_date_heure = [];

if (file_exists($json_file)) {
    $content = file_get_contents($json_file);
    $data = json_decode($content, true);

    if (is_array($data)) {
        // Les 5 dernières opérations affichées en bas
        $commandes_recentes = array_slice($data, 0, 5);

        foreach ($data as $row) {
            $montant = floatval($row['total_ligne'] ?? 0);
            $total_ca += $montant;
            
            // Enregistrement de l'ID de commande pour compter les tickets uniques
            if (!empty($row['id_commande'])) {
                $ids_uniques[$row['id_commande']] = true;
            }

            // Répartition Resto vs Hôtel
            $type = strtolower($row['type_interaction'] ?? '');
            if (strpos($type, 'hôtel') !== false || strpos($type, 'hotel') !== false) {
                $commandes_hotel++;
            } else {
                $commandes_resto++;
            }

            // Répartition par mode de paiement
            $paiement = strtolower($row['mode_paiement'] ?? '');
            if (strpos($paiement, 'cash') !== false || strpos($paiement, 'espece') !== false) {
                $ca_cash += $montant;
            } else {
                $ca_mobile += $montant;
            }

            // CA par Canal (table_canal ou type_interaction)
            $canal = $row['table_canal'] ?? $row['type_interaction'] ?? 'Autre';
            if (!isset($ca_par_canal[$canal])) {
                $ca_par_canal[$canal] = 0;
            }
            $ca_par_canal[$canal] += $montant;

            // CA par Date / Heure
            $date_heure = $row['date_heure'] ?? '';
            if (!isset($ca_par_date_heure[$date_heure])) {
                $ca_par_date_heure[$date_heure] = 0;
            }
            $ca_par_date_heure[$date_heure] += $montant;
        }
    }
}

// Le nombre total de commandes devient le nombre d'IDs uniques
$total_commandes = count($ids_uniques);
$panier_moyen = $total_commandes > 0 ? round($total_ca / $total_commandes, 0) : 0;

// Tri chronologique pour le graphique linéaire
ksort($ca_par_date_heure);
$dates_labels = array_keys($ca_par_date_heure);
$dates_valeurs = array_values($ca_par_date_heure);

// Données pour le canal
$canaux_labels = array_keys($ca_par_canal);
$canaux_valeurs = array_values($ca_par_canal);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PentaSync Live Dashboard</title>
    <!-- Intégration de Chart.js pour les graphiques -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { background-color: #121212; color: #e0e0e0; padding: 15px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 1.3rem; color: #ff4d4d; font-weight: 600; }
        .header p { font-size: 0.8rem; color: #9aa0a6; margin-top: 4px; }
        
        .kpi-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
        .kpi-card { background: #1e1e1e; border-radius: 12px; padding: 15px; border: 1px solid #333333; }
        .kpi-card.full { grid-column: span 2; background: #1a1a1a; border-color: #ff4d4d; }
        .kpi-title { font-size: 0.70rem; color: #9aa0a6; text-transform: uppercase; letter-spacing: 0.5px; }
        .kpi-value { font-size: 1.4rem; font-weight: bold; margin-top: 6px; color: #ffffff; }
        .kpi-value.red { color: #ff4d4d; }

        .chart-container { background: #1e1e1e; border-radius: 12px; padding: 15px; border: 1px solid #333333; margin-bottom: 20px; text-align: center; }
        .chart-container h3 { font-size: 0.85rem; color: #9aa0a6; margin-bottom: 10px; text-transform: uppercase; }

        .section-title { font-size: 0.9rem; color: #9aa0a6; margin-bottom: 10px; font-weight: 600; }
        .recent-list { background: #1e1e1e; border-radius: 12px; border: 1px solid #333333; overflow: hidden; margin-bottom: 20px; }
        .recent-item { padding: 12px 15px; border-bottom: 1px solid #2a2a2a; display: flex; justify-content: space-between; align-items: center; }
        .recent-item:last-child { border-bottom: none; }
        .item-details strong { font-size: 0.85rem; display: block; color: #ffffff; }
        .item-details span { font-size: 0.75rem; color: #9aa0a6; display: block; margin-top: 2px; }
        .badge-paiement { display: inline-block; background: #2a2a2a; color: #00c853; padding: 2px 6px; border-radius: 4px; font-size: 0.65rem; font-weight: bold; margin-top: 4px; }
        .item-price { font-weight: bold; font-size: 0.9rem; color: #ff4d4d; text-align: right; }
        
        .refresh-btn { display: block; width: 100%; padding: 12px; text-align: center; background: #ff4d4d; color: white; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="header">
        <h1>📊 Direct Live Business</h1>
        <p>Resto • Hôtel • E-commerce</p>
    </div>

    <!-- KPI Cartes -->
    <div class="kpi-grid">
        <div class="kpi-card full">
            <div class="kpi-title">Chiffre d'Affaires Total</div>
            <div class="kpi-value red"><?= number_format($total_ca, 0, ',', ' ') ?> FCFA</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-title">Total Commandes</div>
            <div class="kpi-value"><?= $total_commandes ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-title">Panier Moyen</div>
            <div class="kpi-value"><?= number_format($panier_moyen, 0, ',', ' ') ?> FCFA</div>
        </div>
    </div>

    <!-- 1. Graphique Resto vs Hôtel -->
    <div class="chart-container">
        <h3>Répartition Resto vs Hôtel</h3>
        <canvas id="donutChart" style="max-height: 180px;"></canvas>
    </div>

    <!-- 2. Graphique CA par Mode de Paiement -->
    <div class="chart-container">
        <h3>CA par Mode de Paiement</h3>
        <canvas id="paymentChart" style="max-height: 180px;"></canvas>
    </div>

    <!-- 3. Graphique CA par Canal (Barres horizontales) -->
    <div class="chart-container">
        <h3>CA Total par Canal / Table</h3>
        <canvas id="canalChart" style="max-height: 200px;"></canvas>
    </div>

    <!-- 4. Graphique CA par Date et Heure (Ligne chronologique) -->
    <div class="chart-container">
        <h3>Évolution CA par Date & Heure</h3>
        <canvas id="timelineChart" style="max-height: 200px;"></canvas>
    </div>

    <!-- Dernières opérations -->
    <div class="section-title">Dernières opérations enregistrées</div>
    <div class="recent-list">
        <?php if (!empty($commandes_recentes)): ?>
            <?php foreach ($commandes_recentes as $cmd): ?>
                <div class="recent-item">
                    <div class="item-details">
                        <strong><?= htmlspecialchars($cmd['nom_article'] ?? 'Article') ?></strong>
                        <span><?= htmlspecialchars($cmd['date_heure'] ?? '') ?> • <?= htmlspecialchars($cmd['table_canal'] ?? $cmd['type_interaction'] ?? 'Canal') ?></span>
                        <span class="badge-paiement">💳 <?= htmlspecialchars($cmd['mode_paiement'] ?? 'Mobile Money') ?></span>
                    </div>
                    <div class="item-price">
                        +<?= number_format(floatval($cmd['total_ligne'] ?? 0), 0, ',', ' ') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="recent-item"><span>Aucune donnée disponible</span></div>
        <?php endif; ?>
    </div>

    <a href="dashboard-mobile.php" class="refresh-btn">🔄 Actualiser les chiffres</a>

    <!-- Scripts Chart.js -->
    <script>
        // Resto vs Hôtel
        new Chart(document.getElementById('donutChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Restaurant', 'Hôtel'],
                datasets: [{
                    data: [<?= $commandes_resto ?>, <?= $commandes_hotel ?>],
                    backgroundColor: ['#ff4d4d', '#333333'],
                    borderColor: '#1e1e1e',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { color: '#e0e0e0', font: { size: 11 } } } }
            }
        });

        // Mobile Money vs Cash
        new Chart(document.getElementById('paymentChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Mobile Money', 'Cash'],
                datasets: [{
                    data: [<?= $ca_mobile ?>, <?= $ca_cash ?>],
                    backgroundColor: ['#ff4d4d', '#ffa726'],
                    borderColor: '#1e1e1e',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { color: '#e0e0e0', font: { size: 11 } } } }
            }
        });

        // CA par Canal (Bar Chart horizontal)
        new Chart(document.getElementById('canalChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($canaux_labels) ?>,
                datasets: [{
                    label: 'CA (FCFA)',
                    data: <?= json_encode($canaux_valeurs) ?>,
                    backgroundColor: '#ff4d4d',
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#9aa0a6' }, grid: { color: '#2a2a2a' } },
                    y: { ticks: { color: '#e0e0e0' }, grid: { display: false } }
                }
            }
        });

        // CA par Date & Heure (Line Chart)
        new Chart(document.getElementById('timelineChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: <?= json_encode($dates_labels) ?>,
                datasets: [{
                    label: 'CA (FCFA)',
                    data: <?= json_encode($dates_valeurs) ?>,
                    borderColor: '#ff4d4d',
                    backgroundColor: 'rgba(255, 77, 77, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 4,
                    pointBackgroundColor: '#ff4d4d'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#9aa0a6', maxTicksLimit: 5 }, grid: { color: '#2a2a2a' } },
                    y: { ticks: { color: '#9aa0a6' }, grid: { color: '#2a2a2a' } }
                }
            }
        });
    </script>
</body>
</html>