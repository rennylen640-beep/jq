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
    <script>
        $(function() {
            $("#prod_id").keyup(function() {
                var prod_id = $('#prod_id').val();
                $.post('get_prod_name.php', {
                    prod_id: prod_id
                }, function(output) {
                    $("#prod_name").val(output);
                });
                $.post('get_bprice.php', {
                    prod_id: prod_id
                }, function(output) {
                    $('#r_bprice').val(output);
                });
            });
            $('#r_bprice').keyup(function() {
                var r_bprice = parseInt($("#r_bprice").val());
                var r_qty = parseInt($("#r_qty").val());
                var totals = parseInt(r_price * r_qty) || 0;
                $("#r_amount").val(totals);
            })
            $('#r_qty').keyup(function() {
                var r_bprice = parseInt($("#r_bprice").val());
                var r_qty = parseInt($("#r_qty").val());
                var totals = parseInt(r_bprice * r_qty) || 0;
                $("#r_amount").val(totals);
            });
        
        $(function() {
            $(".submit").click(function() {
                var prod_id = $("#prod_id").val();
                var r_qty = $("#r_qty").val();
                var r_bprice = $("#r_bprice").val();
                var r_amountk = $("#r_amount").val();
                var remark = $("#remark").val();
                if (prod_id == "") {
                    Swal.fire({
                        icon: 'warning',
                        title: 'ກະລຸນນາປ້ອນລະະຫັດສິນຄ້າ',
                        showConfirmButton: false,
                        timer: 1500,
                    })
                } else if (r_qty == "") {
                    Swal.fire({
                        icon: 'warning',
                        title: 'ກະລຸນນາປ້ອນຈຳນວນ',
                        showConfirmButton: false,
                        timer: 1500,
                    })
                } else {
                    $.post("insert_receives.php", {
                        prod_id: prod_id,
                        r_qty: r_qty,
                        r_bprice: r_bprice,
                        r_amount: r_amount,
                        remark: remark
                    }, function(output) {
                        $('.a').html(output);
                    });
                }
            });
        })
});
    </script>
    <title>Document</title>
</head>

<body>
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-dark text-light text-center">
                        <h3><span class="text-primary">ຟອມ</span>ບັນທືກຂໍ້ມູນ<span class="text-warning">ນຳເຂົ້າ</span>ສິນຄ້າ</h3>
                    </div>
                    <div class="card-body">
                        <form action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">ລະຫັດສິນຄ້າ</label>
                                        <input type="text" class="form-control" placeholder="ປ້ອນລະຫັດສິນຄ້າ" name="" id="prod_id">
                                    </div>
                                    <div class="form-group">
                                        <label for="">ຊື່ສິນຄ້າ</label>
                                        <input type="text" class="form-control" placeholder="ປ້ອນຊື່ສິນຄ້າ" name="" id="prod_name" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="">ຈຳນວນນຳເຂົ້າ</label>
                                        <input type="text" class="form-control" placeholder="ປ້ອນຈຳນວນ" name="" id="r_qty">
                                    </div>
                                    <div class="form-group">
                                        <label for="">ລາຄາຊື້</label>
                                        <input type="text" class="form-control" placeholder="ປ້ອນລາຄານຳເຂົ້າ" name="" id="r_bprice" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">ລວມເປັນເງິນ</label>
                                        <input type="text" class="form-control" placeholder="ປ້ອນລວມເປັນເງິນ" name="" id="r_amount" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="">ໜາຍເຫດ</label>
                                        <textarea class="form-control" placeholder="ປ້ອນໜາຍເຫດ" name="remark"></textarea>
                                    </div>
                                </div>
                                <div class="form-group mt-3 text-center">
                                    <button type="button" class="btn btn-primary submit">
                                        <i class="fas fa-save"></i>ບັນທືກ
                                    </button>
                                    <button type="reset" class="btn btn-outline-danger">
                                        <i class="fas fa-sync-alt fa-spin"></i>ລ້າງ
                                    </button>
                                </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="a">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>