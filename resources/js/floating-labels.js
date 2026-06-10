/**
 *  Actions to add floating label actions on forms.
 */
(function ($) {

    var formWrapperClass   = 'floating-labels';
    var fieldsWrapperClass = 'floating-label';
    var fieldsClass        = 'floating-label-field';

    var formWrapper        = '.' + formWrapperClass;
    var fieldsWrapper      = '.' + fieldsWrapperClass;
    var fields             = '.' + fieldsClass;

    // NinjaForm AJAX load
    $(document).on( 'nfFormReady', function( e, layoutView ) {

        // Applies floating label classes on ninja forms
        apply_fl_classes_forms();

        // On load set focus class on pre set values only.
        toogle_focus_class_onload();

    });

    // Document ready
    $(document).ready(function () {
        if ($(formWrapper).length > 0) {

            // Applies floating label classes on ninja forms.
            apply_fl_classes_forms();

            // On load set focus class on pre set values only.
            toogle_focus_class_onload();

            // On change, to accommodate auto completion of input data.
            $(formWrapper).on('change', fields, function () {
                toggle_focus_class($(this));
            });

            // On focus of input field, set focus class on parent.
            $(formWrapper).on('focus', fields, function () {
                add_focus_class($(this));
            });

            // When input loses focus,
            // remove focus class on parent if value is NOT set.
            $(formWrapper).on('blur', fields, function () {
                toggle_focus_class($(this));
            });

        }
    });

    function toogle_focus_class_onload() {
        $(fields).each(function () {
            toggle_focus_class($(this));
        });
    }

    /**
     * Logic to apply the "focus" class if value isn't empty.
     *
     * @param $this object The input.
     */
    function toggle_focus_class($this) {
        if ($this.val() != '') {
            add_focus_class($this);
        } else {
            remove_focus_class($this);
        }
    }

    /**
     * Adds focus class to the label/field wrapper.
     *
     * @param $this object The input.
     */
    function add_focus_class($this) {
        $this.closest(fieldsWrapper).addClass('floating-label-focus');
    }

    /**
     * Removes focus class to the label/field wrapper.
     *
     * @param $this object The input.
     */
    function remove_focus_class($this) {
        $this.closest(fieldsWrapper).removeClass('floating-label-focus');
    }

    /**
     * Applies classes to ninja and gravity forms.
     */
    function apply_fl_classes_forms() {
        $(formWrapper).find('input[type="text"], input[type="email"], textarea').each(function() {

            var $this = $(this);
            var $wrapper = $this.closest('.gfield, .field-wrap');

            if ($this.parents('.ginput_complex').length > 0) {
                return;
            }

            $this.addClass(fieldsClass);
            $wrapper.addClass(fieldsWrapperClass);

            if ($this.is('textarea')) {
                $wrapper.addClass('fl-textarea');
            }

            // adds label-static class on elements with a placeholder
            if (typeof $this.attr('placeholder') != 'undefined' && $this.attr('placeholder')) {
                $wrapper.addClass('label-static');
            }

        });
    }

})(jQuery);