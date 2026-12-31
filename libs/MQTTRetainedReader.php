<?php

declare(strict_types=1);

/**
 * Liest gespeicherte Nachrichten eines MQTT Brokers über eine eigene, kurze Verbindung.
 *
 * Der MQTT Client von Symcon gibt gespeicherte Nachrichten nur beim Verbinden weiter,
 * eine später angelegte Instanz bekommt sie deshalb nicht mehr.
 */
trait MQTTRetainedReader
{
    /**
     * @param array  $Config Host, Port, SSL, VerifyPeer, VerifyHost, Username, Password
     * @param array  $Topics Topics, auch mit Platzhaltern
     *
     * @return array|null Topic => Payload, null wenn die Abfrage nicht möglich war
     */
    protected function readRetainedMessages(array $Config, array $Topics)
    {
        $Context = stream_context_create(['ssl' => [
            'verify_peer'       => $Config['VerifyPeer'],
            'verify_peer_name'  => $Config['VerifyHost'],
            'allow_self_signed' => !$Config['VerifyPeer'],
        ]]);
        $Address = ($Config['SSL'] ? 'tls://' : 'tcp://') . $Config['Host'] . ':' . $Config['Port'];
        $Socket = @stream_socket_client($Address, $ErrorCode, $ErrorText, 3, STREAM_CLIENT_CONNECT, $Context);
        if ($Socket === false) {
            $this->SendDebug(__FUNCTION__, 'Connection failed: ' . $ErrorText, 0);
            return null;
        }
        stream_set_blocking($Socket, false);

        try {
            return $this->exchangeMQTTPackets($Socket, $Config, $Topics);
        } finally {
            fclose($Socket);
        }
    }

    private function exchangeMQTTPackets($Socket, $Config, $Topics)
    {
        //CONNECT, die eigene Client ID verhindert, dass der Broker den MQTT Client von Symcon trennt
        $Flags = 0x02;
        $Payload = $this->encodeMQTTString('Symcon' . $this->InstanceID . bin2hex(random_bytes(4)));
        if ($Config['Username'] !== '') {
            $Flags |= 0x80;
            $Payload .= $this->encodeMQTTString($Config['Username']);
            if ($Config['Password'] !== '') {
                $Flags |= 0x40;
                $Payload .= $this->encodeMQTTString($Config['Password']);
            }
        }
        fwrite($Socket, $this->encodeMQTTPacket(0x10, $this->encodeMQTTString('MQTT') . chr(4) . chr($Flags) . pack('n', 30) . $Payload));

        $Messages = [];
        $Buffer = '';
        $Subscribed = false;
        $End = microtime(true) + 5;
        $LastData = microtime(true);
        while (microtime(true) < $End) {
            //Die gespeicherten Nachrichten kommen direkt nach dem Abonnieren, danach ist Ruhe
            if ($Subscribed && microtime(true) - $LastData > 0.5) {
                break;
            }
            $Read = [$Socket];
            $Write = null;
            $Except = null;
            if (@stream_select($Read, $Write, $Except, 0, 100000) > 0) {
                $Data = fread($Socket, 65536);
                if ($Data === false || ($Data === '' && feof($Socket))) {
                    break;
                }
                $Buffer .= $Data;
                $LastData = microtime(true);
            }
            while (($Packet = $this->decodeMQTTPacket($Buffer)) !== null) {
                [$Header, $Body] = $Packet;
                switch ($Header >> 4) {
                    case 2: //CONNACK
                        if (strlen($Body) < 2 || ord($Body[1]) != 0) {
                            $this->SendDebug(__FUNCTION__, 'Connection refused by the broker', 0);
                            return null;
                        }
                        $Filter = '';
                        foreach ($Topics as $Topic) {
                            $Filter .= $this->encodeMQTTString($Topic) . chr(0);
                        }
                        fwrite($Socket, $this->encodeMQTTPacket(0x82, pack('n', 1) . $Filter));
                        break;
                    case 9: //SUBACK
                        $Subscribed = true;
                        break;
                    case 3: //PUBLISH, wegen des Abonnements immer mit QoS 0
                        $Length = unpack('n', $Body)[1];
                        $Messages[substr($Body, 2, $Length)] = substr($Body, 2 + $Length);
                        break;
                }
            }
        }
        if (!$Subscribed) {
            $this->SendDebug(__FUNCTION__, 'No answer from the broker', 0);
            return null;
        }
        @fwrite($Socket, $this->encodeMQTTPacket(0xE0, ''));
        $this->SendDebug(__FUNCTION__, count($Messages) . ' messages', 0);
        return $Messages;
    }

    private function encodeMQTTString($Text)
    {
        return pack('n', strlen($Text)) . $Text;
    }

    private function encodeMQTTPacket($Header, $Body)
    {
        $Length = strlen($Body);
        $Encoded = '';
        do {
            $Digit = $Length % 128;
            $Length = intdiv($Length, 128);
            $Encoded .= chr($Length > 0 ? $Digit | 128 : $Digit);
        } while ($Length > 0);
        return chr($Header) . $Encoded . $Body;
    }

    //Entnimmt dem Puffer das nächste vollständige Paket
    private function decodeMQTTPacket(&$Buffer)
    {
        $Length = 0;
        $Position = 1;
        do {
            if (strlen($Buffer) <= $Position || $Position > 4) {
                return null;
            }
            $Digit = ord($Buffer[$Position]);
            $Length += ($Digit & 127) << (7 * ($Position - 1));
            $Position++;
        } while ($Digit & 128);
        if (strlen($Buffer) < $Position + $Length) {
            return null;
        }
        $Packet = [ord($Buffer[0]), substr($Buffer, $Position, $Length)];
        $Buffer = substr($Buffer, $Position + $Length);
        return $Packet;
    }
}
