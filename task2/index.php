<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>task2</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<div class="container">
    <h1>Математичні обчислення</h1>

    <?php
    // 1. Отримуємо значення з GET-запиту. Якщо їх немає, присвоюємо null
    $a_param = isset($_GET['a']) ? $_GET['a'] : null;
    $b_param = isset($_GET['b']) ? $_GET['b'] : null;

    // Перевіряємо, чи обидва параметри були передані в адресному рядку (використовуємо двокрапку для шаблону)
    if ($a_param !== null && $b_param !== null): 
        
        $a = (int)$a_param;
        $b = (int)$b_param;

        // 2. Виконуємо математичні розрахунки
        $sum = $a + $b;
        $product = $a * $b;
        $difference = $a - $b;

        // Перевірка на ділення на нуль
        if ($b === 0) {
            $quotient = "Помилка (на 0 ділити не можна!)";
        } else {
            // Округлюємо частку до 2 знаків після коми для гарного вигляду
            $quotient = round($a / $b, 2);
        }
    ?>

        <div class="subtitle">Результати для чисел: <strong>a = <?= $a ?></strong>, <strong>b = <?= $b ?></strong></div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="text-align: left;">Операція</th>
                        <th style="text-align: right;">Результат</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="operation">Сума ($a + $b)</td>
                        <td class="result"><?= $sum ?></td>
                    </tr>
                    <tr>
                        <td class="operation">Добуток ($a * $b)</td>
                        <td class="result"><?= $product ?></td>
                    </tr>
                    <tr>
                        <td class="operation">Різниця ($a - $b)</td>
                        <td class="result"><?= $difference ?></td>
                    </tr>
                    <tr>
                        <td class="operation">Частка ($a / $b)</td>
                        <td class="result"><?= $quotient ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        <div class="subtitle" style="margin-bottom: 15px;">Параметри не задано</div>
        <div class="info-box">
            <p>Будь ласка, передайте змінні <strong style="color:#87469d;">a</strong> та <strong>b</strong> через адресний рядок.</p>
            <p>Приклад посилання: <br>
            <span class="code-tip">index.php?a=15&b=4</span></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>