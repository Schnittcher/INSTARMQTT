<?php

declare(strict_types=1);
require_once __DIR__ . '/../libs/InstarBaseModule.php';

class System extends InstarBaseModule
{
    public const SUBTOPIC = 'system';

    public static $Variables = [
        'Connection' => ['Reachable', VARIABLETYPE_BOOLEAN, ['Reachable', 'network-wired'], false, true, '/connection'],
        //'UserUserEnable'                                   => ['User User Enable', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'user/user/enable'],
        //'UserUserName'                                     => ['User User Name', VARIABLETYPE_STRING, '', true, true, 'user/user/name'],
        //'UserGuestEnable'                                  => ['User Guest Enable', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'user/guest/enable'],
        //'UserGuestName'                                    => ['User Guest Name', VARIABLETYPE_STRING, '', true, true, 'user/guest/name'],
        //'UserAdminTokenExpire'                             => ['User Admin Token Expire', VARIABLETYPE_INTEGER, 'INSTAR.SystemUserTokenExpire', true, true, 'user/admin/token/expire'],
        //'UserUserTokenExpire'                              => ['User User Token Expire', VARIABLETYPE_INTEGER, 'INSTAR.SystemUserTokenExpire', true, true, 'user/user/token/expire'],
        //'UserGuestTokenExpire'                             => ['User Guest Token Expire', VARIABLETYPE_INTEGER, 'INSTAR.SystemUserTokenExpire', true, true, 'user/guest/token/expire'],
        'Language'                                         => ['Language', VARIABLETYPE_STRING, ['Text', 'language'], false, true, 'language'],
        'ServerinfoModel'                                  => ['Model', VARIABLETYPE_STRING, ['Text', 'camera-cctv'], false, true, 'serverinfo/model'],
        'ServerinfoName'                                   => ['Name', VARIABLETYPE_STRING, ['Text', 'tag'], false, true, 'serverinfo/name'],
        'ServerinfoStartDate'                              => ['Last start', VARIABLETYPE_STRING, ['Text', 'clock'], false, true, 'serverinfo/startdate'],
        'ServerinfoHardVersion'                            => ['Hardware version', VARIABLETYPE_STRING, ['Text', 'circle-info'], false, true, 'serverinfo/hardversion'],
        'ServerinfoSysVersion'                             => ['Firmware version', VARIABLETYPE_STRING, ['Text', 'circle-info'], false, true, 'serverinfo/sysversion'],
        'ServerinfoSoftVersion'                            => ['Software version', VARIABLETYPE_STRING, ['Text', 'circle-info'], false, true, 'serverinfo/softversion'],
        'ServerinfoWebVersion'                             => ['Web interface version', VARIABLETYPE_STRING, ['Text', 'circle-info'], false, true, 'serverinfo/webversion'],
        //'VendorInfoProduct'                                => ['Vendor Info Product', VARIABLETYPE_STRING, '', false, true, 'vendorinfo/product'],
        //'VendorInfoSeries'                                 => ['Vendor Info Series', VARIABLETYPE_STRING, '', false, true, 'vendorinfo/series'],
        //'VendorInfoVendor'                                 => ['Vendor Info Vendor', VARIABLETYPE_STRING, '', false, true, 'vendorinfo/vendor'],
        'DevInfoSerialNo' => ['Serial number', VARIABLETYPE_STRING, ['Text', 'circle-info'], false, true, 'devinfo/serialno'],
        //'DevInfoProduct'                                   => ['Dev Info Product', VARIABLETYPE_STRING, '', false, true, 'devinfo/product'],
        //'DevInfoHardVersion'                               => ['Dev Hard Version', VARIABLETYPE_STRING, '', false, true, 'devinfo/hardversion'],
        //'LogEnable'                                        => ['Log Enable', VARIABLETYPE_BOOLEAN, '', true, true, 'log/enable'],
        //'LogLevel'                                         => ['Log Level', VARIABLETYPE_STRING, 'INSTAR.SystemLogLevel', true, true, 'log/level'],
        //'LogEntries'                                       => ['Log Entries', VARIABLETYPE_STRING, '', true, true, 'log/entries'],
        //'LogCleanLog'                                      => ['Log Clean Log', VARIABLETYPE_INTEGER, 'INSTAR.SystemLogCleanLog', true, true, 'log/cleanlog'],
        //'LogSD'                                            => ['Log SD', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'log/logsd'],
        //'LogIPLogging'                                     => ['Log IP Logging', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'log/iplogging'],
        //'LogMaxLines'                                      => ['Log Max Lines', VARIABLETYPE_INTEGER, 'INSTAR.SystemLogMaxLines', true, true, 'log/maxlines'],
        'RebootNow'                                        => ['Restart now', VARIABLETYPE_INTEGER, ['Reboot', 'rotate-right'], true, true, 'reboot/now'],
        'RebootPlanned'                                    => ['Scheduled restart', VARIABLETYPE_BOOLEAN, ['Switch', 'calendar-days'], true, true, 'reboot/planned'],
        'RebootDay'                                        => ['Scheduled restart day', VARIABLETYPE_INTEGER, ['Day', 'calendar-days'], true, true, 'reboot/day'],
        'RebootTime'                                       => ['Scheduled restart time', VARIABLETYPE_INTEGER, ['Time', 'clock'], true, true, 'reboot/time'],
        //'ResetNow'                                         => ['Reset Now', VARIABLETYPE_INTEGER, 'INSTAR.SystemResetNow', true, true, 'reset/now'],
        'TimeTimezone' => ['Time zone', VARIABLETYPE_STRING, ['Text', 'clock'], false, false, 'time/timezone'],
        //'TimeTime'                                         => ['Time Time', VARIABLETYPE_STRING, '', true, true, 'time/time'],
        //'TimeNTPServer'                                    => ['Time NTP Server', VARIABLETYPE_STRING, '', true, true, 'ntp/server'],
        'TimeNTPEnable'                                    => ['NTP enable', VARIABLETYPE_BOOLEAN, ['Switch', 'clock'], true, false, 'time/ntp/enable'],
        'UpdateAvailable'                                  => ['Update available', VARIABLETYPE_BOOLEAN, ['YesNo', 'download'], false, true, 'update/updateavailable'],
        'UpdateUpdateInfo'                                 => ['Update information', VARIABLETYPE_STRING, ['Text', 'circle-info'], false, true, 'update/updateinfo'],
        'UpdateUpdateProgress'                             => ['Update progress', VARIABLETYPE_INTEGER, ['Progress', 'download'], false, true, 'update/updateprogress'],
        //'UpdateServerHost'                                 => ['Update Server Host', VARIABLETYPE_STRING, '', true, true, 'update/server/host'],
        //'UpdateServerPort'                                 => ['Update Server Port', VARIABLETYPE_INTEGER, '', true, true, 'update/server/port'],
        //'UpdateServerName'                                 => ['Update Server Name', VARIABLETYPE_STRING, '', true, true, 'update/server/name'],
        'UpdateNow'                                        => ['Update now', VARIABLETYPE_INTEGER, ['Update', 'download'], true, true, 'update/now'],
        //'WebUIEncoding'                                    => ['WebUI Encoding', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'webui/encoding'],
        //'WebUIPlugin'                                      => ['WebUI Plugin', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'webui/plugin'],
        //'WebUITheme'                                       => ['WebUI Theme', VARIABLETYPE_STRING, 'INSTAR.SystemWebUITheme', true, true, 'webui/theme'],
        //'WebUITiles'                                       => ['WebUI TZiles', VARIABLETYPE_STRING, '', false, true, 'webui/tiles'],
        //'WebUIMessages'                                    => ['WebUI Messages', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'webui/messages'],
        //'WebUIResolution'                                  => ['WebUI Resolution', VARIABLETYPE_INTEGER, 'INSTAR.SystemWebUIResolution', true, true, 'webui/resolution'],
        //'WebUIWizardStatus'                                => ['WebUI Wizard Status', VARIABLETYPE_BOOLEAN, '~Switch', true, true, 'webui/wizardstatus'],

    ];

