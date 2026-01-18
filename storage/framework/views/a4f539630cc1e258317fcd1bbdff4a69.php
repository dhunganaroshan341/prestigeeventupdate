<!-- ===== Left Sidebar Start ===== -->
<div class="vertical-menu">
    <div data-simplebar class="h-100">

        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <li class="menu-title">Dashboard</li>

                <li class="<?php echo e(isActiveRoute('admin.dashboard')); ?>">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="waves-effect">
                        <i class="bx bx-home-circle"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="<?php echo e(isActiveRoute('admin.leads.*')); ?>">
                    <a href="<?php echo e(route('admin.leads.index')); ?>" class="waves-effect">
                        <i class="bx bx-user-plus"></i>
                        <span>Leads Management</span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('logout')); ?>" class="waves-effect"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bx bx-log-out"></i>
                        <span>Logout</span>
                    </a>

                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                        <?php echo csrf_field(); ?>
                    </form>
                </li>

            </ul>
        </div>
    </div>
</div>
<!-- ===== Left Sidebar End ===== --><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>