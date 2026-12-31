<?php

declare(strict_types=1);
require_once __DIR__ . '/../libs/InstarBaseModule.php';

class Network extends InstarBaseModule
{
    public const SUBTOPIC = 'network';

    public static $Variables = [
        'ConfigDHCP'                                           => ['DHCP', VARIABLETYPE_BOOLEAN, ['Status', 'network-wired'], false, true, 'config/dhcp'],
        'ConfigIPAddr'                                         => ['IP address', VARIABLETYPE_STRING, ['Text', 'network-wired'], false, true, 'config/ipaddr'],
        'ConfigNetmask'                                        => ['Subnet mask', VARIABLETYPE_STRING, ['Text', 'network-wired'], false, true, 'config/netmask'],
        'ConfigGateway'                                        => ['Gateway', VARIABLETYPE_STRING, ['Text', 'network-wired'], false, true, 'config/gateway'],
        //'ConfigFDNSIP'                                         => ['Config FDNSIP', VARIABLETYPE_STRING, '', true, true, 'config/fdnsip'],
        //'ConfigSDNSIP'                                         => ['Config SDNSIP', VARIABLETYPE_STRING, '', true, true, 'config/sdnsip'],
        'ConfigNetworktype'                                    => ['Network type', VARIABLETYPE_STRING, ['Text', 'network-wired'], false, true, 'config/networktype'],
        'ConfigMacAddress'                                     => ['MAC address', VARIABLETYPE_STRING, ['Text', 'circle-info'], false, true, 'config/macaddress'],
        'ConfigHTTPPort'                                       => ['HTTP port', VARIABLETYPE_INTEGER, ['Number', 'network-wired'], false, true, 'config/httpport'],
        'ConfigHTTPSPort'                                      => ['HTTPS port', VARIABLETYPE_INTEGER, ['Number', 'network-wired'], false, true, 'config/httpsport'],
        'ConfigRTSPPort'                                       => ['RTSP port', VARIABLETYPE_INTEGER, ['Number', 'network-wired'], false, true, 'config/rtspport'],
        //'ConfigLANMMAC'                                        => ['Config LAN MAC', VARIABLETYPE_STRING, '', false, true, 'config/lanmac'],
        //'ConfigWifiMAC'                                        => ['Config Wifi MAC', VARIABLETYPE_STRING, '', false, true, 'config/wifimac'],
        'WifiEnable'                                           => ['Wi-Fi', VARIABLETYPE_BOOLEAN, ['Status', 'wifi'], false, true, 'wifi/enable'],
        //'WifiSSID'                                             => ['Wifi SSID', VARIABLETYPE_STRING, '', true, true, 'wifi/ssid'],
        //'WifiBSSID'                                            => ['Wifi BSSID', VARIABLETYPE_STRING, '', true, true, 'wifi/bssid'],
        //'WifiEncryption'                                       => ['Wifi Encryption', VARIABLETYPE_INTEGER, 'INSTAR.WifiEnryption', true, true, 'wifi/encryption'],
        //'WifiKey'                                              => ['Wifi Key', VARIABLETYPE_INTEGER, 'INSTAR.WifiEnryption', true, true, 'wifi/key'],
        //'WifiEncryptionType'                                   => ['Wifi Encryption Type', VARIABLETYPE_INTEGER, 'INSTAR.WifiEnryptionType', true, true, 'wifi/encryptiontype'],
        //'WifiMode'                                             => ['Wifi Mode', VARIABLETYPE_INTEGER, 'INSTAR.WifiMode', true, true, 'wifi/mode'],
        'WifiWPS'                                              => ['Wi-Fi WPS', VARIABLETYPE_BOOLEAN, ['Status', 'wifi'], false, true, 'wifi/wps'],
        //'RemoteINSTARDDNSServer'                               => ['Remote INSTAR DDNS Server', VARIABLETYPE_STRING, '', true, true, 'remote/instarddns/server'],
        //'RemoteINSTARDDNSPort'                                 => ['Remote INSTAR DDNS Port', VARIABLETYPE_INTEGER, '', true, true, 'remote/instarddns/port'],
        //'RemoteINSTARDDNSDomain'                               => ['Remote INSTAR DDNS Domain', VARIABLETYPE_STRING, '', true, true, 'remote/instarddns/domain'],
        //'RemoteOWNDDNSEnable'                                  => ['Remote OWN DDNS Enable', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'remote/ownddns/enable'],
        //'RemoteOWNDDNSUname'                                   => ['Remote OWN DDNS Uname', VARIABLETYPE_STRING, '', true, true, 'remote/ownddns/uname'],
        //'RemoteOWNDDNSPasswd'                                  => ['Remote OWN DDNS Passwd', VARIABLETYPE_STRING, '', true, true, 'remote/ownddns/passwd'],
        //'RemoteOWNDDNSService'                                 => ['Remote OWN DDNS Service', VARIABLETYPE_STRING, 'INSTAR.OWNDDNSService', true, true, 'remote/ownddns/service'],
        //'RemoteOWNDDNSDomain'                                  => ['Remote OWN DDNS Domain', VARIABLETYPE_STRING, '', true, true, 'remote/ownddns/domain'],
        //'RemoteOWNDDNSInterval'                                => ['Remote OWN DDNS Interval', VARIABLETYPE_INTEGER, '', true, true, 'remote/ownddns/interval'],
        //'RemoteOWNDDNSToken'                                   => ['Remote OWN DDNS Token', VARIABLETYPE_STRING, '', true, true, 'remote/ownddns/token'],
        //'RemoteINSTARP2PEnable'                                => ['Remote INSTAR P2P Enable', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'remote/instarp2p/enable'],
        //'RemoteINSTARP2PMinPort'                               => ['Remote INSTAR P2P min Port', VARIABLETYPE_INTEGER, '', true, true, 'remote/instarp2p/minport'],
        //'RemoteINSTARP2PMaxPort'                               => ['Remote INSTAR P2P max Port', VARIABLETYPE_INTEGER, '', true, true, 'remote/instarp2p/maxport'],
        'ONVIFEnable'                                          => ['ONVIF', VARIABLETYPE_BOOLEAN, ['Status', 'network-wired'], false, true, 'onvif/enable'],
        'ONVIFPort'                                            => ['ONVIF port', VARIABLETYPE_INTEGER, ['Number', 'network-wired'], false, true, 'onvif/port'],
        'ONVIFSSLPort'                                         => ['ONVIF SSL port', VARIABLETYPE_INTEGER, ['Number', 'network-wired'], false, true, 'onvif/sslport'],
        //'CertCustomEnabled'                                    => ['Cert Custom Enabled', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'cert/custom/enabled'],
        //'CertCustomExpire'                                     => ['Cert Custom Expire', VARIABLETYPE_STRING, '', false, true, 'cert/custom/expire'],
        //'CertCustomStart'                                      => ['Cert Custom Start', VARIABLETYPE_STRING, '', false, true, 'cert/custom/start'],
        //'CertCustomDomain'                                     => ['Cert Custom Domain', VARIABLETYPE_STRING, '', false, true, 'cert/custom/domain'],
        //'CertCustomIssuer'                                     => ['Cert Custom Issuer', VARIABLETYPE_STRING, '', false, true, 'cert/custom/issuer'],
        //'CertCustomUpdate'                                     => ['Cert Custom Update', VARIABLETYPE_STRING, '', false, true, 'cert/custom/update'],
        //'CertINSTARExpire'                                     => ['Cert INSTAR Expire', VARIABLETYPE_STRING, '', false, true, 'cert/instar/expire'],
        //'CertINSTARStart'                                      => ['Cert INSTAR Start', VARIABLETYPE_STRING, '', false, true, 'cert/instar/start'],
        //'CertINSTARDomain'                                     => ['Cert INSTAR Domain', VARIABLETYPE_STRING, '', false, true, 'cert/instar/domain'],
        //'CertINSTARIssuer'                                     => ['Cert INSTAR Issuer', VARIABLETYPE_STRING, '', false, true, 'cert/instar/issuer'],
        //'CertINSTARUpdate'                                     => ['Cert INSTAR Update', VARIABLETYPE_STRING, '', false, true, 'cert/instar/update'],
    ];

    //Ältere Kameras verwenden andere Topics und teilweise andere Werte
    protected static $Legacy = [
        'ConfigHTTPPort'  => ['topics' => ['config/http']],
        'ConfigHTTPSPort' => ['topics' => ['config/https']],
    ];

    protected static $Groups = [
        'Network' => '/^Config/',
        'Wi-Fi'   => '/^Wifi/',
        'ONVIF'   => '/^ONVIF/',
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