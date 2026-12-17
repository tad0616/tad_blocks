<div class="tb-upload-panel">
    <{$upform|default:''}>
    <input type="hidden" name="TDC[file_col_sn]" value="<{$file_col_sn|default:''}>">
</div>

<div class="tb-panel my-4">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="tb-option-label" for="desc_height"><{$smarty.const._DOWNLOAD_HEIGHT}></label>
            <input type="number" name="TDC[desc_height]" class="form-control" id="desc_height" value="<{$desc_height|default:''}>" placeholder="<{$smarty.const._DOWNLOAD_HEIGHT}>">
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="mode"><{$smarty.const._DOWNLOAD_MODE}></label>
            <select name="TDC[mode]]" id="mode" class="form-select">
                <option value="icons" <{if $mode=='icons'}>selected<{/if}>><{$smarty.const._DOWNLOAD_ICONS}></option>
                <option value="filename" <{if $mode=='filename'}>selected<{/if}>><{$smarty.const._DOWNLOAD_FILENAME}></option>
                <option value="small" <{if $mode=='small'}>selected<{/if}>><{$smarty.const._DOWNLOAD_SMALL}></option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="font_size"><{$smarty.const._DOWNLOAD_FONT_SIZE}></label>
            <input type="text" name="TDC[font_size]" class="form-control" id="font_size" value="<{$font_size|default:'1rem'}>" placeholder="<{$smarty.const._DOWNLOAD_FONT_SIZE}>">
        </div>
    </div>
</div>
