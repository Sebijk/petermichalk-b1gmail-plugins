<?php
/*
 * Plugin gatewayswitch
 */
if(!defined('PLUGIN_GATEWAYSWITCH_TOKEN')) define('PLUGIN_GATEWAYSWITCH_TOKEN',		'');
class gatewayswitch extends BMPlugin 
{
	/*
	* Eigenschaften des Plugins
	*/
	public function __construct()
	{
		$this->name					= 'POP3-Gateway Switch';
		$this->version				= '1.6.5';
		$this->designedfor			= '7.4.2';
		$this->type					= BMPLUGIN_DEFAULT;

		$this->author				= 'b1gMail Project, Peter Michalk';	

		$this->update_url			= 'https://service.b1gmail.org/plugin_updates/';
		$this->website				= 'https://www.b1gmail.eu';

		$this->admin_pages			= true;
		$this->admin_page_title		= 'POP3-Gateway Switch';
		$this->admin_page_icon		= "gatewayswitch_icon.png";
	}

	/*
	*  Link  und Tabs im Adminbereich 
	*/
	public function AdminHandler()
	{
		global $tpl, $lang_admin;

		// Plugin aufruf ohne Action
		if(!isset($_REQUEST['action']))
			$_REQUEST['action'] = 'page1';

		// Tabs im Adminbereich
		$tabs = array(
			0 => array(
				'title'		=> $lang_admin['gateways'],
				'link'		=> $this->_adminLink() . '&action=page1&',
				'active'	=> $_REQUEST['action'] == 'page1',
				'icon'		=> '../plugins/templates/images/gatewayswitch_logo.png'
			),
			1 => array(
				'title'		=> $lang_admin['create'],
				'link'		=> $this->_adminLink() . '&action=page2&',
				'active'	=> $_REQUEST['action'] == 'page2',
				'icon'		=> './templates/images/extension_add.png'
			),
			2 => array(
				'title'		=> $lang_admin['prefs'],
				'link'		=> $this->_adminLink() . '&action=page3&',
				'active'	=> $_REQUEST['action'] == 'page3',
				'icon'		=> './templates/images/ico_prefs_common.png'
			),
			3 => array(
				'title'		=> $lang_admin['faq'],
				'link'		=> $this->_adminLink() . '&action=page4&',
				'active'	=> $_REQUEST['action'] == 'page4',
				'icon'		=> './templates/images/faq32.png'
			)
		);
		$tpl->assign('tabs', $tabs);

		// Plugin aufruf mit Action 
		if($_REQUEST['action'] == 'page1') {
			$tpl->assign('page', $this->_templatePath('gatewayswitch1.pref.tpl'));
			$this->_Page1();
		} else if($_REQUEST['action'] == 'page2') {
			$tpl->assign('page', $this->_templatePath('gatewayswitch2.pref.tpl'));
			$this->_Page2();
		} else if($_REQUEST['action'] == 'page3') {
			$tpl->assign('page', $this->_templatePath('gatewayswitch3.pref.tpl'));
			$this->_Page3();
		} else if($_REQUEST['action'] == 'page4') {
			$tpl->assign('page', $this->_templatePath('gatewayswitch4.pref.tpl'));
		}
	}

