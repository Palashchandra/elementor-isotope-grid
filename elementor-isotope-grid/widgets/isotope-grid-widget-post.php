<?php
if (!defined('ABSPATH')) exit;

class Elementor_Isotope_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'isotope_grid';
    }

    public function get_title() {
        return __('Isotope Post Grid', 'elem-isotope-grid');
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function register_controls() {
        
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'elem-isotope-grid'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Post Type Selection
        $post_types = get_post_types(['public' => true], 'objects');
        $post_type_options = [];
        foreach ($post_types as $post_type) {
            if ($post_type->name !== 'attachment') {
                $post_type_options[$post_type->name] = $post_type->label;
            }
        }

        $this->add_control(
            'post_type',
            [
                'label' => __('Post Type', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $post_type_options,
                'default' => 'post',
            ]
        );

        // Dynamic taxonomy selection for Posts
        $this->add_control(
            'post_categories',
            [
                'label' => __('Select Categories', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'options' => $this->get_terms_by_taxonomy('category'),
                'multiple' => true,
                'label_block' => true,
                'description' => __('Leave empty to show all', 'elem-isotope-grid'),
                'condition' => [
                    'post_type' => 'post',
                ],
            ]
        );

        // Dynamic taxonomy selection for Products (WooCommerce)
        if (class_exists('WooCommerce')) {
            $this->add_control(
                'product_categories',
                [
                    'label' => __('Select Product Categories', 'elem-isotope-grid'),
                    'type' => \Elementor\Controls_Manager::SELECT2,
                    'options' => $this->get_terms_by_taxonomy('product_cat'),
                    'multiple' => true,
                    'label_block' => true,
                    'description' => __('Leave empty to show all', 'elem-isotope-grid'),
                    'condition' => [
                        'post_type' => 'product',
                    ],
                ]
            );
        }

        // Dynamic taxonomy selection for Pages (you can add custom taxonomies)
        $this->add_control(
            'page_categories',
            [
                'label' => __('Select Page Categories', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'options' => [], // Pages typically don't have categories
                'multiple' => true,
                'label_block' => true,
                'description' => __('Pages do not have default categories', 'elem-isotope-grid'),
                'condition' => [
                    'post_type' => 'page',
                ],
            ]
        );

        // For custom post types - show their taxonomies dynamically
        foreach ($post_types as $post_type) {
            if (!in_array($post_type->name, ['post', 'page', 'product', 'attachment'])) {
                $taxonomies = get_object_taxonomies($post_type->name, 'objects');
                foreach ($taxonomies as $taxonomy) {
                    if ($taxonomy->public && $taxonomy->show_ui) {
                        $this->add_control(
                            $post_type->name . '_' . $taxonomy->name,
                            [
                                'label' => sprintf(__('Select %s', 'elem-isotope-grid'), $taxonomy->label),
                                'type' => \Elementor\Controls_Manager::SELECT2,
                                'options' => $this->get_terms_by_taxonomy($taxonomy->name),
                                'multiple' => true,
                                'label_block' => true,
                                'description' => __('Leave empty to show all', 'elem-isotope-grid'),
                                'condition' => [
                                    'post_type' => $post_type->name,
                                ],
                            ]
                        );
                    }
                }
            }
        }

        // Number of posts
        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Posts Per Page', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 9,
                'min' => -1,
                'max' => 100,
            ]
        );

        // Order By
        $this->add_control(
            'orderby',
            [
                'label' => __('Order By', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'date' => __('Date', 'elem-isotope-grid'),
                    'title' => __('Title', 'elem-isotope-grid'),
                    'rand' => __('Random', 'elem-isotope-grid'),
                    'menu_order' => __('Menu Order', 'elem-isotope-grid'),
                ],
                'default' => 'date',
            ]
        );

        // Order
        $this->add_control(
            'order',
            [
                'label' => __('Order', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'DESC' => __('Descending', 'elem-isotope-grid'),
                    'ASC' => __('Ascending', 'elem-isotope-grid'),
                ],
                'default' => 'DESC',
            ]
        );

        // Columns
        $this->add_control(
            'columns',
            [
                'label' => __('Columns', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '2' => __('2 Columns', 'elem-isotope-grid'),
                    '3' => __('3 Columns', 'elem-isotope-grid'),
                    '4' => __('4 Columns', 'elem-isotope-grid'),
                ],
                'default' => '3',
            ]
        );

        // Show Filter
        $this->add_control(
            'show_filter',
            [
                'label' => __('Show Filter', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'elem-isotope-grid'),
                'label_off' => __('Hide', 'elem-isotope-grid'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Show Featured Image
        $this->add_control(
            'show_image',
            [
                'label' => __('Show Featured Image', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'elem-isotope-grid'),
                'label_off' => __('Hide', 'elem-isotope-grid'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Show Title
        $this->add_control(
            'show_title',
            [
                'label' => __('Show Title', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'elem-isotope-grid'),
                'label_off' => __('Hide', 'elem-isotope-grid'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Show Excerpt
        $this->add_control(
            'show_excerpt',
            [
                'label' => __('Show Excerpt', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'elem-isotope-grid'),
                'label_off' => __('Hide', 'elem-isotope-grid'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Show Category Info
        $this->add_control(
            'show_category_info',
            [
                'label' => __('Show Category Title & Description', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'elem-isotope-grid'),
                'label_off' => __('Hide', 'elem-isotope-grid'),
                'return_value' => 'yes',
                'default' => 'no',
                'description' => __('Display selected categories with their descriptions', 'elem-isotope-grid'),
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'elem-isotope-grid'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'filter_alignment',
            [
                'label' => __('Filter Alignment', 'elem-isotope-grid'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'elem-isotope-grid'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'elem-isotope-grid'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'elem-isotope-grid'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .isotope-filter' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function get_terms_by_taxonomy($taxonomy) {
        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC'
        ]);
        
        $options = [];
        if (!is_wp_error($terms) && !empty($terms)) {
            foreach ($terms as $term) {
                $options[$term->term_id] = $term->name;
            }
        }
        return $options;
    }

    protected function get_selected_taxonomy($post_type) {
        // Map post types to their default taxonomies
        $taxonomy_map = [
            'post' => 'category',
            'product' => 'product_cat',
            'page' => '',
        ];

        if (isset($taxonomy_map[$post_type])) {
            return $taxonomy_map[$post_type];
        }

        // For custom post types, get the first public taxonomy
        $taxonomies = get_object_taxonomies($post_type, 'objects');
        foreach ($taxonomies as $taxonomy) {
            if ($taxonomy->public && $taxonomy->show_ui) {
                return $taxonomy->name;
            }
        }

        return '';
    }

    protected function get_selected_terms($settings, $post_type) {
        $taxonomy = $this->get_selected_taxonomy($post_type);
        
        if (empty($taxonomy)) {
            return [];
        }

        // Check for specific taxonomy field
        if ($post_type === 'post' && !empty($settings['post_categories'])) {
            return $settings['post_categories'];
        }

        if ($post_type === 'product' && !empty($settings['product_categories'])) {
            return $settings['product_categories'];
        }

        // Check for custom post type taxonomies
        $field_name = $post_type . '_' . $taxonomy;
        if (!empty($settings[$field_name])) {
            return $settings[$field_name];
        }

        return [];
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $post_type = $settings['post_type'];
        $taxonomy = $this->get_selected_taxonomy($post_type);
        $selected_terms = $this->get_selected_terms($settings, $post_type);
        
        // Build query arguments
        $args = [
            'post_type' => $post_type,
            'posts_per_page' => $settings['posts_per_page'],
            'post_status' => 'publish',
            'ignore_sticky_posts' => 1,
            'orderby' => $settings['orderby'],
            'order' => $settings['order'],
        ];

        // Add taxonomy filter if terms are selected
        if (!empty($taxonomy) && !empty($selected_terms) && is_array($selected_terms)) {
            $args['tax_query'] = [
                [
                    'taxonomy' => $taxonomy,
                    'field' => 'term_id',
                    'terms' => $selected_terms,
                    'operator' => 'IN'
                ]
            ];
        }

        $query = new WP_Query($args);
        $unique_id = 'isotope-' . uniqid();
        
        // Get terms for filter
        $filter_terms = [];
        if (!empty($taxonomy)) {
            if (!empty($selected_terms) && is_array($selected_terms)) {
                foreach ($selected_terms as $term_id) {
                    $term = get_term($term_id, $taxonomy);
                    if ($term && !is_wp_error($term)) {
                        $filter_terms[] = $term;
                    }
                }
            } else {
                // If no terms selected, get all terms from the taxonomy
                $filter_terms = get_terms([
                    'taxonomy' => $taxonomy,
                    'hide_empty' => true
                ]);
            }
        }
        ?>

        <div class="isotope-grid-wrapper">
            <?php if ($settings['show_filter'] === 'yes' && !empty($filter_terms)): ?>
                <div class="isotope-filter">
                    <button class="filter-btn active" data-filter="*">
                        <?php echo __('All', 'elem-isotope-grid'); ?>
                    </button>
                    <?php
                    foreach ($filter_terms as $term) {
                        if (is_object($term)) {
                            echo '<button class="filter-btn" data-filter=".term-' . esc_attr($term->slug) . '">' . esc_html($term->name) . '</button>';
                        }
                    }
                    ?>
                </div>
            <?php endif; ?>

            <div class="isotope-grid columns-<?php echo esc_attr($settings['columns']); ?>" id="<?php echo esc_attr($unique_id); ?>">
                <?php
                if ($query->have_posts()) {
                    while ($query->have_posts()) {
                        $query->the_post();
                        
                        // Get post terms from the active taxonomy
                        $term_classes = '';
                        if (!empty($taxonomy)) {
                            $post_terms = get_the_terms(get_the_ID(), $taxonomy);
                            if (!empty($post_terms) && !is_wp_error($post_terms)) {
                                foreach ($post_terms as $term) {
                                    $term_classes .= ' term-' . esc_attr($term->slug);
                                }
                            }
                        }
                        ?>
                        <div class="grid-item<?php echo $term_classes; ?>" data-terms="<?php echo esc_attr(trim($term_classes)); ?>">
                            <div class="grid-item-inner">
                                <?php if ($settings['show_image'] === 'yes' && has_post_thumbnail()): ?>
                                    <div class="grid-item-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium_large'); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    }
                    wp_reset_postdata();
                } else {
                    echo '<p class="no-posts-found">' . __('No posts found.', 'elem-isotope-grid') . '</p>';
                }
                ?>
            </div>
        </div>
        <?php
    }
}