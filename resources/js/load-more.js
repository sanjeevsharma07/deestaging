(function ($) {
    // inifinity scroll
    //
    if (omsloadmore.type == 'infinite_scroll' || omsloadmore.type == 'load_more') {
        if (omsloadmore.type == 'load_more') {
            $('.post-listing-nav').append('<span class="load-more"> Click to Load More </span>');
        }
        var button = $('.post-listing-nav');
        var page = 2;
        var loading = false;
        var scrollHandling = {
            allow: true,
            reallow: function () {
                scrollHandling.allow = true;
            },
            delay: 400 //(milliseconds) adjust to the highest acceptable value
        };

        if (omsloadmore.type == 'infinite_scroll') {
            $(window).scroll(function () {
                if (!loading && scrollHandling.allow) {
                    scrollHandling.allow = false;
                    setTimeout(scrollHandling.reallow, scrollHandling.delay);
                    var offset = $(button).offset().top - $(window).scrollTop();
                    if (2000 > offset) {
                        // Loading
                        $('.post-listing-nav').append('<span class="loading"> Loading <img src="/wp-content/themes/orbit-media/images/ellipsis.gif"></span>');
                        makeOMSAjaxCall(omsloadmore, false);
                    }
                }
            });
        } else if (omsloadmore.type == 'load_more') {
            // Load more
            if (!$('.post-listing-nav .load-more')) {
                $('.post-listing-nav').append('<span class="load-more"> Click to Load More </span>');
            }


            $('.post-listing-nav .load-more').on('click', function () {
                makeOMSAjaxCall(omsloadmore, true);
                $(this).parent().append('<span class="loading"> Loading <img src="/wp-content/themes/orbit-media/images/ellipsis.gif"></span>');
                $(this).remove();
            });

        }

        function makeOMSAjaxCall(omsloadmore, needs_nav) {
            loading = true;
            var data = {
                action: 'orbitmedia_ajax_load_more',
                nonce: omsloadmore.nonce,
                page: page,
                query: omsloadmore.query,
                needs_nav: needs_nav,
            };

            $.post(omsloadmore.url, data, function (res) {
                if (res.success) {
                    $('.post-listing-nav').remove();
                    $('.mainContent').append(res.data);
                    page = page + 1;
                    loading = false;
                    if (res.last_call == true) {
                        if (omsloadmore.type == 'infinite_scroll') {
                            $(window).unbind('scroll');
                        }
                        $('.post-listing-nav').remove();
                        return;
                    }
                    if (data.needs_nav == true && res.last_call != true) {
                        $('.post-listing-nav .load-more').on('click', function () {
                            makeOMSAjaxCall(omsloadmore, data.needs_nav);
                            $(this).parent().append('<span class="loading"> Loading <img src="/wp-content/themes/orbit-media/images/ellipsis.gif"></span>');
                            $(this).remove();
                        });
                    }

                } else {
                    console.log(res);
                }
            }).fail(function (xhr, textStatus, e) {
                console.log(xhr.responseText);
            });
        }
    }

})(jQuery);



