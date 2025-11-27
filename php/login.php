<?php
header('Content-Type: application/json');

// Recibir JSON
$input = json_decode(file_get_contents("php://input"), true);

$nomUsuario = $input["nomUsuario"] ?? null;
$password = $input["password"] ?? null;

if ($password !== "1234") {
    echo json_encode(["error" => "Credenciales incorrectas"]);
    exit;
}

// HEADER JWT
$header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
$headerB64 = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');

// PAYLOAD JWT
$payload = json_encode([
    "nomUsuario" => $nomUsuario,
    "role" => "user",
    "iat" => time(),
    "exp" => time() + 3600
]);
$payloadB64 = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');

// SECRETO DEL SERVIDOR
$secret = "MI_SECRETO_SUPER_SEGURO";

// FIRMA
$signature = hash_hmac('sha256', "$headerB64.$payloadB64", $secret, true);
$signatureB64 = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

// TOKEN FINAL
$jwt = "$headerB64.$payloadB64.$signatureB64";

echo json_encode([
    "status" => "ok",
    "token" => $jwt
]);
?>