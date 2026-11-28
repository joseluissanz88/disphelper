<?php

function createDB($json) {

    $link = NULL;
    $query = '';
    $sqlScript = '';
    $retval = TRUE;

    $link = @mysqli_connect($json->dbserveraddress, $json->dbserverusername, $json->dbserverpassword, $json->dbtablename, $json->dbserverport);

    $query = '';
    $sqlScript = file(__DIR__ . '/disphelper.sql');
    foreach ($sqlScript as $line) {

        $startWith = substr(trim($line), 0, 2);
        $endWith = substr(trim($line), -1, 1);

        if (!empty($line) && $startWith != '--' && $startWith != '/*' && $startWith != '//' && $retval !== FALSE) {

            $query = $query . $line;
            if ($endWith == ';') {
                $retval = @mysqli_query($link, $query);
                $query = '';
            }
        }
    }

    if ($retval !== FALSE) {

        $retval = TRUE;
    }

    return $retval;
}

function createAdminAccount($json) {

    $link = NULL;
    $stament = NULL;
    $adminid = 0;
    $adminemail = '';
    $adminpassword = '';
    $adminrole = 1;
    $adminname = '';
    $adminlastname = '';
    $retval = FALSE;

    $adminemail = $json->accountaddress;
    $adminname = $json->accountname;
    $adminlastname = $json->accountlastname;
    $adminpassword = strtoupper(hash("sha256", $json->accountpassword));

    $link = @mysqli_connect($json->dbserveraddress, $json->dbserverusername, $json->dbserverpassword, $json->dbtablename, $json->dbserverport);
    if ($link) {
        try {
            @mysqli_autocommit($link, FALSE);
            if (($stament = mysqli_prepare($link, "INSERT INTO `users`(`id`,`email`, `password`, `role`) VALUES (?,?,?,?)"))) {

                @mysqli_stmt_bind_param($stament, 'isss', $adminid, $adminemail, $adminpassword, $adminrole);
                @mysqli_stmt_execute($stament);
                $adminid = mysqli_insert_id($link);
                if (($stament = mysqli_prepare($link, "INSERT INTO `admin`(`id`, `name`, `lastname`) VALUES (?,?,?)"))) {

                    @mysqli_stmt_bind_param($stament, 'iss', $adminid, $adminname, $adminlastname);
                    @mysqli_stmt_execute($stament);
                }
            }
            $retval = @mysqli_commit($link);

            if ($retval === FALSE) {

                @mysqli_rollback($link);
            }
        } catch (Exception $e) {
            @mysqli_rollback($link);
        }
    }
    
    return $retval;
}

function createConfigFiles($json) {

    $url = $json->url;
    if (substr($url, strlen($url) - 1, 1) !== '/') {
        $url = $url . '/';
    }

    $configfile = "{
    \"urlbase\": \".\",
    \"appsfolder\": \"apps\",
    \"appsfileindex\": \"appsindex.json\",
    \"deviceuserappsfileindex\": \"deviceuserappsfileindex.json\",
    \"tutorappsfileindex\": \"tutorappsfileindex.json\",
    \"enclosureappsfileindex\": \"enclosureappsfileindex.json\",
    \"preloaderclass\": \"IntegratorPreloader\",
    \"preloaderfile\": \"WIntegrator/js/esmeralda/projects/disphelper/IntegratorPreloader.js\",
    \"storeuserconfigkey\": \"disphelper\",
    \"mode\": 0,
    \"resturl\": \"" . $url . "rest\"
}\n";
    $setttingsfile = "<?php

// settings.php

define('APP_ROOT', __DIR__ . '/..');

