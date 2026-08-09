<?php

namespace App;

/**
 * Contrat commun à tout dépôt de contacts, quel que soit
 * le mécanisme de persistance sous-jacent (JSON, SQL, etc.).
 */
interface RepositoryInterface
{
    /**
     * Retourne tous les contacts.
     *
     * @return Contact[]
     */
    public function findAll(): array;

    /**
     * Ajoute un nouveau contact et le persiste.
     */
    public function add(string $name, string $phone): Contact;

    /**
     * Recherche les contacts dont le nom contient $query.
     *
     * @return Contact[]
     */
    public function search(string $query): array;

    /**
     * Supprime un contact par son ID.
     * Retourne true si un contact a été supprimé, false sinon.
     */
    public function delete(string $id): bool;
}
