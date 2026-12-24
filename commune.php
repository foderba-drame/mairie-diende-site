<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Découvrir la commune';

// Récupère toutes les pages de la commune publiées depuis l'administration.
$stmt = $pdo->prepare("SELECT id, title, slug, summary, body, category, image, published_at, created_at
                       FROM content
                       WHERE type = 'pages' AND status = 'published'
                       ORDER BY COALESCE(published_at, created_at) ASC, id ASC");
$stmt->execute();
$pages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$gallery = $pdo->query("SELECT * FROM gallery WHERE status = 'published' ORDER BY id DESC LIMIT 9")->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="eyebrow">Notre territoire</div>
        <h1>Découvrir la commune de Diendé</h1>
        <p class="mb-0">Histoire, patrimoine, culture, population et potentialités locales.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($pages): ?>
            <div class="row g-4">
                <?php foreach ($pages as $page): ?>
                    <article class="col-12" id="page-<?= (int) $page['id'] ?>">
                        <div class="content-card">
                            <?php if (!empty($page['image'])): ?>
                                <img class="news-image" style="height:auto;max-height:420px;object-fit:cover"
                                     src="<?= e(url('uploads/' . $page['image'])) ?>"
                                     alt="<?= e($page['title']) ?>">
                            <?php endif; ?>

                            <?php if (!empty($page['category'])): ?>
                                <div class="section-kicker mb-2"><?= e($page['category']) ?></div>
                            <?php endif; ?>

                            <h2 class="section-title mb-3" style="font-size:1.65rem"><?= e($page['title']) ?></h2>

                            <?php if (!empty($page['summary'])): ?>
                                <p class="section-lead fw-semibold mb-3"><?= nl2br(e($page['summary'])) ?></p>
                            <?php endif; ?>

                            <div class="article-body"><?= nl2br(e($page['body'])) ?></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-info-circle fs-2 d-block mb-3"></i>
                <h2 class="h4 fw-bold">Les informations de la commune seront bientôt disponibles.</h2>
                <p class="mb-0">Les pages ajoutées et publiées par l'administration municipale apparaîtront ici.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if ($gallery): ?>
<section class="section section-soft">
    <div class="container">
        <h2 class="section-title mb-4">Galerie de la commune</h2>
        <div class="row g-3">
            <?php foreach ($gallery as $photo): ?>
                <div class="col-6 col-md-4">
                    <img class="w-100 rounded-4" style="height:220px;object-fit:cover"
                         src="<?= e(url('uploads/' . $photo['image'])) ?>"
                         alt="<?= e($photo['caption']) ?>">
                    <div class="small mt-2"><?= e($photo['caption']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
