<?php
error_reporting(-1);
ini_set('display_errors', '1');

function debug($data)
{
    echo '<pre>' . print_r($data, true) . '</pre>';
}

function user_count(array $arr): int
{
    $count = 0;
    foreach ($arr as $item) {
        if (is_array($item)) {
            $count += user_count($item);
        } else {
            $count++;
        }
    }
    return $count;
}

function array_sum_recursive(array $arr): int
{
    $sum = 0;
    foreach ($arr as $item) {
        if (is_array($item)) {
            $sum += array_sum_recursive($item);
        } else {
            $sum += $item;
        }
    }
    return $sum;
}

function count_even(array $arr): int
{
    $count = 0;
    foreach ($arr as $item) {
        if (is_array($item)) {
            $count += count_even($item);
        } elseif ($item % 2 === 0) {
            $count++;
        }
    }
    return $count;
}

function build_range_array(int $start, int $end): array
{
    $result = [];
    for ($i = $start; $i <= $end; $i++) {
        $result[] = $i;
    }
    return $result;
}

$nums = [1, 2, 3, 1, 4, 5, 3, 2, 6, 7, 7, 8, 8, 9, 2, 5];
$nestedNums = [
    [2, 3, 1, 4],
    [1, 4, 4],
    [5, 3, 2, 6, 7],
    [7, 8, 8, 9, 2, 5],
    1,
];

$postData = $_POST;
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$checked = isset($_POST['ageer']) && $_POST['ageer'] === 'on';
$selectedAges = $_POST['age'] ?? [];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lesson 8</title>
</head>
<body>
    <h1>Form с обработкой POST</h1>

    <?php if ($submitted): ?>
        <h2>Результаты отправки формы</h2>
        <p><strong>Имя:</strong> <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Выбранные значения age[]:</strong>
            <?= empty($selectedAges) ? 'нет' : htmlspecialchars(implode(', ', $selectedAges), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <p><strong>Чекбокс ageer установлен:</strong> <?= $checked ? 'да' : 'нет' ?></p>

        <?php if ($checked): ?>
            <h3>Весь массив $_POST</h3>
            <?php debug($postData); ?>
        <?php endif; ?>
    <?php endif; ?>

    <form action="index.php" method="post">
        <label>
            Name:<br>
            <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <br><br>

        <label>
            Email:<br>
            <input type="email" name="email" placeholder="e-mail" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <br><br>

        <label>
            Select age[] (multiple):<br>
            <select name="age[]" multiple size="6">
                <?php for ($i = 0; $i <= 5; $i++): ?>
                    <option value="<?= $i ?>" <?= in_array((string)$i, $selectedAges, true) ? 'selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </label>
        <br><br>

        <label>
            <input type="checkbox" name="ageer" <?= $checked ? 'checked' : '' ?>> ageer
        </label>
        <br><br>

        <input type="submit" value="Submit">
    </form>

    <hr>
    <h2>Функции для работы с массивом</h2>
    <p><strong>Исходный массив:</strong> <?= htmlspecialchars(json_encode($nums), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Пользовательская функция count:</strong> <?= user_count($nums) ?></p>
    <p><strong>Встроенная count():</strong> <?= count($nums) ?></p>

    <h3>Сумма элементов</h3>
    <p><strong>Сумма без функции (обычный цикл):</strong>
        <?php
        $sumWithout = 0;
        foreach ($nums as $value) {
            $sumWithout += $value;
        }
        echo $sumWithout;
        ?>
    </p>
    <p><strong>Сумма через функцию:</strong> <?= array_sum_recursive($nums) ?></p>
    <p><strong>Сумма через array_sum:</strong> <?= array_sum($nums) ?></p>

    <h3>Четные числа</h3>
    <p><strong>Четные без функции:</strong>
        <?php
        $evenCountWithout = 0;
        foreach ($nums as $value) {
            if ($value % 2 === 0) {
                $evenCountWithout++;
            }
        }
        echo $evenCountWithout;
        ?>
    </p>
    <p><strong>Четные через функцию:</strong> <?= count_even($nums) ?></p>

    <h3>Массив от 1 до 100</h3>
    <p><strong>Создан вручную:</strong> <?= count(build_range_array(1, 100)) ?> элементов</p>
    <p><strong>Создан с помощью range():</strong> <?= count(range(1, 100)) ?> элементов</p>
</body>
</html>
