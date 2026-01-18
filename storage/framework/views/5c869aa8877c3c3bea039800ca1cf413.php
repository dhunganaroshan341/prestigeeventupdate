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
            <div class="modal-content modal-glass">

                <button class="modal-close-btn" data-bs-dismiss="modal">&times;</button>

                <div class="modal-body p-0">
                    <div class="modern-form-container">

                        <!-- LEFT PANEL -->
                        <div class="glass form-left">
                            <img src="<?php echo e(asset('design/prestige_frontend/cover.png')); ?>" alt="Create Lead">
                        </div>

                        <!-- RIGHT PANEL -->
                        <div class="glass form-right">
                            <h1>Create Lead</h1>
                            <p class="mb-4">Modern & interactive lead capture</p>

                            <form method="POST" action="<?php echo e(route('leads.store')); ?>">
                                <?php echo csrf_field(); ?>

                                <div class="right-two-col">

                                    <!-- LEFT COLUMN -->
                                    <div class="right-col left-divider-col">
                                        <h5>Lead Information</h5>

                                        <div class="floating-group">
                                            <input type="text" name="name" placeholder=" " required>
                                            <label>Full Name</label>
                                        </div>

                                        <div class="floating-group">
                                            <input type="text" name="phone" placeholder=" " required>
                                            <label>Phone Number</label>
                                        </div>

                                        <div class="floating-group">
                                            <select name="occupation_type" id="occupationSelect">
                                                <option value="">Select</option>
                                                <option value="job">Job</option>
                                                <option value="business">Business</option>
                                            </select>
                                            <label>Occupation</label>
                                        </div>

                                        <div class="floating-group" id="occupationNameGroup" style="display:none;">
                                            <input type="text" name="occupation_name" placeholder=" ">
                                            <label>Occupation Name</label>
                                        </div>

                                        <div class="floating-group">
                                            <select name="has_children" id="hasChildren">
                                                <option value="0">No</option>
                                                <option value="1">Yes</option>
                                            </select>
                                            <label>Has Children?</label>
                                        </div>
                                    </div>

                                    <!-- RIGHT COLUMN -->
                                    <div class="right-col">
                                        <h5>Parent Details</h5>

                                        <div class="parent-row">
                                            <div class="floating-group flex-grow-1">
                                                <input type="text" name="father_name" placeholder=" ">
                                                <label>Father Name</label>
                                            </div>
                                            <div class="floating-group age-field age-small">
                                                <input type="number" name="father_age" placeholder=" ">
                                                <label>Age</label>
                                            </div>
                                        </div>

                                        <div class="parent-row">
                                            <div class="floating-group flex-grow-1">
                                                <input type="text" name="mother_name" placeholder=" ">
                                                <label>Mother Name</label>
                                            </div>
                                            <div class="floating-group age-field age-small">
                                                <input type="number" name="mother_age" placeholder=" ">
                                                <label>Age</label>
                                            </div>
                                        </div>

                                        <div class="floating-group">
                                            <select name="married_status" id="marriedStatus">
                                                <option value="0">No</option>
                                                <option value="1">Yes</option>
                                            </select>
                                            <label>Married Status</label>
                                        </div>

                                        <div id="wifeSection" style="display:none;">
                                            <h6 class="mt-3">Wife Details</h6>
                                            <div class="parent-row">
                                                <div class="floating-group flex-grow-1">
                                                    <input type="text" name="wife_name" placeholder=" ">
                                                    <label>Wife Name</label>
                                                </div>
                                                <div class="floating-group age-field age-small">
                                                    <input type="number" name="wife_age" placeholder=" ">
                                                    <label>Age</label>
                                                </div>
                                            </div>
                                            <div class="floating-group">
                                                <input type="text" name="wife_qualification" placeholder=" ">
                                                <label>Qualification</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CHILDREN -->
                                <div id="childrenSection" class="children-section">
                                    <div class="children-top">
                                        <strong>Children Details</strong>
                                        <button type="button" class="btn btn-success btn-sm" onclick="addChildRow()">+
                                            Add Child</button>
                                    </div>

                                    <div class="children-header">
                                        <div>Name</div>
                                        <div>Qualification</div>
                                        <div>Location</div>
                                        <div>Married</div>
                                        <div>Spouse Name</div>
                                        <div>Action</div>
                                    </div>

                                    <div id="childrenRows"></div>
                                </div>

                                <div class="form-actions mt-4">
                                    <button type="button" class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-outline-primary">Save Lead</button>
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
    <!-- ========================= SCRIPT ========================= -->
    <!-- <script>
        document.addEventListener("DOMContentLoaded", () => {

            // ELEMENTS
            const marriedStatus = document.getElementById("marriedStatus");
            const wifeSection = document.getElementById("wifeSection");
            const hasChildren = document.getElementById("hasChildren");
            const childrenSection = document.getElementById("childrenSection");
            const childrenRows = document.getElementById("childrenRows");
            const occupationSelect = document.getElementById("occupationSelect");
            const occupationNameGroup = document.getElementById("occupationNameGroup");

            // MARRIED → SHOW WIFE
            marriedStatus.addEventListener("change", () => {
                wifeSection.style.display = marriedStatus.value === "1" ? "block" : "none";
            });

            // HAS CHILDREN → SHOW CHILDREN
            hasChildren.addEventListener("change", () => {
                if (hasChildren.value === "1") {
                    childrenSection.classList.add("show");
                    if (!childrenRows.children.length) addChildRow();
                } else {
                    childrenSection.classList.remove("show");
                    childrenRows.innerHTML = '';
                }
            });

            // OCCUPATION → SHOW OCCUPATION NAME
            occupationSelect.addEventListener("change", () => {
                const val = occupationSelect.value;
                occupationNameGroup.style.display = (val === "job" || val === "business") ? "block" : "none";
            });

            // ADD CHILD FUNCTION
            let childIndex = 0;
            window.addChildRow = function () {
                const row = document.createElement("div");
                row.className = "children-row";
                row.dataset.index = childIndex;

                row.innerHTML = `
            <input type="text" name="children[${childIndex}][name]" placeholder="Name" required>
            <input type="text" name="children[${childIndex}][qualification]" placeholder="Qualification">
            <input type="text" name="children[${childIndex}][location]" placeholder="Location">
            <select name="children[${childIndex}][married]" class="child-married">
                <option value="0">No</option>
                <option value="1">Yes</option>
            </select>
            <input type="text" name="children[${childIndex}][spouse_name]" class="spouse-input" placeholder="Spouse Name" disabled>
            <input type="number" name="children[${childIndex}][spouse_age]" class="spouse-age" placeholder="Spouse Age" disabled>
            <input type="text" name="children[${childIndex}][spouse_qualification]" class="spouse-qualification" placeholder="Spouse Qualification" disabled>
            <button type="button" class="btn btn-danger btn-sm">✕</button>
        `;

                const married = row.querySelector(".child-married");
                const spouseName = row.querySelector(".spouse-input");
                const spouseAge = row.querySelector(".spouse-age");
                const spouseQual = row.querySelector(".spouse-qualification");
                const removeBtn = row.querySelector(".btn-danger");

                married.addEventListener("change", () => {
                    const isMarried = married.value === "1";
                    spouseName.disabled = !isMarried;
                    spouseAge.disabled = !isMarried;
                    spouseQual.disabled = !isMarried;
                    if (!isMarried) {
                        spouseName.value = '';
                        spouseAge.value = '';
                        spouseQual.value = '';
                    }
                });

                removeBtn.addEventListener("click", () => row.remove());

                childrenRows.appendChild(row);
                childIndex++;
            };
        });
    </script> -->

    <script>
        document.addEventListener("DOMContentLoaded", () => {

            /* ===============================
               BASIC ELEMENTS
            ================================ */
            const marriedStatus = document.getElementById("marriedStatus");
            const wifeSection = document.getElementById("wifeSection");

            const hasChildren = document.getElementById("hasChildren");
            const childrenSection = document.getElementById("childrenSection");
            const childrenRows = document.getElementById("childrenRows");

            const occupationSelect = document.getElementById("occupationSelect");
            const occupationNameGroup = document.getElementById("occupationNameGroup");

            /* ===============================
               MARRIED → WIFE DETAILS
            ================================ */
            if (marriedStatus && wifeSection) {
                marriedStatus.addEventListener("change", () => {
                    wifeSection.style.display =
                        marriedStatus.value === "yes" ? "block" : "none";
                });
            }

            /* ===============================
               HAS CHILDREN → CHILD TABLE
            ================================ */
            if (hasChildren && childrenSection) {
                hasChildren.addEventListener("change", () => {
                    if (hasChildren.value === "yes") {
                        childrenSection.classList.add("show");
                        if (!childrenRows.children.length) addChildRow();
                    } else {
                        childrenSection.classList.remove("show");
                        childrenRows.innerHTML = "";
                    }
                });
            }

            /* ===============================
               OCCUPATION → OCCUPATION NAME
            ================================ */
            if (occupationSelect && occupationNameGroup) {
                occupationSelect.addEventListener("change", () => {
                    const value = occupationSelect.value;
                    if (value === "job" || value === "business") {
                        occupationNameGroup.style.display = "block";
                    } else {
                        occupationNameGroup.style.display = "none";
                    }
                });
            }

            /* ===============================
               ADD CHILD ROW
            ================================ */
            window.addChildRow = function () {
                const row = document.createElement("div");
                row.className = "children-row";

                row.innerHTML = `
      <input placeholder="Name">
      <input placeholder="Qualification">
      <input placeholder="Location">

      <select class="child-married">
        <option value="no">No</option>
        <option value="yes">Yes</option>
      </select>

      <input class="spouse-input" placeholder="Spouse Name" disabled>

      <button type="button" class="btn btn-danger btn-sm">✕</button>
    `;

                const married = row.querySelector(".child-married");
                const spouse = row.querySelector(".spouse-input");
                const removeBtn = row.querySelector(".btn-danger");

                married.addEventListener("change", () => {
                    spouse.disabled = married.value !== "yes";
                    spouse.value = "";
                });

                removeBtn.addEventListener("click", () => row.remove());

                childrenRows.appendChild(row);
            };

        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/frontend/home.blade.php ENDPATH**/ ?>