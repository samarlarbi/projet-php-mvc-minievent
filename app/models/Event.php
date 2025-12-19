<?php
/**
 * Modèle Event - Gestion des événements
 */

require_once __DIR__ . '/../../config/database.php';

class Event {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Récupérer tous les événements
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM events ORDER BY date ASC");
        return $stmt->fetchAll();
    }

    /**
     * Récupérer un événement par son ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Créer un nouvel événement
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO events (title, description, date, location, seats, image) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['date'],
            $data['location'],
            $data['seats'],
            $data['image'] ?? null
        ]);
    }

    /**
     * Mettre à jour un événement
     */
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE events 
            SET title = ?, description = ?, date = ?, location = ?, seats = ?, image = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['date'],
            $data['location'],
            $data['seats'],
            $data['image'] ?? null,
            $id
        ]);
    }

    /**
     * Supprimer un événement
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM events WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Compter le nombre de réservations pour un événement
     */
    public function countReservations($eventId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM reservations WHERE event_id = ?");
        $stmt->execute([$eventId]);
        $result = $stmt->fetch();
        return $result['count'];
    }

    /**
     * Vérifier si un événement a encore des places disponibles
     */
    public function hasAvailableSeats($eventId) {
        $event = $this->getById($eventId);
        if (!$event) {
            return false;
        }
        $reserved = $this->countReservations($eventId);
        return $reserved < $event['seats'];
    }
}

