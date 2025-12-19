<?php
$pageTitle = isset($_GET['id']) ? 'Modifier un événement' : 'Créer un événement';
$isEdit = isset($_GET['id']);
?>

<h1>
    <i class="fas fa-<?php echo $isEdit ? 'edit' : 'plus-circle'; ?>"></i>
    <?php echo $isEdit ? 'Modifier un événement' : 'Créer un nouvel événement'; ?>
</h1>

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
        }
        ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo $isEdit ? '/admin/events/edit?id=' . (int)$_GET['id'] : '/admin/events/create'; ?>" class="event-form">
    <div class="form-group">
        <label for="title">
            <i class="fas fa-heading"></i> Titre *
        </label>
        <input type="text" id="title" name="title" required
               placeholder="Titre de l'événement"
               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : (isset($event['title']) ? htmlspecialchars($event['title']) : ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="description">
            <i class="fas fa-align-left"></i> Description *
        </label>
        <textarea id="description" name="description" rows="5" required
                  placeholder="Description détaillée de l'événement"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : (isset($event['description']) ? htmlspecialchars($event['description']) : ''); ?></textarea>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="date">
                <i class="fas fa-calendar-alt"></i> Date et heure *
            </label>
            <?php
            $dateValue = '';
            if (isset($_POST['date']) && $_POST['date']) {
                $dateValue = substr(str_replace(' ', 'T', $_POST['date']), 0, 16);
            } elseif (isset($event['date'])) {
                $dateValue = substr(str_replace(' ', 'T', $event['date']), 0, 16);
            }
            ?>
            <input type="datetime-local" id="date" name="date" required
                   value="<?php echo htmlspecialchars($dateValue); ?>">
        </div>
        
        <div class="form-group">
            <label for="seats">
                <i class="fas fa-users"></i> Nombre de places *
            </label>
            <input type="number" id="seats" name="seats" min="1" required
                   placeholder="100"
                   value="<?php echo isset($_POST['seats']) ? htmlspecialchars($_POST['seats']) : (isset($event['seats']) ? htmlspecialchars($event['seats']) : ''); ?>">
        </div>
    </div>
    
    <div class="form-group">
        <label for="location">
            <i class="fas fa-map-marker-alt"></i> Lieu *
        </label>
        <input type="text" id="location" name="location" required
               placeholder="Adresse complète du lieu"
               value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : (isset($event['location']) ? htmlspecialchars($event['location']) : ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="image">
            <i class="fas fa-image"></i> URL de l'image
        </label>
        <input type="url" id="image" name="image"
               value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : (isset($event['image']) ? htmlspecialchars($event['image']) : ''); ?>"
               placeholder="https://example.com/image.jpg">
        <small><i class="fas fa-info-circle"></i> Optionnel : URL d'une image pour l'événement</small>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-<?php echo $isEdit ? 'save' : 'plus-circle'; ?>"></i>
            <?php echo $isEdit ? 'Modifier' : 'Créer'; ?> l'événement
        </button>
        <a href="/admin/events" class="btn btn-secondary">
            <i class="fas fa-times"></i> Annuler
        </a>
    </div>
</form>