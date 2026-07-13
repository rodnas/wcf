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

$core_content_edit = NULL; // Initialize page object first

class ccore_content_edit extends ccore_content {

	// Page ID
	var $PageID = 'edit';

	// Project ID
	var $ProjectID = "{50F03185-E410-4147-AB84-3A88BCD826DB}";

	// Table name
	var $TableName = 'core_content';

	// Page object name
	var $PageObjName = 'core_content_edit';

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
			define("EW_PAGE_ID", 'edit', TRUE);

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
		if (!$Security->CanEdit()) {
			$Security->SaveLastUrl();
			$this->setFailureMessage($Language->Phrase("NoPermission")); // Set no permission
			if ($Security->CanList())
				$this->Page_Terminate(ew_GetUrl("core_contentlist.php"));
			else
				$this->Page_Terminate(ew_GetUrl("login.php"));
		}

		// Create form object
		$objForm = new cFormObj();
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action
		$this->id->Visible = !$this->IsAdd() && !$this->IsCopy() && !$this->IsGridAdd();

		// Set up multi page object
		$this->SetupMultiPages();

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
	var $MultiPages; // Multi pages object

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
			$this->Page_Terminate("core_contentlist.php"); // Return to list page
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
					$this->Page_Terminate("core_contentlist.php"); // Return to list page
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
		$this->contentImage->Upload->Index = $objForm->Index;
		$this->contentImage->Upload->UploadFile();
		$this->contentImage->CurrentValue = $this->contentImage->Upload->FileName;
		$this->contentModalImage->Upload->Index = $objForm->Index;
		$this->contentModalImage->Upload->UploadFile();
		$this->contentModalImage->CurrentValue = $this->contentModalImage->Upload->FileName;
		$this->contentFile->Upload->Index = $objForm->Index;
		$this->contentFile->Upload->UploadFile();
		$this->contentFile->CurrentValue = $this->contentFile->Upload->FileName;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm;
		$this->GetUploadFiles(); // Get upload files
		if (!$this->id->FldIsDetailKey)
			$this->id->setFormValue($objForm->GetValue("x_id"));
		if (!$this->core_systemID->FldIsDetailKey) {
			$this->core_systemID->setFormValue($objForm->GetValue("x_core_systemID"));
		}
		if (!$this->core_pageID->FldIsDetailKey) {
			$this->core_pageID->setFormValue($objForm->GetValue("x_core_pageID"));
		}
		if (!$this->core_page_partID->FldIsDetailKey) {
			$this->core_page_partID->setFormValue($objForm->GetValue("x_core_page_partID"));
		}
		if (!$this->core_content_typeID->FldIsDetailKey) {
			$this->core_content_typeID->setFormValue($objForm->GetValue("x_core_content_typeID"));
		}
		if (!$this->contentName->FldIsDetailKey) {
			$this->contentName->setFormValue($objForm->GetValue("x_contentName"));
		}
		if (!$this->contentLabel->FldIsDetailKey) {
			$this->contentLabel->setFormValue($objForm->GetValue("x_contentLabel"));
		}
		if (!$this->contentText->FldIsDetailKey) {
			$this->contentText->setFormValue($objForm->GetValue("x_contentText"));
		}
		if (!$this->contentHtml->FldIsDetailKey) {
			$this->contentHtml->setFormValue($objForm->GetValue("x_contentHtml"));
		}
		if (!$this->imageWidth->FldIsDetailKey) {
			$this->imageWidth->setFormValue($objForm->GetValue("x_imageWidth"));
		}
		if (!$this->imageHeight->FldIsDetailKey) {
			$this->imageHeight->setFormValue($objForm->GetValue("x_imageHeight"));
		}
		if (!$this->imageWidthModal->FldIsDetailKey) {
			$this->imageWidthModal->setFormValue($objForm->GetValue("x_imageWidthModal"));
		}
		if (!$this->imageHeightModal->FldIsDetailKey) {
			$this->imageHeightModal->setFormValue($objForm->GetValue("x_imageHeightModal"));
		}
		if (!$this->contentLink->FldIsDetailKey) {
			$this->contentLink->setFormValue($objForm->GetValue("x_contentLink"));
		}
		if (!$this->description->FldIsDetailKey) {
			$this->description->setFormValue($objForm->GetValue("x_description"));
		}
		if (!$this->subContent->FldIsDetailKey) {
			$this->subContent->setFormValue($objForm->GetValue("x_subContent"));
		}
		if (!$this->core_contentID->FldIsDetailKey) {
			$this->core_contentID->setFormValue($objForm->GetValue("x_core_contentID"));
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
		$this->core_systemID->CurrentValue = $this->core_systemID->FormValue;
		$this->core_pageID->CurrentValue = $this->core_pageID->FormValue;
		$this->core_page_partID->CurrentValue = $this->core_page_partID->FormValue;
		$this->core_content_typeID->CurrentValue = $this->core_content_typeID->FormValue;
		$this->contentName->CurrentValue = $this->contentName->FormValue;
		$this->contentLabel->CurrentValue = $this->contentLabel->FormValue;
		$this->contentText->CurrentValue = $this->contentText->FormValue;
		$this->contentHtml->CurrentValue = $this->contentHtml->FormValue;
		$this->imageWidth->CurrentValue = $this->imageWidth->FormValue;
		$this->imageHeight->CurrentValue = $this->imageHeight->FormValue;
		$this->imageWidthModal->CurrentValue = $this->imageWidthModal->FormValue;
		$this->imageHeightModal->CurrentValue = $this->imageHeightModal->FormValue;
		$this->contentLink->CurrentValue = $this->contentLink->FormValue;
		$this->description->CurrentValue = $this->description->FormValue;
		$this->subContent->CurrentValue = $this->subContent->FormValue;
		$this->core_contentID->CurrentValue = $this->core_contentID->FormValue;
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
		// insertWhen
		// modifyUserID
		// modifyWhen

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

		// contentText
		$this->contentText->ViewValue = $this->contentText->CurrentValue;
		$this->contentText->ViewCustomAttributes = "";

		// contentHtml
		$this->contentHtml->ViewValue = $this->contentHtml->CurrentValue;
		$this->contentHtml->ViewCustomAttributes = "";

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

		// contentFile
		$this->contentFile->UploadPath = "../content/file/";
		if (!ew_Empty($this->contentFile->Upload->DbValue)) {
			$this->contentFile->ViewValue = $this->contentFile->Upload->DbValue;
		} else {
			$this->contentFile->ViewValue = "";
		}
		$this->contentFile->ViewCustomAttributes = "";

		// contentLink
		$this->contentLink->ViewValue = $this->contentLink->CurrentValue;
		$this->contentLink->ViewCustomAttributes = "";

		// description
		$this->description->ViewValue = $this->description->CurrentValue;
		$this->description->ViewCustomAttributes = "";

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

			// contentText
			$this->contentText->LinkCustomAttributes = "";
			$this->contentText->HrefValue = "";
			$this->contentText->TooltipValue = "";

			// contentHtml
			$this->contentHtml->LinkCustomAttributes = "";
			$this->contentHtml->HrefValue = "";
			$this->contentHtml->TooltipValue = "";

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

			// imageWidth
			$this->imageWidth->LinkCustomAttributes = "";
			$this->imageWidth->HrefValue = "";
			$this->imageWidth->TooltipValue = "";

			// imageHeight
			$this->imageHeight->LinkCustomAttributes = "";
			$this->imageHeight->HrefValue = "";
			$this->imageHeight->TooltipValue = "";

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

			// imageWidthModal
			$this->imageWidthModal->LinkCustomAttributes = "";
			$this->imageWidthModal->HrefValue = "";
			$this->imageWidthModal->TooltipValue = "";

			// imageHeightModal
			$this->imageHeightModal->LinkCustomAttributes = "";
			$this->imageHeightModal->HrefValue = "";
			$this->imageHeightModal->TooltipValue = "";

			// contentFile
			$this->contentFile->LinkCustomAttributes = "";
			$this->contentFile->HrefValue = "";
			$this->contentFile->HrefValue2 = $this->contentFile->UploadPath . $this->contentFile->Upload->DbValue;
			$this->contentFile->TooltipValue = "";

			// contentLink
			$this->contentLink->LinkCustomAttributes = "";
			$this->contentLink->HrefValue = "";
			$this->contentLink->TooltipValue = "";

			// description
			$this->description->LinkCustomAttributes = "";
			$this->description->HrefValue = "";
			$this->description->TooltipValue = "";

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

			// core_systemID
			$this->core_systemID->EditAttrs["class"] = "form-control";
			$this->core_systemID->EditCustomAttributes = "";
			if (trim(strval($this->core_systemID->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_systemID->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `core_system`";
			$sWhereWrk = "";
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->core_systemID, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), "", "", "", "", "", "", ""));
			$this->core_systemID->EditValue = $arwrk;

			// core_pageID
			$this->core_pageID->EditAttrs["class"] = "form-control";
			$this->core_pageID->EditCustomAttributes = "";
			if (trim(strval($this->core_pageID->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_pageID->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `core_page`";
			$sWhereWrk = "";
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->core_pageID, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), "", "", "", "", "", "", ""));
			$this->core_pageID->EditValue = $arwrk;

			// core_page_partID
			$this->core_page_partID->EditAttrs["class"] = "form-control";
			$this->core_page_partID->EditCustomAttributes = "";
			if (trim(strval($this->core_page_partID->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_page_partID->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `core_page_part`";
			$sWhereWrk = "";
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->core_page_partID, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), "", "", "", "", "", "", ""));
			$this->core_page_partID->EditValue = $arwrk;

			// core_content_typeID
			$this->core_content_typeID->EditAttrs["class"] = "form-control";
			$this->core_content_typeID->EditCustomAttributes = "";
			if (trim(strval($this->core_content_typeID->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_content_typeID->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `core_content_type`";
			$sWhereWrk = "";
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->core_content_typeID, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), "", "", "", "", "", "", ""));
			$this->core_content_typeID->EditValue = $arwrk;

			// contentName
			$this->contentName->EditAttrs["class"] = "form-control";
			$this->contentName->EditCustomAttributes = "";
			$this->contentName->EditValue = ew_HtmlEncode($this->contentName->CurrentValue);
			$this->contentName->PlaceHolder = ew_RemoveHtml($this->contentName->FldCaption());

			// contentLabel
			$this->contentLabel->EditAttrs["class"] = "form-control";
			$this->contentLabel->EditCustomAttributes = "";
			$this->contentLabel->EditValue = ew_HtmlEncode($this->contentLabel->CurrentValue);
			$this->contentLabel->PlaceHolder = ew_RemoveHtml($this->contentLabel->FldCaption());

			// contentText
			$this->contentText->EditAttrs["class"] = "form-control";
			$this->contentText->EditCustomAttributes = "";
			$this->contentText->EditValue = ew_HtmlEncode($this->contentText->CurrentValue);
			$this->contentText->PlaceHolder = ew_RemoveHtml($this->contentText->FldCaption());

			// contentHtml
			$this->contentHtml->EditAttrs["class"] = "form-control";
			$this->contentHtml->EditCustomAttributes = "";
			$this->contentHtml->EditValue = ew_HtmlEncode($this->contentHtml->CurrentValue);
			$this->contentHtml->PlaceHolder = ew_RemoveHtml($this->contentHtml->FldCaption());

			// contentImage
			$this->contentImage->EditAttrs["class"] = "form-control";
			$this->contentImage->EditCustomAttributes = "";
			$this->contentImage->UploadPath = "../content/image/";
			if (!ew_Empty($this->contentImage->Upload->DbValue)) {
				$this->contentImage->ImageWidth = 100;
				$this->contentImage->ImageHeight = 0;
				$this->contentImage->ImageAlt = $this->contentImage->FldAlt();
				$this->contentImage->EditValue = $this->contentImage->Upload->DbValue;
			} else {
				$this->contentImage->EditValue = "";
			}
			if (!ew_Empty($this->contentImage->CurrentValue))
				$this->contentImage->Upload->FileName = $this->contentImage->CurrentValue;
			if ($this->CurrentAction == "I" && !$this->EventCancelled) ew_RenderUploadField($this->contentImage);

			// imageWidth
			$this->imageWidth->EditAttrs["class"] = "form-control";
			$this->imageWidth->EditCustomAttributes = "";
			$this->imageWidth->EditValue = ew_HtmlEncode($this->imageWidth->CurrentValue);
			$this->imageWidth->PlaceHolder = ew_RemoveHtml($this->imageWidth->FldCaption());

			// imageHeight
			$this->imageHeight->EditAttrs["class"] = "form-control";
			$this->imageHeight->EditCustomAttributes = "";
			$this->imageHeight->EditValue = ew_HtmlEncode($this->imageHeight->CurrentValue);
			$this->imageHeight->PlaceHolder = ew_RemoveHtml($this->imageHeight->FldCaption());

			// contentModalImage
			$this->contentModalImage->EditAttrs["class"] = "form-control";
			$this->contentModalImage->EditCustomAttributes = "";
			$this->contentModalImage->UploadPath = "../content/image/modal/";
			if (!ew_Empty($this->contentModalImage->Upload->DbValue)) {
				$this->contentModalImage->ImageWidth = 100;
				$this->contentModalImage->ImageHeight = 0;
				$this->contentModalImage->ImageAlt = $this->contentModalImage->FldAlt();
				$this->contentModalImage->EditValue = $this->contentModalImage->Upload->DbValue;
			} else {
				$this->contentModalImage->EditValue = "";
			}
			if (!ew_Empty($this->contentModalImage->CurrentValue))
				$this->contentModalImage->Upload->FileName = $this->contentModalImage->CurrentValue;
			if ($this->CurrentAction == "I" && !$this->EventCancelled) ew_RenderUploadField($this->contentModalImage);

			// imageWidthModal
			$this->imageWidthModal->EditAttrs["class"] = "form-control";
			$this->imageWidthModal->EditCustomAttributes = "";
			$this->imageWidthModal->EditValue = ew_HtmlEncode($this->imageWidthModal->CurrentValue);
			$this->imageWidthModal->PlaceHolder = ew_RemoveHtml($this->imageWidthModal->FldCaption());

			// imageHeightModal
			$this->imageHeightModal->EditAttrs["class"] = "form-control";
			$this->imageHeightModal->EditCustomAttributes = "";
			$this->imageHeightModal->EditValue = ew_HtmlEncode($this->imageHeightModal->CurrentValue);
			$this->imageHeightModal->PlaceHolder = ew_RemoveHtml($this->imageHeightModal->FldCaption());

			// contentFile
			$this->contentFile->EditAttrs["class"] = "form-control";
			$this->contentFile->EditCustomAttributes = "";
			$this->contentFile->UploadPath = "../content/file/";
			if (!ew_Empty($this->contentFile->Upload->DbValue)) {
				$this->contentFile->EditValue = $this->contentFile->Upload->DbValue;
			} else {
				$this->contentFile->EditValue = "";
			}
			if (!ew_Empty($this->contentFile->CurrentValue))
				$this->contentFile->Upload->FileName = $this->contentFile->CurrentValue;
			if ($this->CurrentAction == "I" && !$this->EventCancelled) ew_RenderUploadField($this->contentFile);

			// contentLink
			$this->contentLink->EditAttrs["class"] = "form-control";
			$this->contentLink->EditCustomAttributes = "";
			$this->contentLink->EditValue = ew_HtmlEncode($this->contentLink->CurrentValue);
			$this->contentLink->PlaceHolder = ew_RemoveHtml($this->contentLink->FldCaption());

			// description
			$this->description->EditAttrs["class"] = "form-control";
			$this->description->EditCustomAttributes = "";
			$this->description->EditValue = ew_HtmlEncode($this->description->CurrentValue);
			$this->description->PlaceHolder = ew_RemoveHtml($this->description->FldCaption());

			// subContent
			$this->subContent->EditCustomAttributes = "";
			$this->subContent->EditValue = $this->subContent->Options(FALSE);

			// core_contentID
			$this->core_contentID->EditAttrs["class"] = "form-control";
			$this->core_contentID->EditCustomAttributes = "";
			if (trim(strval($this->core_contentID->CurrentValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_contentID->CurrentValue, EW_DATATYPE_NUMBER, "");
			}
			$sSqlWrk = "SELECT `id`, `contentLabel` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld`, '' AS `SelectFilterFld`, '' AS `SelectFilterFld2`, '' AS `SelectFilterFld3`, '' AS `SelectFilterFld4` FROM `core_content`";
			$sWhereWrk = "";
			$lookuptblfilter = "subContent!=''";
			ew_AddFilter($sWhereWrk, $lookuptblfilter);
			ew_AddFilter($sWhereWrk, $sFilterWrk);
			$this->Lookup_Selecting($this->core_contentID, $sWhereWrk); // Call Lookup selecting
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect"), "", "", "", "", "", "", ""));
			$this->core_contentID->EditValue = $arwrk;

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

			// core_systemID
			$this->core_systemID->HrefValue = "";

			// core_pageID
			$this->core_pageID->HrefValue = "";

			// core_page_partID
			$this->core_page_partID->HrefValue = "";

			// core_content_typeID
			$this->core_content_typeID->HrefValue = "";

			// contentName
			$this->contentName->HrefValue = "";

			// contentLabel
			$this->contentLabel->HrefValue = "";

			// contentText
			$this->contentText->HrefValue = "";

			// contentHtml
			$this->contentHtml->HrefValue = "";

			// contentImage
			$this->contentImage->UploadPath = "../content/image/";
			if (!ew_Empty($this->contentImage->Upload->DbValue)) {
				$this->contentImage->HrefValue = "%u"; // Add prefix/suffix
				$this->contentImage->LinkAttrs["target"] = ""; // Add target
				if ($this->Export <> "") $this->contentImage->HrefValue = ew_ConvertFullUrl($this->contentImage->HrefValue);
			} else {
				$this->contentImage->HrefValue = "";
			}
			$this->contentImage->HrefValue2 = $this->contentImage->UploadPath . $this->contentImage->Upload->DbValue;

			// imageWidth
			$this->imageWidth->HrefValue = "";

			// imageHeight
			$this->imageHeight->HrefValue = "";

			// contentModalImage
			$this->contentModalImage->UploadPath = "../content/image/modal/";
			if (!ew_Empty($this->contentModalImage->Upload->DbValue)) {
				$this->contentModalImage->HrefValue = "%u"; // Add prefix/suffix
				$this->contentModalImage->LinkAttrs["target"] = ""; // Add target
				if ($this->Export <> "") $this->contentModalImage->HrefValue = ew_ConvertFullUrl($this->contentModalImage->HrefValue);
			} else {
				$this->contentModalImage->HrefValue = "";
			}
			$this->contentModalImage->HrefValue2 = $this->contentModalImage->UploadPath . $this->contentModalImage->Upload->DbValue;

			// imageWidthModal
			$this->imageWidthModal->HrefValue = "";

			// imageHeightModal
			$this->imageHeightModal->HrefValue = "";

			// contentFile
			$this->contentFile->HrefValue = "";
			$this->contentFile->HrefValue2 = $this->contentFile->UploadPath . $this->contentFile->Upload->DbValue;

			// contentLink
			$this->contentLink->HrefValue = "";

			// description
			$this->description->HrefValue = "";

			// subContent
			$this->subContent->HrefValue = "";

			// core_contentID
			$this->core_contentID->HrefValue = "";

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
		if (!$this->core_systemID->FldIsDetailKey && !is_null($this->core_systemID->FormValue) && $this->core_systemID->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->core_systemID->FldCaption(), $this->core_systemID->ReqErrMsg));
		}
		if (!$this->core_pageID->FldIsDetailKey && !is_null($this->core_pageID->FormValue) && $this->core_pageID->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->core_pageID->FldCaption(), $this->core_pageID->ReqErrMsg));
		}
		if (!$this->core_page_partID->FldIsDetailKey && !is_null($this->core_page_partID->FormValue) && $this->core_page_partID->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->core_page_partID->FldCaption(), $this->core_page_partID->ReqErrMsg));
		}
		if (!$this->contentName->FldIsDetailKey && !is_null($this->contentName->FormValue) && $this->contentName->FormValue == "") {
			ew_AddMessage($gsFormError, str_replace("%s", $this->contentName->FldCaption(), $this->contentName->ReqErrMsg));
		}
		if (!ew_CheckInteger($this->imageWidth->FormValue)) {
			ew_AddMessage($gsFormError, $this->imageWidth->FldErrMsg());
		}
		if (!ew_CheckInteger($this->imageHeight->FormValue)) {
			ew_AddMessage($gsFormError, $this->imageHeight->FldErrMsg());
		}
		if (!ew_CheckInteger($this->imageWidthModal->FormValue)) {
			ew_AddMessage($gsFormError, $this->imageWidthModal->FldErrMsg());
		}
		if (!ew_CheckInteger($this->imageHeightModal->FormValue)) {
			ew_AddMessage($gsFormError, $this->imageHeightModal->FldErrMsg());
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
			$this->contentImage->OldUploadPath = "../content/image/";
			$this->contentImage->UploadPath = $this->contentImage->OldUploadPath;
			$this->contentModalImage->OldUploadPath = "../content/image/modal/";
			$this->contentModalImage->UploadPath = $this->contentModalImage->OldUploadPath;
			$this->contentFile->OldUploadPath = "../content/file/";
			$this->contentFile->UploadPath = $this->contentFile->OldUploadPath;
			$rsnew = array();

			// core_systemID
			$this->core_systemID->SetDbValueDef($rsnew, $this->core_systemID->CurrentValue, 0, $this->core_systemID->ReadOnly);

			// core_pageID
			$this->core_pageID->SetDbValueDef($rsnew, $this->core_pageID->CurrentValue, 0, $this->core_pageID->ReadOnly);

			// core_page_partID
			$this->core_page_partID->SetDbValueDef($rsnew, $this->core_page_partID->CurrentValue, 0, $this->core_page_partID->ReadOnly);

			// core_content_typeID
			$this->core_content_typeID->SetDbValueDef($rsnew, $this->core_content_typeID->CurrentValue, NULL, $this->core_content_typeID->ReadOnly);

			// contentName
			$this->contentName->SetDbValueDef($rsnew, $this->contentName->CurrentValue, "", $this->contentName->ReadOnly);

			// contentLabel
			$this->contentLabel->SetDbValueDef($rsnew, $this->contentLabel->CurrentValue, NULL, $this->contentLabel->ReadOnly);

			// contentText
			$this->contentText->SetDbValueDef($rsnew, $this->contentText->CurrentValue, NULL, $this->contentText->ReadOnly);

			// contentHtml
			$this->contentHtml->SetDbValueDef($rsnew, $this->contentHtml->CurrentValue, NULL, $this->contentHtml->ReadOnly);

			// contentImage
			if (!($this->contentImage->ReadOnly) && !$this->contentImage->Upload->KeepFile) {
				$this->contentImage->Upload->DbValue = $rsold['contentImage']; // Get original value
				if ($this->contentImage->Upload->FileName == "") {
					$rsnew['contentImage'] = NULL;
				} else {
					$rsnew['contentImage'] = $this->contentImage->Upload->FileName;
				}
			}

			// imageWidth
			$this->imageWidth->SetDbValueDef($rsnew, $this->imageWidth->CurrentValue, NULL, $this->imageWidth->ReadOnly);

			// imageHeight
			$this->imageHeight->SetDbValueDef($rsnew, $this->imageHeight->CurrentValue, NULL, $this->imageHeight->ReadOnly);

			// contentModalImage
			if (!($this->contentModalImage->ReadOnly) && !$this->contentModalImage->Upload->KeepFile) {
				$this->contentModalImage->Upload->DbValue = $rsold['contentModalImage']; // Get original value
				if ($this->contentModalImage->Upload->FileName == "") {
					$rsnew['contentModalImage'] = NULL;
				} else {
					$rsnew['contentModalImage'] = $this->contentModalImage->Upload->FileName;
				}
			}

			// imageWidthModal
			$this->imageWidthModal->SetDbValueDef($rsnew, $this->imageWidthModal->CurrentValue, NULL, $this->imageWidthModal->ReadOnly);

			// imageHeightModal
			$this->imageHeightModal->SetDbValueDef($rsnew, $this->imageHeightModal->CurrentValue, NULL, $this->imageHeightModal->ReadOnly);

			// contentFile
			if (!($this->contentFile->ReadOnly) && !$this->contentFile->Upload->KeepFile) {
				$this->contentFile->Upload->DbValue = $rsold['contentFile']; // Get original value
				if ($this->contentFile->Upload->FileName == "") {
					$rsnew['contentFile'] = NULL;
				} else {
					$rsnew['contentFile'] = $this->contentFile->Upload->FileName;
				}
			}

			// contentLink
			$this->contentLink->SetDbValueDef($rsnew, $this->contentLink->CurrentValue, NULL, $this->contentLink->ReadOnly);

			// description
			$this->description->SetDbValueDef($rsnew, $this->description->CurrentValue, NULL, $this->description->ReadOnly);

			// subContent
			$this->subContent->SetDbValueDef($rsnew, $this->subContent->CurrentValue, NULL, $this->subContent->ReadOnly);

			// core_contentID
			$this->core_contentID->SetDbValueDef($rsnew, $this->core_contentID->CurrentValue, NULL, $this->core_contentID->ReadOnly);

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
			if (!$this->contentImage->Upload->KeepFile) {
				$this->contentImage->UploadPath = "../content/image/";
				$OldFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $this->contentImage->Upload->DbValue);
				if (!ew_Empty($this->contentImage->Upload->FileName)) {
					$NewFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $this->contentImage->Upload->FileName);
					$FileCount = count($NewFiles);
					for ($i = 0; $i < $FileCount; $i++) {
						$fldvar = ($this->contentImage->Upload->Index < 0) ? $this->contentImage->FldVar : substr($this->contentImage->FldVar, 0, 1) . $this->contentImage->Upload->Index . substr($this->contentImage->FldVar, 1);
						if ($NewFiles[$i] <> "") {
							$file = $NewFiles[$i];
							if (file_exists(ew_UploadTempPath($fldvar, $this->contentImage->TblVar) . EW_PATH_DELIMITER . $file)) {
								if (!in_array($file, $OldFiles)) {
									$file1 = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $this->contentImage->UploadPath), $file); // Get new file name
									if ($file1 <> $file) { // Rename temp file
										while (file_exists(ew_UploadTempPath($fldvar, $this->contentImage->TblVar) . EW_PATH_DELIMITER . $file1)) // Make sure did not clash with existing upload file
											$file1 = ew_UniqueFilename(ew_UploadPathEx(TRUE, $this->contentImage->UploadPath), $file1, TRUE); // Use indexed name
										rename(ew_UploadTempPath($fldvar, $this->contentImage->TblVar) . EW_PATH_DELIMITER . $file, ew_UploadTempPath($fldvar, $this->contentImage->TblVar) . EW_PATH_DELIMITER . $file1);
										$NewFiles[$i] = $file1;
									}
								}
							}
						}
					}
					$this->contentImage->Upload->FileName = implode(EW_MULTIPLE_UPLOAD_SEPARATOR, $NewFiles);
					$rsnew['contentImage'] = $this->contentImage->Upload->FileName;
				} else {
					$NewFiles = array();
				}
			}
			if (!$this->contentModalImage->Upload->KeepFile) {
				$this->contentModalImage->UploadPath = "../content/image/modal/";
				$OldFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $this->contentModalImage->Upload->DbValue);
				if (!ew_Empty($this->contentModalImage->Upload->FileName)) {
					$NewFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $this->contentModalImage->Upload->FileName);
					$FileCount = count($NewFiles);
					for ($i = 0; $i < $FileCount; $i++) {
						$fldvar = ($this->contentModalImage->Upload->Index < 0) ? $this->contentModalImage->FldVar : substr($this->contentModalImage->FldVar, 0, 1) . $this->contentModalImage->Upload->Index . substr($this->contentModalImage->FldVar, 1);
						if ($NewFiles[$i] <> "") {
							$file = $NewFiles[$i];
							if (file_exists(ew_UploadTempPath($fldvar, $this->contentModalImage->TblVar) . EW_PATH_DELIMITER . $file)) {
								if (!in_array($file, $OldFiles)) {
									$file1 = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $this->contentModalImage->UploadPath), $file); // Get new file name
									if ($file1 <> $file) { // Rename temp file
										while (file_exists(ew_UploadTempPath($fldvar, $this->contentModalImage->TblVar) . EW_PATH_DELIMITER . $file1)) // Make sure did not clash with existing upload file
											$file1 = ew_UniqueFilename(ew_UploadPathEx(TRUE, $this->contentModalImage->UploadPath), $file1, TRUE); // Use indexed name
										rename(ew_UploadTempPath($fldvar, $this->contentModalImage->TblVar) . EW_PATH_DELIMITER . $file, ew_UploadTempPath($fldvar, $this->contentModalImage->TblVar) . EW_PATH_DELIMITER . $file1);
										$NewFiles[$i] = $file1;
									}
								}
							}
						}
					}
					$this->contentModalImage->Upload->FileName = implode(EW_MULTIPLE_UPLOAD_SEPARATOR, $NewFiles);
					$rsnew['contentModalImage'] = $this->contentModalImage->Upload->FileName;
				} else {
					$NewFiles = array();
				}
			}
			if (!$this->contentFile->Upload->KeepFile) {
				$this->contentFile->UploadPath = "../content/file/";
				if (!ew_Empty($this->contentFile->Upload->Value)) {
					if ($this->contentFile->Upload->FileName == $this->contentFile->Upload->DbValue) { // Overwrite if same file name
						$this->contentFile->Upload->DbValue = ""; // No need to delete any more
					} else {
						$rsnew['contentFile'] = ew_UploadFileNameEx(ew_UploadPathEx(TRUE, $this->contentFile->UploadPath), $rsnew['contentFile']); // Get new file name
					}
				}
			}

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
					if (!$this->contentImage->Upload->KeepFile) {
						$OldFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $this->contentImage->Upload->DbValue);
						if (!ew_Empty($this->contentImage->Upload->FileName)) {
							$NewFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $this->contentImage->Upload->FileName);
							$NewFiles2 = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $rsnew['contentImage']);
							$FileCount = count($NewFiles);
							for ($i = 0; $i < $FileCount; $i++) {
								$fldvar = ($this->contentImage->Upload->Index < 0) ? $this->contentImage->FldVar : substr($this->contentImage->FldVar, 0, 1) . $this->contentImage->Upload->Index . substr($this->contentImage->FldVar, 1);
								if ($NewFiles[$i] <> "") {
									$file = ew_UploadTempPath($fldvar, $this->contentImage->TblVar) . EW_PATH_DELIMITER . $NewFiles[$i];
									if (file_exists($file)) {
										$this->contentImage->Upload->SaveToFile($this->contentImage->UploadPath, (@$NewFiles2[$i] <> "") ? $NewFiles2[$i] : $NewFiles[$i], TRUE, $i); // Just replace
									}
								}
							}
						} else {
							$NewFiles = array();
						}
						$FileCount = count($OldFiles);
						for ($i = 0; $i < $FileCount; $i++) {
							if ($OldFiles[$i] <> "" && !in_array($OldFiles[$i], $NewFiles))
								@unlink(ew_UploadPathEx(TRUE, $this->contentImage->OldUploadPath) . $OldFiles[$i]);
						}
					}
					if (!$this->contentModalImage->Upload->KeepFile) {
						$OldFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $this->contentModalImage->Upload->DbValue);
						if (!ew_Empty($this->contentModalImage->Upload->FileName)) {
							$NewFiles = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $this->contentModalImage->Upload->FileName);
							$NewFiles2 = explode(EW_MULTIPLE_UPLOAD_SEPARATOR, $rsnew['contentModalImage']);
							$FileCount = count($NewFiles);
							for ($i = 0; $i < $FileCount; $i++) {
								$fldvar = ($this->contentModalImage->Upload->Index < 0) ? $this->contentModalImage->FldVar : substr($this->contentModalImage->FldVar, 0, 1) . $this->contentModalImage->Upload->Index . substr($this->contentModalImage->FldVar, 1);
								if ($NewFiles[$i] <> "") {
									$file = ew_UploadTempPath($fldvar, $this->contentModalImage->TblVar) . EW_PATH_DELIMITER . $NewFiles[$i];
									if (file_exists($file)) {
										$this->contentModalImage->Upload->SaveToFile($this->contentModalImage->UploadPath, (@$NewFiles2[$i] <> "") ? $NewFiles2[$i] : $NewFiles[$i], TRUE, $i); // Just replace
									}
								}
							}
						} else {
							$NewFiles = array();
						}
						$FileCount = count($OldFiles);
						for ($i = 0; $i < $FileCount; $i++) {
							if ($OldFiles[$i] <> "" && !in_array($OldFiles[$i], $NewFiles))
								@unlink(ew_UploadPathEx(TRUE, $this->contentModalImage->OldUploadPath) . $OldFiles[$i]);
						}
					}
					if (!$this->contentFile->Upload->KeepFile) {
						if (!ew_Empty($this->contentFile->Upload->Value)) {
							$this->contentFile->Upload->SaveToFile($this->contentFile->UploadPath, $rsnew['contentFile'], TRUE);
						}
						if ($this->contentFile->Upload->DbValue <> "")
							@unlink(ew_UploadPathEx(TRUE, $this->contentFile->OldUploadPath) . $this->contentFile->Upload->DbValue);
					}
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

		// contentImage
		ew_CleanUploadTempPath($this->contentImage, $this->contentImage->Upload->Index);

		// contentModalImage
		ew_CleanUploadTempPath($this->contentModalImage, $this->contentModalImage->Upload->Index);

		// contentFile
		ew_CleanUploadTempPath($this->contentFile, $this->contentFile->Upload->Index);
		return $EditRow;
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, "core_contentlist.php", "", $this->TableVar, TRUE);
		$PageId = "edit";
		$Breadcrumb->Add("edit", $PageId, $url);
	}

	// Set up multi pages
	function SetupMultiPages() {
		$pages = new cSubPages();
		$pages->Style = "tabs";
		$pages->Add(0);
		$pages->Add(1);
		$pages->Add(2);
		$pages->Add(3);
		$pages->Add(4);
		$this->MultiPages = $pages;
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
if (!isset($core_content_edit)) $core_content_edit = new ccore_content_edit();

// Page init
$core_content_edit->Page_Init();

// Page main
$core_content_edit->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$core_content_edit->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "edit";
var CurrentForm = fcore_contentedit = new ew_Form("fcore_contentedit", "edit");

// Validate form
fcore_contentedit.Validate = function() {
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
			elm = this.GetElements("x" + infix + "_core_systemID");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $core_content->core_systemID->FldCaption(), $core_content->core_systemID->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_core_pageID");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $core_content->core_pageID->FldCaption(), $core_content->core_pageID->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_core_page_partID");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $core_content->core_page_partID->FldCaption(), $core_content->core_page_partID->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_contentName");
			if (elm && !ew_IsHidden(elm) && !ew_HasValue(elm))
				return this.OnError(elm, "<?php echo ew_JsEncode2(str_replace("%s", $core_content->contentName->FldCaption(), $core_content->contentName->ReqErrMsg)) ?>");
			elm = this.GetElements("x" + infix + "_imageWidth");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($core_content->imageWidth->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_imageHeight");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($core_content->imageHeight->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_imageWidthModal");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($core_content->imageWidthModal->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_imageHeightModal");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($core_content->imageHeightModal->FldErrMsg()) ?>");
			elm = this.GetElements("x" + infix + "_sequenceOrder");
			if (elm && !ew_CheckInteger(elm.value))
				return this.OnError(elm, "<?php echo ew_JsEncode2($core_content->sequenceOrder->FldErrMsg()) ?>");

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
fcore_contentedit.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fcore_contentedit.ValidateRequired = true;
<?php } else { ?>
fcore_contentedit.ValidateRequired = false; 
<?php } ?>

