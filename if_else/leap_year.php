<?php
$year = 1104;

if ($year % 100 == 0) {
    if ($year % 400 == 0) {
        echo "$year is a Leap Century Year";
    } else {
        echo "$year is a Century Year but not a Leap Year";
    }
} else {
    if ($year % 4 == 0) {
        echo "$year is a Leap Year";
    } else {
        echo "$year is not a Leap Year";
    }
}
?>
