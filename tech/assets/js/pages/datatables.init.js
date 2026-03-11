$(document).ready(function () {

    // Default Datatable
    $("#datatable").DataTable({
        language: {
            paginate: {
                previous: "<i class='mdi mdi-chevron-left'>",
                next: "<i class='mdi mdi-chevron-right'>"
            }
        },
        drawCallback: function () {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
        }
    });


    // Datatable with Buttons
    var table = $("#datatable-buttons").DataTable({
    destroy: true,
    lengthChange: false,
    dom: 'Bfrtip',
    buttons: [
        {
            extend: 'copyHtml5',
            exportOptions: {
                columns: function (idx, data, node) {
                    return $('#datatable-buttons').DataTable().column(idx).visible();
                }
            }
        },
        {
            extend: 'excelHtml5',
            exportOptions: {
                columns: function (idx, data, node) {
                    return $('#datatable-buttons').DataTable().column(idx).visible();
                }
            }
        },
        {
            extend: 'pdfHtml5',
            exportOptions: {
                columns: function (idx, data, node) {
                    return $('#datatable-buttons').DataTable().column(idx).visible();
                }
            }
        },
        {
            extend: 'colvis'
        }
    ]
});

    // Move buttons to correct position (ONLY ONCE)
    table.buttons().container()
        .appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)");

    $(".dataTables_length select")
        .addClass("form-select form-select-sm");


    // Selection Datatable
    $("#selection-datatable").DataTable({
        select: { style: "multi" },
        language: {
            paginate: {
                previous: "<i class='mdi mdi-chevron-left'>",
                next: "<i class='mdi mdi-chevron-right'>"
            }
        },
        drawCallback: function () {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
        }
    });


    // Key Navigation Datatable
    $("#key-datatable").DataTable({
        keys: true,
        language: {
            paginate: {
                previous: "<i class='mdi mdi-chevron-left'>",
                next: "<i class='mdi mdi-chevron-right'>"
            }
        },
        drawCallback: function () {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
        }
    });


    // Alternative Pagination
    $("#alternative-page-datatable").DataTable({
        pagingType: "full_numbers",
        drawCallback: function () {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
            $(".dataTables_length select").addClass("form-select form-select-sm");
        }
    });


    // Vertical Scroll
    $("#scroll-vertical-datatable").DataTable({
        scrollY: "350px",
        scrollCollapse: true,
        paging: false,
        language: {
            paginate: {
                previous: "<i class='mdi mdi-chevron-left'>",
                next: "<i class='mdi mdi-chevron-right'>"
            }
        },
        drawCallback: function () {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
        }
    });


    // Complex Header
    $("#complex-header-datatable").DataTable({
        columnDefs: [{
            visible: false,
            targets: -1
        }],
        language: {
            paginate: {
                previous: "<i class='mdi mdi-chevron-left'>",
                next: "<i class='mdi mdi-chevron-right'>"
            }
        },
        drawCallback: function () {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
            $(".dataTables_length select").addClass("form-select form-select-sm");
        }
    });


    // State Saving
    $("#state-saving-datatable").DataTable({
        stateSave: true,
        language: {
            paginate: {
                previous: "<i class='mdi mdi-chevron-left'>",
                next: "<i class='mdi mdi-chevron-right'>"
            }
        },
        drawCallback: function () {
            $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
            $(".dataTables_length select").addClass("form-select form-select-sm");
        }
    });

});