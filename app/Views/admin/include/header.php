<nav class="navbar navbar-expand-lg main-navbar sticky">
        <div class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn"> <i data-feather="align-justify"></i></a></li>
            <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                <i data-feather="maximize"></i>
              </a></li>
            <li>
            </li>
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">
        <li class="dropdown dropdown-list-toggle">
        <div id="google_translate_element"></div>

    	<script type="text/javascript">
        function googleTranslateElementInit() {
          new google.translate.TranslateElement(
            {pageLanguage:'so',},
            'google_translate_element'
          );
        }
      </script>

      </li>
      <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
        <i class="fas fa-exclamation-circle" style="color:gray"></i>
              <span class="badge headerBadge1">
                0 </span> </a>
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
          <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
        <i class="fas fa-bell" style="color:gray"></i>
              <span class="badge headerBadge1">
                0 </span> </a>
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
        
          <li class="dropdown"><a href="#" data-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <span style="color:black">
              <?php 
              $session = session();
              if($session->get('user_photo')) { 
              ?>&nbsp;&nbsp;</span>
              <img alt="image" src="<?php echo base_url('') ?>assets/admin/bundles/admin/bundless/img/user.png"
                class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
              <?php } else { ?>
                <figure class="avatar mr-2 avatar-sm" data-initial="<?php echo ucwords($session->get('user_icon_name')) ?>"></figure>
              <?php } ?>
            <div class="dropdown-menu dropdown-menu-right pullDown">
              <div class="dropdown-title"> <?php echo ucwords($session->get('user_full_name')) ?></div>
              <a href="<?php echo base_url('users/profile/'.$session->get('user_id')) ?>" class="dropdown-item has-icon"> <i class="far
										fa-user"></i> Profile
               <a href="<?php echo base_url('users/change_password/'.$session->get('user_id')) ?>" class="dropdown-item has-icon"> <i class="fas fa-key"></i>
                Change Password
              </a>
              <div class="dropdown-divider"></div>
              <a href="<?php echo base_url('auth/sign_out') ?>" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
      </nav>

























      <nav class="navbar navbar-expand-lg main-navbar sticky">
    <div class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn"> <i data-feather="align-justify"></i></a></li>
            <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                <i data-feather="maximize"></i>
            </a></li>
            
            <!-- Ethiopian Calendar Display -->
            <li class="nav-item">
                <span class="nav-link" style="color: #2E86AB; font-weight: bold;">
                    <i data-feather="calendar" class="mr-1"></i>
                    <span id="ethiopian-date">Loading...</span>
                </span>
            </li>
            
            <!-- Quick Actions Dropdown -->
            <li class="dropdown">
                <a href="#" class="nav-link nav-link-lg" data-toggle="dropdown">
                    <i data-feather="plus-circle" style="color: #27AE60;"></i> Quick Actions
                </a>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="<?= site_url('pos') ?>">
                        <i data-feather="shopping-cart"></i> New Sale
                    </a>
                    <a class="dropdown-item" href="<?= site_url('purchase/orders/create') ?>">
                        <i data-feather="shopping-bag"></i> New Purchase
                    </a>
                    <a class="dropdown-item" href="<?= site_url('customers/create') ?>">
                        <i data-feather="user-plus"></i> New Customer
                    </a>
                    <a class="dropdown-item" href="<?= site_url('finance/invoicing/create') ?>">
                        <i data-feather="file-text"></i> New Invoice
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= site_url('reports/quick') ?>">
                        <i data-feather="bar-chart-2"></i> Quick Report
                    </a>
                </div>
            </li>
        </ul>
    </div>
    
    <!-- Search Bar -->
    <div class="navbar-search">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Search across all modules..." id="global-search">
            <div class="input-group-append">
                <button class="btn btn-primary"><i data-feather="search"></i></button>
            </div>
        </div>
    </div>

    <ul class="navbar-nav navbar-right">
        <!-- Ethiopian Tax Period Indicator -->
        <li class="nav-item">
            <span class="nav-link" style="color: #E74C3C; font-size: 12px; font-weight: bold;">
                <i data-feather="file-text"></i>
                Tax Period: <span id="current-tax-period"><?= date('Y-m') ?></span>
            </span>
        </li>

        <!-- Currency Display -->
        <li class="nav-item">
            <span class="nav-link" style="color: #16A085; font-weight: bold;">
                <i data-feather="dollar-sign"></i>
                ETB
            </span>
        </li>

        <!-- Language Selector -->
        <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg">
                <i data-feather="globe" style="color: #3498DB;"></i>
                <span class="d-none d-sm-inline">Language</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="#" onclick="changeLanguage('english')">
                    <i class="flag-icon flag-icon-us"></i> English
                </a>
                <a class="dropdown-item" href="#" onclick="changeLanguage('amharic')">
                    <i class="flag-icon flag-icon-et"></i> Amharic (አማርኛ)
                </a>
                <a class="dropdown-item" href="#" onclick="changeLanguage('oromifa')">
                    <i class="flag-icon flag-icon-et"></i> Oromifa (Afaan Oromoo)
                </a>
                <a class="dropdown-item" href="#" onclick="changeLanguage('tigrigna')">
                    <i class="flag-icon flag-icon-et"></i> Tigrigna (ትግርኛ)
                </a>
            </div>
        </li>

        <!-- EIMS Compliance Status -->
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg">
                <i data-feather="check-circle" id="eims-status-icon" style="color: #27AE60;"></i>
                <span class="d-none d-sm-inline" id="eims-status-text">EIMS: Compliant</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-header">Compliance Status</div>
                <a class="dropdown-item" href="#">
                    <i data-feather="check" style="color: #27AE60;"></i> EIMS: Active
                </a>
                <a class="dropdown-item" href="#">
                    <i data-feather="check" style="color: #27AE60;"></i> VAT: Compliant
                </a>
                <a class="dropdown-item" href="#">
                    <i data-feather="alert-triangle" style="color: #F39C12;"></i> Next Filing: 15 days
                </a>
            </div>
        </li>

        <!-- Alerts Dropdown -->
        <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
                <i class="fas fa-exclamation-circle" style="color: #E74C3C;"></i>
                <span class="badge headerBadge1" style="background: #E74C3C;" id="alert-count">
                    0
                </span>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                <div class="dropdown-header">
                    Critical Alerts
                    <div class="float-right">
                        <a href="#">Mark All As Read</a>
                    </div>
                </div>
                <div class="dropdown-list-content">
                    <!-- Dynamic alerts will be populated here -->
                    <div id="critical-alerts-list">
                        <a href="#" class="dropdown-item dropdown-item-unread">
                            <div class="dropdown-item-icon bg-danger text-white">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="dropdown-item-desc">
                                Tax filing deadline approaching
                                <div class="time text-primary">2 Days Left</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="dropdown-footer text-center">
                    <a href="<?= site_url('alerts') ?>">View All Alerts <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </li>

        <!-- Notifications Dropdown -->
        <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle">
                <i class="fas fa-bell" style="color: #F39C12;"></i>
                <span class="badge headerBadge1" style="background: #F39C12;" id="notification-count">
                    0
                </span>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
                <div class="dropdown-header">
                    Notifications
                    <div class="float-right">
                        <a href="#">Mark All As Read</a>
                    </div>
                </div>
                <div class="dropdown-list-content">
                    <!-- Dynamic notifications will be populated here -->
                    <div id="notifications-list">
                        <a href="#" class="dropdown-item">
                            <div class="dropdown-item-icon bg-primary text-white">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="dropdown-item-desc">
                                Low stock alert: Product XYZ
                                <div class="time">1 hour ago</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="dropdown-footer text-center">
                    <a href="<?= site_url('notifications') ?>">View All Notifications <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </li>

        <!-- User Profile Dropdown -->
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                <?php 
                $session = session();
                if($session->get('user_photo')) { 
                ?>
                <img alt="image" src="<?php echo base_url('') ?>assets/admin/bundles/admin/bundless/img/user.png" class="user-img-radious-style">
                <?php } else { ?>
                <figure class="avatar mr-2 avatar-sm" data-initial="<?php echo ucwords($session->get('user_icon_name')) ?>"></figure>
                <?php } ?>
                <span class="d-sm-none d-lg-inline-block" style="color: black;">
                    <?php echo ucwords($session->get('user_full_name')) ?>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
                <div class="dropdown-title"> 
                    <?php echo ucwords($session->get('user_full_name')) ?>
                    <br>
                    <small style="color: #7F8C8D;"><?php echo ucwords($session->get('user_role')) ?></small>
                </div>
                <a href="<?php echo base_url('users/profile/'.$session->get('user_id')) ?>" class="dropdown-item has-icon">
                    <i class="far fa-user"></i> Profile
                </a>
                <a href="<?php echo base_url('users/change_password/'.$session->get('user_id')) ?>" class="dropdown-item has-icon">
                    <i class="fas fa-key"></i> Change Password
                </a>
                <a href="<?php echo base_url('settings') ?>" class="dropdown-item has-icon">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?php echo base_url('auth/sign_out') ?>" class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </li>
    </ul>
