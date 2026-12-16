<?php
namespace hakuryo\ApogeeWSClient\DTO;
class CommuneMajDTO {

    /**
     * @var string $codeInsee
     */
    protected $codeInsee = null;

    /**
     * @var string $codePostal
     */
    protected $codePostal = null;

    public function __construct($codeInsee, $codePostal) {
        $this->codeInsee = $codeInsee;
        $this->codePostal = $codePostal;
    }

    /**
     * @return string
     */
    public function getCodeInsee() {
        return $this->codeInsee;
    }

    /**
     * @param string $codeInsee
     * @return CommuneMajDTO
     */
    public function setCodeInsee($codeInsee) {
        $this->codeInsee = $codeInsee;
        return $this;
    }

    /**
     * @return string
     */
    public function getCodePostal() {
        return $this->codePostal;
    }

    /**
     * @param string $codePostal
     * @return CommuneMajDTO
     */
    public function setCodePostal($codePostal) {
        $this->codePostal = $codePostal;
        return $this;
    }

}