// Multi-Page
fcore_contentedit.MultiPage = new ew_MultiPage("fcore_contentedit");

// Dynamic selection lists
fcore_contentedit.Lists["x_core_systemID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentedit.Lists["x_core_pageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentedit.Lists["x_core_page_partID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentedit.Lists["x_core_content_typeID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentedit.Lists["x_subContent[]"] = {"LinkField":"","Ajax":false,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentedit.Lists["x_subContent[]"].Options = <?php echo json_encode($core_content->subContent->Options()) ?>;
fcore_contentedit.Lists["x_core_contentID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_contentLabel","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentedit.Lists["x_core_languageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_id","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentedit.Lists["x_core_statusID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentedit.Lists["x_modifyUserID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_nickname","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};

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
<?php $core_content_edit->ShowPageHeader(); ?>
<?php
$core_content_edit->ShowMessage();
?>
<form name="ewPagerForm" class="form-horizontal ewForm ewPagerForm" action="<?php echo ew_CurrentPage() ?>">
<?php if (!isset($core_content_edit->Pager)) $core_content_edit->Pager = new cPrevNextPager($core_content_edit->StartRec, $core_content_edit->DisplayRecs, $core_content_edit->TotalRecs) ?>
<?php if ($core_content_edit->Pager->RecordCount > 0) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($core_content_edit->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $core_content_edit->PageUrl() ?>start=<?php echo $core_content_edit->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($core_content_edit->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $core_content_edit->PageUrl() ?>start=<?php echo $core_content_edit->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $core_content_edit->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($core_content_edit->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $core_content_edit->PageUrl() ?>start=<?php echo $core_content_edit->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($core_content_edit->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $core_content_edit->PageUrl() ?>start=<?php echo $core_content_edit->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $core_content_edit->Pager->PageCount ?></span>
</div>
<?php } ?>
<div class="clearfix"></div>
</form>
<form name="fcore_contentedit" id="fcore_contentedit" class="<?php echo $core_content_edit->FormClassName ?>" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($core_content_edit->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $core_content_edit->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="core_content">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<div class="ewMultiPage">
<div class="tabbable" id="core_content_edit">
	<ul class="nav<?php echo $core_content_edit->MultiPages->NavStyle() ?>">
		<li<?php echo $core_content_edit->MultiPages->TabStyle("1") ?>><a href="#tab_core_content1" data-toggle="tab"><?php echo $core_content->PageCaption(1) ?></a></li>
		<li<?php echo $core_content_edit->MultiPages->TabStyle("2") ?>><a href="#tab_core_content2" data-toggle="tab"><?php echo $core_content->PageCaption(2) ?></a></li>
		<li<?php echo $core_content_edit->MultiPages->TabStyle("3") ?>><a href="#tab_core_content3" data-toggle="tab"><?php echo $core_content->PageCaption(3) ?></a></li>
		<li<?php echo $core_content_edit->MultiPages->TabStyle("4") ?>><a href="#tab_core_content4" data-toggle="tab"><?php echo $core_content->PageCaption(4) ?></a></li>
	</ul>
	<div class="tab-content">
		<div class="tab-pane<?php echo $core_content_edit->MultiPages->PageStyle("1") ?>" id="tab_core_content1">
<div>
<?php if ($core_content->id->Visible) { // id ?>
	<div id="r_id" class="form-group">
		<label id="elh_core_content_id" class="col-sm-2 control-label ewLabel"><?php echo $core_content->id->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->id->CellAttributes() ?>>
<span id="el_core_content_id">
<span<?php echo $core_content->id->ViewAttributes() ?>>
<p class="form-control-static"><?php echo $core_content->id->EditValue ?></p></span>
</span>
<input type="hidden" data-table="core_content" data-field="x_id" data-page="1" name="x_id" id="x_id" value="<?php echo ew_HtmlEncode($core_content->id->CurrentValue) ?>">
<?php echo $core_content->id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->core_systemID->Visible) { // core_systemID ?>
	<div id="r_core_systemID" class="form-group">
		<label id="elh_core_content_core_systemID" for="x_core_systemID" class="col-sm-2 control-label ewLabel"><?php echo $core_content->core_systemID->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->core_systemID->CellAttributes() ?>>
<span id="el_core_content_core_systemID">
<select data-table="core_content" data-field="x_core_systemID" data-page="1" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_systemID->DisplayValueSeparator) ? json_encode($core_content->core_systemID->DisplayValueSeparator) : $core_content->core_systemID->DisplayValueSeparator) ?>" id="x_core_systemID" name="x_core_systemID"<?php echo $core_content->core_systemID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_systemID->EditValue)) {
	$arwrk = $core_content->core_systemID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_systemID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_content->core_systemID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_content->core_systemID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_content->core_systemID->CurrentValue) ?>" selected><?php echo $core_content->core_systemID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_system`";
$sWhereWrk = "";
$core_content->core_systemID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_content->core_systemID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
$sSqlWrk = "";
$core_content->Lookup_Selecting($core_content->core_systemID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_content->core_systemID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_systemID" id="s_x_core_systemID" value="<?php echo $core_content->core_systemID->LookupFilterQuery() ?>">
</span>
<?php echo $core_content->core_systemID->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->core_pageID->Visible) { // core_pageID ?>
	<div id="r_core_pageID" class="form-group">
		<label id="elh_core_content_core_pageID" for="x_core_pageID" class="col-sm-2 control-label ewLabel"><?php echo $core_content->core_pageID->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->core_pageID->CellAttributes() ?>>
<span id="el_core_content_core_pageID">
<select data-table="core_content" data-field="x_core_pageID" data-page="1" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_pageID->DisplayValueSeparator) ? json_encode($core_content->core_pageID->DisplayValueSeparator) : $core_content->core_pageID->DisplayValueSeparator) ?>" id="x_core_pageID" name="x_core_pageID"<?php echo $core_content->core_pageID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_pageID->EditValue)) {
	$arwrk = $core_content->core_pageID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_pageID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_content->core_pageID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_content->core_pageID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_content->core_pageID->CurrentValue) ?>" selected><?php echo $core_content->core_pageID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_page`";
$sWhereWrk = "";
$core_content->core_pageID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_content->core_pageID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
$sSqlWrk = "";
$core_content->Lookup_Selecting($core_content->core_pageID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_content->core_pageID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_pageID" id="s_x_core_pageID" value="<?php echo $core_content->core_pageID->LookupFilterQuery() ?>">
</span>
<?php echo $core_content->core_pageID->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->core_page_partID->Visible) { // core_page_partID ?>
	<div id="r_core_page_partID" class="form-group">
		<label id="elh_core_content_core_page_partID" for="x_core_page_partID" class="col-sm-2 control-label ewLabel"><?php echo $core_content->core_page_partID->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->core_page_partID->CellAttributes() ?>>
<span id="el_core_content_core_page_partID">
<select data-table="core_content" data-field="x_core_page_partID" data-page="1" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_page_partID->DisplayValueSeparator) ? json_encode($core_content->core_page_partID->DisplayValueSeparator) : $core_content->core_page_partID->DisplayValueSeparator) ?>" id="x_core_page_partID" name="x_core_page_partID"<?php echo $core_content->core_page_partID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_page_partID->EditValue)) {
	$arwrk = $core_content->core_page_partID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_page_partID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_content->core_page_partID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_content->core_page_partID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_content->core_page_partID->CurrentValue) ?>" selected><?php echo $core_content->core_page_partID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_page_part`";
$sWhereWrk = "";
$core_content->core_page_partID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_content->core_page_partID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
$sSqlWrk = "";
$core_content->Lookup_Selecting($core_content->core_page_partID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_content->core_page_partID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_page_partID" id="s_x_core_page_partID" value="<?php echo $core_content->core_page_partID->LookupFilterQuery() ?>">
</span>
<?php echo $core_content->core_page_partID->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->core_content_typeID->Visible) { // core_content_typeID ?>
	<div id="r_core_content_typeID" class="form-group">
		<label id="elh_core_content_core_content_typeID" for="x_core_content_typeID" class="col-sm-2 control-label ewLabel"><?php echo $core_content->core_content_typeID->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->core_content_typeID->CellAttributes() ?>>
<span id="el_core_content_core_content_typeID">
<select data-table="core_content" data-field="x_core_content_typeID" data-page="1" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_content_typeID->DisplayValueSeparator) ? json_encode($core_content->core_content_typeID->DisplayValueSeparator) : $core_content->core_content_typeID->DisplayValueSeparator) ?>" id="x_core_content_typeID" name="x_core_content_typeID"<?php echo $core_content->core_content_typeID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_content_typeID->EditValue)) {
	$arwrk = $core_content->core_content_typeID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_content_typeID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_content->core_content_typeID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_content->core_content_typeID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_content->core_content_typeID->CurrentValue) ?>" selected><?php echo $core_content->core_content_typeID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_content_type`";
