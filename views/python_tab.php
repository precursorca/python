<h2><span data-i18n="python.title"></span></h2>
<div style="clear: both"></div>

<div id="python-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
<div id="python-tab" class="hide"></div>

<script>
$(document).on('appReady', function(){
    var $msg = $('#python-msg');
    var $tab = $('#python-tab');

    var columnOrder = ['label', 'version', 'path', 'notes'];

    $.getJSON(appUrl + '/module/python/get_data/' + serialNumber, function(data){
        if (!data || !data.length) {
            $msg.text(i18n.t('no_data'));
            return;
        }

        $msg.text('');
        $tab.removeClass('hide').empty();

        $.each(data, function(idx, record){
            var $h4 = $('<h4>');
            if (idx > 0) {
                $h4.css('margin-top', '22px');
            }
            $h4.append(
                $('<i>').addClass('fab fa-python').css('margin-right', '8px')
            );

            if (record.label) {
                $h4.append($('<span>').text(record.label));
            }
            if (record.version) {
                $h4.append(document.createTextNode(' '));
                $h4.append(
                    $('<span>')
                        .addClass('label label-info')
                        .css('margin-left', '6px')
                        .css('font-weight', 'normal')
                        .text(record.version)
                );
            }
            if (!record.label && !record.version) {
                $h4.append(
                    $('<span>').text(i18n.t('python.title') + ' (' + (idx + 1) + ')')
                );
            }

            var $tbody = $('<tbody>');
            $.each(columnOrder, function(_, key){
                if (!Object.prototype.hasOwnProperty.call(record, key)) {
                    return;
                }
                var val = record[key];
                if (val === null || val === undefined || val === '') {
                    return;
                }
                var thText = i18n.t('python.column.' + key);
                if (thText === 'python.column.' + key) {
                    thText = key;
                }
                var $td = $('<td>');
                if (key === 'path') {
                    $td.css({
                        'word-break': 'break-all',
                        'font-size': '12px',
                        'font-family': 'Menlo, Monaco, Consolas, monospace'
                    });
                }
                $td.text(val);
                $tbody.append(
                    $('<tr>').append(
                        $('<th>').text(thText),
                        $td
                    )
                );
            });

            if ($tbody.children().length === 0) {
                $tbody.append(
                    $('<tr>').append(
                        $('<td colspan="2">').addClass('text-muted').text('—')
                    )
                );
            }

            $tab.append($h4);
            $tab.append(
                $('<div>')
                    .addClass('table-responsive')
                    .css('max-width', '650px')
                    .append(
                        $('<table>')
                            .addClass('table table-striped table-condensed')
                            .append($tbody)
                    )
            );
        });
    }).fail(function(){
        $msg.text(i18n.t('no_data'));
    });
});
</script>
