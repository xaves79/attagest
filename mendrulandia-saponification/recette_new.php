<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$utilisateur = exigerConnexion();

$stmt = db()->prepare('
    SELECT id, nom, type, est_personnalisee FROM oils
    WHERE est_personnalisee = 0 OR user_id = :user_id
    ORDER BY nom ASC
');
$stmt->execute([':user_id' => $utilisateur['id']]);
$huiles = $stmt->fetchAll();

$titrePage = 'Nouvelle recette';
$pageActive = 'nouvelle';
require __DIR__ . '/includes/layout_header.php';
?>

<div class="entete-page">
    <div>
        <h1>Nouvelle composition</h1>
        <p class="sous-titre">Renseignez vos corps gras et vos paramètres : le calcul se met à jour en direct.</p>
    </div>
</div>

<?php if (!empty($_SESSION['erreur_recette'])): ?>
    <div class="alerte alerte-erreur"><?= e($_SESSION['erreur_recette']) ?></div>
    <?php unset($_SESSION['erreur_recette']); ?>
<?php endif; ?>

<form method="post" action="recette_save.php">
    <div class="grille" style="grid-template-columns: 1.3fr 1fr; align-items:start;">

        <div class="carte">
            <h3>Corps gras (en % du poids total d'huiles)</h3>
            <div style="display:flex;justify-content:space-between;align-items:center;margin:10px 0 16px;">
                <span class="aide" style="margin:0;">Le total doit atteindre 100%</span>
                <span id="total-pourcentage" class="badge badge-attention">0 %</span>
            </div>

            <div id="lignes-huiles"></div>
            <button type="button" id="btn-ajouter-huile" class="btn btn-fantome btn-sm">+ Ajouter un corps gras</button>

            <template id="modele-ligne-huile">
                <div class="ligne-oil-form">
                    <div>
                        <select name="oil_id[]" required>
                            <option value="">— Choisir —</option>
                            <?php foreach ($huiles as $h): ?>
                                <option value="<?= (int) $h['id'] ?>"><?= e($h['nom']) ?><?= $h['est_personnalisee'] ? ' (perso.)' : '' ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <input type="number" step="0.1" min="0" max="100" name="pourcentage[]" placeholder="%" required>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm btn-retirer-huile">Retirer</button>
                </div>
            </template>

            <hr style="border:none;border-top:1px solid var(--bordure);margin:22px 0;">

            <h3>Résultat en direct</h3>
            <div id="resultat-live"><p class="aide">Ajoutez au moins un corps gras pour voir le calcul.</p></div>
        </div>

        <div class="carte">
            <h3>Paramètres de la recette</h3>

            <div class="champ">
                <label for="nom">Nom de la recette</label>
                <input type="text" id="nom" name="nom" required placeholder="ex : Savon karité-coco">
            </div>

            <div class="champ">
                <label for="masse_huiles_g">Poids total des huiles (g)</label>
                <input type="number" step="1" min="1" id="masse_huiles_g" name="masse_huiles_g" value="1000" required>
            </div>

            <div class="champ">
                <label for="type_soude">Type de soude</label>
                <select id="type_soude" name="type_soude">
                    <option value="NaOH">NaOH — savon solide</option>
                    <option value="KOH">KOH — savon liquide/mou</option>
                </select>
            </div>

            <div class="champ">
                <label for="surgraissage_pct">Surgraissage (%)</label>
                <input type="number" step="0.5" min="0" max="30" id="surgraissage_pct" name="surgraissage_pct" value="5" required>
            </div>

            <div class="champ">
                <label for="ratio_eau_soude">Ratio eau : soude</label>
                <input type="number" step="0.1" min="1" max="5" id="ratio_eau_soude" name="ratio_eau_soude" value="2.3" required>
                <p class="aide">2,3 est un ratio courant (lessive à ~30% de concentration).</p>
            </div>

            <div class="champ">
                <label for="notes">Notes (facultatif)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Parfum, colorant, additifs..."></textarea>
            </div>

            <button type="submit" class="btn btn-or" style="width:100%;justify-content:center;">Enregistrer la recette</button>
        </div>

    </div>
</form>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
