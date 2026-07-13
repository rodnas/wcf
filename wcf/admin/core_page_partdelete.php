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

$core_page_part_delete = NULL; // Initialize page object first

class ccore_page_part_delete extends ccore_page_part {

	// Page ID
	var $PageID = 'delete';

	// Project ID
	var $ProjectID = "{50F03185-E410-4147-AB84-3A88BCD826DB}";

	// Table name
	var $TableName = 'core_page_part';

	// Page object name
	var $PageObjName = 'core_page_part_delete';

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
			define("EW_PAGE_ID", 'delete', TRUE);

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
		if (!$Security->CanDelete()) {
			$Security->SaveLastUrl();
			$this->setFailureMessage($Language->Phrase("NoPermission")); // Set no permission
			if ($Security->CanList())
				$this->Page_Terminate(ew_GetUrl("core_page_partlist.php"));
			else
				$this->Page_Terminate(ew_GetUrl("login.php"));
		}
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
	var $DbMasterFilter = "";
	var $DbDetailFilter = "";
	var $StartRec;
	var $TotalRecs = 0;
	var $RecCnt;
	var $RecKeys = array();
	var $Recordset;
	var $StartRowCnt = 1;
	var $RowCnt = 0;

	//
	// Page main
	//
	function Page_Main() {
		global $Language;

		// Set up Breadcrumb
		$this->SetupBreadcrumb();

		// Load key parameters
		$this->RecKeys = $this->GetRecordKeys(); // Load record keys
		$sFilter = $this->GetKeyFilter();
		if ($sFilter == "")
			$this->Page_Terminate("core_page_partlist.php"); // Prevent SQL injection, return to list

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in core_page_part class, core_page_partinfo.php

		$this->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$this->CurrentAction = $_POST["a_delete"];
		} else {
			$this->CurrentAction = "I"; // Display record
		}
		switch ($this->CurrentAction) {
			case "D": // Delete
				$this->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // Delete rows
					if ($this->getSuccessMessage() == "")
						$this->setSuccessMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($this->getReturnUrl()); // Return to caller
				}
		}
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

		$this->insertUserID->CellCssStyle = "white-space: nowrap;";

		// insertWhen
		$this->insertWhen->CellCssStyle = "white-space: nowrap;";

		// modifyUserID
		$this->modifyUserID->CellCssStyle = "white-space: nowrap;";

		// modifyWhen
		$this->modifyWhen->CellCssStyle = "white-space: nowrap;";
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
		}

		// Call Row Rendered event
		if ($this->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$this->Row_Rendered();
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $Language, $Security;
		if (!$Security->CanDelete()) {
			$this->setFailureMessage($Language->Phrase("NoDeletePermission")); // No delete permission
			return FALSE;
		}
		$DeleteRows = TRUE;
		$sSql = $this->SQL();
		$conn = &$this->Connection();
		$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setFailureMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;

		//} else {
		//	$this->LoadRowValues($rs); // Load row values

		}
		$rows = ($rs) ? $rs->GetRows() : array();
		$conn->BeginTrans();

		// Clone old rows
		$rsold = $rows;
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $this->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= $GLOBALS["EW_COMPOSITE_KEY_SEPARATOR"];
				$sThisKey .= $row['id'];
				$this->LoadDbValues($row);
				$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
				$DeleteRows = $this->Delete($row); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($this->getSuccessMessage() <> "" || $this->getFailureMessage() <> "") {

				// Use the message, do nothing
			} elseif ($this->CancelMessage <> "") {
				$this->setFailureMessage($this->CancelMessage);
				$this->CancelMessage = "";
			} else {
				$this->setFailureMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$this->Row_Deleted($row);
			}
		}
		return $DeleteRows;
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, "core_page_partlist.php", "", $this->TableVar, TRUE);
		$PageId = "delete";
		$Breadcrumb->Add("delete", $PageId, $url);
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
}
?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
if (!isset($core_page_part_delete)) $core_page_part_delete = new ccore_page_part_delete();

// Page init
$core_page_part_delete->Page_Init();

// Page main
$core_page_part_delete->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$core_page_part_delete->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "delete";
var CurrentForm = fcore_page_partdelete = new ew_Form("fcore_page_partdelete", "delete");

