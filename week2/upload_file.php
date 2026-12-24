<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $position = $_POST["position"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $education = $_POST["education"] ?? "";
    $skills = $_POST["skills"] ?? [];
    $experience = $_POST["experience"] ?? "";
    $coverLetter = $_POST["cover_letter"] ?? "";

    $message = "Application Submitted Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Form</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        h3 {
            color: #2563eb;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            font-weight: bold;
        }

        select,
        textarea,
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .options {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .options label {
            font-weight: normal;
            margin: 5px 0;
        }

        input[type="file"] {
            margin-top: 8px;
            width: 100%;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Job Application Form</h2>

    <?php if ($message != ""): ?>
        <div class="success">
            <?= htmlspecialchars($message) ?>
        </div>

        <h3>Application Details</h3>

        <p><b>Position:</b>
            <?= htmlspecialchars($position) ?>
        </p>

        <p><b>Gender:</b>
            <?= htmlspecialchars($gender) ?>
        </p>

        <p><b>Education Level:</b>
            <?= htmlspecialchars($education) ?>
        </p>

        <p><b>Skills:</b>
            <?= htmlspecialchars(implode(", ", $skills)) ?>
        </p>

        <p><b>Years of Experience:</b>
            <?= htmlspecialchars($experience) ?>
        </p>

        <p><b>Cover Letter:</b>
            <?= nl2br(htmlspecialchars($coverLetter)) ?>
        </p>

    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label for="position">Position Applied For *</label>

        <select name="position" id="position" required>
            <option value="">Select Position</option>
            <option value="Web Developer">Web Developer</option>
            <option value="PHP Developer">PHP Developer</option>
            <option value="Frontend Developer">Frontend Developer</option>
            <option value="Backend Developer">Backend Developer</option>
            <option value="IT Support">IT Support</option>
        </select>

        <label>Gender *</label>

        <div class="options">
            <label>
                <input type="radio" name="gender"
                       value="Male" required>
                Male
            </label>

            <label>
                <input type="radio" name="gender"
                       value="Female">
                Female
            </label>
        </div>

        <label for="education">Education Level *</label>

        <select name="education" id="education" required>
            <option value="">Select Education</option>
            <option value="High School">High School</option>
            <option value="Diploma">Diploma</option>
            <option value="Bachelor Degree">Bachelor Degree</option>
            <option value="Master Degree">Master Degree</option>
        </select>

        <label>Skills</label>

        <div class="options">
            <label>
                <input type="checkbox" name="skills[]" value="PHP">
                PHP
            </label>

            <label>
                <input type="checkbox" name="skills[]" value="HTML">
                HTML
            </label>

            <label>
                <input type="checkbox" name="skills[]" value="CSS">
                CSS
            </label>

            <label>
                <input type="checkbox" name="skills[]" value="JavaScript">
                JavaScript
            </label>
        </div>

        <label for="experience">Years of Experience</label>

        <input type="number" name="experience"
               id="experience" min="0" max="60" value="0">

        <label for="cover_letter">Cover Letter</label>

        <textarea name="cover_letter" id="cover_letter"
                  rows="5"
                  placeholder="Write your cover letter here..."></textarea>

        <h3>Upload Documents</h3>

        <label for="cv">CV (PDF, DOC, maximum 1 MB) *</label>

        <input type="file" name="cv" id="cv"
               accept=".pdf,.doc,.docx" required>

        <label for="certificates">
            Certificates (PDF, JPG, PNG, maximum 1 MB)
        </label>

        <input type="file" name="certificates"
               id="certificates"
               accept=".pdf,.jpg,.jpeg,.png">

        <button type="submit">Submit Application</button>

    </form>

</div>

</body>
</html>