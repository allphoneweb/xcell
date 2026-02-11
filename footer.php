<?php

/**

 * The template for displaying the footer

 *

 * Contains the closing of the #content div and all content after.

 *

 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials

 *

 * @package xcell

 */
?>
</div><!-- #page -->

<a class="scroll-to-top" href="#scroll-top"></a>
<footer>
	<div class="footer-top">
		<a href="<?php echo site_url(); ?>" class="main-logo">
			<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/Xcell-logo-transparent.webp" alt="הלוגו של העסק" />
		</a>
		<div class="footer-links-container">
			<div class="item">
				<h3 class="footer-item-title">מידע</h3>
				<div class="item-links-container">
					<ul class="footer-links">
						<li class="link"><a href="<?php echo site_url(); ?>/about-us">אודותינו</a></li>
						<li class="link"><a href="<?php echo site_url(); ?>/cancel-order/">ביטול עסקה</a></li>
						<li class="link"><a href="<?php echo site_url(); ?>/terms-and-use">תקנון החברה</a></li>
						<li class="link"><a href="<?php echo site_url(); ?>/privacy-policy">מדיניות פרטיות</a></li>
						<li class="link"><a href="<?php echo site_url(); ?>/shipping-policy">מדיניות משלוחים</a></li>
						<li class="link"><a href="<?php echo site_url(); ?>/cookies-policy">מדיניות עוגיות Cookies</a></li>
						<li class="link"><a href="<?php echo site_url(); ?>/הצהרת-נגישות">הצהרת נגישות</a></li>
						<li class="link"><a href="<?php echo site_url(); ?>/contact-us">יצירת קשר</a></li>
					</ul>
				</div>
			</div>
			<div class="item">
				<h3 class="footer-item-title">אביזרי סלולר</h3>
				<div class="item-links-container">
					<ul class="footer-links">
						<li class="link"><a href="<?php echo get_term_link(919 ,'product_cat'); ?>">ציוד והגנה לאייפון</a></li>
						<li class="link"><a href="<?php echo get_term_link(920 ,'product_cat'); ?>">ציוד והגנה לסמסונג</a></li>
						<li class="link"><a href="<?php echo get_term_link(921 ,'product_cat'); ?>">ציוד והגנה לשיאומי</a></li>
						<li class="link"><a href="<?php echo get_term_link(877 ,'product_cat'); ?>">מטענים וכבלים לטעינה</a></li>
						<li class="link"><a href="<?php echo get_term_link(849 ,'product_cat'); ?>">אוזניות</a></li>
						<li class="link"><a href="<?php echo get_term_link(846 ,'product_cat'); ?>">רמקולים</a></li>
						<li class="link"><a href="<?php echo get_term_link(847 ,'product_cat'); ?>">בידוריות קריוקי</a></li>
						<li class="link"><a href="<?php echo get_term_link(859 ,'product_cat'); ?>">גיימינג</a></li>
						<li class="link"><a href="<?php echo get_term_link(872 ,'product_cat'); ?>">ציוד ליוצרי תוכן</a></li>
						<li class="link"><a href="<?php echo get_term_link(872 ,'product_cat'); ?>">ציוד ליוצרי תוכן</a></li>
						<li class="link"><a href="<?php echo get_term_link(822 ,'product_cat'); ?>">ציוד למחשב</a></li>
						<li class="link"><a href="<?php echo get_term_link(813 ,'product_cat'); ?>">אביזרי סלולר לרכב</a></li>
						<li class="link"><a href="<?php echo get_term_link(1001 ,'product_cat'); ?>">ציוד והגנה ל- iPad</a></li>
						<li class="link"><a href="<?php echo get_term_link(1002 ,'product_cat'); ?>">ציוד והגנה ל- Samsung Tab</a></li>
						<li class="link"><a href="<?php echo get_term_link(1040 ,'product_cat'); ?>">כיסויים לאיירפודס</a></li>
					</ul>
				</div>
			</div>
			<div class="item">
				<h3 class="footer-item-title">מוצרים</h3>
				<div class="item-links-container">
					<ul class="footer-links">
						<?php
							$ip17_series_term = get_term(1607, 'phone_series');
							$ip16_series_term = get_term(1608, 'phone_series');
							$ip15_series_term = get_term(1609, 'phone_series');
							$ip14_series_term = get_term(1610, 'phone_series');
							$s26_series_term = get_term(1611, 'phone_series');
							$s25_series_term = get_term(1612, 'phone_series');
							$s24_series_term = get_term(1613, 'phone_series');
							$s23_series_term = get_term(1614, 'phone_series');
						?>
						<?php if($ip17_series_term && !is_wp_error($ip17_series_term)) { ?>
							<li class="link"><a href="<?php echo esc_url(get_term_link($ip17_series_term)); ?>"><?php echo esc_html($ip17_series_term->name); ?></a></li>
						<?php } ?>
						<?php if($ip16_series_term && !is_wp_error($ip16_series_term)) { ?>
							<li class="link"><a href="<?php echo esc_url(get_term_link($ip16_series_term)); ?>"><?php echo esc_html($ip16_series_term->name); ?></a></li>
						<?php } ?>
						<?php if($ip15_series_term && !is_wp_error($ip15_series_term)) { ?>
							<li class="link"><a href="<?php echo esc_url(get_term_link($ip15_series_term)); ?>"><?php echo esc_html($ip15_series_term->name); ?></a></li>
						<?php } ?>
						<?php if($ip14_series_term && !is_wp_error($ip14_series_term)) { ?>
							<li class="link"><a href="<?php echo esc_url(get_term_link($ip14_series_term)); ?>"><?php echo esc_html($ip14_series_term->name); ?></a></li>
						<?php } ?>
						<?php if($s26_series_term && !is_wp_error($s26_series_term)) { ?>
							<li class="link"><a href="<?php echo esc_url(get_term_link($s26_series_term)); ?>"><?php echo esc_html($s26_series_term->name); ?></a></li>
						<?php } ?>
						<?php if($s25_series_term && !is_wp_error($s25_series_term)) { ?>
							<li class="link"><a href="<?php echo esc_url(get_term_link($s25_series_term)); ?>"><?php echo esc_html($s25_series_term->name); ?></a></li>
						<?php } ?>
						<?php if($s24_series_term && !is_wp_error($s24_series_term)) { ?>
							<li class="link"><a href="<?php echo esc_url(get_term_link($s24_series_term)); ?>"><?php echo esc_html($s24_series_term->name); ?></a></li>
						<?php } ?>
						<?php if($s23_series_term && !is_wp_error($s23_series_term)) { ?>
							<li class="link"><a href="<?php echo esc_url(get_term_link($s23_series_term)); ?>"><?php echo esc_html($s23_series_term->name); ?></a></li>
						<?php } ?>
					</ul>
				</div>
			</div>
			<div class="item">
				<h3 class="footer-item-title">צור קשר</h3>
				<div class="item-links-container">
					<ul class="footer-links contact">
						<li class="link">
							<!-- <span class="title">שעות הפעילות שלנו:</span> -->
							<p>א'-ה' משעה 09:30-17:30</p>
						</li>
						<li class="link">
							<!-- <span class="title">כתובתינו:</span> -->
							<p>הפלד 50, חולון<br><small>ההגעה בתיאום מראש בלבד</small></p>
						</li>
						<li class="link">
							<!-- <span class="title">פלאפון:</span> -->
							<a href="+97255949437">055-9494371</a>
						</li>
						<li class="link">
							<!-- <span class="title">דואר אלקטרוני:</span> -->
							<a href="mailto:website.xcell@gmail.com">website.xcell@gmail.com</a>
						</li>
						<li class="link">
							<!-- <span class="title">Whatsapp:</span> -->
							<a href="https://wa.me/972503497272">פנו אלינו ב- Whatsapp</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<p class="copyright">© כל הזכויות שמורות לחברת Xcell</p>
		<div class="social-links">
			<a href=""><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/social-icons/facebook_icon.webp" alt="Facebook"></a>
			<a href=""><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/social-icons/Instagram_icon.webp" alt="Instagram"></a>
			<a href=""><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/social-icons/new_youtube_icon_2.webp" alt="YouTube"></a>
			<a href=""><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/social-icons/tiktok_icon.webp" alt="TikTok"></a>
		</div>
	</div>
