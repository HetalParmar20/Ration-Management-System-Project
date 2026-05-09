
<?php
include("../code/header.php");


// You can use session or GET for ID. For now, static value.
$branch_id = 1; // Example: $_GET['branch_id'];

$query = "SELECT * FROM tbl_branch WHERE branch_id = $branch_id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
} else {
    echo "No branch data found.";
    exit;
}
?>

          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="edit-profile">
              <div class="row">
                <div class="col-xl-4">
                  <div class="card">
                    <div class="card-header card-no-border pb-0">
                      <h3 class="card-title mb-0">My Profile</h3>
                      <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-body">
                      <form>
                        <div class="row mb-2">
                          <div class="profile-title">
                            <div class="d-flex gap-3">                       <img class="img-70 rounded-circle" alt="" src="../assets/images/user/7.jpg"/>
                              <div class="flex-grow-1">
                                <h3 class="mb-1">MARK JECNO</h3>
                                <p>DESIGNER</p>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="mb-3">
                          <h6 class="form-label">Branch Address</h6>
                          <textarea class="form-control" rows="5"><?= htmlspecialchars($row['branch_address']) ?></textarea>
                        </div>
                       

<!-- Font Awesome CDN (Add this in <head> if not already included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
function togglePassword() {
  const passwordInput = document.getElementById("password");
  const icon = document.getElementById("toggleIcon");
  
  if (passwordInput.type === "password") {
    passwordInput.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    passwordInput.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
</script>



                        <div class="form-footer">
                          <button type="button" class="btn" style="background-color:#308e87; color: white;" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
  Change Password
</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <div class="col-xl-8">
                  <form class="card">
                    <div class="card-header card-no-border pb-0">
                      <h3 class="card-title mb-0">Edit Profile</h3>
                      <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-5">
                          <div class="mb-3">
                            <label class="form-label">Branch Title</label>
                            <input class="form-control" type="text" placeholder="Branch Title"/ style="width: 282px;" value="<?= htmlspecialchars($row['branch_title']) ?>">
                          </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                          <div class="mb-3">
                            <label class="form-label" style="margin-left: 56px;">Email address</label>
                            <input class="form-control" type="email" placeholder="Email"/style="width: 286px;margin-left: 50px;" value="<?= htmlspecialchars($row['username']) ?>">
                          </div>
                        </div>
                        <div class="col-sm-6 col-md-6">
                          <div class="mb-3">
                            <label class="form-label">State</label>
                            <input class="form-control" type="text" placeholder="State" value="<?= htmlspecialchars($row['branch_state']) ?>"/>
                          </div>
                        </div>
                        <div class="col-sm-6 col-md-6">
                          <div class="mb-3">
                            <label class="form-label">District</label>
                            <input class="form-control" type="text" placeholder="Discrict" value="<?= htmlspecialchars($row['branch_district']) ?>"/>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <label class="form-label">City</label>
                            <input class="form-control" type="text" placeholder="City" value="<?= htmlspecialchars($row['branch_city']) ?>"/>
                          </div>
                        </div>
                        



<!-- Font Awesome (add in <head> if not included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
function togglePassword1() {
  const passwordInput = document.getElementById("password1");
  const icon = document.getElementById("toggleIcon1");

  if (passwordInput.type === "password") {
    passwordInput.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    passwordInput.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
</script>



                        <div class="col-sm-6 col-md-6">
                          <div class="mb-3">
                            <label class="form-label">Postal Code</label>
                            <input class="form-control" type="number" placeholder="ZIP Code" value="<?= htmlspecialchars($row['branch_pin']) ?>"/>
                          </div>
                        </div>
                        <!-- <div class="col-md-5">
                          <div class="mb-3">
                            <label class="form-label">Country</label>
                            <select class="form-control btn-square">
                              <option value="0">--Select--</option>
                              <option value="1">Germany</option>
                              <option value="2">Canada</option>
                              <option value="3">Usa</option>
                              <option value="4">Aus</option>
                            </select>
                          </div>
                        </div> -->
                       

                      </div>
                    </div>
                    <div class="card-footer text-end">
                      <button class="btn btn-primary" type="submit">Update Profile</button>
                    </div>
                  </form>
                </div>
                <div class="col-md-12">
                  <div class="card">
                    <div class="card-header card-no-border pb-0">
                      <h3 class="card-title mb-0">Registered Branch Users</h3>
                      <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>

                  
                    
                    <div class="table-responsive theme-scrollbar add-project">
                      <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                          <tr>
                            <th>Username</th>
                            <th>Ration Number</th>
                            <th>Total Members</th>
                            <th>Register Date</th>
                            <th>Pincode</th>
                          </tr>
                        </thead>
                        <tbody>



<?php 

$sql="SELECT `id`, `name`, `bod`, `age`, `gender`, `address`, `pin_code`, `adhar_id`, `ration_number`, `date` FROM `tbl_branch_users`";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
extract($row);

 ?>

                         
                          <tr>
                            <td><a class="text-inherit" href="#"><?= $name; ?></a></td>
                            <td><?= $ration_number; ?></td>
                            <td><span class="status-icon"><?= 0; ?></span></td>
                            <td><?= $date; ?></td>
                            <td><?= $pin_code; ?></td>
                            <td class="text-end"><a class="icon" href="javascript:void(0)"></a><a class="btn btn-primary btn-sm" href="branch_subusers.php?uid=<?= $id ?>"><i class="fa-solid fa-link"></i> View</a>
                            <a class="icon" href="javascript:void(0)"></a><a class="btn btn-danger btn-sm" href="javascript:void(0)"><i class="fa-solid fa-trash"></i> Delete</a></td>
                          </tr>

<?php } ?>

                        </tbody>
                      </table>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <footer class="footer"> 
          <div class="container-fluid">
            <div class="row"> 
              <div class="col-md-6 footer-copyright">
                <p class="mb-0">Copyright 2024 © Admiro theme by pixelstrap.</p>
              </div>
              <div class="col-md-6">
                <p class="float-end mb-0">Hand crafted &amp; made with
                  <svg class="svg-color footer-icon">
                    <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#heart"></use>
                  </svg>
                </p>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <!-- jquery-->
    <script src="../assets/js/vendors/jquery/jquery.min.js"></script>
    <!-- bootstrap js-->
    <script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js" defer=""></script>
    <script src="../assets/js/vendors/bootstrap/dist/js/popper.min.js" defer=""></script>
    <!--fontawesome-->
    <script src="../assets/js/vendors/font-awesome/fontawesome-min.js"></script>
    <!-- feather-->
    <script src="../assets/js/vendors/feather-icon/feather.min.js"></script>
    <script src="../assets/js/vendors/feather-icon/custom-script.js"></script>
    <!-- sidebar -->
    <script src="../assets/js/sidebar.js"></script>
    <!-- scrollbar-->
    <script src="../assets/js/scrollbar/simplebar.js"></script>
    <script src="../assets/js/scrollbar/custom.js"></script>
    <!-- slick-->
    <script src="../assets/js/slick/slick.min.js"></script>
    <script src="../assets/js/slick/slick.js"></script>
    <!-- theme_customizer-->
    <script src="../assets/js/theme-customizer/customizer.js"></script>
    <!-- custom script -->
    <script src="../assets/js/script.js"></script>
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/edit-profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:21:00 GMT -->


<!-- Change Password Button -->


<!-- Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow-lg">
      <div class="modal-header text-white rounded-top-4" style="background-color:#308e87;">
        <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form method="POST" action="your-password-change-handler.php">
        <div class="modal-body px-4">

          <div class="mb-3">
  <label for="gmail" class="form-label">Gmail Address</label>
  <div class="input-group">
    <input type="email" class="form-control" id="gmail" name="gmail" placeholder="example@gmail.com" required>
    <button type="button" class="btn btn-outline-primary" id="sendOtpBtn">Send OTP</button>
  </div>
  <div class="form-text text-muted">We'll send a 6-digit OTP to your Gmail address.</div>
</div>


          <div class="mb-3">
  <label class="form-label">Enter OTP</label>
  <div class="d-flex gap-2 justify-content-between">
    <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
    <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
    <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
    <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
    <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
    <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
  </div>
  <div class="form-text text-danger mt-1">Do not share this OTP with anyone.</div>
</div>


          <div class="mb-3">
            <label for="newPassword" class="form-label">New Password</label>
            <input type="password" class="form-control" id="newPassword" name="new_password" placeholder="Enter new password" required>
          </div>

          <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" placeholder="Re-enter new password" required>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.getElementById('sendOtpBtn').addEventListener('click', function () {
    const gmail = document.getElementById('gmail').value.trim();

    if (!gmail) {
      alert('Please enter a valid Gmail address.');
      return;
    }

    // Send OTP logic (example using fetch)
    fetch('send_otp.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'gmail=' + encodeURIComponent(gmail)
    })
    .then(res => res.text())
    .then(data => {
      alert(data); // Show success or error message
    })
    .catch(err => {
      alert('Error sending OTP.');
      console.error(err);
    });
  });

  const otpInputs = document.querySelectorAll(".otp-input");
  otpInputs.forEach((input, index) => {
    input.addEventListener("keyup", (e) => {
      if (e.key >= 0 && e.key <= 9) {
        if (index < otpInputs.length - 1) {
          otpInputs[index + 1].focus();
        }
      } else if (e.key === "Backspace" && index > 0) {
        otpInputs[index - 1].focus();
      }
    });
  });
</script>


<!-- Bootstrap JS (Make sure to include these if not already added) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</html>