$sWhereWrk = "";
$core_content->core_content_typeID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_content->core_content_typeID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
$sSqlWrk = "";
$core_content->Lookup_Selecting($core_content->core_content_typeID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_content->core_content_typeID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_content_typeID" id="s_x_core_content_typeID" value="<?php echo $core_content->core_content_typeID->LookupFilterQuery() ?>">
</span>
<?php echo $core_content->core_content_typeID->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->contentName->Visible) { // contentName ?>
	<div id="r_contentName" class="form-group">
		<label id="elh_core_content_contentName" for="x_contentName" class="col-sm-2 control-label ewLabel"><?php echo $core_content->contentName->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->contentName->CellAttributes() ?>>
<span id="el_core_content_contentName">
<input type="text" data-table="core_content" data-field="x_contentName" data-page="1" name="x_contentName" id="x_contentName" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($core_content->contentName->getPlaceHolder()) ?>" value="<?php echo $core_content->contentName->EditValue ?>"<?php echo $core_content->contentName->EditAttributes() ?>>
</span>
<?php echo $core_content->contentName->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->contentLabel->Visible) { // contentLabel ?>
	<div id="r_contentLabel" class="form-group">
		<label id="elh_core_content_contentLabel" for="x_contentLabel" class="col-sm-2 control-label ewLabel"><?php echo $core_content->contentLabel->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->contentLabel->CellAttributes() ?>>
<span id="el_core_content_contentLabel">
<input type="text" data-table="core_content" data-field="x_contentLabel" data-page="1" name="x_contentLabel" id="x_contentLabel" size="30" maxlength="255" placeholder="<?php echo ew_HtmlEncode($core_content->contentLabel->getPlaceHolder()) ?>" value="<?php echo $core_content->contentLabel->EditValue ?>"<?php echo $core_content->contentLabel->EditAttributes() ?>>
</span>
<?php echo $core_content->contentLabel->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->contentText->Visible) { // contentText ?>
	<div id="r_contentText" class="form-group">
		<label id="elh_core_content_contentText" for="x_contentText" class="col-sm-2 control-label ewLabel"><?php echo $core_content->contentText->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->contentText->CellAttributes() ?>>
<span id="el_core_content_contentText">
<textarea data-table="core_content" data-field="x_contentText" data-page="1" name="x_contentText" id="x_contentText" cols="35" rows="4" placeholder="<?php echo ew_HtmlEncode($core_content->contentText->getPlaceHolder()) ?>"<?php echo $core_content->contentText->EditAttributes() ?>><?php echo $core_content->contentText->EditValue ?></textarea>
</span>
<?php echo $core_content->contentText->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->contentLink->Visible) { // contentLink ?>
	<div id="r_contentLink" class="form-group">
		<label id="elh_core_content_contentLink" for="x_contentLink" class="col-sm-2 control-label ewLabel"><?php echo $core_content->contentLink->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->contentLink->CellAttributes() ?>>
<span id="el_core_content_contentLink">
<textarea data-table="core_content" data-field="x_contentLink" data-page="1" name="x_contentLink" id="x_contentLink" cols="35" rows="4" placeholder="<?php echo ew_HtmlEncode($core_content->contentLink->getPlaceHolder()) ?>"<?php echo $core_content->contentLink->EditAttributes() ?>><?php echo $core_content->contentLink->EditValue ?></textarea>
</span>
<?php echo $core_content->contentLink->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->description->Visible) { // description ?>
	<div id="r_description" class="form-group">
		<label id="elh_core_content_description" for="x_description" class="col-sm-2 control-label ewLabel"><?php echo $core_content->description->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->description->CellAttributes() ?>>
<span id="el_core_content_description">
<textarea data-table="core_content" data-field="x_description" data-page="1" name="x_description" id="x_description" cols="35" rows="4" placeholder="<?php echo ew_HtmlEncode($core_content->description->getPlaceHolder()) ?>"<?php echo $core_content->description->EditAttributes() ?>><?php echo $core_content->description->EditValue ?></textarea>
</span>
<?php echo $core_content->description->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->subContent->Visible) { // subContent ?>
	<div id="r_subContent" class="form-group">
		<label id="elh_core_content_subContent" class="col-sm-2 control-label ewLabel"><?php echo $core_content->subContent->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->subContent->CellAttributes() ?>>
<span id="el_core_content_subContent">
<div id="tp_x_subContent" class="ewTemplate"><input type="checkbox" data-table="core_content" data-field="x_subContent" data-page="1" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->subContent->DisplayValueSeparator) ? json_encode($core_content->subContent->DisplayValueSeparator) : $core_content->subContent->DisplayValueSeparator) ?>" name="x_subContent[]" id="x_subContent[]" value="{value}"<?php echo $core_content->subContent->EditAttributes() ?>></div>
<div id="dsl_x_subContent" data-repeatcolumn="5" class="ewItemList"><div>
<?php
$arwrk = $core_content->subContent->EditValue;
if (is_array($arwrk)) {
	$armultiwrk= explode(",", strval($core_content->subContent->CurrentValue));
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = "";
		$cnt = count($armultiwrk);
		for ($ari = 0; $ari < $cnt; $ari++) {
			if (strval($arwrk[$rowcntwrk][0]) == trim(strval($armultiwrk[$ari]))) {
				unset($armultiwrk[$ari]); // Remove already matched item
				$selwrk = " checked";
				if ($selwrk <> "") $emptywrk = FALSE;
				break;
			}
		}
?>
<?php echo ew_RepeatColumnTable($rowswrk, $rowcntwrk, 5, 1) ?>
<label class="checkbox-inline"><input type="checkbox" data-table="core_content" data-field="x_subContent" data-page="1" name="x_subContent[]" id="x_subContent_<?php echo $rowcntwrk ?>[]" value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?><?php echo $core_content->subContent->EditAttributes() ?>><?php echo $core_content->subContent->DisplayValue($arwrk[$rowcntwrk]) ?></label>
<?php echo ew_RepeatColumnTable($rowswrk, $rowcntwrk, 5, 2) ?>
<?php
	}
	$rowswrk = count($armultiwrk);
	if ($rowswrk > 0) {
		for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
?>
<label class="checkbox-inline"><input type="checkbox" data-table="core_content" data-field="x_subContent" data-page="1" name="x_subContent[]" value="<?php echo ew_HtmlEncode($armultiwrk[$rowcntwrk]) ?>" checked<?php echo $core_content->subContent->EditAttributes() ?>><?php echo $armultiwrk[$rowcntwrk] ?></label>
<?php
		}
	}
}
?>
</div></div>
</span>
<?php echo $core_content->subContent->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->core_contentID->Visible) { // core_contentID ?>
	<div id="r_core_contentID" class="form-group">
		<label id="elh_core_content_core_contentID" for="x_core_contentID" class="col-sm-2 control-label ewLabel"><?php echo $core_content->core_contentID->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->core_contentID->CellAttributes() ?>>
<span id="el_core_content_core_contentID">
<select data-table="core_content" data-field="x_core_contentID" data-page="1" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_contentID->DisplayValueSeparator) ? json_encode($core_content->core_contentID->DisplayValueSeparator) : $core_content->core_contentID->DisplayValueSeparator) ?>" id="x_core_contentID" name="x_core_contentID"<?php echo $core_content->core_contentID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_contentID->EditValue)) {
	$arwrk = $core_content->core_contentID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_contentID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_content->core_contentID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_content->core_contentID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_content->core_contentID->CurrentValue) ?>" selected><?php echo $core_content->core_contentID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `contentLabel` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_content`";
