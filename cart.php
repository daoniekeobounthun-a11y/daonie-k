<?php
// Include config for database connection
include 'config.php';

// Include check_login to verify user session
include 'check_login.php';

$cus_id = $_SESSION['cus_id'];

// Detect if the column is named bill_id or bill
$bill_col = 'bill_id';
try {
    $conn->query("SELECT bill_id FROM bill LIMIT 1");
} catch (PDOException $e) {
    $bill_col = 'bill';
}

// 1. Handle Remove Item Action
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['detail_id'])) {
    $detail_id = intval($_GET['detail_id']);
    try {
        $sql_delete = "DELETE FROM bill_detail 
                       WHERE detail_id = :detail_id 
                       AND bill_id IN (SELECT $bill_col FROM bill WHERE cus_id = :cus_id AND bill_state = 0)";
        $stm_delete = $conn->prepare($sql_delete);
        $stm_delete->execute([
            'detail_id' => $detail_id,
            'cus_id' => $cus_id
        ]);
        header("Location: cart.php");
        exit();
    } catch (PDOException $e) {
        $error_msg = "Error removing item: " . $e->getMessage();
    }
}

// 2. Handle Update Cart Action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['qty']) && is_array($_POST['qty'])) {
        try {
            $conn->beginTransaction();
            foreach ($_POST['qty'] as $detail_id => $qty) {
                $detail_id = intval($detail_id);
                $qty = max(1, intval($qty)); // Prevent 0 or negative quantities
                
                $sql_upd = "UPDATE bill_detail 
                            SET qty = :qty 
                            WHERE detail_id = :detail_id 
                            AND bill_id IN (SELECT $bill_col FROM bill WHERE cus_id = :cus_id AND bill_state = 0)";
                $stm_upd = $conn->prepare($sql_upd);
                $stm_upd->execute(['qty' => $qty, 'detail_id' => $detail_id, 'cus_id' => $cus_id]);
            }
            $conn->commit();
            header("Location: cart.php");
            exit();
        } catch (PDOException $e) {
            $conn->rollBack();
            $error_msg = "Error updating cart: " . $e->getMessage();
        }
    }
}

// 3. Fetch active bill for the logged-in customer
$bill_id = null;
try {
    $sql_bill = "SELECT * FROM bill WHERE cus_id = :cus_id AND bill_state = 0";
    $stm_bill = $conn->prepare($sql_bill);
    $stm_bill->execute(['cus_id' => $cus_id]);
    $row_bill = $stm_bill->fetch(PDO::FETCH_ASSOC);
    
    if ($row_bill) {
        $bill_id = $row_bill[$bill_col];
    }
} catch (PDOException $e) {
    $error_msg = "Error fetching cart details: " . $e->getMessage();
}

// 4. Fetch bill details / products in cart
$cart_items = [];
if ($bill_id) {
    try {
        $sql_items = "SELECT bd.*, p.pro_name, p.pro_pic, p.pro_price 
                      FROM bill_detail bd 
                      JOIN product p ON bd.pro_id = p.pro_id 
                      WHERE bd.bill_id = :bill_id";
        $stm_items = $conn->prepare($sql_items);
        $stm_items->execute(['bill_id' => $bill_id]);
        $cart_items = $stm_items->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error_msg = "Error fetching cart items: " . $e->getMessage();
    }
}

include 'header.php';
?>

<!-- Start All Title Box -->
<div class="all-title-box">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2>Cart</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Shop</a></li>
                    <li class="breadcrumb-item active">Cart</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End All Title Box -->

