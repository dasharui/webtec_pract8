<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>task1</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <h1>Суперглобальні змінні PHP</h1>

    <?php
    $variables_info = [
        'SERVER_PROTOCOL' => 'Змінна містить ім\'я і версію інформаційного протоколу, який був використаний для запиту',
        'SERVER_ADDR'     => 'IP-адреса сервера, на якому виконується поточний скрипт',
        'SERVER_NAME'     => 'Ім\'я хоста сервера, на якому виконується поточний скрипт',
        'REQUEST_METHOD'  => 'Який метод запиту був використаний для доступу до сторінки (наприклад, GET, POST)',
        'REQUEST_URI'     => 'URI, який було вказано для доступу до цієї сторінки',
        'HTTP_HOST'       => 'Вміст заголовка Host: з поточного запиту, якщо він є',
        'HTTP_USER_AGENT' => 'Рядок, що містить інформацію про браузер та операційну систему клієнта',
        'REMOTE_ADDR'     => 'IP-адреса користувача, який переглядає поточну сторінку',
        'SCRIPT_NAME'     => 'Шлях до поточного скрипту відносно кореня документа'
    ];
    ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Позначення змінної</th>
                    <th>Характеристика</th>
                    <th>Отримане значення</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($variables_info as $key => $description): ?>
                    <tr>
                        <td class="var-name"><?= $key ?></td>
                        <td><?= $description ?></td>
                        <td>
                            <span class="var-value">
                                <?= $key . '=' . ($_SERVER[$key] ?? 'Не визначено') ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>