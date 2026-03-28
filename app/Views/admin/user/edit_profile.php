<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Edit Profile</title>
    <?= $this->include('admin/include/asset_link') ?>
    
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <?= $this->include('admin/include/header') ?>
            <?= $this->include('admin/include/left_menu') ?>

            <div class="main-content">
                <section class="section">
                    <div class="section-body">
                        <div class="row mt-sm-4">
                            <div class="col-12 col-md-12 col-lg-1"></div>
                            <div class="col-12 col-md-12 col-lg-10">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Edit Personal Info</h4>
                                    </div>
                                    <form action="<?= site_url('users/edit_profile/' . $user['user_id']) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="card-body">
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label>First Name</label>
                                                    <input type="text" class="form-control" name="first_name" placeholder="First Name" value="<?= $user['user_first_name'] ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label>Middle Name</label>
                                                    <input type="text" class="form-control" name="middle_name" placeholder="Middle Name" value="<?= $user['user_middle_name'] ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label>Last Name</label>
                                                    <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="<?= $user['user_last_name'] ?>" required>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label>Email</label>
                                                    <input type="email" class="form-control" name="email" placeholder="Email" value="<?= $user['user_email'] ?>">
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label>Phone</label>
                                                    <input type="text" class="form-control" name="phone" placeholder="Phone" value="<?= $user['user_phone'] ?>">
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label>Role</label>
                                                    <select name="role" class="form-control" required>
                                                        <?php if (!empty($roles)): ?>
                                                            <?php foreach ($roles as $role): ?>
                                                                <option value="<?= $role['role_id'] ?>" <?= ($role['role_id'] == $user['user_role_id']) ? 'selected' : '' ?>>
                                                                    <?= $role['role_name'] ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label>Username</label>
                                                    <input type="text" id="userNameUser" class="form-control" placeholder="Username" disabled value="<?= $user['user_username'] ?>">
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-9"></div>
                                                <div class="form-group col-md-3">
                                                    <button type="submit" name="edit_user" class="btn btn-primary btn-block">Update Profile</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <?= $this->include('admin/include/footer') ?>
        </div>
    </div>

    <?= $this->include('admin/include/asset_js') ?>
</body>
</html>