<!-- Start Cart  -->
<div class="cart-box-main">
    <div class="container">
        <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-12">
                <form method="POST" action="cart.php">
                    <div class="table-main table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Images</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($cart_items)): ?>
                                    <?php foreach ($cart_items as $item): ?>
                                        <?php 
                                        $item_total = $item['price'] * $item['qty']; 
                                        ?>
                                        <tr>
                                            <td class="thumbnail-img">
                                                <a href="about.php?pro_id=<?php echo $item['pro_id']; ?>">
                                                    <img class="img-fluid" src="images/<?php echo htmlspecialchars($item['pro_pic']); ?>" alt="<?php echo htmlspecialchars($item['pro_name']); ?>" />
                                                </a>
                                            </td>
                                            <td class="name-pr">
                                                <a href="about.php?pro_id=<?php echo $item['pro_id']; ?>">
                                                    <?php echo htmlspecialchars($item['pro_name']); ?>
                                                </a>
                                            </td>
                                            <td class="price-pr">
                                                <p><?php echo number_format($item['price'], 0); ?> ກີບ</p>
                                            </td>
                                            <td class="quantity-box">
                                                <input type="number" name="qty[<?php echo $item['detail_id']; ?>]" size="4" value="<?php echo htmlspecialchars($item['qty']); ?>" min="1" step="1" class="c-input-text qty text">
                                            </td>
                                            <td class="total-pr">
                                                <p><?php echo number_format($item_total, 0); ?> ກີບ</p>
                                            </td>
                                            <td class="remove-pr">
                                                <a href="cart.php?action=remove&detail_id=<?php echo $item['detail_id']; ?>" onclick="return confirm('ທ່ານຕ້ອງການລຶບສິນຄ້ານີ້ອອກຈາກກະຕ່າບໍ?');">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">ບໍ່ມີສິນຄ້າໃນກະຕ່າ</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="row my-5">
                        <div class="col-lg-6 col-sm-6">
                            <div class="coupon-box">
                                <div class="input-group input-group-sm">
                                    <input class="form-control" placeholder="Enter your coupon code" aria-label="Coupon code" type="text">
                                    <div class="input-group-append">
                                        <button class="btn btn-theme" type="button">Apply Coupon</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="update-box">
                                <input name="update_cart" value="Update Cart" type="submit">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row my-5">
            <div class="col-lg-8 col-sm-12"></div>
            <div class="col-lg-4 col-sm-12">
                <div class="order-box">
                    <h3>Order summary</h3>
                    <?php
                    $subtotal = 0;
                    foreach ($cart_items as $item) {
                        $subtotal += $item['price'] * $item['qty'];
                    }
                    $discount = 0;
                    $tax = 0;
                    $grand_total = $subtotal - $discount + $tax;
                    ?>
                    <div class="d-flex">
                        <h4>Sub Total</h4>
                        <div class="ml-auto font-weight-bold"> <?php echo number_format($subtotal, 0); ?> ກີບ </div>
                    </div>
                    <div class="d-flex">
                        <h4>Discount</h4>
                        <div class="ml-auto font-weight-bold"> <?php echo number_format($discount, 0); ?> ກีບ </div>
                    </div>
                    <hr class="my-1">
                    <div class="d-flex">
                        <h4>Coupon Discount</h4>
                        <div class="ml-auto font-weight-bold"> 0 ກີບ </div>
                    </div>
                    <div class="d-flex">
                        <h4>Tax</h4>
                        <div class="ml-auto font-weight-bold"> <?php echo number_format($tax, 0); ?> ກີບ </div>
                    </div>
                    <div class="d-flex">
                        <h4>Shipping Cost</h4>
                        <div class="ml-auto font-weight-bold"> Free </div>
                    </div>
                    <hr>
                    <div class="d-flex gr-total">
                        <h5>Grand Total</h5>
                        <div class="ml-auto h5"> <?php echo number_format($grand_total, 0); ?> ກີບ </div>
                    </div>
                    <hr> 
                </div>
            </div>
            <div class="col-12 d-flex shopping-box">
                <a href="checkout.html" class="ml-auto btn hvr-hover">Checkout</a> 
            </div>
        </div>

    </div>
</div>
<!-- End Cart -->

<?php include 'footer.php'; ?>