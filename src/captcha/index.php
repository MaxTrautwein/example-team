<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Captcha</title>
    <link href="captcha.css" rel="stylesheet">
    <script src="captcha.js"></script>
</head>
<body>
<?php

echo '<h1>' . ucfirst(explode("/", $_SERVER['SCRIPT_NAME'])[1]) . '</h1>';

?>
</body>
</html>