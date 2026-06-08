<?php
// 1. Initialisation de la session et de la base de données
session_start();
require_once 'config/db.php';

// Si l'utilisateur est déjà connecté, on le redirige directement vers le tableau de bord
if (isset($_SESSION['membre_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// 2. Traitement des formulaires de soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- CAS A : CONNEXION ---
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (!empty($email) && !empty($password)) {
            try {
                // Recherche du membre par email
                $stmt = $pdo->prepare("SELECT * FROM membres WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                // Vérification du mot de passe (haché en BDD)
                if ($user && password_verify($password, $user['mot_de_passe'])) {
                    // Fixation des variables de session globales
                    $_SESSION['membre_id'] = $user['id'];
                    $_SESSION['nom'] = $user['nom'];
                    $_SESSION['prenom'] = $user['prenom'];
                    $_SESSION['numero_membre'] = $user['numero_membre'];

                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = "Identifiants incorrects. Veuillez réessayer.";
                }
            } catch (Exception $e) {
                $error = "Une erreur système est survenue.";
            }
        } else {
            $error = "Veuillez remplir tous les champs.";
        }
    }

    // --- CAS B : INSCRIPTION ---
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $cni = trim($_POST['cni']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (!empty($nom) && !empty($prenom) && !empty($cni) && !empty($email) && !empty($password)) {
            try {
                // Vérifier si l'email existe déjà
                $check = $pdo->prepare("SELECT id FROM membres WHERE email = ?");
                $check->execute([$email]);
                
                if ($check->fetch()) {
                    $error = "Cette adresse email est déjà associée à un compte.";
                } else {
                    // Hachage sécurisé du mot de passe
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                    // Génération aléatoire d'un numéro de membre institutionnel PAMECAS
                    $numeroMembre = "PAM-2026-" . rand(10000, 99999);

                    // Insertion du nouveau membre
                    $insert = $pdo->prepare("INSERT INTO membres (nom, prenom, cni, email, mot_de_passe, numero_membre) VALUES (?, ?, ?, ?, ?, ?)");
                    $insert->execute([$nom, $prenom, $cni, $email, $hashedPassword, $numeroMembre]);

                    $success = "Votre compte coopérative a été créé ! Connectez-vous dès maintenant.";
                }
            } catch (Exception $e) {
                $error = "Erreur lors de la création du compte : " . $e->getMessage();
            }
        } else {
            $error = "Veuillez remplir tous les champs du formulaire d'inscription.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4" x-data="{ tab: '<?= (!empty($success) || isset($_POST['action']) && $_POST['action'] === 'register') ? 'register' : 'login' ?>' }">
    <div class="max-w-md w-full space-y-6 bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
        
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded text-sm mb-4">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded text-sm mb-4">
                ✅ <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <div class="flex border-b border-gray-200 mb-6">
            <button @click="tab = 'login'" :class="tab === 'login' ? 'border-pamecas text-pamecas' : 'border-transparent text-gray-500'" class="w-1/2 pb-4 font-bold border-b-2 text-center transition">
                Connexion
            </button>
            <button @click="tab = 'register'" :class="tab === 'register' ? 'border-pamecas text-pamecas' : 'border-transparent text-gray-500'" class="w-1/2 pb-4 font-bold border-b-2 text-center transition">
                Créer un compte
            </button>
        </div>

        <div x-show="tab === 'login'">
            <form action="login.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="login">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Adresse Email</label>
                    <input type="email" name="email" value="<?= isset($_POST['email']) && $_POST['action'] === 'login' ? htmlspecialchars($_POST['email']) : '' ?>" required class="mt-1 block w-full px-4 py-2 border rounded-md focus:ring-pamecas focus:border-pamecas">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <input type="password" name="password" required class="mt-1 block w-full px-4 py-2 border rounded-md focus:ring-pamecas focus:border-pamecas">
                </div>

                <button type="submit" class="w-full bg-pamecas hover:bg-pamecas-dark text-white font-bold py-2.5 px-4 rounded-md shadow transition duration-200">
                    Se connecter à mon espace
                </button>
            </form>
        </div>

        <div x-show="tab === 'register'" style="display: none;">
            <form action="login.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="register">
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom</label>
                        <input type="text" name="nom" value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>" required class="mt-1 block w-full px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prénom</label>
                        <input type="text" name="prenom" value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>" required class="mt-1 block w-full px-3 py-2 border rounded-md">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Numéro de CNI / Passeport</label>
                    <input type="text" name="cni" value="<?= isset($_POST['cni']) ? htmlspecialchars($_POST['cni']) : '' ?>" required class="mt-1 block w-full px-3 py-2 border rounded-md" placeholder="Ex: 1 250 1990 12345">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Adresse Email</label>
                    <input type="email" name="email" value="<?= isset($_POST['email']) && $_POST['action'] === 'register' ? htmlspecialchars($_POST['email']) : '' ?>" required class="mt-1 block w-full px-3 py-2 border rounded-md">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Créer un mot de passe</label>
                    <input type="password" name="password" required class="mt-1 block w-full px-3 py-2 border rounded-md" placeholder="Minimum 6 caractères">
                </div>

                <button type="submit" class="w-full bg-pamecas hover:bg-pamecas-dark text-white font-bold py-2.5 px-4 rounded-md shadow transition duration-200">
                    Valider mon inscription coopérative
                </button>
            </form>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>