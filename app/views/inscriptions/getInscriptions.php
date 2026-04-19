<?php
/**
 * Vue inscriptions/getInscriptions.php — Mes inscriptions
 *
 * Affiche la liste des conférences auxquelles le participant connecté est inscrit.
 * Accessible uniquement aux participants authentifiés.
 *
 * Si aucune inscription n'est trouvée, affiche un message informatif.
 *
 * Variables attendues (fournies par InscriptionsController::getInscriptions()) :
 *   $inscriptions (array) — Tableau des conférences inscrites, chaque élément contient :
 *                           description, horaire, salle, intervenant['prenom'], intervenant['nom']
 */
?>
<h1>Mes inscriptions</h1>

<?php if (!empty($inscriptions)): ?>
    <!-- Tableau des conférences auxquelles le participant est inscrit -->
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Conférence</th>
                <th>Date / Heure</th>
                <th>Salle</th>
                <th>Intervenant</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inscriptions as $inscription): ?>
                <tr>
                    <td><?= htmlspecialchars($inscription['description']) ?></td>
                    <td><?= htmlspecialchars($inscription['horaire']) ?></td>
                    <td><?= htmlspecialchars($inscription['salle']) ?></td>
                    <td><?= htmlspecialchars($inscription['intervenant']['prenom'] . ' ' . $inscription['intervenant']['nom']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Vous n'êtes inscrit à aucune conférence pour le moment.</p>
<?php endif; ?>
