<?php
/*
 * File: signup-submit.php
 * -----------------------
 * Handles form submissions from signup.php. Validates user input using
 * strict regular expressions and logic checks before writing to singles.txt.
 * If any field is invalid or user already exists, shows an error message.
 *
 */

include("common.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Thank You!</title>
  <link rel="stylesheet" href="nerdieluv.css" />
</head>
<body>
  <?php banner(); ?>

  <?php

//STEP 1: Retrieve and sanitize input from POST request

  $name = trim($_POST["name"]);
  $gender = $_POST["gender"];
  $age = $_POST["age"];
  $personality = strtoupper(trim($_POST["personality"]));
  $os = $_POST["os"];
  $min = $_POST["min"];
  $max = $_POST["max"];


//STEP 2: Define regular expression patterns

  $valid_name = "/^.+$/";                              // Non-empty
  $valid_gender = "/^[MF]$/";                          // Only M or F
  $valid_age = "/^\d{1,2}$/";                          // 0–99
  $valid_personality = "/^[IE][NS][FT][JP]$/";         // Keirsey pattern
  $valid_os = "/^(Windows|Mac OS X|Linux)$/";           // Must match dropdown options
  $valid_seek = "/^\d{1,2}$/";                         // 0–99 for min/max


//STEP 3: Validate all fields using regex and logical rules

  $is_valid = true;
  if (!preg_match($valid_name, $name)) $is_valid = false;
  if (!preg_match($valid_gender, $gender)) $is_valid = false;
  if (!preg_match($valid_age, $age) || $age < 0 || $age > 99) $is_valid = false;
  if (!preg_match($valid_personality, $personality)) $is_valid = false;
  if (!preg_match($valid_os, $os)) $is_valid = false;
  if (!preg_match($valid_seek, $min) || !preg_match($valid_seek, $max)) $is_valid = false;
  if ($min > $max) $is_valid = false;


//STEP 4: Check for duplicate name in singles.txt

  $lines = file("singles.txt", FILE_IGNORE_NEW_LINES);
  foreach ($lines as $line) {
    $data = explode(",", $line);
    if (strcasecmp(trim($data[0]), $name) == 0) {
      $is_valid = false;
      $duplicate = true;
      break;
    }
  }


//STEP 5: Handle invalid input or duplicates

  if (!$is_valid) {
    echo "<h1>Error!</h1>";
    if (isset($duplicate)) {
      echo "<p>Sorry, a user named <strong>" . htmlspecialchars($name) . "</strong> already exists. Please choose another name.</p>";
    } else {
      echo "<p>Invalid input detected. Please go back and correct your information.</p>";
    }
    footer();
    exit;
  }


//STEP 6: Append new valid user to singles.txt

  $newline = "$name,$gender,$age,$personality,$os,$min,$max\n";
  file_put_contents("singles.txt", $newline, FILE_APPEND);


//STEP 7: Display confirmation page
  echo "<h1>Thank you!</h1>";
  echo "<p>Welcome to NerdLuv, " . htmlspecialchars($name) . "!</p>";
  echo '<p>Now <a href="matches.php">log in to see your matches!</a></p>';
  ?>

  <?php footer(); ?>
</body>
</html>
