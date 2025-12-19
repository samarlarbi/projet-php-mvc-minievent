<?php
/**
 * Modèle Admin - Gestion de l'authentification administrateur
 */

require_once __DIR__ . '/../../config/database.php';

class Admin {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Vérifier les identifiants de connexion
     */
    public function authenticate($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            return $admin;
        }
        return false;
    }

    /**
     * Vérifier si l'utilisateur est connecté
     */
    public static function isLoggedIn() {
        return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
    }

    /**
     * Rediriger vers la page de connexion si non connecté
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /admin/login');
            exit;
        }
    }
}

