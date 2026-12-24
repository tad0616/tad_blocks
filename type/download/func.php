<?php
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tad_blocks\Tools;

//取得 download 區塊 DataCenter 內容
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

    $file_col_sn = !empty($block['file_col_sn'][0]) ? $block['file_col_sn'][0] : $default['file_col_sn'];
    $xoopsTpl->assign('file_col_sn', $file_col_sn);
    $xoopsTpl->assign('upform', Tools::files()->item('download', $file_col_sn)->form('download_files', hint: false));

    return $block;
}

//製作 download 區塊內容
function mk_content($bid, $TDC)
{
    require __DIR__ . "/config.php";

    $mode        = empty($TDC['mode']) ? $default['mode'] : $TDC['mode'];
    $file_col_sn = empty($TDC['file_col_sn']) ? $default['file_col_sn'] : (int) $TDC['file_col_sn'];
    $desc_height = empty($TDC['desc_height']) ? $default['desc_height'] : (int) $TDC['desc_height'];
    $font_size   = empty($TDC['font_size']) ? $default['font_size'] : $TDC['font_size'];

    $item = Tools::files()->item('download', $file_col_sn);
    Tools::save_files($item, 'download_files');

    // 區塊設定的顯示模式對應到附件工具的模式，圖示模式（icons）為縮圖
    $modes  = ['filename' => 'filename', 'small' => 'small', 'file_url' => 'url', 'file_text_url' => 'text'];
    $height = 120;

    return Tools::files_html(
        $item,
        $modes[$mode] ?? 'thumb',
        description: true,
        height: $height,
        itemStyle: 'min-height: ' . ($height + $desc_height) . 'px',
        fontSize: $font_size,
    );
}
