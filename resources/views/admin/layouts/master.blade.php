<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, minimum-scale=1, initial-scale=1, maximum-scale=1, user-scalable=0" />
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset($setting->favicon) }}" />


    <title>@yield('title') - {{ config('app.name', 'Venmeo.de') }}</title>

    {{-- style --}}
    @include('admin.layouts.style')

    {{-- toastr style --}}
    <link rel="stylesheet" href="{{ asset('massage/toastr/toastr.css') }}">
    {{-- custom style --}}
    <style>
        .select2-container--default .select2-selection--single {
            height: 46px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 44px !important;
        }

        ul.dropdown-menu.p-2.show {
            left: -50px !important;
            top: 32px;
        }

        .flag {
            width: 25px;
            height: 15px;
            object-fit: contain;
        }
    </style>

    @stack('style')
    <link href="https://adminlte.io/themes/v3/plugins/summernote/summernote-bs4.min.css" rel="stylesheet">
    <link href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="sidebar-mini">
    <div class="wrapper">
        {{-- header area --}}
        @include('admin.layouts.header')
        {{-- sidebar area --}}
        @include('admin.layouts.sidebar')
        {{-- main content --}}
        @yield('content')
        {{-- footer --}}
        @include('admin.layouts.footer')

        {{-- javascript --}}
        @include('admin.layouts.script')

    </div>
    {{-- toastr javascript --}}
    <script src="{{ asset('massage/toastr/toastr.js') }}"></script>
    {!! Toastr::message() !!}
    <script>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error('{{ $error }}', 'Error', {
                    closeButton: true,
                    progressBar: true,
                });
            @endforeach
        @endif
    </script>

    {{-- <script>
        $('#dataTables').DataTable();
    </script> --}}
    <script>
        var dataTables_info =
            "{{ __('main.datatables.showing') }} _START_ {{ __('main.datatables.to') }} _END_ {{ __('main.datatables.of') }} _TOTAL_ {{ __('main.datatables.entries') }}";
        var dataTables_infoEmpty =
            "{{ __('main.datatables.showing') }} 0 {{ __('main.datatables.to') }} 0 {{ __('main.datatables.of') }} 0 {{ __('main.datatables.entries') }}";
        var dataTables_length = "{{ __('main.datatables.show') }} _MENU_ {{ __('main.datatables.entries') }}";
        var paginate_button_previous = "{{ __('main.datatables.previous') }}";
        var paginate_button_next = "{{ __('main.datatables.next') }}";
        var dataTables_filter = "{{ __('main.datatables.search') }}:";
        var dataTables_copy_btn = "{{ __('main.datatables.copy') }}";
        var dataTables_print_btn = "{{ __('main.datatables.print') }}";
        var dataTables_empty = "{{ __('main.datatables.no_data_available') }}";

        $(function() {
            $("#dataTables").DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
                "language": {
                    "info": dataTables_info,
                    "infoEmpty": dataTables_infoEmpty,
                    "lengthMenu": dataTables_length,
                    "paginate": {
                        "previous": paginate_button_previous,
                        "next": paginate_button_next
                    },
                    "search": dataTables_filter,
                    "emptyTable": dataTables_empty
                },
                "buttons": [{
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


    {{-- delete sweetalert2 --}}
    <script>
        $(document).on("click", "#deleteData", function(e) {
            e.preventDefault();
            var link = $(this).attr("href");
            Swal.fire({
                title: "{{ __('main.want_to_delete') }}",
                text: "{{ __('main.permanently_delete') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#8bc34a',
                cancelButtonColor: '#d33',
                cancelButtonText: "{{ __('main.cancel') }}",
                confirmButtonText: "{{ __('main.yes_delete') }}",
            }).then((willDelete) => {
                if (willDelete.isConfirmed) {
                    window.location.href = link;
                }
            })
        })
    </script>


{{-- sweetalert --}}

@if (session('success'))
<script>
const Toast = Swal.mixin({
  toast: true,
  position: 'top-right',
  iconColor: 'white',
  customClass: {
    popup: 'colored-toast',
  },
  showConfirmButton: false,
  timer: 1500,
  timerProgressBar: true,
})

    Toast.fire({
    icon: 'success',
    title: "{{ session('success') }}",
  })
</script>

    {{-- summernote --}}
    <script>
        $('.summernote').summernote({
            height: 200,
        })
        $('.select2').select2()
    </script>

    {{-- custom js area --}}
    @stack('script')
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.5/dist/js.cookie.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const pushMenuButton = document.querySelector("#pushmenu-button");
            const body = document.body;

            if (Cookies.get('sidebar-collapse') === 'true') {
                body.classList.add('sidebar-collapse');
            }
            pushMenuButton.addEventListener("click", function(event) {
                event.preventDefault();
                body.classList.toggle("sidebar-collapse");
                const isCollapsed = body.classList.contains('sidebar-collapse');
                Cookies.set('sidebar-collapse', isCollapsed, {
                    expires: 7,
                    path: '/'
                }); // Cookie expires in 7 days
            });
        });
    </script>
    <script>
        $(document).on('submit', 'form', function() {
            var submitBtn = $(this).find('#loading_btn');
            submitBtn.prop('disabled', true);
            submitBtn.html(`
                <button class="w-100 btn btn-primary" type="button" disabled>
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span class="">Loading...</span>
                </button>
            `);
        });
    </script>
</body>

</html>
