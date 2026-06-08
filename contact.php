<?php include 'includes/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h1 class="text-3xl md:text-5xl font-black text-gray-900">Contactez PAMECAS</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
        <!-- COORDONNÉES -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
            <h3 class="text-lg font-bold text-gray-900 border-b pb-2">Nos Coordonnées</h3>
            <div>
                <h4 class="font-bold text-pamecas text-sm uppercase">Siège Social</h4>
                <p class="text-gray-600 text-sm mt-1">Immeuble PAMECAS, Mermoz Pyrotechnie, Dakar, Sénégal.</p>
            </div>
            <div>
                <h4 class="font-bold text-pamecas text-sm uppercase">Téléphone</h4>
                <p class="text-gray-600 text-sm mt-1">+221 33 859 00 00</p>
            </div>
        </div>

        <!-- FORMULAIRE -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2">
            <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-6">Envoyer un message</h3>
            <form action="#" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nom Complet</label>
                    <input type="text" required class="mt-1 block w-full px-4 py-2 border rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Sujet</label>
                    <select class="mt-1 block w-full px-4 py-2 border rounded-md bg-white">
                        <option value="credit">Crédit</option>
                        <option value="epargne">Épargne</option>
                        <option value="reclamation">Réclamation</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Message</label>
                    <textarea rows="4" required class="mt-1 block w-full px-4 py-2 border rounded-md"></textarea>
                </div>
                <button type="submit" class="w-full bg-pamecas hover:bg-pamecas-dark text-white font-bold py-3 px-4 rounded-md shadow transition">Envoyer</button>
            </form>
        </div>
    </div>

    <!-- MAPS -->
    <div class="w-full h-96 rounded-2xl overflow-hidden shadow-sm border border-gray-200">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3859.222384210642!2d-17.4725063!3d14.6999231!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xec172b535fa1501%3A0x63a8a3a9df8e3f9a!2sMermoz%2C%20Dakar%2C%20S%C3%A9n%C3%A9gal!5e0!3m2!1sfr!2sfr!4v1710000000000!5m2!1sfr!2sfr" class="w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
    </div>
</div>

<?php include 'includes/footer.php'; ?>