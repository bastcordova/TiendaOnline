<?php

define("CLIENT_ID", "AfUjs95yN7kUVQX8rWlG_-7OTFehhVuDSgHPndlekBDz3Y3iP-sLf74rwRC743xE0pFEV3B0CHO1tp7o");
define("CURRENCY", "USD");
define("KEY_TOKEN", "APR.wqc-354*");
define("MONEDA", "$");

session_start();

$num_cart = 0;
if(isset($_SESSION['carrito']['productos'])){
    $num_cart = count($_SESSION['carrito']['productos']);
}

?>