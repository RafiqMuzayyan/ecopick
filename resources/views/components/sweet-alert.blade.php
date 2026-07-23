@php
    $toast = null;

    if (session('success')) {
        $toast = ['icon' => 'success', 'text' => session('success')];
    } elseif (session('error')) {
        $toast = ['icon' => 'error', 'text' => session('error')];
    } elseif (session('warning')) {
        $toast = ['icon' => 'warning', 'text' => session('warning')];
    } elseif (session('info')) {
        $toast = ['icon' => 'info', 'text' => session('info')];
    }
@endphp

@if($toast)
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: @json($toast['icon']),
        title: @json($toast['text']),
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });
});
</script>
@endif