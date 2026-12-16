<?php

namespace hakuryo\ApogeeWSClient\DTO;

use stdClass;

class Commune
{

    /**
     * @var string $codeInsee
     */
    protected $codeInsee = null;

    /**
     * @var string $codePostal
     */
    protected $codePostal = null;

    /**
     * @var string $nomCommune
     */
    protected $nomCommune = null;

    /**
     * @var string $libAch
     */
    protected $libAch = null;

    public function __construct(stdClass $class)
    {
        foreach (get_object_vars($class) as $attr => $value) {
            if (property_exists($this, $attr)) {
                $this->$attr = $value;
            }
        }
    }

    /**
     * @return string
     */
    public function getCodeInsee()
    {
        return $this->codeInsee;
    }

    /**
     * @param string $codeInsee
     * @return Commune
     */
    public function setCodeInsee($codeInsee)
    {
        $this->codeInsee = $codeInsee;
        return $this;
    }

    /**
     * @return string
     */
    public function getCodePostal()
    {
        return $this->codePostal;
    }

    /**
     * @param string $codePostal
     * @return Commune
     */
    public function setCodePostal($codePostal)
    {
        $this->codePostal = $codePostal;
        return $this;
    }

    /**
     * @return string
     */
    public function getNomCommune()
    {
        return $this->nomCommune;
    }

    /**
     * @param string $nomCommune
     * @return Commune
     */
    public function setNomCommune($nomCommune)
    {
        $this->nomCommune = $nomCommune;
        return $this;
    }

    /**
     * @return string
     */
    public function getLibAch()
    {
        return $this->libAch;
    }

    /**
     * @param string $libAch
     * @return Commune
     */
    public function setLibAch($libAch)
    {
        $this->libAch = $libAch;
        return $this;
    }

}
