<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reserve space for fixed header and footer */
        body { background-color: #f8f9fa; padding-top: 64px; padding-bottom: 64px; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #d1d5db; text-decoration: none; display: block; padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.03); }
        .sidebar a:hover { background: #1abc9c; color: white; }
        .brand { font-weight:700; letter-spacing: .4px; }
        .content-area { padding-top: 1.5rem; }

        /* Fixed header */
        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 1040; }

        /* Fixed sidebar on md+ screens and make main content shift to the right */
        @media (min-width: 768px) {
            .sidebar {
                position: fixed;
                top: 64px; /* below fixed header */
                bottom: 64px; /* above fixed footer */
                width: 16.6666667%; /* col-md-2 width */
                overflow: auto;
            }

            /* shift main content so it doesn't sit under the sidebar */
            .content-area {
                margin-left: 16.6666667%;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center brand" href="index.php">
                <i class="fa-solid fa-hospital fa-2x text-primary me-2"></i>
                <span>Clinique Novissi</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasSidebarLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body p-0">
        <nav class="sidebar">
            <div class="pt-3">
                <a href="index.php"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
                <a href="listes_patients.php"><i class="fa-solid fa-users me-2"></i> Patients</a>
                <a href="liste_rdv.php"><i class="fa-solid fa-calendar-check me-2"></i> Rendez-vous</a>
                <a href="liste_medicaments.php"><i class="fa-solid fa-pills me-2"></i> Pharmacie</a>
                <a href="journal_caisse.php"><i class="fa-solid fa-wallet me-2"></i> Caisse</a>
            </div>
        </nav>
      </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar shadow-sm">
                <div class="position-sticky pt-3">
                    <a href="index.php"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
                    <a href="listes_patients.php"><i class="fa-solid fa-users me-2"></i> Patients</a>
                    <a href="liste_rdv.php"><i class="fa-solid fa-calendar-check me-2"></i> Rendez-vous</a>
                    <a href="liste_medicaments.php"><i class="fa-solid fa-pills me-2"></i> Pharmacie</a>
                    <a href="journal_caisse.php"><i class="fa-solid fa-wallet me-2"></i> Caisse</a>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto px-md-4 content-area">