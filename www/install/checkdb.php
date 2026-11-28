<?php

$json = NULL;
$code = 200;
$link = NULL;
$retval = "";


$json = json_decode(file_get_contents('php://input'));


if ($json === NULL) {

    $code = 400;
    $retval = "Petición al servidor no válida";
} else {

    $json->dbserverport = (int) $json->dbserverport;
    if ($json->dbserverport <= 0) {
        $json->dbserverport = 3306;
    }

    if ($json->dbserveraddress === NULL || trim($json->dbserveraddress) === "") {
        $code = 400;
        $retval = "Dirección del servidor de base no válida";
    } else if ($json->dbserverusername === NULL || trim($json->dbserverusername) === "") {
        $code = 400;
        $retval = "Nombre de usuario de la base de datos no válido";
    } else if ($json->dbserverpassword === NULL || trim($json->dbserverpassword) === "") {
        $code = 400;
        $retval = "Contraseña de la base de datos no válida";
    } else if ($json->dbtablename === NULL || trim($json->dbtablename) === "") {
        $code = 400;
        $retval = "Nombre de la tabla de la base de datos no válido";
    } else {

        $link = @mysqli_connect($json->dbserveraddress, $json->dbserverusername, $json->dbserverpassword, $json->dbtablename, $json->dbserverport);
        if (!$link) {


            $code = 500;
            $retval = "Error al conectar a la base de datos";
        }
    }
}

http_response_code($code);
print(json_encode($retval));
exit(0);



