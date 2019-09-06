#
# Table structure for table 'tx_news_domain_model_news'
#
CREATE TABLE tx_news_domain_model_news (
	tx_netc_bibliothek_news_datum int(11), 
	tx_netc_bibliothek_news_medienart tinytext,
	tx_netc_bibliothek_news_zugangsnummer int(11) DEFAULT '0' NOT NULL,
	tx_netc_bibliothek_news_titel text,
	tx_netc_bibliothek_news_untertitel text,
	tx_netc_bibliothek_news_verfasser text,
	tx_netc_bibliothek_news_urheber text,
	tx_netc_bibliothek_news_reihe text,
	tx_netc_bibliothek_news_verlag text,
	tx_netc_bibliothek_news_verlagort text,
	tx_netc_bibliothek_news_isbn text,
	tx_netc_bibliothek_news_signatur text,
	tx_netc_bibliothek_news_schlagwoerter text,
	tx_netc_bibliothek_news_alter text,
	tx_netc_bibliothek_news_reserviert tinyint(4) DEFAULT '0' NOT NULL,
	tx_netc_bibliothek_news_ausleihdatum int(11),
	tx_netc_bibliothek_news_ausgeliehen tinyint(4) DEFAULT '0' NOT NULL,
	tx_netc_bibliothek_news_antolin text,
	tx_netc_bibliothek_news_aufnahmedatum int(11),
	tx_netc_bibliothek_news_stoffkreis	text,
);