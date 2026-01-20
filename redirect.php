<?php
// Мгновенный редирект для Telegram Instant View
header('Content-Type: text/html; charset=utf-8');

$redirect_url = $_GET['to'] ?? 'https://google.com';
$source = $_GET['src'] ?? 'telegram';

// Проверка безопасности URL
if (!preg_match('/^https?:\/\//i', $redirect_url)) {
    die('Некорректный URL');
}

// Очистка URL
$redirect_url = filter_var($redirect_url, FILTER_SANITIZE_URL);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Перенаправление...">
    <meta property="og:description" content="Переход на внешний сайт">
    
    <script>
        // Проверяем, открыто ли в Telegram
        const isTelegram = /Telegram/i.test(navigator.userAgent);
        
        function redirect() {
            const url = "<?php echo addslashes($redirect_url); ?>";
            
            if (isTelegram && window.Telegram && Telegram.WebApp) {
                // В Telegram WebView
                Telegram.WebApp.openLink(url);
                setTimeout(() => Telegram.WebApp.close(), 500);
            } else {
                // В обычном браузере
                window.location.href = url;
            }
        }
        
        // Автоматический редирект через 1 секунду
        setTimeout(redirect, 1000);
    </script>
    
    <style>
        body {
            background: #0088cc;
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            text-align: center;
            padding: 20px;
        }
        
        .loader {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div>
        <div class="loader"></div>
        <h2>Перенаправление...</h2>
        <p>Вы будете переведены на внешний сайт</p>
        <p><small><?php echo htmlspecialchars($redirect_url); ?></small></p>
        <p><a href="<?php echo htmlspecialchars($redirect_url); ?>" style="color: white; text-decoration: underline;">Нажмите здесь, если редирект не сработал</a></p>
    </div>
</body>
</html>
