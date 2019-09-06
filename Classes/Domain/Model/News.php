<?php
namespace NetC\NetCBibliotheknews\Domain\Model;

/***************************************************************
 *  Copyright notice
 *
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

/**
 * News model
 *
 * @package TYPO3
 * @subpackage tx_news
 */
class News extends \GeorgRinger\News\Domain\Model\News {

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsDatum;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsMedienart;	

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsZugangsnummer;	

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsTitel;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsUntertitel;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsVerfasser;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsUrheber;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsReihe;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsVerlag;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsVerlagort;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsIsbn;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsSignatur;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsSchlagwoerter;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsAlter;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsReserviert;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsAusleihdatum;

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsAusgeliehen;	

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsAntolin;	

	/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsAufnahmedatum;	

			/**
	 * @var string
	 */
	protected $txNetcBibliothekNewsStoffkreis;	

	/**
	 * @param string $txNetcBibliothekNewsDatum
	 */
	public function settxNetcBibliothekNewsDatum($txNetcBibliothekNewsDatum){
		$this->txNetcBibliothekNewsDatum = $txNetcBibliothekNewsDatum;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsDatum(){
		return $this->txNetcBibliothekNewsDatum;
	}

	/**
	 * @param string $txNetcBibliothekNewsMedienart
	 */
	public function settxNetcBibliothekNewsMedienart($txNetcBibliothekNewsMedienart){
		$this->txNetcBibliothekNewsMedienart = $txNetcBibliothekNewsMedienart;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsMedienart(){
		return $this->txNetcBibliothekNewsMedienart;
	}	

	/**
	 * @param string $txNetcBibliothekNewsZugangsnummer
	 */
	public function settxNetcBibliothekNewsZugangsnummer($txNetcBibliothekNewsZugangsnummer){
		$this->txNetcBibliothekNewsZugangsnummer = $txNetcBibliothekNewsZugangsnummer;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsZugangsnummer(){
		return $this->txNetcBibliothekNewsZugangsnummer;
	}	

	/**
	 * @param string $txNetcBibliothekNewsTitel
	 */
	public function settxNetcBibliothekNewsTitel($txNetcBibliothekNewsTitel){
		$this->txNetcBibliothekNewsTitel = $txNetcBibliothekNewsTitel;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsTitel(){
		return $this->txNetcBibliothekNewsTitel;
	}	

	/**
	 * @param string $txNetcBibliothekNewsUntertitel
	 */
	public function settxNetcBibliothekNewsUntertitel($txNetcBibliothekNewsUntertitel){
		$this->txNetcBibliothekNewsUntertitel = $txNetcBibliothekNewsUntertitel;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsUntertitel(){
		return $this->txNetcBibliothekNewsUntertitel;
	}	

	/**
	 * @param string $txNetcBibliothekNewsVerfasser
	 */
	public function settxNetcBibliothekNewsVerfasser($txNetcBibliothekNewsVerfasser){
		$this->txNetcBibliothekNewsVerfasser = $txNetcBibliothekNewsVerfasser;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsVerfasser(){
		return $this->txNetcBibliothekNewsVerfasser;
	}	

	/**
	 * @param string $txNetcBibliothekNewsUrheber
	 */
	public function settxNetcBibliothekNewsUrheber($txNetcBibliothekNewsUrheber){
		$this->txNetcBibliothekNewsUrheber = $txNetcBibliothekNewsUrheber;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsUrheber(){
		return $this->txNetcBibliothekNewsUrheber;
	}	

	/**
	 * @param string $txNetcBibliothekNewsReihe
	 */
	public function settxNetcBibliothekNewsReihe($txNetcBibliothekNewsReihe){
		$this->txNetcBibliothekNewsReihe = $txNetcBibliothekNewsReihe;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsReihe(){
		return $this->txNetcBibliothekNewsReihe;
	}	

	/**
	 * @param string $txNetcBibliothekNewsVerlag
	 */
	public function settxNetcBibliothekNewsVerlag($txNetcBibliothekNewsVerlag){
		$this->txNetcBibliothekNewsVerlag = $txNetcBibliothekNewsVerlag;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsVerlag(){
		return $this->txNetcBibliothekNewsVerlag;
	}	

	/**
	 * @param string $txNetcBibliothekNewsVerlagort
	 */
	public function settxNetcBibliothekNewsVerlagort($txNetcBibliothekNewsVerlagort){
		$this->txNetcBibliothekNewsVerlagort = $txNetcBibliothekNewsVerlagort;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsVerlagort(){
		return $this->txNetcBibliothekNewsVerlagort;
	}	

	/**
	 * @param string $txNetcBibliothekNewsIsbn
	 */
	public function settxNetcBibliothekNewsIsbn($txNetcBibliothekNewsIsbn){
		$this->txNetcBibliothekNewsIsbn = $txNetcBibliothekNewsIsbn;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsIsbn(){
		return $this->txNetcBibliothekNewsIsbn;
	}	

	/**
	 * @param string $txNetcBibliothekNewsSignatur
	 */
	public function settxNetcBibliothekNewsSignatur($txNetcBibliothekNewsSignatur){
		$this->txNetcBibliothekNewsSignatur = $txNetcBibliothekNewsSignatur;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsSignatur(){
		return $this->txNetcBibliothekNewsSignatur;
	}	

	/**
	 * @param string $txNetcBibliothekNewsSchlagwoerter
	 */
	public function settxNetcBibliothekNewsSchlagwoerter($txNetcBibliothekNewsSchlagwoerter){
		$this->txNetcBibliothekNewsSchlagwoerter = $txNetcBibliothekNewsSchlagwoerter;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsSchlagwoerter(){
		return $this->txNetcBibliothekNewsSchlagwoerter;
	}	

	/**
	 * @param string $txNetcBibliothekNewsAlter
	 */
	public function settxNetcBibliothekNewsAlter($txNetcBibliothekNewsAlter){
		$this->txNetcBibliothekNewsAlter = $txNetcBibliothekNewsAlter;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsAlter(){
		return $this->txNetcBibliothekNewsAlter;
	}	

	/**
	 * @param string $txNetcBibliothekNewsReserviert
	 */
	public function settxNetcBibliothekNewsReserviert($txNetcBibliothekNewsReserviert){
		$this->txNetcBibliothekNewsReserviert = $txNetcBibliothekNewsReserviert;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsReserviert(){
		return $this->txNetcBibliothekNewsReserviert;
	}	

	/**
	 * @param string $txNetcBibliothekNewsAusleihdatum
	 */
	public function settxNetcBibliothekNewsAusleihdatum($txNetcBibliothekNewsAusleihdatum){
		$this->txNetcBibliothekNewsAusleihdatum = $txNetcBibliothekNewsAusleihdatum;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsAusleihdatum(){
		return $this->txNetcBibliothekNewsAusleihdatum;
	}

	/**
	 * @param string $txNetcBibliothekNewsAusgeliehen
	 */
	public function settxNetcBibliothekNewsAusgeliehen($txNetcBibliothekNewsAusgeliehen){
		$this->txNetcBibliothekNewsAusgeliehen = $txNetcBibliothekNewsAusgeliehen;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsAusgeliehen(){
		return $this->txNetcBibliothekNewsAusgeliehen;
	}

	/**
	 * @param string $txNetcBibliothekNewsAntolin
	 */
	public function settxNetcBibliothekNewsAntolin($txNetcBibliothekNewsAntolin){
		$this->txNetcBibliothekNewsAntolin = $txNetcBibliothekNewsAntolin;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsAntolin(){
		return $this->txNetcBibliothekNewsAntolin;
	}

	/**
	 * @param string $txNetcBibliothekNewsAufnahmedatum
	 */
	public function settxNetcBibliothekNewsAufnahmedatum($txNetcBibliothekNewsAufnahmedatum){
		$this->txNetcBibliothekNewsAufnahmedatum = $txNetcBibliothekNewsAufnahmedatum;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsAufnahmedatum(){
		return $this->txNetcBibliothekNewsAufnahmedatum;
	}

	/**
	 * @param string $txNetcBibliothekNewsStoffkreis
	 */
	public function settxNetcBibliothekNewsStoffkreis($txNetcBibliothekNewsStoffkreis){
		$this->txNetcBibliothekNewsStoffkreis = $txNetcBibliothekNewsStoffkreis;
	}

	/**
	 * @return string
	 */
	public function gettxNetcBibliothekNewsStoffkreis(){
		return $this->txNetcBibliothekNewsStoffkreis;
	}
}