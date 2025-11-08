<?php
/*
 * File: matches.php
 * -----------------
 * This page allows a returning NerdLuv user to enter their
 * name and check for compatible matches. The form sends a
 * GET request to matches-submit.php, which processes and
 * displays the results.
 *
 * This file reuses the banner() and footer() functions
 * from common.php and the styling defined in nerdieluv.css.
 *
 */

include("common.php");   //Import shared banner() and footer() functions
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Check Matches</title>
  <link rel="stylesheet" href="nerdieluv.css" />
</head>
<body>
  <?php 
  //Display the shared banner (logo and site heading)
  banner(); 
  ?>

  <!-- 
    Form: Returning User Login
    --------------------------
    The user enters their name to look up compatible matches.
    The form data is submitted via GET to matches-submit.php,
    which handles reading from singles.txt and displaying results.
  -->
  <form action="matches-submit.php" method="get">
    <fieldset>
      <legend>Returning User:</legend>


      <label class="left"><strong>Name:</strong></label>
      <input type="text" name="name" maxlength="16" required />


      <input type="submit" value="View My Matches" />
    </fieldset>
  </form>

  <?php 
  //Display the shared footer (HTML & CSS validator icons)
  footer(); 
  ?>
</body>
</html>
