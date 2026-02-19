<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Gestion Administrative</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }
        .nav-link.active { 
            font-weight: bold; 
            background-color: #0d6efd !important; 
            border-radius: 5px;
        }
        .shadow-sm {
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi- laptop"></i> GESTION DES APPLICATION
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">
                    <i class="bi bi-grid-fill"></i> Applications
                </a>
                <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'accounts.php') ? 'active' : ''; ?>" href="accounts.php">
                    <i class="bi bi-shield-lock-fill"></i> Comptes
                </a>
                <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'users.php') ? 'active' : ''; ?>" href="users.php">
                    <i class="bi bi-people-fill"></i> Utilisateurs
                </a>
            </div>
        </div>
    </div>
    <div class="navbar-nav ms-auto align-items-center">
    <span class="nav-item text-light me-3 small">
        <i class="bi bi-person-circle"></i> <?php echo $_SESSION['username']; ?>
    </span>
    
    <a class="nav-link" href="profile.php">
        <i class="bi bi-gear-fill"></i> Profil
    </a>
    
    <a class="nav-link text-danger fw-bold" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
    </a>
</div>
</nav>

<div class="container">