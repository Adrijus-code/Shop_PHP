<?php
    session_start();
    include_once('db.php');

    if(isset($_GET['orderID'])){
        //$sql = 'S'
        // print("Retrieving order details for order number : {$_GET['orderID']}");
        $sql = "SELECT od.QuantityOrdered,p.ProductName,p.RetailPrice, od.QuantityOrdered * p.RetailPrice as total FROM order_details od INNER JOIN products p ON od.ProductNumber = p.ProductNumber WHERE od.OrderNumber = ?;";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_GET['orderID']]);
        $order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);


    }

    function displayOrder($arr){
        return "
                <tr>
                    <td>{$arr['ProductName']}</td>
                    <td>{$arr['QuantityOrdered']}</td>
                    <td>{$arr['RetailPrice']}</td>
                    <td>{$arr['total']}</td>
                </tr>
        ";
    }

    function calculateTotal($arr){
        $total = 0;
        foreach($arr as $order){
            $total += $order['total'];
        }
        return $total;
    }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>Product name</th>
                    <th>Quantity ordered</th>
                    <th>Retail price</th>
                    <th>Sub total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($order_details as $order){
                        print(displayOrder($order));
                    }
                
                ?>
            </tbody>
        </table>

        <h1><?php print("Total : $".calculateTotal($order_details)); ?></h1>
    </body>
</html>