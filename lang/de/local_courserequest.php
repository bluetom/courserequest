<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Local plugin "courserequest" - Language pack
 *
 * @package    local_courserequest
 * @copyright  2021 Thomas Niedermaier, Medical University of Vienna <thomas.niedermaier@meduniwien.ac.at>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Kursantrag';
$string['pagetitle'] = 'Kursantrag';
$string['pageheading'] = 'Kursantrag';
$string['privacy:metadata'] = 'Das Plugin courserequest ermöglicht fixe Adressen für Kursmodule zu generieren.';
$string['lvnumber'] = 'LV-ID MedCampus';
$string['lvnumber_help'] = 'Zum Beispiel: 800.001 oder 654.010. Sie können hier auch mehrere LV-IDs angeben, wenn nötig.';
$string['groupduplicate'] = 'Duplikat?';
$string['groupduplicate_help'] = 'Wenn Sie einen bestehenden Kurs aus einem Vorsemester ohne Studierende dupliziert haben möchten klicken Sie bitte hier.

Aus welchem Semester soll der Kurs dupliziert werden? Z.B. \'SS20\' oder \'WS21\'.
';
$string['duplicationsemester'] = 'Ja&nbsp;&nbsp;&nbsp; Semester:';
$string['groupimport'] = 'Studierende importieren?';
$string['groupimport_help'] = 'Sollen wir den Import der Studierenden aus MedCampus einrichten?

Sollen die (Klein-)Gruppen aus MedCampus mit-importiert werden?
';
$string['importgroups'] = 'Ja&nbsp;&nbsp;&nbsp; inklusive Gruppen:';
$string['courserequestnotifyemail'] = 'Benutzer/in {$a->user} hat einen Kurs beantragt: ';
$string['tableheaderlvnumber'] = 'LV-ID';
$string['tableheaderduplicate'] = 'Duplizieren/Semester';
$string['tableheaderimport'] = 'Import Studierende/Gruppen';
$string['nocourserequestfound'] = 'Keine erweiterten Antragsdaten vorhanden.';
$string['courserequests'] = 'Archiv Kursanträge';
$string['backtopending'] = 'Zurück zu den aktuellen Anträgen';
$string['tocourserequests'] = 'Zum Kursantrags-Archiv';
$string['duplicate'] = 'Duplikat';
$string['rejectduplicatemessage'] = 'Der Antrag wurde angenommen und der Kurs wird dupliziert.';
$string['rejectduplicatesubject'] = 'Antrag auf Duplizierung eines Kurses';

$string['intro_intro'] = 'Bitte stellen Sie sich folgende Fragen, bevor Sie diesen Antrag ausfüllen:';
$string['intro_line1q'] = 'Soll der Moodle-Kurs neu (leer) erstellt werden, oder möchten Sie ein Duplikat des Vorgänger-Kurses ohne Studierende?';
$string['intro_line1a'] = 'Wenn Sie ein Duplikat wünschen dann markieren Sie bitte die entsprechende Option im Antrag. Wenn Sie kein Semester angeben duplizieren wir den jüngsten Kurs.';
$string['intro_line2q'] = 'Unterstützt der gewünschte Moodle-Kurs eine Lehrveranstaltung, die in MedCampus administriert wird?';
$string['intro_line2a'] = 'Dann geben Sie bitte im Feld \'LV-ID MedCampus\' die LV-ID aus Medcampus an (z.B. \'800.000\').';
$string['intro_line3q'] = 'Möchten Sie, dass wir im gewünschten Kurs einen automatischen Import der Studierenden aus MedCampus einrichten?';
$string['intro_line3a'] = 'Dann klicken Sie bitte die Option \'Studierenden-Import\' an. Hier können Sie auch angeben, ob die Kleingruppen importiert werden sollen.';
$string['intro_notification'] = 'Hinweis: Formular-Felder, die mit einem Rufzeichen versehen sind, müssen ausgefüllt werden.';
$string['messageprovider:courserequest_notification'] = 'Benachrichtigung neuer Kursantrag';
$string['pending'] = 'Kursanträge';
