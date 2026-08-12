<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вас пригласили в команду</title>
</head>
<body>
<h2>Приглашение в команду «{{ $teamName }}»</h2>
<p>Вы были приглашены в команду.</p>

<div class="invite-link"><a href="{{ $inviteUrl }}">Принять приглашение</a></div>

<p><small>Ссылка действительна в течение 48 часов.</small></p>
<p><small>Если вы не ожидали это приглашение, проигнорируйте это письмо.</small></p>
</body>
</html>
