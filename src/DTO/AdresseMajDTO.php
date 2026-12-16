<?php
namespace hakuryo\ApogeeWSClient\DTO;

class AdresseMajDTO
{

    /**
     * @var CommuneMajDTO $commune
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
     * @var string $codPays
     */
    protected $codPays = null;

    public function __construct(AdresseDTO $class)
    {
        $this->libAd1 = $class->getLibAd1();
        $this->libAd2 = $class->getLibAd2();
        $this->libAd3 = $class->getLibAd3();
        $this->libAde = $class->getLibAde();

        $this->numTel = $class->getNumTel();
        $this->commune = $class->getCommune() != null ? new CommuneMajDTO($class->getCommune()->getCodeInsee(), $class->getCommune()->getCodePostal()) : null;
        $this->codPays = $class->getPays()->getCodPay();
    }

    /**
     * @return CommuneMajDTO
     */
    public function getCommune()
    {
        return $this->commune;
    }

    /**
     * @param CommuneMajDTO $commune
     * @return AdresseMajDTO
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
     * @return AdresseMajDTO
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
     * @return AdresseMajDTO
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
     * @return AdresseMajDTO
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
     * @return AdresseMajDTO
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
     * @return AdresseMajDTO
     */
    public function setNumTel($numTel)
    {
        $this->numTel = $numTel;
        return $this;
    }

    /**
     * @return string
     */
    public function getCodPays()
    {
        return $this->codPays;
    }

    /**
     * @param string $codPays
     * @return AdresseMajDTO
     */
    public function setCodPays($codPays)
    {
        $this->codPays = $codPays;
        return $this;
    }

}
