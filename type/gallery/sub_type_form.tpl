<div class="tb-upload-panel">
    <{$upform|default:''}>
    <input type="hidden" name="TDC[pic_col_sn]" value="<{$pic_col_sn|default:''}>">
</div>

<div class="tb-panel my-4">
    <div class="row g-3">
        <div class="col-md-4">
            <span class="tb-option-label"><{$smarty.const._GALLERY_SHOW_DESC}></span>
            <div class="pt-1">
                <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="TDC[show_desc]" value="1" <{if $show_desc=='1'}>checked<{/if}>>
                        <{$smarty.const._YES}>
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <label class="form-check-label">
                        <input class="form-check-input" type="radio" name="TDC[show_desc]" value="0" <{if $show_desc!='1'}>checked<{/if}>>
                        <{$smarty.const._NO}>
                    </label>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="mode"><{$smarty.const._GALLERY_MODE}></label>
            <select name="TDC[mode]]" id="mode" class="form-select">
                <option value="thumbs" <{if $mode=='thumbs'}>selected<{/if}>><{$smarty.const._GALLERY_MODE_THUMBS}></option>
                <option value="slide" <{if $mode=='slide'}>selected<{/if}>><{$smarty.const._GALLERY_MODE_SLIDE}></option>
                <option value="marquee" <{if $mode=='marquee'}>selected<{/if}>><{$smarty.const._GALLERY_MODE_MARQUEE}></option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="bg_size"><{$smarty.const._GALLERY_BG_SIZE}></label>
            <select name="TDC[bg_size]" id="bg_size" class="form-select">
                <option value="contain" <{if $bg_size=='contain'}>selected<{/if}>><{$smarty.const._GALLERY_BG_SIZE_CONTAIN}></option>
                <option value="cover" <{if $bg_size=='cover'}>selected<{/if}>><{$smarty.const._GALLERY_BG_SIZE_COVER}></option>
            </select>
        </div>
        <div class="col-sm-4">
            <label class="tb-option-label" for="show_width"><{$smarty.const._GALLERY_SHOW_WIDTH}></label>
            <input type="number" name="TDC[show_width]" id="show_width" value="<{$show_width|default:''}>" placeholder="<{$smarty.const._GALLERY_SHOW_WIDTH}>" class="form-control">
        </div>
        <div class="col-sm-4">
            <label class="tb-option-label" for="show_height"><{$smarty.const._GALLERY_SHOW_HEIGHT}></label>
            <input type="number" name="TDC[show_height]" id="show_height" value="<{$show_height|default:''}>" placeholder="<{$smarty.const._GALLERY_SHOW_HEIGHT}>" class="form-control">
        </div>
        <div class="col-sm-4">
            <label class="tb-option-label" for="desc_height"><{$smarty.const._GALLERY_DESC_HEIGHT}></label>
            <input type="number" name="TDC[desc_height]" id="desc_height" value="<{$desc_height|default:''}>" placeholder="<{$smarty.const._GALLERY_DESC_HEIGHT}>" class="form-control">
        </div>
        <div class="col-12">
            <label class="tb-option-label" for="thumb_css"><{$smarty.const._GALLERY_THUMB_CSS}></label>
            <input type="text" name="TDC[thumb_css]" id="thumb_css" value="<{$thumb_css|default:''}>" placeholder="<{$smarty.const._GALLERY_THUMB_CSS}>" class="form-control">
        </div>
    </div>
</div>
