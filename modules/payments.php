<?php
/**
 ***********************************************************************************************
 * Setzen eines Bezahlt-Datums fuer das Admidio-Plugin Mitgliedsbeitrag
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 *
 * Hinweis:   payments.php ist eine modifizierte members_assignment.php
 *
 * Parameters:
 *
 * mode                    : html        - Standardmodus zun Anzeigen einer html-Liste aller Benutzer mit Beitraegen
 *                           assign_date - Setzen eines Bezahlt-Datums
 *                           delete_date - Löschen eines Bezahlt-Datums
 *                           prepare     - eine einzelne Checkbox oder "Alle" wurde angeklickt 
 * usr_id                  : Id des Benutzers, fuer den das Bezahlt-Datum gesetzt wird
 * datum_neu               : das neue Bezahlt-Datum
 * mem_show                : 0 - (Default) Alle Benutzer anzeigen
 *                           1 - Nur Benutzer anzeigen, bei denen ein Bezahlt-Datum vorhanden ist
 *                           2 - Nur Benutzer anzeigen, bei denen kein Bezahlt-Datum vorhanden ist
 * payments_roleselection  : Array mit den gewählten Rollen (der Rollenauswahl) 
 ***********************************************************************************************
 */
use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Entity\Entity;
use Admidio\Infrastructure\Utils\SecurityUtils;
use Admidio\Roles\Entity\Role;
use Admidio\UI\Component\DataTables;
use Admidio\UI\Presenter\FormPresenter;
use Admidio\UI\Presenter\PagePresenter;
use Admidio\Users\Entity\User;
use AdmidioPlugin\MembershipFee\Config\ConfigTable;

