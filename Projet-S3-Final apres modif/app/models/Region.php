<?php
class Region {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Obtenir toutes les régions
     */
    public function getAll() {
        $sql = "SELECT * FROM regions ORDER BY nom ASC";
        return $this->db->query($sql);
    }

    /**
     * Obtenir une région par ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM regions WHERE id = :id";
        return $this->db->queryOne($sql, ['id' => $id]);
    }
}