$sWhereWrk = "";
$lookuptblfilter = "subContent!=''";
ew_AddFilter($sWhereWrk, $lookuptblfilter);
$core_content->core_contentID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_content->core_contentID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "21", "fn0" => "");
$sSqlWrk = "";
$core_content->Lookup_Selecting($core_content->core_contentID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_content->core_contentID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_contentID" id="s_x_core_contentID" value="<?php echo $core_content->core_contentID->LookupFilterQuery() ?>">
</span>
<?php echo $core_content->core_contentID->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->sequenceOrder->Visible) { // sequenceOrder ?>
	<div id="r_sequenceOrder" class="form-group">
		<label id="elh_core_content_sequenceOrder" for="x_sequenceOrder" class="col-sm-2 control-label ewLabel"><?php echo $core_content->sequenceOrder->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->sequenceOrder->CellAttributes() ?>>
<span id="el_core_content_sequenceOrder">
<input type="text" data-table="core_content" data-field="x_sequenceOrder" data-page="1" name="x_sequenceOrder" id="x_sequenceOrder" size="30" placeholder="<?php echo ew_HtmlEncode($core_content->sequenceOrder->getPlaceHolder()) ?>" value="<?php echo $core_content->sequenceOrder->EditValue ?>"<?php echo $core_content->sequenceOrder->EditAttributes() ?>>
</span>
<?php echo $core_content->sequenceOrder->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->core_languageID->Visible) { // core_languageID ?>
	<div id="r_core_languageID" class="form-group">
		<label id="elh_core_content_core_languageID" for="x_core_languageID" class="col-sm-2 control-label ewLabel"><?php echo $core_content->core_languageID->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->core_languageID->CellAttributes() ?>>
<span id="el_core_content_core_languageID">
<select data-table="core_content" data-field="x_core_languageID" data-page="1" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_languageID->DisplayValueSeparator) ? json_encode($core_content->core_languageID->DisplayValueSeparator) : $core_content->core_languageID->DisplayValueSeparator) ?>" id="x_core_languageID" name="x_core_languageID"<?php echo $core_content->core_languageID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_languageID->EditValue)) {
	$arwrk = $core_content->core_languageID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_languageID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_content->core_languageID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_content->core_languageID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_content->core_languageID->CurrentValue) ?>" selected><?php echo $core_content->core_languageID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `id` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_language`";
