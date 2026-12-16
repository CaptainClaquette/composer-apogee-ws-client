<?php
namespace hakuryo\ApogeeWSClient\DTO;
class MettreAJourAdressesEtudiant
{

    /**
     * @var CoordonneesMajDTO $_coordonnees
     */
    protected $_coordonnees = null;

    /**
     * @var string $_codEtu
     */
    protected $_codEtu = null;

    /**
     * @param CoordonneesMajDTO $_coordonnees
     * @param string $_codEtu
     */
    public function __construct($_codEtu)
    {
      $this->_codEtu = $_codEtu;
    }

    /**
     * @return CoordonneesMajDTO
     */
    public function get_coordonnees()
    {
      return $this->_coordonnees;
    }

    /**
     * @param CoordonneesMajDTO $_coordonnees
     * @return mettreAJourAdressesEtudiant
     */
    public function set_coordonnees($_coordonnees)
    {
      $this->_coordonnees = $_coordonnees;
      return $this;
    }

    /**
     * @return string
     */
    public function get_codEtu()
    {
      return $this->_codEtu;
    }

    /**
     * @param string $_codEtu
     * @return mettreAJourAdressesEtudiant
     */
    public function set_codEtu($_codEtu)
    {
      $this->_codEtu = $_codEtu;
      return $this;
    }

}
