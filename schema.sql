-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Erstellungszeit: 27. Apr 2026 um 09:34
-- Server-Version: 10.5.29-MariaDB-0+deb11u1-log
-- PHP-Version: 8.2.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Datenbank: `storage`
--
CREATE DATABASE IF NOT EXISTS `storage` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `storage`;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_auftrag`
--

CREATE TABLE `kdb_auftrag` (
  `auftrag` int(11) NOT NULL,
  `kunde` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_fahrtenbuch`
--

CREATE TABLE `kdb_fahrtenbuch` (
  `id` int(11) NOT NULL,
  `datum` date NOT NULL DEFAULT current_timestamp(),
  `distanz` int(11) NOT NULL DEFAULT 0,
  `kunde` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_kunde`
--

CREATE TABLE `kdb_kunde` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `strasse_nr` text NOT NULL,
  `plz_ort` text NOT NULL,
  `email` text NOT NULL,
  `telefon` text NOT NULL,
  `netzbetreiber` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_status`
--

CREATE TABLE `kdb_status` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `farbe` varchar(7) NOT NULL DEFAULT '',
  `textfarbe` varchar(7) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `kdb_status` (`id`, `name`, `farbe`, `textfarbe`) VALUES
(1, 'neu', '', ''),
(2, 'NAB gestellt', '#ffe08a', '#000000'),
(3, 'NAB abgeschlossen', '#ffb74d', '#000000'),
(4, 'Abnahmetermin steht aus', '#81d4fa', '#000000'),
(5, 'Abnahmetermin absolviert', '#4fc3f7', '#000000'),
(6, 'Fertig gemeldet', '#ce93d8', '#000000'),
(7, 'Durch Netzbetreiber abgenommen', '#9575cd', '#ffffff'),
(8, 'Rechnung gestellt', '#ef9a9a', '#000000'),
(9, 'Rechnung bezahlt', '#66bb6a', '#000000');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_leistung`
--

CREATE TABLE `kdb_leistung` (
  `id` int(11) NOT NULL,
  `rechnung` int(11) NOT NULL,
  `anzahl` int(11) NOT NULL,
  `beschreibung` text NOT NULL,
  `einzelpreis` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_messgroessen`
--

CREATE TABLE `kdb_messgroessen` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `einheit` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Daten für Tabelle `kdb_messgroessen`
--

INSERT INTO `kdb_messgroessen` (`id`, `name`, `einheit`) VALUES
(1, 'Spannungsfall', '%'),
(2, 'Schleifenimpedanz', 'Ohm'),
(3, 'Widerstand PE', 'Ohm'),
(4, 'Auslösezeit FI', 'ms'),
(5, 'Auslösestrom FI', 'mA'),
(6, 'Isolationswiderstand', 'MOhm');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_messungen`
--

CREATE TABLE `kdb_messungen` (
  `id` int(11) NOT NULL,
  `kunde` int(11) NOT NULL,
  `datum` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_messwerte`
--

CREATE TABLE `kdb_messwerte` (
  `id` int(11) NOT NULL,
  `messung` int(11) NOT NULL,
  `messgroesse` int(11) NOT NULL,
  `ort` text DEFAULT NULL,
  `wert` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_netzbetreiber`
--

CREATE TABLE `kdb_netzbetreiber` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `uri` text NOT NULL,
  `telefon` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Daten für Tabelle `kdb_netzbetreiber`
--

INSERT INTO `kdb_netzbetreiber` (`id`, `name`, `uri`, `telefon`) VALUES
(1, 'RheinNetz GmbH', 'https://inbetriebsetzungen.rheinenergie.com/appDirect/Kundenmarktplatz/index.html', '0221 17866651'),
(2, 'WestNetz', 'https://service.westnetz.de/iportal/installateuraccount/login', '0800 44685463'),
(3, 'Stadtwerke Homburg', 'https://netz-portal.stadtwerke-homburg.de/hap-fe/bo/#/home', '06841/694-190'),
(4, 'EAM', 'https://domino01.eam.de/portal/portal.nsf/home_anonymous.xsp', ''),
(5, 'Netz & Service', 'https://netzportal.geoportal-nordhessen.de/appDirect/Kundenmarktplatz/index.html', ''),
(6, 'VEWSaar', 'https://www.vewsaar.de/index.php?id=41', ''),
(7, 'Stadtwerke Lippe/Weser', 'https://www.stadtwerke-lippe-weser-service.de/', ''),
(8, 'Stadtwerke Detmold', 'https://netzanschlussportal.stadtwerke-detmold.de/', '05231 607-401'),
(9, 'Versorgungsbetriebe Hann-Münden', 'https://vhm-installateur.ecp.epilot.io/login', ''),
(10, 'EWF', 'https://iportal.ewf.de/login', '05631 955-1001'),
(11, 'Stadtwerke Heidelberg', 'https://netzportal.swhd.de/appDirect/Kundenmarktplatz/index.html', ''),
(12, 'Energie Marburg-Biedenkopf', 'https://tools.gipsprojekt.de/marburg/Netzanschlussportal/Startseite/Willkommen-im-Netzanschlussportal.html', '+496421205250');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kdb_rechnung`
--

CREATE TABLE `kdb_rechnung` (
  `id` int(11) NOT NULL,
  `kunde` int(11) NOT NULL,
  `datum` date NOT NULL DEFAULT current_timestamp(),
  `ust` int(11) NOT NULL DEFAULT 19,
  `netto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `summe` decimal(10,2) NOT NULL DEFAULT 0.00,
  `verschickt` date NOT NULL DEFAULT '0000-00-00',
  `bezahlt` date NOT NULL DEFAULT '0000-00-00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `kdb_auftrag`
--
ALTER TABLE `kdb_auftrag`
  ADD PRIMARY KEY (`auftrag`),
  ADD KEY `fkey_kunde` (`kunde`);

--
-- Indizes für die Tabelle `kdb_fahrtenbuch`
--
ALTER TABLE `kdb_fahrtenbuch`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fahrtenbuch` (`kunde`);

--
-- Indizes für die Tabelle `kdb_kunde`
--
ALTER TABLE `kdb_kunde`
  ADD PRIMARY KEY (`id`),
  ADD KEY `netzbetreiber` (`netzbetreiber`);

--
-- Indizes für die Tabelle `kdb_leistung`
--
ALTER TABLE `kdb_leistung`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fkey_re_leistung` (`rechnung`);

--
-- Indizes für die Tabelle `kdb_messgroessen`
--
ALTER TABLE `kdb_messgroessen`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `kdb_messungen`
--
ALTER TABLE `kdb_messungen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_messungen` (`kunde`);

--
-- Indizes für die Tabelle `kdb_messwerte`
--
ALTER TABLE `kdb_messwerte`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_messwerte` (`messung`),
  ADD KEY `fk_messgroesse` (`messgroesse`);

--
-- Indizes für die Tabelle `kdb_netzbetreiber`
--
ALTER TABLE `kdb_netzbetreiber`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `kdb_rechnung`
--
ALTER TABLE `kdb_rechnung`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fkey_re_kunde` (`kunde`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `kdb_auftrag`
--
ALTER TABLE `kdb_auftrag`
  MODIFY `auftrag` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `kdb_fahrtenbuch`
--
ALTER TABLE `kdb_fahrtenbuch`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `kdb_kunde`
--
ALTER TABLE `kdb_kunde`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `kdb_leistung`
--
ALTER TABLE `kdb_leistung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `kdb_messgroessen`
--
ALTER TABLE `kdb_messgroessen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT für Tabelle `kdb_messungen`
--
ALTER TABLE `kdb_messungen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `kdb_messwerte`
--
ALTER TABLE `kdb_messwerte`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `kdb_netzbetreiber`
--
ALTER TABLE `kdb_netzbetreiber`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT für Tabelle `kdb_rechnung`
--
ALTER TABLE `kdb_rechnung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `kdb_auftrag`
--
ALTER TABLE `kdb_auftrag`
  ADD CONSTRAINT `fkey_kunde` FOREIGN KEY (`kunde`) REFERENCES `kdb_kunde` (`id`);

--
-- Constraints der Tabelle `kdb_fahrtenbuch`
--
ALTER TABLE `kdb_fahrtenbuch`
  ADD CONSTRAINT `fk_fahrtenbuch` FOREIGN KEY (`kunde`) REFERENCES `kdb_kunde` (`id`);

--
-- Constraints der Tabelle `kdb_kunde`
--
ALTER TABLE `kdb_kunde`
  ADD CONSTRAINT `fkey_netzbetreiber` FOREIGN KEY (`netzbetreiber`) REFERENCES `kdb_netzbetreiber` (`id`);

--
-- Constraints der Tabelle `kdb_leistung`
--
ALTER TABLE `kdb_leistung`
  ADD CONSTRAINT `fkey_re_leistung` FOREIGN KEY (`rechnung`) REFERENCES `kdb_rechnung` (`id`);

--
-- Constraints der Tabelle `kdb_messungen`
--
ALTER TABLE `kdb_messungen`
  ADD CONSTRAINT `fk_messungen` FOREIGN KEY (`kunde`) REFERENCES `kdb_kunde` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints der Tabelle `kdb_messwerte`
--
ALTER TABLE `kdb_messwerte`
  ADD CONSTRAINT `fk_messgroesse` FOREIGN KEY (`messgroesse`) REFERENCES `kdb_messgroessen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_messwerte` FOREIGN KEY (`messung`) REFERENCES `kdb_messungen` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints der Tabelle `kdb_rechnung`
--
ALTER TABLE `kdb_rechnung`
  ADD CONSTRAINT `fkey_re_kunde` FOREIGN KEY (`kunde`) REFERENCES `kdb_kunde` (`id`);
COMMIT;


-- Migration für bestehende Datenbanken:
-- (siehe CREATE TABLE kdb_status oben, dann:)
-- ALTER TABLE `kdb_kunde` ADD COLUMN `status` int(11) NOT NULL DEFAULT 1;
-- ALTER TABLE `kdb_kunde` ADD CONSTRAINT `fkey_status` FOREIGN KEY (`status`) REFERENCES `kdb_status` (`id`);

-- Termine:
-- CREATE TABLE `kdb_termin` (
--   `id` int(11) NOT NULL AUTO_INCREMENT,
--   `kunde` int(11) NOT NULL,
--   `termin` datetime NOT NULL,
--   `kommentar` varchar(255) NOT NULL DEFAULT '',
--   PRIMARY KEY (`id`),
--   KEY `termin` (`termin`),
--   CONSTRAINT `fkey_termin_kunde` FOREIGN KEY (`kunde`) REFERENCES `kdb_kunde` (`id`) ON DELETE CASCADE
-- ) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
