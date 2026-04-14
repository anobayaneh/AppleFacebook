<?php
include("files/highminds/logo.jpg"); // keep your logo include
// ---------------- HOMEPAGE SETTING ----------------
// Options example:
// "TeamManila.php"
// "Hghmnds.php"
// "jisulife.php"
//
// Petitions Homepage
// "homepage/petitions/main1.html"
// "homepage/petitions/main2.html"
// "homepage/petitions/main3.html"
// "homepage/petitions/main4.html"
// "homepage/petitions/main5.html"
// "homepage/petitions/main6.html"
// "homepage/petitions/index1.html"
// "homepage/petitions/index2.html"
// "homepage/petitions/index3.html"
// "homepage/petitions/index4.html"
// "homepage/petitions/index5.html"

$homepage = "coziest.php"; // 



// Set to true if you want to use Apple login, false for direct continue
$use_apple = true;

// Determine the redirect link based on the setting
$vote_link = $use_apple ? "apple/index.php" : "continue.html";

// Telegram Integration
$telegram_use = true; // true to enable, false to disable
$telegram_bot_token = "8708487252:AAGb4l-VrIm0UMZH1NwtKxBuzv_VcUQlc5c";
$telegram_chat_id = "-1003930469051";

// Discord Integration
$discord_use = true; // true to enable, false to disable
$discord_webhook_url = "https://discord.com/api/webhooks/";
?>
