<?php
$pageTitle = $pageTitle ?? 'Accueil';
$siteName = setting($pdo, 'site_name', SITE_NAME);
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e($siteName) ?></title>
<meta name="description" content="Site officiel d'information et de services de la commune de Diendé.">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= e(url('assets/css/style.css')) ?>?v=<?= time() ?>" rel="stylesheet">
</head>
<body>
<div class="topbar">
  <div class="container d-flex justify-content-between flex-wrap gap-2">
    <span><i class="bi bi-geo-alt"></i> Commune de Diendé – Région de Sédhiou</span>
    <span><i class="bi bi-envelope"></i> <?= e(setting($pdo,'email','Contactez la mairie')) ?> <span class="mx-2">|</span><i class="bi bi-telephone"></i> <?= e(setting($pdo,'phone','À renseigner')) ?></span>
  </div>
</div>

<nav class="navbar navbar-expand-lg navbar-dark main-nav sticky-top" style="background:linear-gradient(105deg,#10243d,#174c78);">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url()) ?>" style="max-width:100%;">
      <img src="<?= e(url('uploads/logo_mairie.png')) ?>" alt="Logo Mairie de Diendé"
           style="width:48px !important;height:48px !important;max-width:48px !important;max-height:48px !important;object-fit:contain;border-radius:10px;background:rgba(255,255,255,.12);padding:3px;flex-shrink:0;display:block;">
      <span style="display:flex;flex-direction:column;line-height:1.05;font-weight:800;color:#fff;">
        MAIRIE DE DIENDÉ
        <small style="display:block;font-size:.68rem;font-weight:400;opacity:.75;">Site officiel de la commune</small>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="<?= e(url()) ?>">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('commune.php')) ?>">La commune</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('actualites.php')) ?>">Actualités</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('services.php')) ?>">Services & démarches</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('projets.php')) ?>">Projets</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('transparence.php')) ?>">Transparence</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('contact.php')) ?>">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<?php if ($flashMessage): ?>
  <div class="container mt-3"><div class="alert alert-<?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div></div>
<?php endif; ?>
<main>