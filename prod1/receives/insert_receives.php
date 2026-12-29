<?php
include('../connect.php');
/** @var mysqli $conn
 **/
$prod_id = $_POST['prod_id'];
$r_qty = $_POST['r_qty'];
$r_price = $_POST['r_price'];
$r_amount = $_POST['r_amount'];
$remark = $_POST['remark'];
$sql = mysqli_query($conn,"
insert into receives (prod_id,r_qty,r_price,r_amount,r_date,r_time,remark) value ('$prod_id','$r_qty','$r_price','$r_amount',
curdate(),curtime(),'$remark')");
if($sql){
    mysqli_query($conn,"
    update products set qty=qty+'$r_qty',bprice= '$r_price' where
    prod_id='$prod_id' ");
    echo"<script>
    Swal.fire({
    position:'top',
    icon:'success',
    title:'ບັນທຶກສຳເລັດ',
    showConfirmButton:false,
    timer:1500,
    });
    window.setTimeout(function(){
    location.reload();
    },1500);
    </script>";
    
}else{
    echo "ປເອຮຂໍ້ມູນບໍ່ໄດ້";
}
?>