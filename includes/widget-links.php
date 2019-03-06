<?php
class BeRocket_product_brand_Widget extends WP_Widget 
{
    public static $defaults = array(
        'title'         => '',
        'use_image'     => '1',
        'use_name'      => '',
        'per_row'       => '3',
        'hide_empty'    => '1',
        'count'         => '',
        'orderby'       => 'name',
        'slider'        => '',
        'padding'       => '3px',
        'border_color'  => '',
        'border_width'  => '',
        'imgh'          => '64',
    );
	public function __construct() {
        parent::__construct("berocket_product_brand_widget", "WooCommerce Product Brands",
            array("description" => ""));
    }
    /**
     * WordPress widget
     */
    public function widget($args, $instance)
    {
        $instance = wp_parse_args( (array) $instance, self::$defaults );
        $instance['title'] = apply_filters( 'widget_title', empty($instance['title']) ? '' : $instance['title'], $instance );
        $BeRocket_product_brand = BeRocket_product_brand::getInstance();
        $options = $BeRocket_product_brand->get_option();
        set_query_var( 'title', $instance['title'] );
        set_query_var( 'use_image', $instance['use_image'] );
        set_query_var( 'use_name', $instance['use_name'] );
        set_query_var( 'hide_empty', $instance['hide_empty'] );
        set_query_var( 'orderby', $instance['orderby'] );
        set_query_var( 'per_row', $instance['per_row'] );
        set_query_var( 'count', $instance['count'] );
        set_query_var( 'slider', $instance['slider'] );
        set_query_var( 'padding', $instance['padding'] );
        set_query_var( 'border_color', $instance['border_color'] );
        set_query_var( 'border_width', $instance['border_width'] );
        set_query_var( 'imgh', $instance['imgh'] );
        set_query_var( 'args', $args );
        ob_start();
        $BeRocket_product_brand->br_get_template_part( 'widget' );
        $content = ob_get_clean();
        if( $content ) {
            echo $args['before_widget'];
            echo $content;
            echo $args['after_widget'];
        }
	}
    /**
     * Update widget settings
     */
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = strip_tags( $new_instance['title'] );
		$instance['use_image'] = strip_tags( $new_instance['use_image'] );
		$instance['use_name'] = strip_tags( $new_instance['use_name'] );
		$instance['hide_empty'] = strip_tags( $new_instance['hide_empty'] );
		$instance['per_row'] = strip_tags( $new_instance['per_row'] );
		$instance['count'] = strip_tags( $new_instance['count'] );
		$instance['orderby'] = strip_tags( $new_instance['orderby'] );
		$instance['slider'] = strip_tags( $new_instance['slider'] );
		$instance['padding'] = strip_tags( $new_instance['padding'] );
		$instance['border_color'] = strip_tags( $new_instance['border_color'] );
		$instance['border_width'] = strip_tags( $new_instance['border_width'] );
		$instance['imgh'] = strip_tags( $new_instance['imgh'] );
		return $instance;
	}
    /**
     * Widget settings form
     */
	public function form($instance)
	{
        $instance = wp_parse_args( (array) $instance, self::$defaults );
		$title = strip_tags($instance['title']);
		?>
		<p><label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:'); ?></label> <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" /></p>
        <p>
            <label><input type="checkbox" value="1" name="<?php echo $this->get_field_name('use_image'); ?>"<?php if(@ $instance['use_image']) echo ' checked'; ?>><?php _e( 'Display image', 'BeRocket_product_brand_domain' ); ?></label>
        </p>
        <p>
            <label><?php _e( 'Maximum image height', 'BeRocket_product_brand_domain' ); ?></label>
            <input type="number" value="<?php echo $instance['imgh']; ?>" name="<?php echo $this->get_field_name('imgh'); ?>">
        </p>
        <p>
            <label><input type="checkbox" value="1" name="<?php echo $this->get_field_name('use_name'); ?>"<?php if(@ $instance['use_name']) echo ' checked'; ?>><?php _e( 'Display name', 'BeRocket_product_brand_domain' ); ?></label>
        </p>
        <p>
            <label><input type="checkbox" value="1" name="<?php echo $this->get_field_name('hide_empty'); ?>"<?php if(@ $instance['hide_empty']) echo ' checked'; ?>><?php _e( 'Hide empty', 'BeRocket_product_brand_domain' ); ?></label>
        </p>
        <p>
            <label><input type="checkbox" value="1" name="<?php echo $this->get_field_name('slider'); ?>"<?php if(@ $instance['slider']) echo ' checked'; ?>><?php _e( 'Slider', 'BeRocket_product_brand_domain' ); ?></label>
        </p>
        <div class="br_brandw_js">
        <p>
            <label><?php _e( 'Brands per row', 'BeRocket_product_brand_domain' ); ?></label>
            <input class="br_brandw_perrow" type="number" value="<?php echo $instance['per_row']; ?>" name="<?php echo $this->get_field_name('per_row'); ?>">
        </p>
        <p>
            <label><?php _e( 'Number of brands', 'BeRocket_product_brand_domain' ); ?></label>
            <input class="br_brandw_count" placeholder="<?php _e( 'All brands', 'BeRocket_product_brand_domain' ); ?>" type="number" value="<?php echo $instance['count']; ?>" name="<?php echo $this->get_field_name('count'); ?>">
        </p>
        </div>
        <p>
            <label><?php _e( 'Order brands by', 'BeRocket_product_brand_domain' ); ?></label>
            <select name="<?php echo $this->get_field_name('orderby'); ?>">
                <?php
                $orderby = array(
                    'name' => __( 'Brand name', 'BeRocket_product_brand_domain' ),
                    'count' => __( 'Count of products', 'BeRocket_product_brand_domain' ),
                );
                foreach($orderby as $orderby_id => $ordeby_name) {
                    echo '<option value="', $orderby_id, '"', ($orderby_id == $instance['orderby'] ? 'selected' : ''), '>', $ordeby_name, '</option>';
                }
                ?>
            </select>
        </p>
        <p>
            <label><?php _e( 'Padding around brands', 'BeRocket_product_brand_domain' ); ?></label>
            <input type="text" value="<?php echo $instance['padding']; ?>" name="<?php echo $this->get_field_name('padding'); ?>">
        </p>
        <div class="br_brand_widget_color">
            <div class="brand_label"><?php _e( 'Border color', 'BeRocket_product_brand_domain' ); ?></div>
            <div class="colorpicker_field_brand" data-color="<?php echo ( @ $instance['border_color'] ) ? $instance['border_color'] : '000000' ?>"></div>
            <input class="br_border_color_set" type="hidden" value="<?php echo ( @ $instance['border_color'] ) ? $instance['border_color'] : '' ?>" name="<?php echo $this->get_field_name('border_color'); ?>" />
            <input type="button" value="<?php _e('Default', 'BeRocket_AJAX_domain') ?>" class="theme_default button">
        </div>
        <p>
            <label><?php _e( 'Border width', 'BeRocket_product_brand_domain' ); ?></label>
            <input type="number" value="<?php echo $instance['border_width']; ?>" name="<?php echo $this->get_field_name('border_width'); ?>">
        </p>
        <script>
        jQuery(document).ready(function() {
            brand_widget_init();
        });
        </script>
		<?php
	}
}
?>
