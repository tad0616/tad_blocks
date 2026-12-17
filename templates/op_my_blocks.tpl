<div class="tb-page-header">
    <div class="tb-page-title-wrap">
        <h3 class="tb-page-title">
            <i class="fa fa-th-large" aria-hidden="true"></i>
            <{$smarty.const._MD_TAD_BLOCKS_MY_BLOCKS}>
        </h3>
        <span class="tb-count-badge">
            <{$my_blocks_count_label|default:''|escape:'html'}>
        </span>
    </div>
    <div>
        <a href="index.php?op=block_form" class="btn btn-primary">
            <i class="fa fa-plus" aria-hidden="true"></i>
            <{$smarty.const._MD_TAD_BLOCKS_ADD_BLOCK}>
        </a>
    </div>
</div>

<table
    class="table tb-clean-table"
    data-toggle="table"
    data-pagination="true"
    data-page-size="20"
    data-page-list="[10, 20, 50, 100, All]"
    data-search="true"
    data-mobile-responsive="true"
    data-sticky-header="true"
>
    <caption class="visually-hidden"><{$smarty.const._MD_TADBLOCKS_BLOCKS}></caption>
    <thead>
        <tr>
            <th scope="col" data-sortable="true"><{$smarty.const._MD_TAD_BLOCKS_TITLE}></th>
            <th scope="col" data-sortable="true"><{$smarty.const._MD_TAD_BLOCKS_TYPE}></th>
            <th scope="col" data-sortable="true"><{$smarty.const._MD_TAD_BLOCKS_POSITION}></th>
            <th scope="col" data-sortable="true"><{$smarty.const._MD_TAD_BLOCKS_DISPLAY}></th>
            <th scope="col" data-sortable="false"><{$smarty.const._TAD_FUNCTION}></th>
        </tr>
    </thead>
    <tbody>
        <{foreach from=$my_blocks key=i item=b}>
            <tr>
                <td>
                    <div class="tb-title-cell">
                        <{if $b.bid|default:false}>
                            <{if $b.visible=='1'}>
                                <a class="tb-status-toggle" href="ajax.php?op=change_newblock&bid=<{$b.bid}>&col=visible&val=0&XOOPS_TOKEN_REQUEST=<{$XOOPS_TOKEN_REQUEST|default:''|escape:'url'}>" aria-label="<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>" title="<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>"><img src="images/yes.gif" alt="<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>"></a>
                            <{else}>
                                <a class="tb-status-toggle" href="ajax.php?op=change_newblock&bid=<{$b.bid}>&col=visible&val=1&XOOPS_TOKEN_REQUEST=<{$XOOPS_TOKEN_REQUEST|default:''|escape:'url'}>" aria-label="<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>" title="<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>"><img src="images/no.gif" alt="<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>"></a>
                            <{/if}>
                            <span class="tb-id-badge"><{$b.bid}></span>
                            <span class="fw-semibold"><{$b.clean_title|escape:'html'}></span>
                            <{$b.tag}>
                            <{$b.pic}>
                        <{else}>
                            <span class="text-muted"><{$smarty.const._MD_TAD_BLOCKS_DELETED}> <{$b.bbid}> <{$smarty.const._MD_TAD_BLOCKS_CUSTOM_BLOCK}></span>
                        <{/if}>
                    </div>
                </td>
                <td>
                    <span class="tb-type-pill"><{$b.type|escape:'html'}></span>
                </td>
                <td><{$b.position|escape:'html'}><{$b.weight}></td>
                <td>
                    <{if $b.block.display.0|default:0 == -1}>
                        <span class="tb-display-pill tb-display-pill--home"><{$smarty.const._MD_TAD_BLOCKS_ONLY_HOME}></span>
                    <{else}>
                        <span class="tb-display-pill tb-display-pill--all"><{$smarty.const._MD_TAD_BLOCKS_ALL_PAGES}></span>
                    <{/if}>
                </td>
                <td>
                    <div class="tb-action-group">
                        <{if $b.bid|default:false}>
                            <a href="index.php?op=block_form&bid=<{$b.bid}>" class="btn btn-sm btn-warning" aria-label="<{$smarty.const._TAD_EDIT}> <{$b.clean_title|escape:'html'}>"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                            <a href="javascript:block_del(<{$b.bid}>)" class="btn btn-sm btn-danger" aria-label="<{$smarty.const._TAD_DEL}> <{$b.clean_title|escape:'html'}>"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                        <{else}>
                            <a href="index.php?op=block_form&bbid=<{$b.bbid}>" class="btn btn-sm btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                            <a href="javascript:block_del(<{$b.bbid}>)" class="btn btn-sm btn-danger" aria-label="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                        <{/if}>
                    </div>
                </td>
            </tr>
        <{/foreach}>
    </tbody>
</table>
