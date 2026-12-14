<?php

function getDatabase() {
    static $db = null;
    if ($db == null) {
        $db = new mysqli("localhost","root","","dochelp",3306);
    }
    return $db;
}

function query($query) {
    $db = getDatabase();
    $result = $db->query($query);

    if ($result instanceof mysqli_result) {
        return $result-> fetch_all(MYSQLI_ASSOC);

    }
    return $result;
}

?>