<?php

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

session_start();

$_SESSION['new_password'] = $newPassword;

?>