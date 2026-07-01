<?php
session_start(); // ຕ້ອງເລີ່ມ session ຢູ່ເທິງສຸດສະເໝີ
include "config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pw = $_POST['password'];

    // ໃຊ້ Prepared Statement ເພື່ອຄວາມປອດໄພ ປ້ອງກັນການຖືກແຮກ
    $sql = "SELECT * FROM custommer WHERE cus_email = :email AND cus_password = :pw";
    $stm = $conn->prepare($sql);
    $stm->execute([
        'email' => $email,
        'pw' => $pw
    ]);
    $row = $stm->fetch(PDO::FETCH_ASSOC);

    if (!empty($row)) {
        $_SESSION['cus_id'] = $row['cus_id'];
        $_SESSION['cus_name'] = $row['cus_name'];
        
        // ເມື່ອ Login ຜ່ານ ໃຫ້ໄປໜ້າ index.php
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('ອີເມວ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ!'); window.location.href='login.php';</script>";
        exit();
    }
} else {
    // ຖ້າບໍ່ມີການກົດປຸ່ມ Login 进来 ໃຫ້ດີດໄປໜ້າ login.php
    header("Location: login.php");
    exit();
}
?>