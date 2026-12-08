<?php
/**
 ***********************************************************************************************
 * Detailled installation routine for the Admidio plugin Mitgliedsbeitrag / Membership fee
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 *
 * Parameters:
 *
 * mode         : start     - Startbildschirm anzeigen
 *                anlegen   - Fehlende Kategorien und Profilfelder anlegen
 *                soll_ist  - Anzeige des Soll/Ist-Vergleiches
 ***********************************************************************************************
 */
use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Utils\SecurityUtils;
use Admidio\UI\Component\DataTables;
use Admidio\UI\Presenter\FormPresenter;
use Admidio\UI\Presenter\PagePresenter;
use AdmidioPlugin\MembershipFee\Config\ConfigTable;
use AdmidioPlugin\MembershipFee\Service\Installation;

try {
    require_once (__DIR__ . '/../../../system/common.php');
    require_once (__DIR__ . '/../src/common_function.php');

    // only administrators are allowed to start this module
    if (! $gCurrentUser->isAdministrator()) {
        throw new Exception('SYS_NO_RIGHTS');
    }

    // CSRF protection: reject the request if the token is missing or invalid
    checkCsrfToken();

    // Initialize and check the parameters
    $getMode = admFuncVariableIsValid($_GET, 'mode', 'string', array(
        'defaultValue' => 'start',
        'validValues' => array(
            'start',
            'anlegen',
            'soll_ist'
        )
    ));

    $tableId = 'table_' . $getMode . '_install_db';

    if ($getMode == 'anlegen') {
        Installation::createMissingProfileFields();
    }

    $headline = $gL10n->get('PLG_MEMBERSHIPFEE_INSTALL_TITLE');

    if ($getMode === 'start' || $getMode === 'anlegen') // Default: start
    {
        $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-installation');

        $page->setContentFullWidth();
        $page->setHeadline($headline);

        $arr = Installation::checkDb();

        $table = new DataTables($page, $tableId);
        $table->setRowsPerPage($gSettingsManager->getInt('groups_roles_members_per_page'));

        // data array
        $data = array(
            'headers' => array(),
            'rows' => array(),
            'column_align' => array(),
            'column_width' => array()
        );

        $data['column_align'] = array(
            'left',
            'left',
            'center'
        );

        $data['headers'] = array(
            $gL10n->get('SYS_CATEGORY'),
            $gL10n->get('PLG_MEMBERSHIPFEE_PROFILE_FIELD'),
            $gL10n->get('PLG_MEMBERSHIPFEE_STATUS')
        );

        $data['column_width'] = array(
            '25%',
            '25%',
            '50%'
        );

        $leer = '&nbsp;';
        $strich = '- ';

        $listRowNumber = 0;

        $columnValues = array();
        $columnValues[] = $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERSHIP');
        $columnValues[] = $leer;
        $columnValues[] = ! (isset($arr['IST']['TBL_CATEGORIES']['Mitgliedschaft']['cat_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERNUMBER');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Mitgliedsnummer']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ACCESSION');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Beitritt']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERSHIP_FEE');
        $columnValues[] = $leer;
        $columnValues[] = ! (isset($arr['IST']['TBL_CATEGORIES']['Mitgliedsbeitrag']['cat_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('SYS_CONTRIBUTION');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Beitrag']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_PAID');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Bezahlt']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_CONTRIBUTORY_TEXT');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Beitragstext']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_SEQUENCETYPE');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Sequenztyp']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_DUEDATE');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Faelligkeitsdatum']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );
        $columnValues = array();
        $columnValues[] = $gL10n->get('PLG_MEMBERSHIPFEE_MANDATE');
        $columnValues[] = $leer;
        $columnValues[] = ! (isset($arr['IST']['TBL_CATEGORIES']['Mandat']['cat_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_MANDATEID');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Mandatsreferenz']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_MANDATEDATE');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Mandatsdatum']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ORIG_MANDATEID');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Orig_Mandatsreferenz']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $gL10n->get('PLG_MEMBERSHIPFEE_ACCOUNT_DATA');
        $columnValues[] = $leer;
        $columnValues[] = ! (isset($arr['IST']['TBL_CATEGORIES']['Kontodaten']['cat_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_IBAN');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['IBAN']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_BIC');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['BIC']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_BANK');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Bankname']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ACCOUNT_HOLDER');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Kontoinhaber']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_STREET');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberStrasse']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_POSTCODE');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberPLZ']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_CITY');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberOrt']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_EMAIL');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberEMail']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ORIG_DEBTOR_AGENT');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Orig_Debtor_Agent']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ORIG_IBAN');
        $columnValues[] = ! (isset($arr['IST']['TBL_USER_FIELDS']['Orig_IBAN']['usf_name'])) ? '<strong>' . $gL10n->get('PLG_MEMBERSHIPFEE_MISSING') . '</strong>' : $gL10n->get('PLG_MEMBERSHIPFEE_AVAILABLE');
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $form = new FormPresenter('installation_start_form', __DIR__ . '/../templates/install.db.plugin.membershipfee.tpl', '', $page);

        if ((! isset($arr['IST']['TBL_USER_FIELDS']['Beitritt']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Bezahlt']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Mitgliedsnummer']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Beitrag']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Beitragstext']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Faelligkeitsdatum']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['IBAN']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['BIC']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Bankname']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Kontoinhaber']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Sequenztyp']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Mandatsreferenz']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberStrasse']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberPLZ']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberOrt']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['KontoinhaberEMail']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Orig_Debtor_Agent']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Orig_IBAN']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Orig_Mandatsreferenz']['usf_name'])) || (! isset($arr['IST']['TBL_USER_FIELDS']['Mandatsdatum']['usf_name']))) {
            $form->addDescription('fields_should_be_created', $gL10n->get('PLG_MEMBERSHIPFEE_FIELDS_SHOULD_BE_CREATED'));

            $form->addButton('btnAnlegen', $gL10n->get('SYS_NEXT'), array(
                'icon' => 'bi-arrow-right-circle-fill',
                'link' => SecurityUtils::encodeUrl(mbUrl('install_db.php'), array(
                    'mode' => 'anlegen'
                )),
                'class' => 'btn-primary'
            ));

            $form->addButton('btnAbbrechen', $gL10n->get('PLG_MEMBERSHIPFEE_ABORT'), array(
                'icon' => 'bi-door-open',
                'link' => $gHomepage,
                'class' => 'btn-primary'
            ));
        } else {
            $pPreferences = new ConfigTable();
            $pPreferences->init(); // Konfigurationstabelle anlegen

            $form->addButton('btnSollIst', $gL10n->get('SYS_NEXT'), array(
                'icon' => 'bi-arrow-right-circle-fill',
                'link' => SecurityUtils::encodeUrl(mbUrl('install_db.php'), array(
                    'mode' => 'soll_ist'
                )),
                'class' => 'btn-primary'
            ));
        }

        $table->setColumnAlignByArray($data['column_align']);
        $smarty = $page->createSmartyObject();
        $smarty->assign('l10n', $gL10n);
        $smarty->assign('classTable', 'table table-condensed table-hover');
        $smarty->assign('columnAlign', $data['column_align']);
        $smarty->assign('columnWidth', $data['column_width']);
        $smarty->assign('headers', $data['headers']);
        $smarty->assign('rows', $data['rows']);
        $smarty->assign('mode', $getMode);
        $smarty->assign('tableId', $tableId);

        $form->addToSmarty($smarty);
        $gCurrentSession->addFormObject($form);

        $htmlTable = $smarty->fetch(__DIR__ . '/../templates/install.db.plugin.membershipfee.tpl');
        $page->addHtml($htmlTable);

        $page->show();
    } elseif ($getMode == 'soll_ist') {

        $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-installation_shall_is');

        $page->setContentFullWidth();
        $page->setHeadline($headline);

        $arr = Installation::checkDb();

        $leer = '&nbsp;';
        $strich = '- ';

        $table = new DataTables($page, $tableId);

        // data array
        $data = array(
            'headers' => array(),
            'rows' => array(),
            'column_align' => array(),
            'column_width' => array()
        );

        $data['column_align'] = array(
            'left',
            'left',
            'left',
            'left',
            'center ',
            'center',
            'center',
            'center',
            'center',
            'center',
            'center',
            'center'
        );

        $data['column_width'] = array(
            '10%',
            '10%',
            '10%',
            '10%',
            '10%',
            '10%',
            '5%',
            '5%',
            '5%',
            '5%',
            '5%',
            '5%'
        );

        $listRowNumber = 0;

        $columnValues = array();
        $columnValues[] = $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERSHIP');
        $columnValues = array_merge($columnValues, SollIstKategorie($arr, 'Mitgliedschaft'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'subheader' => true,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERNUMBER');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Mitgliedsnummer'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ACCESSION');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Beitritt'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERSHIP_FEE');
        $columnValues = array_merge($columnValues, SollIstKategorie($arr, 'Mitgliedsbeitrag'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'subheader' => true,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('SYS_CONTRIBUTION');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Beitrag'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_PAID');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Bezahlt'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_CONTRIBUTORY_TEXT');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Beitragstext'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_SEQUENCETYPE');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Sequenztyp'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_DUEDATE');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Faelligkeitsdatum'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $gL10n->get('PLG_MEMBERSHIPFEE_MANDATE');
        $columnValues = array_merge($columnValues, SollIstKategorie($arr, 'Mandat'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'subheader' => true,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_MANDATEID');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Mandatsreferenz'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_MANDATEDATE');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Mandatsdatum'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ORIG_MANDATEID');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Orig_Mandatsreferenz'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $gL10n->get('PLG_MEMBERSHIPFEE_ACCOUNT_DATA');
        $columnValues = array_merge($columnValues, SollIstKategorie($arr, 'Kontodaten'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'subheader' => true,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_IBAN');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'IBAN'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_BIC');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'BIC'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_BANK');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Bankname'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ACCOUNT_HOLDER');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Kontoinhaber'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_STREET');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'KontoinhaberStrasse'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_POSTCODE');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'KontoinhaberPLZ'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_CITY');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'KontoinhaberOrt'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_EMAIL');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'KontoinhaberEMail'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ORIG_DEBTOR_AGENT');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Orig_Debtor_Agent'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $columnValues = array();
        $columnValues[] = $leer;
        $columnValues[] = $strich . $gL10n->get('PLG_MEMBERSHIPFEE_ORIG_IBAN');
        $columnValues = array_merge($columnValues, SollIstProfilfeld($arr, 'Orig_IBAN'));
        $data['rows'][] = array(
            'id' => 'row-' . ++ $listRowNumber,
            'data' => $columnValues
        );

        $form = new FormPresenter('installation_soll_ist_form', __DIR__ . '/../templates/install.db.plugin.membershipfee.tpl', '', $page);

        $form->addButton('btnNext', $gL10n->get('SYS_NEXT'), array(
            'icon' => 'bi-arrow-right-circle-fill',
            'link' => SecurityUtils::encodeUrl(mbUrl('index.php')),
            'class' => 'btn-primary'
        ));

        $smarty = $page->createSmartyObject();
        $smarty->assign('l10n', $gL10n);
        $smarty->assign('classTable', 'table table-condensed table-hover');
        $smarty->assign('columnAlign', $data['column_align']);
        $smarty->assign('columnWidth', $data['column_width']);
        $smarty->assign('headers', $data['headers']);
        $smarty->assign('rows', $data['rows']);
        $smarty->assign('mode', $getMode);
        $smarty->assign('tableId', $tableId);
        $smarty->assign('biEye', '<i class="bi bi-eye-fill" data-bs-toggle="tooltip" title="' . $gL10n->get('ORG_FIELD_NOT_HIDDEN') . '"></i>/<i class="bi bi-eye-fill admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $gL10n->get('ORG_FIELD_HIDDEN') . '"></i>');
        $smarty->assign('biKey', '<i class="bi bi-key-fill" data-bs-toggle="tooltip" data-bs-html="true" title="' . $gL10n->get('ORG_FIELD_DISABLED', array(
            $gL10n->get('SYS_RIGHT_EDIT_USER')
        )) . '"></i>/<i class="bi bi-key-fill admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $gL10n->get('ORG_FIELD_NOT_DISABLED') . '"></i>');
        $smarty->assign('biAsterisk', '<i class="bi bi-asterisk" data-bs-toggle="tooltip" title="' . $gL10n->get('SYS_REQUIRED_INPUT') . '"></i>/<i class="bi bi-asterisk admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $gL10n->get('SYS_REQUIRED_INPUT') . ': ' . $gL10n->get('SYS_NO') . '"></i>');

        $form->addToSmarty($smarty);
        $gCurrentSession->addFormObject($form);

        $htmlTable = $smarty->fetch(__DIR__ . '/../templates/install.db.plugin.membershipfee.tpl');
        $page->addHtml($htmlTable);

        $page->show();
    }
} catch (Exception $e) {
    $gMessage->show($e->getMessage());
}

// Funktionen, die nur in diesem Script benoetigt werden

/**
 * Erzeugt die Texte fuer den Soll-Ist-Vergleich der Profilfelder
 *
 * @param array $arr
 * @param string $field
 * @return array $columnValues
 */
function SollIstProfilfeld($arr, $field)
{
    $columnValues = array();

    if ($arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_name_intern'] != $arr['IST']['TBL_USER_FIELDS'][$field]['usf_name_intern']) {
        $columnValues[] = '<strong>' . $arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_name_intern'] . '</strong>';
        $columnValues[] = '<strong>' . $arr['IST']['TBL_USER_FIELDS'][$field]['usf_name_intern'] . '</strong>';
    } else {
        $columnValues[] = $arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_name_intern'];
        $columnValues[] = $arr['IST']['TBL_USER_FIELDS'][$field]['usf_name_intern'];
    }

    if ($arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_type'] != $arr['IST']['TBL_USER_FIELDS'][$field]['usf_type']) {
        $columnValues[] = '<strong>' . $arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_type'] . '</strong>';
        $columnValues[] = '<strong>' . $arr['IST']['TBL_USER_FIELDS'][$field]['usf_type'] . '</strong>';
    } else {
        $columnValues[] = $arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_type'];
        $columnValues[] = $arr['IST']['TBL_USER_FIELDS'][$field]['usf_type'];
    }

    if ($arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_hidden'] == 1) {
        $columnValues[] = '<i class="bi bi-eye-fill admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('ORG_FIELD_HIDDEN') . '"></i>';
    } else {
        $columnValues[] = '<i class="bi bi-eye-fill" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('ORG_FIELD_NOT_HIDDEN') . '"></i>';
    }

    if ($arr['IST']['TBL_USER_FIELDS'][$field]['usf_hidden'] == 1) {
        $columnValues[] = '<i class="bi bi-eye-fill admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('ORG_FIELD_HIDDEN') . '"></i>';
    } else {
        $columnValues[] = '<i class="bi bi-eye-fill" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('ORG_FIELD_NOT_HIDDEN') . '"></i>';
    }

    if ($arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_disabled'] == 1) {
        $columnValues[] = '<i class="bi bi-key-fill" data-bs-toggle="tooltip" data-bs-html="true" title="' . $GLOBALS['gL10n']->get('ORG_FIELD_DISABLED', array(
            $GLOBALS['gL10n']->get('SYS_RIGHT_EDIT_USER')
        )) . '"></i>';
    } else {
        $columnValues[] = '<i class="bi bi-key-fill admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('ORG_FIELD_NOT_DISABLED') . '"></i>';
    }

    if ($arr['IST']['TBL_USER_FIELDS'][$field]['usf_disabled'] == 1) {
        $columnValues[] = '<i class="bi bi-key-fill" data-bs-toggle="tooltip" data-bs-html="true" title="' . $GLOBALS['gL10n']->get('ORG_FIELD_DISABLED', array(
            $GLOBALS['gL10n']->get('SYS_RIGHT_EDIT_USER')
        )) . '"></i>';
    } else {
        $columnValues[] = '<i class="bi bi-key-fill admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('ORG_FIELD_NOT_DISABLED') . '"></i>';
    }

    if ($arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_required_input'] == 1) {
        $columnValues[] = '<i class="bi bi-asterisk" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('SYS_YES') . '"></i>';
    } elseif ($arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_required_input'] == 2) {
        $columnValues[] = '<i class="bi bi-asterisk" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('SYS_ONLY_AT_REGISTRATION_AND_OWN_PROFILE') . '"></i>';
    } elseif ($arr['SOLL']['TBL_USER_FIELDS'][$field]['usf_required_input'] == 3) {
        $columnValues[] = '<i class="bi bi-asterisk" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('SYS_NOT_AT_REGISTRATION') . '"></i>';
    } else {
        $columnValues[] = '<i class="bi bi-asterisk admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('SYS_NO') . '"></i>';
    }

    if ($arr['IST']['TBL_USER_FIELDS'][$field]['usf_required_input'] == 1) {
        $columnValues[] = '<i class="bi bi-asterisk" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('SYS_YES') . '"></i>';
    } elseif ($arr['IST']['TBL_USER_FIELDS'][$field]['usf_required_input'] == 2) {
        $columnValues[] = '<i class="bi bi-asterisk" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('SYS_ONLY_AT_REGISTRATION_AND_OWN_PROFILE') . '"></i>';
    } elseif ($arr['IST']['TBL_USER_FIELDS'][$field]['usf_required_input'] == 3) {
        $columnValues[] = '<i class="bi bi-asterisk" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('SYS_NOT_AT_REGISTRATION') . '"></i>';
    } else {
        $columnValues[] = '<i class="bi bi-asterisk admidio-opacity-reduced" data-bs-toggle="tooltip" title="' . $GLOBALS['gL10n']->get('SYS_NO') . '"></i>';
    }

    return $columnValues;
}

/**
 * Erzeugt die Texte fuer den Soll-Ist-Vergleich der Kategorien
 *
 * @param array $arr
 * @param string $field
 * @return array $columnValues
 */
function SollIstKategorie($arr, $field)
{
    $columnValues = array();

    if ($arr['SOLL']['TBL_CATEGORIES'][$field]['cat_name_intern'] != $arr['IST']['TBL_CATEGORIES'][$field]['cat_name_intern']) {
        $columnValues[] = '&nbsp;';
        $columnValues[] = '<strong>' . $arr['SOLL']['TBL_CATEGORIES'][$field]['cat_name_intern'] . '</strong>';
        $columnValues[] = '<strong>' . $arr['IST']['TBL_CATEGORIES'][$field]['cat_name_intern'] . '</strong>';
        $columnValues[] = '&nbsp;';
    } else {
        $columnValues[] = '&nbsp;';
        $columnValues[] = $arr['SOLL']['TBL_CATEGORIES'][$field]['cat_name_intern'];
        $columnValues[] = $arr['IST']['TBL_CATEGORIES'][$field]['cat_name_intern'];
        $columnValues[] = '&nbsp;';
    }
    return $columnValues;
}
