<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Lead Form Demo</title>
    <style>
        .hidden {
            display: none;
        }

        .children-row {
            margin-bottom: 10px;
            border: 1px solid #ccc;
            padding: 10px;
        }

        .children-row input,
        .children-row select {
            margin: 2px;
        }
    </style>
</head>

<body>
    <h2>Lead Form Demo</h2>

    <!-- Success Message -->
    @if(session('success'))
    <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
        {{ session('success') }}
    </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
    <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
        {{ session('error') }}
    </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
    <div style="background-color: #fff3cd; color: #856404; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form id="leadForm" action="{{ route('leads.store') }}" method="POST">
        @csrf

        <!-- Lead Info -->
        <h3>Lead Info</h3>
        <input type="text" name="name" placeholder="Name" required><br>
        <input type="text" name="qualification" placeholder=" qualification" required><br>
        <input type="text" name="address" placeholder=" Address" required><br>
        <input type="email" name="email" placeholder="Email"><br>
        <input type="number" name="phone" placeholder="Phone" required><br>
        <input type="number" name="age" placeholder="Age"><br>

        <!-- Lead Occupation -->
        <h3>Occupation</h3>
        <select id="occupationType" name="occupation_type">
            <option value="" hidden>Select Type</option>
            <option value="job">Job</option>
            <option value="business">Business</option>
        </select><br>
        <input type="text" id="occupationName" name="occupation_name" placeholder="Job / Business Name"
            class="hidden"><br>

        <!-- Parent Info -->
        <h3>Parent Info</h3>
        <input type="text" name="father_name" placeholder="Father Name"><br>
        <input type="number" name="father_age" placeholder="Father Age"><br>
        <input type="text" name="mother_name" placeholder="Mother Name"><br>
        <input type="number" name="mother_age" placeholder="Mother Age"><br>

        <!-- Married Status -->
        <h3>Married Status</h3>
        <select id="marriedStatus" name="married_status" required>
            <option value="" hidden>Select Married Status</option>
            <option value="0">Single</option>
            <option value="1">Married</option>
        </select><br>

        <!-- Wife Info -->
        <div id="wifeFields" class="hidden">
            <input type="text" name="wife_name" placeholder="Wife Name"><br>
            <input type="number" name="wife_age" placeholder="Wife Age"><br>
            <input type="text" name="wife_qualification" placeholder="Wife Qualification"><br>
        </div>

        <!-- Children Section -->
        <div id="childrenSection" class="hidden">
            <h3>Children</h3>
            <button type="button" onclick="addChild()">+ Add Child</button>
            <div id="childrenRows"></div>
        </div>

        <br>
        <button type="submit">Submit</button>
    </form>

    <script>
        let childIndex = 0;

        const marriedStatus = document.getElementById("marriedStatus");
        const wifeFields = document.getElementById("wifeFields");
        const childrenSection = document.getElementById("childrenSection");
        const childrenRows = document.getElementById("childrenRows");
        const occupationType = document.getElementById("occupationType");
        const occupationName = document.getElementById("occupationName");

        // Show occupation name if type selected
        occupationType.addEventListener("change", () => {
            if (occupationType.value) {
                occupationName.classList.remove("hidden");
            } else {
                occupationName.classList.add("hidden");
                occupationName.value = "";
            }
        });

        // Married toggle → wife & children
        marriedStatus.addEventListener("change", () => {
            const isMarried = marriedStatus.value === "1";
            wifeFields.classList.toggle("hidden", !isMarried);
            childrenSection.classList.toggle("hidden", !isMarried);
        });

        // Add child function
        function addChild() {
            const row = document.createElement("div");
            row.className = "children-row";
            row.dataset.index = childIndex;

            row.innerHTML = `
                Gender:
                <select class="child-gender">
                    <option value="" hidden>Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select><br>
                Name: <input type="text" class="child-name" name="children[${childIndex}][name]" required><br>
                Age: <input type="number" class="child-age" name="children[${childIndex}][age]"><br>
                Location: <input type="text" class="child-location" name="children[${childIndex}][location]"><br>
                Qualification: <input type="text" class="child-qualification" name="children[${childIndex}][qualification]"><br>
                Married:
                <select class="child-married">
                    <option value="" hidden>Select Married?</option>
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select><br>
                Spouse Name: <input type="text" class="child-spouse-name" name="children[${childIndex}][spouse_name]" disabled><br>
                Spouse Age: <input type="number" class="child-spouse-age" name="children[${childIndex}][spouse_age]" disabled><br>
                Spouse Qualification: <input type="text" class="child-spouse-qualification" name="children[${childIndex}][spouse_qualification]" disabled><br>
                <button type="button" onclick="this.parentElement.remove()">Remove</button>
            `;

            const gender = row.querySelector(".child-gender");
            const married = row.querySelector(".child-married");
            const locationInput = row.querySelector(".child-location");
            const qualInput = row.querySelector(".child-qualification");
            const spouseName = row.querySelector(".child-spouse-name");
            const spouseAge = row.querySelector(".child-spouse-age");
            const spouseQual = row.querySelector(".child-spouse-qualification");

            // Gender logic
            gender.addEventListener("change", () => {
                if (gender.value === "female") {
                    married.disabled = false;
                    married.value = "";
                    spouseName.disabled = true;
                    spouseAge.disabled = true;
                    spouseQual.disabled = true;
                    locationInput.disabled = false;
                    qualInput.disabled = false;
                } else {
                    married.disabled = false;
                    spouseName.disabled = true;
                    spouseAge.disabled = true;
                    spouseQual.disabled = true;
                    locationInput.disabled = false;
                    qualInput.disabled = false;
                }
            });

            // Married logic
            married.addEventListener("change", () => {
                if (gender.value === "female") {
                    if (married.value === "1") {
                        locationInput.disabled = true;
                        qualInput.disabled = true;
                    } else {
                        locationInput.disabled = false;
                        qualInput.disabled = false;
                    }
                    spouseName.disabled = true;
                    spouseAge.disabled = true;
                    spouseQual.disabled = true;
                } else {
                    const isMarried = married.value === "1";
                    spouseName.disabled = !isMarried;
                    spouseAge.disabled = !isMarried;
                    spouseQual.disabled = !isMarried;
                }
            });

            childrenRows.appendChild(row);
            childIndex++;
        }
    </script>
</body>

</html>