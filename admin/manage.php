<?php
require_once dirname(__DIR__).'/config/config.php';require_admin();csrf_check();
$type=$_GET['type']??'news';
$types=['news'=>'Actualités','decisions'=>'Décisions du conseil','projects'=>'Projets et réalisations','services'=>'Services et démarches','documents'=>'Documents publics','pages'=>'Pages de la commune','gallery'=>'Galerie'];
if(!isset($types[$type])){http_response_code(404);exit('Rubrique inconnue.');}
$isContent=in_array($type,['news','decisions','projects','pages'],true);
$title=$types[$type];$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
  $action=$_POST['action']??'save';$id=(int)($_POST['id']??0);
  if($action==='delete'){
   if($isContent){$q=$pdo->prepare('DELETE FROM content WHERE id=? AND type=?');$q->execute([$id,$type]);}
   elseif($type==='services'){$q=$pdo->prepare('DELETE FROM services WHERE id=?');$q->execute([$id]);}
   elseif($type==='documents'){$q=$pdo->prepare('DELETE FROM documents WHERE id=?');$q->execute([$id]);}
   elseif($type==='gallery'){$q=$pdo->prepare('DELETE FROM gallery WHERE id=?');$q->execute([$id]);}
   flash('Élément supprimé.');redirect('admin/manage.php?type='.$type);
  }
  $status=($_POST['status']??'draft')==='published'?'published':'draft';
  if($isContent){
   $t=trim($_POST['title']??'');$body=trim($_POST['body']??'');if($t===''||$body==='')throw new RuntimeException('Le titre et le contenu sont obligatoires.');
   $summary=trim($_POST['summary']??'');$category=trim($_POST['category']??'');$slug=slugify($t);$image=upload_file($_FILES['image']??[],'image');
   if($id){$sql='UPDATE content SET title=?,slug=?,summary=?,body=?,category=?,status=?,image=COALESCE(?,image),published_at=IF(?="published",NOW(),published_at),updated_at=NOW() WHERE id=? AND type=?';$pdo->prepare($sql)->execute([$t,$slug,$summary,$body,$category,$status,$image,$status,$id,$type]);}
   else{$pdo->prepare('INSERT INTO content(type,title,slug,summary,body,category,image,status,published_at,created_at) VALUES(?,?,?,?,?,?,?,?,IF(?="published",NOW(),NULL),NOW())')->execute([$type,$t,$slug,$summary,$body,$category,$image,$status,$status]);}
  }elseif($type==='services'){
   $t=trim($_POST['title']??'');if($t==='')throw new RuntimeException('Le nom du service est obligatoire.');
   $data=[$t,trim($_POST['description']??''),trim($_POST['requirements']??''),trim($_POST['hours']??''),trim($_POST['contact']??''),(int)($_POST['sort_order']??0),$status];
   if($id){$data[]=$id;$pdo->prepare('UPDATE services SET title=?,description=?,requirements=?,hours=?,contact=?,sort_order=?,status=? WHERE id=?')->execute($data);}
   else $pdo->prepare('INSERT INTO services(title,description,requirements,hours,contact,sort_order,status) VALUES(?,?,?,?,?,?,?)')->execute($data);
  }elseif($type==='documents'){
   $t=trim($_POST['title']??'');$file=upload_file($_FILES['file']??[],'pdf');if($t==='')throw new RuntimeException('Le titre est obligatoire.');
   if(!$id&&!$file)throw new RuntimeException('Veuillez joindre un document PDF.');
   $category=trim($_POST['category']??'Autre');$date=$_POST['document_date']?:null;$desc=trim($_POST['description']??'');
   if($id){$pdo->prepare('UPDATE documents SET title=?,category=?,document_date=?,description=?,file=COALESCE(?,file),status=? WHERE id=?')->execute([$t,$category,$date,$desc,$file,$status,$id]);}
   else{$pdo->prepare('INSERT INTO documents(title,category,document_date,description,file,status) VALUES(?,?,?,?,?,?)')->execute([$t,$category,$date,$desc,$file,$status]);}
  }elseif($type==='gallery'){
   $image=upload_file($_FILES['image']??[],'image');if(!$image&&!$id)throw new RuntimeException('Veuillez choisir une image.');
   $caption=trim($_POST['caption']??'');
   if($id){$pdo->prepare('UPDATE gallery SET caption=?,image=COALESCE(?,image),status=? WHERE id=?')->execute([$caption,$image,$status,$id]);}
   else{$pdo->prepare('INSERT INTO gallery(caption,image,status) VALUES(?,?,?)')->execute([$caption,$image,$status]);}
  }
  flash('Enregistrement effectué.');redirect('admin/manage.php?type='.$type);
 }catch(Throwable $ex){$error=$ex->getMessage();}
}
$editId=(int)($_GET['edit']??0);$item=null;
if($editId){
 if($isContent){$q=$pdo->prepare('SELECT * FROM content WHERE id=? AND type=?');$q->execute([$editId,$type]);$item=$q->fetch();}
 elseif($type==='services'){$q=$pdo->prepare('SELECT * FROM services WHERE id=?');$q->execute([$editId]);$item=$q->fetch();}
 elseif($type==='documents'){$q=$pdo->prepare('SELECT * FROM documents WHERE id=?');$q->execute([$editId]);$item=$q->fetch();}
 elseif($type==='gallery'){$q=$pdo->prepare('SELECT * FROM gallery WHERE id=?');$q->execute([$editId]);$item=$q->fetch();}
}
if($isContent){$q=$pdo->prepare('SELECT * FROM content WHERE type=? ORDER BY id DESC');$q->execute([$type]);$items=$q->fetchAll();}
elseif($type==='services')$items=$pdo->query('SELECT * FROM services ORDER BY sort_order,id')->fetchAll();
elseif($type==='documents')$items=$pdo->query('SELECT * FROM documents ORDER BY id DESC')->fetchAll();
else $items=$pdo->query('SELECT * FROM gallery ORDER BY id DESC')->fetchAll();
$adminTitle=$title;require dirname(__DIR__).'/includes/admin_header.php';
?>
<div class="d-flex justify-content-between align-items-center flex-wrap mb-3"><div><h3 class="fw-bold"><?= e($title) ?></h3><p class="text-secondary mb-0">Ajoutez, modifiez ou publiez les informations du site.</p></div><a class="btn btn-outline-secondary" href="<?= e(url('admin/index.php')) ?>">Retour au tableau de bord</a></div>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="admin-card mb-4"><h5 class="fw-bold mb-3"><?= $item?'Modifier':'Ajouter' ?> – <?= e($title) ?></h5>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)($item['id']??0) ?>">
<?php if($isContent): ?>
<div class="row g-3"><div class="col-md-8"><label class="form-label">Titre *</label><input class="form-control" name="title" required value="<?= e($item['title']??'') ?>"></div><div class="col-md-4"><label class="form-label">Catégorie</label><input class="form-control" name="category" value="<?= e($item['category']??'') ?>"></div><div class="col-12"><label class="form-label">Résumé</label><textarea class="form-control" name="summary" rows="2"><?= e($item['summary']??'') ?></textarea></div><div class="col-12"><label class="form-label">Contenu *</label><textarea class="form-control" name="body" rows="8" required><?= e($item['body']??'') ?></textarea></div><div class="col-md-6"><label class="form-label">Image (JPG, PNG, WEBP – 8 Mo max)</label><input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp"></div></div>
<?php elseif($type==='services'): ?>
<div class="row g-3"><div class="col-md-6"><label class="form-label">Nom du service / démarche *</label><input class="form-control" name="title" required value="<?= e($item['title']??'') ?>"></div><div class="col-md-6"><label class="form-label">Ordre d’affichage</label><input class="form-control" type="number" name="sort_order" value="<?= e((string)($item['sort_order']??0)) ?>"></div><div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= e($item['description']??'') ?></textarea></div><div class="col-12"><label class="form-label">Pièces à fournir</label><textarea class="form-control" name="requirements" rows="3"><?= e($item['requirements']??'') ?></textarea></div><div class="col-md-6"><label class="form-label">Horaires</label><input class="form-control" name="hours" value="<?= e($item['hours']??'') ?>"></div><div class="col-md-6"><label class="form-label">Contact</label><input class="form-control" name="contact" value="<?= e($item['contact']??'') ?>"></div></div>
<?php elseif($type==='documents'): ?>
<div class="row g-3"><div class="col-md-6"><label class="form-label">Titre *</label><input class="form-control" name="title" required value="<?= e($item['title']??'') ?>"></div><div class="col-md-3"><label class="form-label">Catégorie</label><select class="form-select" name="category"><?php foreach(['Budget','Délibération','Programme','Rapport','Marché public','Autre'] as $c): ?><option <?= ($item['category']??'')===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?></select></div><div class="col-md-3"><label class="form-label">Date du document</label><input class="form-control" type="date" name="document_date" value="<?= e($item['document_date']??'') ?>"></div><div class="col-12"><label class="form-label">Description</label><input class="form-control" name="description" value="<?= e($item['description']??'') ?>"></div><div class="col-md-6"><label class="form-label">Fichier PDF <?= $item?'(facultatif si inchangé)':'*' ?></label><input class="form-control" type="file" name="file" accept="application/pdf"></div></div>
<?php else: ?>
<div class="row g-3"><div class="col-md-8"><label class="form-label">Légende</label><input class="form-control" name="caption" value="<?= e($item['caption']??'') ?>"></div><div class="col-md-6"><label class="form-label">Image (JPG, PNG, WEBP)</label><input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp"></div></div>
<?php endif; ?>
<div class="row g-3 mt-1"><div class="col-md-4"><label class="form-label">Publication</label><select class="form-select" name="status"><option value="draft" <?= ($item['status']??'draft')==='draft'?'selected':'' ?>>Brouillon</option><option value="published" <?= ($item['status']??'')==='published'?'selected':'' ?>>Publié</option></select></div><div class="col-12"><button class="btn btn-primary"><?= $item?'Enregistrer les modifications':'Enregistrer' ?></button><?php if($item): ?> <a class="btn btn-light" href="<?= e(url('admin/manage.php?type='.$type)) ?>">Annuler</a><?php endif; ?></div></div></form></div>
<div class="admin-card"><h5 class="fw-bold mb-3">Éléments enregistrés (<?= count($items) ?>)</h5><div class="table-responsive"><table class="table"><thead><tr><th>Titre / légende</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead><tbody><?php foreach($items as $r): ?><tr><td><strong><?= e($r['title']??$r['caption']??'') ?></strong><?php if(isset($r['category'])): ?><div class="small text-secondary"><?= e($r['category']) ?></div><?php endif; ?></td><td><span class="badge text-bg-<?= $r['status']==='published'?'success':'secondary' ?>"><?= e($r['status']) ?></span></td><td><?= e(date('d/m/Y',strtotime($r['created_at']??$r['document_date']??'now'))) ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/manage.php?type='.$type.'&edit='.(int)$r['id'])) ?>">Modifier</a><form method="post" class="d-inline"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer définitivement cet élément ?">Supprimer</button></form></td></tr><?php endforeach; ?><?php if(!$items): ?><tr><td colspan="4" class="text-center text-secondary">Aucun élément enregistré.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require dirname(__DIR__).'/includes/admin_footer.php'; ?>