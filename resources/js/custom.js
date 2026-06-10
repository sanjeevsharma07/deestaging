( function ( $ ) {

    /**
     * Initializes the nova loader for whole site.
     */
    function initNovaLoader() {
        $( 'body' ).novaLoader( {
            mode: 'basic', // THE MODE (basic,button,scroll)
            buffer: 300, // LOADS MEDIA THIS MANY PIXELS BEFORE YOU SCROLL TO IT
            fadeIn: 300 // FADE ANIMATION SPEED
        } );
    }


    $( document.body ).on( 'updated_cart_totals', function () {
        console.log( 'updated cart totals' );
    } );



    // Product Detail Open/Close Toggles.
    $( document ).on( 'click', 'h3.section-title', function () {
        $( this ).toggleClass( 'closed' ).next( 'div' ).slideToggle();
    } );

    if ( $( 'h3.section-title' ).length > 0 ) {
        window.addEventListener( 'load', function ( event ) {
            $( '.summary' ).find( 'h3.section-title' ).each( function () {
                $( this ).toggleClass( 'closed' ).next( 'div' ).slideToggle();
            } );
        } );
    }

    // MOre bulk items scroll to link
    $( 'a.scroll' ).click( function ( e ) {
        e.preventDefault();
        if ( $( '#bulk-pricing h3' ).hasClass( 'closed' ) ) {
            $( '#bulk-pricing h3' ).toggleClass( 'closed' ).next( 'div' ).slideToggle();
        }

        $( 'html, body' ).animate( {
            scrollTop: ( $( '#bulk-pricing' ).offset().top + -75 )
        }, 1000 );
    } );


    var initLoad = true,
        select_elem = $('select');

    var $interior_content = $( '.interior-content' );

    // On facetwp refresh
    $( document ).on( 'facetwp-refresh', function () {

        // RESET BUTTON HIDE
        if ( FWP.build_query_string() !== '' ) {
            $( '.filter.reset' ).addClass( 'filtered' );
        } else {
            $( '.filter.reset' ).removeClass( 'filtered' );
        }

        if ( initLoad === true ) {
            initLoad = false;
        } else {
            if ( $interior_content.length > 0 ) {
                $( 'html, body' ).scrollTop( $interior_content.offset().top - 30 );
            }
        }
    } );

    // on facetwp loaded
    $( document ).on( 'facetwp-loaded', function () {
        $('.facetwp-dropdown').selectWoo({
            minimumResultsForSearch: -1,
            theme: 'bootstrap4'
        });

        var result_count = FWP.settings.pager.total_rows,
            facetwp_template = $('.posts-container.facetwp-template');

        if ( result_count === 0 ) {
            facetwp_template.addClass('no-results');
        } else {
            facetwp_template.removeClass('no-results');
        }

    } );


    $( document ).on('nfFormReady', function(){
        $('select.nf-element').selectWoo({
            minimumResultsForSearch: -1,
            theme: 'bootstrap4'
        });
    });


    $(window).on('load', function() {
        select_elem.selectWoo({
            minimumResultsForSearch: -1,
            theme: 'bootstrap4'
        });
    });

    $( document ).ready( function () {


        select_elem.selectWoo({
            minimumResultsForSearch: -1,
            theme: 'bootstrap4'
        });


        // Grabs the values from the header.php for the sitewide message at the top.
        if ( $( '.pum-overlay .pum-container' ).length > 0 ) {

            setTimeout( function () {

                if ( $( '.pum-overlay .pum-container' ).outerHeight() < 200 ) {
                    $( 'body' ).css( 'padding-top', $( '.pum-overlay .pum-container' ).outerHeight() );
                } else {
                    $( 'body' ).css( 'padding-top', 120 );
                }
            }, 1000 );
        }

        // When the sitewide mesage banner closes, remove the padding top on the body
        $( document ).on( 'click', '.popmake-close', function () {
            $( 'body' ).css( 'padding-top', 0 );
        } );


        // Toggling the search overlay
        // $( '.search.button' ).click( function () {
        //     $( 'body, html' ).css( 'overflow', 'hidden' );
        //     $( "#searchform-mobile" ).show();
        //     $( "#searchform-mobile input[type='text']" ).focus();
        // } );


        // $( document ).on( 'click', '.close-search, .search-overlay', function () {
        //     $( 'body, html' ).css( 'overflow', 'auto' );
        //     $( "#searchform-mobile" ).hide();
        // } );

        initNovaLoader();

        // Put cursor in search form on open.
        function input_focus() {
            $( '#searchform-desktop #s' ).focus();
        }

        $( '#primary-navigation-menu .search' ).on( 'click', function () {
            setTimeout( input_focus, 300 );
        } );

        // Toggle
        $( '#mobile-close-wrapper' ).on( 'click', function () {
            $( '.navbar-toggle' ).toggleClass( 'collapsed' );
        } );


        // Mobile Toggle Class
        $( '.navbar-toggler' ).on( 'click', function ( e ) {
            e.preventDefault();

            if ( $( this ).hasClass( 'open' ) ) {
                $( this ).addClass( 'closing' );
            } else {
                $( this ).removeClass( 'closing' );
            }
            $( this ).toggleClass( 'open' );
        });

        $( '.navbar-toggle-close').on('click', function(){
            var $toggler = $( '.navbar-toggler.collapse-to-ex');
            $toggler.trigger('click');
        });


        // Carets
        $( '[data-toggle="dropdown"]' ).on( "click", function ( e ) {
            e.stopPropagation();
            $( this ).parent().toggleClass( 'open' );
        } );

        // Disable auto-closing of dropdowns (1 of 2).
        jQuery( document ).data( 'bs-nav-closable', false );

        // Disable auto-closing of dropdowns (2 of 2).
        jQuery( document ).on( {
            "shown.bs.dropdown": function () {
                jQuery( this ).data( 'bs-nav-closable', false );
            },
            "click": function () {
                jQuery( this ).data( 'bs-nav-closable', false );
            },
            "hide.bs.dropdown": function () {
                return jQuery( this ).data( 'bs-nav-closable' );
            }
        } );

        // Auto-open current and parent menu items on mobile/tablet.
        if ( $( window ).width() < 992 ) {
            $( '.current-menu-ancestor.dropdown' ).each( function () {
                $( this ).addClass( 'open' );
            } );

            $( '.current-menu-ancestor.dropdown' ).each( function () {
                $( this ).addClass( 'open' );
            } );
        }

        //INITIALIZE SOLAR BOX ON PAGE LOAD HERE
        $( "a[data-solarbox]" ).solarBox( {
            countSeparator: "/", //SEPARATOR BETWEEN CURRENT NUMBER AND COUNT (DEFAULT: "/")
            mobileBreak: 768, //SCREEN WIDTH WHEN IT BEHAVES LIKE MOBILE DEVICE (DEFAULT: 768)
            fullscreen: false, //OPEN FULLSCREEN FOR LARGE SCREENS BY DEFAULT (DEFAULT: false)
            closeInBottom: false, //PLACE CLOSE BUTTON IN BOTTOM (DEFAULT: false)
            addThis: false, //USE ADDTHIS SHARING (DEFAULT: false)
            //addThisHtml:"", //CUSTOM HTML FOR SHARETHIS ICONS
            changeHash: false, //ALLOW HASH TO BE UPDATED FOR AUTO-OPENING AND SOCIAL TOOLS (DEFAULT: false)
            fullScreenPadding: 42, //SETS LIMIT ON SIZE OF BOX WITH PADDING AROUND THE SCREEN (DEFAULT: 42)
            videoDefaultWidth: 960, //DEFAULT WIDTH FOR VIDEOS IF NONE SUPPLIED (DEFAULT: 560)
            videoDefaultHeight: 720, //DEFAULT HEIGHT FOR VIDEOS IF NONE SUPPLIED (DEFAULT: 314)
            swipeThreshold: 800, //SWIPE DETECTION PIXEL WIDTH (DEFAULT: 200)
            onSolarOpen: false, //CALLBACK FUNCTION TO BE CALLED WHEN OPENED
            onSolarClose: false, //CALLBACK TO BE CALLED WHEN CLOSED
            onSolarChange: false //CALLBACK TO BE CALLED WHEN OPENED
        } );

        // Swipe functionality on Carousels
        $( '#slideshow, .carousel' ).carousel( {swipe: 50} );

        //Animating the number counter starts with checking on scroll
        $( window ).scroll( function () {
            // Page Blocks
            $( '.pageblock--counter' ).each( function () {
                var contentPos = $( this ).offset().top;
                var topOfWindow = $( window ).scrollTop();
                if ( contentPos < topOfWindow + 400 ) {
                    if ( !$( this ).hasClass( 'animate-counter' ) ) {
                        initCounter.call( $( this ) );
                        $( this ).addClass( "animate-counter" );
                    }
                }
            } );
        } );



        // Blur Background on Mega Menu Hover
        var
            mm_link = $( 'li.mega-menu-item-has-children' ),
            hovering = false;

        function mega_menu_on() {
            console.log('mega_menu_on');

            if ( $( '#menu-blur' ).hasClass( 'visine' ) ) {
                $( '#menu-blur' ).removeClass( 'visine' )
            }
            $( '#menu-blur' ).addClass( 'blur' );

            hovering = true;
        }

        function mega_menu_off() {
            // Set timeout to avoid blur/clear on navigating between menu items.
            hovering = false;

            setTimeout( function () {
                // If we are no longer hovering on the menu, do this business.
                if ( hovering === false ) {
                    $( '#menu-blur' ).removeClass( 'blur' ).addClass( 'visine' );
                    $( '.visine' ).on( 'webkitAnimationEnd oanimationend msAnimationEnd animationend ontransitionend', function () {
                        $( this ).removeClass( 'visine' );
                    } );
                }
            }, 250 );
        }


        // Mega Menu Hover
        // Uses custom events from Max Mega Menu. Supplied by plugin author.
        mm_link.on('open_panel', function() {
            mega_menu_on();
        });

        mm_link.on('close_panel', function() {
            mega_menu_off();
        });


    } );// End document.ready

    //Animated Number Counter
    function initCounter() {
        //this gets called on the pageblock that is currently in view since there could be sever counters on a page
        this.children( ".pageblock__inner" ).find( '.counter' ).each( function () {
            var $this = $( this ),
                countTo = $this.attr( 'data-count' );
            $( {
                countNum: $this.children( ".counter_value" ).children( ".value" ).text()
            } ).animate( {
                    countNum: countTo
                },
                {
                    duration: 2000,
                    easing: 'linear',
                    step: function () {
                        $this.children( ".counter_value" ).children( ".value" ).text( commaSeparateNumber( Math.floor( this.countNum ) ) );
                    },
                    complete: function () {
                        $this.children( ".counter_value" ).children( ".value" ).text( commaSeparateNumber( this.countNum ) );
                    }
                }
            );
        } );
    }

    function commaSeparateNumber( val ) {
        while ( /(\d+)(\d{3})/.test( val.toString() ) ) {
            val = val.toString().replace( /(\d+)(\d{3})/, '$1' + ',' + '$2' );
        }
        return val;
    }
} )( jQuery );
