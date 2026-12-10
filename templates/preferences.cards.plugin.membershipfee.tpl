<div class="mb-preferences">
    {foreach $mbCards as $card}
        <section class="card admidio-tabbed-field-group" id="mb_card_{$card.id}" aria-labelledby="mb_card_{$card.id}_title">
            <div class="card-header" id="mb_card_{$card.id}_title">
                <i class="bi {$card.icon} me-1" aria-hidden="true"></i>{$card.title}
            </div>
            <div class="card-body">
                {$card.html}
            </div>
        </section>
    {/foreach}
</div>
{literal}
<script>
    /* Kontodaten: bisherige Gläubiger-ID bzw. bisherigen Kontoinhaber für eine Mandatsänderung übernehmen */
    function cischieben() {
        $("input[type=text]#origci").val($("input[type=text]#ci").val());
        $("input[type=text]#ci").val("");
    }
    function creditorschieben() {
        $("input[type=text]#origcreditor").val($("input[type=text]#creditor").val());
        $("input[type=text]#creditor").val("");
    }
</script>
{/literal}
