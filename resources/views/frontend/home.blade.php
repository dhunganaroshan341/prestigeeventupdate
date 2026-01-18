<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Prestige Events | Form For Directory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('design/prestige_frontend/style.css') }}">
    <link rel="stylesheet" href="{{ asset('design/prestige_frontend/form.css') }}">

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
                    <img src="{{ asset('design/prestige_frontend/logo.png') }}" class="navbar-logo"
                        alt="Prestige Events">
                    <div>
                        <div class="brand-title">Prestige Events</div>
                        <div class="brand-subtitle">सामाजिक दायित्व हाम्रो एकता</div>
                    </div>
                </a>

                <div class="ms-auto d-flex align-items-center gap-3">
                    <!-- Desktop only -->
                    <a href="{{ asset('design/prestige_frontend/event-proposal.pdf') }}" target="_blank"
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

        <x-session-success />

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
                            <a href="{{asset('design/prestige_frontend/event-proposal.pdf')}}" target="_blank"
                                class="mobile-brochure-btn">
                                <i class="bi bi-file-earmark-text"></i> Brochure
                            </a>
                        </div>
                    </div>

                    <!-- RIGHT -->
                    <div class="col-lg-6 hero-image">
                        <img src="{{asset('design/prestige_frontend/hero2.png')}}" alt="Prestige Events">
                    </div>

                </div>

            </div>
        </section>

    </div>

    <!-- ========================= Provide Entry MODAL ========================= -->
    <!-- ========================= Provide Entry MODAL ========================= -->
    <div class="modal fade" id="addLeadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content modal-glass">

                <!-- Close button -->
                <button class="modal-close-btn" data-bs-dismiss="modal">&times;</button>

                <div class="modal-body p-0">
                    <div class="modern-form-container">

                        <!-- LEFT PANEL -->
                        <div class="glass form-left">
                            <img src="cover.png" alt="Create Lead">
                        </div>

                        <!-- RIGHT PANEL -->
                        <div class="glass form-right">
                            <h1>Create Lead</h1>
                            <p class="mb-4">Modern & interactive lead capture</p>

                            <form method="POST" action="{{ route('leads.store') }}" class="needs-validation" novalidate>
                                @csrf

                                <!-- ================= TWO COLUMN WITH DIVIDER ================= -->
                                <div class="right-two-col">

                                    <!-- LEFT COLUMN -->
                                    <div class="right-col left-divider-col">
                                        <h5>Lead Information</h5>

                                        <!-- Full Name -->
                                        <div class="floating-group">
                                            <input type="text" name="name" placeholder=" " required>
                                            <label>Full Name</label>
                                        </div>

                                        <!-- Phone -->
                                        <div class="floating-group">
                                            <input type="text" name="phone" placeholder=" " required>
                                            <label>Phone Number</label>
                                        </div>

                                        <!-- Occupation Type -->
                                        <div class="floating-group">
                                            <select name="occupation_type" id="occupationSelect">
                                                <option value="">Select</option>
                                                <option value="job">Job</option>
                                                <option value="business">Business</option>
                                            </select>
                                            <label>Occupation</label>
                                        </div>

                                        <!-- Occupation Name -->
                                        <div class="floating-group" id="occupationNameGroup" style="display:none;">
                                            <input type="text" name="occupation_name" placeholder=" ">
                                            <label>Occupation Name</label>
                                        </div>

                                        <!-- Has Children -->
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

                                        <!-- Father -->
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

                                        <!-- Mother -->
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

                                        <!-- Married Status -->
                                        <div class="floating-group">
                                            <select name="married_status" id="marriedStatus">
                                                <option value="0">No</option>
                                                <option value="1">Yes</option>
                                            </select>
                                            <label>Married Status</label>
                                        </div>

                                        <!-- Wife Section -->
                                        <div id="wifeSection" style="display:none;">
                                            <h6 class="mt-3">Wife Details</h6>

                                            <!-- Wife Name & Age -->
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

                                            <!-- Wife Qualification -->
                                            <div class="floating-group">
                                                <input type="text" name="wife_qualification" placeholder=" ">
                                                <label>Qualification</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- ================= END TWO COLUMN ================= -->

                                <!-- ================= CHILDREN ================= -->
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

                                <!-- ACTIONS -->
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
    <script>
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
    </script>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>