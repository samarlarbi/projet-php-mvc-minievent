<?php
/**
 * Modèle Reservation - Gestion des réservations
 */

require_once __DIR__ . '/../../config/database.php';

class Reservation {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Créer une nouvelle réservation
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO reservations (event_id, name, email, phone, created_at) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([
            $data['event_id'],
            $data['name'],
            $data['email'],
            $data['phone']
        ]);
    }

    /**
     * Récupérer toutes les réservations
     */
    public function getAll() {
        $stmt = $this->db->query("
            SELECT r.*, e.title as event_title 
            FROM reservations r 
            JOIN events e ON r.event_id = e.id 
            ORDER BY r.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    /**
     * Récupérer les réservations par événement
     */
    public function getByEventId($eventId) {
        $stmt = $this->db->prepare("
            SELECT r.*, e.title as event_title 
            FROM reservations r 
            JOIN events e ON r.event_id = e.id 
            WHERE r.event_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$eventId]);
        return $stmt->fetchAll();
    }

    /**
     * Récupérer une réservation par son ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT r.*, e.title as event_title 
            FROM reservations r 
            JOIN events e ON r.event_id = e.id 
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}

