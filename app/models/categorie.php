<?php

/**
 * Récupère toutes les catégories de la base de données.
 *
 * @return array
 */
function liste_categories()
{
    try {

        $sql = "SELECT id, nom
                FROM categorie
                ORDER BY id ASC";

        $stmt = Flight::db()->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll();

    } catch (PDOException $e) {

        error_log(
            "Erreur liste_categories : " . $e->getMessage()
        );

        return [];

    }
}