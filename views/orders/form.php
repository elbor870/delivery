<h2><?= e($title) ?></h2><form method="post">
<input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
<label>Курьер</label><select name="courier_id"><option value="0">Не назначен</option><?php foreach($couriers as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ((int)($order['courier_id'] ?? 0)===(int)$c['id']?'selected':'') ?>><?= e($c['full_name']) ?></option><?php endforeach; ?></select>
<label>Адрес доставки</label><input required name="delivery_address" value="<?= e($order['delivery_address'] ?? '') ?>">
<label>Стоимость</label><input required type="number" min="0" step="0.01" name="price" value="<?= e($order['price'] ?? '0.00') ?>">
<label>Статус</label><select name="status"><?php foreach(['Новый','В пути','Доставлен','Отменён'] as $s): ?><option <?= (($order['status'] ?? 'Новый')===$s?'selected':'') ?>><?= e($s) ?></option><?php endforeach; ?></select>
<p><button class="btn" type="submit">Сохранить</button> <a href="/orders/list">Отмена</a></p></form>