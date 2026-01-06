<?php
/**
 * Web Designer Portfolio: Customizer
 *
 * @subpackage Web Designer Portfolio
 * @since 1.0
 */

function web_designer_portfolio_customize_register( $wp_customize ) {

	wp_enqueue_style('customizercustom_css', esc_url( get_template_directory_uri() ). '/inc/customizer/customizer.css');

	// Pro Section
 	$wp_customize->add_section('web_designer_portfolio_pro', array(
        'title'    => __('WEB DESIGNER PORTFOLIO PREMIUM', 'web-designer-portfolio'),
        'priority' => 1,
    ));
    $wp_customize->add_setting('web_designer_portfolio_pro', array(
        'default'           => null,
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control(new Web_Designer_Portfolio_Pro_Control($wp_customize, 'web_designer_portfolio_pro', array(
        'label'    => __('WEB DESIGNER PORTFOLIO PREMIUM', 'web-designer-portfolio'),
        'section'  => 'web_designer_portfolio_pro',
        'settings' => 'web_designer_portfolio_pro',
        'priority' => 1,
    )));
}
add_action( 'customize_register', 'web_designer_portfolio_customize_register' );


define('WEB_DESIGNER_PORTFOLIO_PRO_LINK',__('https://www.ovationthemes.com/products/web-designer-wordpress-theme','web-designer-portfolio'));

define('WEB_DESIGNER_PORTFOLIO_BUNDLE_BTN',__('https://www.ovationthemes.com/products/wordpress-bundle','web-designer-portfolio'));

/* Pro control */
if (class_exists('WP_Customize_Control') && !class_exists('Web_Designer_Portfolio_Pro_Control')):
    class Web_Designer_Portfolio_Pro_Control extends WP_Customize_Control{

    public function render_content(){?>
        <label style="overflow: hidden; zoom: 1;">
	        <div class="col-md upsell-btn">
                <a href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_PRO_LINK ); ?>" target="blank" class="btn btn-success btn"><?php esc_html_e('UPGRADE WEB DESIGNER PORTFOLIO PREMIUM','web-designer-portfolio');?> </a>
	        </div>
            <div class="col-md">
                <img class="web_designer_portfolio_img_responsive " src="<?php echo esc_url(get_template_directory_uri()); ?>/screenshot.png">
            </div>
	        <div class="col-md">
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
            <div class="col-md upsell-btn upsell-btn-bottom">
                <a href="<?php echo esc_url( WEB_DESIGNER_PORTFOLIO_BUNDLE_BTN ); ?>" target="blank" class="btn btn-success btn"><?php esc_html_e('WP Theme Bundle (120+ Themes)','web-designer-portfolio');?> </a>
            </div>
        </label>
    <?php } }
endif;