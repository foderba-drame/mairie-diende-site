<?php
require_once __DIR__.'/config/config.php'; $id=(int)($_GET['id']??0);
$q=$pdo->prepare("SELECT * FROM content WHERE id=? AND status='published'");$q->execute([$id]);$item=$q->fetch();
if(!$item){http_response_code(404);$pageTitle='Contenu introuvable';}else{$pageTitle=$item['title'];}
require __DIR__.'/includes/header.php'; ?>
<section class="page-hero"><div class="container"><div class="eyebrow"><?= $item ? e($item['type']==='projects'?'Projets et réalisations':($item['type']==='decisions'?'Décision municipale':'Actualité')) : 'Erreur 404' ?></div><h1><?= $item?e($item['title']):'Contenu introuvable' ?></h1></div></section>
<section class="section"><div class="container"><div class="row justify-content-center"><div class="col-lg-9"><?php if($item): ?><div class="meta mb-3">Publié le <?= e(date('d/m/Y',strtotime($item['published_at'] ?: $item['created_at']))) ?></div><?php if($item['image']): ?><img class="img-fluid rounded-4 mb-4 w-100" src="<?= e(url('uploads/'.$item['image'])) ?>" alt=""><?php endif; ?><div class="article-body"><?= nl2br(e($item['body'])) ?></div><?php else: ?><p>Cette publication n’existe pas ou n’est plus disponible.</p><?php endif; ?><a class="text-link d-inline-block mt-4" href="<?= e(url('actualites.php')) ?>">← Retour aux publications</a></div></div></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>