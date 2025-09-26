<script>
    $(document).ready(function() {
        // Toastr Options
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000",
        };

        // Success Message
        @if(Session::has('success'))
            toastr.success("{{ session('success') }}");
        @endif

        // Error Message
        @if(Session::has('error'))
            toastr.error("{{ session('error') }}");
        @endif

        // Info Message
        @if(Session::has('info'))
            toastr.info("{{ session('info') }}");
        @endif

        // Warning Message
        @if(Session::has('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif

        // Display validation errors
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    });
</script>