return [
    'settings' => [
        'displayErrorDetails' => true,
        'determineRouteBeforeAppMiddleware' => false,
        'doctrine' => [
            // if true, metadata caching is forcefully disabled
            'dev_mode' => true,
            // path where the compiled metadata info will be cached
            // make sure the path exists and it is writable
            'cache_dir' => APP_ROOT . '/var/doctrine',
            // you should add any other path containing annotated entity classes
            'metadata_dirs' => [APP_ROOT . '/src/Entity'],
            'connection' => [
                'driver' => 'pdo_mysql',
                'host' => '$json->dbserveraddress',
                'port' => $json->dbserverport,
                'dbname' => '$json->dbtablename',
                'user' => '$json->dbserverusername',
                'password' => '$json->dbserverpassword',
                'charset' => 'utf8'
            ]
        ],
        'disphelper' => [
            'secret' => '" . time() . "',
            'smtpserveraddress' => '$json->smtpserveraddress',
            'smtpserverport' => $json->smtpserverport,
            'smptserverusername' => '$json->smtpserverusername',
            'smptserverpassword' => '$json->smtpserverpassword',
            'smptserverauth' => true,
            'smptserversecurity' => $json->smtpsecurity,
            'from'=>'$json->smtpserverfromaddress'
        ]
    ]
];\n";
    $fp = NULL;
    $retval = FALSE;
    try {
        $fp = @fopen(__DIR__ . '/../conf/config.json', 'w');
        @fwrite($fp, $configfile);
        @fclose($fp);
        $fp = @fopen(__DIR__ . '/../rest/src/settings.php', 'w');
        @fwrite($fp, $setttingsfile);
        @fclose($fp);
        $retval = (@unlink(__DIR__ . '/../index.php') === TRUE && @copy(__DIR__ . '/../index.html.old', __DIR__ . '/../index.html') === TRUE);
    } catch (Exception $e) {
        
    }
    return $retval;
}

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

    $json->smtpserverport = (int) $json->smtpserverport;
    $json->smtpsecurity = (int) $json->smtpsecurity;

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
    } else if ($json->url === NULL || trim($json->url) === "") {
        $code = 400;
        $retval = "URL de la página no válida";
    } else if ($json->smtpserveraddress === NULL || trim($json->smtpserveraddress) === "") {
        $code = 400;
        $retval = "Dirección del servidor SMTP no válida";
    } else if ($json->smtpserverport <= 0) {
        $code = 400;
        $retval = "Puerto del servidor SMTP no válido";
    } else if (filter_var($json->smtpserverfromaddress, FILTER_VALIDATE_EMAIL) == FALSE) {

        $code = 400;
        $retval = "Dirección de correo electrónico para envios no válida";
    } else if ($json->smtpserverusername === NULL || trim($json->smtpserverusername) === "") {
        $code = 400;
        $retval = "Usuario SMTP no válido";
    } else if ($json->smtpserverpassword === NULL || trim($json->smtpserverpassword) === "") {
        $code = 400;
        $retval = "Contraseña SMTP no válida";
    } else if ($json->smtpsecurity < 0 || $json->smtpserverpassword > 2) {
        $code = 400;
        $retval = "Tipo de segurida SMTP no válida";
    } else if ($json->accountname === NULL || trim($json->accountname) === "") {
        $code = 400;
        $retval = "Nombre del administrador no válido";
    } else if ($json->accountlastname === NULL || trim($json->accountlastname) === "") {
        $code = 400;
        $retval = "Apellidos del administrador no válidos";
    } else if (filter_var($json->accountaddress, FILTER_VALIDATE_EMAIL) == FALSE) {

        $code = 400;
        $retval = "Dirección de correo electrónico del administrador no válida";
    } else if ($json->accountpassword === NULL || trim($json->accountpassword) === "") {
        $code = 400;
        $retval = "Contraseña del administrador no es válida";
    } else if (createDB($json) === FALSE) {

        $code = 500;
        $retval = "Error al crear la base de datos";
    } else if (createAdminAccount($json) === FALSE) {

        $code = 500;
        $retval = "Error al crear la cuenta de administrador";
    } else if (createConfigFiles($json) === FALSE) {

        $code = 500;
        $retval = "Error al crear los archivos de configuración";
    } else {

        $code = 200;
        $retval = "OK";
        
    }
}

http_response_code($code);
print(json_encode($retval));
exit(0);



