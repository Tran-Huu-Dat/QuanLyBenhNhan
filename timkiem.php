<?php
  require_once("ketnoi.php");

  //lấy từ khoá tìm kiếm
  $tukhoa = isset($_GET["keyword"]) ? trim($_GET["keyword"]) :"";
  if($tukhoa == ""){
    header("location: lietke.php");
    exit();
  }
  //Tạo câu lệnh truy vấn
  $sql_TK = "SELECT * FROM nhansu
            WHERE hoten LIKE '%$tukhoa%'
               OR trinhdo LIKE '%$tukhoa%'
            ORDER BY trinhdo, hoten";
  $result = mysqli_query($conn, $sql_TK);
?>

<!DOCTYPE html>
<?php include("header.php");?>
<body>
  <div class="container">
    <h1>Kết quả tìm kiếm</h1>
    <a href="lietke.php" class="btn btn-outline-danger" style="margin-bottom: 15px;">Quay lại danh sách nhân sự</a>
    <table class="table table-dark table-striped">
          <thead>
            <tr>
              <th>Họ tên</th>
              <th>Trình độ</th>
              <th>Điện thoại</th>
              <th>Ngày sinh</th>
              <th>Địa chỉ</th>
              <th>Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if(mysqli_num_rows($result)){
              while($row = mysqli_fetch_array($result)){
                ?>
                <tr>
                    <td><?php echo $row['hoten'];?></td>
                    <td><?php echo $row['trinhdo'];?></td>
                    <td><?php echo $row['dienthoai'];?></td>
                    <td><?php echo $row['ngaysinh'];?></td>
                    <td><?php echo $row['diachi'];?></td>
                    <td>
                      <a href="sua.php?sid=<?php echo $row['id'];?>" class = "btn btn-warning">Sửa</a>
                      <a onclick="return confirm('Bạn có muốn xoá nhân viên này không?');" href="xoa.php?sid=<?php echo $row['id'];?>" class = "btn btn-danger">Xoá</a>
                    </td>
                  </tr>
                <?php
              }
            }
            else{
              echo '<tr>
              <td class="text-center">Không tìm thấy</td>
              </tr>';
            }
            ?>
          </tbody>
          </table>
  </div>
</body>
<?php include('footer.php');?>
</html>