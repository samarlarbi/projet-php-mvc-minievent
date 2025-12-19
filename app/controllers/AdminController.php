<?php

require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Reservation.php';

class AdminController {
    private $adminModel;
    private $eventModel;
    private $reservationModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->adminModel = new Admin();
        $this->eventModel = new Event();
        $this->reservationModel = new Reservation();
    }

    public function login() {
        if (Admin::isLoggedIn()) {
            header('Location: /admin/dashboard');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = "Veuillez remplir tous les champs";
            } else {
                $admin = $this->adminModel->authenticate($username, $password);
                if ($admin) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header('Location: /admin/dashboard');
                    exit;
                } else {
                    $error = "Identifiants incorrects";
                }
            }
        }

        require_once __DIR__ . '/../views/admin/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /admin/login');
        exit;
    }

    public function dashboard() {
        Admin::requireLogin();

        $events = $this->eventModel->getAll();

        foreach ($events as &$event) {
            $event['reserved'] = $this->eventModel->countReservations($event['id']);
        }
        unset($event);

        $reservations = $this->reservationModel->getAll();

        $stats = [
            'total_events' => count($events),
            'total_reservations' => count($reservations),
            'events_with_reservations' => 0
        ];

        foreach ($events as $event) {
            if ($event['reserved'] > 0) {
                $stats['events_with_reservations']++;
            }
        }

        require_once __DIR__ . '/../views/partials/header.php';
        require_once __DIR__ . '/../views/admin/dashboard.php';
        require_once __DIR__ . '/../views/partials/footer.php';
    }

    public function listEvents() {
        Admin::requireLogin();

        $events = $this->eventModel->getAll();
        
        foreach ($events as &$event) {
            $event['reserved'] = $this->eventModel->countReservations($event['id']);
        }
        unset($event);

        require_once __DIR__ . '/../views/partials/header.php';
        require_once __DIR__ . '/../views/admin/events_list.php';
        require_once __DIR__ . '/../views/partials/footer.php';
    }

    public function createEvent() {
        Admin::requireLogin();

        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => trim($_POST['title'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'date' => $_POST['date'] ?? '',
                'location' => trim($_POST['location'] ?? ''),
                'seats' => (int)($_POST['seats'] ?? 0),
                'image' => trim($_POST['image'] ?? '')
            ];

            if (empty($data['title'])) {
                $errors[] = "Le titre est requis";
            }
            if (empty($data['description'])) {
                $errors[] = "La description est requise";
            }
            if (empty($data['date'])) {
                $errors[] = "La date est requise";
            }
            if (empty($data['location'])) {
                $errors[] = "Le lieu est requis";
            }
            if ($data['seats'] <= 0) {
                $errors[] = "Le nombre de places doit être supérieur à 0";
            }

            if (empty($errors)) {
                if ($this->eventModel->create($data)) {
                    $success = true;
                    header('Location: /admin/events?success=created');
                    exit;
                } else {
                    $errors[] = "Erreur lors de la création de l'événement";
                }
            }
        }

        require_once __DIR__ . '/../views/partials/header.php';
        require_once __DIR__ . '/../views/admin/form_event.php';
        require_once __DIR__ . '/../views/partials/footer.php';
    }

    public function editEvent() {
        Admin::requireLogin();

        if (!isset($_GET['id'])) {
            header('Location: /admin/events');
            exit;
        }

        $id = (int)$_GET['id'];
        $event = $this->eventModel->getById($id);

        if (!$event) {
            header('Location: /admin/events');
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => trim($_POST['title'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'date' => $_POST['date'] ?? '',
                'location' => trim($_POST['location'] ?? ''),
                'seats' => (int)($_POST['seats'] ?? 0),
                'image' => trim($_POST['image'] ?? '')
            ];

            if (empty($data['title'])) {
                $errors[] = "Le titre est requis";
            }
            if (empty($data['description'])) {
                $errors[] = "La description est requise";
            }
            if (empty($data['date'])) {
                $errors[] = "La date est requise";
            }
            if (empty($data['location'])) {
                $errors[] = "Le lieu est requis";
            }
            if ($data['seats'] <= 0) {
                $errors[] = "Le nombre de places doit être supérieur à 0";
            }

            if (empty($errors)) {
                if ($this->eventModel->update($id, $data)) {
                    header('Location: /admin/events?success=updated');
                    exit;
                } else {
                    $errors[] = "Erreur lors de la mise à jour de l'événement";
                }
            }
        } else {
            $_POST = $event;
        }

        require_once __DIR__ . '/../views/partials/header.php';
        require_once __DIR__ . '/../views/admin/form_event.php';
        require_once __DIR__ . '/../views/partials/footer.php';
    }

    public function deleteEvent() {
        Admin::requireLogin();

        if (!isset($_GET['id'])) {
            header('Location: /admin/events');
            exit;
        }

        $id = (int)$_GET['id'];
        
        if ($this->eventModel->delete($id)) {
            header('Location: /admin/events?success=deleted');
        } else {
            header('Location: /admin/events?error=delete_failed');
        }
        exit;
    }

    public function listReservations() {
        Admin::requireLogin();

        $eventId = isset($_GET['event_id']) ? (int)$_GET['event_id'] : null;
        
        if ($eventId) {
            $reservations = $this->reservationModel->getByEventId($eventId);
            $event = $this->eventModel->getById($eventId);
        } else {
            $reservations = $this->reservationModel->getAll();
            $event = null;
        }

        require_once __DIR__ . '/../views/partials/header.php';
        require_once __DIR__ . '/../views/admin/reservations_list.php';
        require_once __DIR__ . '/../views/partials/footer.php';
    }
}