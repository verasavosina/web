<?php
declare(strict_types=1);

/**
 * Выполняет математическую операцию.
 * 
 * @param float $num1
 * @param float $num2
 * @param string $operator
 * @return float|string
 */
function calculate(float $num1, float $num2, string $operator): float|string {
	if ($operator === '+') return $num1 + $num2;
	if ($operator === '-') return $num1 - $num2;
	if ($operator === '*') return $num1 * $num2;
	if ($operator === '/') {
		if ($num2 == 0) return "На ноль делить нельзя!";
		return $num1 / $num2;
	}
	return "Неизвестный оператор";
}

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calc_submit'])) {
	$num1 = isset($_POST['num1']) ? (float) $_POST['num1'] : 0;
	$num2 = isset($_POST['num2']) ? (float) $_POST['num2'] : 0;
	$operator = $_POST['operator'] ?? '+';
	
	$result = calculate($num1, $num2, $operator);
}
?>

<h3>Онлайн-калькулятор</h3>

<?php if ($result !== null): ?>
	<p><strong>Результат: <?= htmlspecialchars((string)$result) ?></strong></p>
<?php endif; ?>

<form method="post">
	<label>Число 1:</label><br>
	<input type="number" step="any" name="num1" required><br><br>

	<label>Оператор:</label><br>
	<select name="operator">
		<option value="+">+</option>
		<option value="-">-</option>
		<option value="*">*</option>
		<option value="/">/</option>
	</select><br><br>

	<label>Число 2:</label><br>
	<input type="number" step="any" name="num2" required><br><br>

	<button type="submit" name="calc_submit">Считать!</button>
</form>