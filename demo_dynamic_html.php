<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PHP Test</title>
</head>
<body>
    <?php
        $myName = "Corrine";
    ?>
    <h2>My name is <?php echo $myName; ?></h2>

    <?php
        $fruits = ["Apple", "Banana", "Cherry", "Date"];
        $arrayLength = count($fruits);
        echo "<p>Number of fruits: $arrayLength</p>";
    ?>
</body>
</html>
