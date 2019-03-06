<?php
function berocket_apl_et_builder_ready() {
    if( class_exists('ET_Builder_Module') ) {
        class ET_Builder_Module_brands_by_name extends ET_Builder_Module {
            function init() {
                $this->name       = __( 'Brands by Name', 'BeRocket_product_brand_domain' );
                $this->slug       = 'et_pb_brands_by_name';

                $this->whitelisted_fields = array(
                    'image',
                    'imgh',
                    'imgw',
                    'text',
                    'column',
                    'position',
                    'style',
                );

                $this->fields_defaults = array(
                    'image' => array('off'),
                    'imgh' => array( '64px', 'add_default_setting' ),
                    'text' => array('on', 'add_default_setting'),
                    'column' => array( 2, 'add_default_setting' ),
                    'position' => array( '1' ),
                    'style' => array( 'vertical' ),
                );
            }

            function get_fields() {
                $fields = array(
                    'image' => array(
                        'label'             => esc_html__( 'Display image', 'BeRocket_product_brand_domain' ),
                        'type'              => 'yes_no_button',
                        'options'           => array(
                            'off' => esc_html__( "No", 'et_builder' ),
                            'on'  => esc_html__( 'Yes', 'et_builder' ),
                        ),
                    ),
                    'imgh' => array(
                        'label'             => esc_html__( 'Maximum image height', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'imgw' => array(
                        'label'             => esc_html__( 'Maximum image width', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'text' => array(
                        'label'             => esc_html__( 'Display name', 'BeRocket_product_brand_domain' ),
                        'type'              => 'yes_no_button',
                        'options'           => array(
                            'off' => esc_html__( "No", 'et_builder' ),
                            'on'  => esc_html__( 'Yes', 'et_builder' ),
                        ),
                    ),
                    'column' => array(
                        'label'             => esc_html__( 'Columns', 'BeRocket_product_brand_domain' ),
                        'type'              => 'number',
                    ),
                    'position' => array(
                        'label'           => esc_html__( 'Position', 'BeRocket_product_brand_domain' ),
                        'type'            => 'select',
                        'options'         => array(
                            '1' => esc_html__( 'Name after image', 'BeRocket_product_brand_domain' ),
                            '2'  => esc_html__( 'Name before image', 'BeRocket_product_brand_domain' ),
                            '3'  => esc_html__( 'Name under image', 'BeRocket_product_brand_domain' ),
                            '4'  => esc_html__( 'Show only on letter click', 'BeRocket_product_brand_domain' ),
                        ),
                    ),
                    'style' => array(
                        'label'           => esc_html__( 'Style', 'BeRocket_product_brand_domain' ),
                        'type'            => 'select',
                        'options'         => array(
                            'vertical' => esc_html__( 'Vertical', 'BeRocket_product_brand_domain' ),
                            'horizontal'  => esc_html__( 'Horizontal', 'BeRocket_product_brand_domain' ),
                        ),
                    ),
                    'color' => array(
                        'label'           => esc_html__( 'Color', 'BeRocket_product_brand_domain' ),
                        'type'            => 'color',
                        'options'         => array(
                            'vertical' => esc_html__( 'Vertical', 'BeRocket_product_brand_domain' ),
                            'horizontal'  => esc_html__( 'Horizontal', 'BeRocket_product_brand_domain' ),
                        ),
                    ),
                );

                return $fields;
            }

            function shortcode_callback( $atts, $content = null, $function_name ) {
                $atts['image'] = ! empty($atts['image']) && $atts['image'] == 'on';
                $atts['text'] = empty($atts['text']) || $atts['text'] == 'on';

                $BeRocket_product_brand = BeRocket_product_brand::getInstance();

                return $BeRocket_product_brand->brands_by_name_shortcode($atts);
            }

            protected function _add_additional_border_fields() {
                parent::_add_additional_border_fields();

                $this->advanced_options["border"]['css'] = array(
                    'main' => array(
                        'border_radii'  => "%%order_class%% .et_pb_image_wrap",
                        'border_styles' => "%%order_class%% .et_pb_image_wrap",
                    )
                );

            }
        }
        new ET_Builder_Module_brands_by_name;
        class ET_Builder_Module_brands_list extends ET_Builder_Module {
            function init() {
                $this->name       = __( 'Brands List', 'BeRocket_product_brand_domain' );
                $this->slug       = 'et_pb_brands_list';

                $this->whitelisted_fields = array(
                    'use_image',
                    'imgh',
                    'text',
                    'hide_empty',
                    'slider',
                    'per_row',
                    'count',
                    'orderby',
                    'padding',
                    'border_color',
                    'border_width',
                );

                $this->fields_defaults = array(
                    'use_image' => array('on', 'add_default_setting'),
                    'imgh' => array( '64px', 'add_default_setting' ),
                    'text' => array('off', 'add_default_setting'),
                    'hide_empty' => array('on', 'add_default_setting'),
                    'slider' => array('off', 'add_default_setting'),
                    'per_row' => array('3', 'add_default_setting'),
                    'count' => array('', 'add_default_setting'),
                    'orderby' => array('name', 'add_default_setting'),
                    'padding' => array('3px', 'add_default_setting'),
                    'border_color' => array('', 'add_default_setting'),
                    'border_width' => array('', 'add_default_setting'),
                );
            }

            function get_fields() {
                $fields = array(
                    'title' => array(
                        'label'             => esc_html__( 'Title', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'use_image' => array(
                        'label'             => esc_html__( 'Display image', 'BeRocket_product_brand_domain' ),
                        'type'              => 'yes_no_button',
                        'options'           => array(
                            'off' => esc_html__( "No", 'et_builder' ),
                            'on'  => esc_html__( 'Yes', 'et_builder' ),
                        ),
                    ),
                    'imgh' => array(
                        'label'             => esc_html__( 'Image height', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'use_name' => array(
                        'label'             => esc_html__( 'Display name', 'BeRocket_product_brand_domain' ),
                        'type'              => 'yes_no_button',
                        'options'           => array(
                            'off' => esc_html__( "No", 'et_builder' ),
                            'on'  => esc_html__( 'Yes', 'et_builder' ),
                        ),
                    ),
                    'hide_empty' => array(
                        'label'             => esc_html__( 'Hide brands without products', 'BeRocket_product_brand_domain' ),
                        'type'              => 'yes_no_button',
                        'options'           => array(
                            'off' => esc_html__( "No", 'et_builder' ),
                            'on'  => esc_html__( 'Yes', 'et_builder' ),
                        ),
                    ),
                    'slider' => array(
                        'label'             => esc_html__( 'Display as slider', 'BeRocket_product_brand_domain' ),
                        'type'              => 'yes_no_button',
                        'options'           => array(
                            'off' => esc_html__( "No", 'et_builder' ),
                            'on'  => esc_html__( 'Yes', 'et_builder' ),
                        ),
                    ),
                    'per_row' => array(
                        'label'             => esc_html__( 'Brands per row', 'BeRocket_product_brand_domain' ),
                        'type'              => 'number',
                    ),
                    'count' => array(
                        'label'             => esc_html__( 'Number of brands', 'BeRocket_product_brand_domain' ),
                        'type'              => 'number',
                    ),
                    'orderby' => array(
                        'label'           => esc_html__( 'Order By', 'BeRocket_product_brand_domain' ),
                        'type'            => 'select',
                        'options'         => array(
                            'name' => esc_html__( 'Brand name', 'BeRocket_product_brand_domain' ),
                            'count'  => esc_html__( 'Count of products', 'BeRocket_product_brand_domain' ),
                        ),
                    ),
                    'padding' => array(
                        'label'             => esc_html__( 'Padding around brands', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'border_color' => array(
                        'label'           => esc_html__( 'Border color', 'BeRocket_product_brand_domain' ),
                        'type'            => 'color',
                    ),
                    'border_width' => array(
                        'label'             => esc_html__( 'Border width', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                );

                return $fields;
            }

            function shortcode_callback( $atts, $content = null, $function_name ) {
                $atts['use_image'] = empty($atts['use_image']) || $atts['use_image'] == 'on';
                $atts['use_name'] = ! empty($atts['use_name']) && $atts['use_name'] == 'on';
                $atts['hide_empty'] = empty($atts['hide_empty']) || $atts['hide_empty'] == 'on';
                $atts['slider'] = ! empty($atts['slider']) && $atts['slider'] == 'on';

                $BeRocket_product_brand = BeRocket_product_brand::getInstance();

                return $BeRocket_product_brand->brands_list_shortcode($atts);
            }

            protected function _add_additional_border_fields() {
            }
        }
        new ET_Builder_Module_brands_list;
        class ET_Builder_Module_brands_products extends ET_Builder_Module {
            function init() {
                $this->name       = __( 'Brands Products', 'BeRocket_product_brand_domain' );
                $this->slug       = 'et_pb_brands_products';

                $this->whitelisted_fields = array(
                    'brand_id',
                    'brand_slug',
                    'columns',
                    'orderby',
                    'order',
                );

                $this->fields_defaults = array(
                    'brand_id' => array('', 'add_default_setting'),
                    'brand_slug' => array('', 'add_default_setting'),
                    'columns' => array( '4', 'add_default_setting' ),
                    'orderby' => array('title', 'add_default_setting'),
                    'order' => array('desc', 'add_default_setting'),
                );
            }

            function get_fields() {
                $fields = array(
                    'brand_id' => array(
                        'label'             => esc_html__( 'brand ID(s)', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'brand_slug' => array(
                        'label'             => esc_html__( 'brand slug(s)', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'columns' => array(
                        'label'             => esc_html__( 'count of columns for product list', 'BeRocket_product_brand_domain' ),
                        'type'              => 'number',
                    ),
                    'orderby' => array(
                        'label'           => esc_html__( 'Order By', 'BeRocket_product_brand_domain' ),
                        'type'            => 'select',
                        'options'         => array(
                            'title' => esc_html__( 'Order by title', 'BeRocket_product_brand_domain' ),
                            'name' => esc_html__( 'Order by post name (post slug)', 'BeRocket_product_brand_domain' ),
                            'date' => esc_html__( 'Order by date', 'BeRocket_product_brand_domain' ),
                            'modified' => esc_html__( 'Order by last modified date', 'BeRocket_product_brand_domain' ),
                            'rand' => esc_html__( 'Random order', 'BeRocket_product_brand_domain' ),
                        ),
                    ),
                    'order' => array(
                        'label'           => esc_html__( 'Order Type', 'BeRocket_product_brand_domain' ),
                        'type'            => 'select',
                        'options'         => array(
                            'asc' => esc_html__( 'ascending', 'BeRocket_product_brand_domain' ),
                            'desc'  => esc_html__( 'descending', 'BeRocket_product_brand_domain' ),
                        ),
                    ),
                );

                return $fields;
            }

            function shortcode_callback( $atts, $content = null, $function_name ) {

                $BeRocket_product_brand = BeRocket_product_brand::getInstance();

                return $BeRocket_product_brand->products_shortcode($atts);
            }

            protected function _add_additional_border_fields() {
            }
        }
        new ET_Builder_Module_brands_products;
        class ET_Builder_Module_product_brands_info extends ET_Builder_Module {
            function init() {
                $this->name       = __( 'Brand info for product page', 'BeRocket_product_brand_domain' );
                $this->slug       = 'et_pb_product_brands_info';

                $this->whitelisted_fields = array(
                    'type',
                    'product_id',
                );

                $this->fields_defaults = array(
                    'type' => array('name,image,description', 'add_default_setting'),
                    'product_id' => array('', 'add_default_setting'),
                );
            }

            function get_fields() {
                $fields = array(
                    'type' => array(
                        'label'             => esc_html__( 'Data type', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'product_id' => array(
                        'label'             => esc_html__( 'Product ID', 'BeRocket_product_brand_domain' ),
                        'type'              => 'number',
                    ),
                );

                return $fields;
            }

            function shortcode_callback( $atts, $content = null, $function_name ) {
                $BeRocket_product_brand = BeRocket_product_brand::getInstance();

                return $BeRocket_product_brand->shortcode_product_brands_info($atts);
            }

            protected function _add_additional_border_fields() {
            }
        }
        new ET_Builder_Module_product_brands_info;
        class ET_Builder_Module_brands_info extends ET_Builder_Module {
            function init() {
                $this->name       = __( 'Brand info', 'BeRocket_product_brand_domain' );
                $this->slug       = 'et_pb_brands_info';

                $this->whitelisted_fields = array(
                    'type',
                    'id',
                );

                $this->fields_defaults = array(
                    'type' => array('name,image,description', 'add_default_setting'),
                    'id' => array('', 'add_default_setting'),
                );
            }

            function get_fields() {
                $fields = array(
                    'type' => array(
                        'label'             => esc_html__( 'Data type', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'id' => array(
                        'label'             => esc_html__( 'Brand ID', 'BeRocket_product_brand_domain' ),
                        'type'              => 'number',
                    ),
                );

                return $fields;
            }

            function shortcode_callback( $atts, $content = null, $function_name ) {
                $BeRocket_product_brand = BeRocket_product_brand::getInstance();

                return $BeRocket_product_brand->shortcode_brands_info($atts);
            }

            protected function _add_additional_border_fields() {
            }
        }
        new ET_Builder_Module_brands_info;
        class ET_Builder_Module_brands_product_thumbnail extends ET_Builder_Module {
            function init() {
                $this->name       = __( 'Brand thumbnail', 'BeRocket_product_brand_domain' );
                $this->slug       = 'et_pb_brands_product_thumbnail';
                $this->fb_support = true;

                $this->whitelisted_fields = array(
                    'post_id',
                    'width',
                    'height',
                    'position',
                );

                $this->fields_defaults = array(
                    'post_id' => array('', 'add_default_setting'),
                    'width' => array('35%', 'add_default_setting'),
                    'height' => array('', 'add_default_setting'),
                    'position' => array('right', 'add_default_setting'),
                );
            }

            function get_fields() {
                $fields = array(
                    'post_id' => array(
                        'label'             => esc_html__( 'Product ID', 'BeRocket_product_brand_domain' ),
                        'type'              => 'number',
                    ),
                    'width' => array(
                        'label'             => esc_html__( 'Data type', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'height' => array(
                        'label'             => esc_html__( 'Data type', 'BeRocket_product_brand_domain' ),
                        'type'              => 'text',
                    ),
                    'position' => array(
                        'label'           => esc_html__( 'Position', 'BeRocket_product_brand_domain' ),
                        'type'            => 'select',
                        'options'         => array(
                            'none' => esc_html__( 'none', 'BeRocket_product_brand_domain' ),
                            'left' => esc_html__( 'left', 'BeRocket_product_brand_domain' ),
                            'right' => esc_html__( 'right', 'BeRocket_product_brand_domain' ),
                        ),
                    ),
                );

                return $fields;
            }

            function shortcode_callback( $atts, $content = null, $function_name ) {
                $BeRocket_product_brand = BeRocket_product_brand::getInstance();

                return $BeRocket_product_brand->shortcode_brands_product_thumbnail($atts);
            }

            protected function _add_additional_border_fields() {
            }
        }
        new ET_Builder_Module_brands_product_thumbnail;
    }
}
add_action('et_builder_modules_load', 'berocket_apl_et_builder_ready');
