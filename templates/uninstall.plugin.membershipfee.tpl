<form {foreach $attributes as $attribute}
        {$attribute@key}="{$attribute}"
    {/foreach}>

    {if isset($elements['adm_csrf_token'])}
        {include 'sys-template-parts/form.input.tpl' data=$elements['adm_csrf_token']}
    {/if}

    <p>{$l10n->get('PLG_MEMBERSHIPFEE_UNINST_SECURITY_CHECK')}</p>
               
    {include 'sys-template-parts/form.button.tpl' data=$elements['btn_exit']} 
    {include 'sys-template-parts/form.button.tpl' data=$elements['btn_continue']}
     
    <div class="form-alert" style="display: none;">&nbsp;</div>
</form>
