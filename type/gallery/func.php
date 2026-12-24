<?php
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tad_blocks\Tools;

//取得 gallery 區塊 DataCenter 內容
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

    $pic_col_sn = !empty($block['pic_col_sn'][0]) ? $block['pic_col_sn'][0] : $default['pic_col_sn'];
    $xoopsTpl->assign('pic_col_sn', $pic_col_sn);
    $xoopsTpl->assign('upform', Tools::files()->item('gallery', $pic_col_sn)->form('gallery_files', hint: false));

    return $block;
}

//製作 gallery 區塊內容
function mk_content($bid, $TDC)
{

    require __DIR__ . "/config.php";

    $mode        = empty($TDC['mode']) ? $default['mode'] : $TDC['mode'];
    $show_desc   = empty($TDC['show_desc']) ? $default['show_desc'] : (int) $TDC['show_desc'];
    $bg_size     = empty($TDC['bg_size']) ? $default['bg_size'] : $TDC['bg_size'];
    $pic_col_sn  = empty($TDC['pic_col_sn']) ? $default['pic_col_sn'] : (int) $TDC['pic_col_sn'];
    $show_width  = empty($TDC['show_width']) ? $default['show_width'] : (int) $TDC['show_width'];
    $show_height = empty($TDC['show_height']) ? $default['show_height'] : (int) $TDC['show_height'];
    $desc_height = empty($TDC['desc_height']) ? $default['desc_height'] : (int) $TDC['desc_height'];
    $thumb_css   = empty($TDC['thumb_css']) ? $default['thumb_css'] : $TDC['thumb_css'];

    $item = Tools::files()->item('gallery', $pic_col_sn);
    Tools::save_files($item, 'gallery_files');

    $content = '';
    if ($mode === 'thumbs') {

        $content = Tools::files_html(
            $item,
            'thumb',
            description: (bool) $show_desc,
            width: $show_width,
            height: $show_height,
            fit: $bg_size,
            itemStyle: $show_desc ? 'min-height: ' . ($show_height + $desc_height) . 'px' : '',
            thumbStyle: $thumb_css,
        );

    } elseif ($mode === 'marquee') {

        $class   = "tb-files-gallery-{$pic_col_sn}";
        $content = Tools::lightbox($class) . "
        <script src='" . XOOPS_URL . "/modules/tadtools/tad_loop/tad_loop.js'></script>
        <link rel='stylesheet' type='text/css' media='all' title='Style sheet' href='" . XOOPS_URL . "/modules/tadtools/tad_loop/tad_loop.css'>
        <div class='tad-loop {$class}' id='tad-loop-{$bid}'>
            <div class='item-wrap'>
        ";
        // 圖片以燈箱開啟，其他檔案直接下載
        foreach ($item->files() as $file) {
            $link = TadFiles::escape($file->isImage() ? $file->url() : $file->downloadUrl());
            $attr = $file->isImage() ? " data-gallery='{$class}'" : '';
            $src  = TadFiles::escape($file->thumbUrl());
            $alt  = TadFiles::escape($file->displayName(true));
            $content .= "
            <div class='item'>
                <a href='{$link}'{$attr}><img src='{$src}' alt='{$alt}'></a>
            </div>";
        }

        $content .= "
            </div>
        </div>
        <script>
            var marquee = new TadLoop('#tad-loop-{$bid}', {
            velocity: 2,
            forward: true,
            pauseOnHover: true
        });
        </script>
      ";

    } elseif ($mode === 'slide') {

        $content = "
        <link rel='stylesheet' type='text/css' href='" . XOOPS_URL . "/modules/tadtools/tad_slide/tad-slide.css?t=2026032602' >
        <script type='text/javascript' src='" . XOOPS_URL . "/modules/tadtools/tad_slide/tad-slide.js?t=2026032602'></script>

        <div id='slide_{$pic_col_sn}' class='tad-slide' aria-label='圖片輪播'>
            <ul class='tad-slide__list'>";

        foreach ($item->files(kind: 'img') as $file) {
            $src = TadFiles::escape($file->url());
            $alt = TadFiles::escape($file->displayName(true));
            $content .= "
                <li class='tad-slide__item'>
                    <img src='{$src}' alt='{$alt}'>
                </li>
            ";
        }

        $content .= "
            </ul>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            tadSlide('#slide_{$pic_col_sn}', {
            navMode : 'sides',
            effect  : 'slide',
            timeout : 8000,
            speed   : 600,
            });
        });
        </script>
        ";

    }

    return $content;
}