$sWhereWrk = "";
$core_content->core_languageID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_content->core_languageID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "200", "fn0" => "");
$sSqlWrk = "";
$core_content->Lookup_Selecting($core_content->core_languageID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_content->core_languageID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_languageID" id="s_x_core_languageID" value="<?php echo $core_content->core_languageID->LookupFilterQuery() ?>">
</span>
<?php echo $core_content->core_languageID->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->core_statusID->Visible) { // core_statusID ?>
	<div id="r_core_statusID" class="form-group">
		<label id="elh_core_content_core_statusID" for="x_core_statusID" class="col-sm-2 control-label ewLabel"><?php echo $core_content->core_statusID->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->core_statusID->CellAttributes() ?>>
<span id="el_core_content_core_statusID">
<select data-table="core_content" data-field="x_core_statusID" data-page="1" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_statusID->DisplayValueSeparator) ? json_encode($core_content->core_statusID->DisplayValueSeparator) : $core_content->core_statusID->DisplayValueSeparator) ?>" id="x_core_statusID" name="x_core_statusID"<?php echo $core_content->core_statusID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_statusID->EditValue)) {
	$arwrk = $core_content->core_statusID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_statusID->CurrentValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
		if ($selwrk <> "") $emptywrk = FALSE;		
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $core_content->core_statusID->DisplayValue($arwrk[$rowcntwrk]) ?>
</option>
<?php
	}
	if ($emptywrk && strval($core_content->core_statusID->CurrentValue) <> "") {
?>
<option value="<?php echo ew_HtmlEncode($core_content->core_statusID->CurrentValue) ?>" selected><?php echo $core_content->core_statusID->CurrentValue ?></option>
<?php
    }
}
?>
</select>
<?php
$sSqlWrk = "SELECT `id`, `itemValue` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_status`";
$sWhereWrk = "";
$core_content->core_statusID->LookupFilters = array("s" => $sSqlWrk, "d" => "");
$core_content->core_statusID->LookupFilters += array("f0" => "`id` = {filter_value}", "t0" => "19", "fn0" => "");
$sSqlWrk = "";
$core_content->Lookup_Selecting($core_content->core_statusID, $sWhereWrk); // Call Lookup selecting
if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
if ($sSqlWrk <> "") $core_content->core_statusID->LookupFilters["s"] .= $sSqlWrk;
?>
<input type="hidden" name="s_x_core_statusID" id="s_x_core_statusID" value="<?php echo $core_content->core_statusID->LookupFilterQuery() ?>">
</span>
<?php echo $core_content->core_statusID->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
		</div>
		<div class="tab-pane<?php echo $core_content_edit->MultiPages->PageStyle("2") ?>" id="tab_core_content2">
