<?php
function sanitize($v) {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

$expected = [
    'first_name', 'last_name', 'country', 'phone', 'email', 'password',
    'gender', 'age', 'school', 'department', 'class'
];

$errors = [];
$data = [];

foreach ($expected as $field) {
    if (empty($_POST[$field])) {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
    } else {
        $data[$field] = sanitize($_POST[$field]);
    }
}

if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email format is invalid.';
}

if (!empty($data['age']) && (!is_numeric($data['age']) || $data['age'] < 5 || $data['age'] > 120)) {
    $errors[] = 'Age must be between 5 and 120.';
}

if (!empty($data['phone']) && !preg_match('/^[0-9+\- ]{7,20}$/', $data['phone'])) {
    $errors[] = 'Phone must be digits and may include +, -, spaces.';
}

if (!empty($data['password']) && strlen($_POST['password']) < 6) {
    $errors[] = 'Password must be at least 6 characters long.';
}

if ($errors) {
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Validation Errors</title>';
    echo '<style>body{font-family:Arial,sans-serif;background:#f4f8ff;padding:30px;} .card{background:#fff;border-radius:10px;padding:20px;max-width:500px;margin:auto;box-shadow:0 8px 25px rgba(0,0,0,0.1);} ul{color:#a94442;}</style>';
    echo '</head><body><div class="card"><h2>There are errors in your submission</h2><ul>';
    foreach ($errors as $error) {
        echo '<li>' . $error . '</li>';
    }
    echo '</ul><p><a href="index.php">Go back</a></p></div></body></html>';
    exit;
}

// Database configuration
$dbHost = '127.0.0.1';
$dbUser = 'root';
$dbPass = '';
$dbName = 'student_form';

$link = new mysqli($dbHost, $dbUser, $dbPass);
if ($link->connect_error) {
    die('Database connection failed: ' . $link->connect_error);
}

if (!$link->select_db($dbName)) {
    $createDbSql = "CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!$link->query($createDbSql)) {
        die('Database creation failed: ' . $link->error);
    }
    $link->select_db($dbName);
}

$createTableSql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    gender VARCHAR(30) NOT NULL,
    age INT NOT NULL,
    school VARCHAR(150) NOT NULL,
    department VARCHAR(150) NOT NULL,
    class VARCHAR(100) NOT NULL,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$link->query($createTableSql)) {
    die('Table creation failed: ' . $link->error);
}

$data['created_at'] = date('Y-m-d H:i:s');
$hashPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $link->prepare("INSERT INTO students (first_name, last_name, country, phone, email, password, gender, age, school, department, class, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    die('Prepare failed: ' . $link->error);
}

$stmt->bind_param(
    'ssssssisssss',
    $data['first_name'],
    $data['last_name'],
    $data['country'],
    $data['phone'],
    $data['email'],
    $hashPassword,
    $data['gender'],
    $data['age'],
    $data['school'],
    $data['department'],
    $data['class'],
    $data['created_at']
);

if (!$stmt->execute()) {
    die('Insert failed: ' . $stmt->error);
}

$stmt->close();
$link->close();

?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Created</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f8ff; margin: 0; padding: 14px; }
    .card { max-width: 650px; margin: 40px auto; background: #fff; padding: 20px 24px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); }
    h1 { color: #1f497d; }
    table { width: 100%; border-collapse: collapse; margin-top: 14px; }
    th, td { text-align: left; padding: 8px; border-bottom: 1px solid #eee; }
    a { color: #1f497d; text-decoration: none; font-weight: bold; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Registration successful!</h1>
    <p>The student profile has been created and saved.</p>
    <table>
      <tr><th>First Name</th><td><?php echo $data['first_name']; ?></td></tr>
      <tr><th>Last Name</th><td><?php echo $data['last_name']; ?></td></tr>
      <tr><th>Country</th><td><?php echo $data['country']; ?></td></tr>
      <tr><th>Phone</th><td><?php echo $data['phone']; ?></td></tr>
      <tr><th>Email</th><td><?php echo $data['email']; ?></td></tr>
      <tr><th>Gender</th><td><?php echo $data['gender']; ?></td></tr>
      <tr><th>Age</th><td><?php echo $data['age']; ?></td></tr>
      <tr><th>School</th><td><?php echo $data['school']; ?></td></tr>
      <tr><th>Department</th><td><?php echo $data['department']; ?></td></tr>
      <tr><th>Class</th><td><?php echo $data['class']; ?></td></tr>
      <tr><th>Saved at</th><td><?php echo $data['created_at']; ?></td></tr>
    </table>
    <p><a href="index.php">Submit another student</a></p>
  </div>
</body>
</html>