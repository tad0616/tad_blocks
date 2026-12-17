<div class="tb-panel">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="tb-option-label" for="event_title"><{$smarty.const._TB_COUNTDOWN_EVENT_TITLE}></label>
            <input type="text" name="TDC[event_title]" id="event_title" class="form-control" value="<{$event_title|default:''|escape:'html'}>" placeholder="<{$smarty.const._TB_COUNTDOWN_EVENT_TITLE_PH}>">
        </div>
        <div class="col-md-6">
            <label class="tb-option-label" for="target_date"><{$smarty.const._TB_COUNTDOWN_TARGET_DATE}></label>
            <input type="datetime-local" name="TDC[target_date]" id="target_date" class="form-control validate[required]" value="<{$target_date|default:''|escape:'html'}>" required>
        </div>
        <div class="col-sm-6 col-md-3">
            <label class="tb-option-label" for="font_size"><{$smarty.const._TB_COUNTDOWN_FONT_SIZE}></label>
            <div class="input-group">
                <input type="number" name="TDC[font_size]" id="font_size" min="8" max="200" value="<{$font_size|default:''|escape:'html'}>" class="form-control">
                <span class="input-group-text">px</span>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <label class="tb-option-label" for="digit_color"><{$smarty.const._TB_COUNTDOWN_DIGIT_COLOR}></label>
            <div class="input-group flex-nowrap">
                <input type="text" name="TDC[digit_color]" id="digit_color" value="<{$digit_color|default:''|escape:'html'}>" class="form-control color-picker" data-hex="true">
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <label class="tb-option-label" for="digit_theme"><{$smarty.const._TB_COUNTDOWN_THEME}></label>
            <select name="TDC[digit_theme]" id="digit_theme" class="form-select">
                <option value="black" <{if $digit_theme|default:'black' == 'black'}>selected<{/if}>><{$smarty.const._TB_COUNTDOWN_THEME_BLACK}></option>
                <option value="white" <{if $digit_theme|default:'black' == 'white'}>selected<{/if}>><{$smarty.const._TB_COUNTDOWN_THEME_WHITE}></option>
            </select>
        </div>
        <div class="col-sm-6 col-md-3 d-flex align-items-end">
            <div class="form-check mb-2">
                <input type="hidden" name="TDC[show_captions]" value="0">
                <input type="checkbox" class="form-check-input" name="TDC[show_captions]" id="show_captions" value="1" <{if $show_captions|default:'1' == '1'}>checked<{/if}>>
                <label class="form-check-label" for="show_captions"><{$smarty.const._TB_COUNTDOWN_SHOW_CAPTIONS}></label>
            </div>
        </div>
    </div>
</div>
