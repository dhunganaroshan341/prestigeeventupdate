<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Prestige Events | Form For Directory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Styles -->
    <link rel="stylesheet" href="<?php echo e(asset('design/prestige_frontend/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('design/prestige_frontend/form.css')); ?>">

    <!-- Bootstrap (layout + modal only) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
</head><!-- SweetAlert2 -->


<body>


    <div class="page-wrapper">
        <!-- ========================= NAVBAR ========================= -->
        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
            <div class="container-fluid">

                <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                    <img src="<?php echo e(asset('design/prestige_frontend/logo.png')); ?>" class="navbar-logo"
                        alt="Prestige Events">
                    <div>
                        <div class="brand-title">Prestige Events</div>
                        <div class="brand-subtitle">सामाजिक दायित्व हाम्रो एकता</div>
                    </div>
                </a>

                <div class="ms-auto d-flex align-items-center gap-3">
                    <!-- Desktop only -->
                    <a href="<?php echo e(asset('design/prestige_frontend/event-proposal.pdf')); ?>" target="_blank"
                        class="btn btn-outline-light brochure-btn">
                        <i class="bi bi-file-earmark-text"></i> Prestige Brochure
                    </a>

                    <!-- Custom Provide Entry -->
                    <button type="button" class="add-lead-btn" data-bs-toggle="modal" data-bs-target="#addLeadModal">
                        <i class="bi bi-plus-square"></i> Provide Entry
                    </button>
                </div>
            </div>
        </nav>

        <?php if (isset($component)) { $__componentOriginal1128ea02da83564a9cdc0fd3ccd0a132 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1128ea02da83564a9cdc0fd3ccd0a132 = $attributes; } ?>
