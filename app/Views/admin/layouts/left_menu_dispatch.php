<?php
    $last = $this->uri->total_segments();
    $last_url_segment = $this->uri->segment($last);
?>

<div class="main-sidebar sidebar-style-2"> 
  <!-- /* <div class="main-sidebar sidebar-style-2" style="
    background-color: white important;
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    z-index: 1040;
    background-color: rgb(255 255 255 / 68%);
    margin-top: 0rem;
"> */ -->
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="<?php echo base_url('dispatch') ?>"> <img alt="image" src="<?php echo base_url() ?>public/assets/website/images/logo.png" style="height:60px" class="header-logo" /> <span
                class="logo-name"></span>
            </a>
          </div>
          <ul class="sidebar-menu">
            <li class="dropdown <?php if ($last_url_segment == 'dispatch') { echo 'active'; } ?>">
              <a href="<?php echo base_url('dispatch') ?>" class="nav-link"><i data-feather="monitor"></i><span>Dispatch</span></a>
            </li>
          </ul>
        </aside>
      </div>