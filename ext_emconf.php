<?php

/***************************************************************
 *
 *
 * Manual updates:
 * Only the data in the array - everything else is removed by next
 * writing. "version" and "dependencies" must not be touched!
 ***************************************************************/

$EM_CONF[$_EXTKEY] = array (
	'title' => 'Bibliothek Bücher mit News',
	'description' => 'Erweitert EXT:news mit zusätzlichen Felder für Bücherliste.',
	'category' => 'fe',
	'version' => '1.0.0',
	'state' => 'stable',
	'uploadfolder' => true,
	'createDirs' => '',
	'clearcacheonload' => true,
	'author' => 'Angelo Previtali',
	'author_email' => 'angelo.previtali@netconsult.ch',
	'author_company' => '',
	'constraints' => 
	array (
		'depends' => 
		array (
			'typo3' => '7.6.0-10.4.99',
			'news' => '5.0.0-7.9.99',
		),
		'conflicts' => 
		array (
		),
		'suggests' => 
		array (
		),
	),
);

