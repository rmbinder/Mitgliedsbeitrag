<?php
/**
 ***********************************************************************************************
 * Dieses Plugin generiert fuer aktive Mitglieder der aktuellen Organisation eine Mitgliedsnummer.
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 * 
 ***********************************************************************************************
 */

/**
 * ****************************************************************************
 * Parameters:
 *
 * mode : preview - preview of the new member numbers
 * save - save the new member numbers
 * print - preview fpr printing
 *
 * ***************************************************************************
 */
use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Utils\SecurityUtils;
use Admidio\UI\Component\DataTables;
use Admidio\UI\Presenter\FormPresenter;
use Admidio\UI\Presenter\PagePresenter;
use Admidio\Users\Entity\User;
use AdmidioPlugin\MembershipFee\Config\ConfigTable;
use AdmidioPlugin\MembershipFee\Service\Membernumbers;

try {
    require_once (__DIR__ . '/../../../system/common.php');
    require_once (__DIR__ . '/../src/common_function.php');

    // only authorized user are allowed to start this module
    if (! isUserAuthorized()) {
        throw new Exception('SYS_NO_RIGHTS');
    }

    // CSRF protection: reject the request if the token is missing or invalid
    checkCsrfToken();

    // Initialize and check the parameters
    $getMode = admFuncVariableIsValid($_GET, 'mode', 'string', array(
        'defaultValue' => 'preview',
        'validValues' => array(
            'preview',
            'save',
            'print'
        )
    ));

    $pPreferences = new ConfigTable();
    $pPreferences->read();

    // wurde der OK-Button in der Filter-Bar gedrückt?
    if (isset($_GET['btn_producemembernumber'])) {
        $getFormat = admFuncVariableIsValid($_GET, 'producemembernumber_format', 'string');
        $getFillGaps = isset($_GET['producemembernumber_fill_gaps']) ? 1 : 0;
    } else {
        $getFormat = $pPreferences->config['membernumber']['format'] ?? '';
        $getFillGaps = $pPreferences->config['membernumber']['fill_gaps'] ?? 0;
    }

    $getRoleSelection = admFuncVariableIsValid($_GET, 'producemembernumber_roleselection', 'array');
    // wenn alle Einträge in einer Rollenauswahl gelöscht wurden, wird ein Array mit einem leeren Eintrag übergeben
    // dies führt im weiteren Verlauf des Scripts zu Fehlern
    if (is_array($getRoleSelection)) {
        // deshalb leere Einträge löschen
        $getRoleSelection = array_filter($getRoleSelection);
    }

    // toDo beim ersten Aufruf des Scriptes
    if (strpos($gNavigation->getUrl(), 'membernumber.php') === false) {
        $_SESSION['pMembershipFee']['membernumber_user'] = array();
        $getRoleSelection = array_filter($pPreferences->config['role_selection_defaults']['membernumber']);
    }

    $tableId = 'table_' . $getMode . '_membernumber';

    // set headline of the script
    $headline = $gL10n->get('PLG_MEMBERSHIPFEE_PRODUCE_MEMBERNUMBER');

    // only the preview belongs to the navigation: a return to the save url would be a request without a CSRF token
    if ($getMode === 'preview') {
        $gNavigation->addUrl(CURRENT_URL, $headline);
    }

    // Default
    if ($getMode == 'preview') {
        $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-membernumber-preview');

        $page->setContentFullWidth();
        $page->setHeadline($headline);

        $form = new FormPresenter('membernumber_navbar_form', __DIR__ . '/../templates/common.navbar.plugin.membershipfee.tpl', SecurityUtils::encodeUrl(mbUrl('membernumber.php')), $page, array(
            'type' => 'navbar',
            'setFocus' => false
        ));

        $selectBoxEntriesAlleRollen = 'SELECT rol_id, rol_name, cat_name
          						 FROM ' . TBL_ROLES . '
    					   INNER JOIN ' . TBL_CATEGORIES . '
                                   ON cat_id = rol_cat_id
                                WHERE rol_valid   = true
                                  AND (  cat_org_id  = ' . $gCurrentOrgId . '
                                   OR cat_org_id IS NULL )
                             ORDER BY cat_sequence, rol_name';

        $form->addSelectBox('producemembernumber_roleselection', '', mbSelectBoxEntries($selectBoxEntriesAlleRollen), array(
            'defaultValue' => $getRoleSelection,
            'showContextDependentFirstEntry' => false,
            'helpTextId' => '<b>' . $gL10n->get('PLG_MEMBERSHIPFEE_ROLE_SELECTION') . '</b><br/><br/>' . $gL10n->get('PLG_MEMBERSHIPFEE_PRODUCE_MEMBERNUMBER_DESC2'),
            'multiselect' => true
        ));
        $form->addInput('producemembernumber_format', $gL10n->get('PLG_MEMBERSHIPFEE_FORMAT'), $getFormat, array(
            'helpTextId' => 'PLG_MEMBERSHIPFEE_FORMAT_DESC'
        ));
        $form->addCheckbox('producemembernumber_fill_gaps', $gL10n->get('PLG_MEMBERSHIPFEE_FILL_GAPS'), $getFillGaps, array(
            'helpTextId' => 'PLG_MEMBERSHIPFEE_FILL_GAPS_DESC'
        ));

        $form->addSubmitButton('btn_producemembernumber', $gL10n->get('SYS_OK'), array(
            'icon' => 'bi-calculator'
        ));

        $form->addToHtmlPage();

        $membernumbers = new Membernumbers($gDb);

        if ($membernumbers->isDoubleNumber()) {
            $gMessage->show($gL10n->get('PLG_MEMBERSHIPFEE_MEMBERNUMBER_ERROR', array(
                $membernumbers->isDoubleNumber()
            )));
            // --> EXIT
        }

        $membernumbers->readUserWithoutMembernumber($getRoleSelection);
        $membernumbers->separateFormatSegment($getFormat);
        $membernumbers->getMembernumber($getFillGaps);

        $_SESSION['pMembershipFee']['membernumber_format'] = $getFormat;
        $_SESSION['pMembershipFee']['membernumber_fill_gaps'] = $getFillGaps;

        $table = new DataTables($page, $tableId);

        $table->setRowsPerPage($gSettingsManager->getInt('groups_roles_members_per_page'));
        $table->setMessageIfNoRowsFound('PLG_MEMBERSHIPFEE_MEMBERNUMBER_NO_ASSIGN');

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
            $gL10n->get('SYS_LASTNAME'),
            $gL10n->get('SYS_FIRSTNAME'),
            $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERNUMBER_NEW')
        );

        $data['column_width'] = array(
            '25%',
            '25%',
            '50%'
        );

        if ($membernumbers->userWithoutMembernumberExist) {

            // save new membernumbers in session (for mode write and mode print)
            $_SESSION['pMembershipFee']['membernumber_user'] = $membernumbers->mUserWithoutMembernumber;

            $listRowNumber = 1;
            foreach ($membernumbers->mUserWithoutMembernumber as $memberdata) {
                $columnValues = array();

                $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['last_name']);
                $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['first_name']);
                $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['membernumber']);

                $data['rows'][] = array(
                    'id' => 'row-' . $listRowNumber,
                    'data' => $columnValues
                );

                ++ $listRowNumber;
            }
        }

        $form = new FormPresenter('membernumber_form', __DIR__ . '/../templates/membernumber.plugin.membershipfee.tpl', SecurityUtils::encodeUrl(mbUrl('membernumber.php'), array(
            'mode' => 'save'
        )), $page);

        $form->addSubmitButton('btn_next_page', $gL10n->get('SYS_SAVE'), array(
            'icon' => 'bi-check-lg',
            'class' => 'btn-primary'
        ));

        $table->createJavascript(count($data['rows']), count($data['headers']));
        $table->setColumnAlignByArray($data['column_align']);

        $smarty = $page->createSmartyObject();
        $smarty->assign('l10n', $gL10n);
        $smarty->assign('classTable', 'table table-sm table-hover');
        $smarty->assign('columnAlign', $data['column_align']);
        $smarty->assign('columnWidth', $data['column_width']);
        $smarty->assign('headers', $data['headers']);
        $smarty->assign('rows', $data['rows']);
        $smarty->assign('mode', $getMode);
        $smarty->assign('tableId', $tableId);

        $form->addToSmarty($smarty);
        $gCurrentSession->addFormObject($form);

        $htmlTable = $smarty->fetch(__DIR__ . '/../templates/membernumber.plugin.membershipfee.tpl');
        $page->addHtml($htmlTable);

        $page->show();
    } elseif ($getMode == 'save') {
        // changes data: only by POST with a valid token
        requireCsrfToken();

        $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-membernumber-save');

        $page->setContentFullWidth();
        $page->setHeadline($headline);

        $page->addPageFunctionsMenuItem('menu_item_print_view', $gL10n->get('SYS_PRINT_PREVIEW'), 'javascript:void(0);', 'bi-printer');

        $page->addJavascript('
    	$("#menu_item_print_view").click(function() {
            window.open("' . SecurityUtils::encodeUrl(mbUrl('membernumber.php'), array(
            'mode' => 'print'
        )) . '", "_blank");
        });', true);

        $table = new DataTables($page, $tableId);

        $table->setRowsPerPage($gSettingsManager->getInt('groups_roles_members_per_page'));
        $table->setMessageIfNoRowsFound('PLG_MEMBERSHIPFEE_MEMBERNUMBER_NO_ASSIGN');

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
            $gL10n->get('SYS_LASTNAME'),
            $gL10n->get('SYS_FIRSTNAME'),
            $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERNUMBER_NEW')
        );

        $data['column_width'] = array(
            '25%',
            '25%',
            '50%'
        );

        $user = new User($gDb, $gProfileFields);

        $changelogSuspend = checkCondSuspendHistory();
        if ($changelogSuspend) {
            $gSettingsManager->set('changelog_table_user_data', 0);
        }

        $listRowNumber = 1;
        foreach ($_SESSION['pMembershipFee']['membernumber_user'] as $memberdata) {
            $columnValues = array();
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['last_name']);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['first_name']);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['membernumber']);

            $data['rows'][] = array(
                'id' => 'row-' . $listRowNumber,
                'data' => $columnValues
            );

            ++ $listRowNumber;

            $user->readDataById($memberdata['usr_id']);
            $user->setValue('MEMBERNUMBER' . $gCurrentOrgId, $memberdata['membernumber']);

            if (checkCondSuspendNotificationsProfileChanges()) {
                $gChangeNotification->clearChanges($memberdata['usr_id']);
            }

            $user->save();
        }

        if ($changelogSuspend) {
            $gSettingsManager->set('changelog_table_user_data', 1);
        }

        // save the format string in database
        $pPreferences->config['membernumber']['format'] = $_SESSION['pMembershipFee']['membernumber_format'];
        $pPreferences->config['membernumber']['fill_gaps'] = $_SESSION['pMembershipFee']['membernumber_fill_gaps'];
        $pPreferences->save();

        $table->createJavascript(count($data['rows']), count($data['headers']));
        $table->setColumnAlignByArray($data['column_align']);

        $smarty = $page->createSmartyObject();
        $smarty->assign('l10n', $gL10n);
        $smarty->assign('classTable', 'table table-sm table-hover');
        $smarty->assign('columnAlign', $data['column_align']);
        $smarty->assign('columnWidth', $data['column_width']);
        $smarty->assign('headers', $data['headers']);
        $smarty->assign('rows', $data['rows']);
        $smarty->assign('mode', $getMode);
        $smarty->assign('tableId', $tableId);

        $htmlTable = $smarty->fetch(__DIR__ . '/../templates/membernumber.plugin.membershipfee.tpl');
        $page->addHtml($htmlTable);

        $page->show();
    } elseif ($getMode == 'print') {

        $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-membernumber-print');

        $page->setHeadline($headline);
        $page->setPrintMode();

        $table = new DataTables($page, $tableId);
        // $table->setRowsPerPage($gSettingsManager->getInt('groups_roles_members_per_page'));
        $table->setMessageIfNoRowsFound('PLG_MEMBERSHIPFEE_MEMBERNUMBER_NO_ASSIGN');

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
            $gL10n->get('SYS_LASTNAME'),
            $gL10n->get('SYS_FIRSTNAME'),
            $gL10n->get('PLG_MEMBERSHIPFEE_MEMBERNUMBER_NEW')
        );

        $data['column_width'] = array(
            '25%',
            '25%',
            '50%'
        );

        $listRowNumber = 1;

        foreach ($_SESSION['pMembershipFee']['membernumber_user'] as $memberdata) {
            $columnValues = array();
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['last_name']);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['first_name']);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['membernumber']);

            $data['rows'][] = array(
                'id' => 'row-' . $listRowNumber,
                'data' => $columnValues
            );

            ++ $listRowNumber;
        }

        $table->createJavascript(count($data['rows']), count($data['headers']));
        $table->setColumnAlignByArray($data['column_align']);

        $smarty = $page->createSmartyObject();
        $smarty->assign('l10n', $gL10n);
        $smarty->assign('classTable', 'table table-sm table-hover');
        $smarty->assign('columnAlign', $data['column_align']);
        $smarty->assign('columnWidth', $data['column_width']);
        $smarty->assign('headers', $data['headers']);
        $smarty->assign('rows', $data['rows']);
        $smarty->assign('mode', $getMode);
        $smarty->assign('tableId', $tableId);

        $htmlTable = $smarty->fetch(__DIR__ . '/../templates/membernumber.plugin.membershipfee.tpl');
        $page->addHtml($htmlTable);

        $page->show();
    }
} catch (Exception $e) {
    $gMessage->show($e->getMessage());
}

