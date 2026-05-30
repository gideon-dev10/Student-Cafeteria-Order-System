<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Cafeteria Order</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background-color:#f2f2f2;
        }

    </style>
</head>
<body>
    <Form method="POST" action="">
        <legend>
            <h1>Student Order Form</h1>
        <label>Full name:</label>
        <input type ="text" name="name"required><br><br>
        <label>Matric Number:</label>
        <input type ="text" name="matric"required><br><br>
        <label>Department:</label>
        <select name="department">
            <option value="">--Select Department--</option>
            <option>Computer Science</option>
            <option>Software Engineering</option>
            <option>Medicine and Surgery</option>
            <option>Nursing</option>
            <option>Architecture</option>
            <option>Economics</option>
            <option>Information Technology</option>
            <option>Social Works</option>
            <option>Mass Communication</option>
            <option>International Law and Diplomacy</option>
</select><br><br>
        <label>Meal Selection:</label>
        <select name="meal">
        <option value="">--Choose Meal type--</option>
        <option>Jollof rice with Chicken</option>
        <option>Rice and Catfish Peppersoup</option>
        <option>Stirfry with Turkey</option>
        <option>Yam with Egg sauce</option>
        <option>Bread with Beans</option>
        <option>Plantain with Egg Sauce</option>
        <option>Fried rice with Turkey</option>
        <option>Semo and Egusi soup with Turkey</option>
        <option>Jollof and Fried rice with beef</option>
        <option>Poundo and Vegetable Soup with goat meat</option>
        </select><br><br>
        <input type ="hidden" name="submitted" value="1">
        <button type="submit">Place Order</button>
</legend>
</form>
</body>
</html>
<?php
$name=$matric=$meal=$department="";
$error="";

if(isset($_POST['submitted'])){
    $name=trim($_POST['name']);
    $matric=trim($_POST['matric']);
    $meal=trim($_POST['meal']);
    $department=trim($_POST['department']);

    if(empty($name)|| empty($matric)){
        $error = "Name and Matriculation number required!";
    }

}
if(!empty($error)){
    echo $error;
}

if(isset($_POST['submitted'])&& empty($error)){
    echo"<strong>Order Placed Successfully!!!</strong><br>";
    echo"Full name: ".$name."<br>";
    echo"Matric number: ".$matric."<br>";
    echo"Department: ".$department."<br>";
    echo"Meal Option: ".$meal."<br>";
}
?>


