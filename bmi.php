<?php
// bmi.php

function sanitize($v) {
    return trim(htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE));
}

$height = $_POST['height'] ?? '';
$weight = $_POST['weight'] ?? '';
$heightUnit = $_POST['heightUnit'] ?? 'cm';
$weightUnit = $_POST['weightUnit'] ?? 'kg';
$email = $_POST['email'] ?? '';
$sendEmail = isset($_POST['sendEmail']) && $_POST['sendEmail'] === 'yes';

$height = sanitize($height);
$weight = sanitize($weight);
$email = sanitize($email);

$errors = [];
if ($height === '') {
    $errors[] = 'Height is required.';
} elseif (!is_numeric($height) || floatval($height) <= 0) {
    $errors[] = 'Height must be a positive number.';
}
if ($weight === '') {
    $errors[] = 'Weight is required.';
} elseif (!is_numeric($weight) || floatval($weight) <= 0) {
    $errors[] = 'Weight must be a positive number.';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'E-mail address is invalid.';
}

if (!empty($errors)) {
    echo '<h1>Validation Error</h1><ul>';
    foreach ($errors as $err) {
        echo '<li>' . $err . '</li>';
    }
    echo '</ul>';
    echo '<p><a href="BMI.html">Back to BMI form</a></p>';
    exit;
}

$h = floatval($height);
$w = floatval($weight);

// convert to standard cm/kg
if ($heightUnit === 'in') {
    $h = $h * 2.54;
}
if ($weightUnit === 'lb') {
    $w = $w * 0.45359237;
}

// cm to m
$h_m = $h / 100;
$bmi = $w / ($h_m * $h_m);
$bmi_display = round($bmi, 1);

if ($bmi < 18.5) {
    $category = 'Underweight';
} elseif ($bmi < 25) {
    $category = 'Normal weight';
} elseif ($bmi < 30) {
    $category = 'Overweight';
} else {
    $category = 'Obese';
}

$detail = "Your BMI suggests that you have a reasonable weight.";
if ($bmi < 18.5) {
    $detail = 'You are underweight. Consider eating more nutrient-dense food.';
} elseif ($bmi < 25) {
    $detail = 'Your BMI suggests that you have a reasonable weight.';
} elseif ($bmi < 30) {
    $detail = 'You are overweight. Consider regular exercise and a balanced diet.';
} else {
    $detail = 'You are obese. Please consult a healthcare provider.';
}

$mail_sent = false;
if ($sendEmail) {
    if ($email === '') {
        // Checkbox selected but no email address provided
        $mail_error = 'Please provide an e-mail address to send BMI results.';
    } else {
        $mail_body = "Your BMI result:\n\n" .
            "BMI value: $bmi_display\n" .
            "Category: $category\n" .
            "$detail\n";
        $mail_subject = 'Your BMI Report';
        $mail_sent = @mail($email, $mail_subject, $mail_body);
        }
    }


echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>BMI result</title></head><body>';
echo '<h1>BMI Report</h1>';
echo '<p>Your height: ' . htmlspecialchars($height) . ' ' . htmlspecialchars($heightUnit) . '</p>';
echo '<p>Your weight: ' . htmlspecialchars($weight) . ' ' . htmlspecialchars($weightUnit) . '</p>';
echo '<p>Your BMI: ' . $bmi_display . '</p>';
echo '<h2>' . $detail . '</h2>';
if ($sendEmail) {
    echo '<h2>The report has been sent to you via email.</h2>';
}
echo '<p><a href="BMI.html">Try again</a></p>';
echo '</body></html>';
