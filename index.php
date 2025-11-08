<?php
/*
 * File: index.php
 * ----------------
 * This is the main landing page for the NerdLuv website.
 * It welcomes users and provides links to either sign up
 * as a new member or check for existing matches.
 *
 * This page uses shared layout elements from common.php
 * (banner and footer) and styling from nerdieluv.css.
 *
 * Author: Dua Spall
 * Course: Web Programming / CSE 14x
 * Assignment: NerdLuv
 * Date: 11/7/2025
 */

include("common.php");   // Include banner() and footer() functions
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>NerdLuv</title>
  <link rel="stylesheet" href="nerdieluv.css" />
</head>
<body>
  <?php 
  // Display the top shared banner from common.php
  banner(); 
  ?>

  <!-- 
    Main Welcome Section
    --------------------
    Provides users with navigation links to either create a new
    NerdLuv profile or check for existing matches.
  -->
  <h1>Welcome!</h1>

  <!-- Link to the signup form -->
  <p>
    <a href="signup.php">
      <img src="assets/index.png" alt="Sign up icon" />
      Sign up for a new account
    </a>
  </p>

  <!-- Link to check matches -->
  <p>
    <a href="matches.php">
      <img src="assets/matches.png" alt="Magnify icon" />
      Check your matches
    </a>
  </p>

  <?php 
  // Display the shared footer with W3C validator icons
  footer(); 
  ?>
</body>
</html>