	/*
	*  Sprach variablen
	*/
	public function OnReadLang(&$lang_user, &$lang_client, &$lang_custom, &$lang_admin, $lang)
	{
		$lang_admin['gatewayswitch_name']					= "POP3-Gateway Switch";

		if(strpos($lang, 'deutsch') === 0) {
			$lang_admin['gatewayswitch_text']				= 'Sie wollen mehr als ein POP3 Gateway abrufen? POP3 Gateway Switch macht dies automatisch f&uuml;r Sie.';
			$lang_admin['gatewayswitch_priority_change']	= 'Tragen Sie die den Wert der Priorit&auml;t des neuen Gateways ein.';
			$lang_admin['gatewayswitch_change']				= 'wechseln';
			$lang_admin['gatewayswitch_fetch'] 				= 'Nach dem Ausf&uuml;hren landen Sie auf der Seite "Einstellungen &raquo; Wartung &raquo; POP3-Gateway", dies hei&szlig;t nicht, dass der Prozess abgebrochen wurde!';
			$lang_admin['gatewayswitch_oncron']				= 'Wechseln beim Cronjob zulassen?';
			$lang_admin['gatewayswitch_oncron_desc']		= 'Der POP3-Gateway wird jedes mal ge&auml;ndert, wenn cron.php im Hauptverzeichnis aufgerufen wird.<br />Diese Funktion kann deaktiviert werden. Dadurch wird der POP3-Gateway nicht mehr regelm&auml;&szlig;ig ge&auml;ndert.';
			$lang_admin['gatewayswitch_onfilehandler']		= 'Wechseln auf der Seite zulassen?';
			$lang_admin['gatewayswitch_onfilehandler_desc']	= 'Der POP3-Gateway wird jedes mal ge&auml;ndert, wenn Sie die "index.php?action=gatewayswitch" im Hauptverzeichnis von b1gMail aufrufen.<br />Diese Funktion kann deaktiviert werden. Dadurch kann der POP3-Gateway nicht mehr manuell (ohne Admin Rechte) oder von anderen Scripten ge&auml;ndert werden.';
			$lang_admin['gatewayswitch_faq_1_title']		= 'Wof&uuml;r ist die Priorit&auml;t und was muss ich dort eintragen?';
			$lang_admin['gatewayswitch_faq_1_desc']			= 'Der Eintrag f&uuml;r Priorit&auml;t legt die Reihenfolge der Gateways fest.<br />Genau in dieser Reihenfolge werden die Gateways gewechselt.<br /><b>Es ist sehr wichtig, dass die Nummerierung durchgehend und ohne L&uuml;cken erfolgt, da es sonst zu fehlern kommt.</b>';
			$lang_admin['gatewayswitch_faq_2_title']		= 'Wie rufe ich das Script auf?';
			$lang_admin['gatewayswitch_faq_2_desc']			= 'Das Script wird jedes mal aufgerufen, wenn cron.php im Hauptverzeichnis aufgerufen wird.<br />Au&szlig;erdem k&ouml;nnen Sie es ausf&uuml;hren indem Sie die "index.php?action=gatewayswitch" im Hauptverzeichnis von b1gMail aufrufen.<br />Sie k&ouml;nnen den Gateway auch manuell unter Gateways &auml;ndern';
			$lang_admin['gatewayswitch_faq_5_title']		= 'Gateway manuell &auml;ndern';
			$lang_admin['gatewayswitch_faq_5_desc']			= 'Wenn Sie einen bestimmten Gateway einstellen wollen, k&ouml;nnen Sie dies &uuml;ber den Punkt "Gateway Bearbeiten" unter "Gateways" machen.<br /> Tragen Sie daf&uuml;r einfach die Nummer der Reihenfolge des Gateways ein und starten den Prozess.<br /> Unter "POP3-Gateway" rufen Sie danach die Mails mit dem aktuellem Gateway ab.';
		} else {
			$lang_admin['gatewayswitch_text']				= 'Do you want to access more than one POP3 gateway? POP3 Gateway Switch does this automatically for you.';
			$lang_admin['gatewayswitch_priority_change']	= 'Priority of the new Gateway.';
			$lang_admin['gatewayswitch_change']				= 'change';
			$lang_admin['gatewayswitch_fetch'] 				= 'After running the command, you will be redirected to the “Settings » Maintenance » POP3 Gateway” page; this does not mean that the process was canceled!';
			$lang_admin['gatewayswitch_oncron']				= 'Allow changing on the Cronjob?';
			$lang_admin['gatewayswitch_oncron_desc']		= 'The POP3 gateway is changed every time when cron.php is called in the main directory.<br />This feature can be disabled. As a result, the POP3 gateway will no longer be changed on a regular basis.';
			$lang_admin['gatewayswitch_onfilehandler']		= 'Allow changing on the site?';
			$lang_admin['gatewayswitch_onfilehandler_desc']	= 'The POP3 gateway is changed every time you access the “index.php?action=gatewayswitch” in the b1gMail root directory.<br />This feature can be disabled. Once disabled, the POP3 gateway can no longer be changed manually (without admin rights) or by other scripts.';
			$lang_admin['gatewayswitch_faq_1_title']		= 'What is the “Priority” field and what should I enter there?';
			$lang_admin['gatewayswitch_faq_1_desc']			= 'The “Priority” entry determines the order of the gateways.<br />The gateways are switched in exactly this order.<br /><b>It is very important that the numbering be continuous and without gaps, as otherwise errors will occur.</b>';
			$lang_admin['gatewayswitch_faq_2_title']		= 'How do I run the script?';
			$lang_admin['gatewayswitch_faq_2_desc']			= 'The script is called every time cron.php is called in the root directory.<br />You can also run it by calling “index.php?action=gatewayswitch” in the root directory of b1gMail. <br />You can also change the gateway manually under Gateways.';
			$lang_admin['gatewayswitch_faq_5_title']		= 'Change Gateway Manually';
			$lang_admin['gatewayswitch_faq_5_desc']			= 'If you want to configure a specific gateway, you can do so by selecting “Edit Gateway” under “Gateways.”<br /> Simply enter the gateway\'s sequence number and start the process.<br /> Under “POP3 Gateway,” you can then retrieve your emails using the current gateway.';
		}
	}

