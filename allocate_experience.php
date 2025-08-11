<?php
$allocation_result = "";
$faculty_names = [];
$experience = [];
$subject = "";
$preferences = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $faculty_names = $_POST['faculty_names'] ?? [];
    $experience = $_POST['experience'] ?? [];
    $subject = trim(string: $_POST['subject'] ?? "");
    $preferences = $_POST['preferences'] ?? [];

    // Build faculty data (name => experience)
    $faculty_data = [];
    for ($i = 0; $i < count(value: $faculty_names); $i++) {
        $name = trim(string: $faculty_names[$i]);
        $exp = (int)$experience[$i];
        if ($name !== "" && $exp >= 0) {
            $faculty_data[$name] = $exp;
        }
    }

    if (empty($faculty_data)) {
        $allocation_result = "Please enter at least one faculty with experience.";
    } elseif ($subject === "") {
        $allocation_result = "Please enter the subject.";
    } elseif (empty($preferences)) {
        $allocation_result = "No faculty selected to teach the subject.";
    } else {
        // Find faculty who want to teach the subject (checked checkbox)
        $applicants = [];
        foreach ($faculty_data as $fname => $exp) {
            if (in_array(needle: $fname, haystack: $preferences)) {
                $applicants[$fname] = $exp;
            }
        }

        if (empty($applicants)) {
            $allocation_result = "No faculty chose to teach the subject.";
        } else {
            // Find faculty with lowest experience
            asort(array: $applicants);
            $lowest_exp_faculty = key(array: $applicants);
            $allocation_result = "<h3>Subject '<b>" . htmlspecialchars(string: $subject) . "</b>' assigned to faculty: <b>" . htmlspecialchars(string: $lowest_exp_faculty) . "</b> (Experience: " . $applicants[$lowest_exp_faculty] . ")</h3>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Faculty Subject Allocation</title>
</head>
<body>

<h2>Allocate One Subject to Faculty with Lowest Experience Who Wants It</h2>

<form method="POST" action="">
    <h3>Enter Faculty and Experience</h3>
    <div id="faculty-list">
        <?php
        // Show 3 input rows by default
        for ($i = 0; $i < 3; $i++) {
            $fname = $faculty_names[$i] ?? "";
            $fexp = $experience[$i] ?? "";
            echo '<div>';
            echo 'Name: <input type="text" name="faculty_names[]" value="' . htmlspecialchars(string: $fname) . '" required> ';
            echo 'Experience: <input type="number" name="experience[]" min="0" value="' . htmlspecialchars(string: $fexp) . '" required>';
            echo '</div>';
        }
        ?>
    </div>

    <h3>Enter Subject</h3>
    <input type="text" name="subject" value="<?php echo htmlspecialchars(string: $subject); ?>" required>

    <h3>Select Faculty who want to teach this subject</h3>
    <div id="preferences">
        <?php
        foreach ($faculty_names as $fname) {
            $fname = trim(string: $fname);
            if ($fname === "") continue;

            $checked = "";
            if (isset($preferences) && is_array(value: $preferences) && in_array(needle: $fname, haystack: $preferences)) {
                $checked = "checked";
            }

            echo '<label>';
            echo '<input type="checkbox" name="preferences[]" value="' . htmlspecialchars(string: $fname) . '" ' . $checked . '>';
            echo htmlspecialchars(string: $fname);
            echo '</label><br>';
        }
        ?>
    </div>

    <br>
    <button type="submit">Allocate Subject</button>
</form>

<hr>

<div>
    <?php
    if ($allocation_result !== "") {
        echo $allocation_result;
    }
    ?>
</div>

</body>
</html>
