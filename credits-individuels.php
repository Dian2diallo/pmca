<?php include 'includes/header.php'; ?>

<section class="bg-gray-900 text-white py-16 bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?q=80&w=1200');">
    <div class="max-w-5xl mx-auto px-4">
        <span class="text-pamecas font-bold uppercase tracking-wider text-sm">Solutions Financement</span>
        <h1 class="text-3xl md:text-5xl font-black mt-2 mb-4">Crédits Individuels</h1>
        <p class="text-lg text-gray-300 max-w-2xl">Donnez vie à vos projets grâce à un accompagnement financier souple et adapté.</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Pour qui et pourquoi ?</h2>
        <p class="text-gray-600 leading-relaxed mb-4">Le Crédit Individuel PAMECAS est conçu spécifiquement pour les micro-entrepreneurs et salariés du secteur public ou privé.</p>
    </div>

    <!-- CONDITIONS -->
    <h2 class="text-xl font-bold text-gray-900 mb-4">📋 Tableau des conditions générales</h2>
    <div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-100 mb-12">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-700 text-sm font-bold">
                    <th class="p-4">Critère</th>
                    <th class="p-4">Spécifications PAMECAS</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-600 divide-y divide-gray-100">
                <tr>
                    <td class="p-4 font-semibold text-gray-900">Montant accessible</td>
                    <td class="p-4">De 100 000 FCFA à 10 000 000 FCFA</td>
                </tr>
                <tr>
                    <td class="p-4 font-semibold text-gray-900">Durée</td>
                    <td class="p-4">De 3 à 36 mois maximum</td>
                </tr>
                <tr>
                    <td class="p-4 font-semibold text-gray-900">Taux</td>
                    <td class="p-4">8% à 12% annuel selon profil</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="bg-green-50 rounded-2xl p-8 border border-green-100 text-center">
        <h3 class="text-xl font-bold text-pamecas-dark mb-4">Prêt à démarrer votre projet ?</h3>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="dashboard.php" class="bg-pamecas hover:bg-pamecas-dark text-white font-bold px-6 py-3 rounded-lg shadow transition">🧮 Simuler mon crédit</a>
            <a href="login.php" class="bg-white text-gray-900 border font-bold px-6 py-3 rounded-lg shadow-sm transition">Faire une demande</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>