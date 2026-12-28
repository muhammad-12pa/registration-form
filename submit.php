<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: index.html"); exit; }

$fields = ["name"=>"Full name","usn"=>"USN","email"=>"Email","phone"=>"Phone","dob"=>"Date of birth",
           "gender"=>"Gender","branch"=>"Branch","semester"=>"Semester","address"=>"Address"];
$data = []; $errors = [];
foreach ($fields as $key => $label) {
    $v = $_POST[$key] ?? "";
    $data[$key] = is_string($v) ? trim($v) : "";
    if ($data[$key] === "") $errors[] = "$label is required.";
}
if ($data["email"] !== "" && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email.";
if ($data["phone"] !== "" && !preg_match('/^[0-9]{10}$/', $data["phone"])) $errors[] = "Phone must be 10 digits.";
function e($s) { return htmlspecialchars($s, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registration result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<?php if ($errors): ?>
  <h1>Please fix these</h1>
  <ul><?php foreach ($errors as $m) echo "<li>" . e($m) . "</li>"; ?></ul>
<?php else: ?>
  <h1>Registration successful</h1>
  <table>
  <?php foreach ($fields as $key => $label) echo "<tr><th>" . e($label) . "</th><td>" . nl2br(e($data[$key])) . "</td></tr>"; ?>
  </table>
<?php endif; ?>
  <a class="btn" href="index.html">Back to form</a>
</main>
</body>
</html>
