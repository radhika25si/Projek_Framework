{{-- start js --}}
<!-- Feather Icons dari assets-admin -->
<script src="{{ asset('assets-admin/plugins/feather.min.js') }}"></script>
<!-- Custom Scripts dari assets-admin -->
<script src="{{ asset('assets-admin/js/script.js') }}"></script>
<script>
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>
@yield('js')
{{-- end js --}}

