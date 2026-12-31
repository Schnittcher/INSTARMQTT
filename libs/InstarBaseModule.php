<?php

declare(strict_types=1);

require_once __DIR__ . '/InstarConnection.php';

class InstarBaseModule extends InstarConnection
{
    private const PRESENTATIONS_WITH_ICON = [VARIABLE_PRESENTATION_SLIDER, VARIABLE_PRESENTATION_ENUMERATION, VARIABLE_PRESENTATION_VALUE_PRESENTATION];

    //Darstellungen, die alle Module verwenden. OPTIONS: Wert => [Text, Symbol, Farbe]
    private const PRESENTATIONS = [
        'Switch'     => ['PRESENTATION' => VARIABLE_PRESENTATION_SWITCH],
        'Status'     => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'OPTIONS' => [0 => ['Off'], 1 => ['On']]],
        'Percent'    => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 0, 'MAX' => 100, 'STEP_SIZE' => 1, 'SUFFIX' => ' %'],
        'Percent255' => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 0, 'MAX' => 255, 'STEP_SIZE' => 1, 'PERCENTAGE' => true, 'SUFFIX' => ' %'],
        'Volume'     => ['PRESENTATION' => VARIABLE_PRESENTATION_SLIDER, 'MIN' => 0, 'MAX' => 100, 'STEP_SIZE' => 1, 'SUFFIX' => ' %', 'USAGE_TYPE' => 3],
        'Text'       => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION],
        'Number'     => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'THOUSANDS_SEPARATOR' => ''],
        'Input'      => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_INPUT],
        'Color'      => ['PRESENTATION' => VARIABLE_PRESENTATION_COLOR, 'ENCODING' => 0],
        'DateTime'   => ['PRESENTATION' => VARIABLE_PRESENTATION_DATE_TIME, 'DATE' => 1, 'TIME' => 2],
        'Time'       => ['PRESENTATION' => VARIABLE_PRESENTATION_DATE_TIME, 'DATE' => 0, 'TIME' => 1],
    ];

    //Variablen des Moduls: Ident => [Name, Typ, [Darstellung, Symbol], bedienbar, aktiv, Topic, Bitmaske (optional)]
    public static $Variables = [];

    //Weitere Darstellungen des Moduls, Aufbau wie PRESENTATIONS
    protected static $Presentations = [];

    //Gruppen der Variablenliste im Formular: Titel => Muster für den Ident, der erste Treffer zählt
    protected static $Groups = [];

    //Neuere Kameras (MQTT v5) verwenden für einzelne Variablen andere Topics: Ident => Topic
    protected static $TopicsV5 = [];

    //Variablen, die es bei neueren Kameras (MQTT v5) nicht mehr gibt
    protected static $LegacyOnly = [];

    //Ältere Kameras (Full HD), soweit sie abweichen: Ident => [
    //  'topics'       => Topics, das erste liefert den Status, Befehle gehen an alle. Ohne Angabe ist nur die Darstellung anders
    //  'values'       => Wert der Kamera => Wert der Variable
    //  'presentation' => Darstellung
    //  'with'         => Variable, an der die Kamera erkannt wird, bei reinen Befehlen
    //]
    protected static $Legacy = [];

    //Variablen, bei denen Befehl und Status verschiedene Topics haben: Ident => Topic des Befehls
    protected static $SendTopics = [];

    //Variablen, die erst angelegt werden, wenn die Kamera sie meldet
    protected static $OnDemand = [];

    //Variablen ohne eigenen Status, sie werden nur mit der angegebenen Variable unterstützt: Ident => Ident
    protected static $SupportedBy = [];

    //Weitere Topics, die das Modul auswertet, ohne dass es eine Variable dazu gibt
    protected static $ExtraTopics = [];

    public function Create()
    {
        parent::Create();
        $this->ConnectParent(self::MQTT_SERVER);

        $this->RegisterPropertyString('MQTTTopicPraefix', '');
        $this->RegisterPropertyString('MQTTKlientID', '');
        $this->RegisterPropertyString('Variables', json_encode($this->getDefaultRows()));

        //Ident => true/false, je nachdem ob die Kamera die Variable unterstützt
        $this->RegisterAttributeString('Support', '{}');
        $this->RegisterAttributeBoolean('IsV5', false);
        //Idents, die die Kamera mit on/off statt mit 1/0 meldet
        $this->RegisterAttributeString('OnOff', '[]');
        //Idents, die die Kamera so meldet wie in $Legacy beschrieben
        $this->RegisterAttributeString('LegacyIdents', '[]');

        $this->RegisterMessage($this->InstanceID, FM_CONNECT);
    }

    public function ApplyChanges()
    {
        parent::ApplyChanges();
        $this->ConnectParent(self::MQTT_SERVER);

        $this->updateFromServer();

        $Prefix = $this->ReadPropertyString('MQTTTopicPraefix');
        $ClientID = $this->ReadPropertyString('MQTTKlientID');
        $this->SetStatus($this->isConfigured() ? IS_ACTIVE : 201);

        //Setze Filter für ReceiveData
        $this->SetReceiveDataFilter('.*' . $Prefix . '/' . $ClientID . '/status/' . $this->getFilterTopic() . '.*');
    }

    public function MessageSink($TimeStamp, $SenderID, $Message, $Data)
    {
        if ($Message == FM_CONNECT) {
            $this->updateFromServer();
        }
    }

    public function GetConfigurationForm()
    {
        $Form = json_decode(file_get_contents(__DIR__ . '/../' . static::class . '/form.json'), true);
        foreach ($Form['elements'] as &$Element) {
            switch ($Element['name'] ?? '') {
                case 'Camera':
                    $Element['caption'] = $this->getCameraText();
                    break;
                case 'Connection':
                    $Element['expanded'] = !$this->isConfigured();
                    break;
                case 'Variables':
                    //Nach einem Update fehlen neue Variablen in der gespeicherten Liste, sie werden hier ergänzt
                    $Element['loadValuesFromConfiguration'] = false;
                    $Element['values'] = $this->getTreeValues($this->getVariableRows());
                    break;
            }
        }
        unset($Element);
        return json_encode($Form);
    }

    public function resetVariables()
    {
        IPS_SetProperty($this->InstanceID, 'Variables', json_encode($this->getDefaultRows()));
        IPS_ApplyChanges($this->InstanceID);
        return;
    }

    public function RequestAction($Ident, $Value)
    {
        //Schaltflächen des Formulars
        switch ($Ident) {
            case 'FormReadValues':
                $Count = $this->updateFromServer();
                $this->UpdateFormField('Camera', 'caption', $this->getCameraText());
                echo $Count > 0 ? sprintf($this->Translate('%d values read.'), $Count) : $this->Translate('No values found. The camera has not sent any data yet or is not connected.');
                return;
            case 'FormDefaults':
                $this->UpdateFormField('Variables', 'values', json_encode($this->getTreeValues($this->getDefaultRows())));
                return;
        }

        $Payload = ['val' => ''];

        switch (static::$Variables[$Ident][1]) {
            case VARIABLETYPE_BOOLEAN:
                $Payload['val'] = strval(intval($Value));
                if (in_array($Ident, json_decode($this->ReadAttributeString('OnOff'), true))) {
                    $Payload['val'] = $Value ? 'on' : 'off';
                }
                break;
            case VARIABLETYPE_INTEGER:
                if (static::$Variables[$Ident][2][0] == 'Color') {
                    //Die Kamera erwartet immer sechs Stellen, z.B. 0077cc
                    $Payload['val'] = str_pad(dechex($Value), 6, '0', STR_PAD_LEFT);
                    break;
                }
                if (static::$Variables[$Ident][2][0] == 'Time') {
                    //Die Kamera erwartet die Sekunden seit Mitternacht (Ortszeit)
                    $Value = intval(date('G', $Value)) * 3600 + intval(date('i', $Value)) * 60 + intval(date('s', $Value));
                }
                $Payload['val'] = strval($Value);
                break;
            default:
                //Ein Pluszeichen entfernt die Kamera, wenn es nicht kodiert ist
                $Payload['val'] = str_replace('+', '%2B', strval($Value));
                break;
        }

        $Base = $this->ReadPropertyString('MQTTTopicPraefix') . '/' . $this->ReadPropertyString('MQTTKlientID') . '/';
        foreach ($this->getCommands($Ident, $Payload['val']) as $Topic => $Command) {
            $this->SendMQTT($Base . $this->getFullTopic($Topic), json_encode(['val' => $Command]));
        }
    }

    //Befehle zum Schalten einer Variable: Topic => Wert
    protected function getCommands($Ident, $Value)
    {
        if ($this->isLegacy($Ident) && isset(static::$Legacy[$Ident]['topics'])) {
            $Values = static::$Legacy[$Ident]['values'] ?? [];
            if (count($Values) > 0) {
                $Value = array_search($Value, $Values);
                if ($Value === false) {
                    return [];
                }
            }
            return array_fill_keys(static::$Legacy[$Ident]['topics'], strval($Value));
        }
        if (array_key_exists($Ident, static::$SendTopics)) {
            return [static::$SendTopics[$Ident] => $Value];
        }
        if (array_key_exists($Ident, static::$TopicsV5) && $this->isV5()) {
            return [static::$TopicsV5[$Ident] => $Value];
        }
        return [static::$Variables[$Ident][5] => $Value];
    }

    protected function isV5()
    {
        return $this->ReadAttributeBoolean('IsV5');
    }

    //Ist es eine ältere Kamera (Full HD)?
    protected function isLegacyCamera()
    {
        return json_decode($this->ReadAttributeString('LegacyIdents'), true) != [];
    }

    //Verwendet die Kamera für diese Variable die Beschreibung in $Legacy?
    protected function isLegacy($Ident)
    {
        if (!array_key_exists($Ident, static::$Legacy)) {
            return false;
        }
        if (!isset(static::$Legacy[$Ident]['topics'])) {
            return $this->isLegacyCamera();
        }
        return in_array(static::$Legacy[$Ident]['with'] ?? $Ident, json_decode($this->ReadAttributeString('LegacyIdents'), true));
    }

    //Hat die Kamera diese Variable schon gemeldet?
    protected function isReported($Ident)
    {
        return (json_decode($this->ReadAttributeString('Support'), true)[$Ident] ?? false) === true;
    }

    //Name der Darstellung, sie kann vom Kameratyp abhängen
    protected function getPresentationKey($Ident)
    {
        return $this->isLegacy($Ident) && isset(static::$Legacy[$Ident]['presentation']) ? static::$Legacy[$Ident]['presentation'] : static::$Variables[$Ident][2][0];
    }

    protected function getFilterTopic()
    {
        return static::SUBTOPIC;
    }

    //Wird für jeden gültigen Status aufgerufen, $Initial ist beim Einlesen gespeicherter Werte true
    protected function onStatus($Topic, $Value, $Initial)
    {
    }

    //Kann den Wert der Kamera anpassen, bei null bleibt die Variable unverändert
    protected function convertValue($Ident, $Value)
    {
        return $Value;
    }

    //Darstellung einer Variable, Texte werden übersetzt
    protected function getPresentation($Ident)
    {
        $Key = $this->getPresentationKey($Ident);
        $Icon = static::$Variables[$Ident][2][1];
        $Presentation = static::$Presentations[$Key] ?? self::PRESENTATIONS[$Key];
        //Nicht jede Darstellung hat ein Symbol, bei den übrigen bekommt es das Objekt
        if ($Presentation['PRESENTATION'] == VARIABLE_PRESENTATION_SWITCH) {
            $Presentation['ICON_TRUE'] = $Icon;
        } elseif (in_array($Presentation['PRESENTATION'], self::PRESENTATIONS_WITH_ICON)) {
            $Presentation['ICON'] = $Icon;
        }
        if (!isset($Presentation['OPTIONS'])) {
            return $Presentation;
        }

        $Enumeration = $Presentation['PRESENTATION'] == VARIABLE_PRESENTATION_ENUMERATION;
        $Options = [];
        foreach ($Presentation['OPTIONS'] as $Value => $Option) {
            $OptionIcon = $Option[1] ?? '';
            $Color = $Option[2] ?? -1;
            $Entry = [
                'Value'      => $this->castValue($Ident, $Value),
                'Caption'    => $this->Translate($Option[0]),
                'IconActive' => $OptionIcon != '',
                'IconValue'  => $OptionIcon,
            ];
            $Entry += $Enumeration ? ['Color' => $Color] : ['ColorActive' => $Color != -1, 'ColorValue' => $Color];
            $Options[] = $Entry;
        }
        if ($Enumeration) {
            //Bis vier Einträge in einer Reihe, sonst als Gitter
            $Presentation['LAYOUT'] = count($Options) > 4 ? 2 : 1;
            $Presentation['DISPLAY'] = 0;
        }
        $Presentation['OPTIONS'] = json_encode($Options);
        return $Presentation;
    }

    protected function SetValue($Ident, $Value)
    {
        if (@$this->GetIDForIdent($Ident)) {
            $this->SendDebug('SetValue :: ' . $Ident, $Value, 0);
            parent::SetValue($Ident, $Value);
        }
    }

    //Ein Topic kann mehrere Variablen versorgen, z.B. die einzelnen Bits von triggered/triggers
    protected function getIdentsForTopic($topic)
    {
        $Idents = [];
        foreach (static::$Variables as $Ident => $Variable) {
            if (in_array($topic, $this->getStatusTopics($Ident))) {
                $Idents[] = $Ident;
            }
        }
        if (count($Idents) == 0) {
            $this->SendDebug(__FUNCTION__ . ' :: Missing Endpoint', $topic, 0);
        }
        return $Idents;
    }

    protected function processStatus($Topic, $PayloadString, $Initial)
    {
        $Idents = $this->getIdentsForTopic($Topic);

        if (!$this->ReadAttributeBoolean('IsV5')) {
            foreach (static::$TopicsV5 as $TopicV5) {
                if ($Topic == static::SUBTOPIC . '/' . $TopicV5) {
                    $this->WriteAttributeBoolean('IsV5', true);
                    if (!$Initial) {
                        //Die Auswahl mancher Variablen hängt vom Kameratyp ab
                        foreach ($this->getVariableRows() as $Variable) {
                            $this->maintainRow($Variable);
                        }
                    }
                    break;
                }
            }
        }

        $Payload = json_decode($PayloadString, true);
        //Ein leeres Objekt bedeutet, dass die Kamera diese Funktion nicht hat
        if ($Payload === [] && trim($PayloadString) == '{}') {
            $this->setSupport($Idents, false);
            return;
        }
        if (!is_array($Payload) || !array_key_exists('val', $Payload) || !is_scalar($Payload['val'])) {
            $this->SendDebug(__FUNCTION__ . ' :: Invalid Payload', $PayloadString, 0);
            return;
        }

        $this->setSupport($Idents, true);
        $this->setOnOff($Idents, $Payload['val']);
        if ($this->setLegacy($Idents, $Topic, $Payload['val']) && !$Initial) {
            //Die Auswahl mancher Variablen hängt vom Kameratyp ab
            foreach ($this->getVariableRows() as $Variable) {
                $this->maintainRow($Variable);
            }
        }
        if (!$Initial) {
            $this->createMissingVariables($Idents);
        }
        foreach ($Idents as $Ident) {
            $Value = $Payload['val'];
            if ($this->isLegacy($Ident)) {
                $Value = static::$Legacy[$Ident]['values'][strval($Value)] ?? $Value;
            }
            $Value = $this->convertValue($Ident, $Value);
            if ($Value !== null) {
                $this->updateVariable($Ident, $Value);
            }
        }
        $this->onStatus($Topic, $Payload['val'], $Initial);
    }

    //Topics hinter "/status/", ein führender Schrägstrich kennzeichnet Topics außerhalb des eigenen Bereichs
    private function getStatusTopics($Ident)
    {
        $Topics = [static::$Variables[$Ident][5]];
        if (array_key_exists($Ident, static::$TopicsV5)) {
            $Topics[] = static::$TopicsV5[$Ident];
        }
        if (isset(static::$Legacy[$Ident]['topics'])) {
            $Topics[] = static::$Legacy[$Ident]['topics'][0];
        }
        return array_map([$this, 'getFullTopic'], array_values(array_unique(array_filter($Topics))));
    }

    private function getFullTopic($Topic)
    {
        return $Topic[0] == '/' ? substr($Topic, 1) : static::SUBTOPIC . '/' . $Topic;
    }

    //Die Schlüssel der Optionen sind in PHP immer Zahl oder Text, die Darstellung braucht den Typ der Variable
    private function castValue($Ident, $Value)
    {
        switch (static::$Variables[$Ident][1]) {
            case VARIABLETYPE_BOOLEAN:
                return boolval($Value);
            case VARIABLETYPE_STRING:
                return strval($Value);
            default:
                return $Value;
        }
    }

    //Ältere Kameras erwarten bei manchen Schaltern on/off, gesendet wird das Format, das sie selbst melden
    private function setOnOff($Idents, $Value)
    {
        $OnOff = json_decode($this->ReadAttributeString('OnOff'), true);
        $New = in_array($Value, ['on', 'off'], true) ? array_values(array_unique(array_merge($OnOff, $Idents))) : array_values(array_diff($OnOff, $Idents));
        if ($New != $OnOff) {
            $this->WriteAttributeString('OnOff', json_encode($New));
        }
    }

    //Merkt sich, welche Variablen die Kamera wie eine ältere Kamera meldet, liefert true bei einer Änderung
    private function setLegacy($Idents, $Topic, $Value)
    {
        $Known = json_decode($this->ReadAttributeString('LegacyIdents'), true);
        $New = $Known;
        foreach ($Idents as $Ident) {
            $Topics = static::$Legacy[$Ident]['topics'] ?? [];
            if (count($Topics) == 0) {
                continue;
            }
            $Legacy = $this->getFullTopic($Topics[0]) == $Topic;
            if ($Topics[0] == static::$Variables[$Ident][5]) {
                //Gleiches Topic wie bei neueren Kameras, nur die Werte unterscheiden sich
                $Legacy = !is_numeric($Value) && array_key_exists($Value, static::$Legacy[$Ident]['values'] ?? []);
            }
            $New = $Legacy ? array_unique(array_merge($New, [$Ident])) : array_diff($New, [$Ident]);
        }
        $New = array_values($New);
        if ($New == $Known) {
            return false;
        }
        $this->WriteAttributeString('LegacyIdents', json_encode($New));
        return true;
    }

    private function setSupport($Idents, $Supported)
    {
        $Support = json_decode($this->ReadAttributeString('Support'), true);
        $Changed = false;
        foreach ($Idents as $Ident) {
            if (!array_key_exists($Ident, $Support) || $Support[$Ident] !== $Supported) {
                $Support[$Ident] = $Supported;
                $Changed = true;
            }
        }
        if ($Changed) {
            $this->WriteAttributeString('Support', json_encode($Support, JSON_FORCE_OBJECT));
        }
    }

    private function isSupported($Ident)
    {
        if (in_array($Ident, static::$LegacyOnly) && $this->ReadAttributeBoolean('IsV5')) {
            return false;
        }
        $Support = json_decode($this->ReadAttributeString('Support'), true);
        if (array_key_exists($Ident, $Support)) {
            return $Support[$Ident];
        }
        $LegacyCamera = $this->isLegacyCamera();
        if (isset(static::$Legacy[$Ident]['with'])) {
            if ($this->isLegacy($Ident)) {
                return true;
            }
        } elseif ($LegacyCamera && array_key_exists($Ident, static::$SendTopics)) {
            //Diesen Befehl kennen ältere Kameras nicht
            return false;
        }
        if (array_key_exists($Ident, static::$SupportedBy)) {
            return $this->isSupported(static::$SupportedBy[$Ident]);
        }
        //Bei älteren Kameras ist der Umfang klein, dort zählt nur, was sie wirklich meldet
        return !in_array($Ident, static::$OnDemand) && (!$LegacyCamera || static::$Variables[$Ident][5] == '');
    }

    //Legt die Variablen an und übernimmt die Werte, die der MQTT Server oder Broker von der Kamera gespeichert hat
    private function updateFromServer()
    {
        $Topics = [];
        foreach (array_keys(static::$Variables) as $Ident) {
            $Topics = array_merge($Topics, $this->getStatusTopics($Ident));
        }
        foreach (static::$ExtraTopics as $Topic) {
            $Topics[] = static::SUBTOPIC . '/' . $Topic;
        }
        $Messages = $this->getRetainedMessages(array_unique($Topics));

        //Zuerst nur ermitteln, was die Kamera unterstützt, damit keine überflüssigen Variablen entstehen
        foreach ($Messages as $Topic => $Payload) {
            $this->processStatus($Topic, $Payload, true);
        }
        foreach ($this->getVariableRows() as $Variable) {
            $this->maintainRow($Variable);
        }
        foreach ($Messages as $Topic => $Payload) {
            $this->processStatus($Topic, $Payload, true);
        }
        return count($Messages);
    }

    private function createMissingVariables($Idents)
    {
        $Missing = [];
        foreach ($Idents as $Ident) {
            if (!@$this->GetIDForIdent($Ident)) {
                $Missing[] = $Ident;
            }
        }
        if (count($Missing) == 0) {
            return;
        }
        foreach ($this->getVariableRows() as $Variable) {
            if (in_array($Variable['Ident'], $Missing) && $Variable['Keep']) {
                $this->maintainRow($Variable);
            }
        }
    }

    private function maintainRow($Variable)
    {
        //Ohne Konfiguration ist noch nicht bekannt, was die Kamera unterstützt
        //Nicht unterstützte Variablen werden nicht angelegt, vorhandene bleiben erhalten
        $Create = $this->isConfigured() && $this->isSupported($Variable['Ident']);
        $Exists = @$this->GetIDForIdent($Variable['Ident']) > 0;
        if ($Variable['Keep'] && !$Create && !$Exists) {
            return;
        }
        $Presentation = $this->getPresentation($Variable['Ident']);
        $this->MaintainVariable($Variable['Ident'], $Variable['Name'], $Variable['VarType'], $Presentation, $Variable['Pos'], $Variable['Keep']);
        //Nur beim Anlegen, danach gehört das Symbol dem Benutzer
        if ($Variable['Keep'] && !$Exists && !isset($Presentation['ICON']) && !isset($Presentation['ICON_TRUE'])) {
            IPS_SetIcon($this->GetIDForIdent($Variable['Ident']), static::$Variables[$Variable['Ident']][2][1]);
        }
        if ($Variable['Keep']) {
            //Welche Variablen bedienbar sind, legt allein das Modul fest
            $this->MaintainAction($Variable['Ident'], static::$Variables[$Variable['Ident']][3]);
        }
    }

    private function getDefaultRow($Ident, $Pos)
    {
        $Variable = static::$Variables[$Ident];
        return [
            'Ident'        => $Ident,
            'Name'         => $this->Translate($Variable[0]),
            'VarType'      => $Variable[1],
            'Pos'          => $Pos,
            'Keep'         => $Variable[4]
        ];
    }

    private function getDefaultRows()
    {
        $Rows = [];
        foreach (array_keys(static::$Variables) as $Pos => $Ident) {
            $Rows[] = $this->getDefaultRow($Ident, $Pos);
        }
        return $Rows;
    }

    //Gespeicherte Variablenliste, ergänzt um Variablen, die erst mit einem Update dazugekommen sind
    private function getVariableRows()
    {
        $Rows = [];
        $Pos = -1;
        foreach (json_decode($this->ReadPropertyString('Variables'), true) as $Row) {
            //Überschriften der Gruppen stehen mit in der Liste
            $Ident = $Row['Ident'] ?? '';
            if (!array_key_exists($Ident, static::$Variables)) {
                continue;
            }
            //Name und Typ kommen immer aus dem Modul, sonst passen Werte und Variable nach einem Update nicht zusammen
            $Default = $this->getDefaultRow($Ident, $Row['Pos']);
            $Default['Keep'] = $Row['Keep'];
            $Rows[$Ident] = $Default;
            $Pos = max($Pos, $Row['Pos']);
        }
        foreach (array_keys(static::$Variables) as $Ident) {
            if (!array_key_exists($Ident, $Rows)) {
                $Rows[$Ident] = $this->getDefaultRow($Ident, ++$Pos);
            }
        }
        return array_values($Rows);
    }

    //Zeilen für den Baum im Formular, je Gruppe gibt es einen Knoten
    private function getTreeValues($Rows)
    {
        $Groups = [];
        foreach ($Rows as $Row) {
            foreach (static::$Groups as $Title => $Pattern) {
                if (preg_match($Pattern, $Row['Ident'])) {
                    $Groups[$Title][] = $Row;
                    break;
                }
            }
        }

        $Values = [];
        $ID = 0;
        foreach (array_keys(static::$Groups) as $Title) {
            if (!isset($Groups[$Title])) {
                continue;
            }
            $Parent = ++$ID;
            $Supported = array_filter($Groups[$Title], fn ($Row) => $this->isSupported($Row['Ident']));
            $Active = array_filter($Supported, fn ($Row) => $Row['Keep']);
            $Values[] = [
                'id'       => $Parent,
                'Ident'    => '',
                'Name'     => $this->Translate($Title),
                'VarType'  => 0,
                'Pos'      => 0,
                'Keep'     => false,
                'Info'     => count($Supported) > 0 ? sprintf($this->Translate('%d of %d active'), count($Active), count($Supported)) : $this->Translate('Not reported by the camera'),
                'editable' => false,
                'expanded' => $Parent == 1,
            ];
            foreach ($Groups[$Title] as $Row) {
                $Row['id'] = ++$ID;
                $Row['parent'] = $Parent;
                $Row['Info'] = $this->isSupported($Row['Ident']) ? '' : $this->Translate('Not reported by the camera');
                $Values[] = $Row;
            }
        }
        return $Values;
    }

    private function updateVariable($Ident, $Value)
    {
        $Variable = static::$Variables[$Ident];
        switch ($Variable[1]) {
            case VARIABLETYPE_BOOLEAN:
                //Optionaler siebter Eintrag: Bitmaske innerhalb des Wertes
                if (isset($Variable[6])) {
                    $this->SetValue($Ident, (intval($Value) & $Variable[6]) != 0);
                    break;
                }
                $this->SetValue($Ident, boolval($Value) && !in_array($Value, ['offline', 'false', 'off'], true));
                break;
            case VARIABLETYPE_INTEGER:
                switch ($Variable[2][0]) {
                    case 'Color':
                        $this->SetValue($Ident, hexdec(strval($Value)));
                        break;
                    case 'Time':
                        //Die Kamera liefert die Sekunden seit Mitternacht (Ortszeit)
                        $this->SetValue($Ident, mktime(0, 0, intval($Value), 1, 1, 1970));
                        break;
                    default:
                        $this->SetValue($Ident, intval($Value));
                        break;
                }
                break;
            case VARIABLETYPE_FLOAT:
                //Speicherplatz liefert die Kamera in Byte
                $this->SetValue($Ident, $Variable[2][0] == 'Gigabyte' ? floatval($Value) / 1000000000 : floatval($Value));
                break;
            case VARIABLETYPE_STRING:
                $this->SetValue($Ident, strval($Value));
                break;
            default:
                $this->SendDebug(__FUNCTION__ . ' :: Switch/Case Default', $Variable[1], 0);
                break;
        }
    }
}
