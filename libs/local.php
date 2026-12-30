<?php

declare(strict_types=1);

trait KebaConnectLocalLib
{
    public static $IS_NOSERVICE = IS_EBASE + 10;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        $formStatus[] = ['code' => self::$IS_NOSERVICE, 'icon' => 'error', 'caption' => 'Instance is inactive (wallbox not reachable)'];

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            case self::$IS_NOSERVICE:
                $class = self::$STATUS_RETRYABLE;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    public static $STATE_SYSTEM_STARTED = 0;
    public static $STATE_NOTREADY = 1;
    public static $STATE_READY = 2;
    public static $STATE_CHARGING = 3;
    public static $STATE_ERROR = 4;
    public static $STATE_SUSPENDED = 5;

    public static $CABLE_NOT_PLUGGED = 0;
    public static $CABLE_PLUGGED_IN_STATION = 1;
    public static $CABLE_LOCKED_IN_STATION = 3;
    public static $CABLE_PLUGGED_IN_VEHICLE = 5;
    public static $CABLE_LOCKED_IN_VEHICLE = 7;

    public static $OPERATING_MODE_OFF = 0;
    public static $OPERATING_MODE_MANUAL = 1;
    public static $OPERATING_MODE_SURPLUS = 100;

    public static $MAINS_PHASES_DYNAMIC = 0;
    public static $MAINS_PHASES_FIX1 = 1;
    public static $MAINS_PHASES_FIX3 = 3;

    public static $X2SRC_NONE = 0;
    public static $X2SRC_OCPP = 1;
    public static $X2SRC_RESTAPI = 2;
    public static $X2SRC_MODBUS = 3;
    public static $X2SRC_UDP = 4;

    public static $X2_1P = 0;
    public static $X2_3P = 1;

