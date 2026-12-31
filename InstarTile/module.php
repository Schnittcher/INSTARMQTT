<?php

declare(strict_types=1);
require_once __DIR__ . '/../libs/InstarConnection.php';

class InstarTile extends InstarConnection
{
    private const CAMERA_MODULE = '{6EA51045-0E79-4541-85D7-0A1CB9DDF0C5}';

    private const SNAPSHOT = 'task/photoseries/snap/base64';

    //Größte Breite des Bildes, das an die Kachel geschickt wird
    private const IMAGE_WIDTH = 1280;

    private const COLORS = [
        'red'     => '#e53935',
        'blue'    => '#1e88e5',
        'green'   => '#43a047',
        'yellow'  => '#fdd835',
        'cyan'    => '#00acc1',
        'magenta' => '#d81b60',
        'brown'   => '#8d6e63',
        'violet'  => '#8e24aa',
    ];

    //Status der Kamera, den die Kachel anzeigt: Schlüssel => Topic
    private const TOPICS = [
        'Connection' => 'connection',
        'Name'       => 'system/serverinfo/name',
        'Triggers'   => 'alarm/triggered/triggers',
        'Armed'      => 'alarm/actions/enable',
        'Mute'       => 'alarm/actions/mute/state/active',
        'Night'      => 'features/nightvision/autoled',
        'Ircut'      => 'features/nightvision/autoircut',
        'Ptz'        => 'features/ptz/calibration/enable',
        'PtzSpeed'   => 'features/ptz/speed',
        'PtzPan'     => 'features/ptz/position/pan',
        'PtzZoom'    => 'features/ptz/position/zoom',
        'Tour'       => 'features/ptz/tour/enable',
        'Record'     => 'task/video/rec/status',
        'Width'      => 'multimedia/video/high/width',
        'Height'     => 'multimedia/video/high/height',
        'Object'     => 'alarm/triggered/object',
        'Signal'     => 'alarm/actions/manualsignal/duration',
        'Update'     => 'system/update/updateavailable',
        'SDFree'     => 'features/sd/sdfreespace',
        'SDTotal'    => 'features/sd/sdtotalspace',
        'SDDelete'   => 'features/sd/autodelete',
        'SDRing'     => 'features/sd/rstorage/enable',
    ];

    //Diesen Befehl meldet der MQTT Server sofort zurück, den Zustand "stumm" liefert die Kamera bis zu 15 Sekunden später
    private const MUTE_TRIGGER = 'alarm/actions/mute/trigger';

    //So viele Sekunden darf sich die Kamera Zeit lassen, einen geänderten Wert zu bestätigen
    private const CONFIRM_TIME = 20;

    private const AREA_TOPICS = ['enable', 'name', 'sensitivity', 'polyx', 'polyy', 'xorigin', 'yorigin', 'width', 'height'];

