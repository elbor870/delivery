<h2><?= e($title) ?></h2><form method="post"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
<label>ФИО</label><input required name="full_name" value="<?= e($courier['full_name'] ?? '') ?>">
<label>Телефон</label><input name="phone" value="<?= e($courier['phone'] ?? '') ?>">
<p><button class="btn" type="submit">Сохранить</button> <a href="/couriers/list">Отмена</a></p></form>