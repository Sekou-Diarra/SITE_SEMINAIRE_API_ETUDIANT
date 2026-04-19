<?php
/**
 * Vue auth/login.php — Formulaire de connexion
 *
 * Affiche le formulaire de connexion pour les participants.
 * Si la variable $error est définie par AuthController::login(),
 * elle est affichée avant le formulaire.
 *
 * Variables attendues :
 *   $error (string|null) — Message d'erreur en cas d'échec de connexion
 *
 * Soumission : POST vers index.php?c=auth&a=login
 */
?>

<?php if (!empty($error)): ?>
    <!-- Message d'erreur retourné par l'API (ex: identifiants incorrects) -->
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<h2>Connexion</h2>
<form action="" method="POST">
    <label for="mail">Email :</label>
    <input type="email" name="mail" id="mail" required/>

    <label for="password">Mot de passe :</label>
    <input type="password" name="password" id="password" required/>

    <button type="submit" name="CONNEXION">CONNEXION</button>
</form>

<p>
    Pas encore inscrit ?
    <a href="index.php?c=auth&a=register">Inscrivez-vous</a>
</p>
