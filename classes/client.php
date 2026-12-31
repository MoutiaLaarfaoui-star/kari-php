
<?php 

class Client {

    private string $nom;
    private string $prenom;
    private string $email;
    private string $telephone;

    public function __construct($nom, $prenom, $email, $telephone) {

        // 1. Vérifier le nom
        if (mb_strlen($nom, "UTF-8") < 2 || mb_strlen($nom, "UTF-8") > 40) {

            throw new InvalidArgumentException("Le nom doit contenir entre 2 et 40 caractères.");

        }

        // 2. Vérifier le téléphone
        if (!preg_match('/^0[567][0-9]{8}$/', $telephone)) {

            throw new InvalidArgumentException("Le téléphone doit commencer par 05, 06 ou 07 et contenir 10 chiffres.");

        }

        // 3. Ranger les valeurs
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;

    }

    public function getPhone() {
        return $this->telephone;
    }
    public function getNom() {
        return $this->nom;
    }
    public function getPrenom() {
        return $this->prenom;
    }

    public function getEmail() {
        return $this->email;
    }
}
?>