</nav>

<!-- JavaScript for Ethiopian Features -->
<script>
// Ethiopian Date Display
function updateEthiopianDate() {
    const now = new Date();
    // Simple conversion (for demonstration - you'd use a proper Ethiopian calendar library)
    const ethiopianDate = '2016-13-01'; // This would be calculated dynamically
    document.getElementById('ethiopian-date').textContent = ethiopianDate;
}

// Language Change Function
function changeLanguage(language) {
    fetch('<?= site_url("localization/change_language") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({language: language})
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        }
    });
}

// EIMS Status Check
function checkEIMSStatus() {
    fetch('<?= site_url("compliance/eims_status") ?>')
    .then(response => response.json())
    .then(data => {
        const icon = document.getElementById('eims-status-icon');
        const text = document.getElementById('eims-status-text');
        
        if(data.compliant) {
            icon.style.color = '#27AE60';
            text.textContent = 'EIMS: Compliant';
        } else {
            icon.style.color = '#E74C3C';
            text.textContent = 'EIMS: Action Required';
        }
    });
}

// Update alert and notification counts
function updateCounts() {
    fetch('<?= site_url("notifications/counts") ?>')
    .then(response => response.json())
    .then(data => {
        document.getElementById('alert-count').textContent = data.alerts;
        document.getElementById('notification-count').textContent = data.notifications;
    });
}

// Global Search Functionality
document.getElementById('global-search').addEventListener('keypress', function(e) {
    if(e.key === 'Enter') {
        const query = this.value;
        window.location.href = `<?= site_url("search") ?>?q=${encodeURIComponent(query)}`;
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateEthiopianDate();
    checkEIMSStatus();
    updateCounts();
    
    // Update every minute
    setInterval(updateEthiopianDate, 60000);
    setInterval(checkEIMSStatus, 300000); // Every 5 minutes
    setInterval(updateCounts, 60000); // Every minute
});
</script>

<style>
.flag-icon {
    width: 20px;
    height: 15px;
    margin-right: 8px;
    display: inline-block;
    background-size: cover;
}

.flag-icon-us { background-image: url('<?= base_url('assets/img/flags/us.png') ?>'); }
.flag-icon-et { background-image: url('<?= base_url('assets/img/flags/et.png') ?>'); }

.navbar-search {
    margin: 0 20px;
    flex-grow: 1;
    max-width: 400px;
}

.headerBadge1 {
    position: absolute;
    top: 5px;
    right: 5px;
    font-size: 10px;
    padding: 2px 5px;
}

.dropdown-list-content {
    max-height: 300px;
    overflow-y: auto;
}
</style>