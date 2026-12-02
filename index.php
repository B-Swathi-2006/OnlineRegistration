
<?php
$submitted = false;
$error = "";
$data = [];
$photoPath = "";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = [
        "fullname" => trim($_POST["fullname"] ?? ""),
        "dob" => $_POST["dob"] ?? "",
        "gender" => $_POST["gender"] ?? "",
        "email" => trim($_POST["email"] ?? ""),
        "phone" => trim($_POST["phone"] ?? ""),
        "address" => trim($_POST["address"] ?? ""),
        "qualification" => $_POST["qualification"] ?? "",
        "college" => trim($_POST["college"] ?? ""),
        "course" => trim($_POST["course"] ?? "")
    ];

    foreach ($data as $value) {
        if ($value === "") {
            $error = "Please fill in all the required fields.";
            break;
        }
    }

    if (!$error && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }

    if (!$error && !preg_match('/^[0-9]{10}$/', $data["phone"])) {
        $error = "Please enter a valid 10-digit phone number.";
    }

    if (!$error) {
        if (!isset($_FILES["photo"]) ||
            $_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {

            $error = "Please upload your photograph.";

        } elseif ($_FILES["photo"]["size"] > 2 * 1024 * 1024) {

            $error = "Photograph must be smaller than 2 MB.";

        } else {

            $image = getimagesize($_FILES["photo"]["tmp_name"]);

            $types = [
                IMAGETYPE_JPEG => "jpg",
                IMAGETYPE_PNG => "png"
            ];

            if ($image === false || !isset($types[$image[2]])) {

                $error = "Only valid JPG and PNG photographs are allowed.";

            } else {

                $folder = __DIR__ . "/uploads/";

                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }

                $filename = bin2hex(random_bytes(16)) . "." . $types[$image[2]];

                if (move_uploaded_file(
                    $_FILES["photo"]["tmp_name"],
                    $folder . $filename
                )) {
                    $photoPath = "uploads/" . $filename;
                    $submitted = true;
                } else {
                    $error = "Unable to upload photograph. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Registration Portal</title>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

:root {
    --primary: #6254df;
    --secondary: #9275ee;
    --dark: #242449;
    --light: #f5f4ff;
    --muted: #777792;
    --border: #e8e7f3;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    color: var(--dark);
    background: #f2f0ff;
    overflow-x: hidden;
}

/* Animated background */

.background {
    position: fixed;
    inset: 0;
    z-index: -1;
    overflow: hidden;
    background: linear-gradient(135deg, #e9e7ff, #f5f2ff, #e4f0ff);
}

.circle {
    position: absolute;
    border-radius: 50%;
    filter: blur(2px);
    opacity: .5;
    animation: float 9s ease-in-out infinite alternate;
}

.circle.one {
    width: 300px;
    height: 300px;
    background: #b5a7ff;
    top: -100px;
    left: -80px;
}

.circle.two {
    width: 250px;
    height: 250px;
    background: #a8d8ff;
    bottom: -70px;
    right: -60px;
    animation-delay: 2s;
}

.circle.three {
    width: 130px;
    height: 130px;
    background: #e9b9ff;
    top: 45%;
    right: 8%;
    animation-delay: 1s;
}

@keyframes float {
    from {
        transform: translate(0, 0) rotate(0deg);
    }
    to {
        transform: translate(30px, -35px) rotate(20deg);
    }
}

/* Navigation bar */

.navbar {
    width: 100%;
    padding: 20px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255,255,255,.75);
    backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(255,255,255,.8);
}

.logo {
    font-family: 'Outfit', sans-serif;
    font-size: 23px;
    font-weight: 800;
    color: var(--primary);
}

.logo span {
    color: var(--dark);
}

.nav-tag {
    padding: 8px 16px;
    border-radius: 30px;
    background: #eeeaff;
    color: #6254df;
    font-size: 12px;
    font-weight: 700;
}

/* Main layout */

.page-wrapper {
    max-width: 1050px;
    margin: 45px auto;
    padding: 0 20px;
}

.intro {
    text-align: center;
    margin-bottom: 30px;
    animation: fadeDown .8s ease;
}

.intro .tag {
    display: inline-block;
    background: #e6e1ff;
    color: #6254df;
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

.intro h1 {
    font-family: 'Outfit', sans-serif;
    font-size: clamp(30px, 5vw, 43px);
    font-weight: 800;
    color: #28264e;
    margin-bottom: 10px;
}

.intro h1 span {
    color: #725de3;
}

.intro p {
    color: var(--muted);
    font-size: 15px;
}

@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(-25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Main card */

.container {
    background: rgba(255,255,255,.94);
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 25px 70px rgba(65,55,140,.13);
    animation: cardEnter .8s ease;
    position: relative;
    overflow: hidden;
}

.container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    height: 6px;
    width: 100%;
    background: linear-gradient(90deg, #6254df, #bd82f4, #54b5ed);
}

@keyframes cardEnter {
    from {
        opacity: 0;
        transform: translateY(35px) scale(.98);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Progress bar */

.progress-area {
    margin-bottom: 35px;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 13px;
    font-weight: 700;
}

.progress-info span:last-child {
    color: var(--primary);
}

.progress-track {
    width: 100%;
    height: 8px;
    background: #ecebfa;
    border-radius: 20px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    width: 0%;
    border-radius: 20px;
    background: linear-gradient(90deg, #6254df, #b17aee);
    transition: width .4s ease;
}

/* Section headings */

.section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin: 30px 0 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border);
}

.section-icon {
    width: 43px;
    height: 43px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    background: #eeeaff;
    font-size: 21px;
}

.section-heading h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 19px;
    color: #302e5b;
}

.section-heading p {
    font-size: 12px;
    color: #9291a9;
    margin-top: 3px;
}

/* Form grid */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    animation: fadeDown .5s ease both;
}

.full-width {
    grid-column: 1 / -1;
}

label {
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 9px;
    color: #484765;
}

input, select, textarea {
    width: 100%;
    padding: 14px 15px;
    border: 1.5px solid #e5e4ef;
    background: #fafaff;
    border-radius: 11px;
    font-family: inherit;
    font-size: 14px;
    color: #34334f;
    outline: none;
    transition: all .3s ease;
}

input::placeholder, textarea::placeholder {
    color: #aaa9bb;
}

input:focus, select:focus, textarea:focus {
    border-color: #7968e6;
    background: white;
    box-shadow: 0 0 0 4px rgba(110,92,220,.12);
    transform: translateY(-2px);
}

textarea {
    resize: vertical;
    min-height: 100px;
}

/* File upload */

.upload-box {
    border: 2px dashed #c9c1f5;
    border-radius: 15px;
    padding: 25px;
    text-align: center;
    background: #faf9ff;
    transition: .3s ease;
}

.upload-box:hover {
    border-color: #7662df;
    background: #f2efff;
}

.upload-icon {
    font-size: 34px;
    margin-bottom: 10px;
}

.upload-box p {
    color: #686585;
    font-size: 13px;
    margin-bottom: 12px;
}

.upload-box input {
    border: none;
    background: transparent;
    padding: 8px;
    cursor: pointer;
}

#photoPreview {
    display: none;
    width: 115px;
    height: 130px;
    object-fit: cover;
    border-radius: 12px;
    border: 3px solid #7968e6;
    margin: 15px auto 0;
    animation: photoShow .4s ease;
}

@keyframes photoShow {
    from {
        opacity: 0;
        transform: scale(.7);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Buttons */

.button-group {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

button {
    padding: 15px 22px;
    border: none;
    border-radius: 11px;
    cursor: pointer;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    transition: all .3s ease;
}

.submit-btn {
    flex: 2;
    color: white;
    background: linear-gradient(110deg, #6254df, #9674ed);
    box-shadow: 0 8px 20px rgba(100,80,210,.23);
}

.submit-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 25px rgba(100,80,210,.32);
}

.reset-btn {
    flex: 1;
    background: #f0eff7;
    color: #62617d;
}

.reset-btn:hover {
    background: #e4e1f5;
    transform: translateY(-3px);
}

/* Error and success messages */

.error, .success {
    padding: 16px;
    border-radius: 12px;
    margin: 20px 0;
    text-align: center;
    font-size: 14px;
    animation: fadeDown .5s ease;
}

.error {
    color: #b42335;
    background: #fff0f1;
    border: 1px solid #ffd4d8;
}

.success {
    color: #137b50;
    background: #e8fff3;
    border: 1px solid #bcebd1;
}

/* Successful submission */

.success-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    margin: 15px auto 20px;
    background: #e4fff0;
    color: #1ba56b;
    font-size: 45px;
    animation: pop .7s ease;
}

@keyframes pop {
    0% { transform: scale(.2); opacity: 0; }
    70% { transform: scale(1.15); }
    100% { transform: scale(1); opacity: 1; }
}

.details {
    margin-top: 25px;
}

.details p {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 49px;
    padding: 15px 20px;
    border-bottom: 1px solid #eeedf5;
    color: #55546d;
    font-size: 14px;
    overflow-wrap: anywhere;
}

.details p:nth-child(odd) {
    background: #faf9ff;
}

/* Labels stay on the left */
.details strong {
    color: #49428f;
    text-align: left;
    min-width: 0;
}

/* Values stay exactly at the center of each row */
.details p span {
    position: absolute;
    left: 50%;
    transform: none;
    width: auto;
    text-align: left;
}

/* Mobile responsive */
@media (max-width: 650px) {
    .details p {
        padding: 15px 8px;
    }

    .details strong {
        font-size: 12px;
        max-width: 45%;
    }

    .details p span {
        left: 50%;
        width: 48%;
        font-size: 12px;
    }
}

.photo {
    width: 140px;
    height: 165px;
    display: block;
    margin: 20px auto;
    border-radius: 15px;
    object-fit: cover;
    border: 4px solid #8a75e9;
    box-shadow: 0 10px 25px rgba(90,70,170,.2);
}

.footer {
    text-align: center;
    color: #88869e;
    font-size: 12px;
    margin-top: 25px;
    padding-bottom: 15px;
}

/* Responsive design */

@media(max-width: 650px) {

    .navbar {
        padding: 17px 5%;
    }

    .page-wrapper {
        margin: 25px auto;
        padding: 0 12px;
    }

    .container {
        padding: 24px 18px;
        border-radius: 17px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .full-width {
        grid-column: auto;
    }

    .button-group {
        flex-direction: column;
    }

    .details p {
        flex-direction: column;
        gap: 6px;
    }

    .details strong {
        min-width: auto;
    }
}

/* Print */

@media print {

    body {
        background: white;
    }

    .background, .navbar, .intro, .footer {
        display: none !important;
    }

    .page-wrapper {
        margin: 0;
        max-width: 100%;
        padding: 0;
    }

    .container {
        box-shadow: none;
        border: none;
        padding: 15px;
        animation: none;
    }

    .container::before {
        display: none;
    }

    .no-print {
        display: none !important;
    }

    .details p {
        background: white !important;
    }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }


</style>
</head>

<body>

<div class="background">
    <div class="circle one"></div>
    <div class="circle two"></div>
    <div class="circle three"></div>
</div>

<!-- Navigation -->

<nav class="navbar no-print">
    <div class="logo">Edu<span>Portal.</span></div>
   
</nav>

<div class="page-wrapper">

    <!-- Introduction -->

    <div class="intro">
        <div class="tag">WELCOME TO OUR PORTAL</div>
        <p>Complete your application with your personal and educational details.</p>
    </div>

    <div class="container">

    <?php if ($submitted): ?>

        <!-- SUCCESS PAGE -->

        <div class="success-icon">✓</div>

        <h1 style="text-align:center;font-family:Outfit;color:#29274e;">
            Application Submitted!
        </h1>

        <p class="success">
         Your registration has been completed successfully.
        </p>

        <div class="section-heading">
            <div class="section-icon">🎓</div>
            <div>
                <h2 style="border:0;padding:0;margin:0;">Applicant Information</h2>
                <p>Your submitted registration details</p>
            </div>
        </div>

        <img src="<?php echo e($photoPath); ?>"
             class="photo"
             alt="Applicant photograph">

        <div class="details">

            <p><strong>Full Name</strong><span><?php echo e($data["fullname"]); ?></span></p>
            <p><strong>Date of Birth</strong><span><?php echo e($data["dob"]); ?></span></p>
            <p><strong>Gender</strong><span><?php echo e($data["gender"]); ?></span></p>
            <p><strong>Email Address</strong><span><?php echo e($data["email"]); ?></span></p>
            <p><strong>Phone Number</strong><span><?php echo e($data["phone"]); ?></span></p>
            <p><strong>Address</strong><span><?php echo nl2br(e($data["address"])); ?></span></p>
            <p><strong>Qualification</strong><span><?php echo e($data["qualification"]); ?></span></p>
            <p><strong>College / Institution</strong><span><?php echo e($data["college"]); ?></span></p>
            <p><strong>Course</strong><span><?php echo e($data["course"]); ?></span></p>

        </div>

        <div class="button-group no-print">

            <button class="submit-btn"
                    onclick="window.print()">
                🖨 Print Application
            </button>

            <button class="reset-btn"
                    onclick="window.location.href='index.php'">
                + New Registration
            </button>

        </div>

    <?php else: ?>

        <!-- REGISTRATION FORM -->

        <div class="progress-area no-print">

            <div class="progress-info">
                <span>Application Progress</span>
                <span id="progressText">0% Completed</span>
            </div>

            <div class="progress-track">
                <div class="progress-fill" id="progressFill"></div>
            </div>

        </div>

        <?php if ($error): ?>
            <div class="error">⚠ <?php echo e($error); ?></div>
        <?php endif; ?>

        <form id="registrationForm"
              method="POST"
              enctype="multipart/form-data">

            <!-- PERSONAL INFORMATION -->

            <div class="section-heading">
                <div class="section-icon">👤</div>
                <div>
                    <h2>Personal Information</h2>
                    <p>Tell us a little about yourself</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="fullname"
                           placeholder="Enter your full name"
                           value="<?php echo e($data["fullname"] ?? ""); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Date of Birth *</label>
                    <input type="date" name="dob"
                           value="<?php echo e($data["dob"] ?? ""); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Gender *</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <?php foreach (["Male","Female","Other"] as $g): ?>
                            <option value="<?php echo e($g); ?>"
                                <?php echo (($data["gender"] ?? "") === $g) ? "selected" : ""; ?>>
                                <?php echo e($g); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email"
                           placeholder="example@gmail.com"
                           value="<?php echo e($data["email"] ?? ""); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone"
                           placeholder="10-digit mobile number"
                           pattern="[0-9]{10}"
                           maxlength="10"
                           value="<?php echo e($data["phone"] ?? ""); ?>"
                           required>
                </div>

                <div class="form-group full-width">
                    <label>Residential Address *</label>
                    <textarea name="address"
                              placeholder="Enter your complete address"
                              required><?php echo e($data["address"] ?? ""); ?></textarea>
                </div>

            </div>

            <!-- EDUCATIONAL INFORMATION -->

            <div class="section-heading">
                <div class="section-icon">🎓</div>
                <div>
                    <h2>Educational Information</h2>
                    <p>Provide your academic details</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Qualification *</label>
                    <select name="qualification" required>
                        <option value="">Select Qualification</option>

                        <?php foreach (["SSLC","PUC","Diploma","Degree","Post Graduation"] as $q): ?>
                            <option value="<?php echo e($q); ?>"
                                <?php echo (($data["qualification"] ?? "") === $q) ? "selected" : ""; ?>>
                                <?php echo e($q); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Course *</label>
                    <input type="text" name="course"
                           placeholder="e.g. Computer Science"
                           value="<?php echo e($data["course"] ?? ""); ?>"
                           required>
                </div>

                <div class="form-group full-width">
                    <label>College / Institution Name *</label>
                    <input type="text" name="college"
                           placeholder="Enter your institution name"
                           value="<?php echo e($data["college"] ?? ""); ?>"
                           required>
                </div>

            </div>

            <!-- PHOTO UPLOAD -->

            <div class="section-heading">
                <div class="section-icon">📷</div>
                <div>
                    <h2>Profile Photograph</h2>
                    <p>Upload your recent photograph</p>
                </div>
            </div>

            <div class="upload-box">

                <div class="upload-icon">☁️</div>

                <p>Choose your photograph (JPG or PNG, maximum 2 MB)</p>

                <input type="file" name="photo" id="photo"
                       accept=".jpg,.jpeg,.png"
                       required>

                <img id="photoPreview" alt="Selected photograph preview">

            </div>

            <!-- BUTTONS -->

            <div class="button-group">

                <button type="submit" class="submit-btn">
                    Submit Application &nbsp; →
                </button>

                <button type="reset" class="reset-btn">
                    Clear Form
                </button>

            </div>

        </form>

    <?php endif; ?>

    </div>

    <div class="footer no-print">
        © 2026 EduPortal | Online Student Registration System
    </div>

</div>

<script>

$(document).ready(function() {

    // Update progress bar

    function updateProgress() {

        let fields = $("#registrationForm")
            .find("input[required], select[required], textarea[required]");

        let completed = 0;

        fields.each(function() {

            if (this.type === "file") {
                if (this.files.length > 0) completed++;
            } else if ($(this).val().trim() !== "") {
                completed++;
            }

        });

        let percentage = Math.round((completed / fields.length) * 100);

        $("#progressFill").css("width", percentage + "%");
        $("#progressText").text(percentage + "% Completed");
    }

    $("#registrationForm").on("input change", "input, select, textarea", updateProgress);

    // Photo preview

    $("#photo").on("change", function() {

        let file = this.files[0];

        if (!file) {
            $("#photoPreview").hide();
            return;
        }

        if (!["image/jpeg", "image/png"].includes(file.type)) {
            alert("Please select a JPG or PNG image.");
            this.value = "";
            $("#photoPreview").hide();
            updateProgress();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert("Photo must be smaller than 2 MB.");
            this.value = "";
            $("#photoPreview").hide();
            updateProgress();
            return;
        }

        let reader = new FileReader();

        reader.onload = function(event) {
            $("#photoPreview").attr("src", event.target.result).fadeIn(400);
        };

        reader.readAsDataURL(file);

        updateProgress();

    });

    // Form submission confirmation

    $("#registrationForm").on("submit", function(event) {

        let phone = $("input[name='phone']").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        let photo = $("#photo")[0].files[0];

        if (!photo) {
            alert("Please upload your photograph.");
            event.preventDefault();
            return;
        }

        if (!confirm("Are you sure you want to submit your application?")) {
            event.preventDefault();
        }

    });

    // Reset progress and preview

    $("#registrationForm").on("reset", function() {

        setTimeout(function() {
            $("#photoPreview").hide().attr("src", "");
            updateProgress();
        }, 10);

    });

});

</script>

</body>
</html>
