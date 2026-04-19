<?php
/**
 * Vue conference/list.php — Liste des conférences
 *
 * Affiche la liste de toutes les conférences disponibles, avec :
 *   - Un filtre par séminaire via une liste déroulante (soumission automatique)
 *   - Un tableau récapitulatif : description, intervenant, salle, horaire, séminaire
 *   - Un bouton "S'inscrire" pour chaque conférence (participants connectés uniquement)
 *   - Un lien "Connexion Requise" pour les visiteurs non connectés
 *
 * Variables attendues (fournies par ConferenceController::list()) :
 *   $Conferences (array) — Tableau de conférences (chaque conférence contient
 *                          id, description, salle, horaire, intervenant[], seminaire[])
 *   $Seminaires  (array) — Tableau de séminaires pour la liste déroulante de filtrage
 *
 * L'inscription est envoyée en POST vers index.php?c=conference&a=inscrire
 * avec les champs cachés conference_id et participant_id.
 */
?>

<!-- Formulaire de filtre par séminaire — soumission automatique au changement -->
<form method="GET" action="index.php">
    <input type="hidden" name="c" value="conference">
    <input type="hidden" name="a" value="list">

    <label for="seminaire_id">Filtrer par séminaire :</label>
    <select name="seminaire_id" id="seminaire_id" onchange="this.form.submit()">
        <option value="">-- Tous les séminaires --</option>
        <?php foreach ($Seminaires as $seminaire): ?>
            <?php
                // Maintien de la sélection active après rechargement de la page
                $selected = (isset($_GET['seminaire_id']) && $_GET['seminaire_id'] == $seminaire['id']) ? 'selected' : '';
            ?>
            <option value="<?= $seminaire['idSeminaire'] ?>" <?= $selected ?>>
                <?= htmlspecialchars($seminaire['intitule']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<!-- Tableau des conférences -->
<table>
    <thead>
        <tr>
            <th>Description</th>
            <th>Intervenant</th>
            <th>Salle</th>
            <th>Horaire</th>
            <th>Séminaire</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($Conferences as $conference): ?>
            <tr>
                <td><?= htmlspecialchars($conference['description']) ?></td>
                <td><?= htmlspecialchars($conference['intervenant']['prenom'] . ' ' . $conference['intervenant']['nom']) ?></td>
                <td><?= htmlspecialchars($conference['salle']) ?></td>
                <td><?= htmlspecialchars($conference['horaire']) ?></td>
                <td><?= htmlspecialchars($conference['seminaire']['intitule']) ?></td>
                <td>
                    <?php if (empty($_SESSION['participant'])): ?>
                        <!-- Visiteur non connecté : invitation à se connecter -->
                        <a href='index.php?c=auth&a=login'>Connexion Requise</a>
                    <?php else: ?>
                        <!-- Participant connecté : bouton d'inscription -->
                        <form action='index.php?c=conference&a=inscrire' method='POST'>
                            <!-- ID de la conférence ciblée -->
                            <input type='hidden' name='conference_id' value='<?= $conference['id'] ?>'/>
                            <!-- ID du participant depuis la session -->
                            <input type='hidden' name='participant_id' value='<?= $_SESSION['participant_id'] ?>'/>
                            <button type='submit' name='inscrire'>S'inscrire</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
