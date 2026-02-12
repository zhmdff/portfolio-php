<!doctype html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="icon" href="<?php echo base_url('public/user/')?>img/myfavicon.png" type="image/png">
	<title>Mahmud Ahmedov</title>
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?php echo base_url('public/user/')?>css/bootstrap.css">
	<link rel="stylesheet" href="<?php echo base_url('public/user/')?>vendors/linericon/style.css">
	<link rel="stylesheet" href="<?php echo base_url('public/user/')?>css/font-awesome.min.css">
	<link rel="stylesheet" href="<?php echo base_url('public/user/')?>vendors/owl-carousel/owl.carousel.min.css">
	<link rel="stylesheet" href="<?php echo base_url('public/user/')?>css/magnific-popup.css">
	<link rel="stylesheet" href="<?php echo base_url('public/user/')?>vendors/nice-select/css/nice-select.css">
	<!-- main css -->
	<link rel="stylesheet" href="<?php echo base_url('public/user/')?>css/style.css">
</head>

<body>

	<!--================ Start Header Area =================-->
	<header class="header_area">
		<div class="main_menu">
			<nav class="navbar navbar-expand-lg navbar-light">
				<div class="container">
					<!-- Brand and toggle get grouped for better mobile display -->
					<a class="navbar-brand logo_h" href="<?php echo base_url('') ?>"><img src="<?php echo base_url('public/user/')?>img/mylogo.png" alt=""></a>
					<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
					 aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<!-- Collect the nav links, forms, and other content for toggling -->
					<div class="collapse navbar-collapse offset" id="navbarSupportedContent">
						<ul class="nav navbar-nav menu_nav justify-content-end">
							<li class="nav-item <?php if ($this->uri->segment(1) == ''){echo 'active';} ?>"><a class="nav-link" href="<?php echo base_url('')?>">Home</a></li>
							<li class="nav-item <?php if ($this->uri->segment(1) == 'about'){echo 'active';} ?>"><a class="nav-link" href="<?php echo base_url('about')?>">About</a></li>
							<li class="nav-item <?php if ($this->uri->segment(1) == 'services'){echo 'active';} ?>"><a class="nav-link" href="<?php echo base_url('services')?>">Services</a></li>
							<li class="nav-item <?php if ($this->uri->segment(1) == 'portfolio'){echo 'active';} ?>"><a class="nav-link" href="<?php echo base_url('portfolio')?>">Portfolio</a></li>
<!--							<li class="nav-item submenu dropdown --><?php //if ($this->uri->segment(1) == 'elements'){echo 'active';}elseif ($this->uri->segment(1) == 'portfolio_details'){echo 'active';} ?><!--">-->
<!--								<a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"-->
<!--								 aria-expanded="false">Pages</a>-->
<!--								<ul class="dropdown-menu">-->
<!--									<li class="nav-item"><a class="nav-link" href="--><?php //echo base_url('elements')?><!--">Elements</a></li>-->
<!--									<li class="nav-item"><a class="nav-link" href="--><?php //echo base_url('portfolio_details')?><!--">Portfolio Details</a></li>-->
<!--								</ul>-->
<!--							</li>-->
<!--							<li class="nav-item submenu dropdown --><?php //if ($this->uri->segment(1) == 'blog'){echo 'active';}elseif ($this->uri->segment(1) == 'single_blog'){echo 'active';} ?><!--">-->
<!--								<a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"-->
<!--								 aria-expanded="false">Blog</a>-->
<!--								<ul class="dropdown-menu">-->
<!--									<li class="nav-item"><a class="nav-link" href="--><?php //echo base_url('blog')?><!--">Blog</a></li>-->
<!--									<li class="nav-item"><a class="nav-link" href="--><?php //echo base_url('single_blog')?><!--">Blog Details</a></li>-->
<!--								</ul>-->
<!--							</li>-->
							<li class="nav-item <?php if ($this->uri->segment(1) == 'contact'){echo 'active';} ?>"><a class="nav-link" href="<?php echo base_url('contact')?>">Contact</a></li>
						</ul>
					</div>
				</div>
			</nav>
		</div>
	</header>
	<!--================ End Header Area =================-->
