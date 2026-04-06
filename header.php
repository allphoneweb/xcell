<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-514YS27VMZ"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'G-514YS27VMZ');
	</script>
    <?php wp_head(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<link rel="icon" type="image/webp" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/Xcell-favicon.jpg"/>
</head>
<body <?php body_class(); ?>>
<header class="main-header orel">
	<div class="header-search">
		<div class="search_form">
			<div class="new-custom-search-form">
				<form action="<?php echo site_url(); ?>" role="search">
					<input type="search" id="global-search" autocomplete="off" name="s" value="<?php echo (isset($_GET['s']) ? esc_html($_GET['s']): '') ?>" placeholder="חיפוש מוצרים ...">
					<input type="hidden" name="post_type" value="product">
					<button><i class="fas fa-search"></i></button>
					<div class="autocomplete-products"></div>
				</form>
			</div>
		</div>
		<div class="details">
			<a target="_blank" href="https://wa.me/972559494371"><i class="fab fa-whatsapp"></i> Whatsapp</a>
			<a target="_blank" href="mailto:website.xcell@gmail.com"><i class="fas fa-envelope"></i> website.xcell@gmail.com</a>
			<a target="_blank" href="tel:+97255949437"><i class="fas fa-phone-alt"></i> 055-9494371</a>
		</div>
	</div>
	<div class="header-middle-block">
		<a href="<?php echo site_url(); ?>" class="main-logo">
			<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/Logo.webp" alt="הלוגו של העסק" />
		</a>
		<div class="pages">
			<?php wp_nav_menu(array('menu' => 'SubMenu')); ?>
		</div>
		<div class="woo-links">
			<?php if(!is_user_logged_in()) { ?>
				<div class="item">
					<div class="user-login" onclick="toggleCustomLoginPopup()"><i class="fas fa-user-circle"></i></div>
					<span class="item-title">פרופיל</span>
				</div>
			<?php } else { ?>
				<div class="item">
					<a class="user-login" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ); ?>"><i class="fas fa-user-circle"></i></a>
					<span class="item-title">פרופיל</span>
				</div>
			<?php } ?>
			<div class="item">
				<div class="mini-cart" onclick="toggleCustomMiniCart()"><i class="fas fa-shopping-cart"></i></div>
				<span class="item-title">עגלה</span>
			</div>
			<!-- <div class="item mobile">
				<a href="tel:+972522991956"><i class="fas fa-phone-alt"></i></a>
				<span class="item-title">שירות</span>
			</div> -->
			<div class="item mobile search" onclick="toggleHeaderSearchForm()">
				<a><i class="fas fa-search"></i></a>
				<span class="item-title">חיפוש</span>
			</div>
			<div class="item mobile">
				<button class="hamburger hamburger--squeeze" type="button" onclick="toggleFixedMenu()">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
				</button>
				<span class="item-title">תפריט</span>
			</div>
		</div>
	</div>
	<div class="header-bottom-blocks">
		<div class="categories">
			<?php wp_nav_menu(array('menu' => 'PrimaryMenu')); ?>
		</div>
	</div>
	<div class="mobile-menu">
		<div class="mobile-menu-container">
			<div class="menu-top">
				<a href="<?php echo site_url(); ?>" class="main-logo">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/Logo.webp" alt="הלוגו של העסק" />
				</a>
				<button class="close-menu-window" type="button" onclick="toggleFixedMenu()">&times;</button>
			</div>
			<div class="pages">
				<?php wp_nav_menu(array('menu' => 'SubMenu')); ?>
			</div>
			<div class="categories">
				<?php wp_nav_menu(array('menu' => 'PrimaryMenu')); ?>
			</div>
		</div>
		<div class="mobile-menu-black-screen" onclick="toggleFixedMenu()"></div>
	</div>
</header>