<?php

declare(strict_types=1);
require_once __DIR__ . '/../libs/InstarBaseModule.php';

class Alarm extends InstarBaseModule
{
    public const SUBTOPIC = 'alarm';

    public static $Variables = [
        'AlarmActive'        => ['Alarm active', VARIABLETYPE_BOOLEAN, ['Alarm', 'siren-on'], false, true, ''],
        'AlarmLastTrigger'   => ['Last trigger', VARIABLETYPE_STRING, ['Text', 'bell'], false, true, ''],
        'AlarmLastTime'      => ['Last alarm', VARIABLETYPE_INTEGER, ['DateTime', 'clock'], false, true, ''],
        'AlarmActionsEnable' => ['Alarm enable', VARIABLETYPE_BOOLEAN, ['Switch', 'siren'], true, true, 'actions/enable'],
        'AlarmMute'          => ['Mute alarm', VARIABLETYPE_INTEGER, ['Mute', 'bell-slash'], true, true, 'actions/mute/state/active'],
        //Einzelne Bits der Summenwerte, der siebte Eintrag ist die Bitmaske
        'AlarmTriggerArea1'                  => ['Trigger Area 1', VARIABLETYPE_BOOLEAN, ['Trigger', 'person-running'], false, true, 'triggered/triggers', 1],
        'AlarmTriggerArea2'                  => ['Trigger Area 2', VARIABLETYPE_BOOLEAN, ['Trigger', 'person-running'], false, true, 'triggered/triggers', 2],
        'AlarmTriggerArea3'                  => ['Trigger Area 3', VARIABLETYPE_BOOLEAN, ['Trigger', 'person-running'], false, true, 'triggered/triggers', 4],
        'AlarmTriggerArea4'                  => ['Trigger Area 4', VARIABLETYPE_BOOLEAN, ['Trigger', 'person-running'], false, true, 'triggered/triggers', 8],
        'AlarmTriggerArea5'                  => ['Trigger Area 5', VARIABLETYPE_BOOLEAN, ['Trigger', 'person-running'], false, false, 'triggered/triggers', 256],
        'AlarmTriggerArea6'                  => ['Trigger Area 6', VARIABLETYPE_BOOLEAN, ['Trigger', 'person-running'], false, false, 'triggered/triggers', 512],
        'AlarmTriggerArea7'                  => ['Trigger Area 7', VARIABLETYPE_BOOLEAN, ['Trigger', 'person-running'], false, false, 'triggered/triggers', 1024],
        'AlarmTriggerArea8'                  => ['Trigger Area 8', VARIABLETYPE_BOOLEAN, ['Trigger', 'person-running'], false, false, 'triggered/triggers', 2048],
        'AlarmTriggerPIR'                    => ['Trigger PIR', VARIABLETYPE_BOOLEAN, ['Trigger', 'sensor'], false, false, 'triggered/triggers', 16],
        'AlarmTriggerInput'                  => ['Trigger Input', VARIABLETYPE_BOOLEAN, ['Trigger', 'plug'], false, false, 'triggered/triggers', 32],
        'AlarmTriggerAudio'                  => ['Trigger Audio', VARIABLETYPE_BOOLEAN, ['Trigger', 'ear-listen'], false, false, 'triggered/triggers', 64],
        'AlarmTriggerManual'                 => ['Trigger Manual', VARIABLETYPE_BOOLEAN, ['Trigger', 'hand-pointer'], false, false, 'triggered/triggers', 128],
        'AlarmObjectPerson'                  => ['Object Person', VARIABLETYPE_BOOLEAN, ['Detected', 'person'], false, false, 'triggered/object', 1],
        'AlarmObjectVehicle'                 => ['Object Vehicle', VARIABLETYPE_BOOLEAN, ['Detected', 'car'], false, false, 'triggered/object', 2],
        'AlarmObjectAnimal'                  => ['Object Animal', VARIABLETYPE_BOOLEAN, ['Detected', 'paw'], false, false, 'triggered/object', 4],
        //'AlarmPushAlarm'                     => ['Push Alarm', VARIABLETYPE_INTEGER, '', true, true, 'pushalarm'],
        'AlarmTriggered'                => ['Triggered', VARIABLETYPE_INTEGER, ['Number', 'list'], false, false, 'triggered'],
        'AlarmTriggeredTriggers'        => ['Triggered Triggers', VARIABLETYPE_INTEGER, ['Triggers', 'list'], false, false, 'triggered/triggers'],
        'AlarmTriggeredObject'          => ['Triggered Object', VARIABLETYPE_BOOLEAN, ['Detected', 'list'], false, false, 'triggered/object'],
        'AlarmActionsStressAlarmEnable' => ['Stress alarm enable', VARIABLETYPE_BOOLEAN, ['Switch', 'siren-on'], true, false, 'actions/stressalarm/enable'],
        //'AlarmActionsEnable'                 => ['Alarm enable', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'actions/enable'],
        'AlarmActionsEMailEnable' => ['E-Mail on alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'envelope'], true, false, 'actions/email/enable'],
        //'AlarmActionsEMailInterval'          => ['Actions E-Mail Interval', VARIABLETYPE_INTEGER, 'INSTAR.AlarmActionsInterval', true, true, 'actions/email/interval'],
        //'AlarmActionsEMailSnapCount'         => ['Actions E-Mail Snap Count', VARIABLETYPE_INTEGER, 'INSTAR.AlarmActionsEMailSnapCount', true, true, 'actions/email/snapcount'],
        'AlarmActionsSDSnapshotEnable' => ['SD card snapshot on alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'house'], true, false, 'actions/sd/snapshot/enable'],
        //'AlarmActionsSDSnapshotCount'        => ['Actions SD Snapshot Count', VARIABLETYPE_INTEGER, 'INSTAR.AlarmActionsSnapshotCount', true, true, 'actions/sd/snapshot/count'],
        //'AlarmActionsSDSnapshotInterval'     => ['Actions SD Snapshot Interval', VARIABLETYPE_INTEGER, 'INSTAR.AlarmActionsInterval', true, true, 'actions/sd/snapshot/interval'],
        'AlarmActionsSDVideoEnable' => ['SD card video on alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'house'], true, false, 'actions/sd/video/enable'],
        //'AlarmActionsSDVideoInterval'        => ['Actions SD Video Interval', VARIABLETYPE_INTEGER, 'INSTAR.AlarmActionsInterval', true, true, 'actions/sd/video/interval'],
        'AlarmActionsFTPSnapshotEnable' => ['FTP snapshot on alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'server'], true, false, 'actions/ftp/snapshot/enable'],
        //'AlarmActionsFTPSnapshotInterval'    => ['Actions FTP Snapshot Interval', VARIABLETYPE_INTEGER, 'INSTAR.AlarmActionsInterval', true, true, 'actions/ftp/snapshot/interval'],
        //'AlarmActionsFTPSnapshotCount'       => ['Actions FTP Snapshot Count', VARIABLETYPE_INTEGER, '', true, true, 'actions/ftp/snapshot/count'],
        'AlarmActionsFTPVideoEnable' => ['FTP video on alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'server'], true, false, 'actions/ftp/video/enable'],
        //'AlarmActionsFTPVideoInterval'       => ['Actions FTP Video Interval', VARIABLETYPE_INTEGER, 'INSTAR.AlarmActionsInterval', true, true, 'actions/ftp/video/interval'],
        'AlarmActionsRecordingResolution'    => ['Alarm video resolution', VARIABLETYPE_STRING, ['Resolution', 'video'], true, false, 'actions/recording/resolution'],
        'AlarmActionsRecordingDuration'      => ['Alarm video duration', VARIABLETYPE_STRING, ['RecordingDuration', 'video'], true, false, 'actions/recording/duration'],
        'AlarmActionsSnapshotResolution'     => ['Alarm snapshot resolution', VARIABLETYPE_STRING, ['Resolution', 'camera'], true, false, 'actions/snapshot/resolution'],
        'AlarmActionsPIREnable'              => ['PIR enable', VARIABLETYPE_BOOLEAN, ['Switch', 'sensor'], true, false, 'actions/pir/enable'],
        'AlarmActionsPIRLink'                => ['PIR and area required', VARIABLETYPE_BOOLEAN, ['Switch', 'sensor'], true, false, 'actions/pir/link'],
        'AlarmActionsPIRNightvision'         => ['Night vision on PIR alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'sensor'], true, false, 'actions/pir/nightvision/enable'],
        'AlarmActionsInputEnable'            => ['Input enable', VARIABLETYPE_BOOLEAN, ['Switch', 'plug'], true, false, 'actions/input/enable'],
        //'AlarmActionsInputMode'              => ['Actions Input Mode', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'actions/input/mode'],
        'AlarmActionsInputLinkIO' => ['Input and area required', VARIABLETYPE_BOOLEAN, ['Switch', 'plug'], true, false, 'actions/input/linkio'],
        'AlarmActionsRealyEnable' => ['Relay on alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'toggle-on'], true, false, 'actions/relay/enable'],
        //'AlarmActionsRealyTime'              => ['Actions Relay Time', VARIABLETYPE_INTEGER, '', true, true, 'actions/relay/time'],
        //'AlarmActionsAlarmsignalCooldown'    => ['Actions Alarmsignal Cooldown', VARIABLETYPE_STRING, 'INSTAR.AlarmActionsAlarmsignalCooldown', true, true, 'actions/alarmsignal/cooldown'],
        'AlarmActionsAutodetectionEnable'    => ['Audio detection enable', VARIABLETYPE_BOOLEAN, ['Switch', 'ear-listen'], true, false, 'actions/audiodetection/enable'],
        'AlarmActionsAutodetectionThreshold' => ['Audio detection threshold', VARIABLETYPE_INTEGER, ['AudioThreshold', 'ear-listen'], true, false, 'actions/audiodetection/threshold'],
        'AlarmActionsCloudEnable'            => ['Cloud recording on alarm', VARIABLETYPE_BOOLEAN, ['Switch', 'cloud'], true, false, 'actions/cloud/enable'],
        'AlarmActionsObjectsEnable'          => ['Objects Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'object-group'], true, false, 'actions/objects/enable'],
        //'AlarmActionsObjectsThreshold'       => ['Actions Objects Threshold', VARIABLETYPE_INTEGER, '~Intensity.100', true, true, 'actions/objects/threshold'],
        'AlarmActionsObjectsLinkPerson'      => ['Objects Link Person', VARIABLETYPE_BOOLEAN, ['Switch', 'person'], true, false, 'actions/objects/link/person'],
        'AlarmActionsObjectsLinkVehicle'     => ['Objects Link Vehicle', VARIABLETYPE_BOOLEAN, ['Switch', 'car'], true, false, 'actions/objects/link/vehicle'],
        'AlarmActionsObjectsLinkAnimal'      => ['Objects Link Animal', VARIABLETYPE_BOOLEAN, ['Switch', 'paw'], true, false, 'actions/objects/link/animal'],
        //	alarm/actions/objects/poll/x
        //  alarm/actions/objects/poll/y
        //  alarm/actions/objects/poll/w
        //  alarm/actions/objects/poll/h
        //  alarm/actions/objects/poll/moving
        'AlarmAreasRedEnable'         => ['Areas Red Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'vector-square'], true, false, 'areas/red/enable'],
        'AlarmAreasRedSensitivity'    => ['Areas Red Sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'gauge'], true, false, 'areas/red/sensitivity'],
        //'AlarmAreasRedXOrigin'        => ['Areas Red X Origin', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasXOrigin', true, true, 'areas/red/xorigin'],
        //'AlarmAreasRedYOrigin'        => ['Areas Red Y Origin', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasYOrigin', true, true, 'areas/red/yorigin'],
        //'AlarmAreasRedHeight'         => ['Areas Red Height', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasHeight', true, true, 'areas/red/height'],
        //'AlarmAreasRedWidth'          => ['Areas Red Width', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasWidth', true, true, 'areas/red/width'],
        'AlarmAreasBlueEnable'        => ['Areas Blue Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'vector-square'], true, false, 'areas/blue/enable'],
        'AlarmAreasBlueSensitivity'   => ['Areas Blue Sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'gauge'], true, false, 'areas/blue/sensitivity'],
        //'AlarmAreasBlueXOrigin'       => ['Areas Blue X Origin', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasXOrigin', true, true, 'areas/blue/xorigin'],
        //'AlarmAreasBlueYOrigin'       => ['Areas Blue Y Origin', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasYOrigin', true, true, 'areas/blue/yorigin'],
        //'AlarmAreasBlueHeight'        => ['Areas Blue Height', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasHeight', true, true, 'areas/blue/height'],
        //'AlarmAreasBlueWidth'         => ['Areas Blue Width', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasWidth', true, true, 'areas/blue/width'],
        'AlarmAreasGreenEnable'       => ['Areas Green Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'vector-square'], true, false, 'areas/green/enable'],
        'AlarmAreasGreenSensitivity'  => ['Areas Green Sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'gauge'], true, false, 'areas/green/sensitivity'],
        //'AlarmAreasGreenXOrigin'      => ['Areas Green X Origin', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasXOrigin', true, true, 'areas/green/xorigin'],
        //'AlarmAreasGreenYOrigin'      => ['Areas Green Y Origin', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasYOrigin', true, true, 'areas/green/yorigin'],
        //'AlarmAreasGreenHeight'       => ['Areas Green Height', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasHeight', true, true, 'areas/green/height'],
        //'AlarmAreasGreenWidth'        => ['Areas Green Width', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasWidth', true, true, 'areas/green/width'],
        'AlarmAreasYellowEnable'       => ['Areas Yellow Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'vector-square'], true, false, 'areas/yellow/enable'],
        'AlarmAreasYellowSensitivity'  => ['Areas Yellow Sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'gauge'], true, false, 'areas/yellow/sensitivity'],
        'AlarmAreasCyanEnable'         => ['Areas Cyan Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'vector-square'], true, false, 'areas/cyan/enable'],
        'AlarmAreasCyanSensitivity'    => ['Areas Cyan Sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'gauge'], true, false, 'areas/cyan/sensitivity'],
        'AlarmAreasMagentaEnable'      => ['Areas Magenta Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'vector-square'], true, false, 'areas/magenta/enable'],
        'AlarmAreasMagentaSensitivity' => ['Areas Magenta Sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'gauge'], true, false, 'areas/magenta/sensitivity'],
        'AlarmAreasBrownEnable'        => ['Areas Brown Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'vector-square'], true, false, 'areas/brown/enable'],
        'AlarmAreasBrownSensitivity'   => ['Areas Brown Sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'gauge'], true, false, 'areas/brown/sensitivity'],
        'AlarmAreasVioletEnable'       => ['Areas Violet Enable', VARIABLETYPE_BOOLEAN, ['Switch', 'vector-square'], true, false, 'areas/violet/enable'],
        'AlarmAreasVioletSensitivity'  => ['Areas Violet Sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'gauge'], true, false, 'areas/violet/sensitivity'],
        //'AlarmAreasYellowXOrigin'     => ['Areas Yellow X Origin', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasXOrigin', true, true, 'areas/yellow/xorigin'],
        //'AlarmAreasYellowYOrigin'     => ['Areas Yellow Y Origin', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasYOrigin', true, true, 'areas/yellow/yorigin'],
        //'AlarmAreasYellowHeight'      => ['Areas Yellow Height', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasHeight', true, true, 'areas/yellow/height'],
        //'AlarmAreasYellowWidth'       => ['Areas Yellow Width', VARIABLETYPE_INTEGER, 'INSTAR.AlarmAreasWidth', true, true, 'areas/yellow/width'],
        'AlarmAreasScheduleEnable' => ['Area schedule enable', VARIABLETYPE_BOOLEAN, ['Switch', 'calendar-days'], true, false, 'areas/schedule/enable'],
        //'AlarmAreasScheduleDay'       => ['Areas Schedule Day', VARIABLETYPE_INTEGER, '', true, true, 'areas/schedule/day'],
        //'AlarmAreasScheduleNIght'     => ['Areas Schedule Night', VARIABLETYPE_INTEGER, '', true, true, 'areas/schedule/night'],
        //TODO Schedule Wochenplan?
        /* alarm/schedule/master/sunday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/master/monday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/master/tuesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/master/wednesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/master/thursday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/master/friday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/master/saturday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/motiondetection/sunday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/motiondetection/monday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/motiondetection/tuesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/motiondetection/wednesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/motiondetection/thursday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/motiondetection/friday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/motiondetection/saturday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/pir/sunday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/pir/monday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/pir/tuesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/pir/wednesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/pir/thursday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/pir/friday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/pir/saturday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/input/sunday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/input/monday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/input/tuesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/input/wednesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/input/thursday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/input/friday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/input/saturday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/audio/sunday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/audio/monday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/audio/tuesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/audio/wednesday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/audio/thursday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/audio/friday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"}
        alarm/schedule/audio/saturday	{"val":"NNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNNN"} - {"val":"PPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPPP"} */
        'AlarmPushEnable'               => ['Push enable', VARIABLETYPE_BOOLEAN, ['Switch', 'mobile'], true, false, 'push/enable'],
        'AlarmPushInterval'             => ['Push Interval', VARIABLETYPE_STRING, ['PushInterval', 'mobile'], true, false, 'push/interval'],
        'AlarmObjectsThresholdPerson'   => ['Threshold Person', VARIABLETYPE_INTEGER, ['Percent', 'person'], true, false, 'actions/objects/persons/threshold'],
        'AlarmObjectsThresholdVehicle'  => ['Threshold Vehicle', VARIABLETYPE_INTEGER, ['Percent', 'car'], true, false, 'actions/objects/vehicles/threshold'],
        'AlarmObjectsThresholdAnimal'   => ['Threshold Animal', VARIABLETYPE_INTEGER, ['Percent', 'paw'], true, false, 'actions/objects/animals/threshold'],
        'AlarmActionsAlarmsignalEnable' => ['Alarm signal enable', VARIABLETYPE_BOOLEAN, ['Switch', 'volume'], true, false, 'actions/alarmsignal/enable'],
        'AlarmActionsAudioSensitivity'  => ['Audio detection sensitivity', VARIABLETYPE_INTEGER, ['Percent', 'ear-listen'], true, false, 'actions/audioalarmsensitivity'],
    ];

    protected static $Presentations = [
        'Alarm'      => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'OPTIONS' => [0 => ['No alarm'], 1 => ['Alarm', 'siren-on', 0xFF0000]]],
        'Trigger'    => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'OPTIONS' => [0 => ['Idle'], 1 => ['Triggered', '', 0xFF0000]]],
        'Detected'   => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'OPTIONS' => [0 => ['Not detected'], 1 => ['Detected', '', 0xFF0000]]],
        'Resolution' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            11 => ['High'],
            12 => ['Medium'],
            13 => ['Low'],
        ]],
        'RecordingDuration' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            15 => ['15 s'],
            30 => ['30 s'],
            45 => ['45 s'],
            60 => ['60 s'],
        ]],
        'PushInterval' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            5  => ['5 s'],
            10 => ['10 s'],
            15 => ['15 s'],
            30 => ['30 s'],
            45 => ['45 s'],
            60 => ['60 s'],
        ]],
        //Die Optionen ergänzt getPresentation()
        'AudioThreshold' => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 1, 'MAX' => 10, 'STEP_SIZE' => 1],
        'Triggers'       => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => []],
        'Mute'           => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0     => ['Not muted'],
            1     => ['Muted'],
            300   => ['5 minutes'],
            900   => ['15 minutes'],
            1800  => ['30 minutes'],
            3600  => ['1 hour'],
            14400 => ['4 hours'],
            43200 => ['12 hours'],
        ]],
    ];

    protected static $Groups = [
        'Alarm'            => '/^Alarm(Active|LastT|ActionsEnable|Mute)/',
        'Triggers'         => '/^Alarm(Trigger|Object(Person|Vehicle|Animal))/',
        'Object detection' => '/Objects/',
        'Areas'            => '/^AlarmAreas/',
        'Sensors'          => '/^AlarmActions(PIR|Input|Autodetection|Audio)/',
        'Actions on alarm' => '//',
    ];

    //Ältere Kameras verwenden andere Topics und teilweise andere Werte
    protected static $Legacy = [
        'AlarmActionsEMailEnable'         => ['topics' => ['actions/email']],
        'AlarmActionsSDSnapshotEnable'    => ['topics' => ['actions/snapshot2sd']],
        'AlarmActionsSDVideoEnable'       => ['topics' => ['actions/video2sd']],
        'AlarmActionsFTPSnapshotEnable'   => ['topics' => ['actions/snapshot2ftp']],
        'AlarmActionsFTPVideoEnable'      => ['topics' => ['actions/video2ftp']],
        'AlarmActionsRecordingDuration'   => ['topics' => ['actions/videolength']],
        'AlarmActionsInputEnable'         => ['topics' => ['actions/alarmin']],
        'AlarmActionsRealyEnable'         => ['topics' => ['actions/alarmout']],
        'AlarmActionsAutodetectionEnable' => ['topics' => ['actions/audioalarm']],
        'AlarmActionsAlarmsignalEnable'   => ['topics' => ['actions/alarmsignal']],
        'AlarmAreasRedEnable'             => ['topics' => ['area1/enable']],
        'AlarmAreasRedSensitivity'        => ['topics' => ['area1/sensitivity']],
        'AlarmAreasBlueEnable'            => ['topics' => ['area2/enable']],
        'AlarmAreasBlueSensitivity'       => ['topics' => ['area2/sensitivity']],
        'AlarmAreasGreenEnable'           => ['topics' => ['area3/enable']],
        'AlarmAreasGreenSensitivity'      => ['topics' => ['area3/sensitivity']],
        'AlarmAreasYellowEnable'          => ['topics' => ['area4/enable']],
        'AlarmAreasYellowSensitivity'     => ['topics' => ['area4/sensitivity']],
    ];

    protected static $SendTopics = [
        'AlarmMute' => 'actions/mute/trigger',
    ];

    protected static $OnDemand = [
        'AlarmMute',
        'AlarmActionsAudioSensitivity',
        'AlarmAreasCyanEnable', 'AlarmAreasCyanSensitivity',
        'AlarmAreasMagentaEnable', 'AlarmAreasMagentaSensitivity',
        'AlarmAreasBrownEnable', 'AlarmAreasBrownSensitivity',
        'AlarmAreasVioletEnable', 'AlarmAreasVioletSensitivity',
        'AlarmObjectsThresholdPerson', 'AlarmObjectsThresholdVehicle', 'AlarmObjectsThresholdAnimal',
        'AlarmActionsPIRNightvision',
    ];

    protected static $ExtraTopics = [
        'actions/mute/trigger',
        'areas/red/name', 'areas/blue/name', 'areas/green/name', 'areas/yellow/name',
        'areas/cyan/name', 'areas/magenta/name', 'areas/brown/name', 'areas/violet/name',
    ];

    public function Create()
    {
        //Never delete this line!
        parent::Create();
        $this->RegisterAttributeString('AreaNames', '{}');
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

    protected function convertValue($Ident, $Value)
    {
        if ($Ident != 'AlarmMute') {
            return $Value;
        }
        //Den Zustand meldet die Kamera bis zu 10 Sekunden verspätet, kurz nach einem Befehl wird er ignoriert
        if (time() - intval($this->GetBuffer('MuteTime')) < 20) {
            return null;
        }
        if (!boolval($Value)) {
            return 0;
        }
        //Die gewählte Dauer bleibt stehen, solange der Alarm stumm ist
        return $this->getMuteValue() == 0 ? 1 : null;
    }

    protected function onStatus($Topic, $Value, $Initial)
    {
        if ($Topic == 'alarm/actions/mute/trigger') {
            //Der gespeicherte Befehl gilt nur, wenn der Alarm noch stumm ist
            if (!$Initial) {
                $this->SetBuffer('MuteTime', strval(time()));
                $this->SetValue('AlarmMute', intval($Value));
            } elseif ($this->getMuteValue() == 1 && intval($Value) > 0) {
                $this->SetValue('AlarmMute', intval($Value));
            }
        }
        if (preg_match('~^alarm/areas/(\w+)/name$~', $Topic, $matches)) {
            $Names = json_decode($this->ReadAttributeString('AreaNames'), true);
            if (!array_key_exists($matches[1], $Names) || $Names[$matches[1]] !== strval($Value)) {
                $Names[$matches[1]] = strval($Value);
                $this->WriteAttributeString('AreaNames', json_encode($Names, JSON_FORCE_OBJECT));
            }
        }
        if ($Topic == 'alarm/triggered/triggers') {
            $Triggers = intval($Value);
            if ($Triggers != 0) {
                $this->SetValue('AlarmLastTrigger', $this->getTriggerText($Triggers, json_decode($this->ReadAttributeString('AreaNames'), true)));
                //Während eines Alarms meldet die Kamera den Auslöser mehrfach
                if (!$Initial && $this->GetBuffer('Active') != '1') {
                    $this->SetValue('AlarmLastTime', time());
                }
            }
            $this->SetBuffer('Active', $Triggers != 0 ? '1' : '0');
            $this->SetValue('AlarmActive', $Triggers != 0);
        }
    }

    protected function getPresentation($Ident)
    {
        $Presentation = parent::getPresentation($Ident);
        if ($Ident == 'AlarmTriggeredTriggers') {
            //Der Wert ist die Summe aller Auslöser, benannt werden einzelne Auslöser, alle Paare und mehrere Bereiche
            $Bits = array_merge(array_keys(self::AREAS), array_keys(self::SENSORS));
            $Values = [0, 15, 780, 3075, 3840];
            foreach ($Bits as $First) {
                foreach ($Bits as $Second) {
                    $Values[] = $First | $Second;
                }
            }
            $Values = array_unique($Values);
            sort($Values);
            $Options = [];
            foreach ($Values as $Value) {
                $Options[] = ['Value' => $Value, 'Caption' => $Value == 0 ? $this->Translate('No alarm') : $this->getTriggerText($Value, []), 'IconActive' => false, 'IconValue' => '', 'Color' => -1];
            }
            $Presentation['OPTIONS'] = json_encode($Options);
        }
        return $Presentation;
    }

    private function getMuteValue()
    {
        return @$this->GetIDForIdent('AlarmMute') ? $this->GetValue('AlarmMute') : 0;
    }
}
