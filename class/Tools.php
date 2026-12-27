<?php
namespace XoopsModules\Tad_blocks;

use XoopsModules\Tadtools\GLightbox;
use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tadtools\TadFiles\TadFilesException;
use XoopsModules\Tadtools\Utility;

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

/**
 * Class Tools
 */
class Tools
{
    // 上次儲存附件時，不符規定的檔案說明（已跳脫），由各頁在儲存完成後顯示
    public static $file_error = '';

    // 附件工具；TadTools 版本不足時提示升級
    public static function files($dirname = 'tad_blocks', $subdir = '')
    {
        if (!class_exists(TadFiles::class)) {
            $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
            if (is_file($autoloader)) {
                require $autoloader;
            }
        }
        if (!class_exists(TadFiles::class)) {
            xoops_loadLanguage('main', 'tad_blocks');
            redirect_header(XOOPS_URL . '/', 5, _MD_TAD_BLOCKS_NEED_TADTOOLS);
        }

        // 區塊內容會存進資料庫，下載網址不含網域，網站換網址後仍可使用
        return TadFiles::module($dirname, $subdir, downloadPage: parse_url(XOOPS_URL, PHP_URL_PATH) . "/modules/{$dirname}/index.php");
    }

    // 儲存區塊表單的附件；有檔案不符規定時，其他檔案仍會存入
    public static function save_files($item, $field)
    {
        try {
            $item->saveForm($field);
        } catch (TadFilesException $e) {
            self::$file_error = TadFiles::escape($e->getMessage());
        }
    }

    // 儲存單一上傳檔案並傳回網址；失敗時傳回空字串，原因放在 $file_error。未指定 $col_sn 時存成獨立的檔案
    public static function upload($col_name, $field, $col_sn = null, $max_width = 1280, $thumb_width = 120)
    {
        // 即時上傳的程式只載入 mainfile.php，語言檔要自行載入
        xoops_loadLanguage('main', 'tad_blocks');
        if (!class_exists(TadFiles::class)) {
            $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
            if (is_file($autoloader)) {
                require $autoloader;
            }
        }
        if (!class_exists(TadFiles::class)) {
            self::$file_error = _MD_TAD_BLOCKS_NEED_TADTOOLS;
            return '';
        }

        $file = TadFiles::uploadedFiles($field)[0] ?? null;
        if (!$file) {
            self::$file_error = _MD_TAD_BLOCKS_UPLOAD_FAIL;
            return '';
        }

        $item = null === $col_sn ? self::files()->item($col_name, mt_rand(1, 999999), 1) : self::files()->item($col_name, $col_sn);
        try {
            return $item->store($file, $max_width, $thumb_width)->url();
        } catch (TadFilesException $e) {
            self::$file_error = TadFiles::escape($e->getMessage());
            return '';
        }
    }

    // 附件清單的 HTML。區塊內容會存進資料庫並顯示在任何頁面，所以樣式、腳本與燈箱設定要跟內容放在一起
    public static function files_html($item, $mode, ...$options)
    {
        $class = "tb-files-{$item->name}-{$item->sn}";
        $path  = '/modules/tadtools/tad_files/tad_files';
        $css   = XOOPS_URL . "{$path}.css?v=" . filemtime(XOOPS_ROOT_PATH . "{$path}.css");
        $js    = XOOPS_URL . "{$path}.js?v=" . filemtime(XOOPS_ROOT_PATH . "{$path}.js");

        return "<link rel='stylesheet' href='{$css}'>\n<script src='{$js}'></script>"
        . self::lightbox($class)
        . $item->render($mode, ...$options, class: $class);
    }

    // 讓指定清單內標示 data-gallery 的連結以燈箱開啟
    public static function lightbox($class)
    {
        $lightbox = new GLightbox(".{$class} a[data-gallery]", '1920', '1080');

        return $lightbox->render(false, false, false, 0, true);
    }

    public static function update_newblock($bid, $side, $weight)
    {
        global $xoopsDB;

        $sql = 'UPDATE `' . $xoopsDB->prefix('newblocks') . '` SET `side`=?, `weight`=? WHERE `bid`=?';
        if (!Utility::query($sql, 'iii', [$side, $weight, $bid])) {
            die($sql);
        } else {
            die("update $bid OK");
        }
    }

    //修改block_module_link
    public static function change_block_module_link($bid, $module_id)
    {
        global $xoopsDB;

        $sql = 'UPDATE `' . $xoopsDB->prefix('block_module_link') . '` SET `module_id`=? WHERE `block_id`=?';
        if (Utility::query($sql, 'ii', [$module_id, $bid], true, false, null, true)) {
            exit;
        } else {
            die($sql);
        }
    }

    //修改區塊
    public static function change_newblock($bid, $col, $val)
    {
        global $xoopsDB;

        // 只允許修改特定欄位，避免改到 c_type 等敏感欄位
        if (!in_array($col, ['visible', 'title'], true)) {
            die('UPDATE error');
        }

        // 值已用參數綁定，不可再 escape，否則會存入多餘的反斜線
        $sql = 'UPDATE `' . $xoopsDB->prefix('newblocks') . '` SET `' . $col . '`=? WHERE `bid`=?';
        if (Utility::query($sql, 'si', [$val, $bid])) {
            return;
        } else {
            die('UPDATE error');
        }
    }

}
