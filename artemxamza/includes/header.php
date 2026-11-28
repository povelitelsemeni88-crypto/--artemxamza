<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $pageTitle ?? 'Студия видеомонтажа';
if ($pdo) {
    try {
        $pagePath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $visit = $pdo->prepare('INSERT INTO visits(page, ip_hash) VALUES (?, ?)');
        $visit->execute([$pagePath, hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown')]);
    } catch (PDOException $e) {
        error_log('[artemxamza visits] ' . $e->getMessage());
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?=e($pageTitle)?> — artemxamza</title>
  <meta name="description" content="artemxamza — студия видеомонтажа. Монтаж YouTube, Reels, Shorts, рекламных роликов и бренд-видео. Создаём видео, которое удерживает внимание.">
  <meta name="keywords" content="видеомонтаж, монтаж видео, YouTube, Reels, Shorts, рекламный ролик, artemxamza">
  <meta name="theme-color" content="#0b0b0f">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/artemxamza/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top"><div class="container">
  <a class="navbar-brand" href="/artemxamza/index.php">artem<span>xamza</span><i>.</i></a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Открыть меню"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto align-items-lg-center">
    <li class="nav-item"><a class="nav-link" href="/artemxamza/services.php">Услуги</a></li>
    <li class="nav-item"><a class="nav-link" href="/artemxamza/portfolio.php">Портфолио</a></li>
    <li class="nav-item"><a class="nav-link" href="/artemxamza/prices.php">Цены</a></li>
    <li class="nav-item"><a class="nav-link" href="/artemxamza/merch.php">Мерч</a></li>
    <?php if (logged()): ?><li class="nav-item"><a class="nav-link" href="/artemxamza/account.php">Кабинет</a></li>
      <?php if (admin()): ?><li class="nav-item"><a class="nav-link" href="/artemxamza/admin/index.php">Админ</a></li><?php endif; ?>
      <li class="nav-item"><a class="nav-link" href="/artemxamza/logout.php">Выйти</a></li>
    <?php else: ?><li class="nav-item"><a class="nav-link" href="/artemxamza/login.php">Войти</a></li><?php endif; ?>
    <li class="nav-item ms-lg-2"><a class="btn btn-accent btn-sm" href="/artemxamza/order.php">Обсудить проект ↗</a></li>
  </ul></div>
</div></nav>
<main>
<?php if (!$pdo): ?><div class="container pt-3"><div class="alert alert-warning mb-0"><strong>Нет соединения с базой данных.</strong> Проверьте, что MySQL запущен в MAMP, база <code>artemxamza</code> импортирована, а параметры порта и пароля в <code>config.php</code> совпадают с настройками MAMP.<?php if (($_SERVER['HTTP_HOST'] ?? '') === 'localhost:8888' && !empty($db_error)): ?><details class="mt-2"><summary>Техническая информация</summary><small><?=e($db_error)?></small></details><?php endif; ?></div></div><?php endif; ?>
<?php if (!empty($_SESSION['flash'])): ?><div class="container pt-3"><div class="alert alert-info mb-0"><?=e($_SESSION['flash']); unset($_SESSION['flash']);?></div></div><?php endif; ?>
