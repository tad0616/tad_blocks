<?php
use XoopsModules\Tadtools\Countdown;
use XoopsModules\Tadtools\MColorPicker;
use XoopsModules\Tadtools\TadDataCenter;

//取得倒數計時區塊 DataCenter 內容
function get_content($bid = 0)
{
    global $xoopsTpl;
    require __DIR__ . "/config.php";
    foreach ($default as $k => $v) {
        $xoopsTpl->assign($k, $v);
    }
    $xoopsTpl->assign('default', $default);
    $block = [];

    // 傳回陣列的項目
    if ($bid) {
        $arr           = ['groups'];
        $TadDataCenter = new TadDataCenter('tad_blocks');
        $TadDataCenter->set_col('bid', $bid);
        $block = $TadDataCenter->getData();

        foreach ($block as $k => $v) {
            if (in_array($k, $arr)) {
                $xoopsTpl->assign($k, $v);
            } else {
                $xoopsTpl->assign($k, $v[0]);
            }
        }
    }
    $MColorPicker = new MColorPicker('.color-picker');
    $MColorPicker->render('bootstrap5-sm');
    return $block;
}

//製作倒數計時區塊內容
function mk_content($bid, $TDC)
{
    require __DIR__ . "/config.php";

    $target_date = (string) ($TDC['target_date'] ?? '');
    $target      = Countdown::parseDatetime($target_date);
    if (null === $target) {
        return '<div class="alert alert-warning">' . _TB_COUNTDOWN_DATE_ERROR . '</div>';
    }

    $event_title = trim(strip_tags((string) ($TDC['event_title'] ?? '')));
    $font_size   = empty($TDC['font_size']) ? (int) $default['font_size'] : (int) $TDC['font_size'];
    $digit_color = Countdown::sanitizeColor($TDC['digit_color'] ?? '');
    $digit_color = '' === $digit_color ? $default['digit_color'] : $digit_color;
    $digit_theme = in_array($TDC['digit_theme'] ?? '', ['black', 'white'], true) ? $TDC['digit_theme'] : $default['digit_theme'];
    $lang        = (isset($GLOBALS['xoopsConfig']['language']) && false !== strpos($GLOBALS['xoopsConfig']['language'], 'tchinese')) ? 'zh' : 'en';

    $Countdown = new Countdown("tad_blocks_countdown_{$bid}");

    return $Countdown->render($target_date, [
        'title'           => $event_title,
        'label'           => trim($event_title . ' ' . _TB_COUNTDOWN_SR_LABEL . ' ' . $target->format('Y-m-d H:i')),
        'fontSize'        => $font_size,
        'color'           => $digit_color,
        'theme'           => $digit_theme,
        'displayCaptions' => !empty($TDC['show_captions']),
        'lang'            => $lang,
    ]);
}
