<?php
namespace hakuryo\ApogeeWSClient\DTO;
use stdClass;

class Pays {

    /**
     * @var string $codPay
     */
    protected $codPay = null;

    /**
     * @var string $libPay
     */
    protected $libPay = null;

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
    public function getCodPay() {
        return $this->codPay;
    }

    /**
     * @param string $codPay
     * @return Pays
     */
    public function setCodPay($codPay) {
        $this->codPay = $codPay;
        return $this;
    }

    /**
     * @return string
     */
    public function getLibPay() {
        return $this->libPay;
    }

    /**
     * @param string $libPay
     * @return Pays
     */
    public function setLibPay($libPay) {
        $this->libPay = $libPay;
        return $this;
    }

}
