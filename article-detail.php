<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$article = null;

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
}

if (!$article) {
    // Article de secours si ID non trouvé
    $article = [
        'titre' => 'Publication officielle PAMECAS',
        'categorie' => 'Information',
        'extrait' => 'Contenu indisponible.',
        'image_url' => 'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?q=80&w=1200',
        'date_publication' => '2026-06-07'
    ];
}
?>

<article class="max-w-4xl mx-auto px-4 py-12">
    <span class="bg-green-100 text-pamecas text-xs font-bold px-3 py-1 rounded uppercase"><?= htmlspecialchars($article['categorie']) ?></span>
    <h1 class="text-3xl md:text-5xl font-black text-gray-900 mt-3 mb-4"><?= htmlspecialchars($article['titre']) ?></h1>
    <p class="text-xs text-gray-400 mb-6">Publié le <?= date('d/m/Y', strtotime($article['date_publication'])) ?> | Par Direction PAMECAS</p>
    
    <img src="<?= htmlspecialchars($article['image_url']) ?>" class="w-full h-96 object-cover rounded-2xl mb-8" alt="Illustration">
    
    <div class="prose max-w-none text-gray-700 text-lg leading-relaxed space-y-6">
        <p><?= nl2br(htmlspecialchars($article['extrait'])) ?></p>
        <p>L'Union des Caisses d'Épargne et de Crédit PAMECAS continue de déployer ses efforts structurels sur l'ensemble du territoire sénégalais pour assurer l'accès continu de ses membres aux services essentiels.</p>
    </div>
</article>

<?php include 'includes/footer.php'; ?>