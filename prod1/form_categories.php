<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            font-family: 'phetsarath ot';
        }
    </style>
    <title>Document</title>
    <script>
        $(function(){
            $('#save').click(function(){
                var prod_id=$('#prod_id').val();
                var cate_id=$('#cate_id').val();
                var prod_name=$('#prod_name').val();
                var qty=$('#qty').val();
                var bprice=$('#bprice').val();
                var sprice=$('#sprice').val();
                var remark=$('#remark').val();
                if (prod_id=="") {
                    Swal.fire({
                        icon:'warning',
                        title:'ກະລຸນາປ້ອນລະຫັດສິນຄ້າ',
                        text:'ກົດ OK ເພື່ອດຳເນິນການຕໍ່',
                    });
                }else if (cate_id=="") {
                    Swal.fire({
                        icon:'warning',
                        title:'ກະລຸນາເລືອກປະເພດສິນຄ້າ',
                        text:'OK',
                    });
                }else if (prod_name=="") {
                    Swal.fire({
                        icon:'warning',
                        title:'ກະລຸນາປ້ອນຊື່ສິນຄ້າ',
                        text:'OK',
                    });
                }else if (qty=="") {
                    Swal.fire({
                        icon:'warning',
                        title:'ກະລຸນາປ້ອນຈຳນວນສິນຄ້າ',
                        text:'OK',
                    });
                }else if (bprice=="") {
                    Swal.fire({
                        icon:'warning',
                        title:'ກະລຸນາປ້ອນລາຄາຊື້',
                        text:'OK',
                    });
                }else if (sprice=="") {
                    Swal.fire({
                        icon:'warning',
                        title:'ກະລຸນາປ້ອນລາຄາຂາຍ',
                        text:'OK',
                    });
                }else{
                    $.post('insert_products.php',{
                            prod_id:prod_id,
                            cate_id:cate_id,
                            prod_name:prod_name,
                            qty:qty,
                            bprice:bprice,
                            sprice:sprice,
                            remark:remark
                        },function(output){
                            $(".show").html(output);
                        });
                }
            })
        })
    </script>
</head>
<style>
    body{
        font-family:phetsarath OT;
    }
</style>
<body>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center bg-info text-light">
                        <h3>ຟອມບັນທືກຂໍ້ມູນສິນຄ້າ</h3>
                    </div>
                    <div class="card-body">
                        <form action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="">ລະຫັດໂຄດ</label>
                                        <input type="number" class="form-control" id="prod_id" placeholder="ປ້ອນລະຫັດບາໂຄດ:100000001">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">ຊື່ປະເພດສິນຄ້າ</label>
                                        <select name="" id="cate_id" class="form-control">
                                            <option value="">ເລືອກປະເພດສິນຄ້າ</option>
                                            <?php
                                            include('../connect.php');
                                            /** @var mysqli $conn*/
                                            $sql=mysqli_query($conn,"select*from categories");
                                            while ($data =mysqli_fetch_array($sql)) {
                                                    
                                            ?>
                                            <option value="<?php echo $data['cate_id'];?>">
                                                <?php echo $data['cate_name'];?>
                                            </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">ຊື່ສິນຄ້າ</label>
                                        <input type="text" class="form-control" id="prod_name" placeholder="ປ້ອນຊື່ສິນຄ້າ">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">ຈຳນວນສິນຄ້າ</label>
                                        <input type="number" class="form-control" placeholder="00000" id="qty">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="">ລາຄາຊື້</label>
                                        <input type="number" class="form-control" placeholder="000.00" id="bprice">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">ລາຄາຂາຍ</label>
                                        <input type="number" class="form-control" placeholder="000.00" id="sprice">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">ໝາຍເຫດ</label>
                                        <textarea name="remark" id="remark" class="form-control" placeholder="ສະແດງຄວາມຄິດເຫັນ(ຖ້າມີ)"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3 text-center">
                                <button type="button" class="btn btn-primary send" id="save">
                                    <i class="fas fa-save"></i>ບັນທືກ
                                </button>
                                <button type="button" class="btn btn-danger" id="reset">
                                    <i class="fas fa-redo fa-spin"></i>ລ້າງ
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="show"></div>
                    </div>
                </div>
                <div class="col-md-3"></div>
            </div>
        </div>
    </div>
</body>
</html>