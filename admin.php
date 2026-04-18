<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin – MonShop</title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --or: #c9a84c; --noir: #0a0a0a; --vert: #25D366; --rouge: #e74c3c; --gris: #f5f5f5; }
    body { font-family: 'Outfit', sans-serif; background: var(--gris); color: var(--noir); }
    .admin-header { background: var(--noir); color: #fff; padding: 1.2rem 2rem; display: flex; align-items: center; justify-content: space-between; }
    .admin-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--or); }
    .admin-header a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.88rem; }
    .admin-body { max-width: 1200px; margin: 2rem auto; padding: 0 1.5rem; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.2rem; margin-bottom: 2rem; }
    .stat-card { background: #fff; border-radius: 14px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
    .stat-card .label { font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.5rem; }
    .stat-card .value { font-size: 2rem; font-weight: 800; color: var(--noir); }
    .stat-card.or .value { color: var(--or); }
    .stat-card.vert .value { color: var(--vert); }
    .orders-table-wrap { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden; }
    .orders-table-wrap h2 { padding: 1.5rem; font-size: 1.1rem; border-bottom: 1px solid #f0f0f0; }
    table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    th { text-align: left; padding: 0.9rem 1.2rem; background: #fafafa; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; color: #888; }
    td { padding: 1rem 1.2rem; border-top: 1px solid #f5f5f5; }
    tr:hover td { background: #fafafa; }
    .badge { padding: 0.3rem 0.8rem; border-radius: 40px; font-size: 0.75rem; font-weight: 600; }
    .badge.en_attente { background: #fff3cd; color: #856404; }
    .badge.payee { background: #d4edda; color: #155724; }
    .badge.en_cours { background: #cce5ff; color: #004085; }
    .badge.livree { background: #d4edda; color: #155724; }
    .badge.annulee { background: #f8d7da; color: #721c24; }
    select.statut-select { padding: 0.3rem 0.6rem; border-radius: 6px; border: 1px solid #ddd; font-size: 0.82rem; font-family: 'Outfit', sans-serif; }
    .btn-save { background: var(--or); border: none; color: var(--noir); padding: 0.3rem 0.8rem; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.8rem; margin-left: 0.5rem; }
    .login-box { max-width: 360px; margin: 8rem auto; background: #fff; border-radius: 20px; padding: 2.5rem; box-shadow: 0 8px 40px rgba(0,0,0,0.1); text-align: center; }
    .login-box h2 { font-size: 1.5rem; margin-bottom: 1.5rem; }
    .login-box input { width: 100%; padding: 0.9rem 1rem; border: 1.5px solid #ddd; border-radius: 10px; font-family: 'Outfit', sans-serif; font-size: 0.95rem; margin-bottom: 1rem; }
    .login-box button { width: 100%; padding: 0.9rem; background: var(--noir); color: #fff; border: none; border-radius: 10px; font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1rem; cursor: pointer; }
    .error { color: var(--rouge); font-size: 0.88rem; margin-bottom: 1rem; }
    @media (max-width: 600px) { th, td { padding: 0.7rem 0.8rem; } }
  </style>
</head>
<body>
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'monshop_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('ADMIN_PASS', 'admin2025'); // ← CHANGEZ CE MOT DE PASSE

session_start();

// CONNEXION DB
function getDB() {
    try {
        return new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
            DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    } catch (PDOException $e) { return null; }
}

// LOGIN
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASS) {
        $_SESSION['admin_ok'] = true;
    } else {
        $erreur = 'Mot de passe incorrect';
    }
}
if (isset($_POST['logout'])) { unset($_SESSION['admin_ok']); }

// MISE À JOUR STATUT
if (isset($_POST['update_statut']) && $_SESSION['admin_ok']) {
    $db = getDB();
    if ($db) {
        $stmt = $db->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
        $stmt->execute([$_POST['statut'], intval($_POST['commande_id'])]);
    }
}

if (!isset($_SESSION['admin_ok'])) { ?>
  <div class="login-box">
    <h2>🔐 Admin MonShop</h2>
    <?php if ($erreur): ?><p class="error"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
    <form method="POST">
      <input type="password" name="password" placeholder="Mot de passe admin" required>
      <button type="submit">Connexion</button>
    </form>
  </div>
<?php } else {
  $db = getDB();
  $commandes = $db ? $db->query("SELECT * FROM commandes ORDER BY created_at DESC LIMIT 200")->fetchAll() : [];
  $total_cmd = count($commandes);
  $ca = $db ? ($db->query("SELECT COALESCE(SUM(total),0) FROM commandes WHERE statut='payee'")->fetchColumn()) : 0;
  $en_attente = $db ? $db->query("SELECT COUNT(*) FROM commandes WHERE statut='en_attente'")->fetchColumn() : 0;
  $livrees = $db ? $db->query("SELECT COUNT(*) FROM commandes WHERE statut='livree'")->fetchColumn() : 0;
?>
<div class="admin-header">
  <h1>✦ MonShop — Admin</h1>
  <form method="POST" style="display:inline">
    <button name="logout" value="1" style="background:none;border:none;color:rgba(255,255,255,0.5);cursor:pointer;font-size:0.88rem;">
      <i class="fas fa-sign-out-alt"></i> Déconnexion
    </button>
  </form>
</div>
<div class="admin-body">
  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">Total commandes</div>
      <div class="value"><?= $total_cmd ?></div>
    </div>
    <div class="stat-card or">
      <div class="label">CA encaissé</div>
      <div class="value"><?= number_format($ca, 0, ',', ' ') ?> F</div>
    </div>
    <div class="stat-card">
      <div class="label">En attente</div>
      <div class="value"><?= $en_attente ?></div>
    </div>
    <div class="stat-card vert">
      <div class="label">Livrées</div>
      <div class="value"><?= $livrees ?></div>
    </div>
  </div>

  <div class="orders-table-wrap">
    <h2><i class="fas fa-list"></i> Commandes récentes</h2>
    <?php if (empty($commandes)): ?>
      <p style="padding:2rem;color:#888;text-align:center">Aucune commande pour le moment.</p>
    <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Client</th>
          <th>Tel</th>
          <th>Paiement</th>
          <th>Total</th>
          <th>Date</th>
          <th>Statut</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($commandes as $c): ?>
        <tr>
          <td>#<?= $c['id'] ?></td>
          <td><?= htmlspecialchars($c['client_nom']) ?></td>
          <td><?= htmlspecialchars($c['client_tel']) ?></td>
          <td><?= htmlspecialchars($c['mode_paiement']) ?></td>
          <td><strong><?= number_format($c['total'], 0, ',', ' ') ?> F</strong></td>
          <td><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></td>
          <td><span class="badge <?= $c['statut'] ?>"><?= str_replace('_', ' ', $c['statut']) ?></span></td>
          <td>
            <form method="POST" style="display:inline-flex;align-items:center;gap:4px">
              <input type="hidden" name="commande_id" value="<?= $c['id'] ?>">
              <input type="hidden" name="update_statut" value="1">
              <select name="statut" class="statut-select">
                <?php foreach (['en_attente','payee','en_cours','livree','annulee'] as $s): ?>
                  <option value="<?= $s ?>" <?= $c['statut'] === $s ? 'selected' : '' ?>><?= str_replace('_',' ',$s) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn-save">✓</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>
<?php } ?>
</body>
</html>
