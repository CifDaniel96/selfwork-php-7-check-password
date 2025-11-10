<?php

// Check Password
// La psw deve contenere almeno 8 caratteri 
// La psw deve contenere almeno un carattere in maiuscolo
// La psw deve contenere almeno un numero
// La psw deve contenere almeno un carattere speciale


// Prima condizione
function checkLength($psw){
    if (strlen($psw) >= 8){
        return true;
    }
    return false;
}

// Seconda condizione
function checkUpper($psw){
    for ($i=0; $i < strlen($psw); $i++){
    if (ctype_upper($psw[$i])){
        return true;
        }
    }
    return false;
}


// Terza condizione
function checkNumber($psw){
    for ($i=0; $i < strlen($psw); $i++){
    if (is_numeric($psw[$i])){
        return true;
        }
    }
    return false;
}

// Quarta condizione
function checkSpecial($psw){
    $specialChars = ['!','@','?','#','$','&'];
    for ($i=0; $i < strlen($psw); $i++){
    if (in_array($psw[$i], $specialChars)){
        return true;
    }}
    return false;
}

// Risultato
function result($psw){
    if(!checkLength($psw)){
        echo "La password deve contenere almeno 8 caratteri\n";
        return false;
    }
    if(!checkUpper($psw)){
        echo "La password deve contenere almeno un carattere maiuscolo\n";
        return false;
    }
    if(!checkNumber($psw)){
        echo "La password deve contenere almeno un numero\n";
        return false;
    }
    if(!checkSpecial($psw)){
        echo "La password deve contenere almeno un carattere speciale\n";
        return false;
    }
    echo "La password inserita è corretta!\n";
    return true;
}


// Metodo per poter reinserire la psw in caso non fosse corretta e di interruzione in caso sia corretta
do{
$password = readline("Inserisci la tua password:");
} while(!result($password));