# Versions-Historie

- 2.1.1 @ 01.01.2027 13:36
  - update submodule CommonStubs
    - nur noch IPSModuleStrict
    - Fix: Maskierung in Debug-Ausgaben

- 2.1 @ 30.12.2026 17:33
  - Neu: Überwachung der Erreichbarkeit der Wallbox – nach einer einstellbaren Anzahl unbeantworteter Abfragen in Folge (Voreinstellung 2, 0 = aus) Instanz-Status _Wallbox nicht erreichbar_, optional Meldung im Log; solange nur noch _report 1_ im Standby-Intervall, keine Abfrage während des Ladens, _Bereit für Überschussladung_ aus
  - Fix: beim Update wurde unnötig verlangt, die Eigenschaft _verfügbare Variablen_ anzupassen (bei Instanzen, die in der Liste noch die Beschreibung gespeichert hatten)
  - interne Änderungen
    - Übersetzungen: doppelte Einträge entfernt
  - update submodule CommonStubs
    - Hinweis beim Update: „Schaltfläche“ statt „Taste“

- 2.0.2 @ 29.12.2026 14:46
  - Fix: Aktualisierung während des Ladens – Intervalle unter 5 Sekunden wirken als 5 Sekunden (Mindestabstand der Wallbox zwischen gleichen Befehlen); bisher wartete jeder Lauf die restliche Zeit ab und belegte dabei einen Thread. Ist die letzte Abfrage zu kurz her, wird der Lauf verschoben statt zu warten. Vorgabe für neue Instanzen 5 Sekunden
  - interne Änderungen
  - update submodule CommonStubs
    - `MigrateGetVersion()`/`MigrateSetVersion()`, Konstanten `OBJECTID_INVALID`, `OBJECTID_MIN`, `OBJECTID_MAX`

