<?php  
include 'config.php';
// ດຶງຂໍ້ມູນສິນຄ້າທັງໝົດມາກ່ອນ (ສ່ວນນີ້ໃນໂຄ້ດເກົ່າຂອງທ່ານຫຼຸດຫາຍໄປ)
$sql_pro = "SELECT * FROM product";
$stm_pro = $conn->query($sql_pro);
$product = $stm_pro->fetchAll(PDO::FETCH_ASSOC);

include 'header.php'; 
include 'banner.php'; 
?>
    
    <div class="box-add-product">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="offer-box-product">
                        <img class="img-fluid" src="images/add-img-01.jpg" alt="" />
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="offer-box-product">
                        <img class="img-fluid" src="images/add-img-02.jpg" alt="" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="product-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title-all text-center">
                        <h1>Fruits & Vegetables</h1>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed sit amet lacus enim.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-center">
                        <div class="button-group filter-button-group">
                            <button class="active" data-filter="*">All products</button>
                        </div>
                    </div>
                </div>
            </div>

           <div class="row special-list">
                <?php 
                if (!empty($product)) {
                    foreach ($product as $row) { 
                ?>
                    <div class="col-lg-3 col-md-6 special-grid">
                        <div class="products-single fix">
                            <div class="box-img-hover">
                                <img src="images/<?php echo $row['pro_pic']; ?>" class="img-fluid" alt="Image">
                            </div>
                            <div class="why-text">
                                <h4><?php echo $row['pro_name']; ?></h4>
                                <h5 style="background: none !important; padding: 0 !important; color: #000000;"><?php echo number_format($row['pro_price'], 0); ?> ກີບ</h5>                                
                                
                                <button class="btn btn-sm" style="background-color: #b0bc34 !important; color: #ffffff !important; border: none;" onclick="window.location.href='about.php?pro_id=<?php echo $row['pro_id']; ?>'"> Add to Cart</button>     
                            </div>
                        </div>
                    </div>
                <?php 
                    } 
                } else {
                    echo "<div class='col-12 text-center'><p>ບໍ່ມີຂໍ້ມູນສິນຄ້າໃນລະບົບ</p></div>";
                }
                ?>
            </div>
        </div>
    </div>
<?php  include 'footer.php'; ?>