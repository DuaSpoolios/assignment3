<?php
/*
 * File: signup.php
 * ----------------
 * This page displays the form for new users to sign up for NerdLuv.
 * It collects basic personal information such as name, gender, age,
 * personality type, preferred operating system, and desired match
 * age range. The form submits its data to signup-submit.php via POST.
 *
 * The layout and style are provided by nerdieluv.css, and shared
 * components (banner and footer) are included from common.php.
 *
 */

include("common.php");   //Import banner() and footer() functions
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Sign Up - NerdLuv</title>
  <link rel="stylesheet" href="nerdieluv.css" />
</head>
<body>
  <?php 
  //Display shared page header with site logo and slogan
  banner(); 
  ?>

  <!-- 
    STEP 1: User Registration Form
    ------------------------------
    This form collects a new user's information and sends it
    to signup-submit.php for processing. The POST method is
    used so data is not visible in the URL.
  -->
  <form action="signup-submit.php" method="post">
    <fieldset>
      <legend>New User Signup:</legend>

      <!-- User name field -->
      <label class="left"><strong>Name:</strong></label>
      <input type="text" name="name" maxlength="16" required /><br />

      <!-- Gender selection (radio buttons) -->
      <label class="left"><strong>Gender:</strong></label>
      <input type="radio" name="gender" value="M" /> Male
      <input type="radio" name="gender" value="F" checked /> Female<br />

      <!-- Age field -->
      <label class="left"><strong>Age:</strong></label>
      <input type="text" name="age" maxlength="2" required /><br />

      <!-- Personality type (4-letter MBTI code) -->
      <label class="left"><strong>Personality type:</strong></label>
      <input type="text" name="personality" maxlength="4" size="6" />
      (<a href="http://www.humanmetrics.com/cgi-win/JTypes2.asp">Don't know your type?</a>)<br />

      <!-- Operating system preference -->
      <label class="left"><strong>Favorite OS:</strong></label>
      <select name="os">
        <option value="Windows" selected>Windows</option>
        <option value="Mac OS X">Mac OS X</option>
        <option value="Linux">Linux</option>
      </select><br />

      <!-- Age range seeking -->
      <label class="left"><strong>Seeking age:</strong></label>
      <input type="text" name="min" size="6" maxlength="2" placeholder="min" />
      to
      <input type="text" name="max" size="6" maxlength="2" placeholder="max" /><br />

      <!-- Submit button -->
      <input type="submit" value="Sign Up" />
    </fieldset>
  </form>

  <?php 
  // Display shared footer with W3C validation icons
  footer(); 
  ?>
</body>
</html>