	/*
	 * installation routine
	 */	
	public function Install()
	{
		global $db, $bm_prefs;

		// create gateway tables
		$DatabaseStructure = [
			'{pre}plugin_gatewayswitch_prefs' => [
					'fields' => [
						['gateway', 'int(11)', 'NO','',1],
						['gateway_count', 'int(11)','NO','',1],
						['gateway_filehandler', 'tinyint(1)', 'NO','',1],
						['gateway_oncron', 'tinyint(1)', 'NO','',1]
					],
					'indexes' => [],
			],
			'{pre}plugin_gatewayswitch' => [
					'fields' => [
						['id', 'int(11)', 'NO', '', '', 'AUTO_INCREMENT'],
						['sort', 'int(11)', 'NO'],
						['receive_method', "enum('pop3','pipe')", 'NO', '', 'pop3'],
						['pop3_host', 'varchar(255)', 'NO'],
						['pop3_port', 'int(6)', 'NO'],
						['pop3_user', 'varchar(255)', 'NO'],
						['pop3_pass', 'varchar(255)', 'NO'],
						['pop3_security', "enum('none','ssl','tls')", 'NO', '', 'tls'],
						['fetchcount', 'int(11)', 'NO'],
					],
					'indexes' => [
						['id'],
					],
				],
		];

        SyncDBStruct($DatabaseStructure);
		if(!isset($bm_prefs['pop3_security'])) $bm_prefs['pop3_security'] = '';

		// Insert in gateway von ersten gateway
		$db->Query('INSERT INTO {pre}plugin_gatewayswitch(sort, receive_method, pop3_host, pop3_port, pop3_user, pop3_pass, pop3_security, fetchcount) VALUES(?,?,?,?,?,?,?,?)', 
			(int) 1,
			$bm_prefs['receive_method'],
			$bm_prefs['pop3_host'],
			(int) $bm_prefs['pop3_port'],
			$bm_prefs['pop3_user'],
			$bm_prefs['pop3_pass'],
			$bm_prefs['pop3_security'],
			(int) $bm_prefs['fetchcount']);

		$db->Query('REPLACE INTO {pre}plugin_gatewayswitch_prefs (gateway,gateway_count,gateway_filehandler,gateway_oncron) VALUES (1,1,1,1)');

		PutLog('Plugin "'. $this->name .' - '. $this->version .'" wurde erfolgreich installiert.', PRIO_PLUGIN, __FILE__, __LINE__);
		return(true);
	}

	/*
	 * uninstallation routine
	 */
	public function Uninstall()
	{
		global $db;

		/*$db->Query('ALTER TABLE `{pre}prefs`
			DROP `gateway`,
			DROP `gateway_count`,
			DROP `gateway_filehandler`,
			DROP `gateway_oncron`');*/

		$db->Query('DROP TABLE {pre}plugin_gatewayswitch');

		PutLog('Plugin "'. $this->name .' - '. $this->version .'" wurde erfolgreich deinstalliert.', PRIO_PLUGIN, __FILE__, __LINE__);
		return(true);
	}

