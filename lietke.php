<?php
  session_start();
  if(!isset($_SESSION["username"])){
  header("location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<?php include("header.php");?>
<body>
    <div class="container">
      <h1>Danh sách nhân viên</h1>
        <br>
      <!-- Button to Open the Modal -->
      <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#myModal" style="margin-bottom: 15px;">
        Thêm nhân viên
      </button>
      <form action="timkiem.php" method="get" class="d-flex mb-3">
        <input type="search" name="keyword" placeholder="Nhập từ khoá cần tìm...." class="form-control me-2" required>
        <button class="btn btn-outline-info" type="submit" style="width: 100px;">Tìm kiếm</button>
      </form>
      <div class="container mt-3">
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
              //kết nối
              require_once 'ketnoi.php';
              //lệnh truy vấn
              $lietke_sql = "SELECT * FROM nhansu ORDER BY hoten, trinhdo";
              // thực thị
              mysqli_query($conn, $lietke_sql);
              $result = mysqli_query($conn, $lietke_sql);

              //duyệt qua result và in ra
              while($row = mysqli_fetch_assoc($result)) {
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
            ?>
          </tbody>
        </table>
      </div>
    </div>
    <!-- The Modal -->
    <div class="modal" id="myModal">
      <div class="modal-dialog">
        <div class="modal-content">

          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title">Modal Heading</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <!-- Modal body -->
          <div class="modal-body">
            <form action="them.php" method="post">
        <div class="form-group">
          <label for="hoten">Họ tên</label>
          <input
            type="text"
            id="hoten"
            class="form-control"
            name="hoten"
            placeholder="Nhập họ tên"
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
          />
        </div>
        <div class="form-group">
          <label for="ngaysinh">Ngày sinh</label>
          <input
            type="date"
            id="ngaysinh"
            class="form-control"
            name="ngaysinh"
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
          />
        </div>
        <button type="submit" class="btn btn-success">Thêm nhân viên</button>
      </form>
          </div>

          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
          </div>

        </div>
      </div>
    </div>
</body>
<?php include('footer.php');?>
</html>