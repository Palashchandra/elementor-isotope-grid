<?php
if (!defined('ABSPATH')) exit;

class Elementor_Isotope_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'isotope_grid';
    }

    public function get_title() {
        return __('Isotope Post Grid', 'elem-isotopegrid');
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
                'label' => __('Content', 'elem-isotopegrid'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Repeater for multiple galleries (each repeater item acts like a category)
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'group_title',
            [
                'label' => __('Group Title', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Gallery Group', 'elem-isotopegrid'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'group_gallery',
            [
                'label' => __('Gallery', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::GALLERY,
            ]
        );

        $repeater->add_control(
            'group_name',
            [
                'label' => __('Group Name', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 3,
                'placeholder' => __('Short title shown when this category is active', 'elem-isotopegrid'),
            ]
        );
        $repeater->add_control(
            'group_description',
            [
                'label' => __('Group Description', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 3,
                'placeholder' => __('Short description shown when this category is active', 'elem-isotopegrid'),
            ]
        );

        $this->add_control(
            'groups',
            [
                'label' => __('Gallery Groups', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [],
                'title_field' => '{{{ group_title }}}',
            ]
        );

        // Number of columns
        $this->add_control(
            'columns',
            [
                'label' => __('Columns', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '2' => __('2 Columns', 'elem-isotopegrid'),
                    '3' => __('3 Columns', 'elem-isotopegrid'),
                    '4' => __('4 Columns', 'elem-isotopegrid'),
                ],
                'default' => '3',
            ]
        );

        // Show Filter
        $this->add_control(
            'show_filter',
            [
                'label' => __('Show Filter', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'elem-isotopegrid'),
                'label_off' => __('Hide', 'elem-isotopegrid'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Show Featured Image (applies to gallery images)
        $this->add_control(
            'show_image',
            [
                'label' => __('Show Image', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'elem-isotopegrid'),
                'label_off' => __('Hide', 'elem-isotopegrid'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'elem-isotopegrid'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'filter_alignment',
            [
                'label' => __('Filter Alignment', 'elem-isotopegrid'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'elem-isotopegrid'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'elem-isotopegrid'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'elem-isotopegrid'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .grid-isotope-filter' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $groups = !empty($settings['groups']) ? $settings['groups'] : [];
        $unique_id = 'isotope-' . uniqid();

        // Build filter groups (use sanitized slug from group_title)
        $filter_groups = [];
        foreach ($groups as $index => $group) {
            $title = !empty($group['group_title']) ? $group['group_title'] : sprintf(__('Group %d', 'elem-isotopegrid'), $index + 1);
            $slug = sanitize_title($title);
            $description = !empty($group['group_description']) ? $group['group_description'] : '';
            $name = !empty($group['group_name']) ? $group['group_name'] : '';
            $filter_groups[] = [
                'title' => $title,
                'slug' => $slug,
                'gallery' => !empty($group['group_gallery']) ? $group['group_gallery'] : [],
                'description' => $description,
                'name' => $name
            ];
        }
        ?>

        <div class="isotopegrid-wrapper">
            <?php if ($settings['show_filter'] === 'yes' && !empty($filter_groups)): ?>
                <div class="grid-isotope-filter">
                    <button class="filter-btn active" data-filter="*">
                        <?php echo __('All', 'elem-isotopegrid'); ?>
                    </button>
                    <?php foreach ($filter_groups as $group): ?>
                        <button class="filter-btn" data-filter=".group-<?php echo esc_attr($group['slug']); ?>">
                            <?php echo esc_html($group['title']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Group title/description area (one per group, toggled on filter click) -->
            <div class="group-meta-container" id="<?php echo esc_attr($unique_id); ?>-meta">
                <?php foreach ($filter_groups as $group): ?>
                    <div class="group-meta" data-group="<?php echo esc_attr($group['slug']); ?>" style="display:none;">
                        <?php if ($group['name'] !== ''): ?>
                            <h3 class="group-meta-name"><?php echo esc_html($group['name']); ?></h3>
                        <?php endif; ?>
                        <?php if ($group['description'] !== ''): ?>
                            <div class="group-meta-desc"><?php echo esc_html($group['description']); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="isotopegrid columns-<?php echo esc_attr($settings['columns']); ?>" id="<?php echo esc_attr($unique_id); ?>">
                <?php
                $has_items = false;
                foreach ($filter_groups as $group) {
                    if (!empty($group['gallery']) && is_array($group['gallery'])) {
                        foreach ($group['gallery'] as $item) {
                            // Normalize attachment ID or fallback to URL
                            $img_id = 0;
                            $img_html = '';

                            if (is_array($item)) {
                                // Elementor may return arrays with 'id' or 'url'
                                if (!empty($item['id'])) {
                                    $img_id = intval($item['id']);
                                } elseif (!empty($item['url'])) {
                                    $img_html = '<img src="' . esc_url($item['url']) . '" alt="" />';
                                }
                            } elseif (is_numeric($item) || (is_string($item) && ctype_digit($item))) {
                                $img_id = intval($item);
                            } elseif (is_string($item) && strpos($item, 'http') === 0) {
                                // sometimes a URL string is passed
                                $img_html = '<img src="' . esc_url($item) . '" alt="" />';
                            }

                            if ($img_id && $settings['show_image'] === 'yes') {
                                $img_html = wp_get_attachment_image($img_id, 'medium_large');
                            }

                            // Only output if we have something to show
                            if ($img_html !== '') {
                                $has_items = true;
                                ?>
                                <div class="grid-item group-<?php echo esc_attr($group['slug']); ?>" data-terms="group-<?php echo esc_attr($group['slug']); ?>">
                                    <div class="grid-item-inner">
                                        <?php echo $img_html; ?>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                    }
                }

                if (!$has_items) {
                    echo '<p class="no-posts-found">' . __('No images found in galleries.', 'elem-isotopegrid') . '</p>';
                }
                ?>
            </div>
        </div>

        <script>
        (function($){
            var $wrapper = $('#<?php echo esc_js($unique_id); ?>').closest('.isotopegrid-wrapper');
            function showMeta(slug){
                $wrapper.find('.group-meta').hide();
                if(slug){
                    $wrapper.find('.group-meta[data-group="'+slug+'"]').show();
                }
            }
            // initial state based on active button
            var $activeBtn = $wrapper.find('.grid-isotope-filter .filter-btn.active');
            var activeFilter = $activeBtn.length ? $activeBtn.data('filter') : '*';
            if(activeFilter && activeFilter !== '*'){
                var initSlug = String(activeFilter).replace('.group-','').replace('.','');
                showMeta(initSlug);
            } else {
                showMeta(null);
            }
            // click handler
            $wrapper.on('click', '.grid-isotope-filter .filter-btn', function(){
                var filter = $(this).data('filter');
                if(filter && filter !== '*'){
                    var slug = String(filter).replace('.group-','').replace('.','');
                    showMeta(slug);
                } else {
                    showMeta(null);
                }
            });
        })(jQuery);
        </script>
        <?php
    }
}