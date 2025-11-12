<?php
$id = $_GET["sid"];

require_once("ketnoi.php");

$laytt_sql = "SELECT * FROM nhansu WHERE id = $id";

$result = mysqli_query($conn,$laytt_sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<?php include("header.php");?>
  <body>
    <div class="container">
      <h1>Sửa thông tin nhân viên</h1>
      <form action="capnhat.php" method="post">
        <input type="hidden" name="sid", id="sid" value="<?php echo $id?>">
        <div class="form-group">
          <label for="hoten">Họ tên</label>
          <input
            type="text"
            id="hoten"
            class="form-control"
            name="hoten"
            placeholder="Nhập họ tên"
            value="<?php echo $row['hoten']?>"
          />
        </div>
        <div class="form-group">
          <label for="trinhdo">Trình độ</label>
          <input
            type="text"
            id="trinhdo"
            class="form-control"
            name="trinhdo"
            placeholder="Nhập trình độ"
            value="<?php echo $row['trinhdo']?>"
          />
        </div>
        <div class="form-group">
          <label for="dienthoai">Điện thoại</label>
          <input
            type="text"
            id="dienthoai"
            class="form-control"
            name="dienthoai"
            placeholder="Nhập SĐT"
            value="<?php echo $row['dienthoai']?>"
          />
        </div>
        <div class="form-group">
          <label for="ngaysinh">Ngày sinh</label>
          <input
            type="date"
            id="ngaysinh"
            class="form-control"
            name="ngaysinh"
            value="<?php echo date('Y-m-d', strtotime($row['ngaysinh'])); ?>"
          />
        </div>
        <div class="form-group">
          <label for="diachi">Địa chỉ</label>
          <input
            type="text"
            id="diachi"
            class="form-control"
            name="diachi"
            placeholder="Nhập địa chỉ"
            value="<?php echo $row['diachi']?>"
          />
        </div>
        <button class="btn btn-success">Xác nhận</button>
      </form>
    </div>
  </body>
  <?php include('footer.php');?>
</html>


