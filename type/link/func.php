<?php
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Utility;

//取得 menu 區塊DataCenter內容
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
        $arr           = ['groups', 'text', 'url', 'target', 'img_url'];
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
    Utility::add_migrate();

    $CkEditor = new CkEditor('tad_blocks', "content", '');
    $CkEditor->setHeight(350);
    $CkEditor->setVar('wcag', false);
    // $CkEditor->setToolbarSet('mySimple');
    $editor = $CkEditor->render();
    $xoopsTpl->assign('editor', $editor);

    return $block;
}

//製作 menu 區塊內容
function mk_content($bid, $TDC)
{
    require __DIR__ . "/config.php";
    // if (!empty($TDC['url_json_code'])) {
    //     $link_arr = json_decode($TDC['url_json_code'], true);
    //     $maxKey   = max(array_keys($TDC['url'])) + 1;
    //     if (!empty($link_arr)) {
    //         foreach ($link_arr as $item) {
    //             $TDC['img_url'][$maxKey] = '';
    //             $TDC['url'][$maxKey]     = $item['url'];
    //             $TDC['text'][$maxKey]    = $item['title'];
    //             $TDC['target'][$maxKey]  = '_blank';
    //             $maxKey++;
    //         }
    //     }
    // }

    $show_type = empty($TDC['show_type']) ? $default['show_type'] : $TDC['show_type'];
    $item_css  = empty($TDC['item_css']) ? $default['item_css'] : $TDC['item_css'];
    $img_css   = empty($TDC['img_css']) ? $default['img_css'] : $TDC['img_css'];
    $txt_css   = empty($TDC['txt_css']) ? $default['txt_css'] : $TDC['txt_css'];
    $hide_pic  = empty($TDC['hide_pic']) ? $default['hide_pic'] : $TDC['hide_pic'];
    $pic_width = empty($TDC['pic_width']) ? $default['pic_width'] : $TDC['pic_width'];

    $url = XOOPS_URL;

    if ($show_type == 'ul') {
        $content = '<ul id="tad_block_link_' . $bid . '" style="list-style-position:inside;">';
    } elseif ($show_type == 'ol') {
        $content = '<ol id="tad_block_link_' . $bid . '" style="list-style-position:inside;">';
    } elseif ($show_type == 'table') {
        $content = '<table id="tad_block_link_' . $bid . '" class="table table-bordered table-condensed table-hover">';
    } elseif ($show_type == 'none' || $show_type == 'image') {
        $content = '';
    } else {
        $content = '<link rel="stylesheet" type="text/css" media="all" href="' . XOOPS_URL . '/modules/tadtools/css/vertical_menu.css">
        <ul id="tad_block_link_' . $bid . '" class="vertical_menu">';
    }

    foreach ($TDC['url'] as $key => $url) {
        if (empty($url)) {
            continue;
        }
        $text   = !empty($TDC['text'][$key]) ? $TDC['text'][$key] : $url;
        $target = !empty($TDC['target'][$key]) ? $TDC['target'][$key] : '_blank';
        $width  = !empty($pic_width) ? "width: {$pic_width}px;" : '';

        $opensNewWindow = ($target && ($target === '_blank' || $target === '_new'));
        $fileExtension  = Utility::fileExtensions($url);

        if ($fileExtension && $opensNewWindow) {
            // 同時是檔案且開新視窗
            $title = "title='{$fileExtension}格式（另開新視窗）'";
        } elseif ($fileExtension) {
            // 只是檔案
            $title = "title='{$fileExtension}格式'";
        } elseif ($opensNewWindow) {
            // 只是開新視窗
            $title = "title='另開新視窗'";
        } else {
            // 只是開新視窗
            $title = "";
        }

        if ($show_type == 'image') {
            $icon = !empty($TDC['img_url'][$key]) ? '<img src="' . $TDC['img_url'][$key] . '" alt="點擊圖示連至：' . $text . '" class="img-fluid img-responsive" style="' . $img_css . '">' : '';
        } else {
            $icon = !empty($TDC['img_url'][$key]) ? '<img src="' . $TDC['img_url'][$key] . '" alt="" class="icon" style="margin-right: 0.25rem;' . $width . $img_css . '">' : '';
        }

        if ($hide_pic == 'hide') {
            $icon = '';
        }

        if ($show_type == 'ul' or $show_type == 'ol') {
            $content .= <<<"EOD"
<li style="$item_css"><a href="$url" target="{$target}" {$title}>{$icon}<span style="{$txt_css}">{$text}</span></a></li>
EOD;
        } elseif ($show_type == 'table') {
            $content .= <<<"EOD"
<tr><td style="$item_css"><a href="$url" target="{$target}" {$title}>{$icon}<span style="{$txt_css}">{$text}</span></a></td></tr>
EOD;
        } elseif ($show_type == 'image') {
            $content .= <<<"EOD"
<div style="$item_css"><a href="$url" target="{$target}" {$title}>{$icon}</a></div>
EOD;
        } elseif ($show_type == 'none') {
            $content .= <<<"EOD"
<div><a href="$url" target="{$target}" {$title}>{$icon}<span style="{$txt_css}">{$text}</span></a></div>
EOD;
        } else {
            $content .= <<<"EOD"
<li style="$item_css"><a href="$url" target="{$target}" {$title}>{$icon}<span style="{$txt_css}">{$text}</span></a></li>
EOD;
        }
    }

    if ($show_type == 'ul') {
        $content .= '</ul>';
    } elseif ($show_type == 'ol') {
        $content .= '</ol>';
    } elseif ($show_type == 'table') {
        $content .= '</table>';
    } elseif ($show_type == 'none' || $show_type == 'image') {
        $content .= '';
    } else {
        $content .= '</ul>';
    }

    return $content;
}
