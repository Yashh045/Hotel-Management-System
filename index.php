<?php
   session_start();
   include 'mysql_DB/db.php';

   if (!isset($_SESSION['user_id'])) {
      header('Location: login.php');
      exit();
   }

   $currentUserRole = $_SESSION['role'];
   $createUserError = '';
   $createUserSuccess = '';

   if (
      $currentUserRole === 'admin' &&
      $_SERVER['REQUEST_METHOD'] === 'POST' &&
      isset($_POST['create_user'])
   ) {
      $fullName = trim($_POST['full_name'] ?? '');
      $username = trim($_POST['username'] ?? '');
      $password = $_POST['password'] ?? '';
      $role = $_POST['role'] ?? '';

      if ($fullName === '' || $username === '' || $password === '' || !in_array($role, ['admin', 'user'], true)) {
         $createUserError = 'Please fill all user fields correctly.';
      } else {
         $fullNameEsc = mysqli_real_escape_string($conn, $fullName);
         $usernameEsc = mysqli_real_escape_string($conn, $username);
         $passwordHash = password_hash($password, PASSWORD_DEFAULT);
         $insertUser = "INSERT INTO users (username, password, role, full_name)
                        VALUES ('$usernameEsc', '$passwordHash', '$role', '$fullNameEsc')";

         try {
            if (mysqli_query($conn, $insertUser)) {
               $createUserSuccess = 'User account created successfully.';
            } else {
               $createUserError = 'Username already exists or invalid data.';
            }
         } catch (mysqli_sql_exception $e) {
            $createUserError = 'Username already exists or invalid data.';
         }
      }
   }
?>

<html lang='en'>

<head>
   <meta charset='UTF-8'>
   <meta http-equiv='X-UA-Compatible' content='IE=edge'>
   <meta name='viewport' content='width=device-width, initial-scale=1.0'>
   <title>Hotel Management System</title>
   <script src='https://kit.fontawesome.com/526f94b3cb.js' crossorigin='anonymous'></script>
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
      integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
   <link rel='shortcut icon' href='images/' type='image/x-icon'>
   <link rel="shortcut icon" href="data:image/png;base64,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" type="image/x-icon">
   <link href='css/style.css' rel='stylesheet'>
</head>

<body onload="loadReservations()">
   