</footer>

<div class="custom-mini-cart">
	<div class="mini-cart-container">
		<div class="mini-cart-header">
			<h3 class="mini-cart-title">עגלת הקניות</h3>
			<div class="close-cart"><button class="close-cart-window" onclick="toggleCustomMiniCart()">&times;</button></div>
		</div>
		<div class="mini-cart-body"><div class="mini-cart-body-loader"></div><div class="mini-cart-body-items"></div></div>
		<div class="mini-cart-footer"><a href="<?php echo wc_get_checkout_url(); ?>">המשך לסיום הזמנה</a></div>
	</div>
	<div class="mini-cart-bg" onclick="toggleCustomMiniCart()"></div>
</div>

<?php if(!is_user_logged_in()) { ?>
	<div class="custom-login-popup">
		<div class="login-popup-container">
			<div class="login-popup-header">
				<h3 class="login-popup-title">התחברות</h3>
				<div class="close-login-popup"><button class="close-login-window" onclick="toggleCustomLoginPopup()">&times;</button></div>
			</div>
			<div class="login-popup-body">
				<p class="register-link">אין ברשותך חשבון עדיין? <a href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ); ?>">הירשם עכשיו</a></p>
				<?php wp_login_form(); ?>
				<div id="login-response"></div>
			</div>
		</div>
		<div class="login-popup-bg" onclick="toggleCustomLoginPopup()"></div>
	</div>
<?php } ?>

<!-- <a class="whatsapp_link" href="https://wa.me/972522991956" target="_blank">
	<img src="<?php #echo get_stylesheet_directory_uri(); ?>/assets/img/header-icons/WhatsApp_icon.webp" alt="Whatsapp Logo" />
</a> -->


<?php wp_footer(); ?>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/assets/js/script.js?ver=<?php echo time(); ?>"></script>
</body>
</html>