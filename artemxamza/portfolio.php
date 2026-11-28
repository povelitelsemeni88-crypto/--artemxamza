<?php
require 'config.php';
$pageTitle='Портфолио';
$items=$pdo ? $pdo->query("SELECT * FROM portfolio_items WHERE published=1 ORDER BY created_at DESC")->fetchAll() : [];
require 'includes/header.php';
$labels=['youtube'=>'YouTube','shorts'=>'Shorts / Reels','ads'=>'Реклама','music'=>'Клипы / музыка','other'=>'Другое'];
?>
<section class="section"><div class="container"><div class="eyebrow">Selected projects</div><h1 class="section-title">Работы, которыми гордимся</h1><p class="muted mb-4">Видео из нашей библиотеки проектов. Новые работы публикуются через панель администратора.</p>
<div class="mb-4"><select class="form-select" data-filter style="max-width:260px"><option value="">Все форматы</option><?php foreach($labels as $key=>$label): ?><option value="<?=e($key)?>"><?=e($label)?></option><?php endforeach; ?></select></div>
<div class="row g-4"><?php foreach($items as $item): ?><div class="col-md-6 col-lg-4 filter-item" data-category="<?=e($item['category'])?>"><article class="work-card"><video controls preload="metadata" playsinline style="width:100%;border-radius:14px;background:#000;aspect-ratio:16/9"><source src="<?=e($item['video_path'])?>"></video><span class="tag mt-3"><?=e($labels[$item['category']]??'Другое')?></span><h2 class="h5 mt-2"><?=e($item['title'])?></h2><?php if($item['description']): ?><p class="muted small mb-0"><?=e($item['description'])?></p><?php endif; ?></article></div><?php endforeach; ?><?php if(!$items): ?><div class="col-12"><div class="panel"><h2 class="h4">Портфолио скоро пополнится</h2><p class="muted mb-0">Администратор добавит сюда видео готовых проектов.</p></div></div><?php endif; ?></div></div></section>
<?php require 'includes/footer.php'; ?>
