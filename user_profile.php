<?php
include 'header.php';
include 'body_start.php';

// Make sure the user is logged in
if (!isset($_SESSION['user'])) {
    echo "<script>location.assign('user_signin.php');</script>";
    exit;
}

$email = $_SESSION['user'];

// Handle profile image upload
if (isset($_POST['upload_image']) && isset($_FILES['profile_image'])) {
    $file = $_FILES['profile_image'];
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($file['error'] === 0 && in_array($ext, $allowed) && $file['size'] <= 2 * 1024 * 1024) {
        $uid = (int)$_POST['upload_user_id'];
        if (!is_dir('Images/profile_images')) {
            mkdir('Images/profile_images', 0755, true);
        }
        $newName = 'profile_' . $uid . '_' . time() . '.' . $ext;
        $dest = 'Images/profile_images/' . $newName;
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            mysqli_query(connection(), "UPDATE user_details SET profile_image='$newName' WHERE user_id='$uid'");
            echo "<script>alert('Profile image updated.'); location.assign('user_profile.php');</script>";
            exit;
        } else {
            echo "<script>alert('Upload failed. Try again.');</script>";
        }
    } else {
        echo "<script>alert('Please upload a valid image (jpg, png, webp) under 2MB.');</script>";
    }
}

// Handle profile update
if (isset($_POST['update_profile'])) {
    $update_id = (int)$_POST['update_id'];
    $name = mysqli_real_escape_string(connection(), $_POST['name']);
    $email_new = mysqli_real_escape_string(connection(), $_POST['email']);
    $phone = mysqli_real_escape_string(connection(), $_POST['phone']);
    $country = mysqli_real_escape_string(connection(), $_POST['country']);
    $address = mysqli_real_escape_string(connection(), $_POST['address']);

    $ok1 = mysqli_query(connection(), "UPDATE users SET name='$name', email='$email_new' WHERE id='$update_id'");
    $ok2 = mysqli_query(connection(), "UPDATE user_details SET phone='$phone', country='$country', address='$address' WHERE user_id='$update_id'");
    if ($ok1 && $ok2) {
        // Keep order/cart/wishlist linked if the email changed
        if ($email_new !== $email) {
            mysqli_query(connection(), "UPDATE orders SET user_id='$email_new', email='$email_new' WHERE user_id='$email'");
            mysqli_query(connection(), "UPDATE cart SET user_id='$email_new' WHERE user_id='$email'");
            mysqli_query(connection(), "UPDATE wishlist SET user_id='$email_new' WHERE user_id='$email'");
            $_SESSION['user'] = $email_new;
        }
        echo "<script>alert('Profile updated successfully!'); location.assign('user_profile.php');</script>";
        exit;
    } else {
        echo "<script>alert('Failed to update profile.');</script>";
    }
}

// Handle delete account
if (isset($_POST['delete_account'])) {
    $user_id = (int)$_POST['user_id'];
    $password = $_POST['password'];
    $res = mysqli_query(connection(), "SELECT id, password FROM users WHERE id='$user_id'");
    $user = mysqli_fetch_assoc($res);
    if ($user && sha1($password) === $user['password']) {
        mysqli_query(connection(), "DELETE FROM user_details WHERE user_id='$user_id'");
        mysqli_query(connection(), "DELETE FROM users WHERE id='$user_id'");
        echo "<script>alert('Account deleted successfully.'); location.assign('logout.php?redirect=index.php');</script>";
        exit;
    } else {
        echo "<script>alert('Incorrect password.');</script>";
    }
}

// Fetch user data
$query = "SELECT users.id AS user_id, users.name, users.email, users.role,
                 user_details.phone, user_details.country, user_details.address, user_details.profile_image
          FROM users
          JOIN user_details ON users.id = user_details.user_id
          WHERE users.email = '" . mysqli_real_escape_string(connection(), $email) . "' AND users.role = 'user'";
$result = mysqli_query(connection(), $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    unset($_SESSION['user']);
    echo "<script>location.assign('user_signin.php');</script>";
    exit;
}

