<?php
/*
 * File: matches-submit.php
 * ------------------------
 * Displays a returning user's matches based on their information in
 * singles.txt. Includes input validation to prevent empty or invalid
 * names and handles cases where the name is not found.
 *
 * Author: Dua Spall
 * Course: Web Programming / CSE 14x
 * Assignment: NerdLuv
 * Date: 11/7/2025
 */

include("common.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Matches</title>
  <link rel="stylesheet" href="nerdieluv.css" />
</head>
<body>
  <?php banner(); ?>

  <?php
  $name = trim($_GET["name"]);
  $valid_name = "/^.+$/";  // Must not be blank

  if (!preg_match($valid_name, $name)) {
    echo "<h1>Error!</h1>";
    echo "<p>Please enter a valid name to view matches.</p>";
    footer();
    exit;
  }

//STEP 2: Locate current user in singles.txt


  $filename = "singles.txt";
  $lines = file($filename, FILE_IGNORE_NEW_LINES);
  $user = null;

  foreach ($lines as $line) {
    $data = explode(",", $line);
    if (strcasecmp(trim($data[0]), $name) == 0) {
      $user = $data;
      break;
    }
  }

  if ($user == null) {
    echo "<h1>Error!</h1>";
    echo "<p>No user found with the name <strong>" . htmlspecialchars($name) . "</strong>.</p>";
    footer();
    exit;
  }


//STEP 3: Unpack user info and find compatible matches

  list($name, $gender, $age, $personality, $os, $min, $max) = $user;
  echo "<h1>Matches for " . htmlspecialchars($name) . "</h1>";

  $found = false;
  foreach ($lines as $line) {
    $match = explode(",", $line);
    list($m_name, $m_gender, $m_age, $m_personality, $m_os, $m_min, $m_max) = $match;

    // Matching logic
    if ($gender != $m_gender &&
        $m_age >= $min && $m_age <= $max &&
        $age >= $m_min && $age <= $m_max &&
        $os == $m_os) {

      //Shared personality letter check
      $common = 0;
      for ($i = 0; $i < 4; $i++) {
        if ($personality[$i] == $m_personality[$i]) {
          $common++;
        }
      }

      //Only show match if at least one shared personality trait
      if ($common >= 1) {
        $found = true;
        echo '<div class="match">';
        echo '<p><img src="assets/user.jpg" alt="user" />'; // ✅ updated path
        echo htmlspecialchars($m_name) . '</p>';
        echo '<ul>';
        echo '<li><strong>gender:</strong> ' . htmlspecialchars($m_gender) . '</li>';
        echo '<li><strong>age:</strong> ' . htmlspecialchars($m_age) . '</li>';
        echo '<li><strong>personality:</strong> ' . htmlspecialchars($m_personality) . '</li>';
        echo '<li><strong>OS:</strong> ' . htmlspecialchars($m_os) . '</li>';
        echo '</ul></div>';
      }
    }
  }


//STEP 4: If no matches found, display a friendly message

  if (!$found) {
    echo "<p>No matches found for you at this time. Please check back later!</p>";
  }

  footer();
  ?>
</body>
</html>
