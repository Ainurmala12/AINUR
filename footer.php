<?php 
    //admin/footer.php
    // Memastikan sesi sudah dimulai sebelum mengakses $_SESSION (walaupun biasanya di header)
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($_SESSION['user_logged_in'])):
?>
</main>
</div>
</div>
<?php
    endif;
?>

<script src="../scripts/jquery-3.7.1.min.js"></script>

<script src="../scripts/bootstrap.bundle.min.js"></script>

</body>

</html>