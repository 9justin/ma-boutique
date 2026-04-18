<?php
// ===== CONFIG BASE DE DONNÉES =====
define('DB_HOST', 'localhost');
define('DB_NAME', 'monshop_db');
define('DB_USER', 'root');       // ← Changez selon votre config
define('DB_PASS', '');           // ← Changez selon votre config

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); exit();
}

// ===== CONNEXION =====
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Connexion DB échouée']);
            exit();
        }
    }
    return $pdo;
}

// ===== ROUTEUR =====
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'creer_commande':    creerCommande();    break;
    case 'liste_commandes':   listeCommandes();   break;
    case 'detail_commande':   detailCommande();   break;
    case 'update_statut':     updateStatut();     break;
    case 'stats':             getStats();         break;
    default:
        echo json_encode(['success' => false, 'error' => 'Action inconnue']);
}

// ===== CRÉER COMMANDE =====
function creerCommande() {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || empty($data['articles'])) {
        echo json_encode(['success' => false, 'error' => 'Données manquantes']);
        return;
    }

    $db = getDB();
    $total = array_sum(array_map(fn($a) => $a['prix'] * $a['qte'], $data['articles']));

    $stmt = $db->prepare("INSERT INTO commandes 
        (client_nom, client_tel, mode_paiement, total, statut, created_at)
        VALUES (?, ?, ?, ?, 'en_attente', NOW())");
    $stmt->execute([
        $data['client_nom'] ?? 'Client WhatsApp',
        $data['client_tel'] ?? '',
        $data['mode_paiement'] ?? '',
        $total
    ]);
    $commande_id = $db->lastInsertId();

    $stmtItem = $db->prepare("INSERT INTO commande_articles 
        (commande_id, produit_id, produit_nom, prix_unitaire, quantite)
        VALUES (?, ?, ?, ?, ?)");
    foreach ($data['articles'] as $art) {
        $stmtItem->execute([
            $commande_id,
            $art['id'],
            $art['nom'],
            $art['prix'],
            $art['qte']
        ]);
    }

    echo json_encode([
        'success' => true,
        'commande_id' => $commande_id,
        'message' => "Commande #{$commande_id} créée avec succès"
    ]);
}

// ===== LISTE COMMANDES (admin) =====
function listeCommandes() {
    // Vérification basique admin
    if (!verifierAdmin()) return;
    $db = getDB();
    $stmt = $db->query("SELECT * FROM commandes ORDER BY created_at DESC LIMIT 100");
    echo json_encode(['success' => true, 'commandes' => $stmt->fetchAll()]);
}

// ===== DÉTAIL COMMANDE =====
function detailCommande() {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { echo json_encode(['success' => false, 'error' => 'ID manquant']); return; }

    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM commandes WHERE id = ?");
    $stmt->execute([$id]);
    $commande = $stmt->fetch();

    $stmtA = $db->prepare("SELECT * FROM commande_articles WHERE commande_id = ?");
    $stmtA->execute([$id]);
    $articles = $stmtA->fetchAll();

    echo json_encode(['success' => true, 'commande' => $commande, 'articles' => $articles]);
}

// ===== MISE À JOUR STATUT =====
function updateStatut() {
    if (!verifierAdmin()) return;
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id'] ?? 0);
    $statuts_valides = ['en_attente', 'payee', 'en_cours', 'livree', 'annulee'];
    $statut = in_array($data['statut'] ?? '', $statuts_valides) ? $data['statut'] : null;

    if (!$id || !$statut) { echo json_encode(['success' => false, 'error' => 'Données invalides']); return; }

    $db = getDB();
    $stmt = $db->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
    $stmt->execute([$statut, $id]);
    echo json_encode(['success' => true, 'message' => "Statut mis à jour : {$statut}"]);
}

// ===== STATISTIQUES =====
function getStats() {
    if (!verifierAdmin()) return;
    $db = getDB();
    $stats = [
        'total_commandes' => $db->query("SELECT COUNT(*) FROM commandes")->fetchColumn(),
        'ca_total'        => $db->query("SELECT SUM(total) FROM commandes WHERE statut='payee'")->fetchColumn() ?? 0,
        'en_attente'      => $db->query("SELECT COUNT(*) FROM commandes WHERE statut='en_attente'")->fetchColumn(),
        'livrees'         => $db->query("SELECT COUNT(*) FROM commandes WHERE statut='livree'")->fetchColumn(),
    ];
    echo json_encode(['success' => true, 'stats' => $stats]);
}

// ===== VÉRIFICATION ADMIN BASIQUE =====
function verifierAdmin() {
    $key = $_GET['key'] ?? $_SERVER['HTTP_X_ADMIN_KEY'] ?? '';
    if ($key !== 'ADMIN_SECRET_MONSHOP_2025') {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Accès non autorisé']);
        return false;
    }
    return true;
}
?>
