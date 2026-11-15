//Get P/L
function GetPL() {
    $.ajax("{{url('/dashboard/getpl').'/'.Auth::user()->id}}", {
        type: "GET",
        success: function(response) {
            var pl = document.getElementById("p_l");

            if (response < 0) {
                $("#p_l").css("color", "red");
            }
            if (response > 0) {
                $("#p_l").css("color", "green");
            }

            pl.innerHTML = "{{$settings->currency}}" + response;
        },
    });
}

var badWords = [
    "<!--Start of Tawk.to Script-->",
    '<script type="text/javascript">',
    "<!--End of Tawk.to Script-->",
];
$(":input").on("blur", function() {
    var value = $(this).val();
    $.each(badWords, function(idx, word) {
        value = value.replace(word, "");
    });
    $(this).val(value);
});

$(document).ready(function() {
    // With no shipments the table body is one "nothing here yet" cell with a
    // colspan, which DataTables cannot parse: it throws "_DT_CellIndex". That
    // is every site on the day it is deployed, so leave an empty table alone.
    if ($('#ShipTable tbody td[colspan]').length) {
        return;
    }
    if (!$.fn.DataTable.isDataTable('#ShipTable')) {
        $("#ShipTable").DataTable({
            order: [
                [0, "desc"]
            ],
            dom: "Bfrtip",
            buttons: ["copy", "csv", "print", "excel", "pdf"],
        });
    }
});

$("#usernameinput").on("keypress", function(e) {
    return e.which !== 32;
});

$(document).ready(function() {
    $(".UserTable").DataTable({
        order: [
            [0, "desc"]
        ],
    });
});

// The copy-trading form helper that used to follow (trademode, msgbox and the
// trade size messages) came from the investment script this app was built
// from. No page here has those elements, so it threw on its first line on
// every admin page. Removed.
