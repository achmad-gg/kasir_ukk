</div><!-- end content-area -->
</div><!-- end main-content -->

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 <script src="../bootstrap/js/"></script>

<script>
    // Auto-hide alert setelah 3 detik
    setTimeout(function () {
        const alerts = document.querySelectorAll('.alert-auto');
        alerts.forEach(function (alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
</script>

</body>

</html>