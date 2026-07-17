    <!-- Bootstrap 5 JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo $base_url; ?>/assets/js/script.js"></script>

    <?php
    // Session Message Handler using SweetAlert2
    if (isset($_SESSION['message'])) {
        $msgType = $_SESSION['message_type'] ?? 'success';
        $msgContent = $_SESSION['message'];
        
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '{$msgType}',
                    title: '{$msgContent}',
                    showConfirmButton: false,
                    timer: 2500,
                    toast: true,
                    position: 'top-end'
                });
            });
        </script>";
        
        // Unset session messages after displaying
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
    ?>
</body>
</html>
