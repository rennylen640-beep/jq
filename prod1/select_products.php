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
</head>

<body>
    <div class="container-fluid mt-2">
        <div class="card">
            <div class="card-header bg-success text-light text-center">
                <h3>ລາຍງານຂໍ້ມູນ<b><span class="text-warning">ສິນຄ້າ</span></b></h3>
            </div>
            <div class="card-body">
                <table class="table table-hover table-striped table-bordered table-wrappeer table-sm">
                    <tr>
                        <th class="bg-success text-light">ລະຫັດໂຄ້ດ</th>
                        <th class="bg-success text-light">ຊື່ປະເພດສິນຄ້າ</th>
                        <th class="bg-success text-light">ຊື່ສິນຄ້າ</th>
                        <th class="bg-success text-light">ຈຳນວນ</th>
                        <th class="bg-success text-light">ລາຄາຊື້</th>
                        <th class="bg-success text-light">ລາຄາຂາຍ</th>
                        <th class="bg-success text-light">ໜາຍເຫດ</th>
                        <th class="bg-success text-light">ແກ້ໄຂ</th>
                        <th class="bg-success text-light">ລົບຂໍ້ມູນ</th>
                    </tr>
                    <?php
                    include('../connect.php');
                    /** @var mysqli $conn*/
                    $select = mysqli_query($conn, "select a.cate_name,b.prod_name,b.prod_id,b.qty,b.bprice,b.sprice,b.remark
                    from categories as a,products as b where a.cate_id=b.cate_id");
                    while ($row = mysqli_fetch_array($select)) {
                    ?>
                        <tr>
                            <td><?php echo $row['prod_id']; ?></td>
                            <td><?php echo $row['cate_name']; ?></td>
                            <td><?php echo $row['prod_name']; ?></td>
                            <td><?php echo $row['qty']; ?></td>
                            <td><?php echo $row['bprice']; ?></td>
                            <td><?php echo $row['sprice']; ?></td>
                            <td><?php echo $row['remark']; ?></td>
                            <td><a href="update_products.php?prod_id=<?php echo $row['prod_id']; ?>"
                                    class="btn btn-primary"><i class="fas fa-cog fa-spin"></i>ແກ້ໄຂ</a></td>
                            <td><a href="delete_products.php?prod_id=<?php echo $row['prod_id']; ?>"
                                    class="btn btn-danger delete"><i class="fas fa-trash-alt delete"></i>ແກ້ໄຂ</a></td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</body>

</html>