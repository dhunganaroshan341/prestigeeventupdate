<!-- FOOTER -->
<footer class="app-footer bg-dark text-light mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center py-3">

        <!-- Left: Copyright and Contact -->
        <div class="small text-secondary">
            © 2026 <strong class="text-light">Prestige Events</strong>. All rights reserved.<br>
            <i class="bi bi-geo-alt-fill"></i> Yangal, Ward No.21, Kathmandu Municipality, Nepal.<br>
            <i class="bi bi-telephone-fill"></i> <a href="tel:9808463501" class="link-light">9808463501</a><br>
            <i class="bi bi-envelope-fill"></i> <a href="mailto:info@prestigeevents.com"
                class="link-light">info@prestigeevents.com</a>
        </div>

        <!-- Right: Footer Links -->
        <div class="mt-2 mt-md-0">
            <a href="#" class="link-light link-opacity-75-hover me-3 small"><i class="bi bi-file-text"></i> Privacy
                Policy</a>
            <a href="#" class="link-light link-opacity-75-hover me-3 small"><i class="bi bi-file-earmark-text"></i>
                Terms</a>
            <a href="#" class="link-light link-opacity-75-hover small"><i class="bi bi-life-preserver"></i> Support</a>
        </div>
    </div>
</footer>

<script>
    // Remove success alert after 4 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert-success');
        if (alert) alert.remove();
    }, 4000);
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/frontend/includes/footer.blade.php ENDPATH**/ ?>