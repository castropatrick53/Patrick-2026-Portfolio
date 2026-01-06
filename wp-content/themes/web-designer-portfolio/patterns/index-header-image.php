<?php
/**
 * Title: Index Header Image
 * Slug: web-designer-portfolio/index-header-image
 * Categories: web-designer-portfolio, index-header-image
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() . '/images/inner-banner.png'); ?>","id":15,"dimRatio":0,"minHeight":300,"isDark":false} -->
<div class="wp-block-cover is-light" style="min-height:300px"><img class="wp-block-cover__image-background wp-image-15" alt="" src="<?php echo esc_url( get_template_directory_uri() . '/images/inner-banner.png'); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","style":{"typography":{"textTransform":"uppercase"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="text-transform:uppercase"><?php echo esc_html__('blog','web-designer-portfolio'); ?></h2>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->