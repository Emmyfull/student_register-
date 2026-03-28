<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Registration</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">
    <h1>Student Registration Form</h1>
    <form id="studentForm" action="submit.php" method="post" novalidate>
      <div class="row">
        <div class="field">
          <label for="first_name">First Name</label>
          <input type="text" id="first_name" name="first_name" required />
        </div>

        <div class="field">
          <label for="last_name">Last Name</label>
          <input type="text" id="last_name" name="last_name" required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required />
        </div>

        <div class="field">
          <label for="phone">Phone</label>
          <input type="tel" id="phone" name="phone" required pattern="[0-9+\- ]{7,20}" />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required minlength="6" />
        </div>

        <div class="field">
          <label for="age">Age</label>
          <input type="number" id="age" name="age" required min="5" max="120" />
        </div>
      </div>

      <div class="row">
        <div class="field fullwidth">
          <label for="country">Country</label>
          <select id="country" name="country" required>
            <option value="" disabled selected>Select country</option>
            <option>USA</option>
            <option>Canada</option>
            <option>UK</option>
            <option>Australia</option>
            <option>India</option>
            <option>Other</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label>Gender</label>
          <div class="radio-group">
            <label><input type="radio" name="gender" value="Male" required /> Male</label>
            <label><input type="radio" name="gender" value="Female" /> Female</label>
            <label><input type="radio" name="gender" value="Other" /> Other</label>
          </div>
        </div>

        <div class="field">
          <label for="school">School</label>
          <input type="text" id="school" name="school" required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="department">Department</label>
          <input type="text" id="department" name="department" required />
        </div>

        <div class="field">
          <label for="class">Class</label>
          <input type="text" id="class" name="class" required />
        </div>
      </div>

      <div class="actions">
        <button type="submit">Register</button>
      </div>

      <div id="errors" class="errors" aria-live="polite"></div>
    </form>
  </div>

  <script src="script.js"></script>
</body>
</html>