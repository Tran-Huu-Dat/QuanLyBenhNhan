<?php
$id = $_GET["sid"];

require_once("ketnoi.php");
$xoa_sql = "DELETE FROM nhansu WHERE id = $id";

if(mysqli_query($conn, $xoa_sql)){
   echo "<script>
      alert('Xoá nhân viên thành công');
      window.location.href = 'lietke.php';
    </script>";
}
else{
  echo "<script>
      alert('Xoá nhân viên thành công');
      window.location.href = 'lietke.php';
    </script>";
}
