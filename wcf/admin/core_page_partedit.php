<?php
if (session_id() == "") session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg12.php" ?>
<?php include_once ((EW_USE_ADODB) ? "adodb5/adodb.inc.php" : "ewmysql12.php") ?>
<?php include_once "phpfn12.php" ?>
<?php include_once "core_page_partinfo.php" ?>
<?php include_once "core_usersinfo.php" ?>
<?php include_once "userfn12.php" ?>
<?php

//
// Page class
//

$core_page_part_edit = NULL; // Initialize page object first

class ccore_page_part_edit extends ccore_page_part {

	// Page ID
	var $PageID = 'edit';

	// Project ID
	var $ProjectID = "{50F03185-E410-4147-AB84-3A88BCD826DB}";

	// Table name
	var $TableName = 'core_page_part';

	// Page object name
	var $PageObjName = 'core_page_part_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		if ($this->UseTokenInUrl) $PageUrl .= "t=" . $this->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_MESSAGE], $v);
	}

	function getFailureMessage() {
		return @$_SESSION[EW_SESSION_FAILURE_MESSAGE];
	}

	function setFailureMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_FAILURE_MESSAGE], $v);
	}

	function getSuccessMessage() {
		return @$_SESSION[EW_SESSION_SUCCESS_MESSAGE];
	}

	function setSuccessMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_SUCCESS_MESSAGE], $v);
	}

	function getWarningMessage() {
		return @$_SESSION[EW_SESSION_WARNING_MESSAGE];
	}

	function setWarningMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_WARNING_MESSAGE], $v);
	}

	// Methods to clear message
	function ClearMessage() {
		$_SESSION[EW_SESSION_MESSAGE] = "";
	}

	function ClearFailureMessage() {
		$_SESSION[EW_SESSION_FAILURE_MESSAGE] = "";
	}

	function ClearSuccessMessage() {
		$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = "";
	}

	function ClearWarningMessage() {
		$_SESSION[EW_SESSION_WARNING_MESSAGE] = "";
	}

	function ClearMessages() {
		$_SESSION[EW_SESSION_MESSAGE] = "";
		$_SESSION[EW_SESSION_FAILURE_MESSAGE] = "";
		$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = "";
		$_SESSION[EW_SESSION_WARNING_MESSAGE] = "";
	}

	// Show message
	function ShowMessage() {
		$hidden = FALSE;
		$html = "";

		// Message
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage, "");
		if ($sMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sMessage;
			$html .= "<div class=\"alert alert-info ewInfo\">" . $sMessage . "</div>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}

		// Warning message
		$sWarningMessage = $this->getWarningMessage();
		$this->Message_Showing($sWarningMessage, "warning");
		if ($sWarningMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sWarningMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sWarningMessage;
			$html .= "<div class=\"alert alert-warning ewWarning\">" . $sWarningMessage . "</div>";
			$_SESSION[EW_SESSION_WARNING_MESSAGE] = ""; // Clear message in Session
		}

		// Success message
		$sSuccessMessage = $this->getSuccessMessage();
		$this->Message_Showing($sSuccessMessage, "success");
		if ($sSuccessMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sSuccessMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sSuccessMessage;
			$html .= "<div class=\"alert alert-success ewSuccess\">" . $sSuccessMessage . "</div>";
			$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = ""; // Clear message in Session
		}

		// Failure message
		$sErrorMessage = $this->getFailureMessage();
		$this->Message_Showing($sErrorMessage, "failure");
		if ($sErrorMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sErrorMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sErrorMessage;
			$html .= "<div class=\"alert alert-danger ewError\">" . $sErrorMessage . "</div>";
			$_SESSION[EW_SESSION_FAILURE_MESSAGE] = ""; // Clear message in Session
		}
		echo "<div class=\"ewMessageDialog\"" . (($hidden) ? " style=\"display: none;\"" : "") . ">" . $html . "</div>";
	}
	var $PageHeader;
	var $PageFooter;

	// Show Page Header
	function ShowPageHeader() {
		$sHeader = $this->PageHeader;
		$this->Page_DataRendering($sHeader);
		if ($sHeader <> "") { // Header exists, display
			echo "<p>" . $sHeader . "</p>";
		}
	}

	// Show Page Footer
	function ShowPageFooter() {
		$sFooter = $this->PageFooter;
		$this->Page_DataRendered($sFooter);
		if ($sFooter <> "") { // Footer exists, display
			echo "<p>" . $sFooter . "</p>";
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm;
		if ($this->UseTokenInUrl) {
			if ($objForm)
				return ($this->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($this->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}
	var $Token = "";
	var $TokenTimeout = 0;
	var $CheckToken = EW_CHECK_TOKEN;
	var $CheckTokenFn = "ew_CheckToken";
	var $CreateTokenFn = "ew_CreateToken";

	// Valid Post
	function ValidPost() {
		if (!$this->CheckToken || !ew_IsHttpPost())
			return TRUE;
		if (!isset($_POST[EW_TOKEN_NAME]))
			return FALSE;
		$fn = $this->CheckTokenFn;
		if (is_callable($fn))
			return $fn($_POST[EW_TOKEN_NAME], $this->TokenTimeout);
		return FALSE;
	}

	// Create Token
	function CreateToken() {
		global $gsToken;
		if ($this->CheckToken) {
			$fn = $this->CreateTokenFn;
			if ($this->Token == "" && is_callable($fn)) // Create token
				$this->Token = $fn();
			$gsToken = $this->Token; // Save to global variable
		}
	}

	//
	// Page class constructor
	//
	function __construct() {
		global $conn, $Language;
		global $UserTable, $UserTableConn;
		$GLOBALS["Page"] = &$this;
		$this->TokenTimeout = ew_SessionTimeoutTime();

		// Language object
		if (!isset($Language)) $Language = new cLanguage();

		// Parent constuctor
		parent::__construct();

		// Table object (core_page_part)
		if (!isset($GLOBALS["core_page_part"]) || get_class($GLOBALS["core_page_part"]) == "ccore_page_part") {
			$GLOBALS["core_page_part"] = &$this;
			$GLOBALS["Table"] = &$GLOBALS["core_page_part"];
		}

		// Table object (core_users)
		if (!isset($GLOBALS['core_users'])) $GLOBALS['core_users'] = new ccore_users();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'core_page_part', TRUE);

		// Start timer
		if (!isset($GLOBALS["gTimer"])) $GLOBALS["gTimer"] = new cTimer();

		// Open connection
		if (!isset($conn)) $conn = ew_Connect($this->DBID);

		// User table object (core_users)
		if (!isset($UserTable)) {
			$UserTable = new ccore_users();
			$UserTableConn = Conn($UserTable->DBID);
		}
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsCustomExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;

		// Security
		$Security = new cAdvancedSecurity();
		if (!$Security->IsLoggedIn()) $Security->AutoLogin();
		if ($Security->IsLoggedIn()) $Security->TablePermission_Loading();
		$Security->LoadCurrentUserLevel($this->ProjectID . $this->TableName);
		if ($Security->IsLoggedIn()) $Security->TablePermission_Loaded();
		if (!$Security->CanEdit()) {
			$Security->SaveLastUrl();
			$this->setFailureMessage($Language->Phrase("NoPermission")); // Set no permission
			if ($Security->CanList())
				$this->Page_Terminate(ew_GetUrl("core_page_partlist.php"));
			else
				$this->Page_Terminate(ew_GetUrl("login.php"));
		}

		// Create form object
		$objForm = new cFormObj();
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action
		$this->id->Visible = !$this->IsAdd() && !$this->IsCopy() && !$this->IsGridAdd();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();

		// Check token
		if (!$this->ValidPost()) {
			echo $Language->Phrase("InvalidPostRequest");
			$this->Page_Terminate();
			exit();
		}

		// Process auto fill
		if (@$_POST["ajax"] == "autofill") {
			$results = $this->GetAutoFill(@$_POST["name"], @$_POST["q"]);
			if ($results) {

				// Clean output buffer
				if (!EW_DEBUG_ENABLED && ob_get_length())
					ob_end_clean();
				echo $results;
				$this->Page_Terminate();
				exit();
			}
		}

		// Create Token
		$this->CreateToken();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $gsExportFile, $gTmpImages;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		// Export
		global $EW_EXPORT, $core_page_part;
		if ($this->CustomExport <> "" && $this->CustomExport == $this->Export && array_key_exists($this->CustomExport, $EW_EXPORT)) {
				$sContent = ob_get_contents();
			if ($gsExportFile == "") $gsExportFile = $this->TableVar;
			$class = $EW_EXPORT[$this->CustomExport];
			if (class_exists($class)) {
				$doc = new $class($core_page_part);
				$doc->Text = $sContent;
				if ($this->Export == "email")
					echo $this->ExportEmail($doc->Text);
				else
					$doc->Export();
				ew_DeleteTmpImages(); // Delete temp images
				exit();
			}
		}
		$this->Page_Redirecting($url);

		 // Close connection
		ew_CloseConn();

		// Go to URL if specified
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $FormClassName = "form-horizontal ewForm ewEditForm";
	var $DbMasterFilter;
	var $DbDetailFilter;
	var $DisplayRecs = 1;
	var $StartRec;
	var $StopRec;
	var $TotalRecs = 0;
	var $RecRange = 10;
	var $Pager;
	var $RecCnt;
	var $RecKey = array();
	var $Recordset;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;

		// Load key from QueryString
		if (@$_GET["id"] <> "") {
			$this->id->setQueryStringValue($_GET["id"]);
			$this->RecKey["id"] = $this->id->QueryStringValue;
		} else {
			$bLoadCurrentRecord = TRUE;
		}

		// Set up Breadcrumb
		$this->SetupBreadcrumb();

		// Load recordset
		$this->StartRec = 1; // Initialize start position
		if ($this->Recordset = $this->LoadRecordset()) // Load records
			$this->TotalRecs = $this->Recordset->RecordCount(); // Get record count
		if ($this->TotalRecs <= 0) { // No record found
			if ($this->getSuccessMessage() == "" && $this->getFailureMessage() == "")
				$this->setFailureMessage($Language->Phrase("NoRecord")); // Set no record message
			$this->Page_Terminate("core_page_partlist.php"); // Return to list page
		} elseif ($bLoadCurrentRecord) { // Load current record position
			$this->SetUpStartRec(); // Set up start record position

			// Point to current record
			if (intval($this->StartRec) <= intval($this->TotalRecs)) {
				$bMatchRecord = TRUE;
				$this->Recordset->Move($this->StartRec-1);
			}
		} else { // Match key values
			while (!$this->Recordset->EOF) {
				if (strval($this->id->CurrentValue) == strval($this->Recordset->fields('id'))) {
					$this->setStartRecordNumber($this->StartRec); // Save record position
					$bMatchRecord = TRUE;
					break;
				} else {
					$this->StartRec++;
					$this->Recordset->MoveNext();
				}
			}
		}

		// Process form if post back
		if (@$_POST["a_edit"] <> "") {
			$this->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values
		} else {
			$this->CurrentAction = "I"; // Default action is display
		}

		// Validate form if post back
		if (@$_POST["a_edit"] <> "") {
			if (!$this->ValidateForm()) {
				$this->CurrentAction = ""; // Form error, reset action
				$this->setFailureMessage($gsFormError);
				$this->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		}
		switch ($this->CurrentAction) {
			case "I": // Get a record to display
				if (!$bMatchRecord) {
					if ($this->getSuccessMessage() == "" && $this->getFailureMessage() == "")
						$this->setFailureMessage($Language->Phrase("NoRecord")); // Set no record message
					$this->Page_Terminate("core_page_partlist.php"); // Return to list page
				} else {
					$this->LoadRowValues($this->Recordset); // Load row values
				}
				break;
			Case "U": // Update
				$sReturnUrl = $this->getReturnUrl();
				$this->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					if ($this->getSuccessMessage() == "")
						$this->setSuccessMessage($Language->Phrase("UpdateSuccess")); // Update success
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} elseif ($this->getFailureMessage() == $Language->Phrase("NoRecord")) {
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$this->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$this->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->ResetAttrs();
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		if ($this->DisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->StartRec = $_GET[EW_TABLE_START_REC];
				$this->setStartRecordNumber($this->StartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$PageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($PageNo)) {
					$this->StartRec = ($PageNo-1)*$this->DisplayRecs+1;
					if ($this->StartRec <= 0) {
						$this->StartRec = 1;
					} elseif ($this->StartRec >= intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1) {
						$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1;
					}
					$this->setStartRecordNumber($this->StartRec);
				}
			}
		}
		$this->StartRec = $this->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->StartRec) || $this->StartRec == "") { // Avoid invalid start record counter
			$this->StartRec = 1; // Reset start record counter
			$this->setStartRecordNumber($this->StartRec);
		} elseif (intval($this->StartRec) > intval($this->TotalRecs)) { // Avoid starting record > total records
			$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to last page first record
			$this->setStartRecordNumber($this->StartRec);
		} elseif (($this->StartRec-1) % $this->DisplayRecs <> 0) {
			$this->StartRec = intval(($this->StartRec-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to page boundary
			$this->setStartRecordNumber($this->StartRec);
		}
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $Language;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm;
		if (!$this->id->FldIsDetailKey)
			$this->id->setFormValue($objForm->GetValue("x_id"));
		if (!$this->name->FldIsDetailKey) {
			$this->name->setFormValue($objForm->GetValue("x_name"));
		}
		if (!$this->itemValue->FldIsDetailKey) {
			$this->itemValue->setFormValue($objForm->GetValue("x_itemValue"));
		}
		if (!$this->description->FldIsDetailKey) {
			$this->description->setFormValue($objForm->GetValue("x_description"));
		}
		if (!$this->sequenceOrder->FldIsDetailKey) {
			$this->sequenceOrder->setFormValue($objForm->GetValue("x_sequenceOrder"));
		}
		if (!$this->core_languageID->FldIsDetailKey) {
			$this->core_languageID->setFormValue($objForm->GetValue("x_core_languageID"));
		}
		if (!$this->core_statusID->FldIsDetailKey) {
			$this->core_statusID->setFormValue($objForm->GetValue("x_core_statusID"));
		}
		if (!$this->modifyUserID->FldIsDetailKey) {
			$this->modifyUserID->setFormValue($objForm->GetValue("x_modifyUserID"));
		}
		if (!$this->modifyWhen->FldIsDetailKey) {
			$this->modifyWhen->setFormValue($objForm->GetValue("x_modifyWhen"));
			$this->modifyWhen->CurrentValue = ew_UnFormatDateTime($this->modifyWhen->CurrentValue, 9);
		}
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm;
		$this->LoadRow();
		$this->id->CurrentValue = $this->id->FormValue;
		$this->name->CurrentValue = $this->name->FormValue;
		$this->itemValue->CurrentValue = $this->itemValue->FormValue;
		$this->description->CurrentValue = $this->description->FormValue;
		$this->sequenceOrder->CurrentValue = $this->sequenceOrder->FormValue;
		$this->core_languageID->CurrentValue = $this->core_languageID->FormValue;
		$this->core_statusID->CurrentValue = $this->core_statusID->FormValue;
		$this->modifyUserID->CurrentValue = $this->modifyUserID->FormValue;
		$this->modifyWhen->CurrentValue = $this->modifyWhen->FormValue;
		$this->modifyWhen->CurrentValue = ew_UnFormatDateTime($this->modifyWhen->CurrentValue, 9);
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {

		// Load List page SQL
		$sSql = $this->SelectSQL();
		$conn = &$this->Connection();

		// Load recordset
		$dbtype = ew_GetConnectionType($this->DBID);
		if ($this->UseSelectLimit) {
			$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
			if ($dbtype == "MSSQL") {
				$rs = $conn->SelectLimit($sSql, $rowcnt, $offset, array("_hasOrderBy" => trim($this->getOrderBy()) || trim($this->getSessionOrderBy())));
			} else {
				$rs = $conn->SelectLimit($sSql, $rowcnt, $offset);
			}
			$conn->raiseErrorFn = '';
		} else {
			$rs = ew_LoadRecordset($sSql, $conn);
		}

		// Call Recordset Selected event
		$this->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $Security, $Language;
		$sFilter = $this->KeyFilter();

		// Call Row Selecting event
		$this->Row_Selecting($sFilter);

		// Load SQL based on filter
		$this->CurrentFilter = $sFilter;
		$sSql = $this->SQL();
		$conn = &$this->Connection();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql, $conn);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		if (!$rs || $rs->EOF) return;

		// Call Row Selected event
		$row = &$rs->fields;
		$this->Row_Selected($row);
		$this->id->setDbValue($rs->fields('id'));
		$this->name->setDbValue($rs->fields('name'));
		$this->itemValue->setDbValue($rs->fields('itemValue'));
		$this->description->setDbValue($rs->fields('description'));
		$this->sequenceOrder->setDbValue($rs->fields('sequenceOrder'));
		$this->core_languageID->setDbValue($rs->fields('core_languageID'));
		$this->core_statusID->setDbValue($rs->fields('core_statusID'));
		$this->insertUserID->setDbValue($rs->fields('insertUserID'));
		$this->insertWhen->setDbValue($rs->fields('insertWhen'));
		$this->modifyUserID->setDbValue($rs->fields('modifyUserID'));
		$this->modifyWhen->setDbValue($rs->fields('modifyWhen'));
	}

	// Load DbValue from recordset
	function LoadDbValues(&$rs) {
		if (!$rs || !is_array($rs) && $rs->EOF) return;
		$row = is_array($rs) ? $rs : $rs->fields;
		$this->id->DbValue = $row['id'];
		$this->name->DbValue = $row['name'];
		$this->itemValue->DbValue = $row['itemValue'];
		$this->description->DbValue = $row['description'];
		$this->sequenceOrder->DbValue = $row['sequenceOrder'];
		$this->core_languageID->DbValue = $row['core_languageID'];
		$this->core_statusID->DbValue = $row['core_statusID'];
		$this->insertUserID->DbValue = $row['insertUserID'];
		$this->insertWhen->DbValue = $row['insertWhen'];
		$this->modifyUserID->DbValue = $row['modifyUserID'];
		$this->modifyWhen->DbValue = $row['modifyWhen'];
	}

	// Render row values based on field settings
	function RenderRow() {
		global $Security, $Language, $gsLanguage;

		// Initialize URLs
		// Call Row_Rendering event

		$this->Row_Rendering();

		// Common render codes for all row types
		// id
		// name
		// itemValue
		// description
		// sequenceOrder
		// core_languageID
		// core_statusID
		// insertUserID
		// insertWhen
		// modifyUserID
		// modifyWhen

		if ($this->RowType == EW_ROWTYPE_VIEW) { // View row

		// id
		$this->id->ViewValue = $this->id->CurrentValue;
		$this->id->ViewCustomAttributes = "";

		// name
		$this->name->ViewValue = $this->name->CurrentValue;
		$this->name->ViewCustomAttributes = "";

		// itemValue
		$this->itemValue->ViewValue = $this->itemValue->CurrentValue;
		$this->itemValue->ViewCustomAttributes = "";

		// description
		$this->description->ViewValue = $this->description->CurrentValue;
		$this->description->ViewCustomAttributes = "";

		// sequenceOrder
		$this->sequenceOrder->ViewValue = $this->sequenceOrder->CurrentValue;
		$this->sequenceOrder->ViewCustomAttributes = "";

		// core_languageID
		if (strval($this->core_languageID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_languageID->CurrentValue, EW_DATATYPE_STRING, "");
		$sSqlWrk = "SELECT `id`, `id` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_language`";
		$sWhereWrk = "";
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->core_languageID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->core_languageID->ViewValue = $this->core_languageID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->core_languageID->ViewValue = $this->core_languageID->CurrentValue;
			}
		} else {
			$this->core_languageID->ViewValue = NULL;
		}
		$this->core_languageID->ViewCustomAttributes = "";

		// core_statusID
		if (strval($this->core_statusID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_statusID->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_status`";
		$sWhereWrk = "";
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->core_statusID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->core_statusID->ViewValue = $this->core_statusID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->core_statusID->ViewValue = $this->core_statusID->CurrentValue;
			}
		} else {
			$this->core_statusID->ViewValue = NULL;
		}
		$this->core_statusID->ViewCustomAttributes = "";

		// modifyUserID
		if (strval($this->modifyUserID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->modifyUserID->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `nickname` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_users`";
		$sWhereWrk = "";
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->modifyUserID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->modifyUserID->ViewValue = $this->modifyUserID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->modifyUserID->ViewValue = $this->modifyUserID->CurrentValue;
			}
		} else {
			$this->modifyUserID->ViewValue = NULL;
		}
		$this->modifyUserID->ViewCustomAttributes = "";

		// modifyWhen
		$this->modifyWhen->ViewValue = $this->modifyWhen->CurrentValue;
		$this->modifyWhen->ViewValue = ew_FormatDateTime($this->modifyWhen->ViewValue, 9);
		$this->modifyWhen->ViewCustomAttributes = "";

			// id
			$this->id->LinkCustomAttributes = "";
			$this->id->HrefValue = "";
			$this->id->TooltipValue = "";

			// name
			$this->name->LinkCustomAttributes = "";
			$this->name->HrefValue = "";
			$this->name->TooltipValue = "";

			// itemValue
			$this->itemValue->LinkCustomAttributes = "";
			$this->itemValue->HrefValue = "";
			$this->itemValue->TooltipValue = "";

			// description
			$this->description->LinkCustomAttributes = "";
			$this->description->HrefValue = "";
			$this->description->TooltipValue = "";

			// sequenceOrder
			$this->sequenceOrder->LinkCustomAttributes = "";
			$this->sequenceOrder->HrefValue = "";
			$this->sequenceOrder->TooltipValue = "";

			// core_languageID
			$this->core_languageID->LinkCustomAttributes = "";
			$this->core_languageID->HrefValue = "";
			$this->core_languageID->TooltipValue = "";

			// core_statusID
			$this->core_statusID->LinkCustomAttributes = "";
			$this->core_statusID->HrefValue = "";
			$this->core_statusID->TooltipValue = "";

			// modifyUserID
			$this->modifyUserID->LinkCustomAttributes = "";
			$this->modifyUserID->HrefValue = "";
			$this->modifyUserID->TooltipValue = "";

			// modifyWhen
			$this->modifyWhen->LinkCustomAttributes = "";
			$this->modifyWhen->HrefValue = "";
			$this->modifyWhen->TooltipValue = "";
		} elseif ($this->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// id
			$this->id->EditAttrs["class"] = "form-control";
			$this->id->EditCustomAttributes = "";
			$this->id->EditValue = $this->id->CurrentValue;
			$this->id->ViewCustomAttributes = "";

			// name
			$this->name->EditAttrs["class"] = "form-control";
			$this->name->EditCustomAttributes = "";
			$this->name->EditValue = ew_HtmlEncode($this->name->CurrentValue);
			$this->name->PlaceHolder = ew_RemoveHtml($this->name->FldCaption());

			// itemValue
			$this->itemValue->EditAttrs["class"] = "form-control";
			$this->itemValue->EditCustomAttributes = "";
			$this->itemValue->EditValue = ew_HtmlEncode($this->itemValue->CurrentValue);
			$this->itemValue->PlaceHolder = ew_RemoveHtml($this->itemValue->FldCaption());

			// description
			$this->description->EditAttrs["class"] = "form-control";
			$this->description->EditCustomAttributes = "";
			$this->description->EditValue = ew_HtmlEncode($this->description->CurrentValue);
			$this->description->PlaceHolder = ew_RemoveHtml($this->description->FldCaption());

			// sequenceOrder
			$this->sequenceOrder->EditAttrs["class"] = "form-control";
			$this->sequenceOrder->EditCustomAttributes = "";
			$this->sequenceOrder->EditValue = ew_HtmlEncode($this->sequenceOrder->CurrentValue);
			$this->sequenceOrder->PlaceHolder = ew_RemoveHtml($this->sequenceOrder->FldCaption());

			// core_languageID
			$this->core_languageID->EditAttrs["class"] = "form-control";
			$this->core_languageID->EditCustomAttributes = "";
			if (trim(strval($this->core_languageID->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_languageID->CurrentValue, EW_DATATYPE_STRING, "");
			}
			$sSqlWrk = "SELECT `id`, `id` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `core_language`";
			$sWhereWrk = "";
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->core_languageID, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), "", "", "", "", "", "", ""));
			$this->core_languageID->EditValue = $arwrk;

			// core_statusID
			$this->core_statusID->EditAttrs["class"] = "form-control";
			$this->core_statusID->EditCustomAttributes = "";
			if (trim(strval($this->core_statusID->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_statusID->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `core_status`";
			$sWhereWrk = "";
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->core_statusID, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), "", "", "", "", "", "", ""));
			$this->core_statusID->EditValue = $arwrk;

			// modifyUserID
			// modifyWhen
			// Edit refer script
			// id

			$this->id->HrefValue = "";

			// name
			$this->name->HrefValue = "";

			// itemValue
			$this->itemValue->HrefValue = "";

			// description
			$this->description->HrefValue = "";

			// sequenceOrder
			$this->sequenceOrder->HrefValue = "";

			// core_languageID
			$this->core_languageID->HrefValue = "";

			// core_statusID
			$this->core_statusID->HrefValue = "";

			// modifyUserID
			$this->modifyUserID->HrefValue = "";

			// modifyWhen
			$this->modifyWhen->HrefValue = "";
		}
		if ($this->RowType == EW_ROWTYPE_ADD ||
			$this->RowType == EW_ROWTYPE_EDIT ||
			$this->RowType == EW_ROWTYPE_SEARCH) { // Add / Edit / Search row
			$this->SetupFieldTitles();
		}

		// Call Row Rendered event
		if ($this->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$this->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!$this->itemValue->FldIsDetailKey && !is_null($this->itemValue->FormValue) && $this->itemValue->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->itemValue->FldCaption(), $this->itemValue->ReqErrMsg));
		}
		if (!ew_CheckInteger($this->sequenceOrder->FormValue)) {
			ew_AddMessage($gsFormError, $this->sequenceOrder->FldErrMsg());
		}

		// Return validate result
		$ValidateForm = ($gsFormError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateForm = $ValidateForm && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			ew_AddMessage($gsFormError, $sFormCustomError);
		}
		return $ValidateForm;
	}

	// Update record based on key values
	function EditRow() {
		global $Security, $Language;
		$sFilter = $this->KeyFilter();
		$sFilter = $this->ApplyUserIDFilters($sFilter);
		$conn = &$this->Connection();
		$this->CurrentFilter = $sFilter;
		$sSql = $this->SQL();
		$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE)
			return FALSE;
		if ($rs->EOF) {
			$this->setFailureMessage($Language->Phrase("NoRecord")); // Set no record message
			$EditRow = FALSE; // Update Failed
		} else {

			// Save old values
			$rsold = &$rs->fields;
			$this->LoadDbValues($rsold);
			$rsnew = array();

			// name
			$this->name->SetDbValueDef($rsnew, $this->name->CurrentValue, NULL, $this->name->ReadOnly);

			// itemValue
			$this->itemValue->SetDbValueDef($rsnew, $this->itemValue->CurrentValue, "", $this->itemValue->ReadOnly);

			// description
			$this->description->SetDbValueDef($rsnew, $this->description->CurrentValue, NULL, $this->description->ReadOnly);

			// sequenceOrder
			$this->sequenceOrder->SetDbValueDef($rsnew, $this->sequenceOrder->CurrentValue, NULL, $this->sequenceOrder->ReadOnly);

			// core_languageID
			$this->core_languageID->SetDbValueDef($rsnew, $this->core_languageID->CurrentValue, NULL, $this->core_languageID->ReadOnly);

			// core_statusID
			$this->core_statusID->SetDbValueDef($rsnew, $this->core_statusID->CurrentValue, NULL, $this->core_statusID->ReadOnly);

			// modifyUserID
			$this->modifyUserID->SetDbValueDef($rsnew, CurrentUserID(), NULL);
			$rsnew['modifyUserID'] = &$this->modifyUserID->DbValue;

			// modifyWhen
			$this->modifyWhen->SetDbValueDef($rsnew, ew_CurrentDateTime(), NULL);
			$rsnew['modifyWhen'] = &$this->modifyWhen->DbValue;

			// Call Row Updating event
			$bUpdateRow = $this->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
				if (count($rsnew) > 0)
					$EditRow = $this->Update($rsnew, "", $rsold);
				else
					$EditRow = TRUE; // No field to update
				$conn->raiseErrorFn = '';
				if ($EditRow) {
				}
			} else {
				if ($this->getSuccessMessage() <> "" || $this->getFailureMessage() <> "") {

					// Use the message, do nothing
				} elseif ($this->CancelMessage <> "") {
					$this->setFailureMessage($this->CancelMessage);
					$this->CancelMessage = "";
				} else {
					$this->setFailureMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$this->Row_Updated($rsold, $rsnew);
		$rs->Close();
		return $EditRow;
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, "core_page_partlist.php", "", $this->TableVar, TRUE);
		$PageId = "edit";
		$Breadcrumb->Add("edit", $PageId, $url);
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	// $type = ''|'success'|'failure'|'warning'
	function Message_Showing(&$msg, $type) {
		if ($type == 'success') {

			//$msg = "your success message";
		} elseif ($type == 'failure') {

			//$msg = "your failure message";
		} elseif ($type == 'warning') {

			//$msg = "your warning message";
		} else {

			//$msg = "your message";
		}
	}

	// Page Render event
	function Page_Render() {

		//echo "Page Render";
	}

	// Page Data Rendering event
	function Page_DataRendering(&$header) {

		// Example:
		//$header = "your header";

	}

	// Page Data Rendered event
	function Page_DataRendered(&$footer) {

		// Example:
		//$footer = "your footer";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}
}
?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
if (!isset($core_page_part_edit)) $core_page_part_edit = new ccore_page_part_edit();

// Page init
$core_page_part_edit->Page_Init();

// Page main
$core_page_part_edit->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$core_page_part_edit->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "edit";
var CurrentForm = fcore_page_partedit = new ew_Form("fcore_page_partedit", "edit");

// Validate form
fcore_page_partedit.Validate = function() {
	if (!this.ValidateRequired)
		return true; // Ignore validation
	var $ = jQuery, fobj = this.GetForm(), $fobj = $(fobj);
	if ($fobj.find("#a_confirm").val() == "F")
		return true;
	var elm, felm, uelm, addcnt = 0;
	var $k = $fobj.find("#" + this.FormKeyCountName); // Get key_count
	var rowcnt = ($k[0]) ? parseInt($k.val(), 10) : 1;
	var startcnt = (rowcnt == 0) ? 0 : 1; // Check rowcnt == 0 => Inline-Add
	var gridinsert = $fobj.find("#a_list").val() == "gridinsert";
	for (var i = startcnt; i <= rowcnt; i++) {
		var infix = ($k[0]) ? String(i) : "";
		$fobj.data("rowindex", infix);
			elm = this.GetElements("x" + infix + "_itemValue");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $core_page_part->itemValue->FldCaption(), $core_page_part->itemValue->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_sequenceOrder");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($core_page_part->sequenceOrder->FldErrMsg()) ?>");

			// Fire Form_CustomValidate event
			if (!this.Form_CustomValidate(fobj))
				return false;
	}

	// Process detail forms
	var dfs = $fobj.find("input[name='detailpage']").get();
	for (var i = 0; i < dfs.length; i++) {
		var df = dfs[i], val = df.value;
		if (val && ewForms[val])
			if (!ewForms[val].Validate())
				return false;
	}
	return true;
}

