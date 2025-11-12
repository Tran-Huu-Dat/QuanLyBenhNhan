<?php
$hoten = $_POST["hoten"];
$trinhdo = $_POST['trinhdo'];
$dt = $_POST['dienthoai'];
$ngaysinh = $_POST['ngaysinh'];
$diachi = $_POST['diachi'];
//kết nối cơ sở dữ liệu
require_once 'ketnoi.php';

$them_sql = "INSERT INTO nhansu (hoten, trinhdo, dienthoai, ngaysinh, diachi)
             VALUES ('$hoten', '$trinhdo', '$dt', '$ngaysinh', '$diachi')";

if(mysqli_query($conn, $them_sql)){
  echo "<script>
      alert('Thêm nhân viên thành công');
      window.location.href = 'lietke.php';
  </script>";
}
else{
  echo "<script>
      alert('Thêm nhân viên thất bại');
      window.location.href = 'them.html';
  </script>";
}



