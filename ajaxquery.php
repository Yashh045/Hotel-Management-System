<!-- Check console if you found any problem here, when it comes to setting up AJAX -->
<!-- CRUD - Create, Read, Update and Delete -->
<?php
   session_start();
   include 'mysql_DB/db.php';

   if (!isset($_SESSION['user_id'])) {
      http_response_code(401);
      echo 'Unauthorized access.';
      exit();
   }

   $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

   mysqli_query(
      $conn,
      "CREATE TABLE IF NOT EXISTS `reservations` (
         `reservation_id` INT NOT NULL AUTO_INCREMENT,
         `customer_firstname` VARCHAR(50) NOT NULL,
         `customer_middlename` VARCHAR(50) DEFAULT '',
         `customer_lastname` VARCHAR(50) NOT NULL,
         `customer_phone` VARCHAR(30) NOT NULL,
         `customer_email` VARCHAR(100) NOT NULL,
         `customer_address` VARCHAR(255) DEFAULT '',
         `room_type` VARCHAR(50) NOT NULL,
         `room_number` VARCHAR(50) NOT NULL,
         `checkin_date` DATE NOT NULL,
         `checkout_date` DATE NOT NULL,
         `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
         `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
         `paid_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
         `status` ENUM('booked','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'booked',
         `stay_plan` VARCHAR(100) DEFAULT '',
         `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (`reservation_id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
   );

   mysqli_query(
      $conn,
      "CREATE TABLE IF NOT EXISTS `rooms` (
         `room_id` INT NOT NULL AUTO_INCREMENT,
         `room_number` VARCHAR(50) NOT NULL,
         `room_type` VARCHAR(50) NOT NULL,
         `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
         `status` ENUM('available','booked','occupied','maintenance') NOT NULL DEFAULT 'available',
         `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (`room_id`),
         UNIQUE KEY (`room_number`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
   );

   mysqli_query(
      $conn,
      "CREATE TABLE IF NOT EXISTS `customers` (
         `customer_id` INT NOT NULL AUTO_INCREMENT,
         `firstname` VARCHAR(50) NOT NULL,
         `middlename` VARCHAR(50) DEFAULT '',
         `lastname` VARCHAR(50) NOT NULL,
         `email` VARCHAR(100) NOT NULL,
         `phone` VARCHAR(30) NOT NULL,
         `address` VARCHAR(255) DEFAULT '',
         `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (`customer_id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
   );

   mysqli_query(
      $conn,
      "CREATE TABLE IF NOT EXISTS `staff` (
         `staff_id` INT NOT NULL AUTO_INCREMENT,
         `firstname` VARCHAR(50) NOT NULL,
         `lastname` VARCHAR(50) NOT NULL,
         `role` VARCHAR(80) NOT NULL,
         `email` VARCHAR(100) NOT NULL,
         `phone` VARCHAR(30) NOT NULL,
         `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (`staff_id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
   );

   mysqli_query(
      $conn,
      "CREATE TABLE IF NOT EXISTS `tblnotice` (
         `noticeid` INT NOT NULL AUTO_INCREMENT,
         `notice_text` TEXT NOT NULL,
         `created_by` VARCHAR(100) NOT NULL,
         `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (`noticeid`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
   );

   // Start of Saving Records into the Database
   if (isset($_POST['savereservation'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can add reservations.';
         exit();
      }

      $customer_firstname = mysqli_real_escape_string($conn, $_POST['customer_firstname'] ?? '');
      $customer_middlename = mysqli_real_escape_string($conn, $_POST['customer_middlename'] ?? '');
      $customer_lastname = mysqli_real_escape_string($conn, $_POST['customer_lastname'] ?? '');
      $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone'] ?? '');
      $customer_email = mysqli_real_escape_string($conn, $_POST['customer_email'] ?? '');
      $customer_address = mysqli_real_escape_string($conn, $_POST['customer_address'] ?? '');
      $room_type = mysqli_real_escape_string($conn, $_POST['room_type'] ?? '');
      $room_number = mysqli_real_escape_string($conn, $_POST['room_number'] ?? '');
      $checkin_date = mysqli_real_escape_string($conn, $_POST['checkin_date'] ?? '');
      $checkout_date = mysqli_real_escape_string($conn, $_POST['checkout_date'] ?? '');
      $price = mysqli_real_escape_string($conn, $_POST['price'] ?? '0');
      $total_amount = mysqli_real_escape_string($conn, $_POST['total_amount'] ?? '0');
      $paid_amount = mysqli_real_escape_string($conn, $_POST['paid_amount'] ?? '0');
      $status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'booked');
      $stay_plan = mysqli_real_escape_string($conn, $_POST['stay_plan'] ?? '');

      $insert = "INSERT INTO `reservations` (customer_firstname, customer_middlename, customer_lastname, customer_phone, customer_email, customer_address, room_type, room_number, checkin_date, checkout_date, price, total_amount, paid_amount, status, stay_plan) VALUES ('$customer_firstname', '$customer_middlename', '$customer_lastname', '$customer_phone', '$customer_email', '$customer_address', '$room_type', '$room_number', '$checkin_date', '$checkout_date', '$price', '$total_amount', '$paid_amount', '$status', '$stay_plan')";
      mysqli_query($conn, $insert);
   }
   // End of Saving Records into the Database

   // Start of Getting Records into the Database
   if (isset($_POST['loadingreservations'])) {
      $select = "SELECT * FROM `reservations` ORDER BY `created_at` DESC";
      $runselect = mysqli_query($conn, $select);
      $count = 1;

      echo '<p>Total Reservations: '.mysqli_num_rows($runselect).'</p>';
      echo '<div class="table-responsive"><table class="table table-bordered table-dark"><thead><tr><th>#</th><th>Guest Name</th><th>Room Type</th><th>Room No.</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Paid</th><th>Status</th><th>Actions</th></tr></thead><tbody>';

      while ($row = mysqli_fetch_assoc($runselect)) {
         $reservationId = (int)$row['reservation_id'];
         $guestName = htmlspecialchars($row['customer_firstname'].' '.$row['customer_middlename'].' '.$row['customer_lastname']);
         $roomType = htmlspecialchars($row['room_type']);
         $roomNumber = htmlspecialchars($row['room_number']);
         $checkin = htmlspecialchars($row['checkin_date']);
         $checkout = htmlspecialchars($row['checkout_date']);
         $totalAmount = number_format((float)$row['total_amount'], 2);
         $paidAmount = number_format((float)$row['paid_amount'], 2);
         $status = htmlspecialchars($row['status']);

         if ($row['status'] === 'checked_in') {
            $statusBadge = '<span class="badge badge-success text-uppercase">Checked In</span>';
         } elseif ($row['status'] === 'checked_out') {
            $statusBadge = '<span class="badge badge-secondary text-uppercase">Checked Out</span>';
         } elseif ($row['status'] === 'cancelled') {
            $statusBadge = '<span class="badge badge-danger text-uppercase">Cancelled</span>';
         } else {
            $statusBadge = '<span class="badge badge-warning text-uppercase">Booked</span>';
         }

         $actionButtons = '<button class="btn btn-sm btn-primary mr-1" onclick="viewInvoice('.$reservationId.')">Invoice</button>';
         if ($isAdmin) {
            $actionButtons .= '<button class="btn btn-sm btn-success mr-1" onclick="changeReservationStatus('.$reservationId.', \''.'checked_in'.'\')">Check In</button>';
            $actionButtons .= '<button class="btn btn-sm btn-secondary mr-1" onclick="changeReservationStatus('.$reservationId.', \''.'checked_out'.'\')">Check Out</button>';
            $actionButtons .= '<button class="btn btn-sm btn-danger" onclick="changeReservationStatus('.$reservationId.', \''.'cancelled'.'\')">Cancel</button>';
         }

         echo '<tr>';
         echo '<td>'.$count++.'.</td>';
         echo '<td>'.$guestName.'</td>';
         echo '<td>'.$roomType.'</td>';
         echo '<td>'.$roomNumber.'</td>';
         echo '<td>'.$checkin.'</td>';
         echo '<td>'.$checkout.'</td>';
         echo '<td>$'.$totalAmount.'</td>';
         echo '<td>$'.$paidAmount.'</td>';
         echo '<td>'.$statusBadge.'</td>';
         echo '<td>'.$actionButtons.'</td>';
         echo '</tr>';
      }

      echo '</tbody></table></div>';
   }
   // End of Getting Records into the Database

   if (isset($_POST['updatereservationstatus'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can update reservation status.';
         exit();
      }

      $reservationId = (int)($_POST['reservation_id'] ?? 0);
      $status = mysqli_real_escape_string($conn, $_POST['action'] ?? 'booked');
      if ($reservationId > 0) {
         mysqli_query($conn, "UPDATE `reservations` SET status='$status' WHERE reservation_id = '$reservationId'");
      }
   }
   
   if (isset($_POST['generateinvoice'])) {
      $reservationId = (int)($_POST['reservationid'] ?? 0);
      if ($reservationId > 0) {
         $result = mysqli_query($conn, "SELECT * FROM `reservations` WHERE reservation_id = '$reservationId' LIMIT 1");
         $reservation = mysqli_fetch_assoc($result);
         if ($reservation) {
            $guest = htmlspecialchars($reservation['customer_firstname'].' '.$reservation['customer_middlename'].' '.$reservation['customer_lastname']);
            $roomType = htmlspecialchars($reservation['room_type']);
            $roomNumber = htmlspecialchars($reservation['room_number']);
            $checkin = htmlspecialchars($reservation['checkin_date']);
            $checkout = htmlspecialchars($reservation['checkout_date']);
            $total = number_format((float)$reservation['total_amount'], 2);
            $paid = number_format((float)$reservation['paid_amount'], 2);
            $balance = number_format((float)$reservation['total_amount'] - (float)$reservation['paid_amount'], 2);
            $status = htmlspecialchars($reservation['status']);
            $stayPlan = htmlspecialchars($reservation['stay_plan']);
            $email = htmlspecialchars($reservation['customer_email']);
            $phone = htmlspecialchars($reservation['customer_phone']);
            $address = htmlspecialchars($reservation['customer_address']);

            echo '<div style="color:#fff; font-family:Arial, sans-serif; text-align:left;">';
            echo '<h3>Hotel Reservation Invoice</h3>';
            echo '<p><strong>Guest:</strong> '.$guest.'<br>';
            echo '<strong>Email:</strong> '.$email.'<br>';
            echo '<strong>Phone:</strong> '.$phone.'<br>';
            echo '<strong>Address:</strong> '.$address.'</p>';
            echo '<p><strong>Room Type:</strong> '.$roomType.'<br>';
            echo '<strong>Room Number:</strong> '.$roomNumber.'<br>';
            echo '<strong>Check-in:</strong> '.$checkin.'<br>';
            echo '<strong>Check-out:</strong> '.$checkout.'<br>';
            echo '<strong>Stay Plan:</strong> '.$stayPlan.'<br>';
            echo '<strong>Status:</strong> '.ucfirst($status).'</p>';
            echo '<hr style="border-color: rgba(255,255,255,0.2);">';
            echo '<p><strong>Total Amount:</strong> $'.$total.'<br>';
            echo '<strong>Paid Amount:</strong> $'.$paid.'<br>';
            echo '<strong>Balance Due:</strong> $'.$balance.'</p>';
            echo '</div>';
         }
      }
   }

   if (isset($_POST['saveroom'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can manage rooms.';
         exit();
      }

      $room_number = mysqli_real_escape_string($conn, $_POST['room_number'] ?? '');
      $room_type = mysqli_real_escape_string($conn, $_POST['room_type'] ?? '');
      $price = mysqli_real_escape_string($conn, $_POST['price'] ?? '0');
      $status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'available');

      if ($room_number !== '') {
         mysqli_query($conn, "INSERT INTO `rooms` (room_number, room_type, price, status) VALUES ('$room_number', '$room_type', '$price', '$status') ON DUPLICATE KEY UPDATE room_type = VALUES(room_type), price = VALUES(price), status = VALUES(status)");
      }
   }

   if (isset($_POST['loadingrooms'])) {
      $result = mysqli_query($conn, "SELECT * FROM `rooms` ORDER BY `room_number` ASC");
      echo '<div class="table-responsive"><table class="table table-bordered table-dark"><thead><tr><th>#</th><th>Room Number</th><th>Type</th><th>Price</th><th>Status</th></tr></thead><tbody>';
      $count = 1;
      while ($row = mysqli_fetch_assoc($result)) {
         echo '<tr>';
         echo '<td>'.$count++.'.</td>';
         echo '<td>'.htmlspecialchars($row['room_number']).'</td>';
         echo '<td>'.htmlspecialchars($row['room_type']).'</td>';
         echo '<td>$'.number_format((float)$row['price'], 2).'</td>';
         echo '<td>'.htmlspecialchars(ucfirst($row['status'])).'</td>';
         echo '</tr>';
      }
      echo '</tbody></table></div>';
   }

   if (isset($_POST['savecustomer'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can manage customers.';
         exit();
      }

      $firstname = mysqli_real_escape_string($conn, $_POST['firstname'] ?? '');
      $middlename = mysqli_real_escape_string($conn, $_POST['middlename'] ?? '');
      $lastname = mysqli_real_escape_string($conn, $_POST['lastname'] ?? '');
      $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
      $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
      $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');

      mysqli_query($conn, "INSERT INTO `customers` (firstname, middlename, lastname, email, phone, address) VALUES ('$firstname', '$middlename', '$lastname', '$email', '$phone', '$address')");
   }

   if (isset($_POST['loadingcustomers'])) {
      $result = mysqli_query($conn, "SELECT * FROM `customers` ORDER BY `created_at` DESC");
      echo '<div class="table-responsive"><table class="table table-bordered table-dark"><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th></tr></thead><tbody>';
      $count = 1;
      while ($row = mysqli_fetch_assoc($result)) {
         $name = htmlspecialchars($row['firstname'].' '.$row['middlename'].' '.$row['lastname']);
         echo '<tr>';
         echo '<td>'.$count++.'.</td>';
         echo '<td>'.$name.'</td>';
         echo '<td>'.htmlspecialchars($row['email']).'</td>';
         echo '<td>'.htmlspecialchars($row['phone']).'</td>';
         echo '<td>'.htmlspecialchars($row['address']).'</td>';
         echo '</tr>';
      }
      echo '</tbody></table></div>';
   }

   if (isset($_POST['savestaff'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can manage staff.';
         exit();
      }

      $firstname = mysqli_real_escape_string($conn, $_POST['firstname'] ?? '');
      $lastname = mysqli_real_escape_string($conn, $_POST['lastname'] ?? '');
      $role = mysqli_real_escape_string($conn, $_POST['role'] ?? '');
      $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
      $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');

      mysqli_query($conn, "INSERT INTO `staff` (firstname, lastname, role, email, phone) VALUES ('$firstname', '$lastname', '$role', '$email', '$phone')");
   }

   if (isset($_POST['loadingstaff'])) {
      $result = mysqli_query($conn, "SELECT * FROM `staff` ORDER BY `created_at` DESC");
      echo '<div class="table-responsive"><table class="table table-bordered table-dark"><thead><tr><th>#</th><th>Name</th><th>Role</th><th>Email</th><th>Phone</th></tr></thead><tbody>';
      $count = 1;
      while ($row = mysqli_fetch_assoc($result)) {
         $name = htmlspecialchars($row['firstname'].' '.$row['lastname']);
         echo '<tr>';
         echo '<td>'.$count++.'.</td>';
         echo '<td>'.$name.'</td>';
         echo '<td>'.htmlspecialchars($row['role']).'</td>';
         echo '<td>'.htmlspecialchars($row['email']).'</td>';
         echo '<td>'.htmlspecialchars($row['phone']).'</td>';
         echo '</tr>';
      }
      echo '</tbody></table></div>';
   }

   // End of Hotel Management Database Operations

   if (isset($_POST['postnotice'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can post notices.';
         exit();
      }

      $noticeText = trim($_POST['notice_text'] ?? '');
      if ($noticeText !== '') {
         $noticeEsc = mysqli_real_escape_string($conn, $noticeText);
         $createdBy = mysqli_real_escape_string($conn, $_SESSION['name'] ?? 'Admin');
         mysqli_query($conn, "INSERT INTO `tblnotice` (notice_text, created_by) VALUES ('$noticeEsc', '$createdBy')");
      }
   }

   if (isset($_POST['deletenotice'])) {
      if (!$isAdmin) {
         http_response_code(403);
         echo 'Only admin can delete notices.';
         exit();
      }

      $noticeId = (int)($_POST['noticeid'] ?? 0);
      if ($noticeId > 0) {
         mysqli_query($conn, "DELETE FROM `tblnotice` WHERE noticeid = '$noticeId'");
      }
   }

   if (isset($_POST['loadingnotice'])) {
      $noticeQuery = "SELECT * FROM `tblnotice` ORDER BY `noticeid` DESC";
      $runNoticeQuery = mysqli_query($conn, $noticeQuery);

      echo '<div class="card"><div class="card-body"><h5 class="card-title mb-3">Notice Board</h5>';

      if (mysqli_num_rows($runNoticeQuery) === 0) {
         echo '<p class="text-muted mb-0">No notices posted yet.</p>';
      } else {
         echo '<ul class="list-group">';
         while ($rowNotice = mysqli_fetch_assoc($runNoticeQuery)) {
            $noticeId = (int)$rowNotice['noticeid'];
            $safeText = nl2br(htmlspecialchars($rowNotice['notice_text']));
            $safeBy = htmlspecialchars($rowNotice['created_by']);
            $safeTime = htmlspecialchars($rowNotice['created_at']);
            $deleteButton = '';
            if ($isAdmin) {
               $deleteButton = '<button type="button" class="btn btn-sm btn-danger" onclick="deleteNotice('.$noticeId.')"><i class="fas fa-trash"></i></button>';
            }
            echo '<li class="list-group-item"><div class="d-flex justify-content-between align-items-start"><div><div>'.$safeText.'</div><small class="text-muted">By '.$safeBy.' on '.$safeTime.'</small></div>'.$deleteButton.'</div></li>';
         }
         echo '</ul>';
      }

      echo '</div></div>';
   }
?>