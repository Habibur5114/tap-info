<script src="{{asset('assets/plugins/jquery/jquery.min.js')}}"></script>
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
<script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('assets/adminlte/js/adminlte.min.js')}}"></script>
<script src="{{asset('assets/adminlte/js/custom.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
<script>
    $(document).on("click", "#deleteData", function(e) {
        e.preventDefault();
        var link = $(this).attr("href");
        Swal.fire({
            title: "{{__('main.want_to_delete')}}",
            text: "{{__('main.permanently_delete')}}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#8bc34a',
            cancelButtonColor: '#d33',
            cancelButtonText: "{{__('main.cancel')}}",
            confirmButtonText: "{{__('main.yes_delete')}}",
        }).then((willDelete) => {
            if (willDelete.isConfirmed) {
                window.location.href = link;
            }
        })
    })
    $(document).on('click','.languageSelection', function () {
        var languageName = $(this).data('prefix-value');
        $.ajax({
            type: 'POST',
            url: '/change-language',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                languageName: languageName
            },
            success: function success() {
                location.reload();
            }
        });
    });
</script>

<script>
    var dataTables_info = "{{ __('main.datatables.showing') }} _START_ {{ __('main.datatables.to') }} _END_ {{ __('main.datatables.of') }} _TOTAL_ {{ __('main.datatables.entries') }}";
    var dataTables_infoEmpty = "{{ __('main.datatables.showing') }} 0 {{ __('main.datatables.to') }} 0 {{ __('main.datatables.of') }} 0 {{ __('main.datatables.entries') }}";
    var dataTables_length = "{{ __('main.datatables.show') }} _MENU_ {{ __('main.datatables.entries') }}";
    var paginate_button_previous = "{{ __('main.datatables.previous') }}";
    var paginate_button_next = "{{ __('main.datatables.next') }}";
    var dataTables_filter = "{{ __('main.datatables.search') }}:";
    var dataTables_copy_btn = "{{ __('main.datatables.copy') }}";
    var dataTables_print_btn = "{{ __('main.datatables.print') }}";
    var dataTables_empty = "{{ __('main.datatables.no_data_available') }}";

    $(function () {
        $("#dataTables").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "language": {
                "info": dataTables_info,
                "infoEmpty": dataTables_infoEmpty, // Specify infoEmpty for when the table is empty
                "lengthMenu": dataTables_length,
                "paginate": {
                    "previous": paginate_button_previous,
                    "next": paginate_button_next
                },
                "search": dataTables_filter,
                "emptyTable": dataTables_empty // Empty table text
            },
            "buttons": [
                {
                    extend: 'copy',
                    text: dataTables_copy_btn,
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }
                },
                {
                    extend: 'pdf',
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }
                },
                {
                    extend: 'print',
                    text: dataTables_print_btn,
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }
                }
            ]
        }).buttons().container().appendTo('#dataTables_wrapper .col-md-6:eq(0)');
    });
</script>


