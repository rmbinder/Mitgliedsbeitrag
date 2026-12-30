{if $keepsAllData}
    <p>{$l10n->get('PLG_MEMBERSHIPFEE_UNINSTALLATION_DESC_KEEP_ALL')}</p>
{else}
    <p>{$l10n->get('PLG_MEMBERSHIPFEE_UNINSTALLATION_DESC')}</p>
{/if}

<div class="admidio-form-group admidio-form-custom-content row mb-3">
    <label class="col-sm-3 col-form-label"></label>
    <div class="col-sm-9">
        <div>
            <a class="btn btn-primary" id="open_uninstallation" href="{$open_uninstall}">
                <i class="bi bi-trash"></i>{$l10n->get('PLG_MEMBERSHIPFEE_UNINSTALLATION')}
            </a>
        </div>
    </div>
</div>
