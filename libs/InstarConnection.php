<?php

declare(strict_types=1);

require_once __DIR__ . '/MQTTRetainedReader.php';

//Verbindung zur Kamera über MQTT Server oder MQTT Client, gemeinsam für alle Instanzen mit Topic Präfix und Client ID
abstract class InstarConnection extends IPSModule
{
    use MQTTRetainedReader;

    //Bereich der Topics, den das Modul auswertet
    public const SUBTOPIC = '';

    protected const MQTT_SERVER = '{C6D2AEB3-6E1F-4B2E-8E69-3A1A00246850}';
    protected const MQTT_CLIENT = '{F7A0DD2E-7684-95C0-64C2-D2A9DC47577B}';
    protected const CLIENT_SOCKET = '{3CFF0FD9-E306-41DB-9B5A-9D06D38576C3}';

    //Bit des Auslösers => Farbe des Bereichs
    protected const AREAS = [1 => 'red', 2 => 'blue', 4 => 'green', 8 => 'yellow', 256 => 'cyan', 512 => 'magenta', 1024 => 'brown', 2048 => 'violet'];
    protected const SENSORS = [16 => 'PIR sensor', 32 => 'Alarm input', 64 => 'Audio', 128 => 'Manual'];

    public function ReceiveData($JSONString)
    {
        $this->SendDebug('ReceiveData :: JSON', $JSONString, 0);

        if (!empty($this->ReadPropertyString('MQTTTopicPraefix')) && (!empty($this->ReadPropertyString('MQTTKlientID')))) {
            $Buffer = json_decode($JSONString, true);
            //Für MQTT Fix in IPS Version 6.3
            if (IPS_GetKernelDate() > 1670886000) {
                $Buffer['Payload'] = mb_convert_encoding($Buffer['Payload'], 'ISO-8859-1', 'UTF-8');
            }

            $this->SendDebug('ReceiveData :: JSON Payload', $Buffer['Payload'], 0);
            if (array_key_exists('Topic', $Buffer)) {
                if (preg_match('~/status/(.*)~', $Buffer['Topic'], $matches)) {
                    $this->processStatus($matches[1], $Buffer['Payload'], false);
                }
            }
        }
    }

    //Verarbeitet einen Status der Kamera, $Topic steht hinter "/status/", $Initial ist beim Einlesen gespeicherter Werte true
    abstract protected function processStatus($Topic, $PayloadString, $Initial);

    protected function sendMQTT($Topic, $Payload)
    {
        $result = true;

        $Buffer['DataID'] = '{043EA491-0325-4ADD-8FC2-A30C8EEB4D3F}';
        $Buffer['PacketType'] = 3;
        $Buffer['QualityOfService'] = 0;
        $Buffer['Retain'] = false;
        $Buffer['Topic'] = $Topic;
        $Buffer['Payload'] = $Payload;
        $BufferJSON = json_encode($Buffer, JSON_UNESCAPED_SLASHES);
        $BufferJSON = json_encode($Buffer);
        $this->SendDebug(__FUNCTION__ . ' :: JSON', $BufferJSON, 0);
        $result = @$this->SendDataToParent($BufferJSON);

        if ($result === false) {
            $last_error = error_get_last();
            echo $last_error['message'];
        }
    }

    protected function isConfigured()
    {
        return $this->ReadPropertyString('MQTTTopicPraefix') != '' && $this->ReadPropertyString('MQTTKlientID') != '';
    }

    //Name, Modell und Zustand der Kamera für das Formular
    protected function getCameraText()
    {
        if (!$this->isConfigured()) {
            return $this->Translate('No camera selected. Create this instance with the INSTAR Configurator or enter prefix and client ID below.');
        }
        $Info = [];
        foreach ($this->getRetainedMessages(['connection', 'system/serverinfo/name', 'system/serverinfo/model']) as $Topic => $Payload) {
            $Value = json_decode($Payload, true);
            $Info[$Topic] = is_scalar($Value['val'] ?? null) ? strval($Value['val']) : '';
        }
        $Names = array_unique(array_filter([$Info['system/serverinfo/name'] ?? '', $Info['system/serverinfo/model'] ?? '']));
        $Name = count($Names) > 0 ? implode(', ', $Names) : $this->ReadPropertyString('MQTTKlientID');
        switch ($Info['connection'] ?? '') {
            case 'online':
                $Status = $this->Translate('online');
                break;
            case '':
                //Ältere Kameras melden ihren Zustand nicht
                $Status = count($Names) > 0 ? '' : $this->Translate('no data received yet');
                break;
            default:
                $Status = $this->Translate('offline');
                break;
        }
        return $this->Translate('Camera') . ': ' . $Name . ($Status != '' ? ' (' . $Status . ')' : '');
    }