<!-- Start of Container -->
   <div class="container">
      <hr>
      <h1>Hotel Management System</h1>
      <div class="d-flex justify-content-between align-items-center">
         <p class="mb-0">
            Signed in as <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
            (<strong><?php echo htmlspecialchars(ucfirst($currentUserRole)); ?></strong>)
         </p>
         <div>
            <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
         </div>
      </div>
      <hr>
      <?php if ($currentUserRole === 'admin') { ?>
      <form id="reservationForm">
         <div class="row">
            <div class="col-sm-4">
               <div class="form-group">
                  <label for="customer_firstname">Guest First Name</label>
                  <input type="text" class="form-control" id="customer_firstname" required>
               </div>
            </div>
            <div class="col-sm-4">
               <div class="form-group">
                  <label for="customer_middlename">Guest Middle Name</label>
                  <input type="text" class="form-control" id="customer_middlename">
               </div>
            </div>
            <div class="col-sm-4">
               <div class="form-group">
                  <label for="customer_lastname">Guest Last Name</label>
                  <input type="text" class="form-control" id="customer_lastname" required>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  <label for="room_type">Room Type</label>
                  <input type="text" class="form-control" id="room_type" required>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  <label for="room_number">Room Number</label>
                  <input type="text" class="form-control" id="room_number" required>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  <label for="customer_phone">Phone Number</label>
                  <input type="text" class="form-control" id="customer_phone" required>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  <label for="customer_email">Email Address</label>
                  <input type="email" class="form-control" id="customer_email" required>
               </div>
            </div>
            <div class="col-sm-4">
               <div class="form-group">
                  <label for="customer_address">Address</label>
                  <input type="text" class="form-control" id="customer_address">
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  <label for="checkin_date">Check-in Date</label>
                  <input type="date" class="form-control" id="checkin_date" required>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  <label for="checkout_date">Check-out Date</label>
                  <input type="date" class="form-control" id="checkout_date" required>
               </div>
            </div>
            <div class="col-sm-2">
               <div class="form-group">
                  <label for="price">Room Rate</label>
                  <input type="number" step="0.01" class="form-control" id="price" required>
               </div>
            </div>
            <div class="col-sm-2">
               <div class="form-group">
                  <label for="total_amount">Total Amount</label>
                  <input type="number" step="0.01" class="form-control" id="total_amount" required>
               </div>
            </div>
            <div class="col-sm-2">
               <div class="form-group">
                  <label for="paid_amount">Paid Amount</label>
                  <input type="number" step="0.01" class="form-control" id="paid_amount" required>
               </div>
            </div>
            <div class="col-sm-2">
               <div class="form-group">
                  <label for="status">Reservation Status</label>
                  <select class="form-control" id="status">
                     <option value="booked">Booked</option>
                     <option value="checked_in">Checked In</option>
                     <option value="checked_out">Checked Out</option>
                     <option value="cancelled">Cancelled</option>
                  </select>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  <label for="stay_plan">Stay Plan</label>
                  <input type="text" class="form-control" id="stay_plan" placeholder="e.g. Weekend package">
               </div>
            </div>
         </div>

         <div class="col-md-12">
            <hr>
            <button type="submit" class="btn btn-primary"> <i class="fa fa-save"></i> Save Reservation</button>
         </div>
      </form>

      <div class="row mt-4">
         <div class="col-lg-12">
            <hr>
            <h5>Room Inventory</h5>
            <form id="roomForm" class="mb-4">
               <div class="form-row">
                  <div class="col-md-3 mb-3">
                     <label for="room_number_input">Room Number</label>
                     <input type="text" class="form-control" id="room_number_input" required>
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="room_type_input">Room Type</label>
                     <input type="text" class="form-control" id="room_type_input" required>
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="room_price_input">Price</label>
                     <input type="number" step="0.01" class="form-control" id="room_price_input" required>
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="room_status_input">Status</label>
                     <select class="form-control" id="room_status_input">
                        <option value="available">Available</option>
                        <option value="booked">Booked</option>
                        <option value="occupied">Occupied</option>
                        <option value="maintenance">Maintenance</option>
                     </select>
                  </div>
               </div>
               <button type="submit" class="btn btn-success">Add / Update Room</button>
            </form>
            <div id="loadrooms"></div>
         </div>
      </div>

      <div class="row mt-4">
         <div class="col-lg-12">
            <hr>
            <h5>Customer Profiles</h5>
            <form id="customerForm" class="mb-4">
               <div class="form-row">
                  <div class="col-md-3 mb-3">
                     <label for="cust_firstname">First Name</label>
                     <input type="text" class="form-control" id="cust_firstname" required>
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="cust_middlename">Middle Name</label>
                     <input type="text" class="form-control" id="cust_middlename">
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="cust_lastname">Last Name</label>
                     <input type="text" class="form-control" id="cust_lastname" required>
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="cust_email">Email</label>
                     <input type="email" class="form-control" id="cust_email" required>
                  </div>
               </div>
               <div class="form-row">
                  <div class="col-md-4 mb-3">
                     <label for="cust_phone">Phone</label>
                     <input type="text" class="form-control" id="cust_phone" required>
                  </div>
                  <div class="col-md-8 mb-3">
                     <label for="cust_address">Address</label>
                     <input type="text" class="form-control" id="cust_address">
                  </div>
               </div>
               <button type="submit" class="btn btn-info">Save Customer</button>
            </form>
            <div id="loadcustomers"></div>
         </div>
      </div>

      <div class="row mt-4">
         <div class="col-lg-12">
            <hr>
            <h5>Staff Management</h5>
            <form id="staffForm" class="mb-4">
               <div class="form-row">
                  <div class="col-md-3 mb-3">
                     <label for="staff_firstname">First Name</label>
                     <input type="text" class="form-control" id="staff_firstname" required>
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="staff_lastname">Last Name</label>
                     <input type="text" class="form-control" id="staff_lastname" required>
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="staff_role">Role</label>
                     <input type="text" class="form-control" id="staff_role" required>
                  </div>
                  <div class="col-md-3 mb-3">
                     <label for="staff_email">Email</label>
                     <input type="email" class="form-control" id="staff_email" required>
                  </div>
               </div>
               <div class="form-row">
                  <div class="col-md-4 mb-3">
                     <label for="staff_phone">Phone</label>
                     <input type="text" class="form-control" id="staff_phone" required>
                  </div>
               </div>
               <button type="submit" class="btn btn-warning">Save Staff Member</button>
            </form>
            <div id="loadstaff"></div>
         </div>
      </div>

      <div class="row">
         <div class="col-lg-12">
            <hr>
            <h5 id="create-user">Create User Account</h5>

      <div class="row">
         <div class="col-lg-12">
            <hr>
            <h5 id="create-user">Create User Account</h5>

            <?php if ($createUserError !== '') { ?>
               <div class="alert alert-danger"><?php echo htmlspecialchars($createUserError); ?></div>
            <?php } ?>
            <?php if ($createUserSuccess !== '') { ?>
               <div class="alert alert-success"><?php echo htmlspecialchars($createUserSuccess); ?></div>
            <?php } ?>

            <form method="POST" action="">
               <input type="hidden" name="create_user" value="1">
               <div class="row">
                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                     </div>
                  </div>
                  <div class="col-md-2">
                     <div class="form-group">
                        <label for="role">Role</label>
                        <select class="form-control" id="role" name="role" required>
                           <option value="user">Normal User</option>
                           <option value="admin">Admin</option>
                        </select>
                     </div>
                  </div>
                  <div class="col-md-1 d-flex align-items-end">
                     <button type="submit" class="btn btn-success mb-3">Create</button>
                  </div>
               </div>
            </form>
         </div>
      </div>

      <div class="row">
         <div class="col-lg-12">
            <hr>
            <h5>Post Notice</h5>
            <div class="form-group">
               <textarea class="form-control" id="notice_text" rows="3" placeholder="Write notice here..."></textarea>
            </div>
            <button type="button" class="btn btn-warning" onclick="postNotice()">Post Notice</button>
         </div>
      </div>
      <?php } ?>

      <div class="row">
         <div class="col-lg-12">
            <hr>
            <div id="loadnotices"></div>
         </div>
      </div>

      <!-- Start of Table -->
      <div class="row">
         <div class="col-lg-12">
            <hr>
            <div id="loadrecords">
               <!-- Load Data from ajaxquery.php -->
            </div>
         </div>
      </div>
      <!-- End of Table -->
   </div>
   <!-- End of Container -->

   <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
   <script>
      const USER_ROLE = "<?php echo htmlspecialchars($currentUserRole); ?>";
   </script>
   <script src="js/script.js"></script>
</body>

</html>