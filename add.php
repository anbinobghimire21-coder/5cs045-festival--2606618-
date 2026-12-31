<?php

 require 'connect.php';
    $name = $_POST['fname'];
    $days = $_POST['days'];
    $cityid = $_POST['id'];
 
    echo $name .'<br>';
    echo $days .'<br>';
    echo $cityid .'<br>';


try {

    $sql = "INSERT INTO exam_festivals (festival_name, days, city_id)
            VALUES (:name, :days, :cityid)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'festival_name' => $name,
        'days' => $days,
        'city_id' => $cityid
    ]);

    echo "New record created successfully!";

} catch (PDOException $e) {

    echo "Error: " . $e->getMessage();

 }
header('Location: index.php')

?> 




