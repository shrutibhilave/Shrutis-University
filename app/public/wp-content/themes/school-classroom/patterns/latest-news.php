<?php
 /**
  * Title: Latest News
  * Slug: school-classroom/latest-news
  * Categories: school-classroom
  */
?>

<!-- wp:group {"metadata":{"categories":["school-classroom"],"patternName":"school-classroom/latest-news","name":"Latest News"},"className":"home-blog-section wow bounceInDown","style":{"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group home-blog-section wow bounceInDown" style="padding-top:40px;padding-bottom:40px"><!-- wp:group {"className":"property-heading","layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group property-heading"><!-- wp:heading {"textAlign":"center","level":5,"className":"short-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":"15px","textTransform":"uppercase"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"spacing":{"padding":{"right":"0px","left":"0px","top":"0px","bottom":"0px"}}},"textColor":"primary","fontFamily":"poppins"} -->
<h5 class="wp-block-heading has-text-align-center short-heading has-primary-color has-text-color has-link-color has-poppins-font-family" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;font-size:15px;font-style:normal;font-weight:400;text-transform:uppercase"><?php esc_html_e('Our blog','school-classroom'); ?></h5>
<!-- /wp:heading -->

<!-- wp:heading {"textAlign":"center","className":"short-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"25px"},"elements":{"link":{"color":{"text":"var:preset|color|black"}}},"spacing":{"padding":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"margin":{"top":"0","bottom":"0"}}},"textColor":"black","fontFamily":"poppins"} -->
<h2 class="wp-block-heading has-text-align-center short-heading has-black-color has-text-color has-link-color has-poppins-font-family" style="margin-top:0;margin-bottom:0;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;font-size:25px;font-style:normal;font-weight:600"><?php esc_html_e('Latest News &amp; Update','school-classroom'); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":"","offset":"","postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","layout":{"inherit":false}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"align":"wide","className":"grid-layout","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"has-shadow-dark  animated animated-fadeInUp","style":{"spacing":{"padding":{"top":"0px","right":"0px","bottom":"0px","left":"0px"}}},"layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group has-shadow-dark animated animated-fadeInUp" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:post-featured-image {"isLink":true,"align":"wide","className":"no-padding"} /-->

<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"},"margin":{"top":"0px"},"blockGap":"10px"}},"backgroundColor":"background"} -->
<div class="wp-block-group alignwide has-background-background-color has-background" style="margin-top:0px;padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px"><!-- wp:post-title {"level":3,"isLink":true,"align":"wide","style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"large"} /-->

<!-- wp:post-date {"format":"F j, Y","style":{"typography":{"fontStyle":"normal","fontWeight":"600"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary","fontSize":"small"} /-->

<!-- wp:post-excerpt {"moreText":"Know More\u003ca role=\u0022textbox\u0022 aria-multiline=\u0022true\u0022 aria-label=\u0022\u0026quot;Read more\u0026quot; link text\u0022 class=\u0022block-editor-rich-text__editable wp-block-post-excerpt__more-link rich-text\u0022 style=\u0022font-size: revert; font-family: var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dfont-family\u002d\u002dpoppins); min-width: 1px; display: inline !important;\u0022\u003e\u003c/a\u003e","excerptLength":25,"style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"14px"}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|30","bottom":"0"}}},"fontFamily":"abhaya-libre","layout":{"type":"flex","justifyContent":"center","flexWrap":"nowrap","orientation":"horizontal"}} -->
<div class="wp-block-buttons has-abhaya-libre-font-family" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><!-- wp:button {"backgroundColor":"primary","textColor":"background","className":"is-style-fill","style":{"border":{"radius":"30px"},"typography":{"letterSpacing":"0px","fontStyle":"normal","fontWeight":"500"},"spacing":{"padding":{"left":"25px","right":"25px","top":"8px","bottom":"8px"}}},"fontSize":"tiny","fontFamily":"poppins"} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background has-poppins-font-family has-tiny-font-size has-custom-font-size wp-element-button" href="#" style="border-radius:30px;padding-top:8px;padding-right:25px;padding-bottom:8px;padding-left:25px;font-style:normal;font-weight:500;letter-spacing:0px"><?php esc_html_e('View All News','school-classroom'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->