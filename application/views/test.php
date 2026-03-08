<!DOCTYPE html>
<html>
<head>
    <title>Git Practice Test Page</title>
</head>
<body>

<h1>CodeIgniter View Test</h1>

<p>This is a dummy view file created for Git practice.</p>

<hr>

<h3>User Information</h3>

<?php
$name = "Dewansh";
$project = "CodeIgniter Maintenance Project";
$date = date("Y-m-d H:i:s");
?>

<ul>
    <li>Name: <?php echo $name; ?></li>
    <li>Project: <?php echo $project; ?></li>
    <li>Current Time: <?php echo $date; ?></li>
</ul>

<hr>

<h3>Sample Loop Data</h3>

<?php
$items = ["Git Practice", "Branch Creation", "Merge Testing", "Commit Testing"];

foreach ($items as $item) {
    echo "<p>✔ " . $item . "</p>";
}
?>

</body>
</html>