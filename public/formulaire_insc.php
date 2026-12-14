<?php
require __DIR__ . '/../src/bdd/connexion.php';

$titrePage = 'Créer un compte';
$erreurs = [];
$nom = $prenom = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';

    if ($nom === '' || $prenom === '') {
        $erreurs[] = 'Le nom et le prénom sont obligatoires.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L\'adresse e-mail n\'est pas valide.';
    }
    if (strlen($mdp) < 8) {
        $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
    }

    if (count($erreurs) === 0) {
        $pdo = connecterBase();

        $verif = $pdo->prepare('SELECT id FROM compte WHERE email = :email');
        $verif->execute(['email' => $email]);

        if ($verif->fetch()) {
            $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $ajout = $pdo->prepare(
                'INSERT INTO compte (nom, prenom, email, mot_de_passe)
                 VALUES (:nom, :prenom, :email, :mdp)'
            );
            $ajout->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mdp' => $hash,
            ]);
            header('Location: connexion.php?cree=1');
            exit;
        }
    }
}

require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5" style="max-width: 480px;">
        <h1>Créer un compte</h1>

        <?php foreach ($erreurs as $erreur): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endforeach; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label" for="nom">Nom</label>
                <input class="form-control" type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="prenom">Prénom</label>
                <input class="form-control" type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Adresse e-mail</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="mot_de_passe">Mot de passe</label>
                <input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            <button class="btn btn-primary" type="submit">Créer mon compte</button>
        </form>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>