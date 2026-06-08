<?php include 'includes/header.php'; ?>

<!-- CHARTS.JS CONTRIBUTE -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Carte de Bienvenue -->
        <div class="bg-white rounded-2xl shadow p-6 mb-8 flex flex-col md:flex-row justify-between items-center border-l-8 border-pamecas">
            <div>
                <h1 class="text-2xl font-black text-gray-900">Bienvenue dans votre Espace, Fatou DIOP</h1>
                <p class="text-sm text-gray-500">ID Membre : <span class="font-mono font-bold text-pamecas">PAM-2026-89412</span></p>
            </div>
            <a href="login.php" class="mt-4 md:mt-0 text-red-600 font-bold hover:underline text-sm flex items-center">Déconnexion Sécurisée 🚪</a>
        </div>

        <!-- 4 Métriques Financières -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <span class="text-xs font-bold text-gray-400 uppercase">Solde Épargne</span>
                <p class="text-2xl font-black text-pamecas mt-1">1 450 000 FCFA</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <span class="text-xs font-bold text-gray-400 uppercase">Encours Crédit</span>
                <p class="text-2xl font-black text-amber-600 mt-1">3 200 000 FCFA</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <span class="text-xs font-bold text-gray-400 uppercase">Prochaine Échéance</span>
                <p class="text-xl font-bold text-gray-800 mt-1">12 Juin 2026 (125k)</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <span class="text-xs font-bold text-gray-400 uppercase">Score de Crédit</span>
                <p class="text-2xl font-black text-blue-600 mt-1">Excellent (A+)</p>
            </div>
        </div>

        <!-- Simulateur de Crédit Interactif -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Inputs Formulaire -->
            <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 lg:col-span-1">
                <h3 class="text-lg font-bold mb-4 text-gray-900 border-b pb-2">Simulateur de Crédit</h3>
                <div class="space-y-4" id="simulator-form">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Montant Souhaité (FCFA)</label>
                        <input type="number" id="sim-amount" value="1000000" step="100000" class="mt-1 block w-full px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Durée (Mois)</label>
                        <input type="number" id="sim-duration" value="12" step="1" class="mt-1 block w-full px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Taux d'Intérêt Annuel (Exemple 8%)</label>
                        <input type="text" id="sim-rate" value="8" disabled class="mt-1 block w-full bg-gray-100 px-3 py-2 border rounded-md text-gray-500 font-bold">
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border border-green-100">
                        <div class="text-sm text-gray-600">Mensualité Estimée :</div>
                        <div class="text-xl font-black text-pamecas" id="result-monthly">0 FCFA</div>
                    </div>
                </div>
            </div>

            <!-- Graphique Chart.js Visuel -->
            <div class="bg-white p-6 rounded-2xl shadow border border-gray-100 lg:col-span-2 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold mb-2 text-gray-900">Structure du Coût Total</h3>
                    <p class="text-xs text-gray-500 mb-4">Mise à jour en temps réel selon vos paramètres de simulation.</p>
                </div>
                <div class="w-full max-h-64 flex justify-center">
                    <canvas id="loanChart"></canvas>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- Logique de simulation dynamique JavaScript -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const amountInput = document.getElementById('sim-amount');
    const durationInput = document.getElementById('sim-duration');
    const monthlyOutput = document.getElementById('result-monthly');
    
    // Init Chart.js
    const ctx = document.getElementById('loanChart').getContext('2d');
    let loanChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Capital Principal', 'Intérêts Totaux'],
            datasets: [{
                data: [1000000, 43000],
                backgroundColor: ['#006633', '#f59e0b'],
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    function calculateLoan() {
        const principal = parseFloat(amountInput.value) || 0;
        const duration = parseInt(durationInput.value) || 1;
        const annualRate = 0.08; 
        const monthlyRate = annualRate / 12;

        // Formule de mensualité amortie standard
        let monthly = 0;
        if (monthlyRate === 0) {
            monthly = principal / duration;
        } else {
            monthly = (principal * monthlyRate) / (1 - Math.pow(1 + monthlyRate, -duration));
        }
        
        const totalCost = monthly * duration;
        const totalInterest = totalCost - principal;

        // Update Text
        monthlyOutput.innerText = Math.round(monthly).toLocaleString('fr-FR') + " FCFA";

        // Update Chart
        loanChart.data.datasets[0].data = [principal, Math.max(0, Math.round(totalInterest))];
        loanChart.update();
    }

    amountInput.addEventListener('input', calculateLoan);
    durationInput.addEventListener('input', calculateLoan);
    calculateLoan(); // Lancement initial
});
</script>

<?php include 'includes/footer.php'; ?>