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

$profileImg = !empty($data['profile_image']) && is_file('Images/profile_images/' . $data['profile_image'])
    ? 'Images/profile_images/' . $data['profile_image']
    : 'Images/main_images/user_icon.png';

function profileValue($value)
{
    $value = trim((string)$value);
    if ($value === '') {
        return '<span class="rh-empty">Not added yet</span>';
    }
    return htmlspecialchars($value);
}
?>

<style>
    .profile-wrap {
        padding: 128px 15px 70px;
        background:
            radial-gradient(1200px 400px at 15% -10%, rgba(217, 160, 91, 0.14), transparent 60%),
            #faf6f0;
        position: relative;
        z-index: 1;
        font-family: 'Poppins', 'Open Sans', sans-serif;
    }
    .profile-wrap * { box-sizing: border-box; }
    .profile-wrap .container { max-width: 1140px; }
    .rh-page-head { margin-bottom: 26px; }
    .rh-eyebrow {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2.4px;
        text-transform: uppercase;
        color: #b5653a;
        margin-bottom: 6px;
    }
    .rh-page-head h2 {
        font-size: 30px;
        font-weight: 700;
        color: #2b1c15;
        margin: 0 0 6px;
        line-height: 1.2;
    }
    .rh-page-head p { margin: 0; color: #8a7868; font-size: 14px; }

    .rh-profile-grid {
        display: grid;
        grid-template-columns: 330px minmax(0, 1fr);
        gap: 26px;
        align-items: start;
    }
    .rh-card {
        background: #fff;
        border: 1px solid #f0e6d8;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(43, 28, 21, 0.07);
        overflow: hidden;
    }

    /* Left profile card */
    .rh-side-head {
        position: relative;
        padding: 30px 22px 24px;
        text-align: center;
        color: #f7efe6;
        background:
            radial-gradient(240px 140px at 50% 0%, rgba(217, 160, 91, 0.35), transparent 70%),
            linear-gradient(140deg, #2b1c15 0%, #4a2f1f 60%, #5a3a24 100%);
    }
    .rh-avatar-wrap { position: relative; display: inline-block; }
    .rh-avatar {
        width: 126px;
        height: 126px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #d9a05b;
        background: #f4e9dc;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35);
        display: block;
    }
    .rh-name { margin: 14px 0 2px; font-size: 20px; font-weight: 700; color: #fbf6ef; line-height: 1.25; }
    .rh-mail { margin: 0; font-size: 12.5px; color: #d9b892; word-break: break-word; }
    .rh-chip {
        display: inline-block;
        margin-top: 10px;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(217, 160, 91, 0.18);
        border: 1px solid rgba(217, 160, 91, 0.5);
        color: #f0c48c;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .rh-side-body { padding: 20px 20px 18px; }
    .rh-section-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #8a7868;
        margin: 0 0 10px;
    }
    .rh-file-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
    .rh-file-input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    .rh-file-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 10px;
        border: 1px dashed #d9a05b;
        background: #fffaf3;
        color: #8a4f2b;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        margin: 0;
        transition: background 0.2s ease, border-color 0.2s ease;
    }
    .rh-file-btn:hover { background: #fdf1e2; border-color: #b5653a; }
    .rh-file-name {
        font-size: 12px;
        color: #8a7868;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
    }
    .rh-hint { margin: 0 0 10px; font-size: 11.5px; color: #a39283; }

    .rh-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid transparent;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.2;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .rh-btn:focus { outline: none; box-shadow: 0 0 0 3px rgba(217, 160, 91, 0.3); }
    .rh-btn-block { width: 100%; }
    .rh-btn-gold {
        background: linear-gradient(135deg, #d9a05b, #c48843);
        color: #2b1c15;
        box-shadow: 0 6px 16px rgba(196, 136, 67, 0.3);
    }
    .rh-btn-gold:hover { color: #fff; background: linear-gradient(135deg, #c48843, #a96f32); }
    .rh-btn-dark { background: #2b1c15; color: #faf6f0; }
    .rh-btn-dark:hover { background: #4a2f1f; color: #fff; }
    .rh-btn-ghost { background: transparent; color: #4a3a30; border-color: #e3d6c6; }
    .rh-btn-ghost:hover { background: #f6efe6; color: #2b1c15; }
    .rh-btn-danger { background: #c0392b; color: #fff; }
    .rh-btn-danger:hover { background: #a5301f; color: #fff; }
    .rh-btn-soft-danger {
        background: #fff;
        color: #b4413a;
        border-color: #f1c9c4;
    }
    .rh-btn-soft-danger:hover { background: #fdf1ef; border-color: #e3aaa3; color: #9c3029; }

    .rh-links { list-style: none; margin: 2px 0 0; padding: 0; }
    .rh-links li + li { border-top: 1px solid #f4ece2; }
    .rh-links a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 4px;
        color: #4a3a30;
        font-size: 13.5px;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s ease, padding 0.2s ease;
    }
    .rh-links a::after { content: '\2192'; color: #c8b5a1; font-size: 14px; transition: transform 0.2s ease, color 0.2s ease; }
    .rh-links a:hover { color: #b5653a; padding-left: 8px; }
    .rh-links a:hover::after { color: #b5653a; transform: translateX(3px); }
    .rh-divider { height: 1px; background: #f4ece2; margin: 16px 0; }

    /* Right details card */
    .rh-main-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 24px 26px 18px;
        border-bottom: 1px solid #f4ece2;
        flex-wrap: wrap;
    }
    .rh-main-head h3 { margin: 0 0 4px; font-size: 20px; font-weight: 700; color: #2b1c15; }
    .rh-main-head p { margin: 0; font-size: 13px; color: #8a7868; }
    .rh-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        padding: 22px 26px 26px;
    }
    .rh-info-item {
        background: #fbf8f4;
        border: 1px solid #f0e6d8;
        border-radius: 12px;
        padding: 13px 16px;
        min-width: 0;
    }
    .rh-info-item.rh-span-2 { grid-column: 1 / -1; }
    .rh-info-item .rh-label {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: #b5653a;
        margin-bottom: 5px;
    }
    .rh-info-item .rh-value {
        display: block;
        font-size: 14.5px;
        font-weight: 500;
        color: #2b1c15;
        line-height: 1.45;
        word-break: break-word;
    }
    .rh-empty { color: #a39283; font-weight: 400; font-style: italic; }

    /* Modals */
    .rh-modal .modal-dialog { max-width: 540px; }
    .rh-modal .modal-content {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 22px 60px rgba(43, 28, 21, 0.32);
        font-family: 'Poppins', 'Open Sans', sans-serif;
    }
    .rh-modal .modal-header {
        padding: 18px 22px;
        border: 0;
        background: linear-gradient(135deg, #2b1c15 0%, #4a2f1f 100%);
        color: #faf6f0;
    }
    .rh-modal .modal-header.rh-danger {
        background: linear-gradient(135deg, #8e2a20 0%, #c0392b 100%);
    }
    .rh-modal .modal-title { font-size: 16px; font-weight: 600; letter-spacing: 0.3px; color: #faf6f0 !important; }
    .rh-modal .modal-body { padding: 22px 22px 8px; background: #fffdf9; }
    .rh-modal .modal-footer {
        padding: 14px 22px 18px;
        border: 0;
        background: #fffdf9;
        gap: 10px;
    }
    .rh-modal .form-label,
    .rh-modal label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #6b5848;
        margin: 0 0 6px;
    }
    .rh-modal .rh-field { margin-bottom: 14px; }
    .rh-modal .form-control {
        border: 1px solid #e8dccd;
        border-radius: 10px;
        padding: 10px 13px;
        font-size: 14px;
        color: #2b1c15;
        background: #fff;
        box-shadow: none;
    }
    .rh-modal .form-control:focus {
        border-color: #d9a05b;
        box-shadow: 0 0 0 3px rgba(217, 160, 91, 0.22);
    }
    .rh-modal .rh-warning {
        background: #fdf3f1;
        border: 1px solid #f4d3ce;
        border-radius: 12px;
        padding: 12px 14px;
        color: #98392e;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 16px;
    }

    @media (max-width: 991px) {
        .profile-wrap { padding: 115px 15px 55px; }
        .rh-profile-grid { grid-template-columns: minmax(0, 1fr); }
        .rh-page-head h2 { font-size: 26px; }
    }
    @media (max-width: 575px) {
        .rh-info-grid { grid-template-columns: minmax(0, 1fr); padding: 18px; }
        .rh-main-head { padding: 20px 18px 16px; }
        .rh-main-head .rh-btn { width: 100%; }
        .rh-side-body { padding: 18px; }
    }
</style>

<div class="profile-wrap">
    <div class="container">
        <div class="rh-page-head">
            <span class="rh-eyebrow">Readers-Hub Account</span>
            <h2>My Account</h2>
            <p>Manage your photo and personal information.</p>
        </div>

        <div class="rh-profile-grid">
            <!-- Left: profile card -->
            <div class="rh-card">
                <div class="rh-side-head">
                    <span class="rh-avatar-wrap">
                        <img src="<?php echo htmlspecialchars($profileImg); ?>" alt="Profile photo" class="rh-avatar" id="avatarPreview"
                            onerror="this.src='Images/main_images/user_icon.png';">
                    </span>
                    <h3 class="rh-name"><?php echo htmlspecialchars($data['name']); ?></h3>
                    <p class="rh-mail"><?php echo htmlspecialchars($data['email']); ?></p>
                    <span class="rh-chip">Reader</span>
                </div>
                <div class="rh-side-body">
                    <p class="rh-section-label">Profile Photo</p>
                    <form method="POST" enctype="multipart/form-data" class="upload-form" id="photoForm">
                        <input type="hidden" name="upload_user_id" value="<?php echo (int)$data['user_id']; ?>">
                        <div class="rh-file-row">
                            <input type="file" name="profile_image" id="profileFile" class="rh-file-input" accept="image/jpeg,image/png,image/webp" required>
                            <label for="profileFile" class="rh-file-btn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                                Choose Photo
                            </label>
                            <span class="rh-file-name" id="profileFileName">No file chosen</span>
                        </div>
                        <p class="rh-hint">JPG, PNG or WEBP. Maximum 2 MB.</p>
                        <button type="submit" name="upload_image" class="rh-btn rh-btn-gold rh-btn-block">Upload Photo</button>
                    </form>

                    <div class="rh-divider"></div>
                    <p class="rh-section-label">Quick Links</p>
                    <ul class="rh-links">
                        <li><a href="orders.php">My Orders</a></li>
                        <li><a href="my_library.php">My Library</a></li>
                        <li><a href="wishlist.php">Wishlist</a></li>
                        <li><a href="logout.php?redirect=index.php">Logout</a></li>
                    </ul>

                    <div class="rh-divider"></div>
                    <button type="button" class="rh-btn rh-btn-soft-danger rh-btn-block" data-bs-toggle="modal" data-bs-target="#delete_<?php echo (int)$data['user_id']; ?>">Delete Account</button>
                </div>
            </div>

            <!-- Right: profile information -->
            <div class="rh-card">
                <div class="rh-main-head">
                    <div>
                        <h3>Profile Information</h3>
                        <p>These details are used for orders and contact.</p>
                    </div>
                    <button type="button" class="rh-btn rh-btn-dark" data-bs-toggle="modal" data-bs-target="#update_<?php echo (int)$data['user_id']; ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"></path></svg>
                        Edit Profile
                    </button>
                </div>
                <div class="rh-info-grid">
                    <div class="rh-info-item">
                        <span class="rh-label">Full Name</span>
                        <span class="rh-value"><?php echo profileValue($data['name']); ?></span>
                    </div>
                    <div class="rh-info-item">
                        <span class="rh-label">Email Address</span>
                        <span class="rh-value"><?php echo profileValue($data['email']); ?></span>
                    </div>
                    <div class="rh-info-item">
                        <span class="rh-label">Phone</span>
                        <span class="rh-value"><?php echo profileValue($data['phone']); ?></span>
                    </div>
                    <div class="rh-info-item">
                        <span class="rh-label">Country</span>
                        <span class="rh-value"><?php echo profileValue($data['country']); ?></span>
                    </div>
                    <div class="rh-info-item rh-span-2">
                        <span class="rh-label">Address</span>
                        <span class="rh-value"><?php echo profileValue($data['address']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade rh-modal" id="update_<?php echo (int)$data['user_id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="user_profile.php" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="update_id" value="<?php echo (int)$data['user_id']; ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="rh-field">
                                <label for="rh_name">Full Name</label>
                                <input type="text" class="form-control" id="rh_name" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="rh-field">
                                <label for="rh_email">Email</label>
                                <input type="email" class="form-control" id="rh_email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="rh-field">
                                <label for="rh_phone">Phone</label>
                                <input type="text" class="form-control" id="rh_phone" name="phone" value="<?php echo htmlspecialchars($data['phone']); ?>" placeholder="+92 (300) 000-0000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="rh-field">
                                <label for="rh_country">Country</label>
                                <input type="text" class="form-control" id="rh_country" name="country" value="<?php echo htmlspecialchars($data['country']); ?>" placeholder="Pakistan">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="rh-field">
                                <label for="rh_address">Address</label>
                                <input type="text" class="form-control" id="rh_address" name="address" value="<?php echo htmlspecialchars($data['address']); ?>" placeholder="House, street, city">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="rh-btn rh-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_profile" class="rh-btn rh-btn-gold">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade rh-modal" id="delete_<?php echo (int)$data['user_id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="user_profile.php" method="POST">
            <div class="modal-content">
                <div class="modal-header rh-danger">
                    <h5 class="modal-title">Delete Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="rh-warning">
                        Are you sure you want to delete your account? This action cannot be undone.
                    </div>
                    <div class="rh-field">
                        <label for="rh_delete_password">Enter Password to Confirm</label>
                        <input type="password" class="form-control" id="rh_delete_password" name="password" required>
                    </div>
                    <input type="hidden" name="user_id" value="<?php echo (int)$data['user_id']; ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="rh-btn rh-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_account" class="rh-btn rh-btn-danger">Delete Account</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var input = document.getElementById('profileFile');
        var nameBox = document.getElementById('profileFileName');
        var preview = document.getElementById('avatarPreview');
        if (!input) return;
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) {
                nameBox.textContent = 'No file chosen';
                return;
            }
            nameBox.textContent = file.name;
            if (preview && window.FileReader) {
                var reader = new FileReader();
                reader.onload = function (e) { preview.src = e.target.result; };
                reader.readAsDataURL(file);
            }
        });
    })();
</script>

<?php
include 'body_end.php';
include 'footer.php';
?>
