<?php
$pageTitle = 'Liste des événements';
?>

<h1><i class="fas fa-calendar-check"></i> Événements disponibles</h1>

<?php if (empty($events)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        <p>Aucun événement disponible pour le moment.</p>
    </div>
<?php else: ?>
    <div class="events-grid">
        <?php foreach ($events as $event): ?>
            <div class="event-card">
                <?php if (!empty($event['image'])): ?>
                    <img src="<?php echo htmlspecialchars($event['image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="event-image">
                <?php else: ?>
                    <div class="event-image-placeholder"><i class="fas fa-image"></i> Image non disponible</div>
                <?php endif; ?>
                
                <div class="event-content">
                    <h2><?php echo htmlspecialchars($event['title']); ?></h2>
                    <p class="event-date">
                        <i class="fas fa-clock"></i>
                        <strong>Date:</strong> <?php echo date('d/m/Y à H:i', strtotime($event['date'])); ?>
                    </p>
                    <p class="event-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <strong>Lieu:</strong> <?php echo htmlspecialchars($event['location']); ?>
                    </p>
                    <p class="event-seats">
                        <i class="fas fa-users"></i>
                        <strong>Places:</strong> 
                        <span class="<?php echo $event['available'] > 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $event['available']; ?> / <?php echo $event['seats']; ?> disponibles
                        </span>
                    </p>
                    <p class="event-description">
                        <?php echo htmlspecialchars(substr($event['description'], 0, 150)); ?>
                        <?php if (strlen($event['description']) > 150): ?>...<?php endif; ?>
                    </p>
                    <a href="/events/details?id=<?php echo $event['id']; ?>" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Voir les détails
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

