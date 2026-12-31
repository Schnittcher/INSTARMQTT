<?php

declare(strict_types=1);
require_once __DIR__ . '/../libs/InstarBaseModule.php';

class Features extends InstarBaseModule
{
    public const SUBTOPIC = 'features';

    private const PTZ_PRESETS = [1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight'];

    //Neuere Kameras: Wert für eine Bewegung bis zum Stopp und Anzahl der Schritte für eine kurze Bewegung
    private const PTZ_MOVE_VALUE = '5';
    private const PTZ_STEPS = '10';

    public static $Variables = [
        //'EMailSender'                                                                 => ['E-Mail Sender', VARIABLETYPE_STRING, '', true, true, 'email/sender'],
        //'EMailReceiver'                                                               => ['E-Mail Receiver', VARIABLETYPE_STRING, '', true, true, 'email/receiver'],
        //'EMailSubject'                                                                => ['E-Mail Subject', VARIABLETYPE_STRING, '', true, true, 'email/subject'],
        //'EMailText'                                                                   => ['E-Mail Text', VARIABLETYPE_STRING, '', true, true, 'email/text'],
        //'EMailServer'                                                                 => ['E-Mail Server', VARIABLETYPE_STRING, '', true, true, 'email/server'],
        //'EMailSSL'                                                                    => ['E-Mail SSL', VARIABLETYPE_INTEGER, 'INSTAR.EMailSSL', true, true, 'email/ssl'],
        //'EMailPort'                                                                   => ['E-Mail Port', VARIABLETYPE_INTEGER, '', true, true, 'email/port'],
        //'EMailUsername'                                                               => ['E-Mail Username', VARIABLETYPE_STRING, '', true, true, 'email/username'],
        //'EMailPassword'                                                               => ['E-Mail Password', VARIABLETYPE_STRING, '', true, true, 'email/password'],
        //'FTPServer'                                                                   => ['FTP Server', VARIABLETYPE_STRING, '', true, true, 'ftp/server'],
        //'FTPPort'                                                                     => ['FTP Port', VARIABLETYPE_STRING, '', true, true, 'ftp/port'],
        //'FTPUsername'                                                                 => ['FTP Username', VARIABLETYPE_STRING, '', true, true, 'ftp/username'],
        //'FTPPassword'                                                                 => ['FTP Password', VARIABLETYPE_STRING, '', true, true, 'ftp/password'],
        //'FTPPasvMode'                                                                 => ['FTP Pasv Mode', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'ftp/pasvmode'],
        //'FTPDirName'                                                                  => ['FTP Dir Name', VARIABLETYPE_STRING, '', true, true, 'ftp/dirname'],
        //'FTPDirMode'                                                                  => ['FTP Dir Mode', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'ftp/dirmode'],
        //'FTPssl'                                                                      => ['FTP SSL', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'ftp/ssl'],
        //'FTPInsecure'                                                                 => ['FTP Insecure', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'ftp/insecure'],
        'NightvisionAutoLed'                                                          => ['IR-Led control', VARIABLETYPE_INTEGER, ['AutoLED', 'lightbulb'], true, true, 'nightvision/autoled'],
        'NightvisionAutoIrcut'                                                        => ['IR-CUT filter', VARIABLETYPE_INTEGER, ['AutoIrcut', 'moon'], true, true, 'nightvision/autoircut'],
        'NightvisionScheduleEnable'                                                   => ['Nightvision schedule enable', VARIABLETYPE_BOOLEAN, ['Switch', 'calendar-days'], true, false, 'nightvision/schedule/enable'],
        'NightvisionScheduleDay'                                                      => ['Nightvision schedule day', VARIABLETYPE_INTEGER, ['Time', 'sun'], true, false, 'nightvision/schedule/day'],
        'NightvisionScheduleNight'                                                    => ['Nightvision schedule night', VARIABLETYPE_INTEGER, ['Time', 'moon'], true, false, 'nightvision/schedule/night'],
        'NightvisionThresholdHigh'                                                    => ['Nightvision Threshold High', VARIABLETYPE_INTEGER, ['NightvisionThreshold', 'sun'], true, true, 'nightvision/threshold/high'],
        'NightvisionThresholdLow'                                                     => ['Nightvision Threshold Low', VARIABLETYPE_INTEGER, ['NightvisionThreshold', 'moon'], true, true, 'nightvision/threshold/low'],
        'NightvisionDelayEnable'                                                      => ['Nightvision delay enable', VARIABLETYPE_BOOLEAN, ['Switch', 'timer'], true, false, 'nightvision/delay/enable'],
        'NightvisionDelayTime'                                                        => ['Nightvision delay time', VARIABLETYPE_INTEGER, ['NightvisionTime', 'timer'], true, false, 'nightvision/delay/time'],
        'NightvisionMode'                                                             => ['Nightvision Mode', VARIABLETYPE_INTEGER, ['NightvisionMode', 'lightbulb'], true, true, 'nightvision/mode'],
        'NightvisionModeOnAlarm'                                                      => ['All IR LEDs on alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'lightbulb'], true, false, 'nightvision/mode/onalarm'],
        'NightvisionModeInterval'                                                     => ['All IR LEDs on alarm duration', VARIABLETYPE_INTEGER, ['NightvisionTime', 'timer'], true, false, 'nightvision/mode/interval'],
        'NightvisionCurrentBrightness'                                                => ['Nightvision Current Brightness', VARIABLETYPE_INTEGER, ['Number', 'sun'], false, true, 'nightvision/currentbrightness'],
        'PTZMove'                                                                     => ['PTZ Move', VARIABLETYPE_STRING, ['PTZMove', 'arrows-up-down-left-right'], true, true, 'ptz/move'],
        'PTZMoveStep'                                                                 => ['PTZ Move Step', VARIABLETYPE_STRING, ['PTZMoveStep', 'arrows-up-down-left-right'], true, true, 'ptz/movestep'],
        'PTZPreset'                                                                   => ['PTZ Preset', VARIABLETYPE_STRING, ['PTZPreset', 'location-dot'], true, true, 'ptz/preset'],
        'PTZSavePreset'                                                               => ['PTZ Save Preset', VARIABLETYPE_INTEGER, ['PTZSavePreset', 'floppy-disk'], true, true, 'ptz/savepreset'],
        'PTZScan'                                                                     => ['PTZ Scan', VARIABLETYPE_STRING, ['PTZScan', 'route'], true, true, 'ptz/scan'],
        'PTZCalibrationEnable'                                                        => ['PTZ Calibration Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'crosshairs'], true, true, 'ptz/calibration/enable'],
        'PTZStartPresetEnable'                                                        => ['PTZ Start Preset Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'location-dot'], true, true, 'ptz/startpreset/enable'],
        'PTZStartPresetPosition'                                                      => ['PTZ Start Preset Position', VARIABLETYPE_INTEGER, ['PTZPosition', 'location-dot'], true, true, 'ptz/startpreset/position'],
        'PTZParkPresetInterval'                                                       => ['PTZ Park Preset Interval', VARIABLETYPE_STRING, ['PTZParkPresetInterval', 'timer'], true, true, 'ptz/parkpreset/interval'],
        'PTZAlarmPresetEnable'                                                        => ['PTZ Alarm Preset Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'location-dot'], true, true, 'ptz/alarmpreset/enable'],
        'PTZAlarmPresetPosition'                                                      => ['PTZ Alarm Preset Position', VARIABLETYPE_INTEGER, ['PTZPosition', 'location-dot'], true, true, 'ptz/alarmpreset/position'],
        'PTZPTZAlarmMask'                                                             => ['PTZ Alarm Mask', VARIABLETYPE_BOOLEAN, ['Switch', 'bell-slash'], true, true, 'ptz/ptzalarmmask'],
        'PTZPanSpeed'                                                                 => ['PTZ Pan Speed', VARIABLETYPE_INTEGER, ['PTZSpeedLegacy', 'gauge-high'], true, true, 'ptz/panspeed'],
        'PTZTiltSpeed'                                                                => ['PTZ Tilt Speed', VARIABLETYPE_INTEGER, ['PTZSpeedLegacy', 'gauge-high'], true, true, 'ptz/tiltspeed'],
        'PTZPanScan'                                                                  => ['PTZ Pan Scan', VARIABLETYPE_INTEGER, ['PTZRepeats', 'route'], true, true, 'ptz/panscan'],
        'PTZTiltScan'                                                                 => ['PTZ Tilt Scan', VARIABLETYPE_INTEGER, ['PTZRepeats', 'route'], true, true, 'ptz/tiltscan'],
        'PTZParkPresetEnable'                                                         => ['PTZ Park Preset Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'location-dot'], true, true, 'ptz/parkpreset/enable'],
        'PTZParkPresetPosition'                                                       => ['PTZ Park Preset Position', VARIABLETYPE_INTEGER, ['PTZPosition', 'location-dot'], true, true, 'ptz/parkpreset/position'],
        'PTZParkInterval'                                                             => ['PTZ Park Interval', VARIABLETYPE_INTEGER, ['Input', 'timer'], true, true, 'ptz/parkinterval'],
        'PTZTourPresets'                                                              => ['PTZ Tour Presets', VARIABLETYPE_STRING, ['Input', 'location-dot'], true, true, 'ptz/tourpresets'],
        'PTZTourInterval'                                                             => ['PTZ Tour Interval', VARIABLETYPE_STRING, ['Input', 'timer'], true, true, 'ptz/tourinterval'],
        'PTZTourRepeats'                                                              => ['PTZ Tour Repeats', VARIABLETYPE_INTEGER, ['PTZRepeats', 'route'], true, true, 'ptz/tourrepeats'],
        'IndicatorPower'                                                              => ['LED Power', VARIABLETYPE_BOOLEAN, ['Switch', 'power-off'], true, true, 'indicator/power'],
        'IndicatorWifi'                                                               => ['LED Wifi', VARIABLETYPE_BOOLEAN, ['Switch', 'wifi'], true, true, 'indicator/wifi'],
        'SDAutoDelete'                                                                => ['SD card auto delete', VARIABLETYPE_BOOLEAN, ['Switch', 'sd-card'], true, false, 'sd/autodelete'],
        'SDRstorageEnable'                                                            => ['SD card continuous recording', VARIABLETYPE_BOOLEAN, ['Switch', 'video'], true, false, 'sd/rstorage/enable'],
        //'SDRstorageDuration'                                                          => ['SD Rstorage Duration', VARIABLETYPE_STRING, 'INSTAR.SDRstorageDuration', true, true, 'sd/rstorage/duration'],

        'PTZSpeed'                      => ['PTZ Speed', VARIABLETYPE_INTEGER, ['PTZSpeed', 'gauge-high'], true, true, 'ptz/speed'],
        'PTZTourEnable'                 => ['PTZ Tour Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'route'], true, true, 'ptz/tour/enable'],
        'NightvisionStrengthIR'         => ['IR strength', VARIABLETYPE_INTEGER, ['Percent', 'lightbulb'], true, false, 'nightvision/strength/ir'],
        'NightvisionStrengthIRPlus'     => ['IR strength (second LEDs)', VARIABLETYPE_INTEGER, ['Percent', 'lightbulb'], true, false, 'nightvision/strength/irplus'],
        'NightvisionStrengthWhitelight' => ['White light strength', VARIABLETYPE_INTEGER, ['Percent', 'lightbulb'], true, false, 'nightvision/strength/whitelight'],
        'SDFreeSpace'                   => ['SD card free space', VARIABLETYPE_FLOAT, ['Gigabyte', 'sd-card'], false, false, 'sd/sdfreespace'],
        'SDTotalSpace'                  => ['SD card total space', VARIABLETYPE_FLOAT, ['Gigabyte', 'sd-card'], false, false, 'sd/sdtotalspace'],
    ];

    protected static $Presentations = [
        'AutoLED' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0 => ['Disabled'],
            1 => ['Permanently'],
            2 => ['Automatically'],
        ]],
        'AutoLEDLegacy' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0 => ['Disabled'],
            2 => ['Automatically'],
        ]],
        'NightvisionThresholdLegacy' => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 1, 'MAX' => 270, 'STEP_SIZE' => 1],
        'AutoIrcut'                  => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0 => ['Day mode', 'sun'],
            1 => ['Night mode', 'moon'],
            2 => ['Automatically'],
        ]],
        'NightvisionMode' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0 => ['940nm'],
            1 => ['850nm'],
            2 => ['850nm+940nm'],
        ]],
        'NightvisionThreshold' => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 1, 'MAX' => 255, 'STEP_SIZE' => 1],
        'NightvisionTime'      => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 1, 'MAX' => 60, 'STEP_SIZE' => 1, 'SUFFIX' => ' s'],
        'PTZSpeed'             => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 0, 'MAX' => 10, 'STEP_SIZE' => 1],
        'PTZSpeedLegacy'       => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 0, 'MAX' => 2, 'STEP_SIZE' => 1],
        'PTZRepeats'           => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 1, 'MAX' => 50, 'STEP_SIZE' => 1],
        'PTZPosition'          => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 1, 'MAX' => 8, 'STEP_SIZE' => 1],
        'PTZMove'              => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            'left'     => ['Left', 'arrow-left'],
            'right'    => ['Right', 'arrow-right'],
            'up'       => ['Up', 'arrow-up'],
            'down'     => ['Down', 'arrow-down'],
            'stop'     => ['Stop', 'circle-stop'],
            'zoomin'   => ['Zoom in', 'magnifying-glass-plus'],
            'zoomout'  => ['Zoom out', 'magnifying-glass-minus'],
            'focusin'  => ['Focus in'],
            'focusout' => ['Focus out'],
            'hscan'    => ['HScan', 'arrows-left-right'],
            'vscan'    => ['VScan', 'arrows-up-down'],
            'tour'     => ['Tour', 'route'],
        ]],
        'PTZMoveStep' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            'left'     => ['Left', 'arrow-left'],
            'right'    => ['Right', 'arrow-right'],
            'up'       => ['Up', 'arrow-up'],
            'down'     => ['Down', 'arrow-down'],
            'stop'     => ['Stop', 'circle-stop'],
            'zoomin'   => ['Zoom in', 'magnifying-glass-plus'],
            'zoomout'  => ['Zoom out', 'magnifying-glass-minus'],
            'focusin'  => ['Focus in'],
            'focusout' => ['Focus out'],
        ]],
        'PTZScan' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            'hscan' => ['HScan', 'arrows-left-right'],
            'vscan' => ['VScan', 'arrows-up-down'],
            'tour'  => ['Tour', 'route'],
        ]],
        //Ältere Kameras zählen die Positionen ab 0
        'PTZPreset' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0  => ['1'],
            1  => ['2'],
            2  => ['3'],
            3  => ['4'],
            4  => ['5'],
            5  => ['6'],
            6  => ['7'],
            7  => ['8'],
            88 => ['Start scan'],
        ]],
        'PTZSavePreset' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0 => ['1'],
            1 => ['2'],
            2 => ['3'],
            3 => ['4'],
            4 => ['5'],
            5 => ['6'],
            6 => ['7'],
            7 => ['8'],
        ]],
        //Neuere Kameras zählen die Positionen ab 1
        'PTZPresetV5' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            1 => ['1'],
            2 => ['2'],
            3 => ['3'],
            4 => ['4'],
            5 => ['5'],
            6 => ['6'],
            7 => ['7'],
            8 => ['8'],
        ]],
        'PTZParkPresetInterval' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            30  => ['30 s'],
            60  => ['60 s'],
            120 => ['120 s'],
            300 => ['300 s'],
            600 => ['600 s'],
            900 => ['900 s'],
        ]],
        'Gigabyte' => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'SUFFIX' => ' GB', 'DIGITS' => 1],
    ];

    protected static $Groups = [
        'Night vision'       => '/^Nightvision/',
        'Pan, tilt and zoom' => '/^PTZ/',
        'Status LEDs'        => '/^Indicator/',
        'SD card'            => '/^SD/',
    ];

    protected static $TopicsV5 = [
        'PTZPTZAlarmMask' => 'ptz/alarmmask',
        'PTZTourPresets'  => 'ptz/tour/presets',
        'PTZTourInterval' => 'ptz/tour/interval',
        'PTZTourRepeats'  => 'ptz/tour/repeats',
    ];

    //Ältere Kameras verwenden andere Topics und teilweise andere Werte
    protected static $Legacy = [
        'NightvisionAutoLed'        => ['topics' => ['nightvision/autoled'], 'values' => ['close' => 0, 'auto' => 2], 'presentation' => 'AutoLEDLegacy'],
        'NightvisionAutoIrcut'      => ['topics' => ['nightvision/autoircut'], 'values' => ['open' => 0, 'close' => 1, 'auto' => 2]],
        'NightvisionScheduleEnable' => ['topics' => ['nightvision/manualswitchon', 'nightvision/manualswitchoff']],
        'NightvisionScheduleNight'  => ['topics' => ['nightvision/manualswitchontime']],
        'NightvisionScheduleDay'    => ['topics' => ['nightvision/manualswitchofftime']],
        'NightvisionThresholdHigh'  => ['topics' => ['nightvision/upperirthreshold'], 'presentation' => 'NightvisionThresholdLegacy'],
        'NightvisionThresholdLow'   => ['topics' => ['nightvision/lowerirthreshold'], 'presentation' => 'NightvisionThresholdLegacy'],
    ];

    protected static $LegacyOnly = ['PTZPanSpeed', 'PTZTiltSpeed', 'PTZParkInterval', 'PTZScan', 'PTZPanScan', 'PTZTiltScan'];

    //Die Namen gespeicherter Positionen bleiben beim erneuten Speichern erhalten
    protected static $ExtraTopics = [
        'ptz/preset/one/name', 'ptz/preset/two/name', 'ptz/preset/three/name', 'ptz/preset/four/name',
        'ptz/preset/five/name', 'ptz/preset/six/name', 'ptz/preset/seven/name', 'ptz/preset/eight/name',
    ];

    protected static $OnDemand = [
        'PTZSpeed', 'PTZTourEnable',
        'NightvisionStrengthIR', 'NightvisionStrengthIRPlus', 'NightvisionStrengthWhitelight',
        'SDFreeSpace', 'SDTotalSpace',
    ];

    //Reine Befehle ohne eigenen Status
    protected static $SupportedBy = [
        'PTZMove'       => 'PTZCalibrationEnable',
        'PTZMoveStep'   => 'PTZCalibrationEnable',
        'PTZPreset'     => 'PTZCalibrationEnable',
        'PTZSavePreset' => 'PTZCalibrationEnable',
        'PTZScan'       => 'PTZCalibrationEnable',
        'PTZPanScan'    => 'PTZCalibrationEnable',
        'PTZTiltScan'   => 'PTZCalibrationEnable',
    ];

    public function Create()
    {
        //Never delete this line!
        parent::Create();
    }

    public function Destroy()
    {
        //Never delete this line!
        parent::Destroy();
    }

    public function ApplyChanges()
    {
        //Never delete this line!
        parent::ApplyChanges();
    }

    public function RequestAction($Ident, $Value)
    {
        parent::RequestAction($Ident, $Value);
        //Für diese Befehle melden neuere Kameras keinen Status
        if (in_array($Ident, ['PTZMove', 'PTZMoveStep', 'PTZPreset', 'PTZSavePreset']) && $this->isV5()) {
            $this->SetValue($Ident, $Value);
        }
    }

    //Neuere Kameras haben für jede Richtung und jede Position ein eigenes Topic
    protected function getCommands($Ident, $Value)
    {
        if (!$this->isV5()) {
            return parent::getCommands($Ident, $Value);
        }
        switch ($Ident) {
            case 'PTZMove':
            case 'PTZMoveStep':
                if ($Value == 'stop') {
                    return ['ptz/move/stop' => 'all'];
                }
                if ($Value == 'tour') {
                    return ['ptz/tour/enable' => '1'];
                }
                if (!array_key_exists($Value, self::$Presentations['PTZMoveStep']['OPTIONS'])) {
                    return [];
                }
                return $Ident == 'PTZMove' ? ['ptz/move/' . $Value => self::PTZ_MOVE_VALUE] : ['ptz/movesteps/' . $Value => self::PTZ_STEPS];
            case 'PTZScan':
                return $Value == 'tour' ? ['ptz/tour/enable' => '1'] : [];
            case 'PTZPreset':
                return array_key_exists(intval($Value), self::PTZ_PRESETS) ? ['ptz/preset/goto' => $Value] : [];
            case 'PTZSavePreset':
                $Number = intval($Value);
                if (!array_key_exists($Number, self::PTZ_PRESETS)) {
                    return [];
                }
                $Name = $this->GetBuffer('PresetName/' . self::PTZ_PRESETS[$Number]);
                return ['ptz/preset/' . self::PTZ_PRESETS[$Number] . '/save' => $Name !== '' ? str_replace('+', '%2B', $Name) : $this->Translate('Position') . ' ' . $Number];
        }
        return parent::getCommands($Ident, $Value);
    }

    protected function getPresentationKey($Ident)
    {
        if ($this->isV5()) {
            switch ($Ident) {
                case 'PTZMove':
                    //Scan und Tour gibt es dort nicht als Bewegung, die Tour hat eine eigene Variable
                    return 'PTZMoveStep';
                case 'PTZPreset':
                case 'PTZSavePreset':
                    return 'PTZPresetV5';
            }
        }
        return parent::getPresentationKey($Ident);
    }

    protected function onStatus($Topic, $Value, $Initial)
    {
        if (preg_match('~^features/ptz/preset/(\w+)/name$~', $Topic, $Match)) {
            $this->SetBuffer('PresetName/' . $Match[1], strval($Value));
        }
    }
}
