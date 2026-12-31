<?php

declare(strict_types=1);
require_once __DIR__ . '/../libs/InstarBaseModule.php';

class Tasks extends InstarBaseModule
{
    public const SUBTOPIC = 'task';

    public static $Variables = [
        'TaskPhotoseriesSnap'           => ['Take snapshot', VARIABLETYPE_STRING, ['Take', 'camera'], true, true, ''],
        'TaskPhotoseriesSnapSD'         => ['Save snapshot to SD card', VARIABLETYPE_STRING, ['Take', 'camera'], true, false, ''],
        'TaskVideoRecStart'             => ['Start recording', VARIABLETYPE_INTEGER, ['RecordStart', 'circle-play'], true, true, ''],
        'TaskVideoRecStop'              => ['Stop recording', VARIABLETYPE_STRING, ['Stop', 'circle-stop'], true, true, ''],
        'TaskVideoRecStatus'            => ['Recording status', VARIABLETYPE_INTEGER, ['RecordStatus', 'video'], false, true, 'video/rec/status'],
        'TaskVideoRecLength'            => ['Recording default length', VARIABLETYPE_INTEGER, ['RecordLength', 'timer'], true, false, 'video/rec/length'],
        'TaskVideoManualrecChannel'     => ['Recording resolution', VARIABLETYPE_INTEGER, ['Resolution', 'video'], true, false, 'video/manualrec/channel'],
        'TaskVideoManualrecPrerec'      => ['Recording lead time', VARIABLETYPE_INTEGER, ['RecordPrerec', 'timer'], true, false, 'video/manualrec/prerec'],
        'TaskVideoPlanrecEnable'        => ['Scheduled recording', VARIABLETYPE_BOOLEAN, ['Switch', 'video'], true, true, 'video/planrec/enable'],
        'TaskVideoPlanrecChannel'       => ['Scheduled recording resolution', VARIABLETYPE_INTEGER, ['Resolution', 'video'], true, false, 'video/planrec/channel'],
        'TaskVideoPlanrecLength'        => ['Scheduled recording length', VARIABLETYPE_INTEGER, ['PlanrecLength', 'timer'], true, false, 'video/planrec/length'],
        'TaskPhotoseriesSDCardEnable'   => ['Photo series to SD card', VARIABLETYPE_BOOLEAN, ['Switch', 'sd-card'], true, true, 'photoseries/sdcard/enable'],
        'TaskPhotoseriesSDCardInterval' => ['Photo series to SD card interval', VARIABLETYPE_INTEGER, ['InputSeconds', 'timer'], true, true, 'photoseries/sdcard/interval'],
        'TaskPhotoseriesFTPEnable'      => ['Photo series to FTP', VARIABLETYPE_BOOLEAN, ['Switch', 'server'], true, true, 'photoseries/ftp/enable'],
        'TaskPhotoseriesFTPInterval'    => ['Photo series to FTP interval', VARIABLETYPE_INTEGER, ['InputSeconds', 'timer'], true, true, 'photoseries/ftp/interval'],
        'TaskPhotoseriesFTPFixedName'   => ['Photo series to FTP with fixed file name', VARIABLETYPE_BOOLEAN, ['Switch', 'server'], true, false, 'photoseries/ftp/fixedname'],
        'TaskPhotoseriesFTPFilename'    => ['Photo series to FTP file name', VARIABLETYPE_STRING, ['Input', 'server'], true, false, 'photoseries/ftp/filename'],
        'TaskPhotoseriesFTPPrefix'      => ['Photo series to FTP with prefix', VARIABLETYPE_BOOLEAN, ['Switch', 'server'], true, false, 'photoseries/ftp/prefix'],
        'TaskPhotoseriesEmailEnable'    => ['Photo series by email', VARIABLETYPE_BOOLEAN, ['Switch', 'camera'], true, true, 'photoseries/email/enable'],
        'TaskPhotoseriesEmailInterval'  => ['Photo series by email interval', VARIABLETYPE_INTEGER, ['InputSeconds', 'timer'], true, true, 'photoseries/email/interval'],
        'TaskScheduleSDEnable'          => ['Scheduled snapshots to SD card', VARIABLETYPE_BOOLEAN, ['Switch', 'sd-card'], true, false, 'schedule/sd/enable'],
        'TaskScheduleFTPEnable'         => ['Scheduled snapshots to FTP', VARIABLETYPE_BOOLEAN, ['Switch', 'server'], true, false, 'schedule/ftp/enable'],
        'TaskScheduleMailEnable'        => ['Scheduled snapshots by email', VARIABLETYPE_BOOLEAN, ['Switch', 'envelope'], true, false, 'schedule/mail/enable'],
        'TaskPhotoseriesSnapBase64'     => ['Snapshot as Base64 text', VARIABLETYPE_STRING, ['Text', 'camera'], false, false, 'photoseries/snap/base64'],
    ];

