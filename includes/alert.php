<?php
/**
 * Helper notifikasi SweetAlert2
 */
function showAlert($icon, $title, $text, $redirectUrl = null) {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: " . json_encode($icon) . ",
                title: " . json_encode($title) . ",
                text: " . json_encode($text) . ",
                confirmButtonText: 'OK'
            })" . ($redirectUrl ? ".then(() => { window.location.href = " . json_encode($redirectUrl) . "; })" : "") . ";
        });
    </script>";
}
