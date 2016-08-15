<div class="wrap br_settings br_product_brand_settings">
    <div id="icon-themes" class="icon32"></div>
    <h2>Product Brands Settings</h2>
    <?php settings_errors(); ?>

    <h2 class="nav-tab-wrapper">
        <a href="#general" class="nav-tab nav-tab-active general-tab" data-block="general"><?php _e('General', 'BeRocket_product_brand_domain') ?></a>
        <a href="#css" class="nav-tab css-tab" data-block="css"><?php _e('CSS', 'BeRocket_product_brand_domain') ?></a>
        <a href="#javascript" class="nav-tab javascript-tab" data-block="javascript"><?php _e('JavaScript', 'BeRocket_product_brand_domain') ?></a>
        <a href="#license" class="nav-tab license-tab" data-block="license"><?php _e('License', 'BeRocket_product_brand_domain') ?></a>
    </h2>

    <form class="product_brand_submit_form" method="post" action="options.php">
        <?php 
        $options = BeRocket_product_brand::get_option(); ?>
        <div class="nav-block general-block nav-block-active">
            <table class="form-table license">
                <tr>
                    <th scope="row"><?php _e('Display thumnail on brand page', 'BeRocket_product_brand_domain') ?></th>
                    <td>
                        <input type="checkbox" name="br-product_brand-options[display_thumbnail]" value="1"<?php if( @ $options['display_thumbnail']) echo ' checked'; ?>>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Display description on brand page', 'BeRocket_product_brand_domain') ?></th>
                    <td>
                        <input type="checkbox" name="br-product_brand-options[display_description]" value="1"<?php if( @ $options['display_description']) echo ' checked'; ?>>
                    </td>
                </tr>
            </table>
        </div>
        <div class="nav-block css-block">
            <table class="form-table license">
                <tr>
                    <th scope="row"><?php _e('Custom CSS', 'BeRocket_product_brand_domain') ?></th>
                    <td>
                        <textarea name="br-product_brand-options[custom_css]"><?php echo $options['custom_css']?></textarea>
                    </td>
                </tr>
            </table>
        </div>
        <input type="submit" class="button-primary" value="<?php _e('Save Changes', 'BeRocket_product_brand_domain') ?>" />
        <div class="br_save_error"></div>
    </form>

    <h4><?php _e('WooCommerce Product Brands developed by', 'BeRocket_product_brand_domain') ?> <a href="http://berocket.com" target="_blank">BeRocket</a></h4>
</div>