    protected static $Presentations = [
        'Take' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            1 => ['Take'],
        ]],
        'Stop' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            1 => ['Stop'],
        ]],
        'Resolution' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            11 => ['High'],
            12 => ['Medium'],
            13 => ['Low'],
        ]],
        'RecordStatus' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0 => ['No recording'],
            1 => ['Alarm recording', '', 0xFF0000],
            2 => ['Scheduled', '', 0x00FF00],
            3 => ['Manual', '', 0x00FF00],
        ]],
        'RecordStart'         => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 15, 'MAX' => 900, 'STEP_SIZE' => 15, 'SUFFIX' => ' s'],
        'RecordLength'        => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 1, 'MAX' => 900, 'STEP_SIZE' => 1, 'SUFFIX' => ' s'],
        'PlanrecLength'       => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 15, 'MAX' => 600, 'STEP_SIZE' => 15, 'SUFFIX' => ' s'],
        'RecordPrerec'        => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 0, 'MAX' => 10, 'STEP_SIZE' => 1, 'SUFFIX' => ' s'],
        'RecordStartLegacy'   => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 60, 'MAX' => 900, 'STEP_SIZE' => 15, 'SUFFIX' => ' s'],
        'PlanrecLengthLegacy' => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 60, 'MAX' => 900, 'STEP_SIZE' => 60, 'SUFFIX' => ' s'],
        'InputSeconds'        => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_INPUT, 'SUFFIX' => ' s'],
    ];

    protected static $Groups = [
        'Snapshot'            => '/Snap/',
        'Recording'           => '/^TaskVideo(Rec|Manual)/',
        'Scheduled recording' => '/^TaskVideoPlan/',
        'Photo series'        => '/^TaskPhotoseries/',
        'Scheduled snapshots' => '/^TaskSchedule/',
    ];

    protected static $TopicsV5 = [
        'TaskVideoRecLength' => 'video/manualrec/time',
    ];

    //Ältere Kameras verwenden andere Topics und teilweise andere Werte
    protected static $Legacy = [
        'TaskVideoRecStart'       => ['topics' => ['/features/manualrec/start'], 'presentation' => 'RecordStartLegacy', 'with' => 'TaskVideoRecLength'],
        'TaskVideoRecStop'        => ['topics' => ['/features/manualrec/stop'], 'values' => ['off' => '1'], 'with' => 'TaskVideoRecLength'],
        'TaskVideoRecLength'      => ['topics' => ['/features/manualrec/duration']],
        'TaskVideoPlanrecEnable'  => ['topics' => ['videorecording/enable']],
        'TaskVideoPlanrecChannel' => ['topics' => ['videorecording/resolution']],
        'TaskVideoPlanrecLength'  => ['topics' => ['videorecording/length'], 'presentation' => 'PlanrecLengthLegacy'],
    ];

    protected static $OnDemand = [
        'TaskVideoManualrecChannel',
        'TaskVideoManualrecPrerec',
        'TaskPhotoseriesEmailEnable',
        'TaskPhotoseriesEmailInterval',
        'TaskScheduleSDEnable',
        'TaskScheduleFTPEnable',
        'TaskScheduleMailEnable',
    ];

    //Reine Befehle
    protected static $SendTopics = [
        'TaskPhotoseriesSnap'   => 'photoseries/snap/base64',
        'TaskPhotoseriesSnapSD' => 'photoseries/snap/sd',
        'TaskVideoRecStart'     => 'video/rec/start',
        'TaskVideoRecStop'      => 'video/rec/stop',
    ];

    protected static $SupportedBy = [
        'TaskPhotoseriesSnap'   => 'TaskPhotoseriesSnapBase64',
        'TaskPhotoseriesSnapSD' => 'TaskPhotoseriesSDCardEnable',
        'TaskVideoRecStart'     => 'TaskVideoRecStatus',
        'TaskVideoRecStop'      => 'TaskVideoRecStatus',
    ];

    public function Create()
    {
        //Never delete this line!
        parent::Create();
        $this->RegisterPropertyBoolean('SnapshotImage', true);
    }

    public function Destroy()
    {
        //Never delete this line!
        parent::Destroy();
    }

    public function ApplyChanges()
    {
        $this->maintainSnapshot();

        //Never delete this line!
        parent::ApplyChanges();

        //Befehle haben keinen Status der Kamera, ohne Startwert würden sie als N/A angezeigt
        foreach (['TaskPhotoseriesSnap' => '1', 'TaskPhotoseriesSnapSD' => '1', 'TaskVideoRecStop' => '1', 'TaskVideoRecStart' => 60] as $Ident => $Value) {
            if (@$this->GetIDForIdent($Ident) && !$this->GetValue($Ident)) {
                $this->SetValue($Ident, $Value);
            }
        }
    }

    public function RequestAction($Ident, $Value)
    {
        parent::RequestAction($Ident, $Value);
        if ($Ident == 'TaskVideoRecStart') {
            $this->SetValue($Ident, $Value);
        }
    }

    //Die Aufnahme von Hand liegt bei älteren Kameras im Bereich features
    protected function getFilterTopic()
    {
        return '(' . self::SUBTOPIC . '/|features/manualrec/)';
    }

    protected function onStatus($Topic, $Value, $Initial)
    {
        if ($Topic == 'task/photoseries/snap/base64' && $this->ReadPropertyBoolean('SnapshotImage')) {
            $this->updateSnapshot(strval($Value));
        }
    }

    //Zeigt den letzten Schnappschuss der Kamera als Bild an
    private function updateSnapshot($Content)
    {
        //Nur JPEG Bilder übernehmen
        if (substr(strval(base64_decode($Content, true)), 0, 2) !== "\xFF\xD8") {
            $this->SendDebug(__FUNCTION__, 'No JPEG image', 0);
            return;
        }
        $MediaID = @IPS_GetObjectIDByIdent('Snapshot', $this->InstanceID);
        if ($MediaID) {
            IPS_SetMediaContent($MediaID, $Content);
        }
    }

    //Nur hier anlegen, nicht beim Empfang: Sonst entsteht das Bild neu, während die Instanz gelöscht wird
    private function maintainSnapshot()
    {
        if (IPS_GetKernelRunlevel() != KR_READY) {
            return;
        }
        $MediaID = @IPS_GetObjectIDByIdent('Snapshot', $this->InstanceID);
        if (!$this->ReadPropertyBoolean('SnapshotImage')) {
            if ($MediaID) {
                IPS_DeleteMedia($MediaID, true);
            }
            return;
        }
        if (!$MediaID && $this->isConfigured()) {
            $MediaID = IPS_CreateMedia(MEDIATYPE_IMAGE);
            IPS_SetParent($MediaID, $this->InstanceID);
            IPS_SetIdent($MediaID, 'Snapshot');
            IPS_SetName($MediaID, $this->Translate('Snapshot'));
            IPS_SetMediaCached($MediaID, true);
            IPS_SetMediaFile($MediaID, 'media/INSTAR_Snapshot_' . $this->InstanceID . '.jpg', false);
        }
    }
}
