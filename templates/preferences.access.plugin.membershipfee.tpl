<form {foreach $attributes as $attribute}
        {$attribute@key}="{$attribute}"
    {/foreach}>
    {include 'sys-template-parts/form.input.tpl' data=$elements['adm_csrf_token']}

    {include 'sys-template-parts/form.select.tpl' data=$elements['access_preferences']}
    {if isset($elements['access_child_organizations'])}
        {include 'sys-template-parts/form.checkbox.tpl' data=$elements['access_child_organizations']}
    {/if}
 
    {include 'sys-template-parts/form.button.tpl' data=$elements['adm_button_save_access']}
    <div class="form-alert" style="display: none;">&nbsp;</div>
</form>
{$javascript}
