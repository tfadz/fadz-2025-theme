var tfadzFunctions = (function ($) {

  var init = function () {
    facets();
    rellax();
    $(document).on('facetwp-loaded', function () {
      facets(); // Re-run when facets update
    });
  };

  var facets = function () {
    setTimeout(function () {
      $(".fwpl-result").each(function () {
        var $title = $(this).find(".post-title");
        var $imageLink = $(this).find(".post-image a");

        if ($title.length && $imageLink.length) {
          $title.prependTo($imageLink);
        }
      });
    }, 1000);
  },

    rellax = function () {
      {
        var rellax = new Rellax('.rellax', {
          speed: -2,
          center: true,
          wrapper: null,
          round: true,
          vertical: true,
          horizontal: false
        });
      }
    }

  return {
    init: init
  };

})(jQuery);

jQuery(document).ready(tfadzFunctions.init);
