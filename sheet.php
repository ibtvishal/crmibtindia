<?php
session_start(); 
include("include/config.php");
include("include/functions.php"); 
$id = base64_decode(base64_decode(base64_decode($_GET['id'])));
$name = getField('name',$tbl_sheet,$id);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='stylesheet' href='luckysheet/css/pluginsCss.css' />
    <link rel='stylesheet' href='luckysheet/css/plugins.css' />
    <link rel='stylesheet' href='luckysheet/css/luckysheet.css' />
    <link rel='stylesheet' href='luckysheet/css/iconfont.css' />
    <script src="https://cdn.jsdelivr.net/npm/luckysheet@latest/dist/plugins/js/plugin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/luckysheet@latest/dist/luckysheet.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <title>Document</title>
    <style>
    #luckysheet {   
        margin: 0px;
        padding: 0px;
        position: absolute;
        width: 100%;
        height: 100%;
        left: 0px;
        top: 0px
    }
    </style>
</head>

<body>
    <div id="luckysheet"></div>
    <button onclick="exportExcel()" style="position:absolute; top:10px; right:10px; z-index:1000;">
        Export to Excel
    </button>

    <script>
    let currentTab = 0;
    let saveTimer;

    $(function() {
        loadData();
    });

    // Load sheet data
    function loadData() {
        $.get('ajax/load.php', {
            sheet_id: '<?= $id ?>'
        }, function(data) {
            luckysheet.create({
                container: 'luckysheet',
                data: data.length ? data : null,
                title: '<?= $name ?>',
                lang: 'en',
                hook: {
                    updated: function(operate) {
                        debounceSave(operate);
                    },
                    sheetActivate: function(index) {
                        currentTab = index;
                        saveData({
                            action: 'tab_switch'
                        });
                    },
                    cellClick: function(r, c) {
                        showCellHistory(r, c);
                    }
                }
            });
        }, 'json');
    }

    // Debounce saves
    function debounceSave(changes) {
        clearTimeout(saveTimer);
        saveTimer = setTimeout(() => {
            saveData({
                changes,
                action: 'update'
            });
        }, 1000);
    }

    // Save function
    function saveData(extraData = {}) {
        let allSheets = luckysheet.getAllSheets();
        $.post('ajax/save.php', {
            data: JSON.stringify(allSheets),
            sheet_id: '<?= $id ?>',
            current_tab: currentTab,
            changes: JSON.stringify(extraData.changes || []),
            action: extraData.action || 'auto_save'
        }, res => {
            console.log('Save Response:', res);
        }, 'json');
    }

    // Show cell history on click
    function showCellHistory(row, col) {
        $.get('ajax/history.php', {
            sheet_id: '<?= $id ?>',
            row: row,
            col: col
        }, function(data) {
            let popup = $('#history-popup');
            if (data.length) {
                let html = '<strong>History:</strong><br>';
                data.forEach(h => {
                    html +=
                        `<div><b>${h.user}</b>: "${h.old_value}" → "${h.new_value}" (${h.time})</div>`;
                });
                popup.html(html).show();
            } else {
                popup.html('No history found').show();
            }
        }, 'json');
    }
    </script>

    <script>
    function exportExcel() {
        let allSheets = luckysheet.getAllSheets();

        let wb = XLSX.utils.book_new();

        allSheets.forEach(sheet => {
            let rows = sheet.data.map(row =>
                row.map(cell => (cell && cell.v) ? cell.v : "")
            );

            let ws = XLSX.utils.aoa_to_sheet(rows);
            XLSX.utils.book_append_sheet(wb, ws, sheet.name);
        });

        XLSX.writeFile(wb, "<?=$name?>.xlsx");
    }
    </script>

</body>

</html>