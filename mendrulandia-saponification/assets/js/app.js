/**
 * Comportements dynamiques : formulaire de recette (ajout de corps gras,
 * calcul en direct via api/calculer.php) et rendu des graphiques Chart.js
 * sur la page de détail d'une recette.
 */

document.addEventListener('DOMContentLoaded', function () {
    initFormulaireRecette();
    initGraphiquesRecette();
});

function initFormulaireRecette() {
    const conteneur = document.getElementById('lignes-huiles');
    if (!conteneur) return;

    const modele = document.getElementById('modele-ligne-huile');
    const btnAjouter = document.getElementById('btn-ajouter-huile');
    const zoneResultat = document.getElementById('resultat-live');

    function ajouterLigne() {
        const clone = modele.content.cloneNode(true);
        conteneur.appendChild(clone);
        attacherEcouteurs();
        recalculer();
    }

    function attacherEcouteurs() {
        conteneur.querySelectorAll('select, input').forEach(function (champ) {
            champ.removeEventListener('input', recalculer);
            champ.addEventListener('input', recalculer);
        });
        conteneur.querySelectorAll('.btn-retirer-huile').forEach(function (btn) {
            btn.onclick = function () {
                btn.closest('.ligne-oil-form').remove();
                recalculer();
            };
        });
    }

    function recalculer() {
        const lignes = [];
        conteneur.querySelectorAll('.ligne-oil-form').forEach(function (ligne) {
            const oilId = ligne.querySelector('select').value;
            const pourcentage = parseFloat(ligne.querySelector('input').value || '0');
            if (oilId && pourcentage > 0) {
                lignes.push({ oil_id: oilId, pourcentage: pourcentage });
            }
        });

        const totalPourcentage = lignes.reduce((s, l) => s + l.pourcentage, 0);
        const badgeTotal = document.getElementById('total-pourcentage');
        if (badgeTotal) {
            badgeTotal.textContent = totalPourcentage.toFixed(1) + ' %';
            badgeTotal.className = 'badge ' + (Math.abs(totalPourcentage - 100) < 0.5 ? 'badge-ok' : 'badge-attention');
        }

        if (lignes.length === 0) {
            zoneResultat.innerHTML = '<p class="aide">Ajoutez au moins un corps gras pour voir le calcul.</p>';
            return;
        }

        const params = new URLSearchParams();
        params.set('lignes', JSON.stringify(lignes));
        params.set('masse_huiles_g', document.getElementById('masse_huiles_g').value || '1000');
        params.set('surgraissage_pct', document.getElementById('surgraissage_pct').value || '5');
        params.set('type_soude', document.getElementById('type_soude').value || 'NaOH');
        params.set('ratio_eau_soude', document.getElementById('ratio_eau_soude').value || '2.3');

        fetch('api/calculer.php?' + params.toString())
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.erreur) {
                    zoneResultat.innerHTML = '<p class="alerte alerte-erreur">' + data.erreur + '</p>';
                    return;
                }
                afficherResultatLive(data);
            })
            .catch(function () {
                zoneResultat.innerHTML = '<p class="alerte alerte-erreur">Erreur de calcul.</p>';
            });
    }

    function afficherResultatLive(d) {
        let html = '';
        html += '<div class="grille grille-3" style="margin-bottom:18px;">';
        html += statTile(d.soude_g + ' g', d.type_soude);
        html += statTile(d.eau_g + ' g', 'Eau');
        html += statTile(d.poids_total_g + ' g', 'Poids total pâte');
        html += '</div>';

        html += '<div class="grille grille-2">';
        for (const cle in d.plages) {
            const val = d.indices[cle];
            const plage = d.plages[cle];
            const horsPlage = val < plage.min || val > plage.max;
            const pos = Math.max(0, Math.min(100, (val / (plage.max * 1.6)) * 100));
            const posMin = Math.max(0, Math.min(100, (plage.min / (plage.max * 1.6)) * 100));
            const largeurCible = Math.max(0, Math.min(100, (plage.max / (plage.max * 1.6)) * 100)) - posMin;
            html += '<div class="jauge">' +
                '<div class="ligne-jauge"><strong>' + plage.label + '</strong><span>' + val + ' <small style="color:#8a877c">(cible ' + plage.min + '–' + plage.max + ')</small></span></div>' +
                '<div class="piste">' +
                '<div class="plage-cible" style="left:' + posMin + '%;width:' + largeurCible + '%"></div>' +
                '<div class="curseur' + (horsPlage ? ' hors-plage' : '') + '" style="left:' + pos + '%"></div>' +
                '</div></div>';
        }
        html += '</div>';

        zoneResultat.innerHTML = html;
    }

    function statTile(valeur, libelle) {
        return '<div class="carte stat" style="box-shadow:none;padding:14px 16px;">' +
            '<div class="valeur">' + valeur + '</div><div class="libelle">' + libelle + '</div></div>';
    }

    btnAjouter.addEventListener('click', ajouterLigne);
    document.querySelectorAll('#masse_huiles_g, #surgraissage_pct, #type_soude, #ratio_eau_soude').forEach(function (c) {
        c.addEventListener('input', recalculer);
    });

    // Première ligne par défaut
    ajouterLigne();
}

function initGraphiquesRecette() {
    const canvasRadar = document.getElementById('graphique-radar');
    if (!canvasRadar || typeof Chart === 'undefined') return;

    const donnees = JSON.parse(document.getElementById('donnees-recette').textContent);

    new Chart(canvasRadar, {
        type: 'radar',
        data: {
            labels: donnees.labels,
            datasets: [
                {
                    label: 'Cette recette',
                    data: donnees.valeurs,
                    backgroundColor: 'rgba(47, 93, 69, 0.18)',
                    borderColor: '#2f5d45',
                    pointBackgroundColor: '#2f5d45',
                },
                {
                    label: 'Cible idéale (moyenne)',
                    data: donnees.cibles,
                    backgroundColor: 'rgba(201, 154, 59, 0.12)',
                    borderColor: '#c99a3b',
                    pointBackgroundColor: '#c99a3b',
                    borderDash: [4, 4],
                },
            ],
        },
        options: {
            scales: { r: { beginAtZero: true, suggestedMax: donnees.max } },
            plugins: { legend: { position: 'bottom' } },
        },
    });

    const canvasBarres = document.getElementById('graphique-barres');
    if (canvasBarres) {
        new Chart(canvasBarres, {
            type: 'bar',
            data: {
                labels: ["Indice d'iode", 'INS'],
                datasets: [{
                    label: 'Valeur calculée',
                    data: [donnees.iode, donnees.ins],
                    backgroundColor: ['#2f5d45', '#c99a3b'],
                    borderRadius: 6,
                }],
            },
            options: { plugins: { legend: { display: false } } },
        });
    }
}
