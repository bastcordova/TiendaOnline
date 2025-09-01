<?php

require '../config/config.php';
require '../config/database.php';
require '../vendor/autoload.php';  

use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

$db = new Database();
$con = $db->conectar();

date_default_timezone_set('America/Santiago');
// Clave secreta para decodificar el token 
$secretKey = 'mi_secreto_jwt';

// Leer los detalles de la transacción
$json = file_get_contents('php://input');
$datos = json_decode($json, true);

echo '<pre>';
print_r($datos);
echo '</pre>';

if (is_array($datos)) {
    $id_transaccion = $datos['detalles']['id'];
    $total = $datos['detalles']['purchase_units'][0]['amount']['value'];
    $status = $datos['detalles']['status'];
    $fecha = $datos['detalles']['update_time'];
    $fecha_nueva = date('Y-m-d H:i:s', strtotime($fecha));
    $email = $datos['detalles']['payer']['email_address'];
    $id_cliente = $datos['detalles']['payer']['payer_id'];

    // Verificar si el usuario está autenticado mediante JWT
    if (isset($_COOKIE['auth_token'])) {
        $token = $_COOKIE['auth_token'];

        try {
            // Decodificar el token JWT usando la clave secreta
            $decoded = JWT::decode($token, new Key($secretKey, 'HS256'));
            $id_users = $decoded->id;  // Obtener el user_id del token

            // Insertar los detalles de la compra en la base de datos
            $sql = $con->prepare("INSERT INTO compra (id_users, id_transaccion, fecha, status, email, id_cliente, total ) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $sql->execute([$id_users, $id_transaccion, $fecha_nueva, $status, $email, $id_cliente, $total ]);
            $id = $con->lastInsertId();

            if ($id > 0) {
                $productos = isset($_SESSION['carrito']['productos']) ? $_SESSION['carrito']['productos'] : null;

                if ($productos != null) {
                    foreach ($productos as $clave => $cantidad) {
                        $sql = $con->prepare("SELECT id, nombre, precio, descuento FROM productos WHERE id=? AND activo=1");
                        $sql->execute([$clave]);
                        $row_prod = $sql->fetch(PDO::FETCH_ASSOC);

                        $precio = $row_prod['precio'];
                        $descuento = $row_prod['descuento'];
                        $precio_desc = $precio - (($precio * $descuento) / 100);

                        $sql_insert = $con->prepare("INSERT INTO detalle_compra (id_compra, id_producto, nombre, precio, cantidad) VALUES (?, ?, ?, ?, ?)");
                        $sql_insert->execute([$id, $clave, $row_prod['nombre'], $precio_desc, $cantidad]);
                    }
                }

                // Limpiar el carrito de la sesión
                unset($_SESSION['carrito']);
            }

        } catch (Exception $e) {
            // Manejar el error si el token no es válido
            echo 'Error: Token no válido. ' . $e->getMessage();
            exit();
        }
    } else {
        // Si no hay token JWT, redirigir o manejar el error
        echo 'Error: No autenticado.';
        exit();
    }
}


