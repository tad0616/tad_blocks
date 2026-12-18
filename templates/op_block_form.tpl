<!-- 判斷目前使用者是否有：建立自訂區塊 -->
<{if $add_block|default:false}>
    <!-- 有權限時要做的事 -->
    <form method="post" action="index.php" id="block_setup" enctype="multipart/form-data">
        <div class="tb-page-header">
            <div class="tb-page-title-wrap">
                <{if $bid|default:false}>
                    <{if $visible=='1'}>
                        <a class="tb-status-toggle" href="ajax.php?op=change_newblock&bid=<{$bid|default:''}>&col=visible&val=0&XOOPS_TOKEN_REQUEST=<{$XOOPS_TOKEN_REQUEST|default:''|escape:'url'}>" aria-label="<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>" title="<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>"><img src="images/yes.gif" alt="<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>"></a>
                    <{else}>
                        <a class="tb-status-toggle" href="ajax.php?op=change_newblock&bid=<{$bid|default:''}>&col=visible&val=1&XOOPS_TOKEN_REQUEST=<{$XOOPS_TOKEN_REQUEST|default:''|escape:'url'}>" aria-label="<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>" title="<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>"><img src="images/no.gif" alt="<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>"></a>
                    <{/if}>
                    <h3 class="tb-page-title">
                        <{$smarty.const._MD_TAD_BLOCKS_MODIFY}> <{$title|default:''|escape:'html'}>
                    </h3>
                    <input type="hidden" name="type" value="<{$type|default:''}>">
                <{else}>
                    <h3 class="tb-page-title">
                        <label for="type" class="mb-0"><{$smarty.const._MD_TAD_BLOCKS_NEW}></label>
                    </h3>
                    <select name="type" id="type" class="form-select" style="width: auto; min-width: 14rem;" onchange="location.href='index.php?op=block_form&type='+this.value+''">
                        <{foreach from=$type_arr key=val item=txt}>
                            <option value="<{if $val === 0}><{else}><{$val|escape:'html'}><{/if}>" <{if ($type === '' && $val === 0) || $type === $val}>selected="selected"<{/if}>><{$txt|default:''}></option>
                        <{/foreach}>
                    </select>
                <{/if}>
            </div>
        </div>

        <div class="tb-panel">
            <div class="input-group">
                <label class="input-group-text" for="title"><{$smarty.const._MD_TAD_BLOCKS_TITLE}></label>
                <input type="text" class="form-control" name="TDC[title]" id="title" placeholder="<{$smarty.const._MD_TAD_BLOCKS_ADD_TITLE}>" value="<{if $title|default:false}><{$title|default:''|escape:'html'}><{else}><{$default.title|default:''|escape:'html'}><{/if}>">
            </div>
        </div>

        <div class="mb-4">
            <{if $type|default:false}>
                <{include file="$xoops_rootpath/modules/tad_blocks/type/`$type`/sub_type_form.tpl"}>
            <{else}>
                <{$editor|default:''}>
            <{/if}>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="tb-section-card">
                    <h4 class="tb-section-title">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        <{$smarty.const._MD_TAD_BLOCKS_POSITION}>
                    </h4>
                    <div class="tb-position-wrap">
                        <{if $theme_type|default:false}>
                            <{include file="$xoops_rootpath/modules/tad_blocks/templates/sub_position_`$theme_type`.tpl"}>
                        <{else}>
                            <{include file="$xoops_rootpath/modules/tad_blocks/templates/sub_position_theme_type_5.tpl"}>
                        <{/if}>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tb-section-card">
                    <h4 class="tb-section-title">
                        <i class="fa fa-sort-numeric-asc" aria-hidden="true"></i>
                        <label for="weight" class="mb-0"><{$smarty.const._MD_TAD_BLOCKS_SORT}></label>
                    </h4>
                    <input class="form-control mb-3" type="number" name="TDC[weight]" id="weight" value="<{$weight|default:''}>">

                    <h4 class="tb-section-title mt-3">
                        <i class="fa fa-desktop" aria-hidden="true"></i>
                        <{$smarty.const._MD_TAD_BLOCKS_DISPLAY}>
                    </h4>
                    <div>
                        <div class="form-check mb-2">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="TDC[display]" id="display_all" value="0" <{if $display!=-1}>checked<{/if}>>
                                <{$smarty.const._MD_TAD_BLOCKS_ALL_PAGES}>
                            </label>
                        </div>
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="TDC[display]" id="display_home" value="-1" <{if $display==-1}>checked<{/if}>>
                                <{$smarty.const._MD_TAD_BLOCKS_ONLY_HOME}>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tb-section-card">
                    <h4 class="tb-section-title">
                        <i class="fa fa-users" aria-hidden="true"></i>
                        <{$smarty.const._MD_TAD_BLOCKS_WHO_CAN_SEE}>
                    </h4>
                    <{$sel_grp|default:''}>
                </div>
            </div>
        </div>

        <div class="tb-form-actions">
            <input type="hidden" name="bid" value="<{$bid|default:''}>">
            <input type="hidden" name="bbid" value="<{$bbid|default:''}>">
            <input type="hidden" name="display" value="<{$display|default:0}>">
            <input type="hidden" name="op" value="block_save">
            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$XOOPS_TOKEN_REQUEST}>">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-floppy-o" aria-hidden="true"></i>
                <{$smarty.const._MD_TAD_BLOCKS_SAVE}>
            </button>
        </div>

    </form>
<{else}>
    <!-- 沒有權限時要做的事 -->
    <div class="alert alert-danger" role="alert">
        <{$smarty.const._MD_TAD_BLOCKS_NO_PERMISSION}>
    </div>
<{/if}>
