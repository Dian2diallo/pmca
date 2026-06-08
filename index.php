<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

// Récupération dynamique des actualités
try {
    $stmt = $pdo->query("SELECT * FROM articles ORDER BY date_publication DESC LIMIT 3");
    $articles = $stmt->fetchAll();
} catch (Exception $e) {
    $articles = [];
}
?>

<!-- 1. HERO SECTION -->
<section class="relative h-[85vh] flex items-center justify-center bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?q=80&w=1920');">
    <div class="text-center text-white px-4 max-w-4xl">
        <h1 class="text-4xl md:text-6xl font-black mb-6 leading-tight">Votre partenaire financier de confiance depuis 1995</h1>
        <p class="text-lg md:text-xl mb-8 font-light text-gray-200">Ensemble, construisons l'avenir économique du Sénégal grâce à des solutions d'épargne et de crédit adaptées à vos projets.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="login.php" class="bg-pamecas hover:bg-pamecas-dark text-white font-bold px-8 py-4 rounded-lg shadow-lg transition duration-300">Demander un crédit</a>
            <a href="credits-individuels.php" class="border-2 border-white hover:bg-white hover:text-gray-900 text-white font-bold px-8 py-4 rounded-lg transition duration-300">Découvrir nos services</a>
        </div>
    </div>
</section>

<!-- 2. SECTION CHIFFRES CLÉS -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="p-6 bg-green-50 rounded-xl text-center border border-green-100 shadow-sm transition transform hover:-translate-y-1">
            <div class="text-4xl font-extrabold text-pamecas mb-2">+500 000</div>
            <div class="text-sm font-semibold text-gray-600 uppercase">Membres de la coopérative</div>
        </div>
        <div class="p-6 bg-green-50 rounded-xl text-center border border-green-100 shadow-sm transition transform hover:-translate-y-1">
            <div class="text-4xl font-extrabold text-pamecas mb-2">+200 Mrds</div>
            <div class="text-sm font-semibold text-gray-600 uppercase">FCFA de crédits octroyés</div>
        </div>
        <div class="p-6 bg-green-50 rounded-xl text-center border border-green-100 shadow-sm transition transform hover:-translate-y-1">
            <div class="text-4xl font-extrabold text-pamecas mb-2">+70</div>
            <div class="text-sm font-semibold text-gray-600 uppercase">Agences au Sénégal</div>
        </div>
        <div class="p-6 bg-green-50 rounded-xl text-center border border-green-100 shadow-sm transition transform hover:-translate-y-1">
            <div class="text-4xl font-extrabold text-pamecas mb-2">95%</div>
            <div class="text-sm font-semibold text-gray-600 uppercase">Taux de remboursement</div>
        </div>
    </div>
</section>

<!-- 3. SECTION SERVICES AVEC IMAGES -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-12">Nos Solutions Financières</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-md border border-gray-100 hover:shadow-xl transition flex flex-col items-center">
                <div class="w-20 h-20 rounded-full overflow-hidden mb-6 shadow-sm border border-gray-100">
                    <img src="https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?q=80&w=150&auto=format&fit=crop" class="w-full h-full object-cover" alt="Épargne sécurisée">
                </div>
                <h3 class="text-xl font-bold mb-3">Épargne sécurisée</h3>
                <p class="text-gray-600">Préparez vos projets sereinement avec des comptes d'épargne rémunérés et flexibles.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-md border border-gray-100 hover:shadow-xl transition flex flex-col items-center">
                <div class="w-20 h-20 rounded-full overflow-hidden mb-6 shadow-sm border border-gray-100">
                    <img src="https://images.unsplash.com/photo-1559526324-4b87b5e36e44?q=80&w=150&auto=format&fit=crop" class="w-full h-full object-cover" alt="Crédits sur-mesure">
                </div>
                <h3 class="text-xl font-bold mb-3">Crédits sur-mesure</h3>
                <p class="text-gray-600">Des financements adaptés pour l'agriculture, l'habitat, l'entreprenariat et le commerce.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-md border border-gray-100 hover:shadow-xl transition flex flex-col items-center">
                <div class="w-20 h-20 rounded-full overflow-hidden mb-6 shadow-sm border border-gray-100">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=150&auto=format&fit=crop" class="w-full h-full object-cover" alt="Micro-Assurance">
                </div>
                <h3 class="text-xl font-bold mb-3">Micro-Assurance</h3>
                <p class="text-gray-600">Protégez votre famille, votre santé et votre activité contre les imprévus du quotidien.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. SECTION ACTUALITÉS DYNAMIQUES -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Dernières Actualités</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if(!empty($articles)): foreach($articles as $article): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100">
                    <img src="<?= htmlspecialchars($article['image_url']) ?>" class="w-full h-48 object-cover" alt="Actualité">
                    <div class="p-6">
                        <span class="bg-green-100 text-pamecas text-xs px-2 py-1 rounded font-bold uppercase"><?= htmlspecialchars($article['categorie']) ?></span>
                        <h3 class="text-lg font-bold mt-2 mb-2 line-clamp-2"><?= htmlspecialchars($article['titre']) ?></h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3"><?= htmlspecialchars($article['extrait']) ?></p>
                        <a href="#" class="text-pamecas font-bold hover:underline text-sm">Lire la suite →</a>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <!-- Secours si la table MySQL n'est pas encore synchronisée -->
                <div class="bg-white rounded-lg shadow border p-6 col-span-3 text-center text-gray-500">
                    Aucun article trouvé en base de données.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>