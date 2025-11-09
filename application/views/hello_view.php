<?php
defined('BASEPATH') or exit ('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Hello Muhammad Yunus dan 2310010539</title>

</head>

<body>
    <h1>Selamat Datang di web Muhammad Yunus</h1>
    <?php
    if (isset($mvc)) {
        echo $mvc;
    }
    ?>
</body>
</html>