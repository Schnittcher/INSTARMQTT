<?php

declare(strict_types=1);

class Configurator extends IPSModule
{
    private const MQTT_SERVER = '{C6D2AEB3-6E1F-4B2E-8E69-3A1A00246850}';

    private $instarInstances = [
        'Alarm'      => '{9D7A1DF0-E916-8F82-CFE8-10AA6EA1815C}',
        'Features'   => '{382FCB6E-A0E7-7133-14D3-71C750284F29}',
        'Multimedia' => '{A8E45229-0BF9-FDEF-E56A-6A441EE58244}',
        'Netzwerk'   => '{6D738634-5546-92CE-E7CA-5B85965D032F}',
        'SmartHome'  => '{B6E25B27-E300-E817-6332-ECC0F4CFCA4E}',
        'System'     => '{60EC7692-2116-05DC-1D18-3803FC418F55}',
        'Tasks'      => '{335879D8-B273-AE04-7C06-55A1D70F4739}',
        'Camera'     => '{6EA51045-0E79-4541-85D7-0A1CB9DDF0C5}',
        'Kachel'     => '{13CFFC16-CD45-40A0-A1AE-EF9E4E038C6C}',
    ];

    public function Create()
    {
        //Never delete this line!
        parent::Create();
        $this->ConnectParent(self::MQTT_SERVER);
        $this->RegisterAttributeString('Cams', '{}');
    }

    public function ApplyChanges()
    {
        //Never delete this line!
        parent::ApplyChanges();

        $this->SetReceiveDataFilter('instar');
    }

    public function addCam(string $Host, string $Username, string $Password): void
    {
        $Host = trim($Host);
        if ($Host == '') {
            return;
        }

        //Eine bereits vorhandene Kamera wird aktualisiert
        $cams = $this->getSavedCams();
        $cams[$Host] = [
            'Host'     => $Host,
            'Username' => $Username,
            'Password' => $Password,
        ];
        $this->WriteAttributeString('Cams', json_encode(array_values($cams)));
        $this->ReloadForm();
    }

    public function GetConfigurationForm()
    {
        $Form = json_decode(file_get_contents(__DIR__ . '/form.json'), true);

        $Values = [];
        $i = 1;
        foreach ($this->getCams() as $cam) {
            $Values[] = [
                'id'            => $i,
                'IPAddress'     => $cam['Host'],
                'CamName'       => $cam['Name'],
                'Model'         => $cam['ClientID'] !== '' ? $cam['Model'] : $this->Translate('Camera not reachable or MQTT not configured'),
                'InstanceName'  => '',
            ];

            //Ohne MQTT Konfiguration der Kamera können keine funktionierenden Instanzen angelegt werden
            if ($cam['ClientID'] !== '') {
                foreach ($this->instarInstances as $key => $moduleID) {
                    $configuration = [
                        'MQTTTopicPraefix' => $cam['Prefix'],
                        'MQTTKlientID'     => $cam['ClientID'],
                    ];
                    if ($key == 'Camera') {
                        $configuration['Host'] = $cam['Host'];
                        $configuration['Username'] = $cam['Username'];
                        $configuration['Password'] = $cam['Password'];
                        //Das Modell bestimmt das Format der Stream URL
                        $configuration['Model'] = preg_match('/2K|4K|WQHD|UHD/i', $cam['Model']) ? 'from 2k+' : 'from hd';
                    }
                    $instanceID = $this->getInstanceID($moduleID, $cam['Prefix'], $cam['ClientID']);
                    $Values[] = [
                        'parent'       => $i,
                        'IPAddress'    => $key,
                        'InstanceName' => $instanceID > 0 ? IPS_GetName($instanceID) : '',
                        'instanceID'   => $instanceID,
                        'create'       => [
                            'moduleID'      => $moduleID,
                            'name'          => ($cam['Name'] !== '' ? $cam['Name'] : 'INSTAR ' . $cam['ClientID']) . ' ' . $key,
                            'configuration' => $configuration
                        ]
                    ];
                }
            }
            $i++;
        }
        foreach ($Form['actions'] as &$Action) {
            if (($Action['name'] ?? '') == 'Configurator') {
                $Action['values'] = $Values;
            }
        }
        unset($Action);
        return json_encode($Form);
    }

    public function deleteCam(string $selectedItem): void
    {
        $cams = $this->getSavedCams();
        unset($cams[$selectedItem]);
        $this->WriteAttributeString('Cams', json_encode(array_values($cams)));
        $this->ReloadForm();
    }

    //Von Hand eingetragene Kameras, der Host ist der Schlüssel
    private function getSavedCams()
    {
        return array_column(json_decode($this->ReadAttributeString('Cams'), true), null, 'Host');
    }

