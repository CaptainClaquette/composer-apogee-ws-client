<?php

namespace hakuryo\ApogeeWSClient\DTO;

use stdClass;

class AdresseDTO
{

    /**
     * @var Commune $commune
     */
    protected $commune = null;

    /**
     * @var string $libAd1
     */
    protected $libAd1 = null;

    /**
     * @var string $libAd2
     */
    protected $libAd2 = null;

    /**
     * @var string $libAd3
     */
    protected $libAd3 = null;

    /**
     * @var string $libAde
     */
    protected $libAde = null;

    /**
     * @var string $numTel
     */
    protected $numTel = null;

    /**
     * @var Pays $pays
     */
    protected $pays = null;

    public function __construct(stdClass $class)
    {
        foreach (get_object_vars($class) as $attr => $value) {
            if (!property_exists($this, $attr)) {
                continue;
            }

            $this->$attr = match ($attr) {
                'pays' => $value !== null ? new Pays($value) : null,
                'commune' => $value !== null ? new Commune($value) : null,
                default => $value
            };
        }
    }

    /**
     * @return Commune
     */
    public function getCommune(): Commune|null
    {
        return $this->commune;
    }

    /**
     * @param Commune $commune
     * @return AdresseDTO
     */
    public function setCommune($commune)
    {
        $this->commune = $commune;
        return $this;
    }

    /**
     * @return string
     */
    public function getLibAd1()
    {
        return $this->libAd1;
    }

    /**
     * @param string $libAd1
     * @return AdresseDTO
     */
    public function setLibAd1($libAd1)
    {
        $this->libAd1 = $libAd1;
        return $this;
    }

    /**
     * @return string
     */
    public function getLibAd2()
    {
        return $this->libAd2;
    }

    /**
     * @param string $libAd2
     * @return AdresseDTO
     */
    public function setLibAd2($libAd2)
    {
        $this->libAd2 = $libAd2;
        return $this;
    }

    /**
     * @return string
     */
    public function getLibAd3()
    {
        return $this->libAd3;
    }

    /**
     * @param string $libAd3
     * @return AdresseDTO
     */
    public function setLibAd3($libAd3)
    {
        $this->libAd3 = $libAd3;
        return $this;
    }

    /**
     * @return string
     */
    public function getLibAde()
    {
        return $this->libAde;
    }

    /**
     * @param string $libAde
     * @return AdresseDTO
     */
    public function setLibAde($libAde)
    {
        $this->libAde = $libAde;
        return $this;
    }

    /**
     * @return string
     */
    public function getNumTel()
    {
        return $this->numTel;
    }

    /**
     * @param string $numTel
     * @return AdresseDTO
     */
    public function setNumTel($numTel)
    {
        $this->numTel = $numTel;
        return $this;
    }

    /**
     * @return Pays
     */
    public function getPays(): Pays
    {
        return $this->pays;
    }

    /**
     * @param Pays $pays
     * @return AdresseDTO
     */
    public function setPays($pays)
    {
        $this->pays = $pays;
        return $this;
    }

    public function __toString(): string
    {
        return implode(' ', array_filter([
            $this->libAd1,
            $this->libAd2,
            $this->libAd3,
            $this->libAde,
            $this->commune?->getCodePostal(),
            $this->commune?->getLibAch()
        ], static fn($value) => $value !== null && $value !== ''));
    }

}
