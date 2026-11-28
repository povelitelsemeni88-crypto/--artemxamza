$(function () {
  // Фильтр портфолио.
  $('[data-filter]').on('change', function () {
    const value = $(this).val();
    $('.filter-item').each(function () {
      $(this).toggle(!value || $(this).data('category') === value);
    });
  });

  // Калькулятор: выбранные услуги + дополнительные опции.
  function updatePrice() {
    let total = 0;
    $('.calc-option:checked, .calc-service:checked').each(function () {
      total += Number($(this).data('price')) || 0;
    });
    const formatted = total.toLocaleString('ru-RU') + ' ₽';
    $('#calcTotal').text(formatted);
    $('#calcSelectedCount').text($('.calc-option:checked, .calc-service:checked').length);
    $('#calcBudget').val(total);
  }
  $(document).on('change input', '.calc-option, .calc-service', updatePrice);
  updatePrice();

  // AJAX-обновление статусов заказов в админ-панели.
  $('.ajax-status').on('change', function () {
    const element = $(this);
    const result = element.next('.ajax-result');
    result.text('Сохраняем…');
    $.ajax({
      url: '../api/order_status.php',
      method: 'POST',
      dataType: 'json',
      data: { id: element.data('id'), status: element.val(), csrf: element.data('csrf') }
    }).done(function (response) {
      result.text(response.message || 'Сохранено');
    }).fail(function () {
      result.text('Не удалось сохранить. Повторите попытку.');
    });
  });
});
