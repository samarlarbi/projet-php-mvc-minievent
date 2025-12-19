<?php

require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Reservation.php';

class EventController {
    private $eventModel;
    private $reservationModel;

    public function __construct() {
        $this->eventModel = new Event();
        $this->reservationModel = new Reservation();
    }

  
    public function list() {
        $events = $this->eventModel->getAll();
        
        foreach ($events as &$event) {
            $event['reserved'] = $this->eventModel->countReservations($event['id']);
            $event['available'] = $event['seats'] - $event['reserved'];
        }
        unset($event);
        require_once __DIR__ . '/../views/partials/header.php';
        require_once __DIR__ . '/../views/events/list.php';
        require_once __DIR__ . '/../views/partials/footer.php';
    }

 
    public function details() {
        if (!isset($_GET['id'])) {
            header('Location: /events');
            exit;
        }

        $id = (int)$_GET['id'];
        $event = $this->eventModel->getById($id);

        if (!$event) {
            header('Location: /events');
            exit;
        }

        $event['reserved'] = $this->eventModel->countReservations($id);
        $event['available'] = $event['seats'] - $event['reserved'];
        $event['hasAvailableSeats'] = $this->eventModel->hasAvailableSeats($id);

        require_once __DIR__ . '/../views/partials/header.php';
        require_once __DIR__ . '/../views/events/details.php';
        require_once __DIR__ . '/../views/partials/footer.php';
    }


    public function reserve() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /events');
            exit;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        $errors = [];

        if (empty($eventId)) {
            $errors[] = "L'événement est requis";
        }
        if (empty($name)) {
            $errors[] = "Le nom est requis";
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Un email valide est requis";
        }
        if (empty($phone)) {
            $errors[] = "Le téléphone est requis";
        }

        if (empty($errors) && !$this->eventModel->hasAvailableSeats($eventId)) {
            $errors[] = "Désolé, cet événement est complet";
        }

        if (empty($errors)) {
            $success = $this->reservationModel->create([
                'event_id' => $eventId,
                'name' => $name,
                'email' => $email,
                'phone' => $phone
            ]);

            if ($success) {
                $event = $this->eventModel->getById($eventId);
                require_once __DIR__ . '/../views/partials/header.php';
                require_once __DIR__ . '/../views/events/reservation_success.php';
                require_once __DIR__ . '/../views/partials/footer.php';
                return;
            } else {
                $errors[] = "Une erreur est survenue lors de la réservation";
            }
        }

        $event = $this->eventModel->getById($eventId);
        if (!$event) {
            header('Location: /events');
            exit;
        }

        $event['reserved'] = $this->eventModel->countReservations($eventId);
        $event['available'] = $event['seats'] - $event['reserved'];

        require_once __DIR__ . '/../views/partials/header.php';
        require_once __DIR__ . '/../views/events/details.php';
        require_once __DIR__ . '/../views/partials/footer.php';
    }
}