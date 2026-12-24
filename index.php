
<?php
require_once __DIR__.'/config/config.php';
$pageTitle='Accueil';

$news=$pdo->query("SELECT * FROM content WHERE type='news' AND status='published' ORDER BY published_at DESC, id DESC LIMIT 3")->fetchAll();

$projects=$pdo->query("SELECT * FROM content WHERE type='projects' AND status='published' ORDER BY id DESC LIMIT 3")->fetchAll();

$services=$pdo->query("SELECT * FROM services WHERE status='published' ORDER BY sort_order,id LIMIT 4")->fetchAll();

$heroImage=setting($pdo,'hero_image','mairie_diende.jpg');
$mayorName=setting($pdo,'mayor_name','Doura CISSE');
$mayorTerm=setting($pdo,'mayor_term','2022');
$mayorPresentation=setting($pdo,'mayor_presentation','M. Doura Cissé a été élu maire de la commune de Diendé en 2022.');
$mayorPhoto=setting($pdo,'mayor_photo','');

require __DIR__.'/includes/header.php';
?>

<!-- SECTION ACCUEIL -->
<section class="hero" style="position:relative;background:url('<?= e(url('uploads/'.$heroImage)) ?>') center/cover no-repeat;color:#fff;padding:120px 0 130px;min-height:520px;overflow:hidden;">

  <div style="position:absolute;inset:0;background:linear-gradient(105deg,rgba(12,32,55,.82),rgba(23,78,120,.55));z-index:1;"></div>

  <div class="container" style="position:relative;z-index:2;">

    <div class="eyebrow mb-3">Bienvenue dans votre commune</div>

    <h1><?= e(setting($pdo,'hero_title','Mairie de Diendé, une commune tournée vers l’avenir')) ?></h1>

    <p class="mt-4"><?= e(setting($pdo,'hero_text','Découvrez les actualités, les services municipaux, les projets et les initiatives qui font vivre notre territoire.')) ?></p>

    <div class="d-flex flex-wrap gap-3 mt-4">
      <a class="btn btn-gold" href="<?= e(url('commune.php')) ?>">
        Découvrir la commune <i class="bi bi-arrow-right"></i>
      </a>

      <a class="btn btn-outline-light" href="<?= e(url('services.php')) ?>">
        Accéder aux démarches
      </a>
    </div>

  </div>
</section>


<!-- =========================================
     SECTION : LE MOT DU MAIRE
========================================= -->

<section class="section mayor-section">

  <div class="container">

    <!-- Titre de la rubrique -->
    <div class="mayor-heading text-center">

      <div class="section-kicker">Exécutif communal</div>

      <h2 class="section-title mt-2">Le mot du maire</h2>

      <div class="mayor-heading-line"></div>

    </div>


    <!-- Carte de présentation du maire -->
    <div class="mayor-card">

      <div class="row g-0 align-items-stretch">

        <!-- Photo du maire -->
        <div class="col-lg-5">

          <div class="mayor-image-wrapper">

            <?php if($mayorPhoto): ?>

              <img
                class="mayor-photo"
                src="<?= e(url('uploads/'.$mayorPhoto)) ?>"
                alt="Photo de <?= e($mayorName) ?>"
              >

            <?php else: ?>

              <div class="mayor-photo-placeholder">

                <i class="bi bi-person-badge"></i>

                <span>Photo du maire à ajouter</span>

              </div>

            <?php endif; ?>

          </div>

        </div>


        <!-- Texte de présentation -->
        <div class="col-lg-7">

          <div class="mayor-content">

            <div class="mayor-label">
              <i class="bi bi-bank"></i>
              Mairie de Diendé
            </div>

            <h3 class="mayor-name">
              <?= e($mayorName) ?>
            </h3>

            <p class="mayor-function mb-0">
              Maire de la commune de Diendé
              <span class="mx-1">•</span>
              Élu en <?= e($mayorTerm) ?>
            </p>

            <div class="mayor-separator"></div>

            <div class="mayor-presentation">
              <?= nl2br(e($mayorPresentation)) ?>
            </div>

            <div class="mayor-signature">

              <span>Le Maire</span>

              <strong><?= e($mayorName) ?></strong>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</section>


<!-- SECTION PRESENTATION DE LA MAIRIE -->
<section class="section">

  <div class="container">

    <div class="row g-4 align-items-center">

      <div class="col-lg-7">

        <div class="section-kicker">La mairie à votre service</div>

        <h2 class="section-title mt-2">
          Une information claire, des services accessibles
        </h2>

        <p class="section-lead">
          Ce portail officiel rapproche la mairie des habitants,
          facilite l’accès aux démarches et partage les informations
          utiles à la vie communale.
        </p>

      </div>

      <div class="col-lg-5">

        <div class="row g-3">

          <div class="col-6">
            <div class="stat">
              <strong>01</strong>
              <span>Votre commune</span>
            </div>
          </div>

          <div class="col-6">
            <div class="stat">
              <strong>24/7</strong>
              <span>Informations en ligne</span>
            </div>
          </div>

        </div>

      </div>

    </div>


    <div class="row g-3 mt-4">

      <div class="col-md-4">

        <div class="feature-card">

          <div class="feature-icon">
            <i class="bi bi-megaphone"></i>
          </div>

          <h5>Actualités communales</h5>

          <p class="text-secondary mb-0">
            Suivez les annonces, événements et informations officielles.
          </p>

        </div>

      </div>


      <div class="col-md-4">

        <div class="feature-card">

          <div class="feature-icon">
            <i class="bi bi-file-earmark-check"></i>
          </div>

          <h5>Démarches simplifiées</h5>

          <p class="text-secondary mb-0">
            Consultez les pièces à fournir, les horaires et les contacts.
          </p>

        </div>

      </div>


      <div class="col-md-4">

        <div class="feature-card">

          <div class="feature-icon">
            <i class="bi bi-graph-up-arrow"></i>
          </div>

          <h5>Transparence</h5>

          <p class="text-secondary mb-0">
            Accédez aux documents publics et aux projets de la commune.
          </p>

        </div>

      </div>

    </div>

  </div>

