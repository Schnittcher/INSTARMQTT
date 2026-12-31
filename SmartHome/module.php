<?php

declare(strict_types=1);
require_once __DIR__ . '/../libs/InstarBaseModule.php';

class SmartHome extends InstarBaseModule
{
    public const SUBTOPIC = 'smarthome';

    public static $Variables = [
        'AlarmserverEnable'   => ['Alarm server', VARIABLETYPE_BOOLEAN, ['Switch', 'server'], true, true, 'alarmserver/enable'],
        'AlarmserverInterval' => ['Alarm server interval', VARIABLETYPE_INTEGER, ['AlarmserverInterval', 'timer'], true, false, 'alarmserver/interval'],
        'AlexaEnable'         => ['Amazon Alexa', VARIABLETYPE_BOOLEAN, ['Switch', 'house'], true, true, 'alexa/enable'],
        'HomeKitEnable'       => ['Apple HomeKit', VARIABLETYPE_BOOLEAN, ['Switch', 'house'], true, true, 'homekit/enable'],
        'HomeKitLog'          => ['Apple HomeKit log', VARIABLETYPE_BOOLEAN, ['Switch', 'list'], true, false, 'homekit/log'],
        'HomeKitLogSD'        => ['Apple HomeKit log on SD card', VARIABLETYPE_BOOLEAN, ['Switch', 'list'], true, false, 'homekit/log/sd'],
        'IFTTTEnable'         => ['IFTTT', VARIABLETYPE_BOOLEAN, ['Switch', 'house'], true, true, 'ifttt/enable'],
        'MQTTMode'            => ['MQTT broker', VARIABLETYPE_INTEGER, ['MQTTMode', 'list'], false, false, 'mqtt/mode'],
        'MQTTTLS'             => ['MQTT encryption', VARIABLETYPE_BOOLEAN, ['Status', 'list'], false, false, 'mqtt/tls'],
        'MQTTQoS'             => ['MQTT quality of service', VARIABLETYPE_INTEGER, ['Number', 'list'], false, false, 'mqtt/qos'],
    ];

    protected static $Presentations = [
        'AlarmserverInterval' => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 0, 'MAX' => 600, 'STEP_SIZE' => 1, 'SUFFIX' => ' s'],
        'MQTTMode'            => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0 => ['Internal'],
            1 => ['External'],
        ]],
    ];

    protected static $Groups = [
        'Alarm server'                  => '/^Alarmserver/',
        'Voice assistants and services' => '/^(Alexa|HomeKit|IFTTT)/',
        'MQTT'                          => '/^MQTT/',
    ];

    protected static $OnDemand = [
        'AlexaEnable',
        'HomeKitEnable',
        'HomeKitLog',
        'HomeKitLogSD',
        'IFTTTEnable',
        'MQTTMode',
        'MQTTTLS',
        'MQTTQoS',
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
}
