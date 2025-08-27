<?php
include '../db.php';
include '../auth.php';
include '../links.php';

if (!isAdmin()) {
    die("⛔ Access Denied!");
}

// Delete User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
}


$result = $conn->query("SELECT * FROM users");
?>


<!-- --------------------------  -->
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Admin- List</title>
  <link rel="stylesheet" href="../css/DashboardA.css">
  
</head>
 <body>
  <main class="container-card" role="main" aria-label="User management interface">
   
    <a href="../logout.php" class="btn" id="btnLogout" title="Logout" aria-label="Logout">
     <i class="fas fa-sign-out-alt me-1"></i> Logout</a>



   <h1>Admin Management</h1>
   <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <!-- <button aria-label="Add new user" class="btn btn-purple" data-bs-target="#userModal" data-bs-toggle="modal" id="btnAddUser" type="button">
     <i class="fas fa-user-plus me-2"></i> Add New User
    </button>
     -->
    <a href="../Add.php" aria-label="Add new user" class="btn btn-purple"  id="btnAddUser">
      <i class="fas fa-user-plus me-2"></i> Add New User
    </a>
    <input aria-label="Search users by name or email" class="form-control w-auto" id="searchInput" placeholder="Search users..." type="search"/>
   </div>
   <div class="table-responsive">
    <table aria-describedby="userTableCaption" class="table table-hover align-middle text-center" id="userTable">
     <caption id="userTableCaption" class="visually-hidden">List of users with actions</caption>
     <thead>
      <tr>
       <th scope="col">Id</th>
       <th scope="col">Name</th>
       <th scope="col">Email</th>
       <th scope="col">Role</th>
       <th scope="col" style="min-width: 120px;">Actions</th>
      </tr>
     </thead>
     <tbody id="userTableBody">
      <!-- Users will be dynamically inserted here -->
<?php while($row = $result->fetch_assoc()) { ?>

       <tr>
        <form action="" method="post">
            <td><?php echo $row['id']; ?><input type="hidden" name="id" value="<?php echo $row['id']; ?>"></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['role']; ?></td>
            <td>
            <!-- <button type="submit" name="update">Update</button> -->
             <!-- <a href="" class="btn fs-5"><i class="bi bi-highlighter"></i></a> -->
              <a href="../Update.php?id=<?php echo $row['id'] ?>" class="btn btn-purple fs-5 "><i class="bi bi-highlighter"></i></a>
            <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete user?')" class="btn btn-danger fs-5"><i class="bi bi-trash3"></i></a>
        </td>
        </form>
       </tr>
<?php } ?>

     </tbody>
    </table>
   </div>
  </main>

 </body>
</html>