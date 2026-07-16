<?PHP 

/*¿Próximo paso?
El primer archivo que se debe crear es FirmaOtra para crear 
el certificado y la llave privada.
Paso 1: Verificar la firma
Un ejemplo fuera del contexto web sería:
Firmar un mensaje (o archivo) con la clave privada.
Verificar esa firma con el certificado público.
✅ Ejemplo práctico: Firmar y verificar un mensaje en PHP
*/

$mensaje = "Este es un mensaje confidencial";
//Código para firmarlo:

// Cargar la clave privada desde el archivo generado
$privateKey = file_get_contents('keysCert/privkey.pem');
$privKeyResource = openssl_pkey_get_private($privateKey);

// Firmar el mensaje
openssl_sign($mensaje, $firmaBinaria, $privKeyResource, OPENSSL_ALGO_SHA256);

// Convertir la firma a base64 para almacenarla o enviarla
$firmaBase64 = base64_encode($firmaBinaria);

echo '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auditoría de Firmas Digitales</title>
</head>
<body>
<div class="container">
    <h2>Auditoría de Firma y Verificación</h2>
    
    <span class="label">Mensaje Original:</span>
    <div class="msg-box">' . htmlspecialchars($mensaje) . '</div>';

// Mostrar la firma generada envolviéndola en diseño
echo '<span class="label">Firma Digital (Base64):</span>';
echo '<div class="cert-box">' . $firmaBase64 . '</div>';


/*
¿Próximo paso?
El primer archivo que se debe crear es FirmaOtra para crear 
el certificado y la llave privada.
El segundo archivo que se debe crear es Firmar Mensaje
Paso 2: Verificar la firma
Ahora, del otro lado, alguien tiene tu certificado público (certout.csr) y quiere verificar la firma:
*/
// Cargar el certificado generado
$cert = file_get_contents('keysCert/certout.csr');
$pubKeyResource = openssl_pkey_get_public($cert);

// Convertir la firma desde base64
$firmaBinaria = base64_decode($firmaBase64);

// Verificar la firma
$ok = openssl_verify($mensaje, $firmaBinaria, $pubKeyResource, OPENSSL_ALGO_SHA256);

if ($ok === 1) {
    echo '<div class="status-badge success">✅ Firma válida. El mensaje no fue alterado.</div>';
} elseif ($ok === 0) {
    echo '<div class="status-badge danger">❌ Firma inválida. El mensaje pudo haber sido modificado.</div>';
} else {
    echo '<div class="status-badge error">⚠ Error al verificar la firma: ' . openssl_error_string() . '</div>';
}

echo '</div>
</body>
</html>';
?>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #cc9a25;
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
        color: #0f172a; 
        font-size: 1.4rem;
        border-bottom: 2px solid #edf2f7;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }
    .label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: block;
    }
    .msg-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 12px 16px;
        border-radius: 6px;
        font-size: 1rem;
        color: #334155;
        margin-bottom: 20px;
    }
    .cert-box {
        background-color: #c6a14b; 
        color: #f1f5f9; 
        padding: 14px;
        border-radius: 8px;
        font-family: 'Courier New', Courier, monospace;
        font-size: 0.85rem;
        line-height: 1.4;
        overflow-x: auto;
        white-space: pre-wrap;
        word-break: break-all;
        border: 1px solid #334155;
        margin-bottom: 20px;
    }
    .status-badge {
        padding: 15px 20px;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        margin-top: 5px;
        border: 1px solid transparent;
    }
    .success {
        background-color: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
    }
    .danger {
        background-color: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }
    .error {
        background-color: #fff3cd;
        color: #856404;
        border-color: #ffeeba;
    }
</style>