    private function ModuleVarProfile(string $ident): false|array
    {
        switch ($ident) {
            case 'KebaConnect.Current':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' A',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'KebaConnect.Energy':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' kWh',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 2,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'KebaConnect.PowerFactor':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'KebaConnect.Power':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' kW',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'KebaConnect.SurplusPower':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' W',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'KebaConnect.Voltage':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' V',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'KebaConnect.MaxCurrent':
                $associations = [
                    ['Wert' => 0, 'Name' => '-', 'Farbe' => -1],
                    ['Wert' => 0.1, 'Name' => '%0.1f A', 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 63,
                    'stepSize'     => 1,
                    'digits'       => 3,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.EnergyLimit':
                $associations = [
                    ['Wert' => 0, 'Name' => '-', 'Farbe' => -1],
                    ['Wert' => 1, 'Name' => '%0.0f kWh', 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 100,
                    'stepSize'     => 1,
                    'digits'       => 3,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.ChargingState':
                $associations = [
                    ['Wert' => self::$STATE_SYSTEM_STARTED, 'Name' => $this->Translate('system started'), 'Farbe' => -1],
                    ['Wert' => self::$STATE_NOTREADY, 'Name' => $this->Translate('not ready for charging'), 'Farbe' => -1],
                    ['Wert' => self::$STATE_READY, 'Name' => $this->Translate('ready for charging'), 'Farbe' => -1],
                    ['Wert' => self::$STATE_CHARGING, 'Name' => $this->Translate('charging'), 'Farbe' => -1],
                    ['Wert' => self::$STATE_ERROR, 'Name' => $this->Translate('error occured'), 'Farbe' => -1],
                    ['Wert' => self::$STATE_SUSPENDED, 'Name' => $this->Translate('charging suspended'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.CableState':
                $associations = [
                    ['Wert' => self::$CABLE_NOT_PLUGGED, 'Name' => $this->Translate('not plugged'), 'Farbe' => -1],
                    ['Wert' => self::$CABLE_PLUGGED_IN_STATION, 'Name' => $this->Translate('plugged in station'), 'Farbe' => -1],
                    ['Wert' => self::$CABLE_LOCKED_IN_STATION, 'Name' => $this->Translate('locked in station'), 'Farbe' => -1],
                    ['Wert' => self::$CABLE_PLUGGED_IN_VEHICLE, 'Name' => $this->Translate('plugged in vehicle'), 'Farbe' => -1],
                    ['Wert' => self::$CABLE_LOCKED_IN_VEHICLE, 'Name' => $this->Translate('locked in vehicle'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.OperationMode':
                $associations = [
                    ['Wert' => self::$OPERATING_MODE_OFF, 'Name' => $this->Translate('off'), 'Farbe' => -1],
                    ['Wert' => self::$OPERATING_MODE_MANUAL, 'Name' => $this->Translate('manual'), 'Farbe' => -1],
                    ['Wert' => self::$OPERATING_MODE_SURPLUS, 'Name' => $this->Translate('surplus'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.Error':
                $associations = [
                    ['Wert' => 0, 'Name' => $this->Translate('no error'), 'Farbe' => -1],
                    ['Wert' => 1, 'Name' => $this->Translate('Error 0x%05x'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.MainsPhases':
                $associations = [
                    ['Wert' => self::$MAINS_PHASES_DYNAMIC, 'Name' => $this->Translate('dynamic'), 'Farbe' => -1],
                    ['Wert' => self::$MAINS_PHASES_FIX1, 'Name' => $this->Translate('1 phase (fixed)'), 'Farbe' => -1],
                    ['Wert' => self::$MAINS_PHASES_FIX3, 'Name' => $this->Translate('3 phases (fixed)'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.UnlockPlug':
                $associations = [
                    ['Wert' => false, 'Name' => '-', 'Farbe' => -1],
                    ['Wert' => true, 'Name' => $this->Translate('unlock'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.ComBackend':
                $associations = [
                    ['Wert' => false, 'Name' => $this->Translate('disconnected'), 'Farbe' => -1],
                    ['Wert' => true, 'Name' => $this->Translate('connected'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.YesNo':
                $associations = [
                    ['Wert' => false, 'Name' => $this->Translate('no'), 'Farbe' => -1],
                    ['Wert' => true, 'Name' => $this->Translate('yes'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.PhaseSwitchSource':
                $associations = [
                    ['Wert' => self::$X2SRC_NONE, 'Name' => $this->Translate('none'), 'Farbe' => -1],
                    ['Wert' => self::$X2SRC_OCPP, 'Name' => $this->Translate('OCPP'), 'Farbe' => -1],
                    ['Wert' => self::$X2SRC_RESTAPI, 'Name' => $this->Translate('REST-API'), 'Farbe' => -1],
                    ['Wert' => self::$X2SRC_MODBUS, 'Name' => $this->Translate('ModBus'), 'Farbe' => -1],
                    ['Wert' => self::$X2SRC_UDP, 'Name' => $this->Translate('UDP'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'KebaConnect.PhaseSwitch':
                $associations = [
                    ['Wert' => self::$X2_1P, 'Name' => $this->Translate('1 phase'), 'Farbe' => -1],
                    ['Wert' => self::$X2_3P, 'Name' => $this->Translate('3 phases'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function ModuleVarProfileNames(): array
    {
        return [
            'KebaConnect.Current',
            'KebaConnect.Energy',
            'KebaConnect.PowerFactor',
            'KebaConnect.Power',
            'KebaConnect.SurplusPower',
            'KebaConnect.Voltage',
            'KebaConnect.MaxCurrent',
            'KebaConnect.EnergyLimit',
            'KebaConnect.ChargingState',
            'KebaConnect.CableState',
            'KebaConnect.OperationMode',
            'KebaConnect.Error',
            'KebaConnect.MainsPhases',
            'KebaConnect.UnlockPlug',
            'KebaConnect.ComBackend',
            'KebaConnect.YesNo',
            'KebaConnect.PhaseSwitchSource',
            'KebaConnect.PhaseSwitch',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false): void
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // bekannte Fehlercodes der Wallbox (Klartext für „Fehlertext“ und die Darstellung des Fehlercodes)
    private function ErrorCodeMapping(): array
    {
        return [
            0    => 'no error',
            1    => 'Plug was disconnected during charging',
            2    => 'Plug was not recognized',
            3    => 'Temperature cut-off',
            4    => 'Plug could not be locked',
            5    => 'invalid consumer detected',
            8    => 'Plug at charging station has invalid state',
            4003 => 'Overcurrent detected in vehicle',
            8005 => 'Fault current detected in vehicle',
        ];
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        // verfügbare Überschussleistung (wird per Skript gesetzt): Profil ohne Wertebereich, daher Werteingabe statt Schieberegler
        if ($profile == 'KebaConnect.SurplusPower' && $withAction) {
            return [
                'PRESENTATION' => VARIABLE_PRESENTATION_VALUE_INPUT,
                'SUFFIX'       => ' W',
            ];
        }

        // Fehlercode: das Profil zeigt ihn hexadezimal (nicht als Darstellung abbildbar); statt dessen bekannte Codes
        //   als Text, sonst „Fehler <Zahl>“ (dezimal)
        if ($profile == 'KebaConnect.Error') {
            $associations = [];
            $prev = -1;
            foreach ($this->ErrorCodeMapping() as $code => $text) {
                if ($prev >= 0 && $code > $prev + 1) {
                    $associations[] = ['Wert' => $prev + 1, 'Name' => $this->Translate('Error %d'), 'Farbe' => -1];
                }
                $associations[] = ['Wert' => $code, 'Name' => $this->Translate($text), 'Farbe' => -1];
                $prev = $code;
            }
            $associations[] = ['Wert' => $prev + 1, 'Name' => $this->Translate('Error %d'), 'Farbe' => -1];
            $def = [
                'varType'      => VARIABLETYPE_INTEGER,
                'associations' => $associations,
            ];
            return $this->VarProfile2Presentation($def, $withAction);
        }

        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }
}
