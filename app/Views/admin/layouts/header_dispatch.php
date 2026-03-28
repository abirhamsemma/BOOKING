<nav class="navbar navbar-expand-lg main-navbar sticky">
<!-- <nav class="navbar navbar-expand-lg main-navbar sticky" style="
    background-color: white important;
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    z-index: 1040;
    background-color: rgb(255 255 255 / 68%);
    margin-top: 0rem;
"> -->
    <div class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn"> <i data-feather="align-justify"></i></a></li>
            <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                <i data-feather="maximize"></i>
            </a></li>
            <li></li>
        </ul>
    </div>
    <ul class="navbar-nav navbar-right">
        <li class="dropdown dropdown-list-toggle">
            <!-- <select id="google_translate_element" class="custom-select form-control">
            </select> -->
            <!-- <select class="form-control" onchange="javascript:window.location.href='<?= base_url() ?>LanguageSwitcher/switchLang/'+this.value;">
                <option value="somali" <?= (session()->get('site_lang') == 'somali') ? 'selected="selected"' : '' ?>>Somali</option>
                <option value="english" <?= (session()->get('site_lang') == 'english') ? 'selected="selected"' : '' ?>>English</option>
                <option value="amharic" <?= (session()->get('site_lang') == 'amharic') ? 'selected="selected"' : '' ?>>አማርኛ</option>
                <option value="#">Afaan Oromoo</option>
                <option value="#">ትግርኛ</option>
            </select> -->
            <div id="google_translate_element"></div>

            <script type="text/javascript">
                function googleTranslateElementInit() {
                    new google.translate.TranslateElement(
                        {pageLanguage:'so'},
                        'google_translate_element'
                    );
                }
            </script>
        </li>
        
        <div class="digital-clock">00:00:00</div>

        <!-- Commented out notification sections -->
        <!-- 
        <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
                <i class="fas fa-exclamation-circle" style="color:gray"></i>
                <span class="badge headerBadge1">6</span>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                <div class="dropdown-header">
                    Alert
                    <div class="float-right">
                        <a href="#">Mark All As Read</a>
                    </div>
                </div>
                <div class="dropdown-footer text-center">
                    <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </li>
        
        <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
                <i class="fas fa-bell" style="color:gray"></i>
                <span class="badge headerBadge1">6</span>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                <div class="dropdown-header">
                    Notification
                    <div class="float-right">
                        <a href="#">Mark All As Read</a>
                    </div>
                </div>
                <div class="dropdown-footer text-center">
                    <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </li>
        -->

        <!-- Commented out user dropdown -->
        <!-- 
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                <span style="color:black">
                <?php if (session()->get('user_photo')): ?>&nbsp;&nbsp;</span>
                <img alt="image" src="<?= base_url() ?>public/assets/admin/bundles/admin/bundless/img/user.png" class="user-img-radious-style">
                <span class="d-sm-none d-lg-inline-block"></span></a>
                <?php else: ?>
                <figure class="avatar mr-2 avatar-sm" data-initial="<?= ucwords(session()->get('user_icon_name') ?? 'U') ?>"></figure>
                <?php endif; ?>
            <div class="dropdown-menu dropdown-menu-right pullDown">
                <div class="dropdown-title"><?= ucwords(session()->get('user_full_name') ?? 'User') ?></div>
                <a href="<?= site_url('users/profile/' . session()->get('user_id')) ?>" class="dropdown-item has-icon">
                    <i class="far fa-user"></i> Profile
                </a>
                <a href="<?= site_url('users/change_password') ?>" class="dropdown-item has-icon">
                    <i class="fas fa-key"></i> Change Password
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?= site_url('auth/sign_out') ?>" class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </li>
        -->
    </ul>
</nav>