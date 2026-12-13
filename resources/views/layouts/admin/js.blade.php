{{-- Feather Icons & Admin Scripts --}}
<script src="{{ asset('assets-admin/plugins/feather.min.js') }}"></script>
<script src="{{ asset('assets-admin/js/script.js') }}"></script>
@yield('js')
<script>
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>
