<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'MiniEvent - Réservation d\'événements'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="/" class="logo">MiniEvent</a>
                <ul class="nav-menu">
                    <li><a href="/events"><i class="fas fa-calendar-alt"></i> Événements</a></li>
                    <?php if (isset($_SESSION['admin_id'])): ?>
                        <li><a href="/admin/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="/admin/events"><i class="fas fa-cog"></i> Gérer les événements</a></li>
                        <li><a href="/admin/reservations"><i class="fas fa-ticket-alt"></i> Réservations</a></li>
                        <li><a href="/admin/logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="/admin/login"><i class="fas fa-user-shield"></i> Admin</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>
    <main class="container">

