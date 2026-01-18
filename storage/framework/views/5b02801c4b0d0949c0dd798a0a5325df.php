<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand d-flex flex-column" href="<?php echo e(route('leads.index')); ?>">
            <span class="fw-semibold" style="color:#ff9400">
                <i class="bi bi-calendar-event me-1" style="color:#2ab000;"></i>
                Prestige Events
            </span>
            <small class="text-muted fw-semibold" style="font-size: 12px; color:#31ff9d !important">
                सामाजिक दायित्व हाम्रो एकता
            </small>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarButtons"
            aria-controls="navbarButtons" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Right Buttons -->
        <div class="collapse navbar-collapse" id="navbarButtons">
            <div class="navbar-nav ms-auto gap-2 mt-3 mt-lg-0">

                <a href="<?php echo e(route('leads.create')); ?>" class="btn btn-primary btn-sm w-100 w-lg-auto">
                    <i class="bi bi-person-plus-fill me-1"></i>
                    Add Lead
                </a>

                <a href="<?php echo e(route('prestige.pdf')); ?>" class="btn btn-outline-light btn-sm w-100 w-lg-auto"
                    target="_blank">
                    <i class="bi bi-file-pdf me-1"></i>
                    Prestige Directory
                </a>

            </div>
        </div>
    </div>
</nav><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/frontend/includes/navbar.blade.php ENDPATH**/ ?>