<div>
<?php if ($core_content->contentHtml->Visible) { // contentHtml ?>
	<div id="r_contentHtml" class="form-group">
		<label id="elh_core_content_contentHtml" class="col-sm-2 control-label ewLabel"><?php echo $core_content->contentHtml->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->contentHtml->CellAttributes() ?>>
<span id="el_core_content_contentHtml">
<?php ew_AppendClass($core_content->contentHtml->EditAttrs["class"], "editor"); ?>
<textarea data-table="core_content" data-field="x_contentHtml" data-page="2" name="x_contentHtml" id="x_contentHtml" cols="35" rows="4" placeholder="<?php echo ew_HtmlEncode($core_content->contentHtml->getPlaceHolder()) ?>"<?php echo $core_content->contentHtml->EditAttributes() ?>><?php echo $core_content->contentHtml->EditValue ?></textarea>
<script type="text/javascript">
ew_CreateEditor("fcore_contentedit", "x_contentHtml", 35, 4, <?php echo ($core_content->contentHtml->ReadOnly || FALSE) ? "true" : "false" ?>);
</script>
</span>
<?php echo $core_content->contentHtml->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
		</div>
		<div class="tab-pane<?php echo $core_content_edit->MultiPages->PageStyle("3") ?>" id="tab_core_content3">
<div>
<?php if ($core_content->contentImage->Visible) { // contentImage ?>
	<div id="r_contentImage" class="form-group">
		<label id="elh_core_content_contentImage" class="col-sm-2 control-label ewLabel"><?php echo $core_content->contentImage->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->contentImage->CellAttributes() ?>>
<span id="el_core_content_contentImage">
<div id="fd_x_contentImage">
<span title="<?php echo $core_content->contentImage->FldTitle() ? $core_content->contentImage->FldTitle() : $Language->Phrase("ChooseFiles") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($core_content->contentImage->ReadOnly || $core_content->contentImage->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="core_content" data-field="x_contentImage" data-page="3" name="x_contentImage" id="x_contentImage" multiple="multiple"<?php echo $core_content->contentImage->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x_contentImage" id= "fn_x_contentImage" value="<?php echo $core_content->contentImage->Upload->FileName ?>">
<?php if (@$_POST["fa_x_contentImage"] == "0") { ?>
<input type="hidden" name="fa_x_contentImage" id= "fa_x_contentImage" value="0">
<?php } else { ?>
<input type="hidden" name="fa_x_contentImage" id= "fa_x_contentImage" value="1">
<?php } ?>
<input type="hidden" name="fs_x_contentImage" id= "fs_x_contentImage" value="-1">
<input type="hidden" name="fx_x_contentImage" id= "fx_x_contentImage" value="<?php echo $core_content->contentImage->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x_contentImage" id= "fm_x_contentImage" value="<?php echo $core_content->contentImage->UploadMaxFileSize ?>">
<input type="hidden" name="fc_x_contentImage" id= "fc_x_contentImage" value="<?php echo $core_content->contentImage->UploadMaxFileCount ?>">
</div>
<table id="ft_x_contentImage" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<?php echo $core_content->contentImage->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->imageWidth->Visible) { // imageWidth ?>
	<div id="r_imageWidth" class="form-group">
		<label id="elh_core_content_imageWidth" for="x_imageWidth" class="col-sm-2 control-label ewLabel"><?php echo $core_content->imageWidth->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->imageWidth->CellAttributes() ?>>
<span id="el_core_content_imageWidth">
<input type="text" data-table="core_content" data-field="x_imageWidth" data-page="3" name="x_imageWidth" id="x_imageWidth" size="30" placeholder="<?php echo ew_HtmlEncode($core_content->imageWidth->getPlaceHolder()) ?>" value="<?php echo $core_content->imageWidth->EditValue ?>"<?php echo $core_content->imageWidth->EditAttributes() ?>>
</span>
<?php echo $core_content->imageWidth->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->imageHeight->Visible) { // imageHeight ?>
	<div id="r_imageHeight" class="form-group">
		<label id="elh_core_content_imageHeight" for="x_imageHeight" class="col-sm-2 control-label ewLabel"><?php echo $core_content->imageHeight->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->imageHeight->CellAttributes() ?>>
<span id="el_core_content_imageHeight">
<input type="text" data-table="core_content" data-field="x_imageHeight" data-page="3" name="x_imageHeight" id="x_imageHeight" size="30" placeholder="<?php echo ew_HtmlEncode($core_content->imageHeight->getPlaceHolder()) ?>" value="<?php echo $core_content->imageHeight->EditValue ?>"<?php echo $core_content->imageHeight->EditAttributes() ?>>
</span>
<?php echo $core_content->imageHeight->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->contentModalImage->Visible) { // contentModalImage ?>
	<div id="r_contentModalImage" class="form-group">
		<label id="elh_core_content_contentModalImage" class="col-sm-2 control-label ewLabel"><?php echo $core_content->contentModalImage->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->contentModalImage->CellAttributes() ?>>
<span id="el_core_content_contentModalImage">
<div id="fd_x_contentModalImage">
<span title="<?php echo $core_content->contentModalImage->FldTitle() ? $core_content->contentModalImage->FldTitle() : $Language->Phrase("ChooseFiles") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($core_content->contentModalImage->ReadOnly || $core_content->contentModalImage->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="core_content" data-field="x_contentModalImage" data-page="3" name="x_contentModalImage" id="x_contentModalImage" multiple="multiple"<?php echo $core_content->contentModalImage->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x_contentModalImage" id= "fn_x_contentModalImage" value="<?php echo $core_content->contentModalImage->Upload->FileName ?>">
<?php if (@$_POST["fa_x_contentModalImage"] == "0") { ?>
<input type="hidden" name="fa_x_contentModalImage" id= "fa_x_contentModalImage" value="0">
<?php } else { ?>
<input type="hidden" name="fa_x_contentModalImage" id= "fa_x_contentModalImage" value="1">
<?php } ?>
<input type="hidden" name="fs_x_contentModalImage" id= "fs_x_contentModalImage" value="-1">
<input type="hidden" name="fx_x_contentModalImage" id= "fx_x_contentModalImage" value="<?php echo $core_content->contentModalImage->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x_contentModalImage" id= "fm_x_contentModalImage" value="<?php echo $core_content->contentModalImage->UploadMaxFileSize ?>">
<input type="hidden" name="fc_x_contentModalImage" id= "fc_x_contentModalImage" value="<?php echo $core_content->contentModalImage->UploadMaxFileCount ?>">
</div>
<table id="ft_x_contentModalImage" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<?php echo $core_content->contentModalImage->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->imageWidthModal->Visible) { // imageWidthModal ?>
	<div id="r_imageWidthModal" class="form-group">
		<label id="elh_core_content_imageWidthModal" for="x_imageWidthModal" class="col-sm-2 control-label ewLabel"><?php echo $core_content->imageWidthModal->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->imageWidthModal->CellAttributes() ?>>
<span id="el_core_content_imageWidthModal">
<input type="text" data-table="core_content" data-field="x_imageWidthModal" data-page="3" name="x_imageWidthModal" id="x_imageWidthModal" size="30" placeholder="<?php echo ew_HtmlEncode($core_content->imageWidthModal->getPlaceHolder()) ?>" value="<?php echo $core_content->imageWidthModal->EditValue ?>"<?php echo $core_content->imageWidthModal->EditAttributes() ?>>
</span>
<?php echo $core_content->imageWidthModal->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($core_content->imageHeightModal->Visible) { // imageHeightModal ?>
	<div id="r_imageHeightModal" class="form-group">
		<label id="elh_core_content_imageHeightModal" for="x_imageHeightModal" class="col-sm-2 control-label ewLabel"><?php echo $core_content->imageHeightModal->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->imageHeightModal->CellAttributes() ?>>
<span id="el_core_content_imageHeightModal">
<input type="text" data-table="core_content" data-field="x_imageHeightModal" data-page="3" name="x_imageHeightModal" id="x_imageHeightModal" size="30" placeholder="<?php echo ew_HtmlEncode($core_content->imageHeightModal->getPlaceHolder()) ?>" value="<?php echo $core_content->imageHeightModal->EditValue ?>"<?php echo $core_content->imageHeightModal->EditAttributes() ?>>
</span>
<?php echo $core_content->imageHeightModal->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
		</div>
		<div class="tab-pane<?php echo $core_content_edit->MultiPages->PageStyle("4") ?>" id="tab_core_content4">
<div>
<?php if ($core_content->contentFile->Visible) { // contentFile ?>
	<div id="r_contentFile" class="form-group">
		<label id="elh_core_content_contentFile" class="col-sm-2 control-label ewLabel"><?php echo $core_content->contentFile->FldCaption() ?></label>
		<div class="col-sm-10"><div<?php echo $core_content->contentFile->CellAttributes() ?>>
<span id="el_core_content_contentFile">
<div id="fd_x_contentFile">
<span title="<?php echo $core_content->contentFile->FldTitle() ? $core_content->contentFile->FldTitle() : $Language->Phrase("ChooseFile") ?>" class="btn btn-default btn-sm fileinput-button ewTooltip<?php if ($core_content->contentFile->ReadOnly || $core_content->contentFile->Disabled) echo " hide"; ?>">
	<span><?php echo $Language->Phrase("ChooseFileBtn") ?></span>
	<input type="file" title=" " data-table="core_content" data-field="x_contentFile" data-page="4" name="x_contentFile" id="x_contentFile"<?php echo $core_content->contentFile->EditAttributes() ?>>
</span>
<input type="hidden" name="fn_x_contentFile" id= "fn_x_contentFile" value="<?php echo $core_content->contentFile->Upload->FileName ?>">
<?php if (@$_POST["fa_x_contentFile"] == "0") { ?>
<input type="hidden" name="fa_x_contentFile" id= "fa_x_contentFile" value="0">
<?php } else { ?>
<input type="hidden" name="fa_x_contentFile" id= "fa_x_contentFile" value="1">
<?php } ?>
<input type="hidden" name="fs_x_contentFile" id= "fs_x_contentFile" value="-1">
<input type="hidden" name="fx_x_contentFile" id= "fx_x_contentFile" value="<?php echo $core_content->contentFile->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x_contentFile" id= "fm_x_contentFile" value="<?php echo $core_content->contentFile->UploadMaxFileSize ?>">
</div>
<table id="ft_x_contentFile" class="table table-condensed pull-left ewUploadTable"><tbody class="files"></tbody></table>
</span>
<?php echo $core_content->contentFile->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div>
		</div>
	</div>
</div>
</div>
<div class="form-group">
	<div class="col-sm-offset-2 col-sm-10">
<button class="btn btn-primary ewButton" name="btnAction" id="btnAction" type="submit"><?php echo $Language->Phrase("SaveBtn") ?></button>
<button class="btn btn-default ewButton" name="btnCancel" id="btnCancel" type="button" data-href="<?php echo $core_content_edit->getReturnUrl() ?>"><?php echo $Language->Phrase("CancelBtn") ?></button>
	</div>
</div>
<?php if (!isset($core_content_edit->Pager)) $core_content_edit->Pager = new cPrevNextPager($core_content_edit->StartRec, $core_content_edit->DisplayRecs, $core_content_edit->TotalRecs) ?>
<?php if ($core_content_edit->Pager->RecordCount > 0) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($core_content_edit->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $core_content_edit->PageUrl() ?>start=<?php echo $core_content_edit->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($core_content_edit->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $core_content_edit->PageUrl() ?>start=<?php echo $core_content_edit->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $core_content_edit->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($core_content_edit->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $core_content_edit->PageUrl() ?>start=<?php echo $core_content_edit->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($core_content_edit->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $core_content_edit->PageUrl() ?>start=<?php echo $core_content_edit->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $core_content_edit->Pager->PageCount ?></span>
</div>
<?php } ?>
<div class="clearfix"></div>
</form>
<script type="text/javascript">
fcore_contentedit.Init();
</script>
<?php
$core_content_edit->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$core_content_edit->Page_Terminate();
?>
