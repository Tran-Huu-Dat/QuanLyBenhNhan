<?php
$id = $_POST["sid"];
$hoten = $_POST["hoten"];
$trinhdo = $_POST["trinhdo"];
$dienthoai = $_POST["dienthoai"];
$ngaysinh = $_POST["ngaysinh"];
$diachi = $_POST["diachi"];

require_once("ketnoi.php");

$update_sql = "UPDATE nhansu SET hoten = '$hoten', trinhdo = '$trinhdo', dienthoai = '$dienthoai', ngaysinh = '$ngaysinh', diachi = '$diachi' WHERE id = $id";

if(mysqli_query($conn, $update_sql)){
  echo "<script>
      alert('Sửa thông tin nhân viên thành công');
      window.location.href = 'lietke.php';
  </script>";
}
else{
  echo "<script>
      alert('Thêm nhân viên thất bại');
      window.location.href = 'sua.php';
  </script>";
}

