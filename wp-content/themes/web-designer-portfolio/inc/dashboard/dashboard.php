<?php

add_action( 'admin_menu', 'web_designer_portfolio_gettingstarted' );
function web_designer_portfolio_gettingstarted() {
	add_theme_page( esc_html__('Begin Installation', 'web-designer-portfolio'), esc_html__('Begin Installation', 'web-designer-portfolio'), 'edit_theme_options', 'web-designer-portfolio-guide-page', 'web_designer_portfolio_guide');
}

if ( ! defined( 'WEB_DESIGNER_PORTFOLIO_SUPPORT' ) ) {
define('WEB_DESIGNER_PORTFOLIO_SUPPORT',__('https://wordpress.org/support/theme/web-designer-portfolio/','web-designer-portfolio'));
}
if ( ! defined( 'WEB_DESIGNER_PORTFOLIO_REVIEW' ) ) {
define('WEB_DESIGNER_PORTFOLIO_REVIEW',__('https://wordpress.org/support/theme/web-designer-portfolio/reviews/','web-designer-portfolio'));
}
if ( ! defined( 'WEB_DESIGNER_PORTFOLIO_LIVE_DEMO' ) ) {
define('WEB_DESIGNER_PORTFOLIO_LIVE_DEMO',__('https://trial.ovationthemes.com/web-designer-portfolio/','web-designer-portfolio'));
}
if ( ! defined( 'WEB_DESIGNER_PORTFOLIO_BUY_PRO' ) ) {
define('WEB_DESIGNER_PORTFOLIO_BUY_PRO',__('https://www.ovationthemes.com/products/web-designer-wordpress-theme','web-designer-portfolio'));
}
if ( ! defined( 'WEB_DESIGNER_PORTFOLIO_PRO_DOC' ) ) {
define('WEB_DESIGNER_PORTFOLIO_PRO_DOC',__('https://trial.ovationthemes.com/docs/web-designer-portfolio-pro-doc/','web-designer-portfolio'));
}
if ( ! defined( 'WEB_DESIGNER_PORTFOLIO_FREE_DOC' ) ) {
define('WEB_DESIGNER_PORTFOLIO_FREE_DOC',__('https://trial.ovationthemes.com/docs/web-designer-portfolio-free-doc/','web-designer-portfolio'));
}
if ( ! defined( 'WEB_DESIGNER_PORTFOLIO_THEME_NAME' ) ) {
define('WEB_DESIGNER_PORTFOLIO_THEME_NAME',__('Premium Web Designer Portfolio Theme','web-designer-portfolio'));
}
if ( ! defined( 'WEB_DESIGNER_PORTFOLIO_BUNDLE_LINK' ) ) {
define('WEB_DESIGNER_PORTFOLIO_BUNDLE_LINK',__('https://www.ovationthemes.com/products/wordpress-bundle','web-designer-portfolio'));
}
/**
 * Theme Info Page
 */
function web_designer_portfolio_guide() {

	// Theme info
	$return = add_query_arg( array()) ;
	$theme = wp_get_theme( '' ); ?>

	<div class="getting-started__header">
		<div class="header-box-left">
			<h2><?php echo esc_html( $theme ); ?></h2>
			<p><?php esc_html_e('Version: ', 'web-designer-portfolio'); ?><?php echo esc_html($theme['Version']);?></p>
		</div>
		<div class="header-box-right">
			<div class="btn_box">
				<a class="button-primary" href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_FREE_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'web-designer-portfolio'); ?></a>
				<a class="button-primary" href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_SUPPORT ); ?>" target="_blank"><?php esc_html_e('Support', 'web-designer-portfolio'); ?></a>
				<a class="button-primary" href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_REVIEW ); ?>" target="_blank"><?php esc_html_e('Review', 'web-designer-portfolio'); ?></a>
			</div>
		</div>
	</div>

	<div class="wrap getting-started">
		<div class="box-container">
			<div class="box-left-main">
				<div class="leftbox">
					<h3><?php esc_html_e('Documentation','web-designer-portfolio'); ?></h3>
					<p><?php $theme = wp_get_theme(); 
						echo wp_kses_post( apply_filters( 'description', esc_html( $theme->get( 'Description' ) ) ) );
					?></p>

					<h4><?php esc_html_e('Edit Your Site','web-designer-portfolio'); ?></h4>
					<p><?php esc_html_e('Now create your website with easy drag and drop powered by gutenburg.','web-designer-portfolio'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( admin_url() . 'site-editor.php' ); ?>" target="_blank"><?php esc_html_e('Edit Your Site','web-designer-portfolio'); ?></a>

					<h4><?php esc_html_e('Visit Your Site','web-designer-portfolio'); ?></h4>
					<p><?php esc_html_e('To check your website click here','web-designer-portfolio'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( home_url() ); ?>" target="_blank"><?php esc_html_e('Visit Your Site','web-designer-portfolio'); ?></a>

					<h4><?php esc_html_e('Theme Documentation','web-designer-portfolio'); ?></h4>
					<p><?php esc_html_e('Check the theme documentation to easily set up your website.','web-designer-portfolio'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_FREE_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation','web-designer-portfolio'); ?></a>
				</div>
       	</div>
			<div class="box-right-main">
				<h3><?php echo esc_html(WEB_DESIGNER_PORTFOLIO_THEME_NAME); ?></h3>
				<img class="web_designer_portfolio_img_responsive" style="width: 100%;" src="<?php echo esc_url( $theme->get_screenshot() ); ?>" />
				<div class="pro-links">
					<div class="pro-links-inner">
						<a class="button-primary livedemo" href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_LIVE_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'web-designer-portfolio'); ?></a>
						<a class="button-primary buynow" href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_BUY_PRO ); ?>" target="_blank"><?php esc_html_e('Buy Now', 'web-designer-portfolio'); ?></a>
						<a class="button-primary docs" href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_PRO_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'web-designer-portfolio'); ?></a>
					</div>
						<a class="button-primary bundle-btn" href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_BUNDLE_LINK ); ?>" target="_blank"><?php esc_html_e('WordPress Theme Bundle (120+ Themes at Just $89)', 'web-designer-portfolio'); ?></a>
				</div>
				<ul style="padding-top:10px">
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Responsive Design', 'web-designer-portfolio');?> </li>                 
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Demo Importer', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Section Reordering', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Contact Page Template', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Multiple Blog Layouts', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Unlimited Color Options', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Cross Browser Support', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Detailed Documentation Included', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('WPML Compatible (Translation Ready)', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Woo-commerce Compatible', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Full Support', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('10+ Sections', 'web-designer-portfolio');?> </li>
					<li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('SEO Friendly', 'web-designer-portfolio');?> </li>
               <li class="upsell-web_designer_portfolio"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Supper Fast', 'web-designer-portfolio');?> </li>
            </ul>
        	</div>
		</div>
	</div>

<?php }?>