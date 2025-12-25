<?php
/**
 * Title: Header
 * Slug: candles-shop/header
 * Categories: candles-shop, header
 */
?>
<!-- wp:group {"className":"main-header","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group main-header" style="margin-top:0;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:group {"className":"top-header","style":{"spacing":{"padding":{"top":"10px","bottom":"10px"}}},"backgroundColor":"primary","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group top-header has-primary-background-color has-background" style="padding-top:10px;padding-bottom:10px"><!-- wp:group {"className":"top-inner-header","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group top-inner-header"><!-- wp:paragraph {"className":"topbar-text","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500"}},"textColor":"base"} -->
<p class="topbar-text has-base-color has-text-color has-link-color" style="font-size:14px;font-style:normal;font-weight:500"><?php esc_html_e('FREE delivery & 40% Discount for next 3 orders! Place your 1st order in.','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"top-right-box","style":{"spacing":{"blockGap":"25px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group top-right-box"><!-- wp:shortcode --><!-- /wp:shortcode -->

<!-- wp:shortcode --><!-- /wp:shortcode -->

<!-- wp:group {"className":"track-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group track-box"><!-- wp:paragraph {"className":"track-text","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"15px","textTransform":"capitalize","fontStyle":"normal","fontWeight":"500"}},"textColor":"base"} -->
<p class="track-text has-base-color has-text-color has-link-color" style="font-size:15px;font-style:normal;font-weight:500;text-transform:capitalize"><?php esc_html_e('order tracking','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:shortcode --><!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mid-header","style":{"spacing":{"margin":{"top":"0px"},"padding":{"top":"12px","bottom":"12px"}}},"layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group mid-header" style="margin-top:0px;padding-top:12px;padding-bottom:12px"><!-- wp:columns {"verticalAlignment":"center","className":"mid-header-boxes"} -->
<div class="wp-block-columns are-vertically-aligned-center mid-header-boxes"><!-- wp:column {"verticalAlignment":"center","className":"mid-box1"} -->
<div class="wp-block-column is-vertically-aligned-center mid-box1"><!-- wp:group {"className":"header-phone-box","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group header-phone-box"><!-- wp:image {"id":46,"width":"auto","height":"30px","sizeSlug":"full","linkDestination":"none","className":"phone-img"} -->
<figure class="wp-block-image size-full is-resized phone-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/phone-icon.png'); ?>" alt="" class="wp-image-46" style="width:auto;height:30px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"phone-info","layout":{"type":"constrained"}} -->
<div class="wp-block-group phone-info"><!-- wp:paragraph {"className":"phone-title","style":{"typography":{"fontSize":"14px"},"color":{"text":"#030712c4"},"elements":{"link":{"color":{"text":"#030712c4"}}}}} -->
<p class="phone-title has-text-color has-link-color" style="color:#030712c4;font-size:14px"><a href="mailto:sales@example.com"><?php esc_html_e('sales@example.com','candles-shop'); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"phone-num","style":{"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0px","bottom":"0px"}}}} -->
<p class="phone-num" style="margin-top:0px;margin-bottom:0px;font-size:18px;font-style:normal;font-weight:600"><a href="tel:0011234567890"><?php esc_html_e('(+001) 123-456-7890','candles-shop'); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"mid-box2"} -->
<div class="wp-block-column is-vertically-aligned-center mid-box2"><!-- wp:site-title {"textAlign":"center","className":"header-logo","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"22px"}},"textColor":"primary"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"mid-box3"} -->
<div class="wp-block-column is-vertically-aligned-center mid-box3"><!-- wp:group {"className":"header-woo-info","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group header-woo-info"><!-- wp:group {"className":"header-account-box","layout":{"type":"constrained"}} -->
<div class="wp-block-group header-account-box"><!-- wp:paragraph {"className":"header-account-text","style":{"typography":{"fontSize":"14px","textTransform":"capitalize","fontStyle":"normal","fontWeight":"300"},"color":{"text":"#030712"},"elements":{"link":{"color":{"text":"#030712"}}}}} -->
<p class="header-account-text has-text-color has-link-color" style="color:#030712;font-size:14px;font-style:normal;font-weight:300;text-transform:capitalize"><?php esc_html_e('sign in','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:woocommerce/customer-account {"iconStyle":"alt","iconClass":"wc-block-customer-account__account-icon","className":"header-account","style":{"typography":{"fontSize":"16px"},"spacing":{"margin":{"top":"0px"}}}} /--></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"header-wishlist-btn"} -->
<div class="wp-block-buttons header-wishlist-btn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><img class="wp-image-53" style="width: 76px;" src="<?php echo esc_url( get_template_directory_uri() . '/images/heart.png'); ?>" alt=""></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:woocommerce/cart-link {"content":"","className":"header-cart","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading"}}},"typography":{"fontSize":"16px"}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bottom-header","style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( get_template_directory_uri() . '/images/banner-bg.png'); ?>","id":64,"source":"file","title":"banner-bg"},"backgroundSize":"cover","backgroundPosition":"50% 0%"},"spacing":{"margin":{"top":"0px"}}},"layout":{"type":"constrained","contentSize":"90%"}} -->
<div class="wp-block-group bottom-header" style="margin-top:0px"><!-- wp:group {"className":"bottom-in-header","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"10px","bottom":"10px"}}},"backgroundColor":"primary","layout":{"type":"constrained","contentSize":"90%"}} -->
<div class="wp-block-group bottom-in-header has-primary-background-color has-background" style="border-radius:10px;padding-top:10px;padding-bottom:10px"><!-- wp:columns {"verticalAlignment":"center","className":"bottom-header-boxes","style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center bottom-header-boxes" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:column {"verticalAlignment":"center","width":"45%","className":"bottom-left-box"} -->
<div class="wp-block-column is-vertically-aligned-center bottom-left-box" style="flex-basis:45%"><!-- wp:group {"className":"bottom-left-in-box","style":{"border":{"radius":"30px"},"spacing":{"padding":{"top":"4px","bottom":"4px","left":"4px","right":"4px"}}},"backgroundColor":"base","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group bottom-left-in-box has-base-background-color has-background" style="border-radius:30px;padding-top:4px;padding-right:4px;padding-bottom:4px;padding-left:4px"><!-- wp:woocommerce/product-categories {"isDropdown":true,"className":"header-category"} /-->

<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search anything...","buttonText":"Search","buttonUseIcon":true,"query":{"post_type":"product"},"className":"header-search","backgroundColor":"primary","namespace":"woocommerce/product-search"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"55%","className":"bottom-right-box"} -->
<div class="wp-block-column is-vertically-aligned-center bottom-right-box" style="flex-basis:55%"><!-- wp:navigation {"textColor":"base","overlayBackgroundColor":"white","overlayTextColor":"black","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"className":"header-menu","style":{"typography":{"fontSize":"14px","textTransform":"capitalize","fontStyle":"normal","fontWeight":"500","letterSpacing":"1px"},"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","justifyContent":"right"}} --><!-- wp:navigation-link {"label":"<?php esc_html_e('Home','candles-shop'); ?>","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e('about us','candles-shop'); ?>","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e('shop','candles-shop'); ?>","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e('contact us','candles-shop'); ?>","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- /wp:navigation --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->