	/*
	*  Abfragen aller Gateways , loeschen einzelener und switchen
	*/
	private function _Page1()
	{
		global $tpl, $db, $bm_prefs;

		// delete 
		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'delete')
		{
			//abfrage von gateway_count
			$res = $db->Query('SELECT gateway_count FROM {pre}plugin_gatewayswitch_prefs LIMIT 1');
			$prefs = $res->FetchArray();
			$res->Free();

			//abfrage von sort des zu loeschenden gateways
			$res = $db->Query('SELECT sort FROM {pre}plugin_gatewayswitch WHERE id=? LIMIT 1', 
				(int) $_REQUEST['id']);
			$gateway = $res->FetchArray();
			$res->Free();

			//loeschen des gateways
			$db->Query('Delete FROM {pre}plugin_gatewayswitch Where id=?',
				(int) $_REQUEST['id']);

			//sort nr neu einstellen
			$alt_sort = $gateway[sort]+1;
			$neu_sort = $gateway[sort];

			while($prefs[gateway_count]  >= $alt_sort) {
				$db->Query('UPDATE {pre}plugin_gatewayswitch SET sort=? WHERE sort=?',
					(int) $neu_sort,
					(int) $alt_sort);

				$alt_sort = $alt_sort+1;
				$neu_sort = $neu_sort+1;
			}

			// update des gateway_count  wertes
			$db->Query('UPDATE {pre}plugin_gatewayswitch_prefs SET gateway_count=?',
				(int) $prefs[gateway_count]-1,
				(int) 1);	
		}

