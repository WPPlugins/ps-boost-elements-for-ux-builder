<?php
/**
 * Hàm dùng chung cho các element bài viết (Nhóm B).
 *
 * Gồm 3 phần: bộ field "Nguồn bài viết" / "Hiển thị", bộ dựng WP_Query
 * và bộ render thẻ bài viết.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Post_Helper
 */
class PS_UXB_Post_Helper {

	/**
	 * Nhóm field nguồn dữ liệu.
	 *
	 * @return string
	 */
	protected static function source_group() {
		return __( 'Post source', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Nhóm field hiển thị.
	 *
	 * @return string
	 */
	protected static function display_group() {
		return __( 'Display', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Danh sách post type công khai để chọn trong panel.
	 *
	 * @return array<string,string>
	 */
	public static function get_post_type_choices() {
		$choices = array();

		if ( function_exists( 'get_post_types' ) ) {
			$types = get_post_types( array( 'public' => true ), 'objects' );

			foreach ( (array) $types as $type ) {
				if ( in_array( $type->name, array( 'attachment' ), true ) ) {
					continue;
				}

				$choices[ $type->name ] = isset( $type->label ) ? $type->label : $type->name;
			}
		}

		if ( ! $choices ) {
			$choices = array( 'post' => __( 'Posts', 'ps-boost-elements-for-ux-builder' ) );
		}

		return $choices;
	}

	/**
	 * Bộ field chọn nguồn bài viết.
	 *
	 * @param array $overrides Ghi đè giá trị mặc định (ví dụ array( 'count' => 6 )).
	 * @return array
	 */
	public static function query_fields( $overrides = array() ) {
		$group = self::source_group();

		$defaults = array_merge(
			array(
				'post_type' => 'post',
				'source'    => 'latest',
				'count'     => 6,
				'orderby'   => 'date',
				'order'     => 'DESC',
				'offset'    => 0,
			),
			$overrides
		);

		return array(
			'post_type'       => array(
				'type'    => 'select',
				'heading' => __( 'Post type', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['post_type'],
				'options' => self::get_post_type_choices(),
				'group'   => $group,
			),
			'source'          => array(
				'type'    => 'select',
				'heading' => __( 'Get posts by', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['source'],
				'options' => array(
					'latest'   => __( 'Latest', 'ps-boost-elements-for-ux-builder' ),
					'category' => __( 'Category', 'ps-boost-elements-for-ux-builder' ),
					'tag'      => __( 'Tag', 'ps-boost-elements-for-ux-builder' ),
					'author'   => __( 'Author', 'ps-boost-elements-for-ux-builder' ),
					'ids'      => __( 'Specific ID list', 'ps-boost-elements-for-ux-builder' ),
					'related'  => __( 'Related posts (by the current post category)', 'ps-boost-elements-for-ux-builder' ),
					'popular'  => __( 'Most viewed', 'ps-boost-elements-for-ux-builder' ),
					'featured' => __( 'Sticky posts', 'ps-boost-elements-for-ux-builder' ),
				),
				'group'   => $group,
			),
			'categories'      => array(
				'type'       => 'textfield',
				'heading'    => __( 'Categories (slugs or IDs, comma-separated)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '',
				'conditions' => 'source === "category"',
				'group'      => $group,
			),
			'tags'            => array(
				'type'       => 'textfield',
				'heading'    => __( 'Tags (slugs or IDs, comma-separated)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '',
				'conditions' => 'source === "tag"',
				'group'      => $group,
			),
			'authors'         => array(
				'type'       => 'textfield',
				'heading'    => __( 'Authors (IDs or usernames, comma-separated)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '',
				'conditions' => 'source === "author"',
				'group'      => $group,
			),
			'include_ids'     => array(
				'type'       => 'textfield',
				'heading'    => __( 'Post IDs (comma-separated)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '',
				'conditions' => 'source === "ids"',
				'group'      => $group,
			),
			'taxonomy'        => array(
				'type'       => 'textfield',
				'heading'    => __( 'Taxonomy name (leave blank to use category / post_tag)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '',
				'conditions' => 'source === "category" || source === "tag"',
				'group'      => $group,
			),
			'count'           => array(
				'type'    => 'slider',
				'heading' => __( 'Number of posts', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['count'],
				'config'  => array(
					'min'  => 1,
					'max'  => 30,
					'step' => 1,
				),
				'group'   => $group,
			),
			'offset'          => array(
				'type'    => 'slider',
				'heading' => __( 'Offset', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['offset'],
				'config'  => array(
					'min'  => 0,
					'max'  => 30,
					'step' => 1,
				),
				'group'   => $group,
			),
			'orderby'         => array(
				'type'    => 'select',
				'heading' => __( 'Order by', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['orderby'],
				'options' => array(
					'date'          => __( 'Published date', 'ps-boost-elements-for-ux-builder' ),
					'modified'      => __( 'Modified date', 'ps-boost-elements-for-ux-builder' ),
					'title'         => __( 'Title', 'ps-boost-elements-for-ux-builder' ),
					'comment_count' => __( 'Comment count', 'ps-boost-elements-for-ux-builder' ),
					'views'         => __( 'Views', 'ps-boost-elements-for-ux-builder' ),
					'menu_order'    => __( 'Custom order', 'ps-boost-elements-for-ux-builder' ),
					'rand'          => __( 'Random', 'ps-boost-elements-for-ux-builder' ),
				),
				'group'   => $group,
			),
			'order'           => array(
				'type'       => 'select',
				'heading'    => __( 'Order', 'ps-boost-elements-for-ux-builder' ),
				'default'    => $defaults['order'],
				'options'    => array(
					'DESC' => __( 'Descending', 'ps-boost-elements-for-ux-builder' ),
					'ASC'  => __( 'Ascending', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'orderby !== "rand"',
				'group'      => $group,
			),
			'period'          => array(
				'type'    => 'select',
				'heading' => __( 'Time range', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'any',
				'options' => array(
					'any'   => __( 'No limit', 'ps-boost-elements-for-ux-builder' ),
					'day'   => __( 'Past 24 hours', 'ps-boost-elements-for-ux-builder' ),
					'week'  => __( 'Past 7 days', 'ps-boost-elements-for-ux-builder' ),
					'month' => __( 'Past 30 days', 'ps-boost-elements-for-ux-builder' ),
					'year'  => __( 'Past 365 days', 'ps-boost-elements-for-ux-builder' ),
				),
				'group'   => $group,
			),
			'exclude_ids'     => array(
				'type'    => 'textfield',
				'heading' => __( 'Exclude post IDs', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'group'   => $group,
			),
			'exclude_current' => array(
				'type'    => 'checkbox',
				'heading' => __( 'Exclude the current post', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
				'group'   => $group,
			),
			'no_results'      => array(
				'type'    => 'textfield',
				'heading' => __( 'Message when no posts are found', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'No posts found.', 'ps-boost-elements-for-ux-builder' ),
				'group'   => $group,
			),
		);
	}

	/**
	 * Bộ field điều khiển nội dung thẻ bài viết.
	 *
	 * @param array $overrides Ghi đè mặc định.
	 * @return array
	 */
	public static function card_fields( $overrides = array() ) {
		$group = self::display_group();

		$defaults = array_merge(
			array(
				'show_image'     => true,
				'image_size'     => 'medium_large',
				'ratio'          => '3-2',
				'show_category'  => true,
				'title_tag'      => 'h3',
				'title_clamp'    => 2,
				'show_date'      => true,
				'show_author'    => false,
				'show_comments'  => false,
				'show_views'     => false,
				'show_excerpt'   => true,
				'excerpt_length' => 18,
				'show_readmore'  => false,
			),
			$overrides
		);

		return array(
			'show_image'     => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show featured image', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['show_image'],
				'group'   => $group,
			),
			'image_size'     => array(
				'type'       => 'select',
				'heading'    => __( 'Image size', 'ps-boost-elements-for-ux-builder' ),
				'default'    => $defaults['image_size'],
				'options'    => array(
					'thumbnail'    => __( 'Thumbnail', 'ps-boost-elements-for-ux-builder' ),
					'medium'       => __( 'Medium', 'ps-boost-elements-for-ux-builder' ),
					'medium_large' => __( 'Medium large', 'ps-boost-elements-for-ux-builder' ),
					'large'        => __( 'Large', 'ps-boost-elements-for-ux-builder' ),
					'full'         => __( 'Full', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'show_image === true',
				'group'      => $group,
			),
			'ratio'          => array(
				'type'       => 'select',
				'heading'    => __( 'Image aspect ratio', 'ps-boost-elements-for-ux-builder' ),
				'default'    => $defaults['ratio'],
				'options'    => array(
					'auto' => __( 'Original image ratio', 'ps-boost-elements-for-ux-builder' ),
					'1-1'  => '1:1',
					'4-3'  => '4:3',
					'3-2'  => '3:2',
					'16-9' => '16:9',
					'21-9' => '21:9',
					'3-4'  => '3:4 (dọc)',
				),
				'conditions' => 'show_image === true',
				'group'      => $group,
			),
			'show_category'  => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show category label', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['show_category'],
				'group'   => $group,
			),
			'category_pos'   => array(
				'type'       => 'select',
				'heading'    => __( 'Category label position', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'image',
				'options'    => array(
					'image' => __( 'Over the image', 'ps-boost-elements-for-ux-builder' ),
					'above' => __( 'Above the title', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'show_category === true',
				'group'      => $group,
			),
			'title_tag'      => array(
				'type'    => 'select',
				'heading' => __( 'Post title HTML tag', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['title_tag'],
				'options' => array(
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'div' => 'DIV',
				),
				'group'   => $group,
			),
			'title_clamp'    => array(
				'type'    => 'slider',
				'heading' => __( 'Title line limit (0 = unlimited)', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['title_clamp'],
				'config'  => array(
					'min'  => 0,
					'max'  => 5,
					'step' => 1,
				),
				'group'   => $group,
			),
			'show_date'      => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show published date', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['show_date'],
				'group'   => $group,
			),
			'date_format'    => array(
				'type'       => 'select',
				'heading'    => __( 'Date format', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'default',
				'options'    => array(
					'default' => __( 'WordPress setting', 'ps-boost-elements-for-ux-builder' ),
					'human'   => __( 'Relative (3 hours ago)', 'ps-boost-elements-for-ux-builder' ),
					'short'   => __( 'd/m/Y', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'show_date === true',
				'group'      => $group,
			),
			'show_author'    => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show author', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['show_author'],
				'group'   => $group,
			),
			'show_avatar'    => array(
				'type'       => 'checkbox',
				'heading'    => __( 'Show author avatar', 'ps-boost-elements-for-ux-builder' ),
				'default'    => false,
				'conditions' => 'show_author === true',
				'group'      => $group,
			),
			'show_comments'  => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show comment count', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['show_comments'],
				'group'   => $group,
			),
			'show_views'     => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show view count', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['show_views'],
				'group'   => $group,
			),
			'show_excerpt'   => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show excerpt', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['show_excerpt'],
				'group'   => $group,
			),
			'excerpt_length' => array(
				'type'       => 'slider',
				'heading'    => __( 'Excerpt word count', 'ps-boost-elements-for-ux-builder' ),
				'default'    => $defaults['excerpt_length'],
				'config'     => array(
					'min'  => 5,
					'max'  => 80,
					'step' => 1,
				),
				'conditions' => 'show_excerpt === true',
				'group'      => $group,
			),
			'show_readmore'  => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show "Read more" button', 'ps-boost-elements-for-ux-builder' ),
				'default' => $defaults['show_readmore'],
				'group'   => $group,
			),
			'readmore_text'  => array(
				'type'       => 'textfield',
				'heading'    => __( '"Read more" button text', 'ps-boost-elements-for-ux-builder' ),
				'default'    => __( 'Read more', 'ps-boost-elements-for-ux-builder' ),
				'conditions' => 'show_readmore === true',
				'group'      => $group,
			),
		);
	}

	/**
	 * Bộ field màu sắc / khoảng cách dùng chung.
	 *
	 * @return array
	 */
	public static function style_fields() {
		$group = __( 'Style', 'ps-boost-elements-for-ux-builder' );

		return array(
			'heading_size' => array(
				'type'    => 'slider',
				'heading' => __( 'Main element title size (px, 0 = use layout)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 1,
				),
				'group'   => $group,
			),
			'title_size'   => array(
				'type'    => 'slider',
				'heading' => __( 'General post title size (px, 0 = use layout)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 1,
				),
				'group'   => $group,
			),
			'feature_title_size' => array(
				'type'    => 'slider',
				'heading' => __( 'Featured post title size (px, 0 = use general size)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => 0,
					'max'  => 56,
					'step' => 1,
				),
				'group'   => $group,
			),
			'card_title_size' => array(
				'type'    => 'slider',
				'heading' => __( 'Secondary post / card title size (px, 0 = use general size)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 1,
				),
				'group'   => $group,
			),
			'accent'      => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Accent color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
				'group'   => $group,
			),
			'title_color' => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Post title color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'group'   => $group,
			),
			'meta_color'  => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Meta text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'group'   => $group,
			),
			'card_bg'     => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Post card background', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'group'   => $group,
			),
			'card_radius' => array(
				'type'    => 'slider',
				'heading' => __( 'Card radius (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 8,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 1,
				),
				'group'   => $group,
			),
			'gap'         => array(
				'type'    => 'slider',
				'heading' => __( 'Post spacing (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 24,
				'config'  => array(
					'min'  => 0,
					'max'  => 80,
					'step' => 2,
				),
				'group'   => $group,
			),
		);
	}

	/**
	 * Chuyển field kiểu dáng thành mảng CSS custom property.
	 *
	 * @param array $atts Thuộc tính element.
	 * @return array<string,string>
	 */
	public static function style_vars( $atts ) {
		return array(
			'--ps-post-accent'             => PS_UXB_Helpers::sanitize_color( isset( $atts['accent'] ) ? $atts['accent'] : '', '#446084' ),
			'--ps-post-heading-size'       => self::title_size_var( isset( $atts['heading_size'] ) ? $atts['heading_size'] : 0, 40 ),
			'--ps-post-title-size'         => self::title_size_var( isset( $atts['title_size'] ) ? $atts['title_size'] : 0, 40 ),
			'--ps-post-feature-title-size' => self::title_size_var( isset( $atts['feature_title_size'] ) ? $atts['feature_title_size'] : 0, 56 ),
			'--ps-post-card-title-size'    => self::title_size_var( isset( $atts['card_title_size'] ) ? $atts['card_title_size'] : 0, 40 ),
			'--ps-post-title'              => PS_UXB_Helpers::sanitize_color( isset( $atts['title_color'] ) ? $atts['title_color'] : '', '' ),
			'--ps-post-meta'               => PS_UXB_Helpers::sanitize_color( isset( $atts['meta_color'] ) ? $atts['meta_color'] : '', '' ),
			'--ps-post-bg'                 => PS_UXB_Helpers::sanitize_color( isset( $atts['card_bg'] ) ? $atts['card_bg'] : '', '' ),
			'--ps-post-radius'             => PS_UXB_Helpers::sanitize_int( isset( $atts['card_radius'] ) ? $atts['card_radius'] : 8, 0, 40, 8 ) . 'px',
			'--ps-post-gap'                => PS_UXB_Helpers::sanitize_int( isset( $atts['gap'] ) ? $atts['gap'] : 24, 0, 80, 24 ) . 'px',
		);
	}

	/**
	 * Cỡ tiêu đề tuỳ chọn; giá trị 0 giữ nguyên cỡ theo layout.
	 *
	 * @param mixed $value Giá trị từ UX Builder.
	 * @param int   $max   Giá trị tối đa.
	 * @return string
	 */
	protected static function title_size_var( $value, $max = 40 ) {
		$size = PS_UXB_Helpers::sanitize_int( $value, 0, $max, 0 );

		return $size > 0 ? $size . 'px' : '';
	}

	/**
	 * Tách chuỗi ID / slug thành mảng.
	 *
	 * @param string $value Chuỗi đầu vào.
	 * @return array
	 */
	protected static function parse_terms( $value ) {
		$items = PS_UXB_Helpers::split_list( $value );
		$clean = array();

		foreach ( $items as $item ) {
			$clean[] = is_numeric( $item ) ? (int) $item : sanitize_title( $item );
		}

		return array_values( array_filter( $clean ) );
	}

	/**
	 * Dựng mảng tham số cho WP_Query từ thuộc tính element.
	 *
	 * @param array $atts Thuộc tính đã chuẩn hoá.
	 * @param array $overrides Ghi đè (ví dụ term_id khi lọc bằng AJAX).
	 * @return array
	 */
	public static function build_query_args( $atts, $overrides = array() ) {
		$post_type = PS_UXB_Helpers::one_of(
			isset( $atts['post_type'] ) ? $atts['post_type'] : 'post',
			array_keys( self::get_post_type_choices() ),
			'post'
		);

		$source = PS_UXB_Helpers::one_of(
			isset( $atts['source'] ) ? $atts['source'] : 'latest',
			array( 'latest', 'category', 'tag', 'author', 'ids', 'related', 'popular', 'featured' ),
			'latest'
		);

		$orderby = PS_UXB_Helpers::one_of(
			isset( $atts['orderby'] ) ? $atts['orderby'] : 'date',
			array( 'date', 'modified', 'title', 'comment_count', 'views', 'menu_order', 'rand' ),
			'date'
		);

		$args = array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => PS_UXB_Helpers::sanitize_int( isset( $atts['count'] ) ? $atts['count'] : 6, 1, 30, 6 ),
			'offset'              => PS_UXB_Helpers::sanitize_int( isset( $atts['offset'] ) ? $atts['offset'] : 0, 0, 30, 0 ),
			'order'               => PS_UXB_Helpers::one_of( isset( $atts['order'] ) ? $atts['order'] : 'DESC', array( 'ASC', 'DESC' ), 'DESC' ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);

		if ( 'views' === $orderby || 'popular' === $source ) {
			$args['meta_key'] = PS_UXB_Views::META_KEY; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
		} else {
			$args['orderby'] = $orderby;
		}

		$taxonomy = isset( $atts['taxonomy'] ) ? sanitize_key( $atts['taxonomy'] ) : '';

		switch ( $source ) {
			case 'category':
				$terms = self::parse_terms( isset( $atts['categories'] ) ? $atts['categories'] : '' );

				if ( $terms ) {
					$args['tax_query'] = array( self::tax_clause( $taxonomy ? $taxonomy : 'category', $terms ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				}
				break;

			case 'tag':
				$terms = self::parse_terms( isset( $atts['tags'] ) ? $atts['tags'] : '' );

				if ( $terms ) {
					$args['tax_query'] = array( self::tax_clause( $taxonomy ? $taxonomy : 'post_tag', $terms ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				}
				break;

			case 'author':
				$authors = self::parse_terms( isset( $atts['authors'] ) ? $atts['authors'] : '' );
				$ids     = array();

				foreach ( $authors as $author ) {
					if ( is_int( $author ) ) {
						$ids[] = $author;
						continue;
					}

					$user = get_user_by( 'slug', $author );

					if ( $user ) {
						$ids[] = (int) $user->ID;
					}
				}

				if ( $ids ) {
					$args['author__in'] = $ids;
				}
				break;

			case 'ids':
				$ids = array_map( 'absint', self::parse_terms( isset( $atts['include_ids'] ) ? $atts['include_ids'] : '' ) );
				$ids = array_values( array_filter( $ids ) );

				if ( $ids ) {
					$args['post__in'] = $ids;

					if ( 'date' === $orderby ) {
						$args['orderby'] = 'post__in';
					}
				}
				break;

			case 'related':
				$current = get_queried_object_id();

				if ( $current ) {
					$term_ids = wp_get_post_terms( $current, $taxonomy ? $taxonomy : 'category', array( 'fields' => 'ids' ) );

					if ( $term_ids && ! is_wp_error( $term_ids ) ) {
						$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
							array(
								'taxonomy' => $taxonomy ? $taxonomy : 'category',
								'field'    => 'term_id',
								'terms'    => $term_ids,
							),
						);
					}
				}
				break;

			case 'featured':
				$sticky = get_option( 'sticky_posts' );

				if ( is_array( $sticky ) && $sticky ) {
					$args['post__in'] = $sticky;
				}
				break;
		}

		$period = PS_UXB_Helpers::one_of( isset( $atts['period'] ) ? $atts['period'] : 'any', array( 'any', 'day', 'week', 'month', 'year' ), 'any' );

		if ( 'any' !== $period ) {
			$days = array(
				'day'   => 1,
				'week'  => 7,
				'month' => 30,
				'year'  => 365,
			);

			$args['date_query'] = array(
				array(
					'after' => $days[ $period ] . ' days ago',
				),
			);
		}

		$exclude = array_map( 'absint', self::parse_terms( isset( $atts['exclude_ids'] ) ? $atts['exclude_ids'] : '' ) );

		if ( ! empty( $atts['exclude_current'] ) && PS_UXB_Helpers::to_bool( $atts['exclude_current'] ) ) {
			$current = get_queried_object_id();

			if ( $current ) {
				$exclude[] = (int) $current;
			}
		}

		$exclude = array_values( array_filter( array_unique( $exclude ) ) );

		if ( $exclude && empty( $args['post__in'] ) ) {
			$args['post__not_in'] = $exclude;
		}

		// Ghi đè từ AJAX (ví dụ chuyển tab chuyên mục).
		if ( ! empty( $overrides['term_id'] ) ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => ! empty( $overrides['taxonomy'] ) ? sanitize_key( $overrides['taxonomy'] ) : ( $taxonomy ? $taxonomy : 'category' ),
					'field'    => 'term_id',
					'terms'    => array( (int) $overrides['term_id'] ),
				),
			);
		}

		if ( isset( $overrides['posts_per_page'] ) ) {
			$args['posts_per_page'] = PS_UXB_Helpers::sanitize_int( $overrides['posts_per_page'], 1, 30, $args['posts_per_page'] );
		}

		if ( isset( $overrides['offset'] ) ) {
			$args['offset'] = max( 0, (int) $overrides['offset'] );
		}

		/**
		 * Cho phép sửa tham số truy vấn của element bài viết.
		 *
		 * @param array $args Tham số WP_Query.
		 * @param array $atts Thuộc tính element.
		 */
		return apply_filters( 'ps_uxb_post_query_args', $args, $atts );
	}

	/**
	 * Dựng một mệnh đề tax_query.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @param array  $terms Danh sách ID hoặc slug.
	 * @return array
	 */
	protected static function tax_clause( $taxonomy, $terms ) {
		$numeric = true;

		foreach ( $terms as $term ) {
			if ( ! is_int( $term ) ) {
				$numeric = false;
				break;
			}
		}

		return array(
			'taxonomy' => sanitize_key( $taxonomy ),
			'field'    => $numeric ? 'term_id' : 'slug',
			'terms'    => $terms,
		);
	}

	/**
	 * Chạy truy vấn và trả về danh sách ID bài viết.
	 *
	 * @param array $atts Thuộc tính element.
	 * @param array $overrides Ghi đè.
	 * @return int[]
	 */
	public static function get_post_ids( $atts, $overrides = array() ) {
		$args              = self::build_query_args( $atts, $overrides );
		$args['fields']    = 'ids';
		$query             = new WP_Query( $args );
		$ids               = $query->posts;

		wp_reset_postdata();

		return array_map( 'absint', (array) $ids );
	}

	/**
	 * Chuẩn hoá bộ tuỳ chọn hiển thị thẻ bài viết từ thuộc tính element.
	 *
	 * @param array $atts Thuộc tính.
	 * @param array $overrides Ghi đè cho từng vị trí (ví dụ bài lớn của magazine).
	 * @return array
	 */
	public static function card_options( $atts, $overrides = array() ) {
		$options = array(
			'show_image'     => PS_UXB_Helpers::to_bool( isset( $atts['show_image'] ) ? $atts['show_image'] : true ),
			'image_size'     => PS_UXB_Helpers::one_of( isset( $atts['image_size'] ) ? $atts['image_size'] : 'medium_large', array( 'thumbnail', 'medium', 'medium_large', 'large', 'full' ), 'medium_large' ),
			'ratio'          => PS_UXB_Helpers::one_of( isset( $atts['ratio'] ) ? $atts['ratio'] : '3-2', array( 'auto', '1-1', '4-3', '3-2', '16-9', '21-9', '3-4' ), '3-2' ),
			'show_category'  => PS_UXB_Helpers::to_bool( isset( $atts['show_category'] ) ? $atts['show_category'] : true ),
			'category_pos'   => PS_UXB_Helpers::one_of( isset( $atts['category_pos'] ) ? $atts['category_pos'] : 'image', array( 'image', 'above' ), 'image' ),
			'title_tag'      => PS_UXB_Helpers::one_of( isset( $atts['title_tag'] ) ? $atts['title_tag'] : 'h3', array( 'h2', 'h3', 'h4', 'h5', 'div' ), 'h3' ),
			'title_clamp'    => PS_UXB_Helpers::sanitize_int( isset( $atts['title_clamp'] ) ? $atts['title_clamp'] : 2, 0, 5, 2 ),
			'show_date'      => PS_UXB_Helpers::to_bool( isset( $atts['show_date'] ) ? $atts['show_date'] : true ),
			'date_format'    => PS_UXB_Helpers::one_of( isset( $atts['date_format'] ) ? $atts['date_format'] : 'default', array( 'default', 'human', 'short' ), 'default' ),
			'show_author'    => PS_UXB_Helpers::to_bool( isset( $atts['show_author'] ) ? $atts['show_author'] : false ),
			'show_avatar'    => PS_UXB_Helpers::to_bool( isset( $atts['show_avatar'] ) ? $atts['show_avatar'] : false ),
			'show_comments'  => PS_UXB_Helpers::to_bool( isset( $atts['show_comments'] ) ? $atts['show_comments'] : false ),
			'show_views'     => PS_UXB_Helpers::to_bool( isset( $atts['show_views'] ) ? $atts['show_views'] : false ),
			'show_excerpt'   => PS_UXB_Helpers::to_bool( isset( $atts['show_excerpt'] ) ? $atts['show_excerpt'] : true ),
			'excerpt_length' => PS_UXB_Helpers::sanitize_int( isset( $atts['excerpt_length'] ) ? $atts['excerpt_length'] : 18, 5, 80, 18 ),
			'show_readmore'  => PS_UXB_Helpers::to_bool( isset( $atts['show_readmore'] ) ? $atts['show_readmore'] : false ),
			'readmore_text'  => isset( $atts['readmore_text'] ) ? (string) $atts['readmore_text'] : __( 'Read more', 'ps-boost-elements-for-ux-builder' ),
			'layout'         => 'stack',
			'overlay'        => false,
			'number'         => 0,
		);

		return array_merge( $options, $overrides );
	}

	/**
	 * Ngày đăng đã định dạng.
	 *
	 * @param int    $post_id Bài viết.
	 * @param string $format Kiểu định dạng.
	 * @return string
	 */
	public static function get_date( $post_id, $format ) {
		if ( 'human' === $format ) {
			return sprintf(
				/* translators: %s: khoảng thời gian, ví dụ "3 giờ". */
				__( '%s ago', 'ps-boost-elements-for-ux-builder' ),
				human_time_diff( (int) get_post_time( 'U', true, $post_id ), current_time( 'timestamp', true ) )
			);
		}

		if ( 'short' === $format ) {
			return get_the_date( 'd/m/Y', $post_id );
		}

		return get_the_date( '', $post_id );
	}

	/**
	 * Nhãn chuyên mục đầu tiên của bài viết.
	 *
	 * @param int  $post_id   Bài viết.
	 * @param bool $make_link Có bọc nhãn bằng liên kết hay không.
	 * @return string HTML đã escape.
	 */
	public static function get_primary_term( $post_id, $make_link = true ) {
		$post_type  = get_post_type( $post_id );
		$taxonomies = get_object_taxonomies( $post_type, 'names' );

		/**
		 * Cho phép chỉ định taxonomy dùng làm nhãn.
		 *
		 * @param string[] $taxonomies Danh sách taxonomy.
		 * @param int      $post_id    Bài viết.
		 */
		$taxonomies = apply_filters( 'ps_uxb_badge_taxonomies', $taxonomies, $post_id );

		foreach ( (array) $taxonomies as $taxonomy ) {
			if ( in_array( $taxonomy, array( 'post_format' ), true ) ) {
				continue;
			}

			$terms = get_the_terms( $post_id, $taxonomy );

			if ( $terms && ! is_wp_error( $terms ) ) {
				$term = reset( $terms );
				$term_link = get_term_link( $term );

				if ( ! $make_link || is_wp_error( $term_link ) ) {
					return '<span class="ps-uxb-post__badge">' . esc_html( $term->name ) . '</span>';
				}

				return '<a class="ps-uxb-post__badge" href="' . esc_url( $term_link ) . '">' . esc_html( $term->name ) . '</a>';
			}
		}

		return '';
	}

	/**
	 * Đoạn trích rút gọn.
	 *
	 * @param int $post_id Bài viết.
	 * @param int $words Số từ.
	 * @return string
	 */
	public static function get_excerpt( $post_id, $words ) {
		$post = get_post( $post_id );

		if ( ! $post ) {
			return '';
		}

		$text = $post->post_excerpt;

		if ( '' === trim( (string) $text ) ) {
			$text = strip_shortcodes( $post->post_content );
		}

		$text = wp_strip_all_tags( (string) $text );

		return wp_trim_words( $text, max( 5, (int) $words ), '…' );
	}

	/**
	 * Render một thẻ bài viết.
	 *
	 * @param int   $post_id Bài viết.
	 * @param array $options Tuỳ chọn từ card_options().
	 * @return string
	 */
	public static function render_card( $post_id, $options ) {
		$post_id = (int) $post_id;

		if ( ! $post_id ) {
			return '';
		}

		$permalink = get_permalink( $post_id );
		$title     = get_the_title( $post_id );
		$badge     = $options['show_category'] ? self::get_primary_term( $post_id ) : '';
		$image_badge = $options['show_category'] ? self::get_primary_term( $post_id, false ) : '';

		$classes = array(
			'ps-uxb-post',
			'ps-uxb-post--' . sanitize_html_class( $options['layout'] ),
		);

		if ( ! empty( $options['overlay'] ) ) {
			$classes[] = 'ps-uxb-post--overlay';
		}

		if ( empty( $options['show_image'] ) || ! has_post_thumbnail( $post_id ) ) {
			$classes[] = 'ps-uxb-post--no-image';
		}

		$style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-post-clamp' => $options['title_clamp'] > 0 ? (string) $options['title_clamp'] : '',
			)
		);

		$html = '<article class="' . esc_attr( PS_UXB_Helpers::class_names( $classes ) ) . '"' . $style . '>';

		if ( ! empty( $options['number'] ) ) {
			$html .= '<span class="ps-uxb-post__number">' . esc_html( (string) $options['number'] ) . '</span>';
		}

		if ( $options['show_image'] && has_post_thumbnail( $post_id ) ) {
			$ratio_class = 'auto' === $options['ratio'] ? '' : ' ps-uxb-post__thumb--' . sanitize_html_class( $options['ratio'] );

			$html .= '<a class="ps-uxb-post__thumb' . esc_attr( $ratio_class ) . '" href="' . esc_url( $permalink ) . '" tabindex="-1" aria-hidden="true">';
			$html .= get_the_post_thumbnail(
				$post_id,
				$options['image_size'],
				array(
					'class'   => 'ps-uxb-post__image',
					'alt'     => $title,
					'loading' => 'lazy',
				)
			);

			if ( $image_badge && 'image' === $options['category_pos'] ) {
				// Không lồng anchor chuyên mục vào anchor ảnh: HTML5 sẽ tự đóng thẻ
				// ảnh sớm, làm nhãn rơi ra ngoài card và phá vỡ layout flex/grid.
				$html .= '<span class="ps-uxb-post__badge-wrap">' . $image_badge . '</span>';
			}

			$html .= '</a>';
		}

		$html .= '<div class="ps-uxb-post__body">';

		if ( $badge && ( 'above' === $options['category_pos'] || ! $options['show_image'] || ! has_post_thumbnail( $post_id ) ) ) {
			$html .= '<div class="ps-uxb-post__cats">' . $badge . '</div>';
		}

		$html .= sprintf(
			'<%1$s class="ps-uxb-post__title"><a href="%2$s">%3$s</a></%1$s>',
			tag_escape( $options['title_tag'] ),
			esc_url( $permalink ),
			esc_html( $title )
		);

		$meta = self::render_meta( $post_id, $options );

		if ( $meta ) {
			$html .= '<div class="ps-uxb-post__meta">' . $meta . '</div>';
		}

		if ( $options['show_excerpt'] ) {
			$excerpt = self::get_excerpt( $post_id, $options['excerpt_length'] );

			if ( '' !== $excerpt ) {
				$html .= '<p class="ps-uxb-post__excerpt">' . esc_html( $excerpt ) . '</p>';
			}
		}

		if ( $options['show_readmore'] && '' !== trim( (string) $options['readmore_text'] ) ) {
			$html .= '<a class="ps-uxb-post__more" href="' . esc_url( $permalink ) . '">' . esc_html( $options['readmore_text'] ) . '</a>';
		}

		$html .= '</div></article>';

		/**
		 * Lọc HTML của một thẻ bài viết.
		 *
		 * @param string $html    HTML.
		 * @param int    $post_id Bài viết.
		 * @param array  $options Tuỳ chọn.
		 */
		return apply_filters( 'ps_uxb_post_card', $html, $post_id, $options );
	}

	/**
	 * Render phần meta của thẻ bài viết.
	 *
	 * @param int   $post_id Bài viết.
	 * @param array $options Tuỳ chọn.
	 * @return string
	 */
	protected static function render_meta( $post_id, $options ) {
		$parts = array();

		if ( ! empty( $options['show_author'] ) ) {
			$author_id = (int) get_post_field( 'post_author', $post_id );
			$name      = get_the_author_meta( 'display_name', $author_id );
			$avatar    = ! empty( $options['show_avatar'] ) ? get_avatar( $author_id, 32, '', $name, array( 'class' => 'ps-uxb-post__avatar' ) ) : '';

			$parts[] = '<span class="ps-uxb-post__author">' . $avatar . '<a href="' . esc_url( get_author_posts_url( $author_id ) ) . '">' . esc_html( $name ) . '</a></span>';
		}

		if ( ! empty( $options['show_date'] ) ) {
			$parts[] = '<time class="ps-uxb-post__date" datetime="' . esc_attr( get_the_date( 'c', $post_id ) ) . '">' . esc_html( self::get_date( $post_id, $options['date_format'] ) ) . '</time>';
		}

		if ( ! empty( $options['show_comments'] ) ) {
			$count = (int) get_comments_number( $post_id );

			$parts[] = '<span class="ps-uxb-post__comments">' . esc_html( sprintf( /* translators: %d: comment count. */ _n( '%d comment', '%d comments', $count, 'ps-boost-elements-for-ux-builder' ), $count ) ) . '</span>';
		}

		if ( ! empty( $options['show_views'] ) ) {
			$views = PS_UXB_Views::get( $post_id );

			$parts[] = '<span class="ps-uxb-post__views">' . esc_html( sprintf( /* translators: %s: số lượt xem. */ __( '%s views', 'ps-boost-elements-for-ux-builder' ), number_format_i18n( $views ) ) ) . '</span>';
		}

		return implode( '', $parts );
	}

	/**
	 * Render thông báo khi không có bài nào.
	 *
	 * @param array $atts Thuộc tính element.
	 * @return string
	 */
	public static function render_empty( $atts ) {
		$text = isset( $atts['no_results'] ) ? trim( (string) $atts['no_results'] ) : '';

		if ( '' === $text ) {
			return '';
		}

		return '<p class="ps-uxb-post-empty">' . esc_html( $text ) . '</p>';
	}
}
