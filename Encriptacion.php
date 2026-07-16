<?php

$resultado = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mensaje = trim($_POST["mensaje"]);
    $clave = trim($_POST["clave"]);

    if (!empty($mensaje) && !empty($clave)) {

        // Normalizar clave a 16 caracteres
        $clave = str_pad(substr($clave, 0, 16), 16, "0");

        $metodo = "AES-128-CBC";

        // Generar IV dinámico
        $iv = openssl_random_pseudo_bytes(
            openssl_cipher_iv_length($metodo)
        );

        // Cifrar
        $cifrado = openssl_encrypt(
            $mensaje,
            $metodo,
            $clave,
            0,
            $iv
        );

        // Descifrar
        $descifrado = openssl_decrypt(
            $cifrado,
            $metodo,
            $clave,
            0,
            $iv
        );

        $resultado = [
            "mensaje" => $mensaje,
            "iv" => bin2hex($iv),
            "cifrado" => $cifrado,
            "descifrado" => $descifrado
        ];
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Encriptación Interactiva con OpenSSL</title>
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
    padding: 20px;
}

.container {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    max-width: 700px;
    width: 100%;
}

h1 {
    margin-top: 0;
    color: #1a202c;
    font-size: 1.6rem;
    text-align: center;
    border-bottom: 2px solid #edf2f7;
    padding-bottom: 12px;
    margin-bottom: 25px;
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #2d3748;
}

textarea,
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #cbd5e0;
    border-radius: 8px;
    font-size: 15px;
    box-sizing: border-box;
}

textarea:focus,
input:focus {
    outline: none;
    border-color: #387de5;
}

button {
    width: 100%;
    background: #387de5;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

button:hover {
    background: #2d68c4;
}

.box {
    margin-top: 20px;
    padding: 18px;
    border-radius: 8px;
    border: 1px solid #dbeafe;
    background-color: #f8fafc;
}

.box h2 {
    margin-top: 0;
    color: #1a202c;
    font-size: 1.1rem;
    margin-bottom: 10px;
}

.box p {
    margin: 0;
    word-break: break-word;
    color: #374151;
    font-family: Consolas, monospace;
}

.resultado-correcto {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
}

.resultado-cifrado {
    background-color: #e7f1ff;
    border: 1px solid #b6d4fe;
}

.resultado-iv {
    background-color: #fff3cd;
    border: 1px solid #ffeeba;
}
</style>

</head>

<body>

<div class="container">

    <h1>🔐 Encriptación Interactiva con OpenSSL</h1>

    <form method="POST">

        <label>Mensaje en claro:</label>

        <textarea
            name="mensaje"
            rows="5"
            required><?php echo isset($_POST['mensaje']) ? htmlspecialchars($_POST['mensaje']) : ''; ?></textarea>

        <label>Clave secreta:</label>

        <input
            type="text"
            name="clave"
            required
            value="<?php echo isset($_POST['clave']) ? htmlspecialchars($_POST['clave']) : ''; ?>">

        <button type="submit">
            Encriptar
        </button>

    </form>

<?php if($resultado): ?>

    <div class="box">
        <h2>📄 Mensaje Original</h2>
        <p><?php echo htmlspecialchars($resultado["mensaje"]); ?></p>
    </div>

    <div class="box">
        <h2>🔑 IV Hexadecimal</h2>
        <p><?php echo htmlspecialchars($resultado["iv"]); ?></p>
    </div>

    <div class="box">
        <h2>🔒 Texto Cifrado</h2>
        <p><?php echo htmlspecialchars($resultado["cifrado"]); ?></p>
    </div>

    <div class="box">
        <h2>🔓 Texto Descifrado</h2>
        <p><?php echo htmlspecialchars($resultado["descifrado"]); ?></p>
    </div>

<?php endif; ?>

</div>

</body>
</html>