<?php

namespace hakuryo\ApogeeWSClient\DTO;

use stdClass;

/**
 * Description of AdressesEtudiant
 *
 * @author dere01
 */
class AdressesEtudiant
{

    protected $email;
    protected $emailAnnuaire;
    protected $loginAnnuaire;
    protected $numTelPortable;
    protected $annee;
    protected $adresseFixe;
    protected $adresseAnnuelle;
    protected $typeHebergement;

    public function __construct(stdClass $class)
    {
        foreach (get_object_vars($class) as $attr => $value) {
            if (!property_exists($this, $attr)) {
                continue;
            }

            $this->$attr = match ($attr) {
                'typeHebergement' => $value !== null ? new TypeHebergement($value) : null,
                'adresseAnnuelle', 'adresseFixe' => $value !== null ? new AdresseDTO($value) : null,
                default => $value
            };
        }
    }

    function getEmail()
    {
        return $this->email;
    }

    function getEmailAnnuaire()
    {
        return $this->emailAnnuaire;
    }

    function getLoginAnnuaire()
    {
        return $this->loginAnnuaire;
    }

    function getNumTelPortable()
    {
        return $this->numTelPortable;
    }

    function getAnnee()
    {
        return $this->annee;
    }

    function getAdresseFixe(): AdresseDTO
    {
        return $this->adresseFixe;
    }

    function getAdresseAnnuelle(): AdresseDTO
    {
        return $this->adresseAnnuelle;
    }

    function getTypeHebergement(): TypeHebergement
    {
        return $this->typeHebergement;
    }

}
