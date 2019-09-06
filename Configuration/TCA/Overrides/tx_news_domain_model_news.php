<?php
if (!defined('TYPO3_MODE')) {
	die ('Access denied.');
}
$tempColumns = array(
	'tx_netc_bibliothek_news_datum' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_datum',
		'config' => array(
	        'type' => 'input',
	        'renderType' => 'inputDateTime',
	        'eval' => 'datetime',
		)
	),
	'tx_netc_bibliothek_news_medienart' => array(
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_medienart',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_zugangsnummer' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_zugangsnummer',
		'config' => array(
			'type' => 'input',
			'size' => '30',
		    'eval' => 'trim,int',
		)
	),
	'tx_netc_bibliothek_news_titel' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_titel',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_untertitel' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_untertitel',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_verfasser' => array(
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_verfasser',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),	
	'tx_netc_bibliothek_news_urheber' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_urheber',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_reihe' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_reihe',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_verlag' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_verlag',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_verlagort' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_verlagort',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_isbn' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_isbn',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_signatur' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_signatur',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_schlagwoerter' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_schlagwoerter',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_alter' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_alter',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_reserviert' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_reserviert',
		'config' => array(
      		'type' => 'check',
      		'items' => [
         		['ja', '1'],      		
      		],
		)
	),
	'tx_netc_bibliothek_news_ausleihdatum' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_ausleihdatum',
		'config' => array(
	        'type' => 'input',
	        'renderType' => 'inputDateTime',
	        'eval' => 'datetime',
		)
	),
	'tx_netc_bibliothek_news_ausgeliehen' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_ausgeliehen',
		'config' => array(
      		'type' => 'check',
      		'items' => [
         		['ja', '1'],       		
      		],
		)
	),
	'tx_netc_bibliothek_news_antolin' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_antolin',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),
	'tx_netc_bibliothek_news_aufnahmedatum' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_aufnahmedatum',
		'config' => array(
	        'type' => 'input',
	        'renderType' => 'inputDateTime',
	        'eval' => 'datetime',
		)
	),
	'tx_netc_bibliothek_news_stoffkreis' => array(
		'exclude' => 1,
		'label' => 'LLL:EXT:netc_bibliothek_news/Resources/Private/Language/locallang_db.xlf:tx_news_domain_model_news.tx_netc_bibliothek_news_stoffkreis',
		'config' => array(
			'type' => 'input',
			'size' => '30',
			'eval' => 'trim',
		)
	),											

);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('tx_news_domain_model_news', $tempColumns, true);
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes('tx_news_domain_model_news','--div--;Buchdetails,tx_netc_bibliothek_news_datum, tx_netc_bibliothek_news_medienart, tx_netc_bibliothek_news_zugangsnummer, tx_netc_bibliothek_news_titel, tx_netc_bibliothek_news_untertitel, tx_netc_bibliothek_news_verfasser, tx_netc_bibliothek_news_urheber, tx_netc_bibliothek_news_reihe, tx_netc_bibliothek_news_verlag, tx_netc_bibliothek_news_verlagort, tx_netc_bibliothek_news_isbn, tx_netc_bibliothek_news_signatur, tx_netc_bibliothek_news_schlagwoerter, tx_netc_bibliothek_news_alter, 	tx_netc_bibliothek_news_reserviert, tx_netc_bibliothek_news_ausleihdatum, tx_netc_bibliothek_news_ausgeliehen, tx_netc_bibliothek_news_antolin, tx_netc_bibliothek_news_aufnahmedatum, tx_netc_bibliothek_news_stoffkreis');