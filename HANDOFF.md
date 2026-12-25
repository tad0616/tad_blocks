# 工作交接

## 目標
- 依 xoops-module-check 檢查並修補 tad_blocks，並釋出 4.0（附件功能改用 TadFiles）。

## 已完成
- 4.0 已於 2026-12-25 釋出並上架 XOOPS 輕鬆架官網（update_sn=2189），訂閱通知已寄出；程式已 commit 並推送。
- ZIP：`release2511/modules/tad_blocks_4.0_20261225.zip`，內容已與 git 追蹤清單比對，只少了刻意排除的開發文件。
- 相依的 TadTools 官網已有 4.14，符合 4.1.3 以上的需求。
- 釋出當天 PHP 8.3／8.4／8.5 語法檢查全過；沒有重新做功能實測，修補時的驗證紀錄見 `MODULE-CHECK.md`。

## 下一步（照優先順序）
1. 請使用者決定 `MODULE-CHECK.md` 的 MC-028、MC-029。

## 已做的決策
- link 類型的 `mk_content` 不全面跳脫，只過濾批次匯入的外部資料，避免改變既有使用者輸入行為。
- 4.0 已寄過通知；若要修正後以同版本重新上架，腳本加 `-UpdateExisting -NoNotify`，避免重複通知。

## 試過但行不通的方法
- 用 PowerShell 字串寫入含中文的 PHP → 編碼損毀；含中文的檔案改用 Write／Edit 工具。
- 用 Git Bash curl 送中文參數 → 非 UTF-8，存入 utf8mb3 的 newblocks 失敗；測試改用 ASCII 或瀏覽器。
- 以 `document.body.innerText` 找 PHP 警告 → 除錯面板內容隱藏抓不到，要讀 `#xo-logger-output` 的 textContent。
- 用 SSH `find` 掃整個官網目錄查已上架版本 → 超過 60 秒；改用上架腳本的 `-DryRun`，看 `prev_version` 與 `existing_sn`。

## 長期有效的知識
- 本機站資料庫為 `ic`（前綴 `xx_`），tad_blocks 的 mid=26；`debug_mode` conf_id=13、`show_build_logo` conf_id=1635，測試後要還原為 0。
- 3.9 測試時的殘留（4.0 後未再核對）：帳號 mcblocktester（uid 142，群組 2，暫時權限已移除）、files_center files_sn=1 與 `uploads/tad_blocks/image/mc-test.png`。
- 核心警告不屬本模組：`xmf/src/Request.php:85`、tadtools `CodeMirror.php:122`；核心 `newblocks` 為 utf8mb3，4 位元組字元會存檔失敗。