- 2.0.1 @ 26.12.2026 16:28
  - Änderung: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im Panel „Protokollierung und Debug“ statt im Experten-Bereich
  - Änderung: Liste der verfügbaren Variablen 5 bis 20 Zeilen hoch
  - interne Änderungen
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 20.12.2026 13:16
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
    - die übergeordnete Instanz wird beim Anlegen über die Konsole vorgeschlagen
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`
    - Hilfsfunktionen für den Datenfluss (HEX-Kodierung bei `IPSModuleStrict`)
    - Fix: Datenfluss mit sehr großen Datenpaketen

- 1.23 @ 18.12.2026 11:16
  - Änderung: Konfigurationsformular: Panel „Protokollierung und Debug“ (Meldung bei inaktivem Gateway), Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Mindestversion Symcon 8.0
  - Änderung: bei Darstellungen werden auch beim Abschließen eines Modul-Updates keine Variablenprofile angelegt
  - update submodule CommonStubs
    - Formular: Panel „Protokollierung und Debug“, Modul-Informationen als Dialog und auch im Debug
    - Darstellungen: negative Werte in roter Schrift, Wertanzeige mit Abstufung der Einheit, Dauer, Datenrate
    - AdjustAction() stellt die Darstellung passend zur Aktion um
    - CheckVarProfile4Value(): Texte auch ohne angelegtes Variablenprofil (Darstellungen)
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.22 @ 15.12.2026 16:30
  - Neu: Darstellungen statt Variablenprofilen (Einstellung „Darstellungen statt Variablenprofilen verwenden“, ab Symcon 9.0; Voreinstellung bei neu angelegten Instanzen: Darstellungen); dann werden keine Variablenprofile angelegt
    - Fehlercode: bekannte Codes als Text, sonst „Fehler \<Zahl\>“ (dezimal)
    - Darstellung wird nachgeführt, wenn eine Aktion zeitweise nicht möglich ist (Laden freigeben, Ladestrom, Ladeenergie, Stecker entriegeln, Phasenumschaltung)
  - Neu: bei Darstellungen im Experten-Bereich „Nicht mehr benutzte Variablenprofile löschen“ (mit Rückfrage) statt „Variablenprofile erneut einrichten“
  - interne Änderungen
    - Variablenprofile als Definition (`ModuleVarProfile()`, `ModuleVarProfileNames()`), Anlegen in `ApplyChanges()` statt `Create()`; Tabelle der Fehlercodes (`ErrorCodeMapping()`)
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen (`CommonMaintainVariable()`, Zuordnung der Standardprofile, Farben als Hintergrund u. a.)
    - Schaltfläche „Variablenprofile erneut einrichten“ bzw. „nicht mehr benutzte löschen“ (`DeleteVarProfiles()`)
    - `ApiCallCollect()`: wechselnde Zahlen im Fehlertext von curl vereinheitlicht

- 1.21.1 @ 07.12.2026 12:45
  - Fix: Bezeichnung "aus" im Variablenprofil "KebaConnect.OperationMode" enthielt ein falsches Zeichen; bestehende Instanzen werden mit "Update abschließen" umgestellt

- 1.21 @ 03.12.2026 16:04
  - Fix: Überschussladen: wurde die Umschaltung von 3 auf 1 Phase von der Wallbox abgelehnt (z. B. innerhalb von 5 Minuten nach der letzten Umschaltung), wurde trotzdem mit dem Strom für 1 Phase auf 3 Phasen geladen (dreifache Leistung); jetzt bleibt der bisherige Ladestrom bis zur nächsten möglichen Umschaltung unverändert
  - Änderung: der übergebene Überschuss (Variable "Verfügbare Überschussleistung") wird immer übernommen, auch wenn das Setzen des Ladestroms fehlschlägt; die nächste Neuberechnung arbeitet damit mit dem aktuellen Wert
  - Fix: ein maximaler Ladestrom oberhalb des von der Wallbox unterstützten Maximums wird auf dieses begrenzt (bisher 0, d.h. Laden gestoppt)
  - Fix: die Pause zwischen zwei gleichen Befehlen (5s) bzw. nach "ena 0" (2s) wartet nur noch die Restzeit statt immer die volle Dauer; blockierte bei kurzem Aktualisierungsintervall während des Ladens dauerhaft einen Thread
  - Fix: bei deaktivierter oder fehlerhaft konfigurierter Instanz werden Broadcasts der Wallbox ignoriert und die Timer nicht mehr gestartet (lief sonst sekündlich ins Leere)
  - Fix: Broadcasts werden bei gleichem Unicast-/Broadcast-Port nicht mehr als Antwort auf einen Befehl missverstanden
  - Fix: Zeitstempel relativ zum Start der Wallbox (ältere Firmware) funktionieren auch ohne die Variable "letzter Neustart"
  - Fix: fehlendes "timeQ" führte zu einer Fehlermeldung und zum Setzen der Uhrzeit bei jeder Aktualisierung
  - Fix: die Variable "Kommunikations-Backend" wurde nie gesetzt
  - Fix: Energielimit wird als ganze Zahl übertragen
  - Fix: Meldung bei gleichzeitigem "Error 1" und "Error 2"
  - Fix: Testbereich: Feld "RFID tag" für "Ladezyklus sperren" war doppelt benannt
  - Fix: fehlende/falsche Übersetzungen
  - Änderung: README ergänzt (Funktionsumfang, fehlende Properties und Funktionen, Mindestversion IP-Symcon 6.2)
  - Änderung: Versions-Historie aus README.md in CHANGELOG.md verschoben
  - interne Änderungen
    - GitHub-Action (Style-Check) entfernt
  - update submodule CommonStubs
    - `GetArrayElem()` korrigiert
    - Submodul `.style` entfernt
    - `MaskSecrets()`, `GetOAuthState()`/`CheckOAuthState()`/`ClearOAuthState()`, `UnregisterOAuth()`

- 1.20 @ 29.05.2026 07:50
  - Korrektur: gleiche Nummer für Broadcast- und Unicast-Port führt eventuell zu Problemen (resource temporarly unavailable).
    Die Kommunikation erfolgt in dem Fall nun komplett über die IO-Instanz (Dank für Fix @TiTan).

- 1.19 @ 11.05.2026 15:02
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.18 @ 28.03.2026 10:36
  - Fix: Anpassung für IPS 9: Reihenfolge der Anlage von Parents hat sich geändert
  - update submodule CommonStubs

- 1.17.1 @ 11.09.2025 18:53
  - Fix: Korrektur zu 1.17 (unter Windows gibt es keine getrennte Option SO_REUSEPORT)

- 1.17 @ 27.02.2025 14:31
  - Verbesserung: Broadcast-Port kann eingestellt werden

- 1.16 @ 04.02.2025 09:48
  - Verbesserung: KebaConnect_SendDisplayText() nun mit Angabe der Darstellungsdauer

- 1.15 @ 11.11.2024 10:09
  - Verbesserung: Variable zur Phasenumschaltung entsprechend der Umschalt-Ruhezeit temporär deaktivieren
  - Verbesserung: Reduzierung der Häufigkeit von Phasenumschaltung
  - Verbesserung: Abfangen von Fehlern bei nicht erfolgreicher Kommunikation
  - update submodule CommonStubs

- 1.14 @ 13.05.2024 11:40
  - Verbesserung: Absicherung den UDP-Kommunikation mit Semaphore, exakte Einhaltung vorgeschriebener Abstände von UDP-Aufrufen

- 1.13 @ 21.04.2024 08:53
  - Fix: Anpassung der übernahme der Lade-Historie (Feld "reason" hat neuen Wert 5)

- 1.12 @ 15.04.2024 11:34
  - Änderung: Handhabung von SetMainsConnectionPhases(): Beachtung der "Abkühlzeit"

- 1.11 @ 25.03.2024 15:11
  - Fix: Ermittlung der Wallbox-Hardware-Version korrigiert
  - Fix: Funktionen waren fehlerhafterweise "public" (SetMainsConnectionPhases(), EvalSurplusReady())
  - Fix: README.md um Beschreibung öffentlicher Funtionen (KebaConnect_SetOperationMode(), KebaConnect_SetMainsConnectionMode()) ergänzt
  - Neu: Aktion "SetMainsConnectionMode" hinzugefügt
  - update submodule CommonStubs

- 1.10 @ 28.01.2024 15:46
  - Änderung: Medien-Objekte haben zur eindeutigen Identifizierung jetzt ebenfalls ein Ident
  - update submodule CommonStubs

- 1.9.7 @ 05.01.2024 16:57
  - Fix: Schreibfehler im README korrigiert
  - update submodule CommonStubs

- 1.9.6 @ 13.12.2023 14:00
  - Verbesserung; Variablen "Netzanschluss genutzte Phasen" und "Netzanschluss Phasenumschaltung" werden nur noch angelegt, wenn eine dynamische Umschatung möglich sein soll
  - Neu: Einstellung "Anzahl der Phasen des Netzanschlusses"

- 1.9.5 @ 12.12.2023 18:47
  - Fix: Übersetzungsfehler im Variablenprofil "KebaConnect.MainsPhase"

- 1.9.4 @ 12.12.2023 18:36
  - Fix: Variablenprofile "KebaConnect.MaxCurrent" und "KebaConnect.EnergyLimit" wieder im Webfront anpassbar gemacht - aber nur mit Modus "manuell", im Modus "PV-Überschussladen" sind die Variablen nicht editierbar
  - Fix: nach Setzen der Stromstärke sprang der Wert kurz zurück auf 0

- 1.9.3 @ 12.12.2023 17:36
  - Fix: der maximale Strom wurde nicht korrekt ausgelesen, aufgrund des Wechsel von Kommando "curr" zu "currtimer"

- 1.9.2 @ 12.12.2023 09:34
  - Fix: unbekannte Variable (Korrektur zu 1.9.1)
  - Fix: Korrektur im README.md

- 1.9.1 @ 30.11.2023 11:07
  - Neu: Modul-interne Protokollierung der Aktivitäten/Einstellungen zur besseren Nachvollziehbarkeit insbesondere bei PV-Überschussladung

- 1.9 @ 29.11.2023 11:27
  - Neu: Unterstützung von PV-Überschussladen mit dynamischer Umschaltung der Ladestromstärke
    Für das Zusammenspiel mit dem Energieverbrauch-Optimierer stellt das Modul Variablen zur Verfüpung
	- zu Setzen der verfügbaren Leistung
	- zur Abfrage, ob die Wallbox ladebereit ist
  - Neu: 1/3-phasiges Laden
    Vorbereitung von dynamischem Umschalten - ungetestet -

- 1.8 @ 19.09.2023 16:48
  - Neu: Ermittlung von Speicherbedarf und Laufzeit (aktuell und für 31 Tage) und Anzeige im Panel "Information"
  - update submodule CommonStubs

- 1.7 @ 05.07.2023 11:56
  - Fix: die Funktionen 'KebaConnect_StandbyUpdate' und 'KebaConnect_ChargingUpdate' sind wieder verfügbar
  - Neu: Schalter, um die Meldung eines inaktiven Gateway zu steuern
  - Vorbereitung auf IPS 7 / PHP 8.2
  - update submodule CommonStubs
    - Absicherung bei Zugriff auf Objekte und Inhalte

- 1.6.3 @ 12.10.2022 12:01
  - Fix: Aktion "Ladeenergie begrenzen" war fehlerhaft

- 1.6.2 @ 11.10.2022 08:23
  - update submodule CommonStubs
    Fix: Fehler in SetVariableLogging()

- 1.6.1 @ 07.10.2022 13:59
  - update submodule CommonStubs
    Fix: Update-Prüfung wieder funktionsfähig

- 1.6 @ 31.08.2022 08:09
  - Verbesserung: bei fehlender NTP-Zeisynchronisation der Wallbox wird diese aus dem IPS eingestellt
  - Fix: verbessete Dekodierung von übermittelten Zeitstempeln bei fehlender Synchronisation
  - update submodule CommonStubs

- 1.5 @ 04.08.2022 16:45
  - Änderung: "Aktualisierungsintervall im Ruhezustand" kann nun in Sekunden angegeben werden
  - update submodule CommonStubs

- 1.4.2 @ 02.08.2022 18:37
  - Fix: kleiner Übersetzungsfehler im Testbereich der Instanz

- 1.4.1 @ 26.07.2022 10:28
  - update submodule CommonStubs
    Fix: CheckModuleUpdate() nicht mehr aufrufen, wenn das erstmalig installiert wird

- 1.4 @ 05.07.2022 09:35
  - Verbesserung: IPS-Status wird nur noch gesetzt, wenn er sich ändert

- 1.3.2 @ 22.06.2022 10:33
  - Fix: Angabe der Kompatibilität auf 6.2 korrigiert

- 1.3.1 @ 28.05.2022 11:37
  - update submodule CommonStubs
    Fix: Ausgabe des nächsten Timer-Zeitpunkts

- 1.3 @ 28.05.2022 09:46
  - update submodule CommonStubs
  - einige Funktionen (GetFormElements, GetFormActions) waren fehlerhafterweise "protected" und nicht "private"
  - interne Funktionen sind nun entweder private oder nur noch via IPS_RequestAction() erreichbar

- 1.2.4 @ 17.05.2022 15:38
  - update submodule CommonStubs
    Fix: Absicherung gegen fehlende Objekte

- 1.2.3 @ 10.05.2022 15:06
  - update submodule CommonStubs

- 1.2.2 @ 29.04.2022 17:59
  - Überlagerung von Translate und Aufteilung von locale.json in 3 translation.json (Modul, libs und CommonStubs)

- 1.2.1 @ 26.04.2022 12:26
  - Korrektur: self::$IS_DEACTIVATED wieder IS_INACTIVE

- 1.2 @ 20.04.2022 09:43
  - zusätzliches optionale Feld "Kommunikations-Backend"
  - zusätzliche Funktionen/Aktionen AuthorizeSession() und DeauthorizeSession() um bei einer Wallbox mit RFID-Autorisierung diese aus dem IPS heraus zu setzen/zu löschen
  - Implememtierung einer Update-Logik
  - diverse interne Änderungen

- 1.1.1 @ 16.04.2022 12:07
  - potentieller Namenskonflikt behoben (trait CommonStubs)
  - Aktualisierung von submodule CommonStubs

- 1.1 @ 11.04.2022 11:18
  - Ausgabe der Instanz-Timer unter "Referenzen"
  - verbesserte Ausgabe der Timer im Debug
  - Schreibfehler korrigiert

- 1.0.17 @ 03.03.2022 14:07
  - Fix in CommonStubs
  - Anzeige referenzierten Statusvariablen

- 1.0.16 @ 01.03.2022 21:57
  - Anzeige der Referenzen der Instanz
  - Korrektur zu 1.0.12

- 1.0.15 @ 19.02.2022 15:20
  - Aktionen hinzugefügt
  - Anpassungen an IPS 6.2 (Prüfung auf ungültige ID's)
  - libs/common.php -> submodule CommonStubs

- 1.0.14 @ 12.02.2022 07:39
  - Korrektur zu 1.0.12

- 1.0.13 @ 10.02.2022 10:53
  - Verbesserung der Auswertung des Broadcast

- 1.0.12 @ 06.02.2022 14:56
  - optionale Speicherung des Verbrauchs pro RFID

- 1.0.11 @ 18.01.2022 12:22
  - optionale Angabe der Seriennummer der Wallbox

- 1.0.10 @ 14.01.2022 17:13
  - Lade-Historie

- 1.0.9 @ 18.12.2021 10:13
  - Vereinfachung der Socket-Kommunikation

- 1.0.8 @ 16.12.2021 20:14
  - ClientIp des Broadcast wurde nicht korrekt ausgewertet
  - Feld "Setenergy" wird in 0.1 Wh übertragen,muss also durch 10.000 geteilt werden um 10 KWh zu bekommen

- 1.0.7 @ 16.12.2021 13:53
  - Absicherung der Anzeige der Modul/Bibliotheks-Informationen

- 1.0.6 @ 14.12.2021 14:01
  - Initiale Version
