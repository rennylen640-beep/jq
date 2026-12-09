
<?php
include('../connect.php');
 /** @var mysqli $conn*/
$prod_id=$_POST['prod_id'];
$prod_name=$_POST['prod_name'];
$qty=$_POST['qty'];
$bprice=$_POST['bprice'];
$sprice=$_POST['sprice'];
$cate_id=$_POST['cate_id'];
$remark=$_POST['remark'];


$select=mysqli_query($conn,"select prod_name from products where prod_id='$prod_id'");
$check=mysqli_num_rows($select);
if($check<>0){
    echo"<script>
    Swal.fire({
    icon:'error',
    text:'ມີລະຫັດສິນຄ້ານີ້ແລ້ວ',
    })
    </script>";
}else{
    $insert=mysqli_query($conn,"insert into products set prod_id='$prod_id', cate_id='$cate_id', prod_name='$prod_name', qty='$qty', bprice='$bprice', sprice='$sprice', remark='$remark'");
    if($insert){
    echo"<script>
    Swal.fire({
    icon:'success',
    text:'ບັນທືກຂໍ້ມູນສຳເລັດ',
    timer:1500,
    showConfirmButton:false,
    });
    window.setTimeout(function(){
        window.location='form_products.php';
    },1500);
    </script>";
    }else{
        echo"ບັນທືກຂໍ້ມູນລົ້ມແຫຼວ: ".mysqli_error($conn);
    }
}
?>