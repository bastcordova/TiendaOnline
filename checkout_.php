<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://sandbox.paypal.com/sdk/js?client-id=AfUjs95yN7kUVQX8rWlG_-7OTFehhVuDSgHPndlekBDz3Y3iP-sLf74rwRC743xE0pFEV3B0CHO1tp7o&currency=USD"></script>
</head>
<body>
    <div id="paypal-button-container"></div>
    <script>
        paypal.Buttons({
            style:{
                color: 'blue',
                shape: 'pill',
                label: 'pay'
            },
            createOrder: function(data, actions){
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: 100
                        }
                    }]
                });
            },

            onApprove: function(data,actions) {
                actions.order.capture().then(function (detalles){
                    window.location.href="completado.html"
                });
            },

            onCancel: function(data){
                alert("Compra cancelada")
                console.log(data);
            }
        }).render('#paypal-button-container');
    </script>
</body>
</html>