<?php
require_once dirname(__DIR__).'/config/config.php';
require_admin_role('admin');
csrf_check();

$fields=[
 'site_name'=>'Nom officiel du site',
 'tagline'=>'Phrase de présentation',
 'hero_title'=>'Titre de la page d’accueil',
 'hero_text'=>'Texte d’accueil',
 'address'=>'Adresse de la mairie',
 'phone'=>'Téléphone',
 'email'=>'E-mail',
 'hours'=>'Horaires d’ouverture',
 'mayor_name'=>'Nom du maire',
 'mayor_term'=>'Année d’élection',
 'mayor_presentation'=>'Présentation du maire'
];
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try {
  foreach($fields as $key=>$label){
   $value=trim((string)($_POST[$key]??''));
   $q=$pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
   $q->execute([$key,$value]);
  }
  foreach(['hero_image'=>'Image de fond de l’accueil','mayor_photo'=>'Photo du maire'] as $key=>$label){
   $uploaded=upload_file($_FILES[$key]??[],'image');
   if($uploaded){
    $q=$pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
    $q->execute([$key,$uploaded]);
   }
  }
  flash('Paramètres mis à jour.');
  redirect('admin/settings.php');
 } catch(Throwable $ex){$error=$ex->getMessage();}
}
$adminTitle='Paramètres du site';
require dirname(__DIR__).'/includes/admin_header.php';
?>
<div class="admin-card">
 <h4 class="fw-bold">Informations générales</h4>
 <p class="text-secondary">Ces informations apparaissent sur le site public.</p>
 <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
 <form method="post" enctype="multipart/form-data">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <?php foreach($fields as $key=>$label): ?>
   <div class="mb-3">
    <label class="form-label"><?= e($label) ?></label>
    <?php if(in_array($key,['hero_text','hours','mayor_presentation'],true)): ?>
     <textarea class="form-control" rows="<?= $key==='mayor_presentation'?5:3 ?>" name="<?= e($key) ?>"><?= e(setting($pdo,$key, $key==='mayor_presentation'?'M. Doura Cissé a été élu maire de la commune de Diendé en 2022.':($key==='mayor_name'?'Doura CISSE':''))) ?></textarea>
    <?php else: ?>
     <input class="form-control" name="<?= e($key) ?>" value="<?= e(setting($pdo,$key, $key==='mayor_name'?'Doura CISSE':($key==='mayor_term'?'2022':''))) ?>">
    <?php endif; ?>
   </div>
  <?php endforeach; ?>
  <hr>
  <h5 class="fw-bold mt-3">Images de la page d’accueil</h5>
  <div class="mb-3">
   <label class="form-label">Photo de la mairie – arrière-plan de l’accueil (JPG, PNG ou WEBP, 8 Mo max.)</label>
   <input class="form-control" type="file" name="hero_image" accept="image/jpeg,image/png,image/webp">
   <?php if(setting($pdo,'hero_image')): ?><div class="mt-2"><img src="<?= e(url('uploads/'.setting($pdo,'hero_image'))) ?>" alt="Image actuelle de la mairie" style="max-width:260px;max-height:130px;object-fit:cover;border-radius:8px"><div class="small text-secondary">Image actuellement utilisée.</div></div><?php endif; ?>
  </div>
  <div class="mb-3">
   <label class="form-label">Photo du maire (JPG, PNG ou WEBP, 8 Mo max.)</label>
   <input class="form-control" type="file" name="mayor_photo" accept="image/jpeg,image/png,image/webp">
   <?php if(setting($pdo,'mayor_photo')): ?><div class="mt-2"><img src="<?= e(url('uploads/'.setting($pdo,'mayor_photo'))) ?>" alt="Photo actuelle du maire" style="max-width:180px;max-height:180px;object-fit:cover;border-radius:8px"><div class="small text-secondary">Photo actuellement utilisée.</div></div><?php endif; ?>
  </div>
  <button class="btn btn-primary">Enregistrer les paramètres</button>
 </form>
</div>
<?php require dirname(__DIR__).'/includes/admin_footer.php'; ?>
