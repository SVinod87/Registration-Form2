<?php
$errors = [];
$success = false;
$name = $email = $phone = $dob = $gender = $course = $address = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$course = trim($_POST["course"] ?? "");
$address = trim($_POST["address"] ?? "");

if (!$name || !$email || !$phone || !$dob || !$gender || !$course || !$address) {
$errors[] = "All fields are required.";
}
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors[] = "Enter a valid email.";
}
if ($phone && !preg_match('/^[0-9]{10}$/', $phone)) {
$errors[] = "Phone must be 10 digits.";
}

$success = empty($errors);
}

// Makes user input safe to display
function show($text) {
return htmlspecialchars($text);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Form</title>

<style>
body {
font-family: Arial, sans-serif;
background: #eef2f7;
margin: 0;
padding: 20px;
}

.box {
max-width: 500px;
margin: auto;
background: white;
padding: 25px;
border-radius: 8px;
}

h2 {
text-align: center;
color: #1f3a5f;
}

input,
select,
textarea {
width: 100%;
padding: 8px;
margin: 5px 0 15px;
box-sizing: border-box;
}

button,
.btn {
display: block;
width: 100%;
box-sizing: border-box;
text-align: center;
background: #1f3a5f;
color: white;
padding: 10px;
border: none;
border-radius: 5px;
text-decoration: none;
cursor: pointer;
}

table {
width: 100%;
border-collapse: collapse;
margin-bottom: 20px;
}

th,
td {
border: 1px solid #ccc;
padding: 8px;
text-align: left;
}

th {
background: #dde6f1;
}

.error {
color: red;
text-align: center;
}

.ok {
color: green;
text-align: center;
}
</style>
</head>

<body>
<div class="box">

<?php if ($success): ?>

<!-- RESULT PAGE -->
<h2>Registration Details</h2>
<p class="ok">Registration successful!</p>
<table>
<tr><th>Name</th><td><?= show($name) ?></td></tr>
<tr><th>Email</th><td><?= show($email) ?></td></tr>
<tr><th>Phone</th><td><?= show($phone) ?></td></tr>
<tr><th>Date of Birth</th><td><?= show($dob) ?></td></tr>
<tr><th>Gender</th><td><?= show($gender) ?></td></tr>
<tr><th>Course</th><td><?= show($course) ?></td></tr>
<tr><th>Address</th><td><?= show($address) ?></td></tr>
</table>
<a class="btn" href="index.php">New Registration</a>

<?php else: ?>

<!-- FORM PAGE -->
<h2>Registration Form</h2>
<p class="error" id="error"><?= implode("<br>", $errors) ?></p>

<form id="regForm" method="post" action="index.php">

<label>Full Name</label>
<input type="text" name="name" value="<?= show($name) ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?= show($email) ?>" required>

<label>Phone</label>
<input type="text" name="phone" id="phone" value="<?= show($phone) ?>" required>

<label>Date of Birth</label>
<input type="date" name="dob" value="<?= show($dob) ?>" required>

<label>Gender</label>
<select name="gender" required>
<option value="">Select</option>
<?php foreach (["Male", "Female", "Other"] as $g): ?>
<option <?= $gender == $g ? "selected" : "" ?>><?= $g ?></option>
<?php endforeach; ?>
</select>

<label>Course</label>
<select name="course" required>
<option value="">Select</option>
<?php foreach (["B.Tech", "BCA", "B.Sc", "MCA"] as $c): ?>
<option <?= $course == $c ? "selected" : "" ?>><?= $c ?></option>
<?php endforeach; ?>
</select>

<label>Address</label>
<textarea name="address" required><?= show($address) ?></textarea>

<button type="submit">Submit</button>
</form>

<?php endif; ?>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
$(document).ready(function () {

// Check phone number before sending the form
$("#regForm").submit(function (e) {
if (!/^[0-9]{10}$/.test($("#phone").val().trim())) {
$("#error").text("Phone must be 10 digits.");
$("#phone").focus();
e.preventDefault();
}
});

});
</script>

</body>
</html>