</section>


<!-- SECTION ACTUALITES -->
<section class="section section-soft">

  <div class="container">

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

      <div>
        <div class="section-kicker">À la une</div>
        <h2 class="section-title mt-2 mb-0">Dernières actualités</h2>
      </div>

      <a class="text-link" href="<?= e(url('actualites.php')) ?>">
        Toutes les actualités <i class="bi bi-arrow-right"></i>
      </a>

    </div>


    <div class="row g-4">

      <?php if(!$news): ?>

        <div class="col-12">
          <div class="empty-state">
            Les actualités seront publiées prochainement.
          </div>
        </div>

      <?php endif; ?>


      <?php foreach($news as $item): ?>

        <div class="col-md-4">

          <article class="content-card">

            <?php if($item['image']): ?>

              <img
                class="news-image"
                src="<?= e(url('uploads/'.$item['image'])) ?>"
                alt=""
              >

            <?php endif; ?>

            <div class="meta mb-2">
              <?= e(date('d/m/Y',strtotime($item['published_at'] ?: $item['created_at']))) ?>
            </div>

            <h5><?= e($item['title']) ?></h5>

            <p class="text-secondary">
              <?= e(excerpt($item['summary'] ?: $item['body'])) ?>
            </p>

            <a class="text-link" href="<?= e(url('article.php?id='.(int)$item['id'])) ?>">
              Lire la suite <i class="bi bi-arrow-right"></i>
            </a>

          </article>

        </div>

      <?php endforeach; ?>

    </div>

  </div>

</section>


<!-- SECTION PROJETS -->
<section class="section">

  <div class="container">

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

      <div>
        <div class="section-kicker">Agir pour le territoire</div>
        <h2 class="section-title mt-2 mb-0">Projets et réalisations</h2>
      </div>

      <a class="text-link" href="<?= e(url('projets.php')) ?>">
        Voir les projets <i class="bi bi-arrow-right"></i>
      </a>

    </div>


    <div class="row g-4">

      <?php if(!$projects): ?>

        <div class="col-12">
          <div class="empty-state">
            Les projets et réalisations seront présentés ici.
          </div>
        </div>

      <?php endif; ?>


      <?php foreach($projects as $p): ?>

        <div class="col-md-4">

          <div class="content-card">

            <?php if($p['image']): ?>

              <img
                class="news-image"
                src="<?= e(url('uploads/'.$p['image'])) ?>"
                alt=""
              >

            <?php endif; ?>

            <span class="badge text-bg-light mb-2">
              <?= e($p['category'] ?: 'Projet communal') ?>
            </span>

            <h5><?= e($p['title']) ?></h5>

            <p class="text-secondary">
              <?= e(excerpt($p['summary'] ?: $p['body'])) ?>
            </p>

            <a class="text-link" href="<?= e(url('article.php?id='.(int)$p['id'])) ?>">
              En savoir plus
            </a>

          </div>

        </div>

      <?php endforeach; ?>

    </div>

  </div>

</section>


<!-- SECTION SERVICES MUNICIPAUX -->
<section class="section section-soft">

  <div class="container">

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

      <div>
        <div class="section-kicker">À votre disposition</div>
        <h2 class="section-title mt-2 mb-0">Services municipaux</h2>
      </div>

      <a class="text-link" href="<?= e(url('services.php')) ?>">
        Tous les services <i class="bi bi-arrow-right"></i>
      </a>

    </div>


    <div class="row g-3">

      <?php foreach($services as $s): ?>

        <div class="col-md-3">

          <div class="feature-card">

            <div class="feature-icon">
              <i class="bi bi-clipboard2-check"></i>
            </div>

            <h5><?= e($s['title']) ?></h5>

            <p class="text-secondary">
              <?= e(excerpt($s['description'],100)) ?>
            </p>

            <a class="text-link" href="<?= e(url('services.php')) ?>">
              Consulter
            </a>

          </div>

        </div>

      <?php endforeach; ?>

    </div>

  </div>

</section>


<!-- SECTION CONTACT -->
<section class="section">

  <div class="container">

    <div class="cta-band">

      <div class="row align-items-center g-3">

        <div class="col-lg-8">

          <div class="eyebrow">Restons en contact</div>

          <h2 class="fw-bold mt-2">
            Une question ou une suggestion pour votre mairie ?
          </h2>

          <p class="mb-0 text-white-50">
            Écrivez-nous grâce au formulaire de contact du site.
          </p>

        </div>


        <div class="col-lg-4 text-lg-end">

          <a class="btn btn-gold" href="<?= e(url('contact.php')) ?>">
            Contacter la mairie <i class="bi bi-arrow-right"></i>
          </a>

        </div>

      </div>

    </div>

  </div>

</section>

<?php require __DIR__.'/includes/footer.php'; ?>
