<!DOCTYPE html>
<html>

<head>

</head>

<body>

    <?php
    $people = [

        [
            "Name" => "Peteris",
            "E-pasts" => "peteris123@gmail.com",
            "Valodas" => array("Java", "C#")
        ],
        [
            "Name" => "Janis",
            "E-pasts" => "janis789@gmail.com",
            "Valodas" => array("Java", "Ruby", "Rust")
        ],
    
        [
            "Name" => "Reinis",
            "E-pasts" => "reinis234@gmail.com",
            "Valodas" => array("C#", "Java", "Pythone")
        ]
    ];

    foreach ($people as $pe) {


        foreach ($pe as $key => $value) {
            echo $key . " : ";
            if (is_array($value)) {
                echo  implode(",", $value);
            } else {
                echo $value;
            }

            echo "<br>";
        }
        echo "<br><br>";
    }




    ?>




</body>


</html>