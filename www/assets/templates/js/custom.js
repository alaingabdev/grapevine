

$(document).on('ready', function () {
  // initialization of carousel
    $.HSCore.components.HSCarousel.init('.js-carousel');
    // initialization of tabs
    $.HSCore.components.HSTabs.init('[role="tablist"]');

    // initialization of go to
    $.HSCore.components.HSGoTo.init('.js-go-to');

  });
