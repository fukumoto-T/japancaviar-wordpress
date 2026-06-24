(function($) {

  'use strict';

  var $filters = $('.filter [data-filter]'),
    $lineupItem = $('.lineup_item [data-category]');

  $filters.on('click', function(e) {
    e.preventDefault();
    var $this = $(this);

    $filters.removeClass('active');
    $this.addClass('active');

    var $filterCategory = $this.attr('data-filter');

    if ($filterCategory == 'all') {
      $lineupItem.removeClass('is-animated')
        .fadeOut().promise().done(function() {
          $lineupItem.addClass('is-animated').fadeIn();
        });
    } else {
      $lineupItem.removeClass('is-animated')
        .fadeOut().promise().done(function() {
          $lineupItem.filter('[data-category = "' + $filterCategory + '"]')
            .addClass('is-animated').fadeIn();
        });
    }

  });

})(jQuery);