// Form_CustomValidate event
fcore_page_partdelete.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fcore_page_partdelete.ValidateRequired = true;
<?php } else { ?>
fcore_page_partdelete.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fcore_page_partdelete.Lists["x_core_languageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_id","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_page_partdelete.Lists["x_core_statusID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<?php

// Load records for display
if ($core_page_part_delete->Recordset = $core_page_part_delete->LoadRecordset())
	$core_page_part_deleteTotalRecs = $core_page_part_delete->Recordset->RecordCount(); // Get record count
if ($core_page_part_deleteTotalRecs <= 0) { // No record found, exit
	if ($core_page_part_delete->Recordset)
		$core_page_part_delete->Recordset->Close();
	$core_page_part_delete->Page_Terminate("core_page_partlist.php"); // Return to list
}
?>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php $core_page_part_delete->ShowPageHeader(); ?>
<?php
$core_page_part_delete->ShowMessage();
?>
<form name="fcore_page_partdelete" id="fcore_page_partdelete" class="form-inline ewForm ewDeleteForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($core_page_part_delete->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $core_page_part_delete->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="core_page_part">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($core_page_part_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode($EW_COMPOSITE_KEY_SEPARATOR, $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo ew_HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="ewGrid">
<div class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<table class="table ewTable">
<?php echo $core_page_part->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
<?php if ($core_page_part->id->Visible) { // id ?>
		<th><span id="elh_core_page_part_id" class="core_page_part_id"><?php echo $core_page_part->id->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_page_part->name->Visible) { // name ?>
		<th><span id="elh_core_page_part_name" class="core_page_part_name"><?php echo $core_page_part->name->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_page_part->itemValue->Visible) { // itemValue ?>
		<th><span id="elh_core_page_part_itemValue" class="core_page_part_itemValue"><?php echo $core_page_part->itemValue->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_page_part->sequenceOrder->Visible) { // sequenceOrder ?>
		<th><span id="elh_core_page_part_sequenceOrder" class="core_page_part_sequenceOrder"><?php echo $core_page_part->sequenceOrder->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_page_part->core_languageID->Visible) { // core_languageID ?>
		<th><span id="elh_core_page_part_core_languageID" class="core_page_part_core_languageID"><?php echo $core_page_part->core_languageID->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_page_part->core_statusID->Visible) { // core_statusID ?>
		<th><span id="elh_core_page_part_core_statusID" class="core_page_part_core_statusID"><?php echo $core_page_part->core_statusID->FldCaption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$core_page_part_delete->RecCnt = 0;
$i = 0;
while (!$core_page_part_delete->Recordset->EOF) {
	$core_page_part_delete->RecCnt++;
	$core_page_part_delete->RowCnt++;

	// Set row properties
	$core_page_part->ResetAttrs();
	$core_page_part->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$core_page_part_delete->LoadRowValues($core_page_part_delete->Recordset);

	// Render row
	$core_page_part_delete->RenderRow();
?>
	<tr<?php echo $core_page_part->RowAttributes() ?>>
<?php if ($core_page_part->id->Visible) { // id ?>
		<td<?php echo $core_page_part->id->CellAttributes() ?>>
<span id="el<?php echo $core_page_part_delete->RowCnt ?>_core_page_part_id" class="core_page_part_id">
<span<?php echo $core_page_part->id->ViewAttributes() ?>>
<?php echo $core_page_part->id->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_page_part->name->Visible) { // name ?>
		<td<?php echo $core_page_part->name->CellAttributes() ?>>
<span id="el<?php echo $core_page_part_delete->RowCnt ?>_core_page_part_name" class="core_page_part_name">
<span<?php echo $core_page_part->name->ViewAttributes() ?>>
<?php echo $core_page_part->name->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_page_part->itemValue->Visible) { // itemValue ?>
		<td<?php echo $core_page_part->itemValue->CellAttributes() ?>>
<span id="el<?php echo $core_page_part_delete->RowCnt ?>_core_page_part_itemValue" class="core_page_part_itemValue">
<span<?php echo $core_page_part->itemValue->ViewAttributes() ?>>
<?php echo $core_page_part->itemValue->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_page_part->sequenceOrder->Visible) { // sequenceOrder ?>
		<td<?php echo $core_page_part->sequenceOrder->CellAttributes() ?>>
<span id="el<?php echo $core_page_part_delete->RowCnt ?>_core_page_part_sequenceOrder" class="core_page_part_sequenceOrder">
<span<?php echo $core_page_part->sequenceOrder->ViewAttributes() ?>>
<?php echo $core_page_part->sequenceOrder->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_page_part->core_languageID->Visible) { // core_languageID ?>
		<td<?php echo $core_page_part->core_languageID->CellAttributes() ?>>
<span id="el<?php echo $core_page_part_delete->RowCnt ?>_core_page_part_core_languageID" class="core_page_part_core_languageID">
<span<?php echo $core_page_part->core_languageID->ViewAttributes() ?>>
<?php echo $core_page_part->core_languageID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_page_part->core_statusID->Visible) { // core_statusID ?>
		<td<?php echo $core_page_part->core_statusID->CellAttributes() ?>>
<span id="el<?php echo $core_page_part_delete->RowCnt ?>_core_page_part_core_statusID" class="core_page_part_core_statusID">
<span<?php echo $core_page_part->core_statusID->ViewAttributes() ?>>
<?php echo $core_page_part->core_statusID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$core_page_part_delete->Recordset->MoveNext();
}
$core_page_part_delete->Recordset->Close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ewButton" name="btnAction" id="btnAction" type="submit"><?php echo $Language->Phrase("DeleteBtn") ?></button>
<button class="btn btn-default ewButton" name="btnCancel" id="btnCancel" type="button" data-href="<?php echo $core_page_part_delete->getReturnUrl() ?>"><?php echo $Language->Phrase("CancelBtn") ?></button>
</div>
</form>
<script type="text/javascript">
fcore_page_partdelete.Init();
</script>
<?php
$core_page_part_delete->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$core_page_part_delete->Page_Terminate();
?>
