<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Код авторизации</title>
</head>
<body>
    <h2>Ваш код авторизации</h2>
    <p>Используйте этот код для входа в систему:</p>

    <div class="code">{{ $authCode }}</div>

    <p><small>Код действителен в течение 5 минут.</small></p>
    <p><small>Если вы не запрашивали этот код, проигнорируйте это письмо.</small></p>
</body>
</html>
