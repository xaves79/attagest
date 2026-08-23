<?php
/**
 * Connexion PDO SQLite + initialisation du schéma au premier lancement.
 */

require_once __DIR__ . '/../config.php';

function db(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $nouvelleBase = !is_file(DB_PATH);

    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }

    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    if ($nouvelleBase) {
        initialiserSchema($pdo);
        semerHuiles($pdo);
    }

    return $pdo;
}

function initialiserSchema(PDO $pdo): void
{
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nom TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            mot_de_passe TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ');

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS oils (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nom TEXT NOT NULL,
            type TEXT NOT NULL DEFAULT "huile",
            indice_naoh REAL NOT NULL,
            indice_koh REAL NOT NULL,
            indice_iode REAL NOT NULL DEFAULT 0,
            ins REAL NOT NULL DEFAULT 0,
            lauric REAL NOT NULL DEFAULT 0,
            myristic REAL NOT NULL DEFAULT 0,
            palmitic REAL NOT NULL DEFAULT 0,
            stearic REAL NOT NULL DEFAULT 0,
            ricinoleic REAL NOT NULL DEFAULT 0,
            oleic REAL NOT NULL DEFAULT 0,
            linoleic REAL NOT NULL DEFAULT 0,
            linolenic REAL NOT NULL DEFAULT 0,
            est_personnalisee INTEGER NOT NULL DEFAULT 0,
            user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ');

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS recettes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            nom TEXT NOT NULL,
            notes TEXT,
            type_soude TEXT NOT NULL DEFAULT "NaOH",
            masse_huiles_g REAL NOT NULL,
            surgraissage_pct REAL NOT NULL,
            ratio_eau_soude REAL NOT NULL,
            soude_g REAL NOT NULL,
            eau_g REAL NOT NULL,
            poids_total_g REAL NOT NULL,
            durete REAL NOT NULL,
            nettoyant REAL NOT NULL,
            conditionnant REAL NOT NULL,
            mousse_abondante REAL NOT NULL,
            mousse_cremeuse REAL NOT NULL,
            iode REAL NOT NULL,
            ins REAL NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ');

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS recette_huiles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            recette_id INTEGER NOT NULL REFERENCES recettes(id) ON DELETE CASCADE,
            oil_id INTEGER NOT NULL REFERENCES oils(id),
            pourcentage REAL NOT NULL,
            grammes REAL NOT NULL
        )
    ');
}

function semerHuiles(PDO $pdo): void
{
    $huiles = require DATA_DIR . '/oils_seed.php';

    $stmt = $pdo->prepare('
        INSERT INTO oils
            (nom, type, indice_naoh, indice_koh, indice_iode, ins, lauric, myristic, palmitic, stearic, ricinoleic, oleic, linoleic, linolenic, est_personnalisee, user_id)
        VALUES
            (:nom, :type, :naoh, :koh, :iode, :ins, :lauric, :myristic, :palmitic, :stearic, :ricinoleic, :oleic, :linoleic, :linolenic, 0, NULL)
    ');

    foreach ($huiles as $h) {
        $stmt->execute([
            ':nom' => $h['nom'],
            ':type' => $h['type'],
            ':naoh' => $h['naoh'],
            ':koh' => round($h['naoh'] * 1.403, 4),
            ':iode' => $h['iode'],
            ':ins' => $h['ins'],
            ':lauric' => $h['lauric'],
            ':myristic' => $h['myristic'],
            ':palmitic' => $h['palmitic'],
            ':stearic' => $h['stearic'],
            ':ricinoleic' => $h['ricinoleic'],
            ':oleic' => $h['oleic'],
            ':linoleic' => $h['linoleic'],
            ':linolenic' => $h['linolenic'],
        ]);
    }
}
