<?php
// helpers sederhana
function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
function old($key) {
    return isset($_POST[$key]) ? esc($_POST[$key]) : '';
}
?>
