<{$toolbar|default:''}>
<{$Bootstrap3EditableCode|default:''}>
<div class="mod-tad-blocks">
    <h2 class="visually-hidden"><{$smarty.const._MD_TADBLOCKS_BLOCKS}></h2>
    <{if $now_op|default:false}>
        <{include file="$xoops_rootpath/modules/tad_blocks/templates/op_`$now_op`.tpl"}>
    <{/if}>
</div>