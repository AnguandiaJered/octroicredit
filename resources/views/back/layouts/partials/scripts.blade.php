@section('scripts')
    <script src="{{ url('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{ url('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ url('vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ url('js/sb-admin-2.min.js')}}"></script>

    <!-- Page level plugins -->
    <script src="{{ url('vendor/chart.js/Chart.min.js')}}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ url('js/demo/chart-area-demo.js')}}"></script>
    <script src="{{ url('js/demo/chart-pie-demo.js')}}"></script>


    <!-- Page level plugins -->
    <script src="{{ url('vendor/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{ url('vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ url('js/demo/datatables-demo.js')}}"></script>

            @if (session('message'))
                <script>
                    Swal.fire({
                        icon: '{{ session('alert-type', 'info') }}',
                        title: '{{ session('message') }}',
                        showConfirmButton: false,
                        timer: 2000
                    });
                </script>
            @endif

            @if ($errors->any())
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: '{{ $errors->first() }}',
                    });
                </script>
            @endif
    @show