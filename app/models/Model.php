<?php
namespace app\models;

use Flight;
use PDO;

/**
 * Classe de base des modèles : accès PDO et petites méthodes communes.
 */
abstract class Model
{
    /** @var PDO */
    protected $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?: Flight::db();
    }

    protected function all(string $sql, array $params = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    protected function one(string $sql, array $params = [])
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        $ligne = $st->fetch();
        return $ligne === false ? null : $ligne;
    }

    protected function value(string $sql, array $params = [])
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        $v = $st->fetchColumn();
        return $v === false ? null : $v;
    }

    protected function execute(string $sql, array $params = []): int
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->rowCount();
    }
}
