<!DOCTYPE html>
<html>

<head>

</head>

<body>

    <?php

    class Person
    {

        public $name;
        public $email;
        public array $languages;

        function set_name($name)
        {
            $this->name = $name;
        }
        function get_name()
        {
            return $this->name;
        }

        function set_email($email)
        {
            $this->email = $email;
        }
        function get_email()
        {
            return $this->email;
        }

        function set_languages($languages)
        {
            $this->languages = $languages;
        }
        function get_languages()
        {
            return $this->languages;
        }
        function __construct($name, $email, $languages)
        {
            $this->name = $name;
            $this->email = $email;
            $this->languages = $languages;
        }
    }


    $person = new Person("Peteris", "peteris123@gmail.com", ["Java", "C#"]);
    $person1 = new Person("Janis", "janis789@gmail.com", ["Java", "Ruby", "Rust"]);






    class PersonCollection {

 private array $people = [];


    public function addPerson(Person $person)
    {
        $this->people[] = $person;
    }

   public function getAll(): array
    {
        return $this->people;
    }


     public function findByName(string $name): ?Person
    {
        foreach ($this->people as $person) {
            if ($person->get_name() === $name) {
                return $person;
            }
        }
        return null;
    }

    
    }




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