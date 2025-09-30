<?php

$titleResult = 'Strong Password Result';

session_start();

$finalPassword = $_SESSION['new_password'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title><?php echo $titleResult ?></title>
</head>
<body>

<div class='container-fluid text-center '>

<?php
if ($finalPassword != '') {
    ?>
    <h3 class='my-5'>La tua password di <?php echo strlen($finalPassword) ?> caratteri randomica è :</h3>
    <p><b><?php echo $finalPassword ?></b></p>
<?php
}
?>

<a href="./index.php">
<button class='btn btn-outline-primary'>
    Torna alla pagina di generazione
</button>
</a>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>