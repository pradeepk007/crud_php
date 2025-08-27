
<?php
include 'db.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
                // header("Location: Pract.php");
            } else {
                header("Location: users/dashboard.php");
                // header('Location: Pract.php');
            }
            exit();
        } else {
            // $error = "❌ Invalid password!";
            echo "<script>alert('invalid Password');</script>";
        }
    } else {
        $error = "❌ No user found with this email!";
    }
}
?>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Login</title>
  <link rel="stylesheet" href="css/login.css">
  <?php include 'links.php' ?>
 </head>
 <body>
  <div class="position-relative w-100" style="min-height: 100vh;">
   <div class="circle circle1"></div>
   <div class="circle circle2"></div>
   <div class="circle circle3"></div>
   <div class="circle circle4"></div>
   <main class="d-flex justify-content-center align-items-center h-100">
    <section class="login-card" id="login-card" aria-label="Login form container">
     <div class="text-center mb-4">
      <!-- <img alt="Minimalistic user icon in purple gradient style" class="mx-auto mb-3" height="80" src="https://storage.googleapis.com/a1aa/image/55b886e8-9587-45cc-dd67-32336f747cef.jpg" width="80"/> -->
      <h1 class="h3 fw-bold text-dark mb-1">Welcome Back</h1>
      <p class="text-secondary fw-semibold mb-0">Please login to your account</p>
     </div>
     <form id="login-form" novalidate method="post" >
      <div class="form-floating mb-4 position-relative">
       <input aria-label="Email address" autocomplete="username" class="form-control form-control-lg" id="email" name="email" placeholder="Email Address" required type="email"/>
       <label for="email">Email Address</label>
      </div>
      <div class="form-floating mb-4 position-relative">
       <input aria-label="Password" autocomplete="current-password" class="form-control form-control-lg pe-5" id="password" name="password" placeholder="Password" required type="password"/>
       <label for="password">Password</label>
       <button aria-label="Toggle password visibility" class="password-toggle-btn" id="toggle-password" type="button" tabindex="0">
        <!-- <i class="fas fa-eye"></i> -->
       </button>
      </div>
      <button aria-label="Log in" class="btn btn-purple btn-shine w-100 py-3 fw-semibold text-white rounded-4 shadow" type="submit" name="login">
       <i class="fas fa-sign-in-alt me-2"></i> Log In
      </button>
     </form>
     <!-- <p class="mt-4 text-center text-secondary fw-semibold">
      Don't have an account?
      <a class="text-purple fw-bold text-decoration-none" href="#" tabindex="0">Sign Up</a>
     </p> -->
    </section>
   </main>
  </div>


  <style>
   .btn-purple {
      background-color: #7c3aed;
    }
    .btn-purple:hover,
    .btn-purple:focus {
      background-color: #5b21b6;
      color: #fff;
    }
  </style>
 </body>
</html>
<?php
    // if you dont know password then chek
    
// $hash = password_hash("admin123", PASSWORD_DEFAULT);
// echo $hash;

// $2y$10$yxpdmfGt/L8yN.v/hiGJTeaLOTfQ5J3L5oZzgvsSUPMntERfxRNKa == admin123

?>
