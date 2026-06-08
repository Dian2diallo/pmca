<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAMECAS - Votre partenaire financier de confiance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pamecas: '#006633',
                        'pamecas-dark': '#004d26',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .dropdown:hover .dropdown-menu { display: block; }
    </style>
</head>
<body class="font-sans bg-gray-50 text-gray-800">

    <div class="bg-pamecas-dark text-white text-xs py-2 px-4 flex justify-between items-center">
        <div>📍 Siège Social, Dakar, Sénégal | 📞 +221 33 859 00 00</div>
        <div>
            <a href="login.php" class="bg-white text-pamecas font-bold px-3 py-1 rounded shadow hover:bg-gray-100 transition">
                🔐 Mon espace PME
            </a>
        </div>
    </div>

    <header class="bg-white shadow-md sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <div class="flex-shrink-0 flex items-center">
                    <a href="index.php" class="flex items-center space-x-3">
                        <div class="w-14 h-10 overflow-hidden rounded shadow-sm border border-gray-100">
                            <img src="/assets/img/logo.jpg" class="w-full h-full object-cover" alt="PAMECAS Sénégal">
                        </div>
                        <span class="text-2xl font-black text-pamecas tracking-wider">PAMECAS</span>
                    </a>
                </div>

                <nav class="hidden md:flex space-x-1 items-center text-sm font-medium text-gray-700">
                    <a href="index.php" class="hover:text-pamecas px-2 py-1">Accueil</a>
                    <span class="text-gray-300">|</span>
                    
                    <div class="relative dropdown py-4">
                        <button class="hover:text-pamecas px-2 focus:outline-none flex items-center">
                            Financement <span class="ml-1 text-xs">▾</span>
                        </button>
                        <div class="absolute hidden dropdown-menu bg-white shadow-xl rounded-md mt-2 py-2 w-52 border border-gray-100 left-0">
                            <a href="credits-individuels.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Crédits individuels</a>
                            <a href="credits-solidaires.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Crédits solidaires</a>
                            <a href="credit-habitat.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Crédit habitat</a>
                            <a href="credit-agricole.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Crédit agricole</a>
                            <a href="leasing.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Leasing / Location-vente</a>
                        </div>
                    </div>
                    <span class="text-gray-300">|</span>

                    <div class="relative dropdown py-4">
                        <button class="hover:text-pamecas px-2 focus:outline-none flex items-center">
                            Acteurs <span class="ml-1 text-xs">▾</span>
                        </button>
                        <div class="absolute hidden dropdown-menu bg-white shadow-xl rounded-md mt-2 py-2 w-52 border border-gray-100 left-0">
                            <a href="membres-individuels.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Membres individuels</a>
                            <a href="pme-entreprises.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">PME & Entreprises</a>
                            <a href="groupements-associations.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Groupements & Associations</a>
                            <a href="partenaires.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Partenaires institutionnels</a>
                        </div>
                    </div>
                    <span class="text-gray-300">|</span>

                    <a href="formations.php" class="hover:text-pamecas px-2 py-1">Formations</a>
                    <span class="text-gray-300">|</span>

                    <div class="relative dropdown py-4">
                        <button class="hover:text-pamecas px-2 focus:outline-none flex items-center">
                            Documentation <span class="ml-1 text-xs">▾</span>
                        </button>
                        <div class="absolute hidden dropdown-menu bg-white shadow-xl rounded-md mt-2 py-2 w-52 border border-gray-100 left-0">
                            <a href="rapports-annuels.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Rapports annuels</a>
                            <a href="formulaires.php" class="block px-4 py-2 hover:bg-green-50 hover:text-pamecas">Formulaires à télécharger</a>
                        </div>
                    </div>
                    <span class="text-gray-300">|</span>

                    <a href="actualites.php" class="hover:text-pamecas px-2 py-1">Actualités</a>
                    <span class="text-gray-300">|</span>

                    <a href="contact.php" class="hover:text-pamecas px-2 py-1">Contact</a>
                </nav>

                <div class="hidden md:block">
                    <a href="dashboard.php" class="bg-pamecas text-white px-5 py-2.5 rounded-full font-semibold flex items-center space-x-2 shadow-lg hover:bg-pamecas-dark transition duration-300 transform hover:-translate-y-0.5">
                        <span>✦ Explorer les opportunités</span>
                    </a>
                </div>

                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 hover:text-pamecas focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileMenuOpen" class="md:hidden bg-white border-t border-gray-100 px-4 pt-2 pb-4 space-y-1 shadow-lg" style="display: none;">
            <a href="index.php" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-green-50 hover:text-pamecas">Accueil</a>
            <a href="credits-individuels.php" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-green-50 hover:text-pamecas">Crédits Individuels</a>
            <a href="formations.php" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-green-50 hover:text-pamecas">Formations</a>
            <a href="actualites.php" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-green-50 hover:text-pamecas">Actualités</a>
            <a href="contact.php" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-green-50 hover:text-pamecas">Contact</a>
            <a href="login.php" class="block text-center mt-4 bg-pamecas text-white px-4 py-2 rounded-md">🔐 Mon Espace PME</a>
        </div>
    </header>