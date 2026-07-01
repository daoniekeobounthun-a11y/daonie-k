<?php 
    session_start(); // 1. ເລີ່ມ Session ເພື່ອກວດສອບການ Login
    include 'config.php'; // 2. ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ

    //  ປ້ອງກັນຂັ້ນທີ 1: ຖ້າບໍ່ທັນ Login ໃຫ້ດີດໄປໜ້າ login.php
    if(empty($_SESSION['cus_id'])) {
        header("Location: login.php");
        exit();
    }

    //  ປ້ອງກັນຂັ້ນທີ 2: ລັອກບໍ່ໃຫ້ເຂົ້າໜ້າຫຼັງນີ້ໂດຍກົງ (ຕ້ອງມີການສົ່ງ pro_id ມາເທົ່ານັ້ນ)
    if(!isset($_GET['pro_id']) || empty($_GET['pro_id'])) {
        // ຖ້າພິມເຂົ້າໜ້ານີ້ໂດຍກົງ ຫຼື ບໍ່ມີ ID ສິນຄ້າ ໃຫ້ດີດກັບໄປໜ້າ index.php ທັນທີ
        header("Location: index.php");
        exit();
    }

    $pro_id = $_GET['pro_id'];
    
    // ດຶງຂໍ້ມູນສິນຄ້າຕາມ ID ທີ່ສົ່ງມາ
    $sql = "SELECT * FROM product WHERE pro_id = :pro_id";
    $stm = $conn->prepare($sql);
    $stm->execute(['pro_id' => $pro_id]);
    $row = $stm->fetch(PDO::FETCH_ASSOC);

    //  ປ້ອງກັນຂັ້ນທີ 3: ຖ້າມີການປ່ຽນ ID ຢູ່ URL ແລ້ວບໍ່ມີ ID ນັ້ນໃນຖານຂໍ້ມູນ ກໍໃຫ້ດີດກັບ index.php
    if(!$row) {
        header("Location: index.php");
        exit();
    }

    include 'header.php'; 
?>
    <div class="about-box-main">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="banner-frame"> 
                        <img class="img-fluid" src="images/<?php echo $row['pro_pic']; ?>" alt="<?php echo $row['pro_name']; ?>" />
                    </div>
                </div>
                <div class="col-lg-6">
    <h2 class="noo-sh-title-top mt-2"> <span><?php echo $row['pro_name']; ?></span></h2>
    
    <input type="text" class="noo-sh-title-top mt-3" value="ລາຄາ : <?php echo number_format($row['pro_price'], 0); ?> ກີບ/kg" readonly>
    
    <form action="about_pc.php" method="POST">
        <input type="hidden" name="pro_id" value="<?php echo $row['pro_id']; ?>">
        
        <input type="hidden" name="pro_price" value="<?php echo $row['pro_price']; ?>">
        
        <span class="mt-5">QTY :</span>
        <input type="number" name="qty" value="1" min="1" class="mt-5" style="width: 80px; text-align: center;"><br>
        
        <button type="submit" class="btn hvr-hover mt-5" style="color:white; background:#b0bc34;">Order products</button>
    </form>
</div>
            </div>
        
            <div class="row my-5">
                <div class="col-sm-6 col-lg-4">
                    <div class="service-block-inner">
                        <h3>We are Trusted</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-block-inner">
                        <h3>We are Professional</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-block-inner">
                        <h3>We are Expert</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>