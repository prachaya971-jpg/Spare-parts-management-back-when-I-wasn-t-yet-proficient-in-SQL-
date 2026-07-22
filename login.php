<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" type="text/css" href="https://getbootstrap.com/docs/5.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" type="text/css" href="https://getbootstrap.com/docs/5.2/examples/sign-in/signin.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <title>Login</title>
</head>
<body>
  <?php
  session_start();

  $correct_username = "arun";
  $correct_password = "123456789";

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == $correct_username && $password == $correct_password) {
      echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'เข้าสู่ระบบสำเร็จ',
                    text: 'ยินดีต้อนรับ',
                    confirmButtonText: 'ตกลง'
                }).then(function() {
                    window.location.href = 'product/table_show.php';
                });
              </script>";
      exit();
    } elseif ($username == $correct_username && $password != $correct_password) {
      echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'เข้าสู่ระบบไม่สำเร็จ',
                    text: 'รหัสผ่านไม่ถูกต้อง',
                    confirmButtonText: 'ตกลง'
                }).then(function() {
                    window.location.href = 'login.php';
                });
              </script>";
    } else {
      echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'เข้าสู่ระบบไม่สำเร็จ',
                    text: 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง',
                    confirmButtonText: 'ตกลง'
                }).then(function() {
                    window.location.href = 'login.php';
                });
              </script>";
    }
  }
  ?>
 <main class="form-signin w-100 m-auto d-flex justify-content-center">
  <form method="POST" action="login.php">
    <div style="border: 1px dashed #f08080; background-color:#FFFFE0; width: 500px; padding: 15px;" class="text-center">
      <img src="u.png" alt="" width="350" height="350">
      <div class="form-floating mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" style="border-radius: 8px" required>
        <label>Username</label>
      </div>
      <div class="form-floating mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" style="border-radius: 8px" required>
        <label>Password</label>
      </div>
      <button class="w-100 btn btn-lg btn-primary" type="submit">Login</button>
    </div>
  </form>
</main>

</body>

</html>