    //Gespeicherte Nachrichten der Kamera, $Topics sind die Topics hinter "/status/"
    protected function getRetainedMessages($Topics)
    {
        if (IPS_GetKernelRunlevel() != KR_READY || !$this->isConfigured() || !$this->HasActiveParent()) {
            return [];
        }
        $ServerID = IPS_GetInstance($this->InstanceID)['ConnectionID'];
        if (IPS_GetInstance($ServerID)['ModuleInfo']['ModuleID'] == self::MQTT_CLIENT) {
            return $this->getRetainedMessagesFromBroker($ServerID, $Topics);
        }
        if (!function_exists('MQTT_GetRetainedMessage') || IPS_GetInstance($ServerID)['ModuleInfo']['ModuleID'] != self::MQTT_SERVER) {
            return [];
        }

        $Base = $this->getStatusBase();
        $Messages = [];
        foreach ($Topics as $Topic) {
            $Message = @MQTT_GetRetainedMessage($ServerID, $Base . $Topic);
            if (is_array($Message) && isset($Message['Payload'])) {
                //Der MQTT Server liefert die Bytes als UTF-8 Zeichen, sonst sind Umlaute falsch
                $Messages[$Topic] = mb_convert_encoding($Message['Payload'], 'ISO-8859-1', 'UTF-8');
            }
        }
        return $Messages;
    }

    //Bereiche der Topics, die beim Einlesen gespeicherter Werte vollständig gelesen werden
    protected function getSubtopics()
    {
        return [static::SUBTOPIC];
    }

    protected function getStatusBase()
    {
        return $this->ReadPropertyString('MQTTTopicPraefix') . '/' . $this->ReadPropertyString('MQTTKlientID') . '/status/';
    }

    protected function getTriggerText($Triggers, $Names)
    {
        $Result = [];
        $Number = 1;
        foreach (self::AREAS as $Bit => $Color) {
            if ($Triggers & $Bit) {
                $Result[] = !empty($Names[$Color]) ? $Names[$Color] : $this->Translate('Area') . ' ' . $Number;
            }
            $Number++;
        }
        foreach (self::SENSORS as $Bit => $Name) {
            if ($Triggers & $Bit) {
                $Result[] = $this->Translate($Name);
            }
        }
        return implode(', ', $Result);
    }

    //Der MQTT Client kennt keine gespeicherten Nachrichten, deshalb wird sein Broker direkt gefragt
    private function getRetainedMessagesFromBroker($ClientID, $Topics)
    {
        $SocketID = IPS_GetInstance($ClientID)['ConnectionID'];
        if ($SocketID == 0 || IPS_GetInstance($SocketID)['ModuleInfo']['ModuleID'] != self::CLIENT_SOCKET) {
            return [];
        }
        $Socket = json_decode(IPS_GetConfiguration($SocketID), true);
        $Client = json_decode(IPS_GetConfiguration($ClientID), true);

        $Base = $this->getStatusBase();
        $Filters = [];
        foreach ($Topics as $Topic) {
            //Eigene Bereiche werden auf einmal abonniert, damit die Anfrage klein bleibt
            $Area = explode('/', $Topic)[0];
            $Filters[] = $Base . (in_array($Area, $this->getSubtopics()) ? $Area . '/#' : $Topic);
        }

        $Messages = [];
        foreach ($this->readRetainedMessages([
            'Host'       => $Socket['Host'],
            'Port'       => $Socket['Port'],
            'SSL'        => $Socket['UseSSL'] ?? false,
            'VerifyPeer' => $Socket['VerifyPeer'] ?? true,
            'VerifyHost' => $Socket['VerifyHost'] ?? true,
            'Username'   => $Client['UserName'] ?? '',
            'Password'   => $Client['Password'] ?? '',
        ], array_values(array_unique($Filters))) ?? [] as $Topic => $Payload) {
            $Messages[substr($Topic, strlen($Base))] = $Payload;
        }
        return $Messages;
    }
}
