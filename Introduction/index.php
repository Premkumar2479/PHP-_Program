<?php

/* age = $ _GET["age"];

// if(!empty($_GET["age"])
// {
//     if($age>=18)
})
*/
if(!empty($_POST["age"]){
    $age = $_POST["age"];
    if($age>=18){
        echo "Eligible";

    }
    else{
        echo"notEligible";
    }
})

$int =5;
echo "<hr>";
$integer =10;
echo "<hr>";
$if = 225;
echo $int;
echo "<hr>";
echo $interger;
echo "<hr>";
echo $if;
echo "<hr>";



?>

<form method="POST" action="">
   Age: <input type="text" name="age" placeholder="Enter your age">
    <input type="submit" value="Check Eligibility">
</form>