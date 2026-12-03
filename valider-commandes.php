<?php
require_once('wp-load.php');

global $wpdb;
$table_name = $wpdb->prefix . 'pentasync_orders';

// 1. CHARGEMENT DYNAMIQUE DU CODE PIN
$config_file = __DIR__ . '/config-pin.php';
$code_pin_secret = file_exists($config_file) ? include($config_file) : '1291';

$cookie_name = 'pentasync_pin_auth';
$acces_autorise = false;

// 2. TRAITEMENT DE LA SOUMMISSION DU PIN
if (isset($_POST['pin_saisi'])) {
    if ($_POST['pin_saisi'] === $code_pin_secret) {
        setcookie($cookie_name, md5($code_pin_secret), time() + (86400 * 7), "/", "", true, true);
        $acces_autorise = true;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $erreur_pin = "Code PIN incorrect. Veuillez réessayer.";
    }
}

// 3. VÉRIFICATION DU COOKIE EXISTANT
if (isset($_COOKIE[$cookie_name]) && $_COOKIE[$cookie_name] === md5($code_pin_secret)) {
    $acces_autorise = true;
}

// 4. SI L'ACCÈS N'EST PAS AUTORISÉ : Affichage de l'écran de saisie du PIN
if (!$acces_autorise) :
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sécurité Caisse - Validation</title>
    <style>
        body { background-color: #121212; color: #fff; font-family: -apple-system, BlinkMacSystemFont, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .pin-container { background: #1e1e1e; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.5); text-align: center; width: 100%; max-width: 320px; }
        h2 { color: #ff4d4d; margin-bottom: 20px; font-size: 20px; }
        input[type="password"] { width: 80%; padding: 12px; font-size: 24px; text-align: center; letter-spacing: 8px; border: 1px solid #444; background: #2a2a2a; color: #fff; border-radius: 8px; margin-bottom: 20px; outline: none; }
        button { background: #00c853; color: white; border: none; padding: 12px 20px; font-size: 16px; font-weight: bold; border-radius: 8px; cursor: pointer; width: 100%; }
        button:active { background: #009624; }
        .error { color: #ff5252; font-size: 14px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="pin-container">
        <h2>🔒 Sécurité Caisse</h2>
        <form method="POST">
            <input type="password" name="pin_saisi" maxlength="4" pattern="[0-9]*" inputmode="numeric" placeholder="••••" required autofocus>
            <button type="submit">Valider le PIN</button>
            <?php if (isset($erreur_pin)) echo "<p class='error'>$erreur_pin</p>"; ?>
        </form>
    </div>
</body>
</html>
<?php
    exit;
endif;

// --- 5. TRAITEMENT DE LA VALIDATION DE LA COMMANDE ET DU MODE DE PAIEMENT ---
if (isset($_POST['valider_id'], $_POST['mode_paiement_choisi'])) {
    $order_id = intval($_POST['valider_id']);
    $nouveau_mode_paiement = sanitize_text_field($_POST['mode_paiement_choisi']);
    
    // Mise à jour du statut à 'validee' ET du mode de paiement sélectionné par le gérant
    $wpdb->update(
        $table_name, 
        array(
            'statut' => 'validee',
            'mode_paiement' => $nouveau_mode_paiement
        ), 
        array('id' => $order_id)
    );
    
    // Déclenchement automatique de la mise à jour du fichier JSON pour Power BI
    @file_get_contents('https://pentasyncdemo.orbiteplus.com/generer-json-auto.php?key=1swKjY@20261991');
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Récupération des commandes en attente
$commandes_attente = $wpdb->get_results("SELECT * FROM $table_name WHERE statut = 'en_attente' ORDER BY date_heure DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation des Commandes</title>
    <style>
        body { background-color: #121212; color: #fff; font-family: -apple-system, BlinkMacSystemFont, sans-serif; padding: 20px; margin: 0; max-width: 600px; margin: auto; }
        h1 { text-align: center; color: #ff4d4d; font-size: 22px; }
        .order-card { background: #1e1e1e; padding: 15px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .order-header { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; color: #aaa; }
        .order-details { font-size: 16px; margin-bottom: 15px; }
        .payment-options { background: #2a2a2a; padding: 10px; border-radius: 8px; margin-bottom: 15px; display: flex; justify-content: space-around; }
        .payment-options label { cursor: pointer; font-size: 15px; font-weight: bold; display: flex; align-items: center; gap: 5px; }
        .btn-valider { background: #00c853; color: white; border: none; padding: 12px; font-size: 16px; font-weight: bold; border-radius: 8px; cursor: pointer; width: 100%; text-align: center; }
        .btn-valider:active { background: #009624; }
        .no-order { text-align: center; color: #777; margin-top: 50px; font-size: 16px; }
        .footer-link { text-align: center; margin-top: 30px; margin-bottom: 20px; }
        .footer-link a { color: #888; font-size: 13px; text-decoration: none; }
        .footer-link a:hover { color: #fff; text-decoration: underline; }
    </style>
</head>
<body>
    <h1>📋 Commandes en Attente de Validation</h1>

    <?php if (empty($commandes_attente)) : ?>
        <div class="no-order">Aucune commande en attente pour le moment. 🎉</div>
    <?php else : ?>
        <?php foreach ($commandes_attente as $cmd) : 
            // Pré-cocher l'option selon ce qui est enregistré initialement, par défaut Mobile Money
            $mode_actuel = strtolower($cmd->mode_paiement);
            $checked_cash = (strpos($mode_actuel, 'cash') !== false || strpos($mode_actuel, 'espece') !== false) ? 'checked' : '';
            $checked_mobile = empty($checked_cash) ? 'checked' : '';
        ?>
            <div class="order-card">
                <div class="order-header">
                    <span>Commande #<?= htmlspecialchars($cmd->id_commande) ?></span>
                    <span><?= htmlspecialchars($cmd->date_heure) ?></span>
                </div>
                <div class="order-details">
                    <strong><?= htmlspecialchars($cmd->nom_article) ?></strong> (x<?= $cmd->quantite ?>)<br>
                    Montant : <strong><?= number_format($cmd->total_ligne, 2, ',', ' ') ?></strong>
                </div>
                
                <form method="POST">
                    <input type="hidden" name="valider_id" value="<?= $cmd->id ?>">
                    
                    <!-- Choix du mode de paiement avant validation -->
                    <div class="payment-options">
                        <label>
                            <input type="radio" name="mode_paiement_choisi" value="Mobile Money" <?= $checked_mobile ?>> 📱 Mobile Money
                        </label>
                        <label>
                            <input type="radio" name="mode_paiement_choisi" value="Cash" <?= $checked_cash ?>> 💵 Cash
                        </label>
                    </div>

                    <button type="submit" class="btn-valider">✓ Confirmer le paiement & Valider</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Lien vers la modification du PIN -->
    <div class="footer-link">
        <a href="changer-pin.php">🔑 Modifier mon code PIN</a>
    </div>
</body>
</html>