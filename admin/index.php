<?php 
require_once('config.php');
require_once('includes/connect.php');
require_once('includes/database.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý hệ thống fathershoes</title>
    <link rel="stylesheet" href="templates/css/bootstrap.min.css">
    <link rel="stylesheet" href="templates/css/style.css">
</head>
<body>
<?php
    include("templates/layout/header.php");
?>
<div class="containers">
<?php
    include("templates/layout/menu.php");
    include("templates/layout/main.php");
?>
</div>
<?php
    include("templates/layout/footer.php");

?>
<!-- Thư viện jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script> -->
<script src="templates/js/bootstrap.min.js"></script>
<script src="templates/js/custom.js"></script>
</body>
</html>