<form {foreach $attributes as $attribute}
        {$attribute@key}="{$attribute}"
    {/foreach}>

    {if isset($elements['adm_csrf_token'])}
        {include 'sys-template-parts/form.input.tpl' data=$elements['adm_csrf_token']}
    {/if}

    <p>{$l10n->get('PLG_MEMBERSHIPFEE_UNINST_SECURITY_CHECK')}</p>

    {if $keepsAllData}
        <div class="alert alert-info" role="note">
            <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
            {$l10n->get('PLG_MEMBERSHIPFEE_UNINSTALLATION_DESC_KEEP_ALL')}
        </div>
    {/if}
               
    {include 'sys-template-parts/form.button.tpl' data=$elements['btn_exit']} 
    {include 'sys-template-parts/form.button.tpl' data=$elements['btn_continue']}
     
    <div class="form-alert" style="display: none;">&nbsp;</div>
</form>
