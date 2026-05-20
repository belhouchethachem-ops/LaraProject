function delProd(prod) {
    event.preventDefault();
    const idProd = prod.attr('id');
    const nameProd = prod.closest('tr').find('td.name').html();
    const route = $('#delete-form').attr('action') + '/';
    if (confirm("Sei sicuro di cancellare " + nameProd + "?")) {
        $('#delete-form').attr('action', route + idProd).trigger('submit');
    };
};

function injectDescLong(prod, route) {
    const id = prod.attr('id');
    const lDesc = prod.find('#lDesc');
    const lDescLable = prod.find('#lDescLable');
    if (lDesc.is(':empty')) {
        $.ajax({
            type: 'GET',
            url: route.replace(/\/idPlaceholder$/, '/' + id),
            dataType: "json",
            success: function (data) {
                lDesc.html(data.desc);
                lDescLable.html('Descrizione estesa (<span style="color:red;">nascondi</span>)');
            },
            contentType: false,
            processData: false
        });
    } else if (lDesc.is(':hidden')) {
        lDesc.show();
        lDescLable.html('Descrizione estesa (<span style="color:red;">nascondi</span>)');
    } else {
        lDesc.hide();
        lDescLable.html('Descrizione estesa (<span style="color:red;">mostra</span>)');
    }
}



