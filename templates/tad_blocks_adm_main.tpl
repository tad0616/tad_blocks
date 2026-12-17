<div class="container-fluid mod-tad-blocks-admin">
    <div class="tb-page-header">
        <div>
            <h3 class="tb-page-title">
                <i class="fa fa-shield" aria-hidden="true"></i>
                <{$smarty.const._MA_TADBLOCKS_PERM_TITLE}>
            </h3>
            <p class="tb-page-subtitle"><{$smarty.const._MA_TADBLOCKS_PERM_DESC}></p>
        </div>
        <{if $module_id|default:0}>
            <div>
                <a href="<{$xoops_url}>/modules/system/admin.php?fct=preferences&amp;op=showmod&amp;mod=<{$module_id}>" class="btn btn-outline-dark">
                    <i class="fa fa-cog" aria-hidden="true"></i>
                    <{$smarty.const._PREFERENCES|default:'Preferences'}>
                </a>
            </div>
        <{/if}>
    </div>

    <div class="tb-panel">
        <div class="tb-perm-wrap">
            <{$permission_content|default:''}>
        </div>
    </div>
</div>
