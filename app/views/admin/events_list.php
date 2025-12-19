<?php
$pageTitle = 'Gestion des événements';
?>

<h1><i class="fas fa-cog"></i> Gestion des événements</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php
        switch ($_GET['success']) {
            case 'created':
                echo "Événement créé avec succès !";
                break;
            case 'updated':
                echo "Événement modifié avec succès !";
                break;
            case 'deleted':
                echo "Événement supprimé avec succès !";
                break;
        }
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i>
        Une erreur est survenue lors de la suppression.
    </div>
<?php endif; ?>

<div class="admin-actions-top">
    <a href="/admin/events/create" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Créer un événement
    </a>
    <a href="/admin/dashboard" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour au dashboard
    </a>
</div>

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
            <?php foreach ($events as $event): ?>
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
                    <td class="actions-cell">
                        <a href="/admin/reservations?event_id=<?php echo $event['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-ticket-alt"></i> Réservations
                        </a>
                        <a href="/admin/events/edit?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="/admin/events/delete?id=<?php echo $event['id']; ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?');">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

