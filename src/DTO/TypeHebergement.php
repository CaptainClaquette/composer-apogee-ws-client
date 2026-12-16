<?php
namespace hakuryo\ApogeeWSClient\DTO;
use stdClass;

class TypeHebergement {

    /**
     * @var string $codTypeHebergement
     */
    protected $codTypeHebergement = null;

    /**
     * @var string $libTypeHebergement
     */
    protected $libTypeHebergement = null;

    /**
     * @var string $libWebTypeHebergement
     */
    protected $libWebTypeHebergement = null;

    /**
     * @var string $temEnSveTypeHebergement
     */
    protected $temEnSveTypeHebergement = null;

    /**
     * @var string $temMinTypeHebergement
     */
    protected $temMinTypeHebergement = null;

    public function __construct(stdClass $class) {
        foreach (get_object_vars($class) as $attr => $value) {
            if (property_exists($this, $attr)) {
                $this->$attr = $value;
            }
        }
    }

    /**
     * @return string
     */
    public function getCodTypeHebergement() {
        return $this->codTypeHebergement;
    }

    /**
     * @param string $codTypeHebergement
     * @return TypeHebergement
     */
    public function setCodTypeHebergement($codTypeHebergement) {
        $this->codTypeHebergement = $codTypeHebergement;
        return $this;
    }

    /**
     * @return string
     */
    public function getLibTypeHebergement() {
        return $this->libTypeHebergement;
    }

    /**
     * @param string $libTypeHebergement
     * @return TypeHebergement
     */
    public function setLibTypeHebergement($libTypeHebergement) {
        $this->libTypeHebergement = $libTypeHebergement;
        return $this;
    }

    /**
     * @return string
     */
    public function getLibWebTypeHebergement() {
        return $this->libWebTypeHebergement;
    }

    /**
     * @param string $libWebTypeHebergement
     * @return TypeHebergement
     */
    public function setLibWebTypeHebergement($libWebTypeHebergement) {
        $this->libWebTypeHebergement = $libWebTypeHebergement;
        return $this;
    }

    /**
     * @return string
     */
    public function getTemEnSveTypeHebergement() {
        return $this->temEnSveTypeHebergement;
    }

    /**
     * @param string $temEnSveTypeHebergement
     * @return TypeHebergement
     */
    public function setTemEnSveTypeHebergement($temEnSveTypeHebergement) {
        $this->temEnSveTypeHebergement = $temEnSveTypeHebergement;
        return $this;
    }

    /**
     * @return string
     */
    public function getTemMinTypeHebergement() {
        return $this->temMinTypeHebergement;
    }

    /**
     * @param string $temMinTypeHebergement
     * @return TypeHebergement
     */
    public function setTemMinTypeHebergement($temMinTypeHebergement) {
        $this->temMinTypeHebergement = $temMinTypeHebergement;
        return $this;
    }

}
