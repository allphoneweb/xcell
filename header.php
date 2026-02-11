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
	<?php if(is_product()) { ?>
		<?php global $post; ?>
		<!-- <meta property="og:type" content="website" />
		<meta property="og:title" content="<?php #echo $post->post_title; ?>" />
		<meta property="og:description" content="עוד מוצר מנצח מבית אולופן יבוא וסחר" />
		<meta property="og:image" content="<?php #echo get_the_post_thumbnail_url(); ?>" />
		<meta property="og:image:width" content="350" /> 
		<meta property="og:image:height" content="350" />
		<meta property="og:image:type" content="image/jpeg" />
		<meta property="og:url" content="<?php #echo urldecode(get_post_permalink()); ?>" /> -->
	<?php } else { ?>
		<!-- <meta property="og:type" content="website" />
		<meta property="og:title" content="האתר הרשמי של אולפון יבוא וסחר" />
		<meta property="og:description" content="מאות מוצרים חדשים וכל הטרנדים השווים ביותר!" />
		<meta property="og:image" content="<?php #echo get_stylesheet_directory_uri(); ?>/assets/img/AllPhone_Full_Logo.jpg" /> -->
	<?php } ?>
</head>
<body <?php body_class(); ?>>
<header class="main-header orel">
	<!-- <div class="header-top-block">
		<div class="messages">
			<p class="message">לורם איפסום דולור סיט אמט, קונסקטורר אדיפיסינג אלית הועניב היושבב שערש שמחויט - שלושע ותלברו חשלו שעות</p>
		</div>
		<div class="details">
			<a href="tel:+972522991956"><i class="fas fa-phone-alt"></i> 0522-991956</a>
			<a href="mailto:xcell.co.il"><i class="fas fa-envelope"></i> test@xcell.co.il</a>
		</div>
	</div> -->
	<div class="header-middle-block">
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
		</div>
		<a href="<?php echo site_url(); ?>" class="main-logo">
			<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/Logo.webp" alt="הלוגו של העסק" />
		</a>
		<!-- <div class="pages">
			<?php #wp_nav_menu(array('menu' => 'SubMenu')); ?>
		</div> -->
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
			<div class="item mobile search">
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

