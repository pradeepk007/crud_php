<?php
include 'db.php';
include 'auth.php';
include 'links.php';

if (!isAdmin()) {
    die("⛔ Access Denied!");
}

// Update User
$ids_up = $_GET['id'];
$res = $conn->query("SELECT * FROM users WHERE id = '$ids_up'");
$row = $res->fetch_assoc();

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET name='$name', email='$email', role='$role' WHERE id=$id";
    $result = $conn->query($sql);

    if ($result) {
      # code...
      echo "<script>alert('Successfully Update.')</script>";
        header("Location: admin/dashboard.php");
                // header("Location: Pract.php");
    }else {
      # code...
      echo "<script>alert('Update faild.')</script>";
    }
    

}

// $result = $conn->query("SELECT * FROM users");
?>


<!-- --------------------------  -->
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Update Profile</title>
  <link rel="stylesheet" href="css/Add.css">
</head>
<body>
  <main role="main" aria-label="User registration form" class="form-container">
    <h1 class="text-center text-purple-700 fw-bold mb-4 fs-3"><span>Update</span> User</h1>
    <form id="registerForm" novalidate autocomplete="off" action="" method="post" class="needs-validation" novalidate>
        <div class="mb-4">
        <label for="registerName" class="form-label">Id</label>
        <input
          type="text"
          class="form-control"
          id="registerId"
          name="id"
          value="<?php echo $row['id']; ?>"
          readonly
          aria-describedby="registerNameHelp"
        />
        <div id="registerNameHelp" class="invalid-feedback">
          Please enter your Id.
        </div>
      </div>  
    <div class="mb-4">
        <label for="registerName" class="form-label">Name</label>
        <input
          type="text"
          class="form-control"
          id="registerName"
          name="name"
          placeholder="Enter full name"
          value="<?php echo $row['name']; ?>"
          required
          aria-describedby="registerNameHelp"
        />
        <div id="registerNameHelp" class="invalid-feedback">
          Please enter your name.
        </div>
      </div>
      <div class="mb-4">
        <label for="registerEmail" class="form-label">Email</label>
        <input
          type="email"
          class="form-control"
          id="registerEmail"
          name="email"
          placeholder="Enter email address"
          required
          value="<?php echo $row['email']; ?>"
          aria-describedby="registerEmailHelp"
        />
        <div id="registerEmailHelp" class="invalid-feedback">
          Please enter a valid email address.
        </div>
      </div>
      <!-- <div class="mb-4">
        <label for="registerPassword" class="form-label">Password</label>
        <div class="input-group">
          <input
            type="password"
            class="form-control"
            id="registerPassword"
            name="password"
            placeholder="Enter password"
            minlength="6"
            value="<?php # echo $row['password']; ?>"
            required
            aria-describedby="registerPasswordHelp"
          />
        </div>
        <div id="registerPasswordHelp" class="invalid-feedback">
          Password must be at least 6 characters.
        </div>
      </div> -->
      <div class="mb-4">
        <label for="registerRole" class="form-label">Role</label>
        <select
          class="form-select"
          id="registerRole"
          name="role"
          required
          aria-describedby="registerRoleHelp"
        >
          <option value="" selected disabled>Select role</option>
          <option value="Admin">Admin</option>
          <option value="User">User</option>
        </select>
        <div id="registerRoleHelp" class="invalid-feedback">
          Please select a role.
        </div>
      </div>
      <button
        type="submit" 
        name="update"
        class="btn btn-purple w-100 d-flex justify-content-center align-items-center gap-2"
      >
        <i class="fas fa-user-plus"></i> UPDATE
      </button>
    </form>
  </main>

  <script>
    // Bootstrap 5 form validation
    (() => {
      'use strict'
      const forms = document.querySelectorAll('.needs-validation')
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }
          form.classList.add('was-validated')
        }, false)
      })
    })()
  </script>
</body>
</html>