<?php
/**
 * Title: Product Section
 * Slug: candles-shop/product-section
 * Categories: candles-shop, product-section
 */
$candles_shop_pluginsList = get_option( 'active_plugins' );
$candles_shop_plugin = 'woocommerce/woocommerce.php';
$candles_shop_results = in_array( $candles_shop_plugin , $candles_shop_pluginsList);
if ( $candles_shop_results )  {
?>

<!-- wp:group {"className":"product-section","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group product-section" style="margin-top:0px;margin-bottom:0px"><!-- wp:columns {"verticalAlignment":null,"className":"product-sec-boxes","style":{"spacing":{"blockGap":{"top":"50px","left":"50px"}}}} -->
<div class="wp-block-columns product-sec-boxes"><!-- wp:column {"verticalAlignment":"stretch","width":"25%","className":"product-sec-left","style":{"spacing":{"padding":{"left":"5%","top":"8px","bottom":"0"}}}} -->
<div class="wp-block-column is-vertically-aligned-stretch product-sec-left" style="padding-top:8px;padding-bottom:0;padding-left:5%;flex-basis:25%"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"38px","textTransform":"capitalize","fontStyle":"normal","fontWeight":"500","lineHeight":"1.1"}}} -->
<h3 class="wp-block-heading" style="font-size:38px;font-style:normal;font-weight:500;line-height:1.1;text-transform:capitalize"><?php esc_html_e('special products','candles-shop'); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"#00000066"}}},"color":{"text":"#00000066"}}} -->
<p class="has-text-color has-link-color" style="color:#00000066"><?php esc_html_e('Lorem ipsum dolor sit amet tincidunt ut eget in sit. Viverra maecenas iaculis parturient eu euismod.Lorem ipsum','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"custom-controls","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group custom-controls" style="margin-top:0px;margin-bottom:0px"><!-- wp:buttons {"className":"custom-dots"} -->
<div class="wp-block-buttons custom-dots"><!-- wp:button {"backgroundColor":"primary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button"></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"75%","className":"product-sec-right"} -->
<div class="wp-block-column product-sec-right" style="flex-basis:75%"><!-- wp:woocommerce/product-collection {"queryId":2,"query":{"perPage":5,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"timeFrame":{"operator":"in","value":"-7 days"},"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/new-arrivals","hideControls":["inherit","order","filterable"],"queryContextIncludes":["collection"],"__privatePreviewState":{"isPreview":false,"previewMessage":"Actual products will vary depending on the page being viewed."},"className":"product-sec-in-right"} -->
<div class="wp-block-woocommerce-product-collection product-sec-in-right"><!-- wp:woocommerce/product-template {"className":"owl-carousel"} -->
<!-- wp:group {"className":"product-img-box","style":{"border":{"radius":"20px"},"dimensions":{"minHeight":"280px"},"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"backgroundColor":"image-background","layout":{"type":"constrained"}} -->
<div class="wp-block-group product-img-box has-image-background-background-color has-background" style="border-radius:20px;min-height:280px;margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"height":"200px","scale":"contain","className":"product-img"} /--></div>
<!-- /wp:group -->

<!-- wp:post-terms {"term":"product_cat","className":"product-cat","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"textTransform":"uppercase","fontSize":"15px","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"bottom":"0px"}}},"textColor":"primary"} /-->

<!-- wp:post-title {"textAlign":"center","isLink":true,"className":"product-title","style":{"spacing":{"margin":{"bottom":"0rem","top":"0"}},"typography":{"lineHeight":"1.4","fontSize":"22px","fontStyle":"normal","fontWeight":"500"}},"__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"textAlign":"center","className":"product-price","fontFamily":"elsie","style":{"typography":{"fontSize":"18px"}}} /-->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"40px"} -->
<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<?php } else { ?>

<!-- wp:group {"className":"product-section","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group product-section" style="margin-top:0px;margin-bottom:0px"><!-- wp:columns {"className":"product-sec-boxes","style":{"spacing":{"blockGap":{"top":"50px","left":"50px"}}}} -->
<div class="wp-block-columns product-sec-boxes"><!-- wp:column {"verticalAlignment":"stretch","width":"25%","className":"product-sec-left","style":{"spacing":{"padding":{"left":"5%","top":"8px","bottom":"0"}}}} -->
<div class="wp-block-column is-vertically-aligned-stretch product-sec-left" style="padding-top:8px;padding-bottom:0;padding-left:5%;flex-basis:25%"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"38px","textTransform":"capitalize","fontStyle":"normal","fontWeight":"500","lineHeight":"1.1"}}} -->
<h3 class="wp-block-heading" style="font-size:38px;font-style:normal;font-weight:500;line-height:1.1;text-transform:capitalize"><?php esc_html_e('special products','candles-shop'); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"#00000066"}}},"color":{"text":"#00000066"}}} -->
<p class="has-text-color has-link-color" style="color:#00000066"><?php esc_html_e('Lorem ipsum dolor sit amet tincidunt ut eget in sit. Viverra maecenas iaculis parturient eu euismod.Lorem ipsum','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"custom-controls","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group custom-controls" style="margin-top:0px;margin-bottom:0px"><!-- wp:buttons {"className":"custom-dots"} -->
<div class="wp-block-buttons custom-dots"><!-- wp:button {"backgroundColor":"primary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button"></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"75%","className":"product-sec-right"} -->
<div class="wp-block-column product-sec-right" style="flex-basis:75%"><!-- wp:group {"className":"product-sec-in-right","layout":{"type":"default"}} -->
<div class="wp-block-group product-sec-in-right"><!-- wp:columns {"className":"owl-carousel"} -->
<div class="wp-block-columns owl-carousel"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"product-img-box","style":{"border":{"radius":"20px"},"dimensions":{"minHeight":"280px"},"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"backgroundColor":"image-background","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group product-img-box has-image-background-background-color has-background" style="border-radius:20px;min-height:280px;margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:image {"id":34,"width":"auto","height":"200px","sizeSlug":"full","linkDestination":"none","align":"center","className":"product-img"} -->
<figure class="wp-block-image aligncenter size-full is-resized product-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/product-img1.png'); ?>" alt="" class="wp-image-34" style="width:auto;height:200px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"product-cat","style":{"typography":{"fontSize":"15px","fontStyle":"normal","fontWeight":"500","textTransform":"uppercase","letterSpacing":"1px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary"} -->
<p class="has-text-align-center product-cat has-primary-color has-text-color has-link-color" style="font-size:15px;font-style:normal;font-weight:500;letter-spacing:1px;text-transform:uppercase"><?php esc_html_e('citrus & bergamot','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":5,"className":"product-title","style":{"typography":{"fontSize":"22px","fontStyle":"normal","fontWeight":"500","lineHeight":1.4,"textTransform":"capitalize"},"spacing":{"margin":{"top":"0px"}}}} -->
<h5 class="wp-block-heading has-text-align-center product-title" style="margin-top:0px;font-size:22px;font-style:normal;font-weight:500;line-height:1.4;text-transform:capitalize"><?php esc_html_e('practical linen knife','candles-shop'); ?></h5>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"product-price","style":{"spacing":{"margin":{"top":"0px"}},"typography":{"fontSize":"18px"}},"fontFamily":"elsie"} -->
<p class="has-text-align-center product-price has-elsie-font-family" style="margin-top:0px;font-size:18px"><?php esc_html_e('$882.06','candles-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"product-img-box","style":{"border":{"radius":"20px"},"dimensions":{"minHeight":"280px"},"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"backgroundColor":"image-background","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group product-img-box has-image-background-background-color has-background" style="border-radius:20px;min-height:280px;margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:image {"id":51,"width":"auto","height":"200px","sizeSlug":"full","linkDestination":"none","align":"center","className":"product-img"} -->
<figure class="wp-block-image aligncenter size-full is-resized product-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/product-img2.png'); ?>" alt="" class="wp-image-51" style="width:auto;height:200px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"product-cat","style":{"typography":{"fontSize":"15px","fontStyle":"normal","fontWeight":"500","textTransform":"uppercase","letterSpacing":"1px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary"} -->
<p class="has-text-align-center product-cat has-primary-color has-text-color has-link-color" style="font-size:15px;font-style:normal;font-weight:500;letter-spacing:1px;text-transform:uppercase"><?php esc_html_e('citrus & bergamot','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":5,"className":"product-title","style":{"typography":{"fontSize":"22px","fontStyle":"normal","fontWeight":"500","lineHeight":1.4,"textTransform":"capitalize"},"spacing":{"margin":{"top":"0px"}}}} -->
<h5 class="wp-block-heading has-text-align-center product-title" style="margin-top:0px;font-size:22px;font-style:normal;font-weight:500;line-height:1.4;text-transform:capitalize"><?php esc_html_e('practical linen knife','candles-shop'); ?></h5>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"product-price","style":{"spacing":{"margin":{"top":"0px"}},"typography":{"fontSize":"18px"}},"fontFamily":"elsie"} -->
<p class="has-text-align-center product-price has-elsie-font-family" style="margin-top:0px;font-size:18px"><?php esc_html_e('$882.06','candles-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"product-img-box","style":{"border":{"radius":"20px"},"dimensions":{"minHeight":"280px"},"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"backgroundColor":"image-background","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group product-img-box has-image-background-background-color has-background" style="border-radius:20px;min-height:280px;margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:image {"id":47,"width":"auto","height":"200px","sizeSlug":"full","linkDestination":"none","align":"center","className":"product-img"} -->
<figure class="wp-block-image aligncenter size-full is-resized product-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/product-img3.png'); ?>" alt="" class="wp-image-47" style="width:auto;height:200px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"product-cat","style":{"typography":{"fontSize":"15px","fontStyle":"normal","fontWeight":"500","textTransform":"uppercase","letterSpacing":"1px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary"} -->
<p class="has-text-align-center product-cat has-primary-color has-text-color has-link-color" style="font-size:15px;font-style:normal;font-weight:500;letter-spacing:1px;text-transform:uppercase"><?php esc_html_e('citrus & bergamot','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":5,"className":"product-title","style":{"typography":{"fontSize":"22px","fontStyle":"normal","fontWeight":"500","lineHeight":1.4,"textTransform":"capitalize"},"spacing":{"margin":{"top":"0px"}}}} -->
<h5 class="wp-block-heading has-text-align-center product-title" style="margin-top:0px;font-size:22px;font-style:normal;font-weight:500;line-height:1.4;text-transform:capitalize"><?php esc_html_e('practical linen knife','candles-shop'); ?></h5>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"product-price","style":{"spacing":{"margin":{"top":"0px"}},"typography":{"fontSize":"18px"}},"fontFamily":"elsie"} -->
<p class="has-text-align-center product-price has-elsie-font-family" style="margin-top:0px;font-size:18px"><?php esc_html_e('$882.06','candles-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"product-img-box","style":{"border":{"radius":"20px"},"dimensions":{"minHeight":"280px"},"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"backgroundColor":"image-background","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group product-img-box has-image-background-background-color has-background" style="border-radius:20px;min-height:280px;margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:image {"id":48,"width":"auto","height":"200px","sizeSlug":"full","linkDestination":"none","align":"center","className":"product-img"} -->
<figure class="wp-block-image aligncenter size-full is-resized product-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/product-img4.png'); ?>" alt="" class="wp-image-48" style="width:auto;height:200px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"product-cat","style":{"typography":{"fontSize":"15px","fontStyle":"normal","fontWeight":"500","textTransform":"uppercase","letterSpacing":"1px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary"} -->
<p class="has-text-align-center product-cat has-primary-color has-text-color has-link-color" style="font-size:15px;font-style:normal;font-weight:500;letter-spacing:1px;text-transform:uppercase"><?php esc_html_e('citrus & bergamot','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":5,"className":"product-title","style":{"typography":{"fontSize":"22px","fontStyle":"normal","fontWeight":"500","lineHeight":1.4,"textTransform":"capitalize"},"spacing":{"margin":{"top":"0px"}}}} -->
<h5 class="wp-block-heading has-text-align-center product-title" style="margin-top:0px;font-size:22px;font-style:normal;font-weight:500;line-height:1.4;text-transform:capitalize"><?php esc_html_e('practical linen knife','candles-shop'); ?></h5>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"product-price","style":{"spacing":{"margin":{"top":"0px"}},"typography":{"fontSize":"18px"}},"fontFamily":"elsie"} -->
<p class="has-text-align-center product-price has-elsie-font-family" style="margin-top:0px;font-size:18px"><?php esc_html_e('$882.06','candles-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"product-img-box","style":{"border":{"radius":"20px"},"dimensions":{"minHeight":"280px"},"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"backgroundColor":"image-background","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group product-img-box has-image-background-background-color has-background" style="border-radius:20px;min-height:280px;margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:image {"id":49,"width":"auto","height":"200px","sizeSlug":"full","linkDestination":"none","align":"center","className":"product-img"} -->
<figure class="wp-block-image aligncenter size-full is-resized product-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/product-img5.png'); ?>" alt="" class="wp-image-49" style="width:auto;height:200px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"product-cat","style":{"typography":{"fontSize":"15px","fontStyle":"normal","fontWeight":"500","textTransform":"uppercase","letterSpacing":"1px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary"} -->
<p class="has-text-align-center product-cat has-primary-color has-text-color has-link-color" style="font-size:15px;font-style:normal;font-weight:500;letter-spacing:1px;text-transform:uppercase"><?php esc_html_e('citrus & bergamot','candles-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":5,"className":"product-title","style":{"typography":{"fontSize":"22px","fontStyle":"normal","fontWeight":"500","lineHeight":1.4,"textTransform":"capitalize"},"spacing":{"margin":{"top":"0px"}}}} -->
<h5 class="wp-block-heading has-text-align-center product-title" style="margin-top:0px;font-size:22px;font-style:normal;font-weight:500;line-height:1.4;text-transform:capitalize"><?php esc_html_e('practical linen knife','candles-shop'); ?></h5>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"product-price","style":{"spacing":{"margin":{"top":"0px"}},"typography":{"fontSize":"18px"}},"fontFamily":"elsie"} -->
<p class="has-text-align-center product-price has-elsie-font-family" style="margin-top:0px;font-size:18px"><?php esc_html_e('$882.06','candles-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"40px"} -->
<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<?php } ?>