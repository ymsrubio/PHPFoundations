<!-- global declaration inside and outside the class -->
<?php
// global variable
$a = 5;

function localScope()
{
    //without global
    $b = 6;

    // with global 
    global $c;
    $c = 7;

    //globals array
    $GLOBALS['d'] = 8;
}
localScope();
echo "Outer variable: $a<br>";
echo "inside function without global: $b<br>";
echo "Inside function with global keyword: $c<br>";
echo "Inside function using $GLOBALS array: $d<br>";
?>