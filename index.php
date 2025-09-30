<!-- Descrizione
Nome repo: php-strong-password-generator
Dobbiamo creare una pagina che permetta ai nostri utenti di utilizzare il nostro generatore di password “sicure”.
L’esercizio è suddiviso in varie milestones ed è importante svilupparle nell’ordine corretto.

Milestone 1
Creare un form che invii in GET la lunghezza desiderata della password. Una nostra funzione utilizzerà questo dato per generare una password casuale (composta da lettere minuscole, maiuscole, numeri e/o simboli) della lunghezza specificata, da restituire all’utente.
Scirivamo tutta la logica ed il layout in un unico file index.php
Milestone 2
Verificato il corretto funzionamento del nostro codice, spostiamo la logica in un file functions.php, che includeremo poi nella pagina principale.
Milestone 3 (BONUS)
Invece di visualizzare la password generata nella stessa pagina (index.php), effettuiamo un redirect ad una seconda pagina (result.php), dedicata proprio a mostrare il risultato. Questa pagina riceverà la password che era stata generata tramite sessione e la mostrerà all’utente.
Milestone 4 (BONUS)
Gestire ulteriori parametri nel form per le password, dando la possibilità all’utente di specificare quali set di caratteri possono essere ammessi nella password da generare, tra lettere maiuscole, lettere minuscole, numeri e simboli. -->

<?php

$title = 'Strong Password Generator';

// Variabile password
$newPassword = '';

if (isset($_GET['length'])) {
    // Se la lunghezza è impostata possiamo generare la password prendendo i caratteri della password da questi che abbiamo segnato
    $uppercase = 'ABCDEFGHIJKLMONPQRSTUVWXYZ';
    $lowercase = 'abcdefghijklmnopqrstuvwxyz';
    $numbers = '0123456789';
    $specialCharacters = '!@#$%^&*()-_=+\|?/<>';
    // Tutti le 4 variabili di caratteri insieme
    $totalCharacters = $uppercase . $lowercase . $numbers . $specialCharacters;

    // Funzione per generare la password
    for ($i = 0; $i < $_GET['length']; $i++) {
        // Prendiamo un carattere random in base alla posizione
        $positionRandom = rand(0, strlen($totalCharacters) - 1);
        // Generiamo il carattere preso da totalCharacters in modo randomico
        $randomCharacter = substr($totalCharacters, $positionRandom, 1);

        $newPassword .= $randomCharacter;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title><?php echo $title ?></title>
</head>
<body>

<div class='container-fluid text-center '>
<!-- Title -->
    <h1 class='my-5'><?php echo $title ?></h1>

    <!-- Form -->
    <form class='form-control' action="" method='GET'>
        <input
        id='length'
        name='length'
        type="number"
        min='8'
        max='20'>
        <label class='mt-3' for="length">Lunghezza della password</label>
        <br>
        <button class='btn btn-outline-primary mt-5 mb-3'>Genera Password</button>
    </form>
<?php
if ($newPassword != '') {
    ?>
    <h3 class='my-5'>La tua password di randomica<?php $_GET['length'] ?> caratteri è :</h3>
    <p><b><?php echo $newPassword ?></b></p>
<?php
}
?>
</div>

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>