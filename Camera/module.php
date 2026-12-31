<?php

declare(strict_types=1);
class Camera extends IPSModule
{
    public function Create()
    {
        //Never delete this line!

        parent::Create();
        $this->ConnectParent('{C6D2AEB3-6E1F-4B2E-8E69-3A1A00246850}');

        $this->RegisterPropertyString('MQTTTopicPraefix', '');
        $this->RegisterPropertyString('MQTTKlientID', '');

        $this->RegisterPropertyString('Host', '');
        $this->RegisterPropertyString('Username', 'admin');
        $this->RegisterPropertyString('Password', '');
        $this->RegisterPropertyInteger('Resolution', 12);
        $this->RegisterPropertyString('Model', 'from 2k+');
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

        //Sonderzeichen in den Zugangsdaten müssen in der URL kodiert sein
        $StreamURL = 'rtsp://' . rawurlencode($this->ReadPropertyString('Username')) . ':' . rawurlencode($this->ReadPropertyString('Password')) . '@' . $this->ReadPropertyString('Host');
        if ($this->ReadPropertyString('Model') == 'from 2k+') {
            $StreamURL .= '/livestream';
        }
        $StreamURL .= '/' . $this->ReadPropertyInteger('Resolution');

        IPS_SetMediaFile($this->getStreamMediaID(), $StreamURL, true);
        $this->SetStatus($this->ReadPropertyString('Host') == '' ? 201 : IS_ACTIVE);
    }

    private function getStreamMediaID()
    {
        $MediaID = @IPS_GetObjectIDByIdent('Stream', $this->InstanceID);
        if ($MediaID) {
            return $MediaID;
        }

        //Ältere Versionen haben das Medienobjekt ohne Ident angelegt, dieses wird übernommen
        $MediaID = @IPS_GetMediaIDByName('Stream', $this->InstanceID);
        if (!$MediaID) {
            foreach (IPS_GetChildrenIDs($this->InstanceID) as $ChildID) {
                if (IPS_MediaExists($ChildID) && IPS_GetMedia($ChildID)['MediaType'] == MEDIATYPE_STREAM) {
                    $MediaID = $ChildID;
                    break;
                }
            }
        }

        if (!$MediaID) {
            $MediaID = IPS_CreateMedia(MEDIATYPE_STREAM);
            IPS_SetParent($MediaID, $this->InstanceID);
            IPS_SetName($MediaID, $this->Translate('Stream'));
        }
        IPS_SetIdent($MediaID, 'Stream');
        return $MediaID;
    }
}
