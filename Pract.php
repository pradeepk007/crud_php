<!-- CREATE DATABASE role_system;
USE role_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user'
);

-- Insert default admin
INSERT INTO users (name, email, password, role)
VALUES ('Admin', 'admin@test.com', 
        '$2y$10$yxpdmfGt/L8yN.v/hiGJTeaLOTfQ5J3L5oZzgvsSUPMntERfxRNKa', 
        'admin');
-- password = admin123 -->




    <!-- if you dont know password then chek
    
$hash = password_hash("admin123", PASSWORD_DEFAULT);
echo $hash;

$2y$10$yxpdmfGt/L8yN.v/hiGJTeaLOTfQ5J3L5oZzgvsSUPMntERfxRNKa == admin123 -->



<?php
include 'db.php';
include 'auth.php';

// if (!isUser()) {
//     die("⛔ Access Denied!");
// }

$id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id=$id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if (isset($_POST['change'])) {
    $oldpass = $_POST['oldpass'];
    $newpass = $_POST['newpass'];

    if (password_verify($oldpass, $user['password'])) {
        $hashed = password_hash($newpass, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$hashed' WHERE id=$id");
        
        echo "<script>alert('✅ Password changed successfully!');</script>";
        
    } else {
        
        echo "<script>alert('❌ Old password incorrect!');</script>";

    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>User Profile</title>
  <link rel="stylesheet" href="css/User.css">
  <?php include 'links.php'; ?>
</head>
<body>
  <main
    role="main"
    aria-label="User profile"
    class="profile-card text-center"
  >
    <!-- prifile images with circle -->
    <img
      alt="User Image"
      class="profile-img mb-4"
      src="img/userPro.jpg"
      width="150"
      height="150"
    />
    <h1 class="h3 mb-3"><?php echo $user['name'] ?></h1>
    <div class="mb-4 text-start">
      <div class="d-flex align-items-center mb-3">
        <i class="fas fa-envelope info-icon"></i>
        <span class="text-dark text-break"><?php echo $user['email']; ?></span>
      </div>
      <div class="d-flex align-items-center mb-3">
        <i class="fas fa-user-tag info-icon"></i>
        <span class="text-dark">Role: <?php echo strtoupper($user['role']);  ?></span>
      </div>
      <div class="d-flex align-items-center mb-1">
        <i class="fas fa-lock info-icon"></i>
        <span class="text-dark">Password: 
          <input type="password" readonly value="<?php echo $user['password'] ?>" style="border: none; background:transparent;">  
        </span>
      </div>
      <div class="text-end mt-1">
        <a href="#" class="change-password" id="changePasswordLink" tabindex="0">Change Password</a>
      </div>
    </div>
    <a href="../logout.php" class="btn btn-purple w-100"
      aria-label="Logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </main>

  <!-- Change Password Modal -->
  <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-3">
        <div class="modal-header border-0">
          <h5 class="modal-title text-purple-700 fw-semibold" id="changePasswordModalLabel">Change Password</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="changePasswordForm" method="post" novalidate>
          <div class="modal-body">
            <div class="mb-3">
              <label for="currentPassword" class="form-label fw-semibold text-dark">Current Password</label>
              <input type="password" class="form-control" id="currentPassword" name="oldpass" required aria-describedby="currentPasswordHelp" autocomplete="current-password" />
              <div class="invalid-feedback">Please enter your current password.</div>
            </div>
            <div class="mb-3">
              <label for="newPassword" class="form-label fw-semibold text-dark">New Password</label>
              <input type="password" class="form-control" id="newPassword" name="newpass" required minlength="8" aria-describedby="newPasswordHelp" autocomplete="new-password" />
              <div class="invalid-feedback">Please enter a new password with at least 8 characters.</div>
            </div>
            <div class="mb-3">
              <label for="confirmPassword" class="form-label fw-semibold text-dark">Confirm New Password</label>
              <input type="password" class="form-control" id="confirmPassword" name="confirmPass" required autocomplete="new-password" />
              <div class="invalid-feedback">Passwords do not match.</div>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-outline-purple fw-semibold" data-bs-dismiss="modal">Cancel</button>
             <button type="submit" class="btn btn-purple fw-semibold d-flex align-items-center gap-2" name="change">
              <i class="fas fa-save"></i> Save
            </button>

          </div>
        </form>
      </div>
    </div>
  </div>


  <!-- <script src="../js/User.js"></script> -->
   <script>
      
    // Add purple outline for btn-outline-purple
    const style = document.createElement('style');
    style.textContent = `
      .btn-outline-purple {
        color: #6f42c1;
        border-color: #6f42c1;
      }
      .btn-outline-purple:hover, .btn-outline-purple:focus {
        background-color: #6f42c1;
        color: white;
        border-color: #5a32a3;
        box-shadow: 0 0.5rem 1rem rgb(90 50 163 / 0.6);
      }
    `;
    document.head.appendChild(style);

    // Show modal on clicking Change Password link
    const changePasswordLink = document.getElementById('changePasswordLink');
    const changePasswordModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
    changePasswordLink.addEventListener('click', (e) => {
      e.preventDefault();
      changePasswordModal.show();
    });

   </script>
</body>
</html>