// Form_CustomValidate event
fcore_page_partedit.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fcore_page_partedit.ValidateRequired = true;
<?php } else { ?>
fcore_page_partedit.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fcore_page_partedit.Lists["x_core_languageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_id","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_page_partedit.Lists["x_core_statusID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_page_partedit.Lists["x_modifyUserID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_nickname","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php $core_page_part_edit->ShowPageHeader(); ?>
<?php
$core_page_part_edit->ShowMessage();
?>
<form name="ewPagerForm" class="form-horizontal ewForm ewPagerForm" action="<?php echo ew_CurrentPage() ?>">
<?php if (!isset($core_page_part_edit->Pager)) $core_page_part_edit->Pager = new cPrevNextPager($core_page_part_edit->StartRec, $core_page_part_edit->DisplayRecs, $core_page_part_edit->TotalRecs) ?>
<?php if ($core_page_part_edit->Pager->RecordCount > 0) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($core_page_part_edit->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $core_page_part_edit->PageUrl() ?>start=<?php echo $core_page_part_edit->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($core_page_part_edit->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $core_page_part_edit->PageUrl() ?>start=<?php echo $core_page_part_edit->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $core_page_part_edit->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($core_page_part_edit->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $core_page_part_edit->PageUrl() ?>start=<?php echo $core_page_part_edit->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($core_page_part_edit->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $core_page_part_edit->PageUrl() ?>start=<?php echo $core_page_part_edit->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $core_page_part_edit->Pager->PageCount ?></span>
</div>
<?php } ?>
<div class="clearfix"></div>
</form>
<form name="fcore_page_partedit" id="fcore_page_partedit" class="<?php echo $core_page_part_edit->FormClassName ?>" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($core_page_part_edit->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $core_page_part_edit->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="core_page_part">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<div>
<?php if ($core_page_part->id->Visible) { // id ?>
	<div id="r_id" class="form-group">
		<label id="elh_core_page_part_id" class="col-sm-2 control-label ewLabel"><?php echo $core_page_part->id->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_page_part->id->CellAttributes() ?>>
<span id="el_core_page_part_id">
<span<?php echo $core_page_part->id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $core_page_part->id->EditValue ?></p></span>
</span>
<input type="hidden" data-table="core_page_part" data-field="x_id" name="x_id" id="x_id" value="<?php echo ew_HtmlEncode($core_page_part->id->CurrentValue) ?>">
<?php echo $core_page_part->id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_page_part->name->Visible) { // name ?>
	<div id="r_name" class="form-group">
		<label id="elh_core_page_part_name" for="x_name" class="col-sm-2 control-label ewLabel"><?php echo $core_page_part->name->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_page_part->name->CellAttributes() ?>>
<span id="el_core_page_part_name">
<input type="text" data-table="core_page_part" data-field="x_name" name="x_name" id="x_name" size="30" maxlength="100" placeholder="<?php echo ew_HtmlEncode($core_page_part->name->getPlaceHolder()) ?>" value="<?php echo $core_page_part->name->EditValue ?>"<?php echo $core_page_part->name->EditAttributes() ?>>
</span>
<?php echo $core_page_part->name->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_page_part->itemValue->Visible) { // itemValue ?>
	<div id="r_itemValue" class="form-group">
		<label id="elh_core_page_part_itemValue" for="x_itemValue" class="col-sm-2 control-label ewLabel"><?php echo $core_page_part->itemValue->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-10"><div<?php echo $core_page_part->itemValue->CellAttributes() ?>>
<span id="el_core_page_part_itemValue">
<input type="text" data-table="core_page_part" data-field="x_itemValue" name="x_itemValue" id="x_itemValue" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($core_page_part->itemValue->getPlaceHolder()) ?>" value="<?php echo $core_page_part->itemValue->EditValue ?>"<?php echo $core_page_part->itemValue->EditAttributes() ?>>
</span>
<?php echo $core_page_part->itemValue->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_page_part->description->Visible) { // description ?>
	<div id="r_description" class="form-group">
		<label id="elh_core_page_part_description" for="x_description" class="col-sm-2 control-label ewLabel"><?php echo $core_page_part->description->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_page_part->description->CellAttributes() ?>>
<span id="el_core_page_part_description">
<textarea data-table="core_page_part" data-field="x_description" name="x_description" id="x_description" cols="35" rows="4" placeholder="<?php echo ew_HtmlEncode($core_page_part->description->getPlaceHolder()) ?>"<?php echo $core_page_part->description->EditAttributes() ?>><?php echo $core_page_part->description->EditValue ?></textarea>
</span>
<?php echo $core_page_part->description->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_page_part->sequenceOrder->Visible) { // sequenceOrder ?>
	<div id="r_sequenceOrder" class="form-group">
		<label id="elh_core_page_part_sequenceOrder" for="x_sequenceOrder" class="col-sm-2 control-label ewLabel"><?php echo $core_page_part->sequenceOrder->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_page_part->sequenceOrder->CellAttributes() ?>>
<span id="el_core_page_part_sequenceOrder">
<input type="text" data-table="core_page_part" data-field="x_sequenceOrder" name="x_sequenceOrder" id="x_sequenceOrder" size="30" placeholder="<?php echo ew_HtmlEncode($core_page_part->sequenceOrder->getPlaceHolder()) ?>" value="<?php echo $core_page_part->sequenceOrder->EditValue ?>"<?php echo $core_page_part->sequenceOrder->EditAttributes() ?>>
</span>
<?php echo $core_page_part->sequenceOrder->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_page_part->core_languageID->Visible) { // core_languageID ?>
	<div id="r_core_languageID" class="form-group">
		<label id="elh_core_page_part_core_languageID" for="x_core_languageID" class="col-sm-2 control-label ewLabel"><?php echo $core_page_part->core_languageID->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_page_part->core_languageID->CellAttributes() ?>>
<span id="el_core_page_part_core_languageID">
<select data-table="core_page_part" data-field="x_core_languageID" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_page_part->core_languageID->DisplayValueSeparator) ? json_encode($core_page_part->core_languageID->DisplayValueSeparator) : $core_page_part->core_languageID->DisplayValueSeparator) ?>" id="x_core_languageID" name="x_core_languageID"<?php echo $core_page_part->core_languageID->EditAttributes() ?>>
<?php
if (is_array($core_page_part->core_languageID->EditValue)) {
	$arwrk = $core_page_part->core_languageID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_page_part->core_languageID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_page_part->core_languageID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_page_part->core_languageID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_page_part->core_languageID->CurrentValue) ?>" selected><?php echo $core_page_part->core_languageID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `id` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_language`";
$sWhereWrk = "";
$core_page_part->core_languageID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_page_part->core_languageID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "200", "fn0" => "");
$sSqlWrk = "";
$core_page_part->Lookup_Selecting($core_page_part->core_languageID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_page_part->core_languageID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_languageID" id="s_x_core_languageID" value="<?php echo $core_page_part->core_languageID->LookupFilterQuery() ?>">
</span>
<?php echo $core_page_part->core_languageID->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_page_part->core_statusID->Visible) { // core_statusID ?>
	<div id="r_core_statusID" class="form-group">
		<label id="elh_core_page_part_core_statusID" for="x_core_statusID" class="col-sm-2 control-label ewLabel"><?php echo $core_page_part->core_statusID->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_page_part->core_statusID->CellAttributes() ?>>
<span id="el_core_page_part_core_statusID">
<select data-table="core_page_part" data-field="x_core_statusID" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_page_part->core_statusID->DisplayValueSeparator) ? json_encode($core_page_part->core_statusID->DisplayValueSeparator) : $core_page_part->core_statusID->DisplayValueSeparator) ?>" id="x_core_statusID" name="x_core_statusID"<?php echo $core_page_part->core_statusID->EditAttributes() ?>>
<?php
if (is_array($core_page_part->core_statusID->EditValue)) {
	$arwrk = $core_page_part->core_statusID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_page_part->core_statusID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_page_part->core_statusID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_page_part->core_statusID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_page_part->core_statusID->CurrentValue) ?>" selected><?php echo $core_page_part->core_statusID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_status`";
$sWhereWrk = "";
$core_page_part->core_statusID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_page_part->core_statusID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
$sSqlWrk = "";
$core_page_part->Lookup_Selecting($core_page_part->core_statusID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_page_part->core_statusID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_statusID" id="s_x_core_statusID" value="<?php echo $core_page_part->core_statusID->LookupFilterQuery() ?>">
</span>
<?php echo $core_page_part->core_statusID->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
<div class="form-group">
	<div class="col-sm-offset-2 col-sm-10">
<button class="btn btn-primary ewButton" name="btnAction" id="btnAction" type="submit"><?php echo $Language->Phrase("SaveBtn") ?></button>
<button class="btn btn-default ewButton" name="btnCancel" id="btnCancel" type="button" data-href="<?php echo $core_page_part_edit->getReturnUrl() ?>"><?php echo $Language->Phrase("CancelBtn") ?></button>
	</div>
</div>
<?php if (!isset($core_page_part_edit->Pager)) $core_page_part_edit->Pager = new cPrevNextPager($core_page_part_edit->StartRec, $core_page_part_edit->DisplayRecs, $core_page_part_edit->TotalRecs) ?>
<?php if ($core_page_part_edit->Pager->RecordCount > 0) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($core_page_part_edit->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $core_page_part_edit->PageUrl() ?>start=<?php echo $core_page_part_edit->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($core_page_part_edit->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $core_page_part_edit->PageUrl() ?>start=<?php echo $core_page_part_edit->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $core_page_part_edit->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($core_page_part_edit->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $core_page_part_edit->PageUrl() ?>start=<?php echo $core_page_part_edit->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($core_page_part_edit->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $core_page_part_edit->PageUrl() ?>start=<?php echo $core_page_part_edit->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $core_page_part_edit->Pager->PageCount ?></span>
</div>
<?php } ?>
<div class="clearfix"></div>
</form>
<script type="text/javascript">
fcore_page_partedit.Init();
</script>
<?php
$core_page_part_edit->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$core_page_part_edit->Page_Terminate();
?>
