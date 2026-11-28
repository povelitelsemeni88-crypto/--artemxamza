<?php
require_once 'config.php';
$services = $pdo ? $pdo->query('SELECT * FROM services WHERE active=1 ORDER BY price ASC')->fetchAll() : [];
$pageTitle = 'Цены и калькулятор';
require 'includes/header.php';
?>
<section class="section">
  <div class="container">
    <div class="eyebrow">Стоимость проектов</div>
    <h1 class="section-title">Собери свой монтаж</h1>
    <p class="muted mb-4">Выбери основные услуги и дополнительные опции — ориентировочная стоимость обновится автоматически.</p>
    <?php if (!$services): ?><div class="alert alert-warning">Каталог услуг пока недоступен. Проверьте подключение к базе данных.</div><?php endif; ?>
    <div class="row g-3">
      <div class="col-lg-7">
        <div class="panel">
          <h2 class="h4 mb-3">1. Основные услуги</h2>
          <?php foreach ($services as $service): ?>
            <label class="calc-line d-flex justify-content-between align-items-center gap-3">
              <span><input class="form-check-input me-2 calc-service" type="checkbox" data-price="<?= (int)$service['price'] ?>"> <strong><?=e($service['title'])?></strong><small class="d-block muted ms-4"><?=e($service['description'])?></small></span>
              <span class="text-nowrap fw-bold"><?=number_format((int)$service['price'],0,'',' ')?> ₽</span>
            </label>
          <?php endforeach; ?>
        </div>
        <div class="panel mt-3">
          <h2 class="h4 mb-3">2. Дополнительные опции</h2>
          <label class="calc-line d-flex justify-content-between"><span><input class="form-check-input me-2 calc-option" type="checkbox" data-price="1500"> Субтитры и оформление</span><b>+1 500 ₽</b></label>
          <label class="calc-line d-flex justify-content-between"><span><input class="form-check-input me-2 calc-option" type="checkbox" data-price="2500"> Motion-графика</span><b>+2 500 ₽</b></label>
          <label class="calc-line d-flex justify-content-between"><span><input class="form-check-input me-2 calc-option" type="checkbox" data-price="1000"> Срочное выполнение</span><b>+1 000 ₽</b></label>
          <label class="calc-line d-flex justify-content-between"><span><input class="form-check-input me-2 calc-option" type="checkbox" data-price="1200"> Дополнительная версия ролика</span><b>+1 200 ₽</b></label>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="panel calculator-summary">
          <div class="eyebrow">Ваш расчёт</div>
          <div class="price my-3" id="calcTotal">0 ₽</div>
          <p class="muted"><span id="calcSelectedCount">0</span> позиций выбрано</p>
          <p class="small-note">Это предварительная оценка. Точная стоимость зависит от исходников, хронометража и сложности проекта.</p>
          <a href="order.php" class="btn btn-accent mt-2">Обсудить проект ↗</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
