# tad_blocks 開發指引

## 概述

- 用途：讓管理員在前台以多種「區塊類型」快速建立、排序、複製與批次匯入自訂區塊，內容寫入核心 `newblocks` 資料表（`block_type='C'`、`c_type='H'`），並可配合 tad_themes 佈景位置設定。
- 重要入口與目錄：
  - `index.php`：我的區塊、區塊表單、儲存（`mk_content()` 產生 HTML 後寫入 `newblocks`）、批次匯入
  - `blocks.php`：所有區塊管理；`ajax.php`：排序、顯示切換、標題設定等 AJAX 動作（呼叫 `class/Tools.php`）
  - `function.php`：位置對照、自動掃描 `type/` 建立類型清單、tad_themes 設定
  - `type/<類型>/`：區塊類型外掛（link、menu、toolbar、gallery、download、embed、iframe、marquee、pdf、youtube）
  - `class/Update.php` + `include/onUpdate.php`：升級程式
  - `admin/main.php`：後台

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 新增或修改區塊類型 | `type/link/`（`config.php`、`func.php`、`sub_type_form.tpl`、語系檔）、`function.php` |
| 區塊儲存、批次匯入 | `index.php` 的儲存段落、`templates/sub_batch_import.tpl` |
| 排序與 AJAX 動作 | `ajax.php`、`class/Tools.php` |
| 資料表或升級 | `sql/mysql.sql`、`class/Update.php`、`include/onUpdate.php` |

## 編碼慣例

- **區塊類型外掛結構**：每個 `type/<類型>/` 需有 `config.php`（設定 `$default`，至少含 `title`）、`func.php`（提供 `get_content($bid)` 與 `mk_content($bid, $TDC)`）、`sub_type_form.tpl`，以及 `tchinese.php`／`english.php` 兩個語系檔（由 `language/*/main.php` 自動載入）。`type/` 下的目錄會被自動當成類型，不要放非類型的目錄。
- 類型的欄位資料以 `TadDataCenter('tad_blocks')`、`col_name='bid'` 存取；上傳檔案透過 `class/Tools.php` 的 `files()`、`save_files()`、`upload()`（內部使用 tadtools `TadFiles`，需 TadTools 4.1.3 以上），不要再使用 `TadUpFiles`。
- 未指定類型（所見即所得）的內容儲存前會經 `AccessibilityFixer::of()` 處理，保留此流程。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者，一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。

## 邊界

- 本模組會直接更新核心 `newblocks`、`block_module_link`、`group_permission` 資料，只透過模組既有流程修改，不要動核心程式。
- `docs/` 為舊式說明文字檔，不是開發指引。

## 驗證

- 以管理員登入後開 `http://localhost/modules/tad_blocks/index.php`，新增或編輯對應類型的區塊並儲存，確認無錯誤且區塊在前台指定位置正確顯示。
- 動到排序或 AJAX 時，在 `blocks.php` 拖曳排序、切換顯示後重新整理，確認結果已保存。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