    //Gespeicherte Positionen neuerer Kameras, der Schlüssel ist die Nummer der Position
    private const PRESETS = [1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight'];

    //Die INSTAR Doku nennt den Wert einmal als Geschwindigkeit (0-10) und einmal als Dauer in Sekunden (0-60), dieser passt für beides
    private const PTZ_VALUE = 5;

    //Nach so vielen Sekunden hält die Kamera an, auch wenn die Kachel das Loslassen nicht mehr melden konnte
    private const PTZ_TIMEOUT = 10;

    //Einstellungen: Gruppe => Schlüssel => [Name, Topics (neuere, ältere Kameras), größter Wert, Auswahl, 'text', 'time' oder 'restart', 1 = Schalter, kleinster Wert (nur bei Reglern ohne Prozent), Einheit]
    private const SETTINGS = [
        'On alarm' => [
            'push'        => ['Push message', ['alarm/push/enable'], 1],
            'email'       => ['Send email', ['alarm/actions/email/enable'], 1],
            'sdVideo'     => ['Video to SD card', ['alarm/actions/sd/video/enable'], 1],
            'sdSnapshot'  => ['Images to SD card', ['alarm/actions/sd/snapshot/enable'], 1],
            'signal'      => ['Play signal tone', ['alarm/actions/alarmsignal/enable'], 1],
            'stress'      => ['Stress alarm', ['alarm/actions/stressalarm/enable'], 1],
            'ftpVideo'    => ['Video via FTP', ['alarm/actions/ftp/video/enable'], 1],
            'ftpSnapshot' => ['Images via FTP', ['alarm/actions/ftp/snapshot/enable'], 1],
            'relay'       => ['Switch relay', ['alarm/actions/relay/enable'], 1],
        ],
        'Detection' => [
            'objects'          => ['Detect objects', ['alarm/actions/objects/enable'], 1],
            'linkPerson'       => ['Alarm only with person', ['alarm/actions/objects/link/person'], 1],
            'linkVehicle'      => ['Alarm only with vehicle', ['alarm/actions/objects/link/vehicle'], 1],
            'linkAnimal'       => ['Alarm only with animal', ['alarm/actions/objects/link/animal'], 1],
            'person'           => ['Threshold person', ['alarm/actions/objects/persons/threshold'], 100],
            'vehicle'          => ['Threshold vehicle', ['alarm/actions/objects/vehicles/threshold'], 100],
            'animal'           => ['Threshold animal', ['alarm/actions/objects/animals/threshold'], 100],
            'audio'            => ['Detect sounds', ['alarm/actions/audiodetection/enable'], 1],
            'audioThreshold'   => ['Sound threshold', ['alarm/actions/audiodetection/threshold'], 10, 1],
            'audioSensitivity' => ['Sound sensitivity', ['alarm/actions/audioalarmsensitivity'], 100],
            'pir'              => ['Motion sensor (PIR)', ['alarm/actions/pir/enable'], 1],
            'pirLink'          => ['PIR and area required', ['alarm/actions/pir/link'], 1],
            'input'            => ['Alarm input', ['alarm/actions/input/enable'], 1],
        ],
        'Recording' => [
            'planned'    => ['Scheduled recording', ['task/video/planrec/enable'], 1],
            'seriesSd'   => ['Photo series to SD card', ['task/photoseries/sdcard/enable'], 1],
            'seriesFtp'  => ['Photo series to FTP', ['task/photoseries/ftp/enable'], 1],
            'seriesMail' => ['Photo series by email', ['task/photoseries/email/enable'], 1],
        ],
        'Night vision' => [
            'nightPlan'    => ['Switch by schedule', ['features/nightvision/schedule/enable'], 1],
            'nightDay'     => ['Day from', ['features/nightvision/schedule/day'], 'time'],
            'nightNight'   => ['Night from', ['features/nightvision/schedule/night'], 'time'],
            'nightHigh'    => ['Threshold day', ['features/nightvision/threshold/high'], 255, 1],
            'nightLow'     => ['Threshold night', ['features/nightvision/threshold/low'], 255, 1],
            'nightHighOld' => ['Threshold day', ['features/nightvision/upperirthreshold'], 270, 1],
            'nightLowOld'  => ['Threshold night', ['features/nightvision/lowerirthreshold'], 270, 1],
            'irStrength'   => ['IR strength', ['features/nightvision/strength/ir'], 100],
            'irPlus'       => ['IR strength (second LEDs)', ['features/nightvision/strength/irplus'], 100],
            'irAlarm'      => ['All IR LEDs on alarm', ['features/nightvision/mode/onalarm'], 1],
            'whiteAlarm'   => ['White light on alarm', ['features/nightvision/mode/wlonalarm'], 1],
        ],
        'Positions' => [
            'park'       => ['Drive to park position', ['features/ptz/parkpreset/enable'], 1],
            'parkPos'    => ['Park position', ['features/ptz/parkpreset/position'], 8, 1],
            'parkAfter'  => ['Park after', ['features/ptz/parkpreset/interval'], 900, 15, ' s'],
            'alarmDrive' => ['Drive to alarm position', ['features/ptz/alarmpreset/enable'], 1],
            'alarmPos'   => ['Alarm position', ['features/ptz/alarmpreset/position'], 8, 1],
            'ptzMask'    => ['No alarm while moving', ['features/ptz/alarmmask', 'features/ptz/ptzalarmmask'], 1],
        ],
        'Sound' => [
            'mic'        => ['Microphone', ['multimedia/audio/in/enable'], 1],
            'micVolume'  => ['Microphone volume', ['multimedia/audio/in/volume'], 100],
            'speaker'    => ['Speaker', ['multimedia/audio/out/enable'], 1],
            'speakerVol' => ['Speaker volume', ['multimedia/audio/out/volume'], 100],
        ],
        'Day image' => [
            'dayBrightness'  => ['Brightness', ['multimedia/image/day/brightness', 'multimedia/image/brightness'], 100],
            'dayContrast'    => ['Contrast', ['multimedia/image/day/contrast', 'multimedia/image/contrast'], 100],
            'daySaturation'  => ['Saturation', ['multimedia/image/day/saturation', 'multimedia/image/saturation'], 100],
            'daySharpness'   => ['Sharpness', ['multimedia/image/day/sharpness', 'multimedia/image/sharpness'], 100],
            'dayWdr'         => ['WDR', ['multimedia/image/day/wdr/enable', 'multimedia/image/wdr/enable'], 1],
            'dayWdrStrength' => ['WDR strength', ['multimedia/image/day/wdr/strength', 'multimedia/image/wdr/strength'], 7, 1],
            'dayDenoiseAuto' => ['Automatic noise reduction', ['multimedia/image/day/denoise/auto', 'multimedia/image/denoise/auto', 'multimedia/image/autodenoise'], 1],
            'dayDenoise'     => ['Noise reduction', ['multimedia/image/day/denoise/preset', 'multimedia/image/denoise/preset'], 16, 0],
            'denoiseOld'     => ['Noise reduction', ['multimedia/image/manualdenoise'], 255, 0],
            'dayFlip'        => ['Flip vertically', ['multimedia/image/day/transform/flip', 'multimedia/image/transform/flip'], 1],
            'dayMirror'      => ['Flip horizontally', ['multimedia/image/day/transform/mirror', 'multimedia/image/transform/mirror'], 1],
        ],
        'Night image' => [
            'nightBrightness'  => ['Brightness', ['multimedia/image/night/brightness'], 100],
            'nightContrast'    => ['Contrast', ['multimedia/image/night/contrast'], 100],
            'nightSaturation'  => ['Saturation', ['multimedia/image/night/saturation'], 100],
            'nightSharpness'   => ['Sharpness', ['multimedia/image/night/sharpness'], 100],
            'nightWdr'         => ['WDR', ['multimedia/image/night/wdr/enable'], 1],
            'nightWdrStrength' => ['WDR strength', ['multimedia/image/night/wdr/strength'], 7, 1],
            'nightDenoiseAuto' => ['Automatic noise reduction', ['multimedia/image/night/denoise/auto'], 1],
            'nightDenoise'     => ['Noise reduction', ['multimedia/image/night/denoise/preset'], 16, 0],
            'nightFlip'        => ['Flip vertically', ['multimedia/image/night/transform/flip'], 1],
            'nightMirror'      => ['Flip horizontally', ['multimedia/image/night/transform/mirror'], 1],
        ],
        'Display' => [
            'imageMode'    => ['Image mode', ['multimedia/image/mode'], ['Day', 'Night', 'Automatically']],
            'overlayName'  => ['Show name in the image', ['multimedia/overlay/name/enable'], 1],
            'overlayText'  => ['Name in the image', ['multimedia/overlay/name'], 'text'],
            'overlayTime'  => ['Show time in the image', ['multimedia/overlay/timestamp/enable'], 1],
            'lens'         => ['Lens distortion correction', ['multimedia/image/ldc/enable'], 1],
            'lensStrength' => ['Correction strength', ['multimedia/image/ldc/val'], 17, 0],
            'lensOld'      => ['Correction strength', ['multimedia/image/lenserectify'], 399, 0],
        ],
        'Camera' => [
            'ledPower'   => ['Power LED', ['features/indicator/power'], 1],
            'ledWifi'    => ['Wi-Fi LED', ['features/indicator/wifi'], 1],
            'restart'    => ['Restart camera', ['system/reboot/day', 'system/reboot/planned'], 'restart'],
        ],
    ];

    //Bit in alarm/triggered/object => Name
    private const OBJECTS = [1 => 'Person', 2 => 'Vehicle', 4 => 'Animal'];

    private const PRIVACY_TOPICS = ['enable', 'x1', 'x2', 'x3', 'x4', 'y1', 'y2', 'y3', 'y4', 'xorigin', 'yorigin', 'width', 'height'];

    //Topics älterer Kameras (Full HD): Topic der Kachel => Topics der Kamera, das erste liefert den Status, Befehle gehen an alle
    private const LEGACY_TOPICS = [
        'alarm/actions/ftp/video/enable'          => ['alarm/actions/video2ftp'],
        'alarm/actions/ftp/snapshot/enable'       => ['alarm/actions/snapshot2ftp'],
        'alarm/actions/relay/enable'              => ['alarm/actions/alarmout'],
        'alarm/actions/input/enable'              => ['alarm/actions/alarmin'],
        'task/video/planrec/enable'               => ['task/videorecording/enable'],
        'features/nightvision/schedule/enable'    => ['features/nightvision/manualswitchon', 'features/nightvision/manualswitchoff'],
        'features/nightvision/schedule/night'     => ['features/nightvision/manualswitchontime'],
        'features/nightvision/schedule/day'       => ['features/nightvision/manualswitchofftime'],
        'multimedia/overlay/name'                 => ['multimedia/overlay/cameraname'],
        'alarm/actions/email/enable'              => ['alarm/actions/email'],
        'alarm/actions/sd/video/enable'           => ['alarm/actions/video2sd'],
        'alarm/actions/sd/snapshot/enable'        => ['alarm/actions/snapshot2sd'],
        'alarm/actions/alarmsignal/enable'        => ['alarm/actions/alarmsignal'],
        'alarm/actions/audiodetection/enable'     => ['alarm/actions/audioalarm'],
        'multimedia/audio/in/enable'              => ['multimedia/audio/enable/high', 'multimedia/audio/enable/mid', 'multimedia/audio/enable/low'],
        'multimedia/audio/in/volume'              => ['multimedia/audio/involume'],
        'multimedia/audio/out/volume'             => ['multimedia/audio/outvolume'],
        'multimedia/image/wdr/enable'             => ['multimedia/image/hardwarewdr'],
        'multimedia/image/transform/flip'         => ['multimedia/image/flip'],
        'multimedia/image/night/transform/flip'   => ['multimedia/image/flip/night'],
        'multimedia/image/transform/mirror'       => ['multimedia/image/mirror'],
        'multimedia/image/night/transform/mirror' => ['multimedia/image/mirror/night'],
        'multimedia/image/night/brightness'       => ['multimedia/image/brightness/night'],
        'multimedia/image/night/contrast'         => ['multimedia/image/contrast/night'],
        'multimedia/image/night/saturation'       => ['multimedia/image/saturation/night'],
        'multimedia/image/night/sharpness'        => ['multimedia/image/sharpness/night'],
        'multimedia/overlay/name/enable'          => ['multimedia/overlay/showname'],
        'multimedia/overlay/timestamp/enable'     => ['multimedia/overlay/showtimestamp'],
        'alarm/areas/red/enable'                  => ['alarm/area1/enable'],
        'alarm/areas/red/sensitivity'             => ['alarm/area1/sensitivity'],
        'alarm/areas/red/xorigin'                 => ['alarm/area1/xorigin'],
        'alarm/areas/red/yorigin'                 => ['alarm/area1/yorigin'],
        'alarm/areas/red/width'                   => ['alarm/area1/width'],
        'alarm/areas/red/height'                  => ['alarm/area1/height'],
        'alarm/areas/blue/enable'                 => ['alarm/area2/enable'],
        'alarm/areas/blue/sensitivity'            => ['alarm/area2/sensitivity'],
        'alarm/areas/blue/xorigin'                => ['alarm/area2/xorigin'],
        'alarm/areas/blue/yorigin'                => ['alarm/area2/yorigin'],
        'alarm/areas/blue/width'                  => ['alarm/area2/width'],
        'alarm/areas/blue/height'                 => ['alarm/area2/height'],
        'alarm/areas/green/enable'                => ['alarm/area3/enable'],
        'alarm/areas/green/sensitivity'           => ['alarm/area3/sensitivity'],
        'alarm/areas/green/xorigin'               => ['alarm/area3/xorigin'],
        'alarm/areas/green/yorigin'               => ['alarm/area3/yorigin'],
        'alarm/areas/green/width'                 => ['alarm/area3/width'],
        'alarm/areas/green/height'                => ['alarm/area3/height'],
        'alarm/areas/yellow/enable'               => ['alarm/area4/enable'],
        'alarm/areas/yellow/sensitivity'          => ['alarm/area4/sensitivity'],
        'alarm/areas/yellow/xorigin'              => ['alarm/area4/xorigin'],
        'alarm/areas/yellow/yorigin'              => ['alarm/area4/yorigin'],
        'alarm/areas/yellow/width'                => ['alarm/area4/width'],
        'alarm/areas/yellow/height'               => ['alarm/area4/height'],
    ];

    //Werte älterer Kameras: Topic => Wert der Kamera => Wert der Kachel
    private const LEGACY_VALUES = [
        //Dort ist 0 = automatisch und 1 = von Hand
        'multimedia/image/autodenoise'   => ['0' => '1', '1' => '0'],
        'features/nightvision/autoled'   => ['close' => '0', 'auto' => '2'],
        'features/nightvision/autoircut' => ['open' => '0', 'close' => '1', 'auto' => '2'],
    ];

    private const PTZ_COMMANDS = ['left', 'right', 'up', 'down', 'zoomin', 'zoomout', 'stop'];

    public function Create()
    {
        //Never delete this line!
        parent::Create();
        $this->ConnectParent(self::MQTT_SERVER);

        $this->RegisterPropertyString('MQTTTopicPraefix', '');
        $this->RegisterPropertyString('MQTTKlientID', '');
        $this->RegisterPropertyInteger('Interval', 15);
        $this->RegisterAttributeString('ZonePoints', '{}');

        $this->RegisterTimer('Confirm', 0, 'IPS_RequestAction($_IPS["TARGET"], "Confirm", "");');

        $this->RegisterTimer('PtzStop', 0, 'IPS_RequestAction($_IPS["TARGET"], "Ptz", "stop");');

        //Kachel mit eigener Vollbildansicht, die Konstante gibt es erst ab Symcon 9.1
        $this->SetVisualizationType(defined('INSTANCE_VISUALIZATION_TYPE_HTML_FULLSCREEN') ? INSTANCE_VISUALIZATION_TYPE_HTML_FULLSCREEN : 1);

        $this->RegisterMessage($this->InstanceID, FM_CONNECT);
        $this->RegisterMessage(0, IPS_KERNELSTARTED);
    }

    public function ApplyChanges()
    {
        //Never delete this line!
        parent::ApplyChanges();
        $this->ConnectParent(self::MQTT_SERVER);

        $this->SetReceiveDataFilter('.*' . $this->getStatusBase() . '(connection|system/serverinfo/name|system/update/updateavailable|system/reboot/day|system/reboot/planned|alarm/|features/|task/|multimedia/).*');
        $this->SetStatus($this->isConfigured() ? IS_ACTIVE : 201);
        $this->readState();
        $this->UpdateVisualizationValue(json_encode($this->getData() + $this->getImage()));
    }

    public function MessageSink($TimeStamp, $SenderID, $Message, $Data)
    {
        if ($Message == FM_CONNECT || $Message == IPS_KERNELSTARTED) {
            $this->readState();
        }
    }

    public function GetConfigurationForm()
    {
        $Form = json_decode(file_get_contents(__DIR__ . '/form.json'), true);
        $Form['elements'][0]['caption'] = $this->getCameraText();
        $Form['elements'][1]['expanded'] = !$this->isConfigured();
        return json_encode($Form);
    }

    public function GetVisualizationTile()
    {
        $Data = $this->getData() + $this->getImage() + ['texts' => $this->getTexts()];
        return file_get_contents(__DIR__ . '/module.html') . '<script>handleMessage(' . json_encode(json_encode($Data)) . ');</script>';
    }

    public function RequestAction($Ident, $Value)
    {
        $this->SendDebug('RequestAction', $Ident, 0);

        switch ($Ident) {
            case 'Refresh':
                //Mehrere geöffnete Kacheln fragen zusammen nicht öfter als eingestellt
                $Interval = $this->ReadPropertyInteger('Interval');
                if ($Interval > 0 && microtime(true) - floatval($this->GetBuffer('Requested')) >= $Interval - 0.5) {
                    $this->requestSnapshot();
                }
                break;
            case 'Snapshot':
                //Das erste Bild kann vor der Anforderung entstanden sein, deshalb folgt eine zweite, sobald es da ist
                $this->SetBuffer('SecondRequest', '1');
                $this->requestSnapshot();
                break;
            case 'Armed':
                $this->sendCommand('alarm/actions/enable', $Value ? 1 : 0);
                break;
            case 'Signal':
                if ($this->GetBuffer(self::TOPICS['Signal']) !== '') {
                    $this->sendCommand('alarm/actions/manualsignal', 1);
                }
                break;
            case 'Mute':
                $this->sendCommand(self::MUTE_TRIGGER, max(0, min(43200, intval($Value))));
                break;
            case 'Night':
                //LEDs und Tag/Nacht Umschaltung gehören zusammen, beide verwenden 0 = Aus/Tag, 1 = An/Nacht, 2 = Automatisch
                $Mode = max(0, min(2, intval($Value)));
                //Ältere Kameras können die LEDs nicht dauerhaft einschalten, dort übernimmt das der Sensor
                $this->sendCommand('features/nightvision/autoled', $Mode == 1 && $this->GetBuffer('LegacyValue/' . self::TOPICS['Night']) !== '' ? 2 : $Mode);
                $this->sendCommand('features/nightvision/autoircut', $Mode);
                break;
            case 'Record':
                if (intval($Value) > 0) {
                    $this->sendCommand('task/video/rec/start', max(15, min(900, intval($Value))));
                } else {
                    $this->sendCommand('task/video/rec/stop', 1);
                }
                break;
            case 'Region':
                $Region = json_decode(strval($Value), true);
                if (is_array($Region) && in_array($Region['id'] ?? 0, range(1, 8), true)) {
                    $this->sendCommand('multimedia/privacy/region' . $Region['id'] . '/enable', $Region['on'] ? 1 : 0);
                }
                break;
            case 'Ptz':
                if (in_array($Value, self::PTZ_COMMANDS, true)) {
                    $this->movePtz($Value);
                }
                break;
            case 'Preset':
                if (array_key_exists(intval($Value), self::PRESETS)) {
                    if ($this->isPtzV5()) {
                        $this->sendCommand('features/ptz/preset/goto', intval($Value));
                    } else {
                        //Ältere Kameras zählen die Positionen ab 0
                        $this->sendCommand('features/ptz/preset', intval($Value) - 1);
                    }
                }
                break;
            case 'SavePreset':
                $Preset = json_decode(strval($Value), true);
                if (is_array($Preset) && array_key_exists(intval($Preset['id'] ?? 0), self::PRESETS)) {
                    $this->savePreset(intval($Preset['id']), trim(strval($Preset['name'] ?? '')));
                }
                break;
            case 'Setting':
                $Setting = json_decode(strval($Value), true);
                if (is_array($Setting)) {
                    $this->saveSetting(strval($Setting['id'] ?? ''), $Setting['value'] ?? 0);
                }
                break;
            case 'Zone':
                $Zone = json_decode(strval($Value), true);
                if (is_array($Zone)) {
                    $this->saveZone($Zone);
                }
                break;
            case 'Tour':
                $this->sendCommand('features/ptz/tour/enable', $Value ? 1 : 0);
                break;
            case 'Confirm':
                $this->checkExpected();
                break;
            case 'LiveStart':
                $this->startLive(json_decode(strval($Value), true));
                break;
            case 'LiveKeepAlive':
                if ($this->isLiveSession($Value)) {
                    @IPS_KeepAliveMediaStream($Value);
                }
                break;
            case 'LiveStop':
                if ($this->isLiveSession($Value)) {
                    @IPS_DisconnectMediaStream($Value);
                    $this->SetBuffer('Sessions', json_encode(array_values(array_diff($this->getLiveSessions(), [$Value]))));
                }
                break;
            case 'Area':
                $Area = json_decode(strval($Value), true);
                if (is_array($Area)) {
                    $this->saveArea($Area);
                }
                break;
        }
        if (in_array($Ident, ['Armed', 'Night', 'Region', 'Tour', 'Area', 'Zone', 'Setting', 'SavePreset'])) {
            $this->UpdateVisualizationValue(json_encode($this->getData()));
        }
    }

    protected function processStatus($Topic, $PayloadString, $Initial)
    {
        if ($Topic == self::MUTE_TRIGGER) {
            if (!$Initial) {
                $this->updateMute($PayloadString);
            }
            return;
        }
        $Known = $this->getLegacyTopic($Topic);
        if ($Known !== '') {
            $this->SetBuffer('Legacy/' . $Known, '1');
            $this->SetBuffer('LegacyCamera', '1');
            $Topic = $Known;
        }
        if ($Topic != self::SNAPSHOT && !$this->isKnownTopic($Topic)) {
            return;
        }
        $Payload = json_decode($PayloadString, true);
        $Value = is_array($Payload) && is_scalar($Payload['val'] ?? null) ? strval($Payload['val']) : '';

        if (isset(self::LEGACY_VALUES[$Topic][$Value])) {
            $this->SetBuffer('LegacyValue/' . $Topic, '1');
            $this->SetBuffer('LegacyCamera', '1');
            $Value = self::LEGACY_VALUES[$Topic][$Value];
        }
        if ($Value == 'on' || $Value == 'off') {
            $this->SetBuffer('OnOff/' . $Topic, '1');
            $Value = $Value == 'on' ? '1' : '0';
        }
        if ($Topic == self::SNAPSHOT) {
            $this->updateImage($Value, $Initial);
            return;
        }
        if ($Topic == self::TOPICS['PtzPan'] || $Topic == self::TOPICS['PtzZoom']) {
            //Die Position ändert sich ständig, wichtig ist nur, ob die Kamera sich bewegen kann. -1 bedeutet: Nicht möglich
            $Value = $Value === '' ? '' : ($Value == '-1' ? '0' : '1');
        }
        if ($Topic == self::TOPICS['SDFree'] || $Topic == self::TOPICS['SDTotal']) {
            //Bei Aufnahmen ändert sich der Platz ständig, eine Angabe in 100 MB reicht für den Hinweis
            $Value = $Value === '' ? '' : strval(intdiv(intval($Value), 100000000));
        }
        if ($Topic == self::TOPICS['Mute'] && !$Initial && time() - intval($this->GetBuffer('MuteTime')) < 20) {
            return;
        }
        if (!$this->isExpected($Topic, $Value)) {
            return;
        }
        if ($this->GetBuffer($Topic) === $Value) {
            return;
        }
        $this->SetBuffer($Topic, $Value);
        //Ein erkanntes Objekt gehört zum laufenden Alarm, ein neuer Alarm beginnt ohne Objekt
        if ($Topic == self::TOPICS['Triggers'] && intval($Value) != 0) {
            $this->SetBuffer('LastObject', $this->GetBuffer(self::TOPICS['Object']));
            $this->SetBuffer('LastTriggers', $Value);
            if (!$Initial) {
                $this->SetBuffer('LastAlarm', strval(time()));
            }
        }
        if ($Topic == self::TOPICS['Object'] && intval($Value) != 0) {
            $this->SetBuffer('LastObject', $Value);
        }
        if (!$Initial) {
            $this->UpdateVisualizationValue(json_encode($this->getData()));
        }
    }

    //Der Bereich task fehlt hier, weil er große Bilder enthalten kann
    protected function getSubtopics()
    {
        return ['alarm', 'features', 'multimedia'];
    }

    //Zeigt einen gesendeten Wert sofort an, die Kamera meldet ihn erst einige Sekunden später
    private function setExpected($Topic, $Value)
    {
        $this->SetBuffer($Topic, $Value);
        $this->SetBuffer('Expected/' . $Topic, json_encode([$Value, time() + self::CONFIRM_TIME]));
        $this->SetTimerInterval('Confirm', (self::CONFIRM_TIME + 1) * 1000);
    }

    //Liefert false, solange die Kamera noch den alten Wert meldet
    private function isExpected($Topic, $Value)
    {
        $Expected = json_decode($this->GetBuffer('Expected/' . $Topic), true);
        if (!is_array($Expected)) {
            return true;
        }
        if ($Expected[0] !== $Value && time() < $Expected[1]) {
            return false;
        }
        $this->SetBuffer('Expected/' . $Topic, '');
        $this->UpdateVisualizationValue(json_encode($this->getData()));
        return true;
    }

    //Hat die Kamera einen Wert nicht bestätigt, gilt wieder der Wert, den sie zuletzt gemeldet hat
    private function checkExpected()
    {
        $Open = false;
        $Expired = false;
        foreach ($this->getTopics() as $Topic) {
            $Expected = json_decode($this->GetBuffer('Expected/' . $Topic), true);
            if (!is_array($Expected)) {
                continue;
            }
            if (time() < $Expected[1]) {
                $Open = true;
            } else {
                $this->SetBuffer('Expected/' . $Topic, '');
                $Expired = true;
            }
        }
        $this->SetTimerInterval('Confirm', $Open ? 5000 : 0);
        if ($Expired) {
            $this->readState();
            $this->UpdateVisualizationValue(json_encode($this->getData()));
        }
    }

    private function updateMute($PayloadString)
    {
        $Seconds = intval(json_decode($PayloadString, true)['val'] ?? 0);
        $this->SetBuffer('MuteTime', strval(time()));
        $this->SetBuffer('MuteUntil', strval($Seconds > 0 ? time() + $Seconds : 0));
        $this->SetBuffer(self::TOPICS['Mute'], $Seconds > 0 ? '1' : '0');
        $this->UpdateVisualizationValue(json_encode($this->getData()));
    }

    private function getTopics()
    {
        $Topics = array_values(self::TOPICS);
        foreach (self::AREAS as $Color) {
            foreach (self::AREA_TOPICS as $Name) {
                $Topics[] = 'alarm/areas/' . $Color . '/' . $Name;
            }
        }
        for ($Number = 1; $Number <= 8; $Number++) {
            foreach (self::PRIVACY_TOPICS as $Name) {
                $Topics[] = 'multimedia/privacy/region' . $Number . '/' . $Name;
            }
        }
        foreach (self::SETTINGS as $Settings) {
            foreach ($Settings as $Setting) {
                array_push($Topics, ...$Setting[1]);
            }
        }
        foreach (self::PRESETS as $Name) {
            $Topics[] = 'features/ptz/preset/' . $Name . '/active';
            $Topics[] = 'features/ptz/preset/' . $Name . '/name';
        }
        return $Topics;
    }

    //Topic der Kachel zum Topic einer älteren Kamera
    private function getLegacyTopic($Topic)
    {
        static $Legacy = null;
        $Legacy ??= array_flip(array_map(fn ($Topics) => $Topics[0], self::LEGACY_TOPICS));
        return $Legacy[$Topic] ?? '';
    }

    private function isKnownTopic($Topic)
    {
        static $Known = null;
        $Known ??= array_flip($this->getTopics());
        return isset($Known[$Topic]);
    }

    //Neuere Kameras haben für jede Richtung ein eigenes Topic
    private function isPtzV5()
    {
        return $this->GetBuffer(self::TOPICS['PtzSpeed']) !== '' || $this->GetBuffer(self::TOPICS['PtzPan']) !== '' || $this->GetBuffer(self::TOPICS['PtzZoom']) !== '';
    }

    private function movePtz($Command)
    {
        if (!$this->isPtzV5()) {
            $this->sendCommand('features/ptz/move', $Command);
        } elseif ($Command == 'stop') {
            $this->sendCommand('features/ptz/move/stop', 'all');
        } else {
            $this->sendCommand('features/ptz/move/' . $Command, self::PTZ_VALUE);
        }
        $this->SetTimerInterval('PtzStop', $Command == 'stop' ? 0 : self::PTZ_TIMEOUT * 1000);
    }

    private function savePreset($Number, $Name)
    {
        if (!$this->isPtzV5()) {
            $this->sendCommand('features/ptz/savepreset', $Number - 1);
            return;
        }
        $Name = $Name !== '' ? mb_substr($Name, 0, 32) : $this->Translate('Position') . ' ' . $Number;
        $Base = 'features/ptz/preset/' . self::PRESETS[$Number] . '/';
        $this->sendCommand($Base . 'save', $Name);
        $this->setExpected($Base . 'active', '1');
        $this->setExpected($Base . 'name', $Name);
    }

    //Einstellungen, die die Kamera meldet
    private function getSettings()
    {
        $Result = [];
        foreach (self::SETTINGS as $Group => $Settings) {
            foreach ($Settings as $Key => $Setting) {
                $Topic = $this->getSettingTopic($Setting);
                if ($Topic !== '') {
                    $Result[] = [
                        'id'    => $Key,
                        'group' => $this->Translate($Group),
                        'name'  => $this->Translate($Setting[0]),
                        'value' => $Setting[2] === 'text' ? $this->GetBuffer($Topic) : intval($this->GetBuffer($Topic)),
                        'max'   => is_array($Setting[2]) ? array_map([$this, 'Translate'], $Setting[2]) : $this->getSettingMax($Setting),
                        'min'   => $Setting[3] ?? 0,
                        'unit'  => $Setting[4] ?? (isset($Setting[3]) ? '' : ' %'),
                    ];
                }
            }
        }
        return $Result;
    }

    private function getSettingTopic($Setting)
    {
        foreach ($Setting[1] as $Topic) {
            if ($this->GetBuffer($Topic) !== '') {
                return $Topic;
            }
        }
        return '';
    }

    private function getSettingMax($Setting)
    {
        //Ältere Kameras geben die Sättigung mit bis zu 255 an
        return $Setting[0] == 'Saturation' && $this->GetBuffer('LegacyCamera') !== '' ? 255 : $Setting[2];
    }

    private function saveSetting($Key, $Value)
    {
        foreach (self::SETTINGS as $Settings) {
            if (!array_key_exists($Key, $Settings)) {
                continue;
            }
            $Setting = $Settings[$Key];
            $Topic = $this->getSettingTopic($Setting);
            if ($Topic === '' || !is_scalar($Value)) {
                return;
            }
            switch ($Setting[2]) {
                case 'restart':
                    //Nur neuere Kameras melden den Wochentag des geplanten Neustarts, ältere starten über ein anderes Topic neu
                    $this->sendCommand($Topic == 'system/reboot/day' ? 'system/reboot/now' : 'system/reboot', 1);
                    return;
                case 'text':
                    $Text = mb_substr(trim(strval($Value)), 0, 32);
                    if ($Text !== '') {
                        $this->sendCommand($Topic, $Text);
                    }
                    return;
                case 'time':
                    $this->sendCommand($Topic, max(0, min(86399, intval($Value))));
                    return;
            }
            $Max = is_array($Setting[2]) ? count($Setting[2]) - 1 : $this->getSettingMax($Setting);
            $this->sendCommand($Topic, max($Setting[3] ?? 0, min($Max, intval($Value))));
        }
    }

    //Privatbereich mit seinen Eckpunkten, ältere Kameras kennen nur Rechtecke
    private function getZone($Number)
    {
        $Base = 'multimedia/privacy/region' . $Number . '/';
        $Value = [];
        $Waiting = false;
        foreach (self::PRIVACY_TOPICS as $Name) {
            $Value[$Name] = $this->GetBuffer($Base . $Name);
            $Waiting = $Waiting || $this->GetBuffer('Expected/' . $Base . $Name) !== '';
        }
        if ($Value['enable'] === '') {
            return null;
        }
        $Polygon = $Value['x1'] !== '';
        if ($Polygon) {
            //Manche Kameras melden einzelne Ecken nicht, sie werden wie bei einem Rechteck ergänzt
            foreach (['x1' => 'x4', 'x2' => 'x3', 'x3' => 'x2', 'x4' => 'x1', 'y1' => 'y2', 'y2' => 'y1', 'y3' => 'y4', 'y4' => 'y3'] as $Name => $Other) {
                $Value[$Name] = $Value[$Name] !== '' ? $Value[$Name] : $Value[$Other];
            }
            $Points = [];
            foreach ([1, 2, 3, 4] as $Corner) {
                $Points[] = [intval($Value['x' . $Corner]), intval($Value['y' . $Corner])];
            }
            $Points[2][1] = $this->getThirdY($Number, $Points);
        } else {
            $Left = intval($Value['xorigin']);
            $Top = intval($Value['yorigin']);
            $Right = $Left + intval($Value['width']);
            $Bottom = $Top + intval($Value['height']);
            $Points = [[$Left, $Top], [$Right, $Top], [$Right, $Bottom], [$Left, $Bottom]];
        }
        return [
            'id'          => $Number,
            'color'       => array_values(self::COLORS)[$Number - 1],
            'title'       => $this->Translate('Privacy region') . ' ' . $Number,
            'name'        => '',
            'sensitivity' => 0,
            'on'          => $Value['enable'] == '1',
            'waiting'     => $Waiting,
            'polygon'     => $Polygon,
            'points'      => $Points,
        ];
    }

    //Manche Kameras übernehmen y3 eines Privatbereichs, melden den neuen Wert aber nicht
    private function getThirdY($Number, $Points)
    {
        $Saved = json_decode($this->ReadAttributeString('ZonePoints'), true)[$Number] ?? null;
        if (is_array($Saved)) {
            $Y = $Saved[2][1];
            $Saved[2][1] = $Points[2][1];
            if ($Saved == $Points) {
                return $Y;
            }
        }
        //Bilden die übrigen Werte ein Rechteck, gehört auch diese Ecke dazu
        $Rectangle = $Points[0][0] == $Points[3][0] && $Points[1][0] == $Points[2][0] && $Points[0][1] == $Points[1][1];
        return $Rectangle ? $Points[3][1] : $Points[2][1];
    }

    private function saveZone($Zone)
    {
        $Number = intval($Zone['id'] ?? 0);
        $Current = $Number >= 1 && $Number <= 8 ? $this->getZone($Number) : null;
        if ($Current === null) {
            return;
        }
        $Base = 'multimedia/privacy/region' . $Number . '/';
        $Points = $this->getValidPoints($Zone['points'] ?? []);
        if (count($Points) == 4 && $Points != $Current['points']) {
            $X = array_column($Points, 0);
            $Y = array_column($Points, 1);
            if ($Current['polygon']) {
                foreach ([1, 2, 3, 4] as $Corner) {
                    $this->sendCommand($Base . 'x' . $Corner, $X[$Corner - 1]);
                    $this->sendCommand($Base . 'y' . $Corner, $Y[$Corner - 1]);
                }
                $this->SetBuffer('Expected/' . $Base . 'y3', '');
                $Saved = json_decode($this->ReadAttributeString('ZonePoints'), true);
                $Saved[$Number] = $Points;
                $this->WriteAttributeString('ZonePoints', json_encode($Saved));
            } else {
                $this->sendCommand($Base . 'xorigin', min($X));
                $this->sendCommand($Base . 'yorigin', min($Y));
                $this->sendCommand($Base . 'width', max($X) - min($X));
                $this->sendCommand($Base . 'height', max($Y) - min($Y));
            }
        }
        $On = boolval($Zone['on'] ?? $Current['on']);
        if ($On != $Current['on']) {
            $this->sendCommand($Base . 'enable', $On ? 1 : 0);
        }
    }

    //Größe des Bildes, auf die sich die Koordinaten der Bereiche beziehen
    private function getFrame()
    {
        $Width = intval($this->GetBuffer(self::TOPICS['Width']));
        $Height = intval($this->GetBuffer(self::TOPICS['Height']));
        return $Width > 0 && $Height > 0 ? [$Width, $Height] : [1920, 1080];
    }

    private function getValidPoints($Points)
    {
        list($Width, $Height) = $this->getFrame();
        $Result = [];
        foreach (is_array($Points) ? $Points : [] as $Point) {
            $Result[] = [max(0, min($Width, intval($Point[0] ?? 0))), max(0, min($Height, intval($Point[1] ?? 0)))];
        }
        return $Result;
    }

    private function getObjectText($Objects)
    {
        $Names = [];
        foreach (self::OBJECTS as $Bit => $Name) {
            if ($Objects & $Bit) {
                $Names[] = $this->Translate($Name);
            }
        }
        return implode(', ', $Names);
    }

    //Positionen, die sich anfahren lassen: Nummer und Name
    private function getPresets()
    {
        $Presets = [];
        foreach (self::PRESETS as $Number => $Name) {
            $Active = $this->GetBuffer('features/ptz/preset/' . $Name . '/active');
            //Ältere Kameras melden nicht, welche Positionen gespeichert sind
            if ($Active == '1' || ($Active === '' && !$this->isPtzV5())) {
                $Presets[] = ['id' => $Number, 'name' => $this->GetBuffer('features/ptz/preset/' . $Name . '/name')];
            }
        }
        return $Presets;
    }

    //Übernimmt die Werte, die der MQTT Server oder Broker von der Kamera gespeichert hat
    private function readState()
    {
        foreach ($this->getRetainedMessages(array_merge($this->getTopics(), array_column(self::LEGACY_TOPICS, 0), [self::SNAPSHOT])) as $Topic => $Payload) {
            $this->processStatus($Topic, $Payload, true);
        }
    }

    private function sendCommand($Topic, $Value)
    {
        if (!$this->isConfigured()) {
            return;
        }
        $Text = strval($Value);
        if ($this->GetBuffer('LegacyValue/' . $Topic) !== '') {
            $Text = strval(array_search($Text, self::LEGACY_VALUES[$Topic]));
        } elseif ($this->GetBuffer('OnOff/' . $Topic) !== '') {
            $Text = $Text == '1' ? 'on' : 'off';
        }
        foreach ($this->GetBuffer('Legacy/' . $Topic) !== '' ? self::LEGACY_TOPICS[$Topic] : [$Topic] as $Target) {
            //Ein Pluszeichen entfernt die Kamera, wenn es nicht kodiert ist
            $this->sendMQTT($this->ReadPropertyString('MQTTTopicPraefix') . '/' . $this->ReadPropertyString('MQTTKlientID') . '/' . $Target, json_encode(['val' => str_replace('+', '%2B', $Text)]));
        }
        //Werte, die die Kamera nie meldet, kann sie auch nicht bestätigen
        if ($this->isKnownTopic($Topic) && $this->GetBuffer($Topic) !== '') {
            $this->setExpected($Topic, strval($Value));
        }
    }

    private function requestSnapshot()
    {
        $this->SetBuffer('Requested', strval(microtime(true)));
        $this->sendCommand(self::SNAPSHOT, 1);
    }

    //Vermittelt die Verbindung zwischen Kachel und Symcon, Adresse und Zugangsdaten der Kamera bleiben dabei im Server
    private function startLive($Request)
    {
        if (!is_array($Request) || !is_string($Request['client'] ?? null) || !is_string($Request['sdp'] ?? null)) {
            return;
        }
        $Answer = ['client' => $Request['client'], 'error' => true];
        $StreamID = $this->getStreamID();
        if ($StreamID > 0 && $this->canPlayLive()) {
            $Result = @IPS_ConnectMediaStreamEx($StreamID, json_encode(['sdp' => $Request['sdp'], 'type' => 'offer']));
            $Description = is_array($Result) ? json_decode($Result['SessionDescription'] ?? '', true) : null;
            if (is_array($Description) && isset($Result['SessionID'])) {
                //Abgebrochene Verbindungen beendet Symcon selbst, deshalb nur die letzten merken
                $this->SetBuffer('Sessions', json_encode(array_slice(array_merge($this->getLiveSessions(), [$Result['SessionID']]), -20)));
                $Answer = ['client' => $Request['client'], 'session' => $Result['SessionID'], 'description' => $Description];
            }
        }
        $this->SendDebug('Live', isset($Answer['session']) ? 'Verbunden: ' . $Answer['session'] : 'Nicht verfügbar', 0);
        $this->UpdateVisualizationValue(json_encode(['live' => $Answer]));
    }

    private function getLiveSessions()
    {
        return json_decode($this->GetBuffer('Sessions'), true) ?? [];
    }

    private function isLiveSession($SessionID)
    {
        return is_string($SessionID) && in_array($SessionID, $this->getLiveSessions(), true);
    }

    //Ältere Versionen von Symcon können den Stream nicht an die Kachel weitergeben
    private function canPlayLive()
    {
        return function_exists('IPS_ConnectMediaStreamEx');
    }

    private function updateImage($Content, $Initial)
    {
        $Image = strval(base64_decode($Content, true));
        //Nur JPEG Bilder übernehmen
        if (substr($Image, 0, 2) !== "\xFF\xD8") {
            return;
        }
        $Size = @getimagesizefromstring($Image);
        if ($Size && $Size[0] > self::IMAGE_WIDTH && function_exists('imagecreatefromstring')) {
            $Source = @imagecreatefromstring($Image);
            $Scaled = $Source ? imagescale($Source, self::IMAGE_WIDTH) : false;
            if ($Scaled) {
                ob_start();
                imagejpeg($Scaled, null, 80);
                $Image = ob_get_clean();
            }
        }
        $this->SetBuffer('Image', base64_encode($Image));
        if (!$Initial) {
            $Second = $this->GetBuffer('SecondRequest') !== '';
            $this->SetBuffer('SecondRequest', '');
            $this->UpdateVisualizationValue(json_encode($this->getImage() + ['imagePending' => $Second]));
            if ($Second) {
                $this->requestSnapshot();
            }
        }
    }

    private function getImage()
    {
        $Image = $this->GetBuffer('Image');
        return $Image == '' ? [] : ['image' => 'data:image/jpeg;base64,' . $Image];
    }

    //Zustand der Kamera für die Kachel, null bedeutet: Die Kamera hat diese Funktion nicht
    private function getData()
    {
        $State = [];
        foreach (self::TOPICS as $Key => $Topic) {
            $Value = $this->GetBuffer($Topic);
            $State[$Key] = $Value === '' ? null : $Value;
        }

        $Areas = [];
        $Names = [];
        foreach (array_values(self::AREAS) as $Index => $Color) {
            $Area = $this->getArea($Color);
            if ($Area === null) {
                continue;
            }
            $Names[$Color] = $Area['name'];
            $Areas[] = ['id' => $Color, 'color' => self::COLORS[$Color], 'title' => $this->Translate('Area') . ' ' . ($Index + 1)] + $Area;
        }

        $Triggers = intval($State['Triggers']);
        $Zones = [];
        for ($Number = 1; $Number <= 8; $Number++) {
            $Zone = $this->getZone($Number);
            if ($Zone !== null) {
                $Zones[] = $Zone;
            }
        }
        $Active = [];
        foreach (self::AREAS as $Bit => $Color) {
            if ($Triggers & $Bit) {
                $Active[] = $Color;
            }
        }

        return [
            'configured'  => $this->isConfigured(),
            'name'        => strval($State['Name']),
            'online'      => $State['Connection'] === null ? null : $State['Connection'] == 'online',
            'alarm'       => $Triggers != 0,
            'alarmAreas'  => $Active,
            'trigger'     => $this->getTriggerText($Triggers != 0 ? $Triggers : intval($this->GetBuffer('LastTriggers')), $Names),
            'alarmTime'   => intval($this->GetBuffer('LastAlarm')),
            'armed'       => $State['Armed'] === null ? null : $State['Armed'] == '1',
            'mute'        => $State['Mute'] === null ? null : $State['Mute'] != '0',
            'muteUntil'   => intval($this->GetBuffer('MuteUntil')),
            'night'       => $this->getNightMode($State),
            'record'      => $State['Record'] === null ? null : intval($State['Record']),
            'pan'         => $State['PtzPan'] !== null ? $State['PtzPan'] == '1' : $State['Ptz'] !== null,
            'zoom'        => $State['PtzZoom'] !== null ? $State['PtzZoom'] == '1' : $State['Ptz'] !== null,
            'presets'     => $State['Ptz'] !== null || $State['PtzPan'] == '1' ? $this->getPresets() : [],
            'tour'        => $State['Tour'] === null ? null : $State['Tour'] == '1',
            'signal'      => $State['Signal'] !== null,
            'hints'       => $this->getHints($State),
            'zones'       => $Zones,
            'settings'    => $this->getSettings(),
            'object'      => $this->getObjectText(intval($this->GetBuffer('LastObject'))),
            'ptzNew'      => $this->isPtzV5(),
            'frame'       => $this->getFrame(),
            'areas'       => $Areas,
            'interval'    => $this->ReadPropertyInteger('Interval'),
            'id'          => $this->InstanceID,
            'stream'      => $this->getStreamID(),
            'canLive'     => $this->canPlayLive(),
        ];
    }

    //Bereich mit seinen Eckpunkten, ältere Kameras kennen nur Rechtecke
    private function getArea($Color)
    {
        $Value = [];
        $Waiting = false;
        foreach (self::AREA_TOPICS as $Name) {
            $Value[$Name] = $this->GetBuffer('alarm/areas/' . $Color . '/' . $Name);
            $Waiting = $Waiting || $this->GetBuffer('Expected/alarm/areas/' . $Color . '/' . $Name) !== '';
        }
        if ($Value['enable'] === '') {
            return null;
        }

        $X = array_map('intval', explode(',', $Value['polyx']));
        $Y = array_map('intval', explode(',', $Value['polyy']));
        $Polygon = $Value['polyx'] !== '' && count($X) >= 3 && count($X) == count($Y);
        if (!$Polygon) {
            if ($Value['width'] === '' || $Value['height'] === '') {
                return null;
            }
            $Left = intval($Value['xorigin']);
            $Top = intval($Value['yorigin']);
            $Right = $Left + intval($Value['width']);
            $Bottom = $Top + intval($Value['height']);
            $X = [$Left, $Left, $Right, $Right];
            $Y = [$Top, $Bottom, $Bottom, $Top];
        }
        return [
            'name'        => $Value['name'],
            'waiting'     => $Waiting,
            'on'          => $Value['enable'] == '1',
            'sensitivity' => intval($Value['sensitivity']),
            'polygon'     => $Polygon,
            'points'      => array_map(null, $X, $Y),
        ];
    }

    //Schickt nur die Werte eines Bereichs an die Kamera, die sich geändert haben
    private function saveArea($Area)
    {
        $Color = $Area['id'] ?? '';
        $Current = in_array($Color, self::AREAS, true) ? $this->getArea($Color) : null;
        if ($Current === null) {
            return;
        }
        $Base = 'alarm/areas/' . $Color . '/';
        $Points = $this->getValidPoints($Area['points'] ?? []);
        if (count($Points) == count($Current['points']) && $Points != $Current['points']) {
            $X = array_column($Points, 0);
            $Y = array_column($Points, 1);
            if ($Current['polygon']) {
                $this->sendCommand($Base . 'rect', 0);
                $this->sendCommand($Base . 'polyx', implode(',', $X));
                $this->sendCommand($Base . 'polyy', implode(',', $Y));
            } else {
                $this->sendCommand($Base . 'xorigin', min($X));
                $this->sendCommand($Base . 'yorigin', min($Y));
                $this->sendCommand($Base . 'width', max($X) - min($X));
                $this->sendCommand($Base . 'height', max($Y) - min($Y));
            }
        }

        $Name = trim(strval($Area['name'] ?? $Current['name']));
        if ($Name !== '' && $Name !== $Current['name']) {
            $this->sendCommand($Base . 'name', mb_substr($Name, 0, 32));
        }
        $Sensitivity = max(1, min(100, intval($Area['sensitivity'] ?? $Current['sensitivity'])));
        if ($Sensitivity != $Current['sensitivity']) {
            $this->sendCommand($Base . 'sensitivity', $Sensitivity);
        }
        $On = boolval($Area['on'] ?? $Current['on']);
        if ($On != $Current['on']) {
            $this->sendCommand($Base . 'enable', $On ? 1 : 0);
        }
    }

    //Stream der Camera Instanz, die zu derselben Kamera gehört. Beim Neuladen des Moduls ist sie kurz nicht verfügbar
    private function getStreamID()
    {
        foreach (IPS_GetInstanceListByModuleID(self::CAMERA_MODULE) as $CameraID) {
            if (@IPS_GetProperty($CameraID, 'MQTTTopicPraefix') == $this->ReadPropertyString('MQTTTopicPraefix')
                && @IPS_GetProperty($CameraID, 'MQTTKlientID') == $this->ReadPropertyString('MQTTKlientID')) {
                return intval(@IPS_GetObjectIDByIdent('Stream', $CameraID));
            }
        }
        return 0;
    }

    //Hinweise, um die sich der Benutzer kümmern sollte
    private function getHints($State)
    {
        $Hints = [];
        if ($State['Update'] == '1') {
            $Hints[] = $this->Translate('A firmware update is available for the camera.');
        }
        //Löscht die Kamera alte Aufnahmen selbst, darf die Karte voll sein
        $Full = intval($State['SDTotal']) > 0 && $State['SDFree'] !== null && intval($State['SDFree']) < intval($State['SDTotal']) * 0.05;
        if ($Full && $State['SDDelete'] !== '1' && $State['SDRing'] !== '1') {
            $Hints[] = $this->Translate('The SD card is almost full.');
        }
        return $Hints;
    }

    private function getNightMode($State)
    {
        if ($State['Night'] === null) {
            return null;
        }
        //Bei älteren Kameras zeigen nicht die LEDs, sondern nur die Tag/Nacht Umschaltung alle drei Zustände
        if ($State['Ircut'] !== null && $this->GetBuffer('LegacyValue/' . self::TOPICS['Ircut']) !== '') {
            return intval($State['Ircut']);
        }
        return intval($State['Night']);
    }

    private function getTexts()
    {
        return [
            'noCamera'     => $this->Translate('No camera selected'),
            'noImage'      => $this->Translate('No image yet'),
            'offline'      => $this->Translate('Not reachable'),
            'alarm'        => $this->Translate('Alarm'),
            'lastAlarm'    => $this->Translate('Last alarm'),
            'armed'        => $this->Translate('Armed'),
            'disarmed'     => $this->Translate('Disarmed'),
            'mute'         => $this->Translate('Mute'),
            'muted'        => $this->Translate('Muted'),
            'mutedUntil'   => $this->Translate('Muted until'),
            'unmute'       => $this->Translate('Unmute'),
            'minutes'      => $this->Translate('minutes'),
            'hours'        => $this->Translate('hours'),
            'seconds'      => $this->Translate('seconds'),
            'hour'         => $this->Translate('hour'),
            'record'       => $this->Translate('Record'),
            'recording'    => $this->Translate('Stop recording'),
            'night'        => $this->Translate('Night vision'),
            'nightModes'   => [$this->Translate('Off'), $this->Translate('On'), $this->Translate('Automatically')],
            'privacy'      => $this->Translate('Privacy'),
            'region'       => $this->Translate('Privacy region'),
            'draw'         => $this->Translate('Draw regions'),
            'loading'      => $this->Translate('Loading new image ...'),
            'sound'        => $this->Translate('Sound'),
            'settings'     => $this->Translate('Settings'),
            'savePosition' => $this->Translate('Save current position'),
            'signal'       => $this->Translate('Signal tone'),
            'signalAsk'    => $this->Translate('Play signal tone on the camera?'),
            'signalPlay'   => $this->Translate('Play'),
            'restart'      => $this->Translate('Restart'),
            'restartAsk'   => $this->Translate('Restart the camera? It is not reachable for a short time.'),
            'occupied'     => $this->Translate('occupied'),
            'overwrite'    => $this->Translate('Overwrite position %s?'),
            'yes'          => $this->Translate('Overwrite'),
            'cancel'       => $this->Translate('Cancel'),
            'nameHint'     => $this->Translate('Name of the position'),
            'positions'    => $this->Translate('Positions'),
            'position'     => $this->Translate('Position'),
            'startTour'    => $this->Translate('Start tour'),
            'stopTour'     => $this->Translate('Stop tour'),
            'left'         => $this->Translate('Left'),
            'right'        => $this->Translate('Right'),
            'up'           => $this->Translate('Up'),
            'down'         => $this->Translate('Down'),
            'zoomin'       => $this->Translate('Zoom in'),
            'zoomout'      => $this->Translate('Zoom out'),
            'live'         => $this->Translate('Live video'),
            'image'        => $this->Translate('Image'),
            'connecting'   => $this->Translate('Connecting ...'),
            'noLive'       => $this->Translate('Live video not available'),
            'areas'        => $this->Translate('Alarm areas'),
            'name'         => $this->Translate('Name'),
            'sensitivity'  => $this->Translate('Sensitivity'),
            'active'       => $this->Translate('Active'),
            'save'         => $this->Translate('Save'),
            'close'        => $this->Translate('Close'),
            'discard'      => $this->Translate('Discard'),
            'saving'       => $this->Translate('Sending to camera ...'),
            'saved'        => $this->Translate('Saved'),
            'notConfirmed' => $this->Translate('The camera has not confirmed the change.'),
            'hint'         => $this->Translate('Drag on the image to draw the selected area. Move it or its corners to adjust it.'),
        ];
    }
}
