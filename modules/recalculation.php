<?php
/**
 ***********************************************************************************************
 * Neuberechnung der Mitgliedsbeitraege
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
 * mode :
 * preview - preview of the new fees
 * save - save the new fees
 * print - preview for printing
 *
 * ***************************************************************************
 */
use Admidio\Infrastructure\Exception;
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

    // Initialize and check the parameters
    $getMode = admFuncVariableIsValid($_GET, 'mode', 'string', array(
        'defaultValue' => 'preview',
        'validValues' => array(
            'preview',
            'save',
            'print'
        )
    ));

    $getRoleSelection = admFuncVariableIsValid($_GET, 'recalculation_roleselection', 'array');
    // wenn alle Einträge in einer Rollenauswahl gelöscht wurden, wird ein Array mit einem leeren Eintrag übergeben
    // dies führt im weiteren Verlauf des Scripts zu Fehlern
    if (is_array($getRoleSelection)) {
        // deshalb leere Einträge löschen
        $getRoleSelection = array_filter($getRoleSelection);
    }

    $getRecalcNotPaid = admFuncVariableIsValid($_GET, 'recalculation_notpaid', 'bool', array(
        'defaultValue' => FALSE
    ));
    $getRecalcMode = admFuncVariableIsValid($_GET, 'recalculation_mode', 'string', array(
        'defaultValue' => 'standard',
        'validValues' => array(
            'standard',
            'overwrite',
            'summation'
        )
    ));

    // Marker setzen, wenn ein Beitrag oder ein Beitragstext editiert wurden
    $recalc_edit = false;
    if (strpos($gNavigation->getUrl(), 'recalculation_edit.php')) {
        $gNavigation->deleteLastUrl();
        $recalc_edit = true;
    }

    $pPreferences = new ConfigTable();
    $pPreferences->read();

    // toDo beim ersten Aufruf des Scriptes
    if (strpos($gNavigation->getUrl(), 'recalculation.php') === false) {
        $_SESSION['pMembershipFee']['recalculation_user'] = array();
        $getRoleSelection = array_filter($pPreferences->config['role_selection_defaults']['recalculation']);
    }

    $tableId = 'table_' . $getMode . '_recalculation';

    $user = new User($gDb, $gProfileFields);

    $headline = $gL10n->get('PLG_MEMBERSHIPFEE_RECALCULATION');

    // only the preview belongs to the navigation: a return to the save url would be a request without a CSRF token
    if ($getMode === 'preview') {
        $gNavigation->addUrl(CURRENT_URL, $headline);
    }

    // Default
    if ($getMode == 'preview') {
        $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-recalculation-preview');

        $page->setContentFullWidth();
        $page->setHeadline($headline);

        $form = new FormPresenter('recalculation_navbar_form', __DIR__ . '/../templates/common.navbar.plugin.membershipfee.tpl', SecurityUtils::encodeUrl(mbUrl('recalculation.php')), $page, array(
            'type' => 'navbar',
            'setFocus' => false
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

        $form->addSelectBox('recalculation_roleselection', '', $selectBoxEntriesBeitragsrollen, array(
            'defaultValue' => $getRoleSelection,
            'showContextDependentFirstEntry' => false,
            'helpTextId' => '<b>' . $gL10n->get('PLG_MEMBERSHIPFEE_ROLE_SELECTION') . '</b><br/><br/>' . $gL10n->get('PLG_MEMBERSHIPFEE_RECALCULATION_ROLLQUERY_DESC'),
            'multiselect' => true
        ));

        $radioButtonEntries = array(
            'standard' => $gL10n->get('PLG_MEMBERSHIPFEE_DEFAULT'),
            'overwrite' => $gL10n->get('PLG_MEMBERSHIPFEE_OVERWRITE'),
            'summation' => $gL10n->get('PLG_MEMBERSHIPFEE_SUMMATION')
        );
        $form->addRadioButton('recalculation_mode', $gL10n->get('PLG_MEMBERSHIPFEE_MODE'), $radioButtonEntries, array(
            'defaultValue' => $getRecalcMode,
            'helpTextId' => $gL10n->get('PLG_MEMBERSHIPFEE_RECALCULATION_MODUS_DESC', array(
                'PLG_MEMBERSHIPFEE_DEFAULT',
                'PLG_MEMBERSHIPFEE_OVERWRITE',
                'PLG_MEMBERSHIPFEE_SUMMATION'
            ))
        ));

        $radioButtonEntries = array(
            FALSE => $gL10n->get('SYS_ALL'),
            TRUE => $gL10n->get('PLG_MEMBERSHIPFEE_RECALCULATION_NOT_PAID')
        );
        $form->addRadioButton('recalculation_notpaid', $gL10n->get('PLG_MEMBERSHIPFEE_RANGE'), $radioButtonEntries, array(
            'defaultValue' => $getRecalcNotPaid,
            'helpTextId' => $gL10n->get('PLG_MEMBERSHIPFEE_RECALCULATION_NOT_PAID_DESC', array(
                'SYS_ALL',
                'PLG_MEMBERSHIPFEE_RECALCULATION_NOT_PAID'
            ))
        ));

        $form->addSubmitButton('btn_recalculation', $gL10n->get('PLG_MEMBERSHIPFEE_RECALCULATION'), array(
            'icon' => 'bi-calculator'
        ));

        $form->addToHtmlPage();

        $members = array();
        $message = '';

        // anstelle eines Leerzeichens ist ein # in der $pPreferences->config gespeichert; # wird hier wieder ersetzt
        $text_token = ($pPreferences->config['Beitrag']['beitrag_text_token'] == '#') ? ' ' : $pPreferences->config['Beitrag']['beitrag_text_token'];

        $role_separator = ($pPreferences->config['Beitrag']['beitrag_role_separator'] != '') ? $pPreferences->config['Beitrag']['beitrag_role_separator'] : ' ';

        // alle Beitragsrollen einlesen
        $contributingRolls = beitragsrollen_einlesen('', array(
            'FIRST_NAME',
            'LAST_NAME',
            'IBAN',
            'DEBTOR'
        ));

        // pruefen, ob Eintraege in der Rollenauswahl bestehen
        if (is_array($getRoleSelection) && count($getRoleSelection) > 0) {
            // nicht gewaehlte Beitragsrollen im Array $contributingRolls loeschen
            foreach ($contributingRolls as $rol => $roldata) {
                if (! in_array($rol, $getRoleSelection)) {
                    unset($contributingRolls[$rol]);
                }
            }

            // Rollendaten aufbereiten fuer list_members()
            $selectionRolls = array();
            $role = new Role($gDb);
            foreach ($getRoleSelection as $rol) {
                $role->readDataById((int) $rol);
                $selectionRolls[$role->getValue('rol_name')] = 0;
            }
        } else {
            $selectionRolls = 0;
        }

        // eine Berechnung nur durchführen,
        // 1. beim ersten Aufruf des Scripts
        // 2. wenn der Button Neuberechnung gedrückt wurde
        // eine Neuberechnung darf nicht durchgeführt werden, wenn ein Beitrag oder ein Text editiert wurde (über recalculatiuon_edit.php)
        if (! $recalc_edit && (count($_SESSION['pMembershipFee']['recalculation_user']) === 0 || isset($_GET['btn_recalculation']))) {

            // diese Rollen durchlaufen und bei den Familienrollen eine Zahlungspflichtigen bestimmen
            foreach ($contributingRolls as $rol => $roldata) {
                // nur Familien
                if ($roldata['rollentyp'] == 'fam') {
                    // alle Mitglieder dieser Rolle durchlaufen und einen Zahlungspflichtigen bestimmen
                    // 1. Durchlauf: das erste Mitglied mit IBAN bestimmen; hat niemand eine IBAN, zahlt das erste Mitglied
                    foreach ($roldata['members'] as $key => $data) {
                        if (! isset($contributingRolls[$rol]['has_to_pay'])) {
                            $contributingRolls[$rol]['has_to_pay'] = $key;
                        }

                        if (strlen($data['IBAN']) !== 0) {
                            $contributingRolls[$rol]['has_to_pay'] = $key;
                            break;
                        }
                    }
                    // alle Mitglieder dieser Rolle durchlaufen und einen Zahlungspflichtigen bestimmen
                    // 2. Durchlauf: gibt es einen Rollenleiter, dann den Zahlungspflichtigen ueberschreiben, da hoeherwertiger
                    foreach ($roldata['members'] as $key => $data) {
                        if (isGroupLeader($key, $rol)) {
                            $contributingRolls[$rol]['has_to_pay'] = $key;
                            break;
                        }
                    }
                }
            }

            // alle aktiven Mitglieder einlesen
            $members = list_members(array(
                'FIRST_NAME',
                'LAST_NAME',
                'FEE' . $gCurrentOrgId,
                'CONTRIBUTORY_TEXT' . $gCurrentOrgId,
                'PAID' . $gCurrentOrgId,
                'ACCESSION' . $gCurrentOrgId,
                'DEBTOR'
            ), $selectionRolls);

            // alle Mitglieder durchlaufen und aufgrund von Rollenzugehoerigkeiten die Beitraege bestimmen
            foreach ($members as $member => $memberdata) {
                $members[$member]['FEE_NEW'] = 0;
                $members[$member]['CONTRIBUTORY_TEXT_NEW'] = '';

                foreach ($contributingRolls as $rol => $roldata) {
                    $rolDescription = ' ';
                    if ($roldata['rol_description'] != '') {
                        $rolDescription = $role_separator . $roldata['rol_description'] . ' ';
                    }

                    // alle Rollen, außer Familienrollen
                    if (($roldata['rollentyp'] != 'fam') && (array_key_exists($member, $roldata['members']))) {
                        // anteilige Beitragsberechnung (Beginn)
                        if ($pPreferences->config['Beitrag']['beitrag_anteilig'] == true) // anhand des Beginns einer Rollenzugehörigkeit
                        {
                            $time_begin = strtotime((string) $roldata['members'][$member]['mem_begin']);
                        } else // anhand des Beitrittsdatums
                        {
                            $time_begin = strtotime($members[$member]['ACCESSION' . $gCurrentOrgId]);
                        }

                        // anteilige Beitragsberechnung anhand des Endes einer Rollenzugehörigkeit
                        // Info: da es das Feld "Austrittsdatum" nicht gibt, kann nur das Ende einer Rollenzugehörigkeit verarbeitet werden

                        // das Standarddatum '9999-12-31' kann auf einigen Systemen nicht verarbeitet werden
                        if ($roldata['members'][$member]['mem_end'] == '9999-12-31') {
                            $time_end = strtotime('2038-01-19');
                        } else {
                            $time_end = strtotime((string) $roldata['members'][$member]['mem_end']);
                        }

                        // Beitragsberechnung nur, wenn das Mitglied im aktuellen Jahr eingetreten ist. Geprüft wird aber im Prinzip nur das Beitrittsdatum
                        // Beginn einer Rollenzugehörigkeit wird nicht ausgewertet, da Mitglieder mit zukünftigen Rollenmitgliedschaften sowieso nicht eingelesen wurden
                        if ($time_begin < strtotime((date('Y') + 1) . '-01-01')) {

                            // anteiligen Beitrag berechnen, falls das Mitglied im aktuellen Jahr ein- oder ausgetreten ist
                            // && Beitragszeitraum (cost_period) darf nicht "Einmalig" (-1) sein
                            // && Beitragszeitraum (cost_period) darf nicht "Jaehrlich" (1) sein
                            if ((strtotime(date('Y') . '-01-01') < $time_begin || $time_end < strtotime(date('Y') . '-12-31')) && ($roldata['rol_cost_period'] != - 1) && ($roldata['rol_cost_period'] != 1)) {

                                if (strtotime(date('Y') . '-01-01') < $time_begin) {
                                    $month_begin = date('n', $time_begin);
                                } else {
                                    $month_begin = 1;
                                }
                                if (strtotime(date('Y') . '-12-31') > $time_end) {
                                    $month_end = date('n', $time_end);
                                } else {
                                    $month_end = 12;
                                }

                                $segment_begin = ceil($month_begin * $roldata['rol_cost_period'] / 12);
                                $segment_end = ceil($month_end * $roldata['rol_cost_period'] / 12);

                                $members[$member]['FEE_NEW'] += ($segment_end - $segment_begin + 1) * $roldata['rol_cost'] / $roldata['rol_cost_period'];
                                $members[$member]['CONTRIBUTORY_TEXT_NEW'] .= $rolDescription;

                                if ($pPreferences->config['Beitrag']['beitrag_suffix'] != '') {
                                    $members[$member]['CONTRIBUTORY_TEXT_NEW'] .= ' ' . $pPreferences->config['Beitrag']['beitrag_suffix'] . ' ';
                                }
                                // nur einmal soll beitrag_suffix angezeigt werden, wenn aber rol_description leer ist,
                                // wird es mehrfach hintereinander mit vielen Leerzeichen dazwischen angefuegt, deshalb ersetzen
                                // zuerst zwei aufeinanderfolgende Leerzeichen durch ein Leerzeichen ersetzen
                                // $members[$member]['CONTRIBUTORY_TEXT_NEW'] = str_replace(' ', ' ', $members[$member]['CONTRIBUTORY_TEXT_NEW']); //toDo testen
                                // jetzt mehrfache beitrag_suffix loeschen
                                $members[$member]['CONTRIBUTORY_TEXT_NEW'] = str_replace($pPreferences->config['Beitrag']['beitrag_suffix'] . ' ' . $pPreferences->config['Beitrag']['beitrag_suffix'], $pPreferences->config['Beitrag']['beitrag_suffix'], $members[$member]['CONTRIBUTORY_TEXT_NEW']);
                            } else // keine anteilige Berechnung
                            {
                                $members[$member]['FEE_NEW'] += $roldata['rol_cost'];
                                $members[$member]['CONTRIBUTORY_TEXT_NEW'] .= $rolDescription;
                            }
                        }
                    }
                }

                // wenn definiert: Beitragstext mit dem Namen des Benutzers
                if (($pPreferences->config['Beitrag']['beitrag_textmitnam'] == true) && ($members[$member]['FEE_NEW'] != 0) && ! (($members[$member]['LAST_NAME'] . ' ' . $members[$member]['FIRST_NAME'] == $members[$member]['DEBTOR']) || ($members[$member]['FIRST_NAME'] . ' ' . $members[$member]['LAST_NAME'] == $members[$member]['DEBTOR']) || (empty($members[$member]['DEBTOR'])))) {
                    $members[$member]['CONTRIBUTORY_TEXT_NEW'] .= $text_token . $members[$member]['LAST_NAME'] . ' ' . $members[$member]['FIRST_NAME'] . $text_token;
                }
            }

            // alle Rollen und deren Mitglieder durchlaufen und die Beitraege eines Mitglieds,
            // das zudem ein Familienmitglied ist, dem Zahlungspflichtigen der Familie zugeschlagen
            foreach ($contributingRolls as $rol => $roldata) {
                $rolDescription = ' ';
                if ($roldata['rol_description'] != '') {
                    $rolDescription = $role_separator . $roldata['rol_description'] . ' ';
                }

                // nur Rollen mit dem Praefix einer Familie && die Familienrolle muß Mitglieder aufweisen
                if (($roldata['rollentyp'] == 'fam') && (count($roldata['members']) > 0)) {
                    // wenn definiert: Beitragstext mit allen Familienmitgliedern
                    if ($pPreferences->config['Beitrag']['beitrag_textmitfam'] == true) {
                        $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] .= ' ';
                        foreach ($roldata['members'] as $member => $memberdata) {
                            $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] .= $text_token . $members[$member]['LAST_NAME'] . ' ' . $members[$member]['FIRST_NAME'];
                        }
                        $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] .= $text_token . ' ';
                    }

                    // alle Mitglieder dieser Rolle durchlaufen und die Beitraege der Mitglieder dem Zahlungspflichtigen zuordnen
                    foreach ($roldata['members'] as $member => $memberdata) {
                        // nicht beim Zahlungspflichtigen selber und auch nur, wenn ein Zusatzbeitrag beim Mitglied errechnet wurde
                        if (($roldata['has_to_pay'] != $member) && ($members[$member]['FEE_NEW'] > 0)) {
                            $members[$roldata['has_to_pay']]['FEE_NEW'] += $members[$member]['FEE_NEW'];
                            $members[$member]['FEE_NEW'] = 0;
                            $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] .= $members[$member]['CONTRIBUTORY_TEXT_NEW'] . ' ';

                            // wenn nicht definiert: Beitragstext mit allen Familienmitgliedern, trotzdem Name und Vorname anfuegen
                            if (! $pPreferences->config['Beitrag']['beitrag_textmitnam']) {
                                $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] .= $text_token . $memberdata['LAST_NAME'] . ' ' . $memberdata['FIRST_NAME'] . $text_token . ' ';
                            }
                            $members[$member]['CONTRIBUTORY_TEXT_NEW'] = '';
                        }
                    }

                    // ist diese Familienrolle als Multiplikatorrolle definiert?
                    if (in_array($rol, $pPreferences->config['multiplier']['roles'])) {
                        $members[$roldata['has_to_pay']]['FEE_NEW'] = $members[$roldata['has_to_pay']]['FEE_NEW'] * $roldata['rol_cost'] / 100;
                        $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] = $rolDescription . $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] . ' ';
                    } else {
                        if ($pPreferences->config['Beitrag']['beitrag_anteilig'] == true) // anteilige Beitragsberechnung anhand des Beginns einer Rollenzugehörigkeit
                        {
                            $time_begin = strtotime($roldata['members'][$roldata['has_to_pay']]['mem_begin']);
                        } else // anteilige Betragsberechnung anhand des Beitrittsdatums
                        {
                            $time_begin = strtotime($members[$roldata['has_to_pay']]['ACCESSION' . $gCurrentOrgId]);
                        }

                        // beim Austritt zählt das Ende der Rollenmitgliedschaft des Zahlungspflichtigen
                        // das Standarddatum '9999-12-31' kann auf einigen Systemen nicht verarbeitet werden
                        if ($roldata['members'][$roldata['has_to_pay']]['mem_end'] == '9999-12-31') {
                            $time_end = strtotime('2038-01-19');
                        } else {
                            $time_end = strtotime($roldata['members'][$roldata['has_to_pay']]['mem_end']);
                        }

                        // Beitragsberechnung nur, wenn das Mitglied im aktuellen Jahr eingetreten ist. Geprüft wird aber im Prinzip nur das Beitrittsdatum
                        // Beginn einer Rollenzugehörigkeit wird nicht ausgewertet, da Mitglieder mit zukünftigen Rollenmitgliedschaften sowieso nicht eingelesen wurden
                        if ($time_begin < strtotime((date('Y') + 1) . '-01-01')) {

                            // anteiligen Beitrag berechnen, falls das Mitglied (in diesem Fall der Zahlungspflichtige der Familienrolle) im aktuellen Jahr ein- oder ausgetreten ist
                            // && Beitragszeitraum (cost_period) darf nicht "Einmalig" (-1) sein
                            // && Beitragszeitraum (cost_period) darf nicht "Jaehrlich" (1) sein
                            if ((strtotime(date('Y') . '-01-01') < $time_begin || $time_end < strtotime(date('Y') . '-12-31')) && ($roldata['rol_cost_period'] != - 1) && ($roldata['rol_cost_period'] != 1)) {

                                if (strtotime(date('Y') . '-01-01') < $time_begin) {
                                    $month_begin = date('n', $time_begin);
                                } else {
                                    $month_begin = 1;
                                }
                                if (strtotime(date('Y') . '-12-31') > $time_end) {
                                    $month_end = date('n', $time_end);
                                } else {
                                    $month_end = 12;
                                }

                                $segment_begin = ceil($month_begin * $roldata['rol_cost_period'] / 12);
                                $segment_end = ceil($month_end * $roldata['rol_cost_period'] / 12);

                                $members[$roldata['has_to_pay']]['FEE_NEW'] += ($segment_end - $segment_begin + 1) * $roldata['rol_cost'] / $roldata['rol_cost_period'];
                                $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] = $rolDescription . $pPreferences->config['Beitrag']['beitrag_suffix'] . ' ' . $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] . ' ';
                            } else {
                                $members[$roldata['has_to_pay']]['FEE_NEW'] += $roldata['rol_cost'];
                                $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] = $rolDescription . $members[$roldata['has_to_pay']]['CONTRIBUTORY_TEXT_NEW'] . ' ';
                            }
                        }
                    }
                }
            }

            foreach ($members as $member => $memberdata) {
                // letzte Datenaufbereitung (aufsummieren, ueberschreiben, runden...)
                if ((empty($members[$member]['FEE' . $gCurrentOrgId]) || (! (empty($members[$member]['FEE' . $gCurrentOrgId])) && (($getRecalcMode == 'overwrite') || ($getRecalcMode == 'summation')))) && (! $getRecalcNotPaid || $getRecalcNotPaid && $members[$member]['PAID' . $gCurrentOrgId] == '') && ($members[$member]['FEE_NEW'] > $pPreferences->config['Beitrag']['beitrag_mindestbetrag'])) {

                    // wenn vorhanden, dann das erste $role_separator entfernen
                    // Bsp: SV Musterverein +Jahresbeitrag+Spartenbeitrag soll sein SV Musterverein Jahresbeitrag+Spartenbeitrag
                    if (substr($members[$member]['CONTRIBUTORY_TEXT_NEW'], 0, strlen($role_separator)) == $role_separator) {
                        $members[$member]['CONTRIBUTORY_TEXT_NEW'] = substr($members[$member]['CONTRIBUTORY_TEXT_NEW'], strlen($role_separator));
                    }

                    $members[$member]['CONTRIBUTORY_TEXT_NEW'] = $pPreferences->config['Beitrag']['beitrag_prefix'] . ' ' . $members[$member]['CONTRIBUTORY_TEXT_NEW'] . ' ';

                    // alle Beitraege auf 2 Nachkommastellen runden
                    $members[$member]['FEE_NEW'] = round($members[$member]['FEE_NEW'], 2);

                    // ggf. abrunden
                    if ($pPreferences->config['Beitrag']['beitrag_abrunden'] == true) {
                        $members[$member]['FEE_NEW'] = floor($members[$member]['FEE_NEW']);
                    }

                    // if (isset($_POST['recalculation_modus']) && $_POST['recalculation_modus'] == 'summation') {
                    if ($getRecalcMode == 'summation') {
                        $members[$member]['FEE_NEW'] += (float) $members[$member]['FEE' . $gCurrentOrgId];
                        $members[$member]['CONTRIBUTORY_TEXT_NEW'] .= ' ' . $members[$member]['CONTRIBUTORY_TEXT' . $gCurrentOrgId] . ' ';
                    }

                    // fuehrende und nachfolgene Leerstellen im Beitragstext loeschen
                    $members[$member]['CONTRIBUTORY_TEXT_NEW'] = trim($members[$member]['CONTRIBUTORY_TEXT_NEW']);
                    // zwei aufeinanderfolgende Leerzeichen durch ein Leerzeichen ersetzen
                    $members[$member]['CONTRIBUTORY_TEXT_NEW'] = str_replace('  ', ' ', $members[$member]['CONTRIBUTORY_TEXT_NEW']);
                } else {
                    unset($members[$member]); // wenn kein neuer Beitrag errechnet wurde, dann dieses Mitglied in der Liste loeschen
                }
            }
            // save members in session (for mode write and mode print)
            $_SESSION['pMembershipFee']['recalculation_user'] = $members;
        }

        $table = new DataTables($page, $tableId);

        $table->setRowsPerPage($gSettingsManager->getInt('groups_roles_members_per_page'));
        $table->setMessageIfNoRowsFound('PLG_MEMBERSHIPFEE_RECALCULATION_NO_DATA');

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
            'center',
            'center',
            'center',
            'center'
        );

        $data['headers'] = array(
            $gL10n->get('SYS_LASTNAME'),
            $gL10n->get('SYS_FIRSTNAME'),
            $gL10n->get('PLG_MEMBERSHIPFEE_FEE_NEW'),
            $gL10n->get('PLG_MEMBERSHIPFEE_CONTRIBUTORY_TEXT_NEW'),
            $gL10n->get('PLG_MEMBERSHIPFEE_FEE_PREVIOUS'),
            $gL10n->get('PLG_MEMBERSHIPFEE_CONTRIBUTORY_TEXT_PREVIOUS')
        );

        $data['column_width'] = array(
            '10%',
            '10%',
            '15%',
            '25%',
            '15%',
            '25%'
        );

        $listRowNumber = 1;
        foreach ($_SESSION['pMembershipFee']['recalculation_user'] as $member => $memberdata) {
            $user->readDataById($member);

            $columnValues = array();
            $columnValues[] = '<a href="' . SecurityUtils::encodeUrl(ADMIDIO_URL . FOLDER_MODULES . '/profile/profile.php', array(
                'user_uuid' => $user->getValue('usr_uuid')
            )) . '">' . SecurityUtils::encodeHTML((string) $memberdata['LAST_NAME']) . '</a>';
            $columnValues[] = '<a href="' . SecurityUtils::encodeUrl(ADMIDIO_URL . FOLDER_MODULES . '/profile/profile.php', array(
                'user_uuid' => $user->getValue('usr_uuid')
            )) . '">' . SecurityUtils::encodeHTML((string) $memberdata['FIRST_NAME']) . '</a>';
            $columnValues[] = '
                <a class="openPopup" href="javascript:void(0);" data-href="' . SecurityUtils::encodeUrl(mbUrl('recalculation_edit.php'), array(
                'user_id' => $member
            )) . '">' . '
                    ' . SecurityUtils::encodeHTML((string) $memberdata['FEE_NEW']) . '
                </a>';
            $columnValues[] = '
                <a class="openPopup" href="javascript:void(0);" data-href="' . SecurityUtils::encodeUrl(mbUrl('recalculation_edit.php'), array(
                'user_id' => $member
            )) . '">' . '
                    ' . SecurityUtils::encodeHTML((string) $memberdata['CONTRIBUTORY_TEXT_NEW']) . '
                </a>';
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['FEE' . $gCurrentOrgId]);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['CONTRIBUTORY_TEXT' . $gCurrentOrgId]);

            $data['rows'][] = array(
                'id' => 'row-' . $listRowNumber,
                'data' => $columnValues
            );

            ++ $listRowNumber;
        }

        $form = new FormPresenter('recalculation_form', __DIR__ . '/../templates/recalculation.plugin.membershipfee.tpl', SecurityUtils::encodeUrl(mbUrl('recalculation.php'), array(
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

        $htmlTable = $smarty->fetch(__DIR__ . '/../templates/recalculation.plugin.membershipfee.tpl');
        $page->addHtml($htmlTable);

        $page->show();
    } elseif ($getMode == 'save') {
        // changes data: only by POST with a valid token
        requireCsrfToken();

        $headline = $gL10n->get('PLG_MEMBERSHIPFEE_RECALCULATION');

        $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-recalculation-save');

        $page->setContentFullWidth();
        $page->setHeadline($headline);

        $page->addPageFunctionsMenuItem('menu_item_print_view', $gL10n->get('SYS_PRINT_PREVIEW'), 'javascript:void(0);', 'bi-printer');

        $page->addJavascript('
    	$("#menu_item_print_view").click(function() {
            window.open("' . SecurityUtils::encodeUrl(mbUrl('recalculation.php'), array(
            'mode' => 'print'
        )) . '", "_blank");
        });', true);

        $table = new DataTables($page, $tableId);

        $table->setRowsPerPage($gSettingsManager->getInt('groups_roles_members_per_page'));
        $table->setMessageIfNoRowsFound('PLG_MEMBERSHIPFEE_RECALCULATION_NO_DATA');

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
            'center',
            'center'
        );

        $data['headers'] = array(
            $gL10n->get('SYS_LASTNAME'),
            $gL10n->get('SYS_FIRSTNAME'),
            $gL10n->get('PLG_MEMBERSHIPFEE_FEE_NEW'),
            $gL10n->get('PLG_MEMBERSHIPFEE_CONTRIBUTORY_TEXT_NEW')
        );

        $data['column_width'] = array(
            '20%',
            '20%',
            '15%',
            '45%'
        );

        $changelogSuspend = checkCondSuspendHistory();
        if ($changelogSuspend) {
            $gSettingsManager->set('changelog_table_user_data', 0);
        }

        $listRowNumber = 1;
        foreach ($_SESSION['pMembershipFee']['recalculation_user'] as $member => $memberdata) {
            $user->readDataById($member);

            $columnValues = array();
            $columnValues[] = '<a href="' . SecurityUtils::encodeUrl(ADMIDIO_URL . FOLDER_MODULES . '/profile/profile.php', array(
                'user_uuid' => $user->getValue('usr_uuid')
            )) . '">' . SecurityUtils::encodeHTML((string) $memberdata['LAST_NAME']) . '</a>';
            $columnValues[] = '<a href="' . SecurityUtils::encodeUrl(ADMIDIO_URL . FOLDER_MODULES . '/profile/profile.php', array(
                'user_uuid' => $user->getValue('usr_uuid')
            )) . '">' . SecurityUtils::encodeHTML((string) $memberdata['FIRST_NAME']) . '</a>';
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['FEE_NEW']);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['CONTRIBUTORY_TEXT_NEW']);

            $data['rows'][] = array(
                'id' => 'row-' . $listRowNumber,
                'data' => $columnValues
            );

            ++ $listRowNumber;

            $user->setValue('FEE' . $gCurrentOrgId, $memberdata['FEE_NEW']);
            $user->setValue('CONTRIBUTORY_TEXT' . $gCurrentOrgId, $memberdata['CONTRIBUTORY_TEXT_NEW']);

            if (checkCondSuspendNotificationsProfileChanges()) {
                $gChangeNotification->clearChanges($member);
            }

            $user->save();
        }

        if ($changelogSuspend) {
            $gSettingsManager->set('changelog_table_user_data', 1);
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

        $htmlTable = $smarty->fetch(__DIR__ . '/../templates/recalculation.plugin.membershipfee.tpl');
        $page->addHtml($htmlTable);

        $page->show();
    } elseif ($getMode == 'print') {

        $headline = $gL10n->get('PLG_MEMBERSHIPFEE_RECALCULATION_NEW');

        $page = PagePresenter::withHtmlIDAndHeadline('plg-membershipfee-recalculation-print');

        $page->setHeadline($headline);
        $page->setPrintMode();

        $table = new DataTables($page, $tableId);
        $table->setMessageIfNoRowsFound('PLG_MEMBERSHIPFEE_RECALCULATION_NO_DATA');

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
            'center',
            'center'
        );

        $data['headers'] = array(
            $gL10n->get('SYS_LASTNAME'),
            $gL10n->get('SYS_FIRSTNAME'),
            $gL10n->get('PLG_MEMBERSHIPFEE_FEE_NEW'),
            $gL10n->get('PLG_MEMBERSHIPFEE_CONTRIBUTORY_TEXT_NEW')
        );

        $data['column_width'] = array(
            '20%',
            '20%',
            '15%',
            '45%'
        );

        $listRowNumber = 1;
        foreach ($_SESSION['pMembershipFee']['recalculation_user'] as $memberdata) {
            $columnValues = array();
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['LAST_NAME']);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['FIRST_NAME']);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['FEE_NEW']);
            $columnValues[] = SecurityUtils::encodeHTML((string) $memberdata['CONTRIBUTORY_TEXT_NEW']);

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

        $htmlTable = $smarty->fetch(__DIR__ . '/../templates/recalculation.plugin.membershipfee.tpl');
        $page->addHtml($htmlTable);

        $page->show();
    }
} catch (Exception $e) {
    $gMessage->show($e->getMessage());
}