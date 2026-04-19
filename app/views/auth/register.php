<?php
/**
 * Vue auth/register.php — Formulaire d'inscription d'un participant
 *
 * Affiche le formulaire permettant à un représentant de municipalité
 * de créer un compte pour accéder aux inscriptions aux conférences.
 * Le message de retour (succès ou erreur) est affiché par le contrôleur
 * avant l'inclusion de cette vue.
 *
 * Soumission : POST vers index.php?c=auth&a=register
 * Champs requis : nom, prenom, profession, ville, mail, password
 */
?>

<h2>Créer un compte participant</h2>
<form action='' method='POST'>
    <label for='nom'>Nom :</label>
    <input type='text' name='nom' id='nom' required/>

    <label for='prenom'>Prénom :</label>
    <input type='text' name='prenom' id='prenom' required/>

    <label for='profession'>Profession :</label>
    <input type='text' name='profession' id='profession' required/>

    <label for='ville'>Ville :</label>
    <input type='text' name='ville' id='ville' required/>

    <label for='mail'>Email :</label>
    <input type='email' name='mail' id='mail' required/>

    <label for='password'>Mot de passe :</label>
    <input type='password' name='password' id='password' required/>

    <button type='submit' name='AJOUTER'>S'inscrire</button>
</form>

<p>
    Déjà inscrit ?
    <a href="index.php?c=auth&a=login">Se connecter</a>
</p>
