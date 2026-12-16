<?php

namespace hakuryo\ApogeeWSClient\Client;

use hakuryo\ApogeeWSClient\DTO\AdresseMajDTO;
use hakuryo\ApogeeWSClient\DTO\AdressesEtudiant;
use hakuryo\ApogeeWSClient\DTO\CoordonneesMajDTO;
use hakuryo\ApogeeWSClient\DTO\MettreAJourAdressesEtudiant;
use hakuryo\ApogeeWSClient\DTO\RecupererAdressesEtudiant_v2;
use hakuryo\ConfigParser\ConfigParser;
use InvalidArgumentException;
use SoapClient;

class EtudiantMetierClient extends SoapClient
{
    const MANDATORY_KEY = ['WSDL'];

    public function __construct(string $wsdl, array $options = [])
    {
        $options = array_replace(['trace' => false, 'connection_timeout' => 30], $options);
        $options['exceptions'] = true;

        parent::__construct($wsdl, $options);
    }

    public static function fromFile(string $path, ?string $section = null): self
    {
        $config = ConfigParser::parse($path, $section, self::MANDATORY_KEY);
        self::verifyConfig($config);
        return new self(
            $config->WSDL,
            ['trace' => $config->TRACE ?? false, 'connection_timeout' => $config->TIMEOUT ?? 30]
        );
    }

    public function recupererAdressesEtudiant_v2(
        string $codEtu,
        string $annee,
        string $recupAnnuaire = ""
    ): AdressesEtudiant {
        $parameters = new RecupererAdressesEtudiant_v2($codEtu, $annee, $recupAnnuaire);
        $result = $this->__soapCall('recupererAdressesEtudiant_v2', [$parameters]);
        if (
            !isset($result->recupererAdressesEtudiantReturn) ||
            !($result->recupererAdressesEtudiantReturn instanceof \stdClass)
        ) {
            throw new \UnexpectedValueException(
                'Invalid response from recupererAdressesEtudiant_v2'
            );
        }
        return new AdressesEtudiant($result->recupererAdressesEtudiantReturn);
    }

    /**
     * @throws \SoapFault
     * @throws \UnexpectedValueException
     */
    public function setAdresseMail(string $codEtu, string $annee, string $mail): void
    {
        $adresses = $this->recupererAdressesEtudiant_v2($codEtu, $annee);
        $coordonnees = new CoordonneesMajDTO();

        $coordonnees->setAdresseAnnuelle(new AdresseMajDTO($adresses->getAdresseAnnuelle()));

        $coordonnees->setAdresseFixe(new AdresseMajDTO($adresses->getAdresseFixe()));

        $coordonnees->setAnnee($annee);
        $coordonnees->setTypeHebergement($adresses->getTypeHebergement()->getCodTypeHebergement());
        $coordonnees->setNumTelPortable($adresses->getNumTelPortable());
        $coordonnees->setEmail($mail);

        $parameters = new MettreAJourAdressesEtudiant($codEtu);
        $parameters->set_coordonnees($coordonnees);
        $this->__soapCall('mettreAJourAdressesEtudiant', [$parameters]);
    }

    private static function verifyConfig(\stdClass $config): void
    {
        if (!is_string($config->WSDL) || trim($config->WSDL) === '') {
            throw new InvalidArgumentException(
                'WSDL must be a non-empty string'
            );
        }

        if (property_exists($config, 'TRACE') && !is_bool($config->TRACE)) {
            throw new InvalidArgumentException(
                'TRACE must be a boolean'
            );
        }

        if (property_exists($config, 'TIMEOUT') && (!is_int($config->TIMEOUT) || $config->TIMEOUT < 1)) {
            throw new InvalidArgumentException(
                'TIMEOUT must be a positive integer'
            );
        }
    }
}