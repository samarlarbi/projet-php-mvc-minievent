<?php
$pageTitle = 'Dashboard Administrateur';
?>

<h1><i class="fas fa-tachometer-alt"></i> Dashboard Administrateur</h1>

<div class="admin-welcome">
    <p>
        <i class="fas fa-hand-spock"></i> Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong> !
    </p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3><i class="fas fa-calendar-alt"></i> Événements</h3>
        <p class="stat-number"><?php echo $stats['total_events']; ?></p>
        <a href="/admin/events" class="btn btn-sm btn-primary">
            <i class="fas fa-cog"></i> Gérer
        </a>
    </div>
    
    <div class="stat-card">
        <h3><i class="fas fa-ticket-alt"></i> Réservations</h3>
        <p class="stat-number"><?php echo $stats['total_reservations']; ?></p>
        <a href="/admin/reservations" class="btn btn-sm btn-primary">
            <i class="fas fa-eye"></i> Voir
        </a>
    </div>
    
    <div class="stat-card">
        <h3><i class="fas fa-chart-line"></i> Événements avec réservations</h3>
        <p class="stat-number"><?php echo $stats['events_with_reservations']; ?></p>
    </div>
</div>

<div class="admin-actions">
    <h2><i class="fas fa-bolt"></i> Actions rapides</h2>
    <div class="action-buttons">
        <a href="/admin/events/create" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Créer un événement
        </a>
        <a href="/admin/events" class="btn btn-secondary">
            <i class="fas fa-list"></i> Gérer les événements
        </a>
        <a href="/admin/reservations" class="btn btn-secondary">
            <i class="fas fa-ticket-alt"></i> Voir les réservations
        </a>
    </div>
</div>

<div class="recent-events">
    <h2><i class="fas fa-clock"></i> Événements récents</h2>
    <?php if (empty($events)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <p>Aucun événement pour le moment.</p>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th><i class="fas fa-heading"></i> Titre</th>
                    <th><i class="fas fa-calendar"></i> Date</th>
                    <th><i class="fas fa-map-marker-alt"></i> Lieu</th>
                    <th><i class="fas fa-users"></i> Places</th>
                    <th><i class="fas fa-ticket-alt"></i> Réservations</th>
                    <th><i class="fas fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($events, 0, 5) as $event): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($event['title']); ?></strong></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($event['date'])); ?></td>
                        <td><?php echo htmlspecialchars($event['location']); ?></td>
                        <td><?php echo $event['seats']; ?></td>
                        <td>
                            <span class="<?php echo $event['reserved'] > 0 ? 'text-success' : ''; ?>">
                                <?php echo $event['reserved']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="/admin/reservations?event_id=<?php echo $event['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Voir réservations
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

