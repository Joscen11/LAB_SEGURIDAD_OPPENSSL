<?php
//Datos que se quieren firmar:
$datos = 'Este texto será firmado. Thanks for your attention :)';
//Se deben crear dos claves aparejadas, una clave pública y otra privada
//A continuación el array de configuración para la creación del juego de claves

$opensslCnfPath = 'c:/wamp64/bin/php/php8.4.15/extras/ssl/openssl.cnf';

$configArgs = array(
    'config' => $opensslCnfPath, // Ruta explicita de wamp
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA
);
$resourceNewKeyPair = openssl_pkey_new($configArgs);
if (!$resourceNewKeyPair) {
    echo '<div class="output-text error">';
    echo 'Puede que tengas problemas con la ruta indicada en el array de configuración "$configArgs" ';
    echo openssl_error_string(); //en el caso que la función anterior de openssl arrojará algun error, este sería visualizado gracias a esta línea
    echo '</div>';
    exit;
}
//obtengo del recurso $resourceNewKeyPair la clave publica como un string 
$details = openssl_pkey_get_details($resourceNewKeyPair);
$publicKeyPem = $details['key'];
//obtengo la clave privada como string dentro de la variable $privateKeyPem (la cual es pasada por referencia)
if (!openssl_pkey_export($resourceNewKeyPair, $privateKeyPem, NULL, $configArgs)) {
    echo '<div class="output-text error">';
    echo openssl_error_string(); //en el caso que la función anterior de openssl arrojará algun error, este sería visualizado gracias a esta línea
    echo '</div>';
    exit;
}
//guardo la clave publica y privada en disco:
file_put_contents('keys/private_key.pem', $privateKeyPem);
file_put_contents('keys/public_key.pem', $publicKeyPem);
//si bien ya tengo cargado el string de la clave privada, lo voy a buscar a disco para verificar que el archivo private_key.pem haya sido correctamente generado:
$privateKeyPem = file_get_contents('keys/private_key.pem');
//obtengo la clave privada como resource desde el string
$resourcePrivateKey = openssl_get_privatekey($privateKeyPem);
//crear la firma dentro de la variable $firma (la cual es pasada por referencia)
if (!openssl_sign($datos, $firma, $resourcePrivateKey, OPENSSL_ALGO_SHA256)) {
    echo '<div class="output-text error">';
    echo openssl_error_string(); //en el caso que la función anterior de openssl arrojará algun error, este sería visualizado gracias a esta línea
    echo '</div>';
    exit;
}
// guardar la firma en disco:
file_put_contents('keys/signature.dat', $firma);
// comprobar la firma

// Envoltura HTML para el diseño de la tarjeta contenedora
echo '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Firma Digital</title>
</head>
<body>
<div class="container">
    <h2>Resultado del Proceso Criptográfico</h2>';

if (openssl_verify($datos, $firma, $publicKeyPem, 'sha256WithRSAEncryption') === 1) {
    echo '<div class="output-text valida">✓ ';
    echo 'la firma es valida y los datos son confiables';
    echo '</div>';
} else {
    echo '<div class="output-text invalida">✗ ';
    echo 'la firma es invalida y/o los datos fueron alterados';
    echo '</div>';
}

echo '</div>
</body>
</html>';
?>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #387de5;
        color: #333;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .container {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        max-width: 550px;
        width: 100%;
        text-align: center;
    }
    h2 {
        margin-top: 0;
        color: #1a202c;
        font-size: 1.4rem;
        border-bottom: 2px solid #edf2f7;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }
    .output-text {
        padding: 15px 20px;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        display: inline-block;
        margin-top: 10px;
    }
    .valida {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .invalida {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .error {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
        text-align: left;
        font-family: monospace;
        font-size: 0.9rem;
    }
</style>