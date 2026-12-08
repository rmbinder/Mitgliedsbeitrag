<div id="plugin-{$name}" class="admidio-plugin-content">
    <h3>{$l10n->get('PLG_MEMBERSHIPFEE_MEMBERSHIP_FEE')}</h3>

    {if !$valid_login}
        <p class="mb-0 text-body-secondary">{$l10n->get('PLG_MEMBERSHIPFEE_OVERVIEW_NOVALIDLOGIN')}</p>
    {elseif $overview_fee_free}
        <p class="mb-0"><i class="bi bi-gift text-success" aria-hidden="true"></i> {$l10n->get('PLG_MEMBERSHIPFEE_WIDGET_FEE_FREE')}</p>
    {elseif $overview_no_data != ''}
        <p class="mb-0 text-body-secondary">{$overview_no_data}</p>
    {else}
        <dl class="row mb-0">
            <dt class="col-6 col-sm-5 fw-normal text-body-secondary">{$l10n->get('PLG_MEMBERSHIPFEE_FEE')}</dt>
            <dd class="col-6 col-sm-7 fw-semibold">{$overview_fee}</dd>

            {if $overview_contributory_text != ''}
                <dt class="col-6 col-sm-5 fw-normal text-body-secondary">{$l10n->get('PLG_MEMBERSHIPFEE_CONTRIBUTORY_TEXT')}</dt>
                <dd class="col-6 col-sm-7 fw-semibold text-break">{$overview_contributory_text}</dd>
            {/if}

            <dt class="col-6 col-sm-5 fw-normal text-body-secondary">{$l10n->get('PLG_MEMBERSHIPFEE_WIDGET_PAYMENT_METHOD')}</dt>
            <dd class="col-6 col-sm-7 fw-semibold">
                {if $overview_direct_debit}
                    <i class="bi bi-bank" aria-hidden="true"></i> {$l10n->get('PLG_MEMBERSHIPFEE_WIDGET_DIRECT_DEBIT')}
                    <div class="small fw-normal text-body-secondary">{$l10n->get('PLG_MEMBERSHIPFEE_WIDGET_DIRECT_DEBIT_FROM', array($overview_iban_masked))}</div>
                {else}
                    <i class="bi bi-receipt" aria-hidden="true"></i> {$l10n->get('PLG_MEMBERSHIPFEE_WIDGET_TRANSFER')}
                {/if}
            </dd>

            <dt class="col-6 col-sm-5 fw-normal text-body-secondary">{$l10n->get('PLG_MEMBERSHIPFEE_PAID_ON')}</dt>
            <dd class="col-6 col-sm-7 fw-semibold">
                {if $overview_paid != ''}
                    <i class="bi bi-check-circle-fill text-success" aria-hidden="true"></i> {$overview_paid}
                {else}
                    <i class="bi bi-hourglass-split text-warning" aria-hidden="true"></i> &ndash;
                {/if}
            </dd>

            {if $overview_duedate != ''}
                <dt class="col-6 col-sm-5 fw-normal text-body-secondary">{if $overview_direct_debit}{$l10n->get('PLG_MEMBERSHIPFEE_WIDGET_DEBIT_DATE')}{else}{$l10n->get('PLG_MEMBERSHIPFEE_DUEDATE')}{/if}</dt>
                <dd class="col-6 col-sm-7 fw-semibold mb-0">{$overview_duedate}</dd>
            {/if}
        </dl>
    {/if}
</div>
