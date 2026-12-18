<div id="homebrew_info-tab"></div>
<h2 data-i18n="homebrew_info.clienttitle"></h2>
<div id="homebrew_info-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>


<script>
$(document).on('appReady', function(){
    $.getJSON(appUrl + '/module/homebrew_info/get_tab_data/' + serialNumber, function(d){
        if( ! d || d['homebrew_version'] == null){
            // Change loading message to no data
            $('#homebrew_info-msg').text(i18n.t('no_data'));

        } else {

            // Hide loading/no data message
            $('#homebrew_info-msg').text('');

            // Generate rows from data
            var rows = ''
            for (var prop in d){
                // Do nothing for empty values to blank them
                if ((d[prop] == '' || d[prop] == null) && d[prop] != "0"){
                    rows = rows

                // Format booleans with success/danger labels
                } else if(prop == 'homebrew_noanalytics_this_run' && d[prop] == 1){
                    rows = rows + '<tr><th>'+i18n.t('homebrew_info.'+prop)+'</th><td>'+i18n.t('yes')+'</td></tr>';
                } else if(prop == 'homebrew_noanalytics_this_run' && d[prop] == 0){
                    rows = rows + '<tr><th>'+i18n.t('homebrew_info.'+prop)+'</th><td>'+i18n.t('no')+'</td></tr>';
                } else if(prop == 'homebrew_needs_update' && d[prop] == 1){
                    rows = rows + '<tr><th>'+i18n.t('homebrew_info.'+prop)+'</th><td>'+i18n.t('yes')+'</td></tr>';
                } else if(prop == 'homebrew_needs_update' && d[prop] == 0){
                    rows = rows + '<tr><th>'+i18n.t('homebrew_info.'+prop)+'</th><td>'+i18n.t('no')+'</td></tr>';
                } else if(prop == 'homebrew_outdated_count'){
                    var count = d[prop];
                    var displayText = '';
                    if (count === null || count === '' || count === 'null' || count === 'NULL' || isNaN(count)) {
                        displayText = i18n.t('unknown');
                    } else {
                        displayText = (parseInt(count) || 0).toString();
                    }
                    rows = rows + '<tr><th>'+i18n.t('homebrew_info.'+prop)+'</th><td>'+displayText+'</td></tr>';
                } else if(prop == 'homebrew_outdated_packages'){
                    var packages = d[prop];
                    var displayText = packages;
                    if (packages && packages !== 'None' && packages !== '' && packages !== 'null') {
                        if (packages.length > 100) {
                            displayText = packages.substring(0, 100) + '...';
                        }
                    } else {
                        displayText = i18n.t('no');
                    }
                    rows = rows + '<tr><th>'+i18n.t('homebrew_info.'+prop)+'</th><td>'+displayText+'</td></tr>';

                // Format text values with proper capitalization
                } else if(prop == 'rosetta_2' || prop == 'command_line_tools' || prop == 'cpu' || prop == 'git' || prop == 'clang' || prop == 'curl' || prop == 'xcode' || prop == 'macos' || prop == 'java' || prop == 'perl' || prop == 'python' || prop == 'ruby' || prop == 'x11') {
                    var displayValue = d[prop];
                    if (displayValue && displayValue !== '' && displayValue !== 'null' && displayValue !== 'NULL') {
                        // Capitalize first letter of each word for better display
                        displayValue = displayValue.replace(/\b\w/g, function(txt) {
                            return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
                        });
                    } else {
                        displayValue = '';
                    }
                    rows = rows + '<tr><th>'+i18n.t('homebrew_info.'+prop)+'</th><td>'+displayValue+'</td></tr>';

                // Else, build out rows 
                } else {
                    rows = rows + '<tr><th>'+i18n.t('homebrew_info.'+prop)+'</th><td>'+d[prop]+'</td></tr>';
                }
            }

            $('#homebrew_info-tab')
                .append($('<div style="max-width:800px;">')
                    .append($('<table>')
                        .addClass('table table-striped table-condensed')
                        .append($('<tbody>')
                            .append(rows))))
        }
    });
});
</script>
