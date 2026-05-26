<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Математичний калькулятор</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<div class="container">
    <h2>Математичний калькулятор</h2>
    
    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="c">Введіть число c:</label>
            <input type="number" id="c" name="c" required placeholder="Наприклад: 12" 
                   value="<?php echo isset($_POST['c']) ? (int)$_POST['c'] : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="d">Введіть число d:</label>
            <input type="number" id="d" name="d" required placeholder="Наприклад: 4" 
                   value="<?php echo isset($_POST['d']) ? (int)$_POST['d'] : ''; ?>">
        </div>
        
        <button type="submit">Обчислити</button>
    </form>

    <?php
    // Перевіряємо, чи користувач вже натиснув кнопку і надіслав дані
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Отримуємо змінні та приводимо до Integer
        $c = isset($_POST['c']) ? (int)$_POST['c'] : 0;
        $d = isset($_POST['d']) ? (int)$_POST['d'] : 0;

        // Обчислення
        $sum = $c + $d;
        $diff = $c - $d;
        $prod = $c * $d;

        echo "<div class='results-container'>";
        echo "<h3>Результати:</h3>";
        echo "<div class='result-item'><strong>Сума ($c + $d):</strong> $sum</div>";
        echo "<div class='result-item'><strong>Різниця ($c - $d):</strong> $diff</div>";
        echo "<div class='result-item'><strong>Добуток ($c * $d):</strong> $prod</div>";

        // Перевірка на нуль перед діленням
        if ($d !== 0) {
            $div = $c / $d;
            echo "<div class='result-item'><strong>Частка ($c / $d):</strong> " . round($div, 4) . "</div>";
        } else {
            echo "<div class='result-item error'><strong>Частка ($c / $d):</strong> Ділення на нуль неможливе!</div>";
        }
        echo "</div>";
    }
    ?>
</div>

</body>
</html>