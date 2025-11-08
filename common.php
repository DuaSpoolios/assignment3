<?php
/*
 * File: common.php
 * ----------------
 * This file contains shared helper functions used across
 * all NerdLuv web pages. The goal is to avoid repeating
 * HTML for the page banner and footer on every page.
 *
 * Functions:
 *   - banner(): Displays the top header/logo section.
 *   - footer(): Displays the W3C validation icons footer.
 *
 * Author: Dua Spall
 * Course: Web Programming / CSE 14x
 * Assignment: NerdLuv
 * Date: 11/7/2025
 */

/*
 * Function: banner
 * ----------------
 * Prints the banner area for all NerdLuv pages, which includes
 * the main logo image (hw4.gif) and the site slogan.
 */
function banner() { ?>
    <div id="bannerarea">
        <img src="assets/hw4.gif" alt="nerdLuv logo" />
        <h1>where meek geeks meet</h1>
    </div>
<?php } ?>

<?php
/*
 * Function: footer
 * ----------------
 * Prints the page footer, which contains W3C HTML and CSS
 * validation icons that automatically link to the validators
 * for the current page.
 */
function footer() { ?>
    <div id="w3c">
        <!-- Link to W3C HTML5 validator -->
        <a href="https://validator.w3.org/check/referer">
            <img src="assets/icon_html.gif" alt="Valid HTML" />
        </a>

        <!-- Link to W3C CSS validator -->
        <a href="https://jigsaw.w3.org/css-validator/check/referer">
            <img src="assets/icon_css.gif" alt="Valid CSS" />
        </a>
    </div>
<?php } ?>
