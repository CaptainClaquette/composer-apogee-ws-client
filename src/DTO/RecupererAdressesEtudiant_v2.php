<?php
namespace hakuryo\ApogeeWSClient\DTO;
class RecupererAdressesEtudiant_v2
{

    /**
     * @var string $_codEtu
     */
    protected $_codEtu = null;

    /**
     * @var string $_annee
     */
    protected $_annee = null;

    /**
     * @var string $_recupAnnuaire
     */
    protected $_recupAnnuaire = null;

    /**
     * @param string $_codEtu
     * @param string $_annee
     * @param string $_recupAnnuaire
     */
    public function __construct($_codEtu, $_annee, $_recupAnnuaire)
    {
      $this->_codEtu = $_codEtu;
      $this->_annee = $_annee;
      $this->_recupAnnuaire = $_recupAnnuaire;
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
     * @return recupererAdressesEtudiant_v2
     */
    public function set_codEtu($_codEtu)
    {
      $this->_codEtu = $_codEtu;
      return $this;
    }

    /**
     * @return string
     */
    public function get_annee()
    {
      return $this->_annee;
    }

    /**
     * @param string $_annee
     * @return recupererAdressesEtudiant_v2
     */
    public function set_annee($_annee)
    {
      $this->_annee = $_annee;
      return $this;
    }

    /**
     * @return string
     */
    public function get_recupAnnuaire()
    {
      return $this->_recupAnnuaire;
    }

    /**
     * @param string $_recupAnnuaire
     * @return recupererAdressesEtudiant_v2
     */
    public function set_recupAnnuaire($_recupAnnuaire)
    {
      $this->_recupAnnuaire = $_recupAnnuaire;
      return $this;
    }

}