    protected static $Presentations = [
        'Reachable' => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'OPTIONS' => [0 => ['Not reachable', '', 0xFF0000], 1 => ['Reachable', '', 0x00FF00]]],
        'YesNo'     => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'OPTIONS' => [0 => ['No'], 1 => ['Yes', '']]],
        'Reboot'    => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            1 => ['Restart'],
        ]],
        'Update' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            1 => ['Update'],
        ]],
        'Day' => ['PRESENTATION' => VARIABLE_PRESENTATION_ENUMERATION, 'OPTIONS' => [
            0 => ['Every day'],
            1 => ['Monday'],
            2 => ['Tuesday'],
            3 => ['Wednesday'],
            4 => ['Thursday'],
            5 => ['Friday'],
            6 => ['Saturday'],
            7 => ['Sunday'],
        ]],
        'Progress' => ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'MIN' => 0, 'MAX' => 100, 'SUFFIX' => ' %'],
    ];

    protected static $Groups = [
        'Camera'  => '/^(Connection|Language|Serverinfo|DevInfo|Time)/',
        'Restart' => '/^Reboot/',
        'Update'  => '/^Update/',
    ];

    //Ältere Kameras starten über ein anderes Topic neu
    protected static $Legacy = [
        'RebootNow' => ['topics' => ['reboot'], 'with' => 'RebootPlanned'],
    ];

    protected static $OnDemand = ['Connection'];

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

    //Ältere Kameras kennen den geplanten Neustart nur ohne Wochentag
    protected function isLegacyCamera()
    {
        return $this->isReported('RebootPlanned') && !$this->isReported('RebootDay');
    }

    protected function isLegacy($Ident)
    {
        return array_key_exists($Ident, static::$Legacy) && $this->isLegacyCamera();
    }

    protected function getFilterTopic()
    {
        return '(' . self::SUBTOPIC . '|connection)';
    }
}
