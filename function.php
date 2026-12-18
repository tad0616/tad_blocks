<?php
use XoopsModules\Tadtools\Utility;
if (!class_exists('XoopsModules\Tadtools\TadUpFiles')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
/**
 * Tad Blocks module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright  The XOOPS Project http://sourceforge.net/projects/xoops/
 * @license    http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package    Tad Blocks
 * @since      2.5
 * @author     tad
 * @version    $Id $
 **/

/********************* 自訂函數 *********************/
$position_arr = [
    0 => _MD_TAD_BLOCKS_LEFT,
    1 => _MD_TAD_BLOCKS_RIGHT,
    5 => _MD_TAD_BLOCKS_TOP_CENTER,
    3 => _MD_TAD_BLOCKS_TOP_LEFT,
    4 => _MD_TAD_BLOCKS_TOP_RIGHT,
    9 => _MD_TAD_BLOCKS_BOTTOM_CENTER,
    7 => _MD_TAD_BLOCKS_BOTTOM_LEFT,
    8 => _MD_TAD_BLOCKS_BOTTOM_RIGHT,
    10 => _MD_TAD_BLOCKS_FOOTER_LEFT,
    12 => _MD_TAD_BLOCKS_FOOTER_CENTER,
    11 => _MD_TAD_BLOCKS_FOOTER_RIGHT,
];

$tags       = ['hide', 'pic', 'img', 'link', 'icon'];
$type_arr[] = _MD_TAD_BLOCKS_WYSIWYG;

$dir = XOOPS_ROOT_PATH . "/modules/tad_blocks/type/";
if (is_dir($dir)) {
    if ($dh = opendir($dir)) {
        while (($file = readdir($dh)) !== false) {
            if (filetype($dir . $file) == 'dir' and substr($file, 0, 1) != '.') {
                require $dir . $file . '/config.php';
                $type_arr[$file] = $default['title'];
            }
        }
        closedir($dh);
    }
}

// 判斷是否為 type/ 目錄下實際存在的區塊類型（空字串或 '0' 代表所見即所得）
function is_valid_block_type($type = '')
{
    global $type_arr;
    $type = (string) $type;
    if ($type === '' || $type === '0') {
        return true;
    }
    foreach (array_keys($type_arr) as $key) {
        if (is_string($key) && $key === $type) {
            return true;
        }
    }
    return false;
}

// 淨化非管理員送出的所見即所得 HTML（優先使用 HTMLPurifier，無則改用 Xmf\FilterInput 白名單）
function purify_block_html($html = '')
{
    $html = (string) $html;
    if ($html === '') {
        return '';
    }
    if (class_exists('HTMLPurifier')) {
        static $purifier = null;
        if (null === $purifier) {
            $config = \HTMLPurifier_Config::createDefault();
            $config->set('Cache.DefinitionImpl', null);
            $purifier = new \HTMLPurifier($config);
        }
        return $purifier->purify($html);
    }
    if (class_exists('Xmf\FilterInput')) {
        $allowedTags = [
            'p', 'br', 'div', 'span', 'a', 'img',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'ul', 'ol', 'li', 'dl', 'dt', 'dd',
            'strong', 'b', 'em', 'i', 'u', 's', 'del', 'ins', 'sub', 'sup', 'small', 'mark',
            'blockquote', 'pre', 'code', 'hr',
            'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
            'figure', 'figcaption',
        ];
        $allowedAttrs = [
            'href', 'title', 'target', 'rel',
            'src', 'alt', 'width', 'height',
            'class', 'colspan', 'rowspan', 'scope',
        ];
        $filter = \Xmf\FilterInput::getInstance($allowedTags, $allowedAttrs, 0, 0, 1);
        return (string) $filter->clean($html, 'HTML');
    }
    return strip_tags($html);
}

// tad_themes 的設定
function tad_themes_setup()
{
    global $xoopsDB, $xoopsTpl, $xoopsConfig;
    $sql    = 'SELECT `theme_id`, `theme_type`, `theme_width`, `lb_width`, `cb_width`, `rb_width`, `base_color`, `lb_color`, `cb_color`, `rb_color`, `font_color` FROM `' . $xoopsDB->prefix('tad_themes') . '` WHERE `theme_name`=?';
    $result = Utility::query($sql, 's', [$xoopsConfig['theme_set']]) or Utility::web_error($sql);

    list($theme_id, $theme_type, $theme_width, $lb_width, $cb_width, $rb_width, $base_color, $lb_color, $cb_color, $rb_color, $font_color) = $xoopsDB->fetchRow($result);

    $sql    = 'SELECT `value` FROM `' . $xoopsDB->prefix('tad_themes_config2') . '` WHERE `theme_id`=? AND `name`=?';
    $result = Utility::query($sql, 'is', [$theme_id, 'footer_color']) or Utility::web_error($sql);

    list($footer_color) = $xoopsDB->fetchRow($result);

    $sql    = 'SELECT `value` FROM `' . $xoopsDB->prefix('tad_themes_config2') . '` WHERE `theme_id` =? AND `name`=?';
    $result = Utility::query($sql, 'is', [$theme_id, 'footer_bgcolor']) or Utility::web_error($sql);

    list($footer_bgcolor) = $xoopsDB->fetchRow($result);

    if ($lb_width == 'auto') {
        $cw = round(((int) $cb_width / (int) $theme_width) * 100, 1);
        $lw = $rw = (100 - $cw) / 2;
    } else {
        $lw = round(((int) $lb_width / (int) $theme_width) * 100, 1);
        $cw = round(((int) $cb_width / (int) $theme_width) * 100, 1);
        $rw = round(((int) $rb_width / (int) $theme_width) * 100, 1);
    }
    $xoopsTpl->assign('lw', $lw);
    $xoopsTpl->assign('cw', $cw);
    $xoopsTpl->assign('rw', $rw);
    $xoopsTpl->assign('font_color', $font_color);
    $xoopsTpl->assign('base_color', $base_color);
    $xoopsTpl->assign('lb_color', $lb_color);
    $xoopsTpl->assign('cb_color', $cb_color);
    $xoopsTpl->assign('rb_color', $rb_color);
    $xoopsTpl->assign('footer_color', $footer_color);
    $xoopsTpl->assign('footer_bgcolor', $footer_bgcolor);
    $xoopsTpl->assign('theme_type', $theme_type);
}
