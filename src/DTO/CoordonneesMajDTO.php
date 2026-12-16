<?php
namespace hakuryo\ApogeeWSClient\DTO;
class CoordonneesMajDTO {

    /**
     * @var string $typeHebergement
     */
    protected $typeHebergement = null;

    /**
     * @var AdresseMajDTO $adresseAnnuelle
     */
    protected $adresseAnnuelle = null;

    /**
     * @var AdresseMajDTO $adresseFixe
     */
    protected $adresseFixe = null;

    /**
     * @var string $email
     */
    protected $email = null;

    /**
     * @var string $numTelPortable
     */
    protected $numTelPortable = null;

    /**
     * @var string $annee
     */
    protected $annee = null;

    public function __construct() {

    }

    /**
     * @return string
     */
    public function getTypeHebergement() {
        return $this->typeHebergement;
    }

    /**
     * @param string $typeHebergement
     * @return CoordonneesMajDTO
     */
    public function setTypeHebergement($typeHebergement) {
        $this->typeHebergement = $typeHebergement;
        return $this;
    }

    /**
     * @return AdresseMajDTO
     */
    public function getAdresseAnnuelle() {
        return $this->adresseAnnuelle;
    }

    /**
     * @param AdresseMajDTO $adresseAnnuelle
     * @return CoordonneesMajDTO
     */
    public function setAdresseAnnuelle($adresseAnnuelle) {
        $this->adresseAnnuelle = $adresseAnnuelle;
        return $this;
    }

    /**
     * @return AdresseMajDTO
     */
    public function getAdresseFixe() {
        return $this->adresseFixe;
    }

    /**
     * @param AdresseMajDTO $adresseFixe
     * @return CoordonneesMajDTO
     */
    public function setAdresseFixe($adresseFixe) {
        $this->adresseFixe = $adresseFixe;
        return $this;
    }

    /**
     * @return string
     */
    public function getEmail() {
        return $this->email;
    }

    /**
     * @param string $email
     * @return CoordonneesMajDTO
     */
    public function setEmail($email) {
        $this->email = $email;
        return $this;
    }

    /**
     * @return string
     */
    public function getNumTelPortable() {
        return $this->numTelPortable;
    }

    /**
     * @param string $numTelPortable
     * @return CoordonneesMajDTO
     */
    public function setNumTelPortable($numTelPortable) {
        $this->numTelPortable = $numTelPortable;
        return $this;
    }

    /**
     * @return string
     */
    public function getAnnee() {
        return $this->annee;
    }

    /**
     * @param string $annee
     * @return CoordonneesMajDTO
     */
    public function setAnnee($annee) {
        $this->annee = $annee;
        return $this;
    }

}
