<?php
$pageTitle = 'Gestion des réservations';
?>

<h1><i class="fas fa-ticket-alt"></i> Réservations</h1>

<div class="admin-actions-top">
    <?php if ($event): ?>
        <a href="/admin/reservations" class="btn btn-secondary">
            <i class="fas fa-list"></i> Voir toutes les réservations
        </a>
    <?php else: ?>
        <a href="/admin/dashboard" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour au dashboard
        </a>
    <?php endif; ?>
</div>

<?php if ($event): ?>
    <div class="event-filter-info">
        <h2>
            <i class="fas fa-calendar-check"></i>
            Réservations pour : <?php echo htmlspecialchars($event['title']); ?>
        </h2>
        <p>
            <i class="fas fa-clock"></i>
            <strong>Date:</strong> <?php echo date('d/m/Y à H:i', strtotime($event['date'])); ?>
        </p>
        <p>
            <i class="fas fa-map-marker-alt"></i>
            <strong>Lieu:</strong> <?php echo htmlspecialchars($event['location']); ?>
        </p>
    </div>
<?php endif; ?>

<?php if (empty($reservations)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        <p>Aucune réservation pour le moment<?php echo $event ? ' pour cet événement' : ''; ?>.</p>
    </div>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th><i class="fas fa-hashtag"></i> ID</th>
                <?php if (!$event): ?>
                    <th><i class="fas fa-calendar-alt"></i> Événement</th>
                <?php endif; ?>
                <th><i class="fas fa-user"></i> Nom</th>
                <th><i class="fas fa-envelope"></i> Email</th>
                <th><i class="fas fa-phone"></i> Téléphone</th>
                <th><i class="fas fa-calendar"></i> Date de réservation</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><strong>#<?php echo $reservation['id']; ?></strong></td>
                    <?php if (!$event): ?>
                        <td>
                            <a href="/admin/reservations?event_id=<?php echo $reservation['event_id']; ?>" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
                                <i class="fas fa-link"></i> <?php echo htmlspecialchars($reservation['event_title']); ?>
                            </a>
                        </td>
                    <?php endif; ?>
                    <td><strong><?php echo htmlspecialchars($reservation['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($reservation['email']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['phone']); ?></td>
                    <td><?php echo date('d/m/Y à H:i', strtotime($reservation['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