		//switch im adminbereich
		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'switch')
		{
			if($_REQUEST['gatewaysortnum'] != "") {
				$this->_SwitchParam($_REQUEST['gatewaysortnum']);
			} else {
				PutLog("POP3-Gateway Switch: Reihenfolge nicht gültig. Bitte geben sie einen passenden Wert ein.", PRIO_ERROR, "gatewayswitch.plugin.php", 192);
			}
		}
		// gateway von prefs abfragen und auf Page1 ausgeben
		$switch = $bm_prefs;

		$sortBy = isset($_REQUEST['sortBy']) ? $_REQUEST['sortBy'] : 'sort';
		// Prevent SQL Injection
		switch ($_REQUEST['sortBy']) {
			case 'receive_method':
				$sortBy = 'receive_method';
				break;
			case 'pop3_host':
				$sortBy = 'pop3_host';
				break;
			case 'pop3_port':
				$sortBy = 'pop3_port';
				break;
			default:
				$sortBy = 'sort';
				break;
		}
		$sortOrder = isset($_REQUEST['sortOrder']) ? strtolower($_REQUEST['sortOrder']) : 'asc';

		// gateways abfragen und auf Page1 ausgeben
		$gateways = array();
		$res = $db->Query('SELECT * FROM {pre}plugin_gatewayswitch ORDER by ' . $sortBy . ' ' . $sortOrder);
		while($row = $res->FetchArray())
		{
			$gateways[$row['id']] = array(
				'id'				=> $row['id'],
				'sort'				=> $row['sort'],
				'receive_method'	=> $row['receive_method'],
				'pop3_host'			=> $row['pop3_host'],
				'pop3_port'			=> $row['pop3_port'],
				'pop3_security'		=> $row['pop3_security'],
				'pop3_user'			=> $row['pop3_user']
			);
		}
		$res->Free();

		$tpl->assign('sortBy', $sortBy);
		$tpl->assign('sortOrder', $sortOrder);

		$tpl->assign('switch', $bm_prefs);
		$tpl->assign('gateways', $gateways);
	}

	/*
	*  Eintragen neuer oder bearbeiten altern Gateways
	*/	
	private function _Page2()
	{
		global $tpl, $db;

		// neuen gateway hinzufuegen
		if(isset($_POST['do']) && $_POST['do'] == 'save')
		{
			$res = $db->Query('INSERT INTO {pre}plugin_gatewayswitch(sort, receive_method, pop3_host, pop3_port, pop3_user, pop3_pass, pop3_security, fetchcount) VALUES(?,?,?,?,?,?,?,?)', 
				(int) $_REQUEST['sort'],
				$_REQUEST['receive_method'],
				$_REQUEST['pop3_host'],
				(int) $_REQUEST['pop3_port'],
				$_REQUEST['pop3_user'],
				$_REQUEST['pop3_pass'],
				$_REQUEST['pop3_security'],
				(int) $_REQUEST['fetchcount']);
			$res->Free();

			$res = $db->Query('SELECT gateway_count FROM {pre}plugin_gatewayswitch_prefs LIMIT 1');
			$prefs = $res->FetchArray();

			$db->Query('UPDATE {pre}plugin_gatewayswitch_prefs SET gateway_count=?',
			(int) $prefs[gateway_count]+1);	
			$res->Free();

			header('Location: plugin.page.php?plugin=gatewayswitch&action=page1&sid=' . session_id());
		}

		// gateway updaten
		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'update')
		{
			$db->Query('UPDATE {pre}plugin_gatewayswitch SET sort=?,receive_method=?,pop3_host=?,pop3_port=?,pop3_user=?,pop3_pass=?,fetchcount=? WHERE id=?',
				(int) $_REQUEST['sort'],
				$_REQUEST['receive_method'],
				$_REQUEST['pop3_host'],
				(int) $_REQUEST['pop3_port'],
				$_REQUEST['pop3_user'],
				$_REQUEST['pop3_pass'],
				(int) $_REQUEST['fetchcount'],
				(int) $_REQUEST['id']);

			header('Location: plugin.page.php?plugin=gatewayswitch&action=page1&sid=' . session_id());
		}

		//gateway daten fuer update abrufen
		if(isset($_REQUEST['id']))
		{
			// get config
			$res = $db->Query('SELECT * FROM {pre}plugin_gatewayswitch WHERE id=?', 
				(int) $_REQUEST['id']);
			$gateways = $res->FetchArray();
			$res->Free();

			$tpl->assign('gateway', $gateways);
			$tpl->assign('id', true);
		} else {
			$tpl->assign('id', false);
		}
	}

	/*
	*  Einstellungen speichern
	*/
	private function _Page3()
	{
		global $tpl, $db;

		if(isset($_REQUEST['do']) && $_REQUEST['do'] == 'save')
		{
			$db->Query('UPDATE {pre}plugin_gatewayswitch_prefs SET gateway_oncron=?,gateway_filehandler=?',
				(int) isset($_REQUEST['change_oncron']) ? 1 : 0,
				(int) isset($_REQUEST['change_filehandler']) ? 1 : 0);	
		}

		$res = $db->Query('SELECT gateway_oncron, gateway_filehandler FROM {pre}plugin_gatewayswitch_prefs LIMIT 1');
		$gateways = $res->FetchArray();
		$res->Free();

		$tpl->assign('gateway', $gateways);
	}

	// Funktion Switch
	private function _Switch()
	{
		global $tpl, $db, $bm_prefs;

		//gateway und gateway_count abfragen
		$res = $db->Query('SELECT gateway, gateway_count FROM {pre}plugin_gatewayswitch_prefs LIMIT 1');
		$db_prefs = $res->FetchArray();

		// gateway eins hochzaehlen oder auf 1 setzen
		if($db_prefs[gateway_count] != $db_prefs[gateway]) {
			$gateway = $db_prefs[gateway]+1;
		} else {
			$gateway = 1;
		}

		// gateway aus plugin_gatewayswitch abfragen
		$res = $db->Query('SELECT * FROM {pre}plugin_gatewayswitch WHERE sort=? Limit 1', 
			(int) $gateway);
		$db_gateway = $res->FetchArray();
		$res->Free();

		// bei falscher sort, wird einfach wieder auf 1 gesetzt und alles faengt wieder von vorne an
		if($db_gateway[sort] != $gateway) {

			//b1gMail-Logs: falscher sort
			PutLog("POP3-Gateway Switch: Reihenfolge nicht gültig. Reihenfolge wurde auf 1 gesetzt.", PRIO_ERROR, __FILE__, __LINE__);

			$gateway = 1;
			$res = $db->Query('SELECT * FROM {pre}plugin_gatewayswitch WHERE sort=? Limit 1', 
				(int) $gateway);
			$db_gateway = $res->FetchArray();
			$res->Free();
		}
	
		// receive_method herausfinden
		if($db_gateway['receive_method'] != "pop3") {
			$receive_method = 2;
		} else {
			$receive_method = 1;
		}
	
		// Prefs fuer cron.php aendern
		$db->Query('UPDATE {pre}prefs SET receive_method=?,pop3_host=?,pop3_port=?,pop3_user=?,pop3_pass=?,pop3_security=?,fetchcount=?,gateway=? where id=1',
			$receive_method,
			$db_gateway['pop3_host'],
			(int) $db_gateway['pop3_port'],
			$db_gateway['pop3_user'],
			$db_gateway['pop3_pass'],
			$db_gateway['pop3_security']);
		$db->Query('UPDATE {pre}plugin_gatewayswitch_prefs SET fetchcount=?,gateway=?',
			(int) $db_gateway['fetchcount'],
			(int) $gateway);
	}	

	// Funktion Switch mit Paramtern
	private function _SwitchParam($sortnum)
	{
		global $db;

		//gateway_count abfragen
		$res = $db->Query('SELECT gateway_count FROM {pre}plugin_gatewayswitch_prefs LIMIT 1');
		$db_prefs = $res->FetchArray();
		
		if($sortnum <= $db_prefs[gateway_count]) {
		
			// gateway aus plugin_gatewayswitch abfragen
			$res = $db->Query('SELECT * FROM {pre}plugin_gatewayswitch WHERE sort=? Limit 1', 
				(int) $sortnum);
			$db_gateway = $res->FetchArray();
			$res->Free();

			// bei falscher sort, wird einfach wieder auf 1 gesetzt und alles faengt wieder von vorne an
			if($db_gateway[sort] != $sortnum) {
				PutLog("POP3-Gateway Switch: Reihenfolge nicht gültig. Bitte geben sie einen passenden Wert ein.", PRIO_ERROR, __FILE__, __LINE__);
				$switch = false;
			} else {
			
				// receive_method herausfinden
				if($db_gateway['receive_method'] != "pop3") {
					$receive_method = 2;
				} else {
					$receive_method = 1;
				}
			
				// Prefs fuer cron.php aendern
				$db->Query('UPDATE {pre}prefs SET receive_method=?,pop3_host=?,pop3_port=?,pop3_user=?,pop3_pass=?,pop3_security=? WHERE id=?',
					$receive_method,
					$db_gateway['pop3_host'],
					(int) $db_gateway['pop3_port'],
					$db_gateway['pop3_user'],
					$db_gateway['pop3_pass'],
					$db_gateway['pop3_security'],
					(int) 1);
				$db->Query('UPDATE {pre}plugin_gatewayswitch_prefs SET fetchcount=?,gateway=?',
					(int) $db_gateway['fetchcount'],
					(int) $db_gateway['sort']);
				// Read new Configuration
				//ReadConfig();
			}
		} else {
			PutLog("POP3-Gateway Switch: Reihenfolge nicht gültig. Bitte geben sie einen passenden Wert ein.", PRIO_ERROR, __FILE__, __LINE__);
		}
	}

	/*
	*  Gateway Switch
	*/
	public function OnCron()
	{
		global $db;

		$res = $db->Query('SELECT gateway_oncron FROM {pre}plugin_gatewayswitch_prefs LIMIT 1');
		$db_prefs = $res->FetchArray();
		$res->Free();

		if($db_prefs['gateway_oncron'] == 1)
		{
			$this->_Switch();
		}
	}

	public function FileHandler($file, $action)
	{
		global $db;

		if ($file == "index.php" AND $action == "gatewayswitch")
		{
			if((isset($_REQUEST['token']) AND $_REQUEST['token'] == PLUGIN_GATEWAYSWITCH_TOKEN) OR (PLUGIN_GATEWAYSWITCH_TOKEN == ""))
			{
				$res = $db->Query('SELECT gateway_filehandler FROM {pre}plugin_gatewayswitch_prefs LIMIT 1');
				$db_prefs = $res->FetchArray();
				$res->Free();
	
				if($db_prefs['gateway_filehandler'] == 1)
				{
					$this->_Switch();
					echo "OK - ";
					echo time();
					exit;
				} else {
					DisplayError(__LINE__, "Deaktiviert.", "Diese Funktion wurden vom Administrator deaktiviert.", "Einstellbar im Adminbereich unter \"Plugin -> POP3-Gateway Switch -> Einstellungen\".", __FILE__, __LINE__);
					exit;
				}
			}
		}
	}
}
/*
 * register plugin
 */
$plugins->registerPlugin('gatewayswitch');
?>