<?php $component = App\View\Components\SessionSuccess::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('session-success'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SessionSuccess::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1128ea02da83564a9cdc0fd3ccd0a132)): ?>
<?php $attributes = $__attributesOriginal1128ea02da83564a9cdc0fd3ccd0a132; ?>
<?php unset($__attributesOriginal1128ea02da83564a9cdc0fd3ccd0a132); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1128ea02da83564a9cdc0fd3ccd0a132)): ?>
<?php $component = $__componentOriginal1128ea02da83564a9cdc0fd3ccd0a132; ?>
<?php unset($__componentOriginal1128ea02da83564a9cdc0fd3ccd0a132); ?>
<?php endif; ?>

        <!-- ========================= HERO ========================= -->
        <section class="hero-section">
            <div class="container-fluid hero-container">

                <div class="row align-items-center">

                    <!-- LEFT -->
                    <div class="col-lg-6">
                        <h1 class="hero-title">
                            Make It Possible With <span class="hero-highlight">Prestige Events</span>
                        </h1>
                        <p class="hero-text">Smart, structured, modern lead management.</p>

                        <!-- Mobile CTA row -->
                        <div class="d-flex gap-3 align-items-center mt-3">
                            <button type="button" class="add-lead-btn" data-bs-toggle="modal"
                                data-bs-target="#addLeadModal">
                                <i class="bi bi-plus-square"></i> Provide Entry
                            </button>

                            <!-- Mobile brochure -->
                            <a href="<?php echo e(asset('design/prestige_frontend/event-proposal.pdf')); ?>" target="_blank"
                                class="mobile-brochure-btn">
                                <i class="bi bi-file-earmark-text"></i> Brochure
                            </a>
                        </div>
                    </div>

                    <!-- RIGHT -->
                    <div class="col-lg-6 hero-image">
                        <img src="<?php echo e(asset('design/prestige_frontend/hero2.png')); ?>" alt="Prestige Events">
                    </div>

                </div>

            </div>
        </section>

    </div>

    <!-- ========================= Provide Entry MODAL ========================= -->
    <div class="modal fade" id="addLeadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content modal-glass position-relative">

                <!-- Close -->
                <button type="button" class="modal-close-btn" data-bs-dismiss="modal">&times;</button>

                <div class="modal-body p-0">
                    <div class="modern-form-container">

                        <!-- LEFT PANEL -->
                        <div class="glass form-left">
                            <img src="<?php echo e(asset('design/prestige_frontend/cover.png')); ?>" alt="Form For Directory">
                        </div>

                        <!-- RIGHT PANEL -->
                        <div class="glass form-right">
                            <h1>Form For Directory</h1>
                            <p class="mb-4">Enter Details Below</p>

                            <!-- ========================= Provide Entry FORM ========================= -->
                            <form method="POST" action="<?php echo e(route('leads.store')); ?>" class="needs-validation" novalidate>
                                <?php echo csrf_field(); ?>

                                <!-- Lead Info -->
                                <div class="floating-group">
                                    <input name="name" type="text" placeholder=" " required>
                                    <label>Full Name *</label>
                                </div>

                                <div class="floating-group">
                                    <input name="phone" type="tel" placeholder=" " required>
                                    <label>Phone Number *</label>
                                </div>

                                <div class="floating-group">
                                    <input name="organization" type="text" placeholder=" ">
                                    <label>Organization</label>
                                </div>

                                <!-- Has Children -->
                                <div class="floating-group">
                                    <select id="hasChildren" name="has_children">
                                        <option value="" hidden></option>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                    <label>Has Children?</label>
                                </div>

                                <!-- Children Section -->
                                <div id="childrenSection" class="children-section">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <strong>Children Details</strong>
                                        <button type="button" class="btn btn-success btn-sm" onclick="addChild()">+ Add
                                            Child</button>
                                    </div>

                                    <div class="children-scroll">
                                        <div class="children-header">
                                            <div>Name</div>
                                            <div>Qualification</div>
                                            <div>Location</div>
                                            <div>Married</div>
                                            <div>Spouse</div>
                                            <div>Action</div>
                                        </div>
                                        <div id="childrenRows"></div>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="form-actions mt-3">
                                    <button type="button" class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-outline-secondary">Save Lead</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ========================= FOOTER ========================= -->
    <footer class="dark-footer">
        <div class="container-fluid">
            <div class="footer-grid">

                <!-- LEFT -->
                <div class="footer-left">
                    <p><i class="bi bi-geo-alt-fill"></i>

                        Yangal, Kathmandu

                    </p>
                    <p><i class="bi bi-telephone-fill"></i> 9808463501</p>
                    <p><i class="bi bi-envelope-fill"></i> info@prestigeevents.com</p>
                </div>

                <!-- CENTER -->
                <div class="footer-center">
                    © 2026 Prestige Events
                </div>

                <!-- RIGHT -->
                <div class="footer-right">
                    <a href="#" class="footer-link">Privacy</a>
                    <a href="#" class="footer-link">Terms</a>
                    <a href="#" class="footer-link">Support</a>
                </div>

            </div>
        </div>
    </footer>

    <!-- ========================= SCRIPT ========================= -->


    <!-- ========================= SCRIPT ========================= -->
    <script>
        let childIndex = 0;

        const hasChildren = document.getElementById("hasChildren");
        const childrenSection = document.getElementById("childrenSection");
        const childrenRows = document.getElementById("childrenRows");

        // Show/hide children section
        hasChildren.addEventListener("change", () => {
            const show = hasChildren.value === "1";
            childrenSection.classList.toggle("show", show);
            if (show && childrenRows.children.length === 0) addChild();
            if (!show) childrenRows.innerHTML = "";
        });

        function addChild() {
            const row = document.createElement("div");
            row.className = "children-row";
            row.innerHTML = `
        <input class="form-control" name="children[${childIndex}][name]" placeholder="Name" required>
        <input class="form-control" name="children[${childIndex}][qualification]" placeholder="Qualification">
        <input class="form-control" name="children[${childIndex}][location]" placeholder="Location">
        <select class="form-select married-select" name="children[${childIndex}][married]">
            <option value="0">No</option>
            <option value="1">Yes</option>
        </select>
        <input class="form-control spouse-input" name="children[${childIndex}][spouse_name]" placeholder="Spouse Name" disabled>
        <button type="button" class="btn btn-danger btn-sm">✕</button>
        `;

            const married = row.querySelector(".married-select");
            const spouse = row.querySelector(".spouse-input");

            married.addEventListener("change", () => {
                const marriedYes = married.value === "1";
                spouse.disabled = !marriedYes;
                if (!marriedYes) spouse.value = "";
            });

            row.querySelector(".btn-danger").onclick = () => row.remove();

            childrenRows.appendChild(row);
            childIndex++;
        }
    </script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/frontend/home-original.blade.php ENDPATH**/ ?>