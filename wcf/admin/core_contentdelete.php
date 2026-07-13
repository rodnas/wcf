<?php
if (session_id() == "") session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg12.php" ?>
<?php include_once ((EW_USE_ADODB) ? "adodb5/adodb.inc.php" : "ewmysql12.php") ?>
<?php include_once "phpfn12.php" ?>
<?php include_once "core_contentinfo.php" ?>
<?php include_once "core_usersinfo.php" ?>
<?php include_once "userfn12.php" ?>
<?php

//
// Page class
//

$core_content_delete = NULL; // Initialize page object first

class ccore_content_delete extends ccore_content {

	// Page ID
	var $PageID = 'delete';

	// Project ID
	var $ProjectID = "{50F03185-E410-4147-AB84-3A88BCD826DB}";

	// Table name
	var $TableName = 'core_content';

	// Page object name
	var $PageObjName = 'core_content_delete';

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

		// Table object (core_content)
		if (!isset($GLOBALS["core_content"]) || get_class($GLOBALS["core_content"]) == "ccore_content") {
			$GLOBALS["core_content"] = &$this;
			$GLOBALS["Table"] = &$GLOBALS["core_content"];
		}

		// Table object (core_users)
		if (!isset($GLOBALS['core_users'])) $GLOBALS['core_users'] = new ccore_users();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'core_content', TRUE);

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
				$this->Page_Terminate(ew_GetUrl("core_contentlist.php"));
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
		global $EW_EXPORT, $core_content;
		if ($this->CustomExport <> "" && $this->CustomExport == $this->Export && array_key_exists($this->CustomExport, $EW_EXPORT)) {
				$sContent = ob_get_contents();
			if ($gsExportFile == "") $gsExportFile = $this->TableVar;
			$class = $EW_EXPORT[$this->CustomExport];
			if (class_exists($class)) {
				$doc = new $class($core_content);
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
			$this->Page_Terminate("core_contentlist.php"); // Prevent SQL injection, return to list

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in core_content class, core_contentinfo.php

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
		$this->core_systemID->setDbValue($rs->fields('core_systemID'));
		$this->core_pageID->setDbValue($rs->fields('core_pageID'));
		$this->core_page_partID->setDbValue($rs->fields('core_page_partID'));
		$this->core_content_typeID->setDbValue($rs->fields('core_content_typeID'));
		$this->contentName->setDbValue($rs->fields('contentName'));
		$this->contentLabel->setDbValue($rs->fields('contentLabel'));
		$this->contentText->setDbValue($rs->fields('contentText'));
		$this->contentHtml->setDbValue($rs->fields('contentHtml'));
		$this->contentImage->Upload->DbValue = $rs->fields('contentImage');
		$this->contentImage->CurrentValue = $this->contentImage->Upload->DbValue;
		$this->imageWidth->setDbValue($rs->fields('imageWidth'));
		$this->imageHeight->setDbValue($rs->fields('imageHeight'));
		$this->contentModalImage->Upload->DbValue = $rs->fields('contentModalImage');
		$this->contentModalImage->CurrentValue = $this->contentModalImage->Upload->DbValue;
		$this->imageWidthModal->setDbValue($rs->fields('imageWidthModal'));
		$this->imageHeightModal->setDbValue($rs->fields('imageHeightModal'));
		$this->contentFile->Upload->DbValue = $rs->fields('contentFile');
		$this->contentFile->CurrentValue = $this->contentFile->Upload->DbValue;
		$this->contentLink->setDbValue($rs->fields('contentLink'));
		$this->description->setDbValue($rs->fields('description'));
		$this->subContent->setDbValue($rs->fields('subContent'));
		$this->core_contentID->setDbValue($rs->fields('core_contentID'));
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
		$this->core_systemID->DbValue = $row['core_systemID'];
		$this->core_pageID->DbValue = $row['core_pageID'];
		$this->core_page_partID->DbValue = $row['core_page_partID'];
		$this->core_content_typeID->DbValue = $row['core_content_typeID'];
		$this->contentName->DbValue = $row['contentName'];
		$this->contentLabel->DbValue = $row['contentLabel'];
		$this->contentText->DbValue = $row['contentText'];
		$this->contentHtml->DbValue = $row['contentHtml'];
		$this->contentImage->Upload->DbValue = $row['contentImage'];
		$this->imageWidth->DbValue = $row['imageWidth'];
		$this->imageHeight->DbValue = $row['imageHeight'];
		$this->contentModalImage->Upload->DbValue = $row['contentModalImage'];
		$this->imageWidthModal->DbValue = $row['imageWidthModal'];
		$this->imageHeightModal->DbValue = $row['imageHeightModal'];
		$this->contentFile->Upload->DbValue = $row['contentFile'];
		$this->contentLink->DbValue = $row['contentLink'];
		$this->description->DbValue = $row['description'];
		$this->subContent->DbValue = $row['subContent'];
		$this->core_contentID->DbValue = $row['core_contentID'];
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
		// core_systemID
		// core_pageID
		// core_page_partID
		// core_content_typeID
		// contentName
		// contentLabel
		// contentText
		// contentHtml
		// contentImage
		// imageWidth
		// imageHeight
		// contentModalImage
		// imageWidthModal
		// imageHeightModal
		// contentFile
		// contentLink
		// description
		// subContent
		// core_contentID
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

		// core_systemID
		if (strval($this->core_systemID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_systemID->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_system`";
		$sWhereWrk = "";
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->core_systemID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->core_systemID->ViewValue = $this->core_systemID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->core_systemID->ViewValue = $this->core_systemID->CurrentValue;
			}
		} else {
			$this->core_systemID->ViewValue = NULL;
		}
		$this->core_systemID->ViewCustomAttributes = "";

		// core_pageID
		if (strval($this->core_pageID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_pageID->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_page`";
		$sWhereWrk = "";
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->core_pageID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->core_pageID->ViewValue = $this->core_pageID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->core_pageID->ViewValue = $this->core_pageID->CurrentValue;
			}
		} else {
			$this->core_pageID->ViewValue = NULL;
		}
		$this->core_pageID->ViewCustomAttributes = "";

		// core_page_partID
		if (strval($this->core_page_partID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_page_partID->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_page_part`";
		$sWhereWrk = "";
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->core_page_partID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->core_page_partID->ViewValue = $this->core_page_partID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->core_page_partID->ViewValue = $this->core_page_partID->CurrentValue;
			}
		} else {
			$this->core_page_partID->ViewValue = NULL;
		}
		$this->core_page_partID->ViewCustomAttributes = "";

		// core_content_typeID
		if (strval($this->core_content_typeID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_content_typeID->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_content_type`";
		$sWhereWrk = "";
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->core_content_typeID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->core_content_typeID->ViewValue = $this->core_content_typeID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->core_content_typeID->ViewValue = $this->core_content_typeID->CurrentValue;
			}
		} else {
			$this->core_content_typeID->ViewValue = NULL;
		}
		$this->core_content_typeID->ViewCustomAttributes = "";

		// contentName
		$this->contentName->ViewValue = $this->contentName->CurrentValue;
		$this->contentName->ViewCustomAttributes = "";

		// contentLabel
		$this->contentLabel->ViewValue = $this->contentLabel->CurrentValue;
		$this->contentLabel->ViewCustomAttributes = "";

		// contentImage
		$this->contentImage->UploadPath = "../content/image/";
		if (!ew_Empty($this->contentImage->Upload->DbValue)) {
			$this->contentImage->ImageWidth = 100;
			$this->contentImage->ImageHeight = 0;
			$this->contentImage->ImageAlt = $this->contentImage->FldAlt();
			$this->contentImage->ViewValue = $this->contentImage->Upload->DbValue;
		} else {
			$this->contentImage->ViewValue = "";
		}
		$this->contentImage->ViewCustomAttributes = "";

		// imageWidth
		$this->imageWidth->ViewValue = $this->imageWidth->CurrentValue;
		$this->imageWidth->ViewCustomAttributes = "";

		// imageHeight
		$this->imageHeight->ViewValue = $this->imageHeight->CurrentValue;
		$this->imageHeight->ViewCustomAttributes = "";

		// contentModalImage
		$this->contentModalImage->UploadPath = "../content/image/modal/";
		if (!ew_Empty($this->contentModalImage->Upload->DbValue)) {
			$this->contentModalImage->ImageWidth = 100;
			$this->contentModalImage->ImageHeight = 0;
			$this->contentModalImage->ImageAlt = $this->contentModalImage->FldAlt();
			$this->contentModalImage->ViewValue = $this->contentModalImage->Upload->DbValue;
		} else {
			$this->contentModalImage->ViewValue = "";
		}
		$this->contentModalImage->ViewCustomAttributes = "";

		// imageWidthModal
		$this->imageWidthModal->ViewValue = $this->imageWidthModal->CurrentValue;
		$this->imageWidthModal->ViewCustomAttributes = "";

		// imageHeightModal
		$this->imageHeightModal->ViewValue = $this->imageHeightModal->CurrentValue;
		$this->imageHeightModal->ViewCustomAttributes = "";

		// subContent
		if (strval($this->subContent->CurrentValue) <> "") {
			$this->subContent->ViewValue = "";
			$arwrk = explode(",", strval($this->subContent->CurrentValue));
			$cnt = count($arwrk);
			for ($ari = 0; $ari < $cnt; $ari++) {
				$this->subContent->ViewValue .= $this->subContent->OptionCaption(trim($arwrk[$ari]));
				if ($ari < $cnt-1) $this->subContent->ViewValue .= ew_ViewOptionSeparator($ari);
			}
		} else {
			$this->subContent->ViewValue = NULL;
		}
		$this->subContent->ViewCustomAttributes = "";

		// core_contentID
		if (strval($this->core_contentID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_contentID->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `contentLabel` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_content`";
		$sWhereWrk = "";
		$lookuptblfilter = "subContent!=''";
		ew_AddFilter($sWhereWrk, $lookuptblfilter);
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->core_contentID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->core_contentID->ViewValue = $this->core_contentID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->core_contentID->ViewValue = $this->core_contentID->CurrentValue;
			}
		} else {
			$this->core_contentID->ViewValue = NULL;
		}
		$this->core_contentID->ViewCustomAttributes = "";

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

			// core_systemID
			$this->core_systemID->LinkCustomAttributes = "";
			$this->core_systemID->HrefValue = "";
			$this->core_systemID->TooltipValue = "";

			// core_pageID
			$this->core_pageID->LinkCustomAttributes = "";
			$this->core_pageID->HrefValue = "";
			$this->core_pageID->TooltipValue = "";

			// core_page_partID
			$this->core_page_partID->LinkCustomAttributes = "";
			$this->core_page_partID->HrefValue = "";
			$this->core_page_partID->TooltipValue = "";

			// core_content_typeID
			$this->core_content_typeID->LinkCustomAttributes = "";
			$this->core_content_typeID->HrefValue = "";
			$this->core_content_typeID->TooltipValue = "";

			// contentName
			$this->contentName->LinkCustomAttributes = "";
			$this->contentName->HrefValue = "";
			$this->contentName->TooltipValue = "";

			// contentLabel
			$this->contentLabel->LinkCustomAttributes = "";
			$this->contentLabel->HrefValue = "";
			$this->contentLabel->TooltipValue = "";

			// contentImage
			$this->contentImage->LinkCustomAttributes = "";
			$this->contentImage->UploadPath = "../content/image/";
			if (!ew_Empty($this->contentImage->Upload->DbValue)) {
				$this->contentImage->HrefValue = "%u"; // Add prefix/suffix
				$this->contentImage->LinkAttrs["target"] = ""; // Add target
				if ($this->Export <> "") $this->contentImage->HrefValue = ew_ConvertFullUrl($this->contentImage->HrefValue);
			} else {
				$this->contentImage->HrefValue = "";
			}
			$this->contentImage->HrefValue2 = $this->contentImage->UploadPath . $this->contentImage->Upload->DbValue;
			$this->contentImage->TooltipValue = "";
			if ($this->contentImage->UseColorbox) {
				$this->contentImage->LinkAttrs["title"] = $Language->Phrase("ViewImageGallery");
				$this->contentImage->LinkAttrs["data-rel"] = "core_content_x_contentImage";

				//$this->contentImage->LinkAttrs["class"] = "ewLightbox ewTooltip img-thumbnail";
				//$this->contentImage->LinkAttrs["data-placement"] = "bottom";
				//$this->contentImage->LinkAttrs["data-container"] = "body";

				$this->contentImage->LinkAttrs["class"] = "ewLightbox img-thumbnail";
			}

			// contentModalImage
			$this->contentModalImage->LinkCustomAttributes = "";
			$this->contentModalImage->UploadPath = "../content/image/modal/";
			if (!ew_Empty($this->contentModalImage->Upload->DbValue)) {
				$this->contentModalImage->HrefValue = "%u"; // Add prefix/suffix
				$this->contentModalImage->LinkAttrs["target"] = ""; // Add target
				if ($this->Export <> "") $this->contentModalImage->HrefValue = ew_ConvertFullUrl($this->contentModalImage->HrefValue);
			} else {
				$this->contentModalImage->HrefValue = "";
			}
			$this->contentModalImage->HrefValue2 = $this->contentModalImage->UploadPath . $this->contentModalImage->Upload->DbValue;
			$this->contentModalImage->TooltipValue = "";
			if ($this->contentModalImage->UseColorbox) {
				$this->contentModalImage->LinkAttrs["title"] = $Language->Phrase("ViewImageGallery");
				$this->contentModalImage->LinkAttrs["data-rel"] = "core_content_x_contentModalImage";

				//$this->contentModalImage->LinkAttrs["class"] = "ewLightbox ewTooltip img-thumbnail";
				//$this->contentModalImage->LinkAttrs["data-placement"] = "bottom";
				//$this->contentModalImage->LinkAttrs["data-container"] = "body";

				$this->contentModalImage->LinkAttrs["class"] = "ewLightbox img-thumbnail";
			}

			// subContent
			$this->subContent->LinkCustomAttributes = "";
			$this->subContent->HrefValue = "";
			$this->subContent->TooltipValue = "";

			// core_contentID
			$this->core_contentID->LinkCustomAttributes = "";
			$this->core_contentID->HrefValue = "";
			$this->core_contentID->TooltipValue = "";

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
				$this->contentImage->OldUploadPath = "../content/image/";
				$OldFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $row['contentImage']);
				$FileCount = count($OldFiles);
				for ($i = 0; $i < $FileCount; $i++) {
					@unlink(ew_UploadPathEx(TRUE, $this->contentImage->OldUploadPath) . $OldFiles[$i]);
				}
				$this->contentModalImage->OldUploadPath = "../content/image/modal/";
				$OldFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $row['contentModalImage']);
				$FileCount = count($OldFiles);
				for ($i = 0; $i < $FileCount; $i++) {
					@unlink(ew_UploadPathEx(TRUE, $this->contentModalImage->OldUploadPath) . $OldFiles[$i]);
				}
				$this->contentFile->OldUploadPath = "../content/file/";
				@unlink(ew_UploadPathEx(TRUE, $this->contentFile->OldUploadPath) . $row['contentFile']);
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
		$Breadcrumb->Add("list", $this->TableVar, "core_contentlist.php", "", $this->TableVar, TRUE);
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
if (!isset($core_content_delete)) $core_content_delete = new ccore_content_delete();

// Page init
$core_content_delete->Page_Init();

// Page main
$core_content_delete->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$core_content_delete->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "delete";
var CurrentForm = fcore_contentdelete = new ew_Form("fcore_contentdelete", "delete");

// Form_CustomValidate event
fcore_contentdelete.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fcore_contentdelete.ValidateRequired = true;
<?php } else { ?>
fcore_contentdelete.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fcore_contentdelete.Lists["x_core_systemID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentdelete.Lists["x_core_pageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentdelete.Lists["x_core_page_partID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentdelete.Lists["x_core_content_typeID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentdelete.Lists["x_subContent[]"] = {"LinkField":"","Ajax":false,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentdelete.Lists["x_subContent[]"].Options = <?php echo json_encode($core_content->subContent->Options()) ?>;
fcore_contentdelete.Lists["x_core_contentID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_contentLabel","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentdelete.Lists["x_core_languageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_id","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentdelete.Lists["x_core_statusID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<?php

// Load records for display
if ($core_content_delete->Recordset = $core_content_delete->LoadRecordset())
	$core_content_deleteTotalRecs = $core_content_delete->Recordset->RecordCount(); // Get record count
if ($core_content_deleteTotalRecs <= 0) { // No record found, exit
	if ($core_content_delete->Recordset)
		$core_content_delete->Recordset->Close();
	$core_content_delete->Page_Terminate("core_contentlist.php"); // Return to list
}
?>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php $core_content_delete->ShowPageHeader(); ?>
<?php
$core_content_delete->ShowMessage();
?>
<form name="fcore_contentdelete" id="fcore_contentdelete" class="form-inline ewForm ewDeleteForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($core_content_delete->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $core_content_delete->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="core_content">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($core_content_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode($EW_COMPOSITE_KEY_SEPARATOR, $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo ew_HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="ewGrid">
<div class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<table class="table ewTable">
<?php echo $core_content->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
<?php if ($core_content->id->Visible) { // id ?>
		<th><span id="elh_core_content_id" class="core_content_id"><?php echo $core_content->id->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->core_systemID->Visible) { // core_systemID ?>
		<th><span id="elh_core_content_core_systemID" class="core_content_core_systemID"><?php echo $core_content->core_systemID->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->core_pageID->Visible) { // core_pageID ?>
		<th><span id="elh_core_content_core_pageID" class="core_content_core_pageID"><?php echo $core_content->core_pageID->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->core_page_partID->Visible) { // core_page_partID ?>
		<th><span id="elh_core_content_core_page_partID" class="core_content_core_page_partID"><?php echo $core_content->core_page_partID->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->core_content_typeID->Visible) { // core_content_typeID ?>
		<th><span id="elh_core_content_core_content_typeID" class="core_content_core_content_typeID"><?php echo $core_content->core_content_typeID->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->contentName->Visible) { // contentName ?>
		<th><span id="elh_core_content_contentName" class="core_content_contentName"><?php echo $core_content->contentName->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->contentLabel->Visible) { // contentLabel ?>
		<th><span id="elh_core_content_contentLabel" class="core_content_contentLabel"><?php echo $core_content->contentLabel->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->contentImage->Visible) { // contentImage ?>
		<th><span id="elh_core_content_contentImage" class="core_content_contentImage"><?php echo $core_content->contentImage->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->contentModalImage->Visible) { // contentModalImage ?>
		<th><span id="elh_core_content_contentModalImage" class="core_content_contentModalImage"><?php echo $core_content->contentModalImage->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->subContent->Visible) { // subContent ?>
		<th><span id="elh_core_content_subContent" class="core_content_subContent"><?php echo $core_content->subContent->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->core_contentID->Visible) { // core_contentID ?>
		<th><span id="elh_core_content_core_contentID" class="core_content_core_contentID"><?php echo $core_content->core_contentID->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->sequenceOrder->Visible) { // sequenceOrder ?>
		<th><span id="elh_core_content_sequenceOrder" class="core_content_sequenceOrder"><?php echo $core_content->sequenceOrder->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->core_languageID->Visible) { // core_languageID ?>
		<th><span id="elh_core_content_core_languageID" class="core_content_core_languageID"><?php echo $core_content->core_languageID->FldCaption() ?></span></th>
<?php } ?>
<?php if ($core_content->core_statusID->Visible) { // core_statusID ?>
		<th><span id="elh_core_content_core_statusID" class="core_content_core_statusID"><?php echo $core_content->core_statusID->FldCaption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$core_content_delete->RecCnt = 0;
$i = 0;
while (!$core_content_delete->Recordset->EOF) {
	$core_content_delete->RecCnt++;
	$core_content_delete->RowCnt++;

	// Set row properties
	$core_content->ResetAttrs();
	$core_content->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$core_content_delete->LoadRowValues($core_content_delete->Recordset);

	// Render row
	$core_content_delete->RenderRow();
?>
	<tr<?php echo $core_content->RowAttributes() ?>>
<?php if ($core_content->id->Visible) { // id ?>
		<td<?php echo $core_content->id->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_id" class="core_content_id">
<span<?php echo $core_content->id->ViewAttributes() ?>>
<?php echo $core_content->id->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->core_systemID->Visible) { // core_systemID ?>
		<td<?php echo $core_content->core_systemID->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_core_systemID" class="core_content_core_systemID">
<span<?php echo $core_content->core_systemID->ViewAttributes() ?>>
<?php echo $core_content->core_systemID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->core_pageID->Visible) { // core_pageID ?>
		<td<?php echo $core_content->core_pageID->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_core_pageID" class="core_content_core_pageID">
<span<?php echo $core_content->core_pageID->ViewAttributes() ?>>
<?php echo $core_content->core_pageID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->core_page_partID->Visible) { // core_page_partID ?>
		<td<?php echo $core_content->core_page_partID->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_core_page_partID" class="core_content_core_page_partID">
<span<?php echo $core_content->core_page_partID->ViewAttributes() ?>>
<?php echo $core_content->core_page_partID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->core_content_typeID->Visible) { // core_content_typeID ?>
		<td<?php echo $core_content->core_content_typeID->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_core_content_typeID" class="core_content_core_content_typeID">
<span<?php echo $core_content->core_content_typeID->ViewAttributes() ?>>
<?php echo $core_content->core_content_typeID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->contentName->Visible) { // contentName ?>
		<td<?php echo $core_content->contentName->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_contentName" class="core_content_contentName">
<span<?php echo $core_content->contentName->ViewAttributes() ?>>
<?php echo $core_content->contentName->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->contentLabel->Visible) { // contentLabel ?>
		<td<?php echo $core_content->contentLabel->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_contentLabel" class="core_content_contentLabel">
<span<?php echo $core_content->contentLabel->ViewAttributes() ?>>
<?php echo $core_content->contentLabel->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->contentImage->Visible) { // contentImage ?>
		<td<?php echo $core_content->contentImage->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_contentImage" class="core_content_contentImage">
<span>
<?php echo ew_GetFileViewTag($core_content->contentImage, $core_content->contentImage->ListViewValue()) ?>
</span>
</span>
</td>
<?php } ?>
<?php if ($core_content->contentModalImage->Visible) { // contentModalImage ?>
		<td<?php echo $core_content->contentModalImage->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_contentModalImage" class="core_content_contentModalImage">
<span>
<?php echo ew_GetFileViewTag($core_content->contentModalImage, $core_content->contentModalImage->ListViewValue()) ?>
</span>
</span>
</td>
<?php } ?>
<?php if ($core_content->subContent->Visible) { // subContent ?>
		<td<?php echo $core_content->subContent->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_subContent" class="core_content_subContent">
<span<?php echo $core_content->subContent->ViewAttributes() ?>>
<?php echo $core_content->subContent->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->core_contentID->Visible) { // core_contentID ?>
		<td<?php echo $core_content->core_contentID->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_core_contentID" class="core_content_core_contentID">
<span<?php echo $core_content->core_contentID->ViewAttributes() ?>>
<?php echo $core_content->core_contentID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->sequenceOrder->Visible) { // sequenceOrder ?>
		<td<?php echo $core_content->sequenceOrder->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_sequenceOrder" class="core_content_sequenceOrder">
<span<?php echo $core_content->sequenceOrder->ViewAttributes() ?>>
<?php echo $core_content->sequenceOrder->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->core_languageID->Visible) { // core_languageID ?>
		<td<?php echo $core_content->core_languageID->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_core_languageID" class="core_content_core_languageID">
<span<?php echo $core_content->core_languageID->ViewAttributes() ?>>
<?php echo $core_content->core_languageID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($core_content->core_statusID->Visible) { // core_statusID ?>
		<td<?php echo $core_content->core_statusID->CellAttributes() ?>>
<span id="el<?php echo $core_content_delete->RowCnt ?>_core_content_core_statusID" class="core_content_core_statusID">
<span<?php echo $core_content->core_statusID->ViewAttributes() ?>>
<?php echo $core_content->core_statusID->ListViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$core_content_delete->Recordset->MoveNext();
}
$core_content_delete->Recordset->Close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ewButton" name="btnAction" id="btnAction" type="submit"><?php echo $Language->Phrase("DeleteBtn") ?></button>
<button class="btn btn-default ewButton" name="btnCancel" id="btnCancel" type="button" data-href="<?php echo $core_content_delete->getReturnUrl() ?>"><?php echo $Language->Phrase("CancelBtn") ?></button>
</div>
</form>
<script type="text/javascript">
fcore_contentdelete.Init();
</script>
<?php
$core_content_delete->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$core_content_delete->Page_Terminate();
?>
