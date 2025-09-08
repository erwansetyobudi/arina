<!--
  Name Template : Arina
  For SLiMS     : 8 Akasia
  Author        : Erwan Setyo Budi
  Email         : erwans818@gmail.com
  Date Modified : July 25, 2017  (2017-07-25)
-->
<header class="s-header container" role="banner">
  <div class="row">
    <div class="col-md-7 col-xs-7">
      <a href="index.php" class="s-brand">
        <img class="s-logo animated flipInY delay7" src="<?php echo $sysconf['template']['dir']; ?>/arina/img/logo.png" alt="<?php echo $sysconf['library_name']; ?>" />
        <h1 class="animated fadeInUp delay2"><?php echo $sysconf['library_name']; ?></h1>
        <div class="s-brand-tagline animated fadeInUp delay3"><?php echo $sysconf['library_subname']; ?></div>
      </a>
    </div>
    <div class="col-md-5 col-xs-5">
      <ul class="nav navbar-nav">
            <li class="dropdown">
                <a href="index.php?p=help"><i class="fa fa-question"></i> <span> FAQ</span></a>
            </li>
            
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-globe"></i> <span> <?php echo __('Select Language'); ?></span></a>
                <ul class="dropdown-menu">
                  <li><a href="index.php?select_lang=en_US"><span><i class="flags us"></i> <span> English</span></span></a></li>
                  <li><a href="index.php?select_lang=id_ID"><span><i class="flags newzland"> </i> <span>Indonesian</span></span></a></li>
              </ul>
            </li>
            <li>
              <?php if (utility::isMemberLogin()) { echo '
                  <li class="dropdown">
                    <a href="index.php?p=member" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-user"></i><span>'.$_SESSION['m_name'].'</span></a>
                    <ul class="dropdown-menu" role="menu">
                      <li><a href="#" onclick="cannotedit()"><i class="fa fa-cog"></i> Edit Profil</a></li>
                      <li><a href="index.php?p=member&logout=1"><i class="fa fa-times"></i> Logout</a></li>
                    </ul>
                  </li>
                
              ';?>
                
                <?php } else {?>
                <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-user"></i><span> <?php echo __('Login')?></span></a>
                  <ul class="dropdown-menu">
                    <li><a href="index.php?p=login"><span><i class="fa fa-user"></i> <span> <?php echo __('Librarian LOGIN'); ?></span></span></a></li>
                    <li><a href="index.php?p=member"><span><i class="fa fa-users"></i> <span> <?php echo __('User Login'); ?></span></span></a></li>
                    <li><a href="index.php?p=visitor"><span><i class="fa fa-link"></i> <span> <?php echo __('Visitor Counter'); ?></span></span></a></li>
                  </ul>
                </li>
              <?php } ?>
            </li>
            
        </ul>
      <div class="s-pmenu">
        <div class="s-menu animated fadeInUp delay4">

        <div class="hamburger hamburger--3dy s-menu-toggle" role="navigation">
          <div class="hamburger-box">
            <div class="hamburger-inner"></div>
          </div>
        </div>

        </div>
      </div>
    </div>
  </div>
</header>
