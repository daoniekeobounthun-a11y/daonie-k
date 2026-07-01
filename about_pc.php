<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pro_id = intval($_POST['pro_id']);
    $pro_price = floatval($_POST['pro_price']);
    $qty = intval($_POST['qty']);

    if (empty($_SESSION['cus_id'])) {
        header("Location: login.php");
        exit();
    }
    $cus_id = $_SESSION['cus_id'];

    // Detect if the column is named bill_id or bill
    $bill_col = 'bill_id';
    try {
        $conn->query("SELECT bill_id FROM bill LIMIT 1");
    } catch (PDOException $e) {
        $bill_col = 'bill';
    }

    try {
        // Find active bill for this customer
        $sql_bill_id = "SELECT * FROM bill WHERE cus_id = :cus_id AND bill_state = 0";
        $stm_bill_id = $conn->prepare($sql_bill_id);
        $stm_bill_id->execute(['cus_id' => $cus_id]);
        $row_bill_id = $stm_bill_id->fetch(PDO::FETCH_ASSOC);
        
        // If no active bill, create one
        if (!$row_bill_id) { 
            $sql_insert_bill = "INSERT INTO bill (cus_id, bill_data, bill_state) VALUES (:cus_id, CURRENT_TIMESTAMP, 0)";
            $stm_insert_bill = $conn->prepare($sql_insert_bill);
            $stm_insert_bill->execute(['cus_id' => $cus_id]);
            
            // Fetch it again to get the inserted bill ID
            $sql_bill_id = "SELECT * FROM bill WHERE cus_id = :cus_id AND bill_state = 0";
            $stm_bill_id = $conn->prepare($sql_bill_id);
            $stm_bill_id->execute(['cus_id' => $cus_id]);
            $row_bill_id = $stm_bill_id->fetch(PDO::FETCH_ASSOC);
        } 
        
        $bill_id = $row_bill_id[$bill_col];
        
        // Check if this specific product is already in the cart (bill_detail)
        $sql_ch_detail = "SELECT * FROM bill_detail WHERE bill_id = :bill_id AND pro_id = :pro_id";
        $stm_ch_detail = $conn->prepare($sql_ch_detail);
        $stm_ch_detail->execute(['bill_id' => $bill_id, 'pro_id' => $pro_id]);
        $row_ch_detail = $stm_ch_detail->fetch(PDO::FETCH_ASSOC);
        
        if (empty($row_ch_detail)) {
            // Product not in cart, insert a new record
            $sql_detail = "INSERT INTO bill_detail (pro_id, price, qty, bill_id) VALUES (:pro_id, :price, :qty, :bill_id)";
            $stm_detail = $conn->prepare($sql_detail);
            $result = $stm_detail->execute([
                'pro_id' => $pro_id,
                'price' => $pro_price,
                'qty' => $qty,
                'bill_id' => $bill_id
            ]);
        } else {
            // Product already in cart, update the quantity
            $sql_detail = "UPDATE bill_detail SET qty = qty + :qty WHERE bill_id = :bill_id AND pro_id = :pro_id";
            $stm_detail = $conn->prepare($sql_detail);
            $result = $stm_detail->execute([
                'qty' => $qty,
                'bill_id' => $bill_id,
                'pro_id' => $pro_id
            ]);
        }

        if ($result) {
            header('location: cart.php');
            exit();
        } else {
            echo "Error adding product to cart."; 
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>