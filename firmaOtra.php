<?php
//✅ ¿Qué puedes hacer con ese certificado?
/*certificados X.509 están orientados a HTTPS o servidores web,
pero también se usan en otras aplicaciones, como la firma y
verificación de archivos o datos.
Ese bloque que te generó es un certificado X.509 en formato PEM, 
y todo indica que la creación y firma del certificado fue exitosa
*/

define("OPEN_SSL_CONF_PATH", "C:/wamp64/bin/php/php8.4.15/extras/ssl/openssl.cnf");
define("OPEN_SSL_CERT_DAYS_VALID", 365);
$configArgs = array(
    'config' => 'C:/wamp64/bin/php/php8.4.15/extras/ssl/openssl.cnf',
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA
);

$dn = array (
    "countryName" => "PA",
    "localityName" => "PA-8",
    "organizationName" => "MEF",
    "commonName" => "Irina Fong",
    "emailAddress" => "dreamsweb7@gmail.com"
);

$resourceNewKeyPair = openssl_pkey_new($configArgs);
if (!$resourceNewKeyPair) {
    echo '<div class="output-text error">Error al generar la clave: ' . openssl_error_string() . '</div>';
    exit;
}

$details = openssl_pkey_get_details($resourceNewKeyPair);
$publicKeyPem = $details['key'];

if (!openssl_pkey_export($resourceNewKeyPair, $privkey, null, $configArgs)) {
    echo '<div class="output-text error">Error al exportar la clave privada: ' . openssl_error_string() . '</div>';
    exit;
}

// ✅ Corrección importante: pasar el recurso, no el string
$csr = openssl_csr_new($dn, $resourceNewKeyPair, $configArgs);
if (!$csr) {
    echo '<div class="output-text error">Error al crear la CSR: ' . openssl_error_string() . '</div>';
    exit;
}

$sscert = openssl_csr_sign($csr, null, $resourceNewKeyPair, OPEN_SSL_CERT_DAYS_VALID, $configArgs);
if (!$sscert) {
    echo '<div class="output-text error">Error al firmar la CSR: ' . openssl_error_string() . '</div>';
    exit;
}

openssl_x509_export($sscert, $certout);

file_put_contents('keysCert/certout.csr', $certout);
file_put_contents('keysCert/privkey.pem', $privkey);


echo '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificado X.509 Generado</title>
</head>
<body>
<div class="container">
    <h2>Generación Exitosa de Certificado X.509</h2>
    <p class="subtitle">El certificado autofirmado ha sido creado y guardado en disco correctamente.</p>
    
    <span class="label">Certificado en formato PEM:</span>
    <pre class="cert-box">' . htmlspecialchars($certout) . '</pre>
</div>
</body>
</html>';
?>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #38bdf8;
        color: #333;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
        box-sizing: border-box;
    }
    .container {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        max-width: 650px;
        width: 100%;
    }
    h2 {
        margin-top: 0;
        color: #0284c7; /* Color azul tecnológico */
        font-size: 1.4rem;
        border-bottom: 2px solid #edf2f7;
        padding-bottom: 12px;
        margin-bottom: 8px;
    }
    .subtitle {
        color: #64748b;
        font-size: 0.95rem;
        margin-bottom: 24px;
        margin-top: 0;
    }
    .label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
        display: block;
    }
    .cert-box {
        background-color: #1e293b; /* Fondo oscuro tipo terminal */
        color: #38bdf8; /* Texto cyan brillante para código */
        padding: 18px;
        border-radius: 8px;
        font-family: 'Courier New', Courier, monospace;
        font-size: 0.85rem;
        line-height: 1.4;
        overflow-x: auto;
        white-space: pre-wrap;
        word-break: break-all;
        border: 1px solid #334155;
        margin: 0;
    }
    .output-text.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        padding: 15px 20px;
        border-radius: 8px;
        font-family: monospace;
        font-size: 0.95rem;
        margin: 10px auto;
        max-width: 650px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
</style>