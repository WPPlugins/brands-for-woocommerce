<?php
function berocket_apl_vc_before_init() {
if( class_exists('WPBakeryShortCode') && function_exists('vc_map') ) {
    class WPBakeryShortCode_brands_by_name extends WPBakeryShortCode {
    }

    vc_map( array(
        'base' => 'brands_by_name',
        'name' => __( 'Brands by Name', 'BeRocket_product_brand_domain' ),
        'class' => '',
        'category' => __( 'BeRocket', 'BeRocket_product_brand_domain' ),
        'icon' => 'icon-heart',
        'params' => array(
            array(
                'type' => 'checkbox',
                'heading' => __( 'Image', 'BeRocket_product_brand_domain' ),
                'param_name' => 'image',
                'value'     => array(__('Display image', 'BeRocket_product_brand_domain') => '1'),
            ),
            array(
                'type' => 'checkbox',
                'heading' => __( 'Name', 'BeRocket_product_brand_domain' ),
                'param_name' => 'text',
                'value'     => array(__('Hide name', 'BeRocket_product_brand_domain') => '0'),
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Maximum image height', 'BeRocket_product_brand_domain' ),
                'param_name' => 'imgh',
                'value'     => '64px',
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Maximum image width', 'BeRocket_product_brand_domain' ),
                'param_name' => 'imgw',
                'value'     => '',
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Columns', 'BeRocket_product_brand_domain' ),
                'param_name' => 'column',
                'value'     => '2',
            ),
            array(
                'type' => 'dropdown',
                'heading' => __( 'Position', 'BeRocket_product_brand_domain' ),
                'param_name' => 'position',
                'value'     => array(
                    __('Name after image', 'BeRocket_product_brand_domain') => '1',
                    __('Name before image', 'BeRocket_product_brand_domain') => '2',
                    __('Name under image', 'BeRocket_product_brand_domain') => '3',
                ),
            ),
            array(
                'type' => 'dropdown',
                'heading' => __( 'Style', 'BeRocket_product_brand_domain' ),
                'param_name' => 'style',
                'value'     => array(
                    __('Vertical', 'BeRocket_product_brand_domain') => 'vertical',
                    __('Horizontal', 'BeRocket_product_brand_domain') => 'horizontal',
                ),
            ),
        ),
    ) );

    class WPBakeryShortCode_brands_list extends WPBakeryShortCode {
    }

    vc_map( array(
        'base' => 'brands_list',
        'name' => __( 'Brands List', 'BeRocket_product_brand_domain' ),
        'class' => '',
        'category' => __( 'BeRocket', 'BeRocket_product_brand_domain' ),
        'icon' => 'icon-heart',
        'params' => array(
            array(
                'type' => 'textfield',
                'heading' => __( 'Title', 'BeRocket_product_brand_domain' ),
                'param_name' => 'title',
                'value'     => '',
            ),
            array(
                'type' => 'checkbox',
                'heading' => __( 'Image', 'BeRocket_product_brand_domain' ),
                'param_name' => 'use_image',
                'value'     => array(__('Hide image', 'BeRocket_product_brand_domain') => '0'),
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Image height', 'BeRocket_product_brand_domain' ),
                'param_name' => 'imgh',
                'value'     => '64',
            ),
            array(
                'type' => 'checkbox',
                'heading' => __( 'Name', 'BeRocket_product_brand_domain' ),
                'param_name' => 'use_name',
                'value'     => array(__('Display name', 'BeRocket_product_brand_domain') => '1'),
            ),
            array(
                'type' => 'checkbox',
                'heading' => __( 'Show empty', 'BeRocket_product_brand_domain' ),
                'param_name' => 'hide_empty',
                'value'     => array(__('Show brands without products', 'BeRocket_product_brand_domain') => '0'),
            ),
            array(
                'type' => 'checkbox',
                'heading' => __( 'Slider', 'BeRocket_product_brand_domain' ),
                'param_name' => 'slider',
                'value'     => array(__('Display as slider', 'BeRocket_product_brand_domain') => '1'),
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Brands per row', 'BeRocket_product_brand_domain' ),
                'param_name' => 'per_row',
                'value'     => '3',
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Number of brands', 'BeRocket_product_brand_domain' ),
                'param_name' => 'count',
                'value'     => '',
            ),
            array(
                'type' => 'dropdown',
                'heading' => __( 'Order By', 'BeRocket_product_brand_domain' ),
                'param_name' => 'orderby',
                'value'     => array(
                    __('Brand name', 'BeRocket_product_brand_domain') => 'name',
                    __('Count of products', 'BeRocket_product_brand_domain') => 'count',
                ),
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Padding around brands', 'BeRocket_product_brand_domain' ),
                'param_name' => 'padding',
                'value'     => '3px',
            ),
            array(
                'type' => 'colorpicker',
                'heading' => __( 'Border color', 'BeRocket_product_brand_domain' ),
                'param_name' => 'border_color',
                'value'     => '',
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Border width', 'BeRocket_product_brand_domain' ),
                'param_name' => 'border_width',
                'value'     => '',
            ),
        ),
    ) );

    class WPBakeryShortCode_brands_products extends WPBakeryShortCode {
    }

    vc_map( array(
        'base' => 'brands_products',
        'name' => __( 'Brand Products', 'BeRocket_product_brand_domain' ),
        'class' => '',
        'category' => __( 'BeRocket', 'BeRocket_product_brand_domain' ),
        'icon' => 'icon-heart',
        'params' => array(
            array(
                'type' => 'textfield',
                'heading' => __( 'Brand ID(s)', 'BeRocket_product_brand_domain' ),
                'param_name' => 'brand_id',
                'value'     => '',
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Brand slug(s)', 'BeRocket_product_brand_domain' ),
                'param_name' => 'brand_slug',
                'value'     => '',
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Columns', 'BeRocket_product_brand_domain' ),
                'param_name' => 'columns',
                'value'     => '4',
            ),
            array(
                'type' => 'dropdown',
                'heading' => __( 'Order By', 'BeRocket_product_brand_domain' ),
                'param_name' => 'orderby',
                'value'     => array(
                    __('Title', 'BeRocket_product_brand_domain') => 'title',
                    __('Post name (post slug)', 'BeRocket_product_brand_domain') => 'name',
                    __('Date', 'BeRocket_product_brand_domain') => 'date',
                    __('Modified date', 'BeRocket_product_brand_domain') => 'modified',
                    __('Random', 'BeRocket_product_brand_domain') => 'rand',
                ),
            ),
            array(
                'type' => 'dropdown',
                'heading' => __( 'Order By', 'BeRocket_product_brand_domain' ),
                'param_name' => 'orderby',
                'value'     => array(
                    __('Descending', 'BeRocket_product_brand_domain') => 'desc',
                    __('Ascending', 'BeRocket_product_brand_domain') => 'asc',
                ),
            ),
        ),
    ) );

    class WPBakeryShortCode_brands_info extends WPBakeryShortCode {
    }

    vc_map( array(
        'base' => 'brands_info',
        'name' => __( 'Brand Info', 'BeRocket_product_brand_domain' ),
        'class' => '',
        'category' => __( 'BeRocket', 'BeRocket_product_brand_domain' ),
        'icon' => 'icon-heart',
        'params' => array(
            array(
                'type' => 'textfield',
                'heading' => __( 'Brand ID(s)', 'BeRocket_product_brand_domain' ),
                'param_name' => 'brand_id',
                'value'     => '',
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Brand slug(s)', 'BeRocket_product_brand_domain' ),
                'param_name' => 'brand_slug',
                'value'     => '',
            ),
            array(
                'type' => 'textfield',
                'heading' => __( 'Columns', 'BeRocket_product_brand_domain' ),
                'param_name' => 'columns',
                'value'     => '4',
            ),
            array(
                'type' => 'dropdown',
                'heading' => __( 'Order By', 'BeRocket_product_brand_domain' ),
                'param_name' => 'orderby',
                'value'     => array(
                    __('Title', 'BeRocket_product_brand_domain') => 'title',
                    __('Post name (post slug)', 'BeRocket_product_brand_domain') => 'name',
                    __('Date', 'BeRocket_product_brand_domain') => 'date',
                    __('Modified date', 'BeRocket_product_brand_domain') => 'modified',
                    __('Random', 'BeRocket_product_brand_domain') => 'rand',
                ),
            ),
            array(
                'type' => 'dropdown',
                'heading' => __( 'Order By', 'BeRocket_product_brand_domain' ),
                'param_name' => 'orderby',
                'value'     => array(
                    __('Descending', 'BeRocket_product_brand_domain') => 'desc',
                    __('Ascending', 'BeRocket_product_brand_domain') => 'asc',
                ),
            ),
        ),
    ) );
}
}
add_action('vc_before_init', 'berocket_apl_vc_before_init');
