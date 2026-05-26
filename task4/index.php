<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Робота з рядками</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<div class="container">
    <h2>Робота з рядками</h2>

    <form action="index.php" method="POST">

        <div class="form-group">
            <label for="e">Введіть перший рядок (e):</label>
            <input type="text"
                   id="e"
                   name="e"
                   required
                   placeholder="Наприклад: Привіт"
                   value="<?php echo isset($_POST['e']) ? htmlspecialchars($_POST['e']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="f">Введіть druhий рядок (f):</label>
            <input type="text"
                   id="f"
                   name="f"
                   required
                   placeholder="Наприклад: Світ"
                   value="<?php echo isset($_POST['f']) ? htmlspecialchars($_POST['f']) : ''; ?>">
        </div>

        <button type="submit">Показати результат</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Безпечне отримання даних (з обрізанням пробілів)
        $e = isset($_POST['e']) ? htmlspecialchars(trim($_POST['e'])) : '';
        $f = isset($_POST['f']) ? htmlspecialchars(trim($_POST['f'])) : '';

        echo "<div class='results-container'>";
        echo "<h3>Результати:</h3>";

        // а) Перша, потім друга
        echo "<div class='result-item'>
                <strong>а) Перша, потім друга:</strong><br>
                <div class='result-text'>$e $f</div>
              </div>";

        // б) Друга, потім перша
        echo "<div class='result-item'>
                <strong>б) Друга, потім перша:</strong><br>
                <div class='result-text'>$f $e</div>
              </div>";

        echo "</div>";
    }
    ?>

</div>

</body>
</html>