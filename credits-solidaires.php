<?php include 'includes/header.php'; ?>

<section class="bg-gray-900 text-white py-16 bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1531482615713-2afd69097998?q=80&w=1200');">
    <div class="max-w-5xl mx-auto px-4">
        <span class="text-pamecas font-bold uppercase tracking-wider text-sm">Financement Collectif</span>
        <h1 class="text-3xl md:text-5xl font-black mt-2 mb-4">Crédits Solidaires & Groupements</h1>
        <p class="text-lg text-gray-300 max-w-2xl">Levier d'émancipation économique basé sur la confiance mutuelle et la caution solidaire d'un groupe.</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Le principe de la caution solidaire</h2>
            <p class="text-gray-600 leading-relaxed mb-6">Destiné principalement aux groupements de femmes, GIE et associations locales, ce crédit permet d'obtenir un financement sans garantie matérielle lourde. C'est le groupe qui se porte garant du remboursement de chaque membre.</p>
            
            <h3 class="font-bold text-lg mb-2 text-pamecas">Conditions d'accès</h3>
            <ul class="list-disc pl-5 text-gray-600 space-y-2 text-sm">
                <li>Être constitué en groupement homogène de 3 à 5 personnes minimum.</li>
                <li>Disposer d'un compte collectif ouvert auprès d'une caisse PAMECAS.</li>
                <li>Réunions régulières d’éducation financière obligatoires avant l'octroi.</li>
            </ul>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center">
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=300" class="w-full h-48 object-cover rounded-xl mb-4" alt="Solidarité">
            <span class="text-sm text-gray-500">Montant Max : 2 000 000 FCFA par membre</span>
        </div>
    </div>
    
    <div class="bg-green-50 rounded-xl p-6 text-center border border-green-100">
        <a href="login.php" class="bg-pamecas hover:bg-pamecas-dark text-white font-bold px-6 py-3 rounded-lg transition inline-block">Faire une demande de crédit solidaire</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>