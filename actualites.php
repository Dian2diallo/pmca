<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

try {
    $stmt = $pdo->query("SELECT * FROM articles ORDER BY date_publication DESC");
    $articles = $stmt->fetchAll();
} catch (Exception $e) {
    $articles = [];
}
?>

<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-black text-gray-900 mb-8 text-center">Toutes les actualités du réseau PAMECAS</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php if(!empty($articles)): foreach($articles as $article): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 flex flex-col justify-between">
                <div>
                    <img src="<?= htmlspecialchars($article['image_url']) ?>" class="w-full h-48 object-cover" alt="Article image">
                    <div class="p-6">
                        <span class="bg-green-100 text-pamecas text-xs font-bold px-2 py-1 rounded uppercase"><?= htmlspecialchars($article['categorie']) ?></span>
                        <h3 class="font-bold text-lg mt-2 mb-2 text-gray-900"><?= htmlspecialchars($article['titre']) ?></h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3"><?= htmlspecialchars($article['extrait']) ?></p>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <a href="article-detail.php?id=<?= $article['id'] ?>" class="text-pamecas font-bold hover:underline text-sm">Lire l'article complet →</a>
                </div>
            </div>
        <?php endforeach; else: ?>
            <p class="text-center text-gray-500 col-span-3">Aucune actualité publiée pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>