<?php
    echo "<h1>Hello, PHP!</h1>";
    print "This is displayed dusing the print command";
?>
<?php
    $name = "Corrine";
    $age = 38.5;
    echo "My name is " . $name . " and I am " . $age . " years old.<br>";
    echo "Name: " . gettype($name);
    echo "<br>";
    echo "Age: " .gettype($age);
    echo "<br>";
    $age = "38.5";
    echo "<br>";

    define("SCHOOL", "DMACC");
    echo "I attend " . SCHOOL . ".<br>";

    const MY_DEGREE = "Web Development";
    echo MY_DEGREE;

    $graduated = false;
    echo "Are you graduated? " . gettype($graduated);

    $myVariable = "Hello World!";
    echo "This is my variable value: " . $myVariable;
?>