    //Am MQTT Server erkannte Kameras, ergänzt um die von Hand eingetragenen
    private function getCams()
    {
        $saved = $this->getSavedCams();
        $cams = [];
        foreach ($this->getCamsFromServer() as $cam) {
            if ($cam['Host'] !== '' && array_key_exists($cam['Host'], $saved)) {
                $cam = array_merge($cam, $saved[$cam['Host']]);
                unset($saved[$cam['Host']]);
            }
            $cams[strtolower($cam['Prefix'] . '/' . $cam['ClientID'])] = $cam;
        }

        //Nur Kameras abfragen, die nicht schon über MQTT bekannt sind
        $responses = $this->requestCams($saved);
        foreach ($saved as $host => $cam) {
            $mqtt = $responses[$host]['getmqttattr'];
            $info = $responses[$host]['getserverinfo'];
            $cam['Prefix'] = $mqtt['mq_prefix'] ?? '';
            $cam['ClientID'] = $cam['Prefix'] !== '' ? ($mqtt['mq_clientid'] ?? '') : '';
            $cam['Name'] = $info['name'] ?? '';
            $cam['Model'] = $info['model'] ?? '';
            $key = $cam['ClientID'] !== '' ? strtolower($cam['Prefix'] . '/' . $cam['ClientID']) : $host;
            $cams[$key] = $cam;
        }
        return $cams;
    }

    //Kameras, die ihre Daten an den MQTT Server von Symcon senden
    private function getCamsFromServer()
    {
        $serverID = IPS_GetInstance($this->InstanceID)['ConnectionID'];
        if ($serverID == 0 || !function_exists('MQTT_GetRetainedMessageTopicList') || IPS_GetInstance($serverID)['ModuleInfo']['ModuleID'] != self::MQTT_SERVER || !$this->HasActiveParent()) {
            return [];
        }

        $cams = [];
        foreach (MQTT_GetRetainedMessageTopicList($serverID) as $topic) {
            if (!preg_match('~^(.+)/([^/]+)/status/system/serverinfo/model$~', $topic, $matches)) {
                continue;
            }
            $base = $matches[1] . '/' . $matches[2] . '/status/';
            $model = $this->getRetainedValue($serverID, $topic);
            if ($model === '') {
                continue;
            }
            $cams[] = [
                'Prefix'   => $matches[1],
                'ClientID' => $matches[2],
                'Model'    => $model,
                'Name'     => $this->getRetainedValue($serverID, $base . 'system/serverinfo/name'),
                'Host'     => $this->getRetainedValue($serverID, $base . 'network/config/ipaddr'),
                'Username' => 'admin',
                'Password' => '',
            ];
        }
        return $cams;
    }

    private function getRetainedValue($serverID, $topic)
    {
        $message = @MQTT_GetRetainedMessage($serverID, $topic);
        //Der MQTT Server liefert die Bytes als UTF-8 Zeichen, sonst sind Umlaute falsch
        $payload = is_array($message) ? json_decode(mb_convert_encoding($message['Payload'] ?? '', 'ISO-8859-1', 'UTF-8'), true) : null;
        return is_array($payload) && is_scalar($payload['val'] ?? null) ? strval($payload['val']) : '';
    }

    //Fragt alle Kameras gleichzeitig ab, damit nicht erreichbare Kameras das Formular nicht mehrfach verzögern
    private function requestCams($cams)
    {
        $timeout = 5;
        $commands = ['getserverinfo', 'getmqttattr'];

        $multi = curl_multi_init();
        $handles = [];
        foreach ($cams as $host => $cam) {
            foreach ($commands as $command) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'http://' . $host . '/param.cgi?cmd=' . $command);
                //Zugangsdaten nicht in die URL, sonst scheitern Sonderzeichen
                curl_setopt($ch, CURLOPT_USERNAME, $cam['Username']);
                curl_setopt($ch, CURLOPT_PASSWORD, $cam['Password']);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
                curl_multi_add_handle($multi, $ch);
                $handles[$host][$command] = $ch;
            }
        }
        do {
            $status = curl_multi_exec($multi, $running);
            if ($running) {
                curl_multi_select($multi, 0.5);
            }
        } while ($running && $status == CURLM_OK);

        $responses = [];
        foreach ($handles as $host => $requests) {
            foreach ($requests as $command => $ch) {
                $httpCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
                if ($httpCode != 200) {
                    $this->SendDebug(__FUNCTION__ . ' :: ' . $command, 'HTTP ' . $httpCode . ' ' . curl_error($ch), 0);
                }
                $responses[$host][$command] = $httpCode == 200 ? $this->parseResponse(strval(curl_multi_getcontent($ch))) : [];
                curl_multi_remove_handle($multi, $ch);
            }
        }
        return $responses;
    }

    private function parseResponse($response)
    {
        $values = [];
        foreach (explode(';', $response) as $line) {
            $parts = explode('=', trim($line), 2);
            if (count($parts) == 2) {
                $values[$parts[0]] = str_replace('"', '', $parts[1]);
            }
        }
        return $values;
    }

    private function getInstanceID($GUID, $prefix, $clientID)
    {
        $serverID = IPS_GetInstance($this->InstanceID)['ConnectionID'];
        foreach (IPS_GetInstanceListByModuleID($GUID) as $id) {
            if (strtolower(IPS_GetProperty($id, 'MQTTTopicPraefix')) == strtolower($prefix)
                && strtolower(IPS_GetProperty($id, 'MQTTKlientID')) == strtolower($clientID)
                && IPS_GetInstance($id)['ConnectionID'] == $serverID) {
                return $id;
            }
        }
        return 0;
    }
}
