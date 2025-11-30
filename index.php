<?php
include "conn.php";
$result = mysqli_query($conn, "SELECT * FROM students");
$editData = null;
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $editResult = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
    $editData = mysqli_fetch_assoc($editResult);
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $first = $_POST['first_name'];
    $middle = $_POST['middle_name'];
    $last = $_POST['last_name'];
    $age = $_POST['age'];
    $national = $_POST['national_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $newPassword = $_POST['password'];
    $dob = $_POST['dob']; 

    $birthDate = new DateTime($dob);
    $today = new DateTime('today');
    $age = $birthDate->diff($today)->y;

    mysqli_query($conn, "UPDATE students SET 
        first_name='$first',
        middle_name='$middle',
        last_name='$last',
        age='$age',
        dob='$dob',
        national_id='$national',
        phone='$phone',
        email='$email',
        gender='$gender'
    WHERE id=$id"); 
        if (!empty($newPassword)) {
            $getCode = mysqli_query($conn, "SELECT join_code FROM students WHERE id=$id");
            $codeRow = mysqli_fetch_assoc($getCode);
            $join_code = $codeRow['join_code'];
            mysqli_query($conn, "
                UPDATE users_login 
                SET password='$newPassword'
                WHERE login_id='$join_code'
            ");
        }

    header("Location: index.php");
    exit;
}
?>
<?php
if (isset($_POST['submit'])) {
    $first = $_POST['first_name'];
    $middle = $_POST['middle_name'];
    $last = $_POST['last_name'];
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $national = $_POST['national_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $role  =$_POST['role'];
    $join_code=$_POST['join_code'];
     $birthDate = new DateTime($dob);
    $today = new DateTime('today');
    $age = $birthDate->diff($today)->y;

     $check = mysqli_query($conn, "
        SELECT * FROM students 
        WHERE national_id='$national' 
        OR phone='$phone' 
        OR email='$email' 
        OR join_code='$join_code'
    ");
    if (mysqli_num_rows($check) > 0) {
        echo "<p style='color:red'>Error: National ID, Phone, Email, or Join Code already exists!</p>";
    } else {
    $sql = "INSERT INTO students (first_name, middle_name, last_name, dob,age, national_id, phone, email, gender, role, join_code)
            VALUES ('$first', '$middle', '$last', '$dob','$age', '$national', '$phone', '$email', '$gender','$role','$join_code')";
    mysqli_query($conn, $sql);
    $defaultPassword = '12345678'; 
    $sql_login = "INSERT INTO users_login (login_id, password) VALUES ('$join_code', '$defaultPassword')";
    mysqli_query($conn, $sql_login);
    header("Location: index.php");
    exit;
 }
}
?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="admin.css">
  <title> Admin Panel</title>
</head>
<body>
  <div class="container">
    <header>
      <div>
        <h1>university admin panel</h1>
        <p class="lead">create and manage: students — tas — professors.</p>
      </div>
      <div>
        <button id="exportBtn" class="small ghost">export csv</button>
        <button id="importBtn" class="small">import csv</button>
        <input id="fileInput" type="file" accept="text/csv" style="display:none">
      </div>
    </header>

    <div class="grid">
      <!-- ADD USER FORM CARD -->
      <div class="card">
        <h3>add new user</h3>
        <form id="userForm"  method="POST" action="index.php">

          <div class="field">
            <label>first name</label>
            <input id="firstName" name="first_name" type="text" 
            placeholder="example: mohammed" required maxlength="12" minlength="3" >
          </div>
          <div class="field">
            <label>middle name</label>
            <input id="middleName" name="middle_name" type="text" maxlength="12" minlength="3" 
            placeholder="example: elsayed">
          </div>
          <div class="field">
            <label>last name</label>
            <input id="lastName" type="text" name="last_name"  maxlength="12" minlength="3" 
            placeholder="example: emam elharthy" required>
          </div>
          <div class="field">
            <label>National ID</label>
            <input id="lastName" type="text" name="national_id" maxlength="14" minlength="14"
            placeholder="example: emam elharthy" required>
          </div>
          <div class="field">
            <label for="dob">Date of Birth</label>
              <input type="date" id="phone" name="dob" required>
          </div>
          <div class="field">
            <label>phone number</label>
            <input id="phone" type="tel" name="phone" maxlength="11" minlength="11" parent="[0-9]{11}"
            placeholder="01012345678" required>
          </div>
          <div class="field">
            <label>gender</label>
            <select id="gender"  name="gender">
              <option value="male">male</option>
              <option value="female">female</option>
            </select>
          </div>
          <div class="field">
            <label>email</label>
            <input id="email" type="email" name="email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[A-Za-z]{2,}" minlength="20" maxlength="30"
            placeholder="ABCD@gmail.com" required>
          </div>
          <div class="field">
            <label>role</label>
            <select id="role" name="role" required>
              <option value="" disabled selected>Select role</option>
              <option value="student">student</option>
              <option value="ta">ta</option>
              <option value="prof">prof</option>
              <option value="Administrator">Administrator</option>
            </select>
          </div>
          <div class="field">
            <label>join code </label>
            <input id="joinCode" type="text" name="join_code" maxlength="6" minlength="6"
            placeholder="leave blank to generate automatically"required>
          </div>
          <div class="actions">
            <button type="submit" name="submit">add / save</button>
            <button type="button" class="ghost" id="clearForm">clear fields</button>
          </div>
        </form>
        <hr style="margin:12px 0;border:none;border-top:1px solid rgba(0,0,0,0.1)">
        <h4>settings</h4>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px">
          <a href="delete_all.php" onclick="return confirm('Delete all data?')">
            <button class="smallghost">delete all from DB</button>
          </a>
        </div>
      </div>
      <!-- user tabel-->
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <h3> user list</h3>
        </div>
        <table id="usersTable">
          <thead>
            <tr>
              <th>Name • Gender • Phone</th>
              <th>Nationa ID</th>
              <th>Email</th>
              <th>Role</th>
              <th>Code</th>
              <th>Age</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)) {  
               if ($row['dob'] && $row['dob'] != '0000-00-00') {
              $birthDate = new DateTime($row['dob']);
              $today = new DateTime('today');
              $age = $birthDate->diff($today)->y;
          } else {
              $age = "N/A";
          }     
            ?>
            <tr>
              <td>
                <?= $row['first_name'] . " " . $row['middle_name'] . " " . $row['last_name']; ?>
                <br>
                <?= $row['gender']; ?> • <?= $row['phone']; ?>
              </td>
              <td><?= $row['national_id']; ?></td>
              <td><?= $row['email']; ?></td>
              <td><?= $row['role']; ?></td>
              <td><?= $row['join_code']; ?></td>
              <td><?= is_numeric($age) ? "$age years" : "N/A"; ?></td>
              <td>
                <!-- a link -->
                <div class="actions">
                  <a class="btn edit" href="index.php?edit_id=<?= $row['id']; ?>">Edit</a>
                  <a class="btn delete" href="delete.php?id=<?= $row['id']; ?>">Delete</a>
              </div>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
        <?php if ($editData) { ?>
<br><br>
<!-- Edit Form -->
<h3>Edit Student</h3>
<form method="POST" class="card" style="padding:20px">
    <input type="hidden" name="id" value="<?= $editData['id']; ?>">
    <label>First Name</label>
    <input type="text" name="first_name" maxlength="12" minlength="3"  
    value="<?= $editData['first_name']; ?>">
    <label>Middle Name</label>
    <input type="text" name="middle_name" maxlength="12" minlength="3"   
     value="<?= $editData['middle_name']; ?>">
    <label>Last Name</label>
    <input type="text" name="last_name" maxlength="12" minlength="3" 
     value="<?= $editData['last_name']; ?>">
    <label>Date of bireth</label>
    <input type="date" name="dob" value="<?= $editData['dob']; ?>">
    <label>National ID</label>
    <input type="text" name="national_id" maxlength="14" minlength="14" parent="[0-9]{14}" 
    value="<?= $editData['national_id']; ?>">
    <label>Phone</label>
    <input type="text" name="phone" maxlength="11" minlength="11" parent="[0-9]{11}" 
    value="<?= $editData['phone']; ?>">
    <label>Email</label>
    <input type="email" name="email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[A-Za-z]{2,}"
     maxlength="11" maxlength="30" value="<?= $editData['email']; ?>">
    <label>Gender</label>
    <select name="gender">
        <option value="male"  <?= $editData['gender']=='male'?'selected':''; ?>>Male</option>
        <option value="female" <?= $editData['gender']=='female'?'selected':''; ?>>Female</option>
    </select>
    <br><br>
    <label>Password</label>
    <input type="text" name="password" placeholder="Leave blank if no change">
    <button type="submit" name="update">Update</button>
</form>
<?php } ?>
      </div>
    </div>
  </div>
</body>
</html>