$profileImg = !empty($data['profile_image']) ? 'Images/profile_images/' . $data['profile_image'] : 'Images/main_images/user_icon.png';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .profile-wrap { padding: 130px 15px 60px; background: #faf6f0; position: relative; z-index: 1; }
    .profile-card { background: #fff; border-radius: 14px; box-shadow: 0 4px 14px rgba(43,28,21,.08); overflow: hidden; }
    .profile-head { background: linear-gradient(135deg,#2b1c15,#5a3a24); color: #efe4d8; padding: 24px; text-align: center; }
    .profile-avatar { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 4px solid #d9a05b; background: #efe4d8; }
    .profile-name { margin: 12px 0 2px; font-size: 22px; font-weight: 700; color: #faf6f0; }
    .profile-sub { color: #d9a05b; font-size: 14px; }
    .profile-body { padding: 24px; }
    .info-row { display: flex; padding: 12px 0; border-bottom: 1px solid #f0e6d8; }
    .info-row:last-child { border-bottom: none; }
    .info-label { width: 120px; font-weight: 600; color: #2b1c15; }
    .info-value { flex: 1; color: #5a4a3f; }
    .btn-gold { background: #d9a05b; color: #2b1c15; border: none; font-weight: 600; }
    .btn-gold:hover { background: #c8964f; color: #fff; }
    .btn-brown { background: #2b1c15; color: #faf6f0; border: none; }
    .btn-brown:hover { background: #3d281b; color: #fff; }
    .upload-form { margin-top: 14px; }
</style>

<div class="profile-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 mb-4">
                <div class="profile-card">
                    <div class="profile-head">
                        <img src="<?php echo $profileImg; ?>" alt="Profile" class="profile-avatar" id="avatarPreview">
                        <div class="profile-name"><?php echo htmlspecialchars($data['name']); ?></div>
                        <div class="profile-sub"><?php echo htmlspecialchars($data['country']); ?></div>
                    </div>
                    <div class="profile-body">
                        <p class="text-muted small mb-2"><?php echo htmlspecialchars($data['address']); ?></p>
                        <form method="POST" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="upload_user_id" value="<?php echo $data['user_id']; ?>">
                            <div class="form-group mb-2">
                                <input type="file" name="profile_image" class="form-control-file" accept="image/*" required>
                            </div>
                            <button type="submit" name="upload_image" class="btn btn-gold btn-block btn-sm">Upload Photo</button>
                        </form>
                        <hr>
                        <button class="btn btn-danger btn-block btn-sm" data-toggle="modal" data-target="#delete_<?php echo $data['user_id']; ?>">Delete Account</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 mb-4">
                <div class="profile-card">
                    <div class="profile-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 style="color:#2b1c15; margin:0;">My Account</h4>
                            <button class="btn btn-brown btn-sm" data-toggle="modal" data-target="#update_<?php echo $data['user_id']; ?>">Edit Profile</button>
                        </div>
                        <div class="info-row"><div class="info-label">Full Name</div><div class="info-value"><?php echo htmlspecialchars($data['name']); ?></div></div>
                        <div class="info-row"><div class="info-label">Email</div><div class="info-value"><?php echo htmlspecialchars($data['email']); ?></div></div>
                        <div class="info-row"><div class="info-label">Phone</div><div class="info-value"><?php echo htmlspecialchars($data['phone']); ?></div></div>
                        <div class="info-row"><div class="info-label">Country</div><div class="info-value"><?php echo htmlspecialchars($data['country']); ?></div></div>
                        <div class="info-row"><div class="info-label">Address</div><div class="info-value"><?php echo htmlspecialchars($data['address']); ?></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="update_<?php echo $data['user_id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="user_profile.php" method="POST">
            <div class="modal-content">
                <div class="modal-header" style="background:#2b1c15; color:#faf6f0;">
                    <h5 class="modal-title">Edit Profile</h5>
                    <button type="button" class="close text-light" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="update_id" value="<?php echo $data['user_id']; ?>">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($data['phone']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Country</label>
                        <input type="text" class="form-control" name="country" value="<?php echo htmlspecialchars($data['country']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($data['address']); ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="update_profile" class="btn btn-success">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="delete_<?php echo $data['user_id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="user_profile.php" method="POST">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Delete Account</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="text-danger">Are you sure you want to delete your account? This action cannot be undone.</p>
                    <div class="form-group">
                        <label>Enter Password to Confirm</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <input type="hidden" name="user_id" value="<?php echo $data['user_id']; ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_account" class="btn btn-danger">Delete Account</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
include 'body_end.php';
include 'footer.php';
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.bundle.min.js"></script>