try {
    require_once (__DIR__ . '/../../../system/common.php');
    require_once (__DIR__ . '/../src/common_function.php');

    // only authorized user are allowed to start this module
    if (! isUserAuthorized()) {
        throw new Exception('SYS_NO_RIGHTS');
    }

    // CSRF protection: reject the request if the token is missing or invalid
    checkCsrfToken();

    if (isset($_GET['mode']) && ($_GET['mode'] == 'assign_date' || $_GET['mode'] == 'delete_date' || $_GET['mode'] == 'prepare')) {
        // ajax mode then only show text if error occurs
        $gMessage->showTextOnly(true);
    }

    // Initialize and check the parameters
    $getMode = admFuncVariableIsValid($_GET, 'mode', 'string', array(
        'defaultValue' => 'html',
        'validValues' => array(
            'html',
            'assign_date',
            'delete_date',
            'prepare'
        )
    ));
    $getUserId = admFuncVariableIsValid($_GET, 'usr_id', 'numeric', array(
        'defaultValue' => 0,
        'directOutput' => true
    ));
    $getDatumNeu = admFuncVariableIsValid($_GET, 'datum_neu', 'date');
    $getChecked = admFuncVariableIsValid($_GET, 'checked', 'string');
    $getMembersShow = admFuncVariableIsValid($_GET, 'mem_show', 'numeric', array(
        'defaultValue' => 0
    ));

    $getRoleSelection = admFuncVariableIsValid($_GET, 'payments_roleselection', 'array');
    // wenn alle Einträge in einer Rollenauswahl gelöscht wurden, wird ein Array mit einem leeren Eintrag übergeben
    // dies führt im weiteren Verlauf des Scripts zu Fehlern
    if (is_array($getRoleSelection)) {
        // deshalb leere Einträge löschen
        $getRoleSelection = array_filter($getRoleSelection);
    }

    $pPreferences = new ConfigTable();
    $pPreferences->read();

    // toDo beim ersten Aufruf des Scriptes
    if (strpos($gNavigation->getUrl(), 'payments.php') === false) {
        $_SESSION['pMembershipFee']['checkedArray'] = array();
        $_SESSION['pMembershipFee']['selectAll'] = true;
        $getRoleSelection = array_filter($pPreferences->config['role_selection_defaults']['payments']);
    }

    $user = new User($gDb, $gProfileFields);
    $userField = new Entity($gDb, TBL_USER_FIELDS, 'usf');

    if ($getMode == 'assign_date') {
        // changes data: only by POST with a valid token
        requireCsrfToken();
        $ret_text = 'ERROR';

        if (count($_SESSION['pMembershipFee']['checkedArray']) === 0) {
            $ret_text = 'nothing_selected';
        } else {
            try {
                $workArray = $_SESSION['pMembershipFee']['checkedArray'];

                $changelogSuspend = checkCondSuspendHistory();
                if ($changelogSuspend) {
                    $gSettingsManager->set('changelog_table_user_data', 0);
                }

                foreach ($workArray as $userId => $dummy) {
                    $user->readDataById($userId);

                    // zuerst mal sehen, ob bei diesem user bereits ein BEZAHLT-Datum vorhanden ist
                    if (strlen($user->getValue('PAID' . $gCurrentOrgId)) === 0) {
                        // da kein BEZAHLT-Datum vorhanden ist, ein neues eintragen
                        $user->setValue('PAID' . $gCurrentOrgId, $getDatumNeu);

                        // wenn Lastschrifttyp noch nicht gesetzt ist: als Folgelastschrift kennzeichnen
                        // BEZAHLT bedeutet, es hat bereits eine Zahlung stattgefunden
                        // die naechste Zahlung kann nur eine Folgelastschrift sein
                        // Lastschrifttyp darf aber nur geaendert werden, wenn der Einzug per SEPA stattfand, also ein Faelligkeitsdatum vorhanden ist
                        if (strlen($user->getValue('SEQUENCETYPE' . $gCurrentOrgId)) === 0 && strlen($user->getValue('DUEDATE' . $gCurrentOrgId)) !== 0) {
                            $user->setValue('SEQUENCETYPE' . $gCurrentOrgId, 'RCUR');
                        }

                        // falls Daten von einer Mandatsaenderung vorhanden sind, diese loeschen
                        if (strlen($user->getValue('ORIG_MANDATEID' . $gCurrentOrgId)) !== 0) {
                            $user->setValue('ORIG_MANDATEID' . $gCurrentOrgId, '');
                        }
                        if (strlen($user->getValue('ORIG_IBAN')) !== 0) {
                            $user->setValue('ORIG_IBAN', '');
                        }
                        if (strlen($user->getValue('ORIG_DEBTOR_AGENT')) !== 0) {
                            $user->setValue('ORIG_DEBTOR_AGENT', '');
                        }

                        // das Faelligkeitsdatum loeschen (wird nicht mehr gebraucht, da ja bezahlt)
                        if (strlen($user->getValue('DUEDATE' . $gCurrentOrgId)) !== 0) {
                            $user->setValue('DUEDATE' . $gCurrentOrgId, '');
                        }

                        if (checkCondSuspendNotificationsProfileChanges()) {
                            $gChangeNotification->clearChanges($userId);
                        }

                        $user->save();
                    }
                    unset($_SESSION['pMembershipFee']['checkedArray'][$userId]);
                }

                if ($changelogSuspend) {
                    $gSettingsManager->set('changelog_table_user_data', 1);
                }

                $_SESSION['pMembershipFee']['selectAll'] = true;
                $ret_text = 'success';
            } catch (AdmException $e) {
                $e->showText();
            }
        }
        echo $ret_text;
    } elseif ($getMode == 'delete_date') {
        // changes data: only by POST with a valid token
        requireCsrfToken();
        $ret_text = 'ERROR';

        if (count($_SESSION['pMembershipFee']['checkedArray']) === 0) {
            $ret_text = 'nothing_selected';
        } else {
            try {
                $workArray = $_SESSION['pMembershipFee']['checkedArray'];

                $changelogMarker = false;
                if ($gSettingsManager->getInt('changelog_table_user_data') && $pPreferences->config['changelog']['suspend_history']) {
                    $gSettingsManager->set('changelog_table_user_data', 0);
                    $changelogMarker = true;
                }

                foreach ($workArray as $userId => $dummy) {
                    $user->readDataById($userId);

                    if (strlen($user->getValue('PAID' . $gCurrentOrgId)) > 0) {
                        // er hat bereits ein BEZAHLT-Datum, deshalb das vorhandene loeschen
                        $user->setValue('PAID' . $gCurrentOrgId, '');
                        $user->save();
                    }
                    unset($_SESSION['pMembershipFee']['checkedArray'][$userId]);
                }

                if ($changelogMarker) {
                    $gSettingsManager->set('changelog_table_user_data', 1);
                }

                $_SESSION['pMembershipFee']['selectAll'] = true;
                $ret_text = 'success';
            } catch (AdmException $e) {
                $e->showText();
            }
        }
        echo $ret_text;
    } else {
        $membersList = array();

        // pruefen, ob Eintraege in der Rollenauswahl bestehen
        if (is_array($getRoleSelection) && count($getRoleSelection) > 0) {
            // Rollenwahl ist vorhanden, deshalb Daten aufbereiten fuer list_members
            $membersListRols = array();
            $role = new Role($gDb);
            foreach ($getRoleSelection as $rol_id) {
                $role->readDataById((int) $rol_id);
                $membersListRols[$role->getValue('rol_name')] = 0;
            }
        } else {
            $membersListRols = 0;
        }

        $membersListFields = array_filter($pPreferences->config['columnconfig']['payments_fields']); // array_filter: löschen leerer Einträge, falls das Setup fehlgeschlagen ist

        $membersListSqlCondition = 'AND mem_usr_id IN (SELECT DISTINCT usr_id
        FROM ' . TBL_USERS . '
        LEFT JOIN ' . TBL_USER_DATA . ' AS paid
          ON paid.usd_usr_id = usr_id
         AND paid.usd_usf_id = ' . $gProfileFields->getProperty('PAID' . $gCurrentOrgId, 'usf_id') . '
        LEFT JOIN ' . TBL_USER_DATA . ' AS fee
          ON fee.usd_usr_id = usr_id
         AND fee.usd_usf_id = ' . $gProfileFields->getProperty('FEE' . $gCurrentOrgId, 'usf_id') . '
         		
        LEFT JOIN ' . TBL_MEMBERS . ' AS mem
          ON mem.mem_begin  <= \'' . DATE_NOW . '\'
         AND mem.mem_end     > \'' . DATE_NOW . '\'
         AND mem.mem_usr_id  = usr_id
         		
       WHERE fee.usd_value IS NOT NULL ';

        if ($getMembersShow == 1) // Nur Benutzer anzeigen, bei denen ein Bezahlt-Datum vorhanden ist
        {
            $membersListSqlCondition .= ' AND paid.usd_value IS NOT NULL ) ';
        } elseif ($getMembersShow == 2) // Nur Benutzer anzeigen, bei denen kein Bezahlt-Datum vorhanden ist
        {
            $membersListSqlCondition .= ' AND paid.usd_value IS NULL ) ';
        } else // Alle Benutzer anzeigen
        {
            $membersListSqlCondition .= ' ) ';
        }

        $membersList = list_members($membersListFields, $membersListRols, $membersListSqlCondition);

        if ($getMode == 'prepare') {
            // changes data: only by POST with a valid token
            requireCsrfToken();
            $ret_text = 'ERROR';
            if ($getUserId != 0) // ein einzelner User wurde selektiert
            {
                if ($getChecked == 'false') // der Haken wurde geloescht
                {
                    unset($_SESSION['pMembershipFee']['checkedArray'][$getUserId]);
                } elseif ($getChecked == 'true') // der Haken wurde gesetzt
                {
                    $_SESSION['pMembershipFee']['checkedArray'][$getUserId] = 'checked';
                }
                $ret_text = 'success';
            } else // "Alle" wurde angeklickt
            {
                foreach ($membersList as $member => $memberData) {

                    if ($_SESSION['pMembershipFee']['selectAll']) {
                        $_SESSION['pMembershipFee']['checkedArray'][$member] = 'checked';
                    } else {
                        unset($_SESSION['pMembershipFee']['checkedArray'][$member]);
                    }
                }
                $_SESSION['pMembershipFee']['selectAll'] = ! $_SESSION['pMembershipFee']['selectAll'];
                $ret_text = 'success';
            }
            echo $ret_text;
        } else {
            $headline = $gL10n->get('PLG_MEMBERSHIPFEE_CONTRIBUTION_PAYMENTS');

            $gNavigation->addUrl(CURRENT_URL, $headline);

            $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-payments');

            $page->setContentFullWidth();
            $page->setHeadline($headline);

            $form = new FormPresenter('payments_navbar_form', __DIR__ . '/../templates/common.navbar.plugin.membershipfee.tpl', SecurityUtils::encodeUrl(mbUrl('payments.php')), $page, array(
                'type' => 'navbar',
                'setFocus' => false
            ));

            $selectBoxEntries = array(
                '0' => $gL10n->get('SYS_SHOW_ALL_CONTACTS'),
                '1' => $gL10n->get('PLG_MEMBERSHIPFEE_WITH_PAID'),
                '2' => $gL10n->get('PLG_MEMBERSHIPFEE_WITHOUT_PAID')
            );

            $form->addSelectBox('mem_show', $gL10n->get('PLG_MEMBERSHIPFEE_FILTER'), $selectBoxEntries, array(
                'defaultValue' => $getMembersShow,
                'helpTextId' => 'PLG_MEMBERSHIPFEE_FILTER_DESC',
                'showContextDependentFirstEntry' => false
            ));

            $rols = beitragsrollen_einlesen();
            $sortArray = array();
            $selectBoxEntriesBeitragsrollen = array();

            foreach ($rols as $key => $data) {
                $selectBoxEntriesBeitragsrollen[$key] = array(
                    $key,
                    SecurityUtils::encodeHTML((string) $data['rolle']),
                    expand_rollentyp($data['rollentyp'])
                );
                $sortArray[$key] = expand_rollentyp($data['rollentyp']);
            }
            array_multisort($sortArray, SORT_ASC, $selectBoxEntriesBeitragsrollen);
            unset($sortArray);

            $form->addSelectBox('payments_roleselection', '', $selectBoxEntriesBeitragsrollen, array(
                'defaultValue' => $getRoleSelection,
                'showContextDependentFirstEntry' => false,
                'helpTextId' => '<b>' . $gL10n->get('PLG_MEMBERSHIPFEE_ROLE_SELECTION') . '</b><br/><br/>' . $gL10n->get('PLG_MEMBERSHIPFEE_PAYMENTS_ROLLQUERY_DESC'),
                'multiselect' => true
            ));

            $form->addSubmitButton('adm_button_send', $gL10n->get('SYS_OK'));

            $datumtemp = \DateTime::createFromFormat('Y-m-d', DATE_NOW);
            $datum = $datumtemp->format($gSettingsManager->getString('system_date'));
            $form->addInput('datum', $gL10n->get('PLG_MEMBERSHIPFEE_PAID_ON'), $datum, array(
                'type' => 'date',
                'helpTextId' => 'PLG_MEMBERSHIPFEE_PAID_DESC'
            ));

            $form->addButton('btn_save_date', $gL10n->get('PLG_MEMBERSHIPFEE_SAVE_DATE'), array(
                'icon' => 'bi-check-lg',
                'link' => 'javascript:assign_date()',
                'class' => 'btn-primary'
            ));

            $form->addButton('btn_delete_date', $gL10n->get('PLG_MEMBERSHIPFEE_DELETE_DATE'), array(
                'icon' => 'bi-trash',
                'link' => 'javascript:delete_date()',
                'class' => 'btn-primary'
            ));

            $form->addToHtmlPage();

            $page->addJavascript('

        function assign_date() {
            var datum = $("#datum").val();
            $.post("' . SecurityUtils::encodeUrl(mbUrl('payments.php'), array(
                'mode' => 'assign_date'
            )) . '&datum_neu=" + datum,
                {adm_csrf_token: "' . $gCurrentSession->getCsrfToken() . '"},
                function(data){
                    // check if error occurs
                    if(data == "nothing_selected") {
                        alert("' . $gL10n->get('PLG_MEMBERSHIPFEE_NOTHING_SELECTED') . '");
                        return false;
                    }
                    else if(data == "success") {
                        window.location.replace("' . SecurityUtils::encodeUrl(mbUrl('payments.php'), array(
                'payments_roleselection' => $getRoleSelection,
                'mem_show' => $getMembersShow
            )) . '");
                    }
                    else {
                        alert(data);
                        return false;
                    }
                    return true;
                }
            );
        }

        function delete_date() {
            $.post("' . SecurityUtils::encodeUrl(mbUrl('payments.php'), array(
                'mode' => 'delete_date'
            )) . '",
                {adm_csrf_token: "' . $gCurrentSession->getCsrfToken() . '"},
                function(data){
                    // check if error occurs
                    if(data == "nothing_selected") {
                        alert("' . $gL10n->get('PLG_MEMBERSHIPFEE_NOTHING_SELECTED') . '");
                        return false;
                    }
                    else if(data == "success") {
                        window.location.replace("' . SecurityUtils::encodeUrl(mbUrl('payments.php'), array(
                'payments_roleselection' => $getRoleSelection,
                'mem_show' => $getMembersShow
            )) . '");
                    }
                    else {
                        alert(data);
                        return false;
                    }
                    return true;
                }
            );
        }
        
        function select_all() {
            var mem_show = $("#mem_show").val();
            $.post("' . SecurityUtils::encodeUrl(mbUrl('payments.php'), array(
                'mode' => 'prepare'
            )) . '&mem_show=" + mem_show,
                {adm_csrf_token: "' . $gCurrentSession->getCsrfToken() . '"},
                function(data){
                    // check if error occurs
                    if(data == "success") {
                        window.location.replace("' . SecurityUtils::encodeUrl(mbUrl('payments.php'), array(
                'payments_roleselection' => $getRoleSelection,
                'mem_show' => $getMembersShow
            )) . '");
                    }
                    else {
                        alert(data);
                        return false;
                    }
                    return true;
                }
            );
        }
        ');

            $javascriptCode = '
        // Anzeige abhaengig vom gewaehlten Filter
        $("#mem_show").change(function () {
            if($(this).val().length > 0) {
                window.location.replace("' . SecurityUtils::encodeUrl(mbUrl('payments.php'), array(
                'payments_roleselection' => $getRoleSelection
            )) . '&mem_show="+$(this).val());
            }
        });
                                  
        // if checkbox of user is clicked then change data
        $("input[type=checkbox].memlist_checkbox").click(function(e){
            e.stopPropagation();
            var checkbox = $(this);
            var row_id = $(this).parent().parent().attr("id");
            var pos = row_id.search("-");
            var userid = row_id.substring(pos+1);
            var member_checked = $("input[type=checkbox]#member_"+userid).prop("checked");
      
            // change data in database
            $.post("' . SecurityUtils::encodeUrl(mbUrl('payments.php'), array(
                'mode' => 'prepare'
            )) . '&checked=" + member_checked + "&usr_id=" + userid,
                {adm_csrf_token: "' . $gCurrentSession->getCsrfToken() . '"},
                function(data){
                    // check if error occurs
                    if(data !== "success") {
                        alert(data);
                        return false;
                    }
                    return true;
                }
            );
        });
        ';

            $page->addJavascript($javascriptCode, true);

            $table = new DataTables($page, 'table_payments');

            $table->setRowsPerPage($gSettingsManager->getInt('groups_roles_members_per_page'));

            // data array
            $data = array(
                'headers' => array(),
                'rows' => array(),
                'column_align' => array()
            );

            // erste Spalte
            $data['column_align'][] = 'center';

            $data['headers'][] = '<a class="icon-text-link" href="javascript:select_all()">' . $gL10n->get('SYS_ALL') . '</a>';

            // alle weiteren Spalten

            // headlines for columns
            foreach ($membersList as $member => $memberData) {
                foreach ($memberData as $usfId => $dummy) {
                    if (! is_int($usfId)) {
                        continue;
                    }

                    // Find name of the field
                    $columnHeader = $gProfileFields->getPropertyById($usfId, 'usf_name');

                    if ($gProfileFields->getPropertyById($usfId, 'usf_type') === 'CHECKBOX' || $gProfileFields->getPropertyById($usfId, 'usf_name_intern') === 'GENDER') {
                        $data['column_align'][] = 'center';
                    } elseif ($gProfileFields->getPropertyById($usfId, 'usf_type') === 'NUMBER' || $gProfileFields->getPropertyById($usfId, 'usf_type') === 'DECIMAL') {
                        $data['column_align'][] = 'right';
                    } else {
                        $data['column_align'][] = 'left';
                    }
                    $data['headers'][] = $columnHeader;
                }
                break; // Abbruch nach dem ersten Mitglied, da nur die usfIds eines Mitglieds benoetigt werden um die headlines zu erzeugen
            }

            // user data
            foreach ($membersList as $member => $memberData) {

                $columnValues = array();

                if (array_key_exists($member, $_SESSION['pMembershipFee']['checkedArray'])) {
                    $content = '<input type="checkbox" id="member_' . $member . '" name="member_' . $member . '" checked="checked" class="memlist_checkbox memlist_member" /><b id="loadindicator_member_' . $member . '"></b>';
                } else {
                    $content = '<input type="checkbox" id="member_' . $member . '" name="member_' . $member . '" class="memlist_checkbox memlist_member" /><b id="loadindicator_member_' . $member . '"></b>';
                }
                $columnValues[] = $content;

                $user->readDataById($member);

                foreach ($memberData as $usfId => $content) {
                    if (! is_int($usfId)) {
                        continue;
                    }

                    // *****************************************************************/
                    // in some cases the content must have a special output format
                    // *****************************************************************/
                    if ($usfId === (int) $gProfileFields->getProperty('COUNTRY', 'usf_id')) {
                        $content = $gL10n->getCountryByCode($content);
                    }

                    $userField->readDataById($usfId);

                    $htmlValue = $gProfileFields->getHtmlValue($gProfileFields->getPropertyById($usfId, 'usf_name_intern'), $content, $user->getValue('usr_uuid'));

                    if (($usfId === (int) $gProfileFields->getProperty('LAST_NAME', 'usf_id') || $usfId === (int) $gProfileFields->getProperty('FIRST_NAME', 'usf_id'))) {
                        $columnValues[] = '<a href="' . SecurityUtils::encodeUrl(ADMIDIO_URL . FOLDER_MODULES . '/profile/profile.php', array(
                            'user_uuid' => $user->getValue('usr_uuid')
                        )) . '">' . $htmlValue . '</a>';
                    } elseif ($gProfileFields->getPropertyById($usfId, 'usf_type') === 'EMAIL' || $usfId === (int) $gProfileFields->getProperty('DEBTOR_EMAIL', 'usf_id')) {
                        $columnValues[] = getEmailLink($content, $user->getValue('usr_uuid'), $userField->getValue('usf_uuid')); // hier $content, nicht $htmlValue
                    } else {
                        $columnValues[] = $htmlValue;
                    }
                }
                $data['rows'][] = array(
                    'id' => 'row-' . $member,
                    'data' => $columnValues
                );
            } // end foreach user

            $table->createJavascript(count($data['rows']), count($data['headers']));
            $table->setColumnAlignByArray($data['column_align']);

            $smarty = $page->createSmartyObject();
            $smarty->assign('l10n', $gL10n);
            $smarty->assign('classTable', 'table table-sm table-hover');

            $smarty->assign('columnAlign', $data['column_align']);
            $smarty->assign('headers', $data['headers']);
            $smarty->assign('rows', $data['rows']);

            $htmlTable = $smarty->fetch(__DIR__ . '/../templates/payments.plugin.membershipfee.tpl');
            $page->addHtml($htmlTable);

            $page->show();
        }
    }
} catch (Exception $e) {
    $gMessage->show($e->getMessage());
}