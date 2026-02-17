<?php
// ENDPOINT DELETE - delete.php
// DELETE http://localhost/api/Delete.php

require_once "Config.php";

$input = json_decode(file_get_contents("php://input"), true);
$usuario = $input["user"] ?? "";

if ($usuario === "") {
    http_response_code(400);
    echo json_encode(["success" => false, "mensaje" => "Falta el parámetro 'user'"]);
    exit;
}

try {
    $sql = "DELETE FROM usuarios WHERE usuario = ?";
    $stmt = $db->conn->prepare($sql);
    $stmt->execute([$usuario]);

    if ($stmt->rowCount() > 0) {
        http_response_code(200);
        echo json_encode(["success" => true, "mensaje" => "Usuario eliminado correctamente"]);
    } else {
        http_response_code(404);
        echo json_encode(["success" => false, "mensaje" => "Usuario no encontrado"]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "mensaje" => "Error en la eliminación: " . $e->getMessage()]);
}
?>
