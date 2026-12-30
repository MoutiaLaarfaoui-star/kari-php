<?php 

class Client {

    public $nom;
    public $prenom;
    public $email;
    public $telephone;

    public function afficherClient() {

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            echo "Email non valide !!!!";
        } else {

            echo "Nom : " . $this->nom . "<br>";
            echo "Prenom : " . $this->prenom . "<br>";
            echo "Email : " . $this->email . "<br>";
            echo "Telephone : " . $this->telephone . "<br>";
        }
    }

    public function nomComplet() {
        echo  $this->nom . " " . $this->prenom . "<br>";  
    }
}

class ClientConstactur {

    public $nom;
    public $prenom;
    public $email;
    public $telephone;

    public function __construct($nom, $prenom, $email, $telephone)
    {
        echo "Nom : " . $this->nom = $nom. "<br>";
        echo "Prenom : " . $this->prenom = $prenom. "<br>";
        echo "Email : " . $this->email = $email . "<br>";
        echo "Telephone : " . $this->telephone = $telephone . "<br>";
    }
};

$client03 = new ClientConstactur("moutia","laarfaoui","moutialaarfaoui@gmail.com" ,"0612369587");

// $client03->nom = "moutia";
// $client03->prenom = "laarfaoui";
// $client03->email = "moutialaarfaoui@gmail.com";
// $client03->telephone = "0612369587";


// $client02 = new Client();

// $client02->nom = "salah";
// $client02->prenom = "laarfaoui";
// $client02->email = "salahlaarfaoui@gmail.com";
// $client02->telephone = "0612355587";

// $client01->afficherClient();
// $client01->nomComplet();

// echo "<br>";


// $client02->afficherClient();
// $client02->nomComplet();
