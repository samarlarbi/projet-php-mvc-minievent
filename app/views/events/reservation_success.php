<?php
$pageTitle = 'Réservation confirmée';
?>

<div class="success-message">
    <div class="success-card">
        <h1>
            <i class="fas fa-check-circle" style="color: var(--success-color);"></i>
            Réservation confirmée !
        </h1>
        <p style="font-size: 1.2rem; margin-bottom: 16px;">
            Votre réservation pour l'événement <strong><?php echo htmlspecialchars($event['title']); ?></strong> a été enregistrée avec succès.
        </p>
        <p>
            <i class="fas fa-envelope"></i> Vous recevrez un email de confirmation à l'adresse fournie.
        </p>
        <div class="success-actions">
            <a href="/events" class="btn btn-primary">
                <i class="fas fa-calendar-alt"></i> Voir d'autres événements
            </a>
            <a href="/events/details?id=<?php echo $event['id']; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour aux détails
            </a>
        </div>
    </div>
</div>

