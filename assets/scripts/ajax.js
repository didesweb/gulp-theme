(function($) {
    function ajaxCall(post_per_page, paged, offset, post_type, order, orderby, terms, taxonomy) {
        if (!post_per_page) post_per_page = 1;
        if (!paged) paged = 1;
        if (!offset) offset = 0;
        if (!post_type) post_type = 'post';
        if (!order) order = 'DESC';
        if (!orderby) orderby = 'date';

        $('#loading-gif').removeClass('d-n');

        $.ajax({
            url: didesweb_vars.ajax_url,
            contentType: 'application/json; charset=utf-8',
            dataType: 'json',
            data: {
                action: 'load_all_products',
                post_per_page: post_per_page,
                paged: paged,
                offset: offset,
                post_type: post_type,
                order: order,
                orderby: orderby,
                terms: terms,
                taxonomy: taxonomy
            },
            success: function(response) {
                if (paged == 1) {
                    $('.loadmore').html(response.content);
                } else {
                    $('.loadmore').append(response.content);
                }

                if (response.pages <= paged) {
                    $('.button_cats').hide();
                }
            },
            error: function() {
                console.log("ERROR");
            },
            complete: function() {
                $('#loading-gif').addClass('d-n');
            }
        });
    }

    $('body').on('click', '.button_cats', function() {
        $(this).data('paged', $(this).data('paged') + 1);
        ajaxCall(
            $(this).data('post_per_page'),
            $(this).data('paged'),
            $(this).data('offset'),
            $(this).data('post_type'),
            $(this).data('order'),
            $(this).data('orderby'),
            $(this).data('terms'),
            $(this).data('taxonomy')
        );
    });
})(jQuery);
