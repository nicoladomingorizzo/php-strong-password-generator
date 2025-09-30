<?php

// Variabile password
$newPassword = '';

if (isset($_GET['length'])) {
    // Se la lunghezza è impostata possiamo generare la password prendendo i caratteri della password da questi che abbiamo segnato
    $uppercase = 'ABCDEFGHIJKLMONPQRSTUVWXYZ';
    $lowercase = 'abcdefghijklmnopqrstuvwxyz';
    $numbers = '0123456789';
    $specialCharacters = '!@#$%^&*()-_=+\|?/<>';

    $totalCharacters = '';

    // Controllo se i vari checkbox sono selezionati (uppercase)
    if (isset($_GET['uppercase']) && $_GET['uppercase'] == 'on') {
        $totalCharacters .= $uppercase;
    }

    // Controllo se i vari checkbox sono selezionati (lowercase)
    if (isset($_GET['lowercase']) && $_GET['lowercase'] == 'on') {
        $totalCharacters .= $lowercase;
    }

    // Controllo se i vari checkbox sono selezionati (numbers)
    if (isset($_GET['numbers']) && $_GET['numbers'] == 'on') {
        $totalCharacters .= $numbers;
    }

    // Controllo se i vari checkbox sono selezionati (specialCharacters)
    if (isset($_GET['specialCharacters']) && $_GET['specialCharacters'] == 'on') {
        $totalCharacters .= $specialCharacters;
    }

    // Funzione per generare la password
    for ($i = 0; $i < $_GET['length']; $i++) {
        // Prendiamo un carattere random in base alla posizione
        $positionRandom = rand(0, strlen($totalCharacters) - 1);
        // Generiamo il carattere preso da totalCharacters in modo randomico
        $randomCharacter = substr($totalCharacters, $positionRandom, 1);

        $newPassword .= $randomCharacter;
    }
}

session_start();

$_SESSION['new_password'] = $newPassword;

?>