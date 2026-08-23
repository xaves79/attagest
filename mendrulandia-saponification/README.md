# Mendrulandia — Atelier de Saponification

Logiciel complet et prêt à l'emploi pour composer, calculer et suivre vos
recettes de savon (saponification à froid), en français.

## Fonctionnalités

- **Calculateur de soude** : calcul automatique de la quantité de NaOH
  (savon solide) ou KOH (savon liquide/mou), de l'eau et du poids total de
  la pâte, avec surgraissage et ratio eau:soude paramétrables.
- **Bibliothèque de corps gras** : ~25 huiles, graisses, beurres et cires de
  référence (indices de saponification, indice d'iode, INS, profil
  d'acides gras), + ajout de vos propres corps gras avec valeurs
  fournisseur exactes.
- **Gestion des recettes** : création, sauvegarde, historique et suppression
  de vos compositions.
- **Graphiques de qualité** : radar du profil (dureté, pouvoir nettoyant,
  conditionnant, mousse abondante, mousse crémeuse) et graphique de
  l'indice d'iode / INS, comparés aux plages idéales.
- **Assistant de conseils** : système expert intégré qui analyse chaque
  recette et propose des ajustements concrets (quelles huiles augmenter ou
  réduire, durée de cure recommandée, alertes de surgraissage...).
  Fonctionne entièrement hors-ligne, sans clé API ni service externe.
- **Multi-utilisateurs** : chaque utilisateur dispose de son propre compte,
  de son historique de recettes et de sa bibliothèque de corps gras
  personnalisés.

## Installation

Aucune dépendance à installer : PHP seul suffit (SQLite est intégré à PHP).

**Prérequis** : PHP 8.1 ou supérieur avec l'extension `pdo_sqlite` (activée
par défaut dans la plupart des distributions PHP).

```bash
cd mendrulandia-saponification
php -S localhost:8000
```

Puis ouvrez `http://localhost:8000` dans votre navigateur, créez un compte
et commencez à composer vos savons.

La base de données SQLite (`data/mendrulandia.sqlite`) est créée et peuplée
automatiquement avec la bibliothèque de corps gras au premier lancement.

## Déploiement sur un hébergement PHP classique

Copiez simplement le contenu du dossier `mendrulandia-saponification/` sur
votre hébergement (mutualisé, VPS...) supportant PHP 8.1+, en veillant à ce
que le dossier `data/` soit accessible en écriture par le serveur web.

## Note sur les indices de saponification

Les valeurs de la bibliothèque de corps gras sont des références usuelles
de savonnerie artisanale. Pour une production destinée à la vente, vérifiez
toujours l'indice de saponification exact fourni par votre fournisseur de
matière première (il peut varier légèrement d'un lot à l'autre) et
manipulez la soude caustique avec les équipements de protection appropriés
(gants, lunettes, ventilation).
