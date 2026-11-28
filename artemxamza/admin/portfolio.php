<?php
require '../config.php';
if (!admin()) go('../login.php');
$allowed = ['video/mp4'=>'mp4','video/webm'=>'webm','video/quicktime'=>'mov'];
$maxBytes = 200 * 1024 * 1024;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'upload') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? 'other');
        $published = isset($_POST['published']) ? 1 : 0;
        $categories = ['youtube','shorts','ads','music','other'];
        if ($title === '' || mb_strlen($title) > 190) $error = 'Укажите название до 190 символов.';
        elseif (!in_array($category, $categories, true)) $error = 'Выберите корректную категорию.';
        elseif (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) $error = 'Выберите видео и проверьте, что файл загрузился без ошибки.';
        elseif ($_FILES['video']['size'] > $maxBytes) $error = 'Размер видео не должен превышать 200 МБ.';
        else {
            $tmp = $_FILES['video']['tmp_name'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
            if (!isset($allowed[$mime])) $error = 'Разрешены только MP4, WebM и MOV.';
            else {
                $dir = __DIR__ . '/../uploads/portfolio/';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $filename = bin2hex(random_bytes(18)) . '.' . $allowed[$mime];
                if (move_uploaded_file($tmp, $dir . $filename)) {
                    $stmt = $pdo->prepare('INSERT INTO portfolio_items(title,description,category,video_path,published) VALUES(?,?,?,?,?)');
                    $stmt->execute([$title,$description,$category,'uploads/portfolio/'.$filename,$published]);
                    flash('Видео добавлено в портфолио.'); go('portfolio.php');
                } else $error = 'Не удалось сохранить файл. Проверьте права на папку uploads.';
            }
        }
    } elseif ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE portfolio_items SET published = 1 - published WHERE id = ?')->execute([$id]);
        flash('Статус публикации обновлён.'); go('portfolio.php');
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $q = $pdo->prepare('SELECT video_path FROM portfolio_items WHERE id=?'); $q->execute([$id]); $item=$q->fetch();
        if ($item) {
            $path = realpath(__DIR__ . '/../' . $item['video_path']);
            $base = realpath(__DIR__ . '/../uploads/portfolio');
            if ($path && $base && str_starts_with($path, $base . DIRECTORY_SEPARATOR) && is_file($path)) unlink($path);
            $pdo->prepare('DELETE FROM portfolio_items WHERE id=?')->execute([$id]);
        }
        flash('Работа удалена.'); go('portfolio.php');
    }
}
$items = $pdo->query('SELECT * FROM portfolio_items ORDER BY created_at DESC')->fetchAll();
$pageTitle='Управление портфолио'; require '../includes/header.php';
?>
<section class="section"><div class="container"><div class="eyebrow">Admin / media library</div><h1 class="section-title">Управление портфолио</h1>
<?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
<div class="panel mb-4"><h2 class="h4 mb-3">Загрузить новую работу</h2><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="action" value="upload"><div class="row g-3"><div class="col-md-6"><label class="form-label">Название *</label><input class="form-control" name="title" maxlength="190" required></div><div class="col-md-6"><label class="form-label">Категория</label><select class="form-select" name="category"><option value="youtube">YouTube</option><option value="shorts">Shorts / Reels</option><option value="ads">Реклама</option><option value="music">Клипы / музыка</option><option value="other">Другое</option></select></div><div class="col-12"><label class="form-label">Описание</label><textarea class="form-control" name="description" rows="3"></textarea></div><div class="col-12"><label class="form-label">Видео (MP4, WebM, MOV; до 200 МБ) *</label><input class="form-control" type="file" name="video" accept="video/mp4,video/webm,video/quicktime" required><small class="small-note">Для больших исходников используйте внешнее хранилище; в портфолио загружайте сжатые демонстрационные ролики.</small></div><div class="col-12"><label class="form-check-label"><input class="form-check-input me-2" type="checkbox" name="published" checked>Опубликовать сразу</label></div><div class="col-12"><button class="btn btn-accent">Загрузить видео</button></div></div></form></div>
<h2 class="h4 mb-3">Загруженные работы</h2><div class="row g-3"><?php foreach($items as $item): ?><div class="col-md-6 col-xl-4"><div class="panel h-100"><video controls preload="metadata" style="width:100%;border-radius:14px;background:#000;max-height:230px"><source src="../<?=e($item['video_path'])?>"></video><h3 class="h5 mt-3"><?=e($item['title'])?></h3><p class="muted small"><?=e($item['category'])?> · <?=!empty($item['published'])?'Опубликовано':'Черновик'?></p><p class="small"><?=e($item['description'])?></p><div class="d-flex gap-2"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="id" value="<?=$item['id']?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-sm btn-outline-light"><?=!empty($item['published'])?'Снять с публикации':'Опубликовать'?></button></form><form method="post" onsubmit="return confirm('Удалить видео и запись?')"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="id" value="<?=$item['id']?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger">Удалить</button></form></div></div></div><?php endforeach; ?><?php if(!$items): ?><p class="muted">Пока нет загруженных видео.</p><?php endif; ?></div></div></section>
<?php require '../includes/footer.php'; ?>
