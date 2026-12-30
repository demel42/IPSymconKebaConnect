# IPSymconKebaConnect

[![IPS-Version](https://img.shields.io/badge/Symcon_Version-8.2+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)
7. [Versions-Historie](#7-versions-historie)

## 1. Funktionsumfang

Anbindung einer Wallbox vom Typ KEBA KeContact P30 (bzw. einer baugleichen BMW Wallbox) über die UDP-Schnittstelle:

- Abruf von Status, Messwerten (Strom, Spannung, Leistung, Energie) und Geräteinformationen; Statusänderungen werden zusätzlich per Broadcast der Wallbox empfangen
- Freigabe/Sperre des Ladevorgangs, Setzen von maximalem Ladestrom und Energielimit, Entriegeln des Steckers
- Autorisierung von Ladevorgängen per RFID sowie Ausgabe von Texten auf dem Display
- optional Speicherung und Darstellung der Lade-Historie, Energieverbrauch pro RFID
- optional PV-Überschussladung und Phasenumschaltung über Ausgang X2
- Überwachung der Erreichbarkeit der Wallbox (Instanz-Status, optional Meldung)

## 2. Voraussetzungen

- Symcon ab Version 8.2
- eine Keba KeContact P30-fähige Wallbox oder eine BMW Wallbox

Hinweis: Die Statusvariablen werden ausschließlich vom Modul beschrieben; ein `SetValue()` aus eigenen Skripten auf diese Variablen ist nicht möglich (ab Version 2.0).

Hinweis: es können beliebig viele Keba-Wallboxen gleichzeitig und unabhängig betrieben werden

## 3. Installation

### a. Laden des Moduls

Die Webconsole von IP-Symcon mit _http://\<IP-Symcon IP\>:3777/console/_ öffnen.

Den **Modulstore** öffnen und im Suchfeld nun `KebaConnect` eingeben, das Modul auswählen und auf _Installieren_ auswählen.
Alternativ kann das Modul auch über **ModulControl** (im Objektbaum innerhalb _Kern Instanzen_ die Instanz _Modules_) installiert werden,
als URL muss `https://github.com/demel42/IPSymconKebaConnect` angegeben werden.

### b. Einrichtung des Geräte-Moduls

In IP-Symcon nun unterhalb des Wurzelverzeichnisses die Funktion _Instanz hinzufügen_ auswählen, als Hersteller _Keba_ und als Gerät _KeConnectP30udp_ auswählen.

Es wird automatisch eine I/O-Instanz vom Type _UDP-Client_ angelegt und das Konfigurationsformular dieser Instanz geöffnet.

Die Konfiguration des UDP-Client wird komplett über die Keba-Geräteinstanz gesteuert.
Hinweis: der UDP-Client dient ausschliesslich zum Empfang von Broadcasts der Wallbox

In dem Konfigurationsformular der KebaConnect-Instanz kann man u.a. konfigurieren, welche Zusatzvariablen übernommen werden sollen.

## 4. Funktionsreferenz

`KebaConnect_StandbyUpdate(int $InstanzID)`<br>
Abruf aller Daten vom Gerät.

`KebaConnect_ChargingUpdate(int $InstanzID)`<br>
Eingeschränkter Abruf der Daten vom Gerät während des Ladevorgangs (nur _report 3_).

`KebaConnect_SendDisplayText(int $InstanzID, string $txt, int $MinimumDuration, int $MaximumDuration)`<br>
Übertragung eines Textes (max. 23 Zeichen) an eine Wallbox mit Display
*MinimumDuration* gibt die minimale Dauer in Sekunden an (bis die Meldung durch eine neue Meldung überschrieben wird) und *MaximumDuration* die Dauer, bis die Meldung verschwindet;
eine Angabe von **0** verwendet die Systemvorgabe (2s/10s)

`KebaConnect_SwitchEnableCharging(int $InstanzID, bool $mode)`<br>
Steuern des Ladevorgangs; aktivieren (LED's blinken grün) oder deaktivieren (LED's blinken blau)

`KebaConnect_UnlockPlug(int $InstanzID )`<br>
Entriegeln des Steckers am Fahrzeug, ein eventuell laufender Ladevorgang wird automatisch beendet.

`KebaConnect_SetMaxChargingCurrent(int $InstanzID, float $current)`<br>
Setzen des maximalen Ladestroms, zwischen minimal 6A und maximal 63A (soweit nicht durch Geräte-Konfiguration bzw Kabel/Fahrzeug weiter limitiert).
Werte unter 6A ergeben 0 (kein Laden), Werte über dem von der Wallbox gemeldeten maximal unterstützten Strom werden auf diesen begrenzt.

`KebaConnect_SetChargingEnergyLimit(int $InstanzID, float $energy)`<br>
Setzen der für den Ladevorgang verfügbaren Energie

`KebaConnect_AuthorizeSession(int $InstanzID, string $Tag, string $Class)`<br>
Authorisierung eines Ladevorgangs durch Angabe von *Tag* und *Class* der RFID-Karte

`KebaConnect_DeauthorizeSession(int $InstanzID, string $Tag)`<br>
Aufhebung einer vorangegangenen Authorisierung eines Ladevorgangs, hier wird nur das *Tag* benötigt

`KebaConnect_SetOperationMode(int $InstanzID, int $operationMode)`<br>
Betriebsart setzen: 0=aus, 1=manuell, 100=Überschussladen (nur mit _Variablen für PV-Überschussladung_)

`KebaConnect_SetSurplusPower(int $InstanzID, float $power)`<br>
Verfügbare Überschussleistung in W übergeben; in der Betriebsart _Überschussladen_ wird daraus der maximale Ladestrom (und ggf. die Anzahl der Phasen) berechnet (nur mit _Variablen für PV-Überschussladung_)

`KebaConnect_SetMainsConnectionMode(int $InstanzID, int $connectionMode)`<br>
Netzanschluss Phasenumschaltung setzen: 0=dynamisch, 1=1 Phase (fix), 3=3 Phasen (fix)

`KebaConnect_GetHistory(int $InstanzID)`<br>
Liefert die Lade-Historie gemäß den Einstellungen in der Instanz-Konfiguration als json-kodierte Liste von Einträgen.

## 5. Konfiguration

#### Properties

| Eigenschaft                           | Typ      | Standardwert | Beschreibung |
| :------------------------------------ | :------  | :----------- | :----------- |
| module_disable                        | boolean  | false        | Instanz deaktivieren |
|                                       |          |              | |
| host                                  | string   |              | IP-Adresse der Wallbox |
| unicast_port                          | integer  | 7090         | Port für Befehle und Ergebnisse (fest) |
| broadcast_port                        | integer  | 7092         | Port für Statusmeldungen (7092 oder 7090) _[5]_ |
| serialnumber                          | string   |              | Seriennummer der Wallbox _[1]_ |
|                                       |          |              | |
| save_history                          | boolean  | false        | Ladehistorie sichern |
| show_history                          | boolean  | false        | Ladehistorie in HTML-Box darstellen |
| history_age                           | integer  | 90           | maximales Alter eines Ladevorgangs in Tagen |
|                                       |          |              | |
| save_per_rfid                         | boolean  | false        | Speicherung des Energieverbrauchs pro RFID _[2]_ |
|                                       |          |              | |
| phase_count                           | integer  | 3            | Anzahl der Phases des Netzanschlusses |
| phase_switching                       | boolean  | false        | Unterstützen einer (dynamischen) Phasen-Umschaltung _[3]_ |
| with_surplus_control                  | boolean  | false        | Anlage von Variablen für PV-Überschussladung _[4]_|
|                                       |          |              | |
| standby_update_interval               | integer  | 300          | Aktualisierungsintervall im Ruhezustand in Sekunden |
| charging_update_interval              | integer  | 5            | Aktualisierungsintervall während des Ladens in Sekunden _[6]_ |
| unreachable_threshold                 | integer  | 2            | Anzahl unbeantworteter Abfragen in Folge, ab der die Wallbox als nicht erreichbar gilt (0 = aus) _[8]_ |
| log_unreachable                       | boolean  | true         | Meldung erzeugen, wenn die Wallbox nicht bzw. wieder erreichbar ist _[8]_ |
|                                       |          |              | |
| use_fields                            | string   |              | Liste der zusätzlich anzulegenden Variablen |
| log_no_parent                         | boolean  | true         | Meldung erzeugen, wenn das Gateway (UDP-Client) inaktiv ist (Panel _Protokollierung und Debug_) |
| use_presentation                      | boolean  | _[7]_        | Darstellungen statt Variablenprofilen verwenden (ab Symcon 9.0) _[7]_ |

- _[1]_: Seriennummer der Wallbox<br>
die Angabe der Seriennummer scheint erforderlich zu sein, wenn mehrere Wallboxen im Verband genutzt werden

- _[2]_: Speicherung des Energieverbrauchs pro RFID<br>
es wird für jede erkannte RFID eine eigene Variable als Aggregation vom Typ _Zähler_ angelegt (Ident *ChargedEnergy_\<RFID-Tag\>*) und nach
jedem Ladevorgang um den jeweiligen Wert erhöht; der Energieverbrauch wird aus der Ladehistorie der Wallbox ermittelt.
Hierfür ist die Speicherung der Ladehistorie erforderlich.<br>
Falls mehrere Keba-Wallboxen im Einsatz sind und eine Gesamtsumme pro RFID benötigt wird, siehe [docs/sum_per_rfid.php](docs/sum_per_rfid.php).

- _[3]_: dynamische Phasen-Umschaltung<br>
die dynamische Phasenumschaltung setzt entsprechende Zusatzhardware voraus (z.B. [KeContact S10 Phase Switching Device](https://www.keba.com/download/x/a5613f1cc0/kecontacts10_ihde.pdf)), die Verbindung von Ausgabe **X2** zu dem Umschalter sowie ein aktuellen Firmwarestand. Siehe Punkt *7.5* auch im [Installationshandbuch](https://www.keba.com/download/x/44d3dc9e54/kecontactp30_ihde_web.pdf).
**Achtung**: diese Funktion ist noch nicht vollständig implementiert und umfänglich getestet!

- _[4]_: PV-Überschussladung<br>
beim Eintragen eines Wertes in diese Variablen (z.B. durch den [EnergieverbrauchOptimierer](https://community.symcon.de/t/energieverbrauch-optimierer-inkl-kachel/133036)) wird in Abhängigkeit der Anzahl der Phasen der _Maximaler Ladestrom_ berechnet.

- _[5]_: Port für Statusmeldungen<br>
sind Broadcast- und Unicast-Port gleich (7090), läuft die gesamte Kommunikation über die IO-Instanz (UDP-Client).

- _[6]_: Aktualisierungsintervall während des Ladens<br>
die Wallbox verlangt mindestens 5 Sekunden zwischen zwei gleichen Befehlen. Während des Ladens wird nur _report 3_ abgefragt, kürzere Intervalle wirken daher als 5 Sekunden (0 = keine Abfrage während des Ladens). Liegt die letzte Abfrage noch keine 5 Sekunden zurück (z. B. durch die Abfrage im Standby), wird der Lauf auf die Restzeit verschoben, statt zu warten.

- _[7]_: Darstellungen statt Variablenprofilen<br>
Variablen erhalten statt der Variablenprofile eine Darstellung: mit Aktion _Aufzählung_ bzw. _Schieberegler_ (maximaler Ladestrom, maximale Ladeenergie), die verfügbare Überschussleistung _Werteingabe_, sonst _Wertanzeige_; ebenso die Variablen mit Standardprofilen (`~UnixTimestamp` als _Datum/Uhrzeit_, `~HTMLBox` als _Webinhalt_). Ist eine Aktion zeitweise nicht möglich, wird die Darstellung entsprechend nachgeführt.
Der _Fehlercode_ zeigt bekannte Codes als Text (wie _Fehlertext_), sonst „Fehler \<Zahl\>“ (dezimal; das Variablenprofil zeigt den Code hexadezimal).
Bei Darstellungen legt das Modul keine Variablenprofile an; vorhandene bleiben erhalten und lassen sich im Experten-Bereich mit „Nicht mehr benutzte Variablenprofile löschen“ entfernen (nur Profile, die keine Variable mehr verwendet; Verwendung z. B. in Skripten wird nicht geprüft).

- _[8]_: Erreichbarkeit der Wallbox<br>
bleiben so viele Abfragen in Folge unbeantwortet (je 5 Sekunden Wartezeit), wechselt die Instanz in den Status _Instanz ist inaktiv (Wallbox nicht erreichbar)_ und es wird (abschaltbar) eine Warnung protokolliert. Solange die Wallbox nicht erreichbar ist, fragt das Modul im Standby-Intervall nur noch _report 1_ ab, die Abfrage während des Ladens ruht und _Bereit für Überschussladung_ ist aus; die übrigen Variablen behalten den letzten Wert (siehe _Letzte Aktualisierung_). Befehle aus Aktionen und Funktionen werden weiterhin gesendet. Die erste Antwort bzw. die erste Statusmeldung der Wallbox hebt den Zustand wieder auf. Mit 0 wird die Erreichbarkeit nicht überwacht (Verhalten wie bis Version 2.0.2).

Modul-Informationen und Ressourcenverbrauch stehen im Panel _Protokollierung und Debug_.
Voreinstellung: bei einer neu angelegten Instanz Darstellungen, bei bestehenden Instanzen weiterhin Variablenprofile. Eine eigene Darstellung bzw. ein eigenes Profil an einer Variable hat Vorrang.

#### Variablenprofile

Es werden folgende Variablenprofile angelegt (nur ohne Darstellungen, s. _[7]_):

* Boolean<br>
KebaConnect.ComBackend,
KebaConnect.UnlockPlug,
KebaConnect.YesNo

* Integer<br>
KebaConnect.CableState,
KebaConnect.ChargingState,
KebaConnect.Error,
KebaConnect.MainsPhases,
KebaConnect.OperationMode,
KebaConnect.PhaseSwitch,
KebaConnect.PhaseSwitchSource

* Float<br>
KebaConnect.Current,
KebaConnect.Energy,
KebaConnect.EnergyLimit,
KebaConnect.MaxCurrent,
KebaConnect.Power,
KebaConnect.PowerFactor,
KebaConnect.SurplusPower,
KebaConnect.Voltage

## 6. Anhang

GUIDs
- Modul: `{7BEA54BE-F767-1B83-A462-CC7F86941D12}`
- Instanzen:
  - KeConnectP30udp: `{A84E350B-55B7-2841-A6F1-C0B17FA0C4CD}`

Referenzen

[KeContact P30 UDP Programmers Guide](https://www.keba.com/download/x/4a925c4c61/kecontactp30udp_pgen.pdf)

## 7. Versions-Historie

Siehe [CHANGELOG.md](CHANGELOG.md).
