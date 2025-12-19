<?php
$pageTitle = 'Détails de l\'événement - ' . htmlspecialchars($event['title']);
?>

<div class="event-details">
    <a href="/events" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour à la liste
    </a>
    
    <div class="event-detail-card">
        <?php if (!empty($event['image'])): ?>
            <img src="<?php echo htmlspecialchars($event['image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="event-detail-image">
        <?php else: ?>
            <div class="event-image-placeholder large">
                <i class="fas fa-image"></i> Image non disponible
            </div>
        <?php endif; ?>
        
        <div class="event-detail-content">
            <h1><?php echo htmlspecialchars($event['title']); ?></h1>
            
            <div class="event-info">
                <p>
                    <i class="fas fa-clock" style="color: var(--primary-color);"></i>
                    <strong>Date:</strong> <?php echo date('d/m/Y à H:i', strtotime($event['date'])); ?>
                </p>
                <p>
                    <i class="fas fa-map-marker-alt" style="color: var(--primary-color);"></i>
                    <strong>Lieu:</strong> <?php echo htmlspecialchars($event['location']); ?>
                </p>
                <p>
                    <i class="fas fa-users" style="color: var(--primary-color);"></i>
                    <strong>Places disponibles:</strong> 
                    <span class="<?php echo $event['available'] > 0 ? 'text-success' : 'text-danger'; ?>">
                        <?php echo $event['available']; ?> / <?php echo $event['seats']; ?>
                    </span>
                </p>
            </div>
            
            <div class="event-description-full">
                <h2><i class="fas fa-info-circle"></i> Description</h2>
                <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
            </div>
        </div>
    </div>

    <?php if (isset($errors) && !empty($errors)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($event['hasAvailableSeats']): ?>
        <div class="reservation-form-container">
            <h2><i class="fas fa-ticket-alt"></i> Réserver une place</h2>
            <form method="POST" action="/events/reserve" class="reservation-form">
                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                
                <div class="form-group">
                    <label for="name">
                        <i class="fas fa-user"></i> Nom complet *
                    </label>
                    <input type="text" id="name" name="name" required 
                           placeholder="Votre nom complet"
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email *
                    </label>
                    <input type="email" id="email" name="email" required
                           placeholder="votre.email@exemple.com"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i> Téléphone *
                    </label>
                    <input type="tel" id="phone" name="phone" required
                           placeholder="06 12 34 56 78"
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-check-circle"></i> Confirmer la réservation
                </button>
            </form>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-circle"></i>
            <p>Désolé, cet événement est complet. Aucune réservation n'est possible.</p>
        </div>
    <?php endif; ?>
</div>

