$(document).on('keyup', '.cin', function () {

    var cin = $(this).val();
    var preview = $(this).data('preview');


    var concat_cls = $(this).data('concat');
    if (undefined != concat_cls) {
        var cin = getFullStr(concat_cls);
    }

    document.querySelectorAll('#' + preview).forEach(function(element) {
        element.innerHTML = cin;
    });
}).keyup();

$(document).ready(function() {

    $('.icon-wrapper').hide();

    $('.icon_in').each(function() {
        var inputField = $(this);
        var iconType = inputField.data('icon');
        var inputValue = inputField.val().trim();

        if (inputValue) {
            $('.icon-wrapper[data-icon="' + iconType + '"]').show();
        } else {
            $('.icon-wrapper[data-icon="' + iconType + '"]').hide();
        }
    });
    
    $(document).on('input', '.icon_in', function() {
        var inputField = $(this);
        var iconType = inputField.data('icon');
        var inputValue = inputField.val().trim();

        if (inputValue) {
            $('.icon-wrapper[data-icon="' + iconType + '"]').show();
        } else {
            $('.icon-wrapper[data-icon="' + iconType + '"]').hide();
        }
    });


});


function getFullStr(concat_cls) {
    var cin = '';
    $('.' + concat_cls).each(function (e) { cin = cin + ' ' + $(this).val(); });
    return cin;
}