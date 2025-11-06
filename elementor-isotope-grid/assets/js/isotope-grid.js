(function($) {
    'use strict';

    var IsotopeGrid = {
        init: function() {
            this.initIsotope();
            this.initFilters();
        },

        initIsotope: function() {
            $('.isotopegrid').each(function() {
                var $grid = $(this);
                
                // Initialize Isotope
                $grid.isotope({
                    itemSelector: '.grid-item',
                    layoutMode: 'fitRows',
                    percentPosition: true,
                    fitRows: {
                        gutter: 0
                    }
                });

                // Layout after images load
                $grid.imagesLoaded().progress(function() {
                    $grid.isotope('layout');
                });
            });
        },

        initFilters: function() {
            $('.grid-isotope-filter').on('click', '.filter-btn', function() {
                var $this = $(this);
                var filterValue = $this.attr('data-filter');
                var $grid = $this.closest('.isotopegrid-wrapper').find('.isotopegrid');

                // Filter items
                $grid.isotope({ filter: filterValue });

                // Update active class
                $this.siblings().removeClass('active');
                $this.addClass('active');
            });
        }
    };

    // Initialize when document is ready
    $(document).ready(function() {
        IsotopeGrid.init();
    });

    // Re-initialize on Elementor preview mode
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/widget', function($scope) {
            if ($scope.find('.isotopegrid').length) {
                IsotopeGrid.init();
            }
        });
    });

})(jQuery);