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

$core_content_view = NULL; // Initialize page object first

class ccore_content_view extends ccore_content {

	// Page ID
	var $PageID = 'view';

	// Project ID
	var $ProjectID = "{50F03185-E410-4147-AB84-3A88BCD826DB}";

	// Table name
	var $TableName = 'core_content';

	// Page object name
	var $PageObjName = 'core_content_view';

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

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;
	var $ExportPdfUrl;

	// Custom export
	var $ExportExcelCustom = FALSE;
	var $ExportWordCustom = FALSE;
	var $ExportPdfCustom = FALSE;
	var $ExportEmailCustom = FALSE;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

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
		$KeyUrl = "";
		if (@$_GET["id"] <> "") {
			$this->RecKey["id"] = $_GET["id"];
			$KeyUrl .= "&amp;id=" . urlencode($this->RecKey["id"]);
		}
		$this->ExportPrintUrl = $this->PageUrl() . "export=print" . $KeyUrl;
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html" . $KeyUrl;
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel" . $KeyUrl;
		$this->ExportWordUrl = $this->PageUrl() . "export=word" . $KeyUrl;
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml" . $KeyUrl;
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv" . $KeyUrl;
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf" . $KeyUrl;

		// Table object (core_users)
		if (!isset($GLOBALS['core_users'])) $GLOBALS['core_users'] = new ccore_users();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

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

		// Export options
		$this->ExportOptions = new cListOptions();
		$this->ExportOptions->Tag = "div";
		$this->ExportOptions->TagClassName = "ewExportOption";

		// Other options
		$this->OtherOptions['action'] = new cListOptions();
		$this->OtherOptions['action']->Tag = "div";
		$this->OtherOptions['action']->TagClassName = "ewActionOption";
		$this->OtherOptions['detail'] = new cListOptions();
		$this->OtherOptions['detail']->Tag = "div";
		$this->OtherOptions['detail']->TagClassName = "ewDetailOption";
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
		if (!$Security->CanView()) {
			$Security->SaveLastUrl();
			$this->setFailureMessage($Language->Phrase("NoPermission")); // Set no permission
			if ($Security->CanList())
				$this->Page_Terminate(ew_GetUrl("core_contentlist.php"));
			else
				$this->Page_Terminate(ew_GetUrl("login.php"));
		}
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
	var $ExportOptions; // Export options
	var $OtherOptions = array(); // Other options
	var $DisplayRecs = 1;
	var $DbMasterFilter;
	var $DbDetailFilter;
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
		global $Language;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;

		// Set up Breadcrumb
		if ($this->Export == "")
			$this->SetupBreadcrumb();
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["id"] <> "") {
				$this->id->setQueryStringValue($_GET["id"]);
				$this->RecKey["id"] = $this->id->QueryStringValue;
			} elseif (@$_POST["id"] <> "") {
				$this->id->setFormValue($_POST["id"]);
				$this->RecKey["id"] = $this->id->FormValue;
			} else {
				$bLoadCurrentRecord = TRUE;
			}

			// Get action
			$this->CurrentAction = "I"; // Display form
			switch ($this->CurrentAction) {
				case "I": // Get a record to display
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
					if (!$bMatchRecord) {
						if ($this->getSuccessMessage() == "" && $this->getFailureMessage() == "")
							$this->setFailureMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "core_contentlist.php"; // No matching record, return to list
					} else {
						$this->LoadRowValues($this->Recordset); // Load row values
					}
			}
		} else {
			$sReturnUrl = "core_contentlist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$this->RowType = EW_ROWTYPE_VIEW;
		$this->ResetAttrs();
		$this->RenderRow();
	}

	// Set up other options
	function SetupOtherOptions() {
		global $Language, $Security;
		$options = &$this->OtherOptions;
		$option = &$options["action"];

		// Add
		$item = &$option->Add("add");
		$item->Body = "<a class=\"ewAction ewAdd\" title=\"" . ew_HtmlTitle($Language->Phrase("ViewPageAddLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("ViewPageAddLink")) . "\" href=\"" . ew_HtmlEncode($this->AddUrl) . "\">" . $Language->Phrase("ViewPageAddLink") . "</a>";
		$item->Visible = ($this->AddUrl <> "" && $Security->CanAdd());

		// Edit
		$item = &$option->Add("edit");
		$item->Body = "<a class=\"ewAction ewEdit\" title=\"" . ew_HtmlTitle($Language->Phrase("ViewPageEditLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("ViewPageEditLink")) . "\" href=\"" . ew_HtmlEncode($this->EditUrl) . "\">" . $Language->Phrase("ViewPageEditLink") . "</a>";
		$item->Visible = ($this->EditUrl <> "" && $Security->CanEdit());

		// Copy
		$item = &$option->Add("copy");
		$item->Body = "<a class=\"ewAction ewCopy\" title=\"" . ew_HtmlTitle($Language->Phrase("ViewPageCopyLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("ViewPageCopyLink")) . "\" href=\"" . ew_HtmlEncode($this->CopyUrl) . "\">" . $Language->Phrase("ViewPageCopyLink") . "</a>";
		$item->Visible = ($this->CopyUrl <> "" && $Security->CanAdd());

		// Delete
		$item = &$option->Add("delete");
		$item->Body = "<a class=\"ewAction ewDelete\" title=\"" . ew_HtmlTitle($Language->Phrase("ViewPageDeleteLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("ViewPageDeleteLink")) . "\" href=\"" . ew_HtmlEncode($this->DeleteUrl) . "\">" . $Language->Phrase("ViewPageDeleteLink") . "</a>";
		$item->Visible = ($this->DeleteUrl <> "" && $Security->CanDelete());

		// Set up action default
		$option = &$options["action"];
		$option->DropDownButtonPhrase = $Language->Phrase("ButtonActions");
		$option->UseImageAndText = TRUE;
		$option->UseDropDownButton = FALSE;
		$option->UseButtonGroup = TRUE;
		$item = &$option->Add($option->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;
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
		$this->AddUrl = $this->GetAddUrl();
		$this->EditUrl = $this->GetEditUrl();
		$this->CopyUrl = $this->GetCopyUrl();
		$this->DeleteUrl = $this->GetDeleteUrl();
		$this->ListUrl = $this->GetListUrl();
		$this->SetupOtherOptions();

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
		}

		// Call Row Rendered event
		if ($this->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$this->Row_Rendered();
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$Breadcrumb->Add("list", $this->TableVar, "core_contentlist.php", "", $this->TableVar, TRUE);
		$PageId = "view";
		$Breadcrumb->Add("view", $PageId, $url);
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

	// Page Exporting event
	// $this->ExportDoc = export document object
	function Page_Exporting() {

		//$this->ExportDoc->Text = "my header"; // Export header
		//return FALSE; // Return FALSE to skip default export and use Row_Export event

		return TRUE; // Return TRUE to use default export and skip Row_Export event
	}

	// Row Export event
	// $this->ExportDoc = export document object
	function Row_Export($rs) {

	    //$this->ExportDoc->Text .= "my content"; // Build HTML with field value: $rs["MyField"] or $this->MyField->ViewValue
	}

	// Page Exported event
	// $this->ExportDoc = export document object
	function Page_Exported() {

		//$this->ExportDoc->Text .= "my footer"; // Export footer
		//echo $this->ExportDoc->Text;

	}
}
?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
if (!isset($core_content_view)) $core_content_view = new ccore_content_view();

// Page init
$core_content_view->Page_Init();

// Page main
$core_content_view->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$core_content_view->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "view";
var CurrentForm = fcore_contentview = new ew_Form("fcore_contentview", "view");

// Form_CustomValidate event
fcore_contentview.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fcore_contentview.ValidateRequired = true;
<?php } else { ?>
fcore_contentview.ValidateRequired = false; 
<?php } ?>

// Multi-Page
fcore_contentview.MultiPage = new ew_MultiPage("fcore_contentview");

// Dynamic selection lists
fcore_contentview.Lists["x_core_systemID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentview.Lists["x_core_pageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentview.Lists["x_core_page_partID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentview.Lists["x_core_content_typeID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentview.Lists["x_subContent[]"] = {"LinkField":"","Ajax":false,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentview.Lists["x_subContent[]"].Options = <?php echo json_encode($core_content->subContent->Options()) ?>;
fcore_contentview.Lists["x_core_contentID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_contentLabel","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentview.Lists["x_core_languageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_id","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentview.Lists["x_core_statusID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};

// Form object for search
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php $core_content_view->ExportOptions->Render("body") ?>
<?php
	foreach ($core_content_view->OtherOptions as &$option)
		$option->Render("body");
?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php $core_content_view->ShowPageHeader(); ?>
<?php
$core_content_view->ShowMessage();
?>
<form name="ewPagerForm" class="form-inline ewForm ewPagerForm" action="<?php echo ew_CurrentPage() ?>">
<?php if (!isset($core_content_view->Pager)) $core_content_view->Pager = new cPrevNextPager($core_content_view->StartRec, $core_content_view->DisplayRecs, $core_content_view->TotalRecs) ?>
<?php if ($core_content_view->Pager->RecordCount > 0) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($core_content_view->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $core_content_view->PageUrl() ?>start=<?php echo $core_content_view->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($core_content_view->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $core_content_view->PageUrl() ?>start=<?php echo $core_content_view->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $core_content_view->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($core_content_view->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $core_content_view->PageUrl() ?>start=<?php echo $core_content_view->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($core_content_view->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $core_content_view->PageUrl() ?>start=<?php echo $core_content_view->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $core_content_view->Pager->PageCount ?></span>
</div>
<?php } ?>
<div class="clearfix"></div>
</form>
<form name="fcore_contentview" id="fcore_contentview" class="form-inline ewForm ewViewForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($core_content_view->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $core_content_view->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="core_content">
<?php if ($core_content->Export == "") { ?>
<div class="ewMultiPage">
<div class="tabbable" id="core_content_view">
	<ul class="nav<?php echo $core_content_view->MultiPages->NavStyle() ?>">
		<li<?php echo $core_content_view->MultiPages->TabStyle("1") ?>><a href="#tab_core_content1" data-toggle="tab"><?php echo $core_content->PageCaption(1) ?></a></li>
		<li<?php echo $core_content_view->MultiPages->TabStyle("2") ?>><a href="#tab_core_content2" data-toggle="tab"><?php echo $core_content->PageCaption(2) ?></a></li>
		<li<?php echo $core_content_view->MultiPages->TabStyle("3") ?>><a href="#tab_core_content3" data-toggle="tab"><?php echo $core_content->PageCaption(3) ?></a></li>
		<li<?php echo $core_content_view->MultiPages->TabStyle("4") ?>><a href="#tab_core_content4" data-toggle="tab"><?php echo $core_content->PageCaption(4) ?></a></li>
	</ul>
	<div class="tab-content">
<?php } ?>
<?php if ($core_content->Export == "") { ?>
		<div class="tab-pane<?php echo $core_content_view->MultiPages->PageStyle("1") ?>" id="tab_core_content1">
<?php } ?>
<table class="table table-bordered table-striped ewViewTable">
<?php if ($core_content->id->Visible) { // id ?>
	<tr id="r_id">
		<td><span id="elh_core_content_id"><?php echo $core_content->id->FldCaption() ?></span></td>
		<td data-name="id"<?php echo $core_content->id->CellAttributes() ?>>
<span id="el_core_content_id" data-page="1">
<span<?php echo $core_content->id->ViewAttributes() ?>>
<?php echo $core_content->id->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->core_systemID->Visible) { // core_systemID ?>
	<tr id="r_core_systemID">
		<td><span id="elh_core_content_core_systemID"><?php echo $core_content->core_systemID->FldCaption() ?></span></td>
		<td data-name="core_systemID"<?php echo $core_content->core_systemID->CellAttributes() ?>>
<span id="el_core_content_core_systemID" data-page="1">
<span<?php echo $core_content->core_systemID->ViewAttributes() ?>>
<?php echo $core_content->core_systemID->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->core_pageID->Visible) { // core_pageID ?>
	<tr id="r_core_pageID">
		<td><span id="elh_core_content_core_pageID"><?php echo $core_content->core_pageID->FldCaption() ?></span></td>
		<td data-name="core_pageID"<?php echo $core_content->core_pageID->CellAttributes() ?>>
<span id="el_core_content_core_pageID" data-page="1">
<span<?php echo $core_content->core_pageID->ViewAttributes() ?>>
<?php echo $core_content->core_pageID->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->core_page_partID->Visible) { // core_page_partID ?>
	<tr id="r_core_page_partID">
		<td><span id="elh_core_content_core_page_partID"><?php echo $core_content->core_page_partID->FldCaption() ?></span></td>
		<td data-name="core_page_partID"<?php echo $core_content->core_page_partID->CellAttributes() ?>>
<span id="el_core_content_core_page_partID" data-page="1">
<span<?php echo $core_content->core_page_partID->ViewAttributes() ?>>
<?php echo $core_content->core_page_partID->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->core_content_typeID->Visible) { // core_content_typeID ?>
	<tr id="r_core_content_typeID">
		<td><span id="elh_core_content_core_content_typeID"><?php echo $core_content->core_content_typeID->FldCaption() ?></span></td>
		<td data-name="core_content_typeID"<?php echo $core_content->core_content_typeID->CellAttributes() ?>>
<span id="el_core_content_core_content_typeID" data-page="1">
<span<?php echo $core_content->core_content_typeID->ViewAttributes() ?>>
<?php echo $core_content->core_content_typeID->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->contentName->Visible) { // contentName ?>
	<tr id="r_contentName">
		<td><span id="elh_core_content_contentName"><?php echo $core_content->contentName->FldCaption() ?></span></td>
		<td data-name="contentName"<?php echo $core_content->contentName->CellAttributes() ?>>
<span id="el_core_content_contentName" data-page="1">
<span<?php echo $core_content->contentName->ViewAttributes() ?>>
<?php echo $core_content->contentName->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->contentLabel->Visible) { // contentLabel ?>
	<tr id="r_contentLabel">
		<td><span id="elh_core_content_contentLabel"><?php echo $core_content->contentLabel->FldCaption() ?></span></td>
		<td data-name="contentLabel"<?php echo $core_content->contentLabel->CellAttributes() ?>>
<span id="el_core_content_contentLabel" data-page="1">
<span<?php echo $core_content->contentLabel->ViewAttributes() ?>>
<?php echo $core_content->contentLabel->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->contentText->Visible) { // contentText ?>
	<tr id="r_contentText">
		<td><span id="elh_core_content_contentText"><?php echo $core_content->contentText->FldCaption() ?></span></td>
		<td data-name="contentText"<?php echo $core_content->contentText->CellAttributes() ?>>
<span id="el_core_content_contentText" data-page="1">
<span<?php echo $core_content->contentText->ViewAttributes() ?>>
<?php echo $core_content->contentText->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->contentLink->Visible) { // contentLink ?>
	<tr id="r_contentLink">
		<td><span id="elh_core_content_contentLink"><?php echo $core_content->contentLink->FldCaption() ?></span></td>
		<td data-name="contentLink"<?php echo $core_content->contentLink->CellAttributes() ?>>
<span id="el_core_content_contentLink" data-page="1">
<span<?php echo $core_content->contentLink->ViewAttributes() ?>>
<?php echo $core_content->contentLink->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->description->Visible) { // description ?>
	<tr id="r_description">
		<td><span id="elh_core_content_description"><?php echo $core_content->description->FldCaption() ?></span></td>
		<td data-name="description"<?php echo $core_content->description->CellAttributes() ?>>
<span id="el_core_content_description" data-page="1">
<span<?php echo $core_content->description->ViewAttributes() ?>>
<?php echo $core_content->description->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->subContent->Visible) { // subContent ?>
	<tr id="r_subContent">
		<td><span id="elh_core_content_subContent"><?php echo $core_content->subContent->FldCaption() ?></span></td>
		<td data-name="subContent"<?php echo $core_content->subContent->CellAttributes() ?>>
<span id="el_core_content_subContent" data-page="1">
<span<?php echo $core_content->subContent->ViewAttributes() ?>>
<?php echo $core_content->subContent->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->core_contentID->Visible) { // core_contentID ?>
	<tr id="r_core_contentID">
		<td><span id="elh_core_content_core_contentID"><?php echo $core_content->core_contentID->FldCaption() ?></span></td>
		<td data-name="core_contentID"<?php echo $core_content->core_contentID->CellAttributes() ?>>
<span id="el_core_content_core_contentID" data-page="1">
<span<?php echo $core_content->core_contentID->ViewAttributes() ?>>
<?php echo $core_content->core_contentID->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->sequenceOrder->Visible) { // sequenceOrder ?>
	<tr id="r_sequenceOrder">
		<td><span id="elh_core_content_sequenceOrder"><?php echo $core_content->sequenceOrder->FldCaption() ?></span></td>
		<td data-name="sequenceOrder"<?php echo $core_content->sequenceOrder->CellAttributes() ?>>
<span id="el_core_content_sequenceOrder" data-page="1">
<span<?php echo $core_content->sequenceOrder->ViewAttributes() ?>>
<?php echo $core_content->sequenceOrder->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->core_languageID->Visible) { // core_languageID ?>
	<tr id="r_core_languageID">
		<td><span id="elh_core_content_core_languageID"><?php echo $core_content->core_languageID->FldCaption() ?></span></td>
		<td data-name="core_languageID"<?php echo $core_content->core_languageID->CellAttributes() ?>>
<span id="el_core_content_core_languageID" data-page="1">
<span<?php echo $core_content->core_languageID->ViewAttributes() ?>>
<?php echo $core_content->core_languageID->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->core_statusID->Visible) { // core_statusID ?>
	<tr id="r_core_statusID">
		<td><span id="elh_core_content_core_statusID"><?php echo $core_content->core_statusID->FldCaption() ?></span></td>
		<td data-name="core_statusID"<?php echo $core_content->core_statusID->CellAttributes() ?>>
<span id="el_core_content_core_statusID" data-page="1">
<span<?php echo $core_content->core_statusID->ViewAttributes() ?>>
<?php echo $core_content->core_statusID->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
<?php if ($core_content->Export == "") { ?>
		</div>
<?php } ?>
<?php if ($core_content->Export == "") { ?>
		<div class="tab-pane<?php echo $core_content_view->MultiPages->PageStyle("2") ?>" id="tab_core_content2">
<?php } ?>
<table class="table table-bordered table-striped ewViewTable">
<?php if ($core_content->contentHtml->Visible) { // contentHtml ?>
	<tr id="r_contentHtml">
		<td><span id="elh_core_content_contentHtml"><?php echo $core_content->contentHtml->FldCaption() ?></span></td>
		<td data-name="contentHtml"<?php echo $core_content->contentHtml->CellAttributes() ?>>
<span id="el_core_content_contentHtml" data-page="2">
<span<?php echo $core_content->contentHtml->ViewAttributes() ?>>
<?php echo $core_content->contentHtml->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
<?php if ($core_content->Export == "") { ?>
		</div>
<?php } ?>
<?php if ($core_content->Export == "") { ?>
		<div class="tab-pane<?php echo $core_content_view->MultiPages->PageStyle("3") ?>" id="tab_core_content3">
<?php } ?>
<table class="table table-bordered table-striped ewViewTable">
<?php if ($core_content->contentImage->Visible) { // contentImage ?>
	<tr id="r_contentImage">
		<td><span id="elh_core_content_contentImage"><?php echo $core_content->contentImage->FldCaption() ?></span></td>
		<td data-name="contentImage"<?php echo $core_content->contentImage->CellAttributes() ?>>
<span id="el_core_content_contentImage" data-page="3">
<span>
<?php echo ew_GetFileViewTag($core_content->contentImage, $core_content->contentImage->ViewValue) ?>
</span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->imageWidth->Visible) { // imageWidth ?>
	<tr id="r_imageWidth">
		<td><span id="elh_core_content_imageWidth"><?php echo $core_content->imageWidth->FldCaption() ?></span></td>
		<td data-name="imageWidth"<?php echo $core_content->imageWidth->CellAttributes() ?>>
<span id="el_core_content_imageWidth" data-page="3">
<span<?php echo $core_content->imageWidth->ViewAttributes() ?>>
<?php echo $core_content->imageWidth->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->imageHeight->Visible) { // imageHeight ?>
	<tr id="r_imageHeight">
		<td><span id="elh_core_content_imageHeight"><?php echo $core_content->imageHeight->FldCaption() ?></span></td>
		<td data-name="imageHeight"<?php echo $core_content->imageHeight->CellAttributes() ?>>
<span id="el_core_content_imageHeight" data-page="3">
<span<?php echo $core_content->imageHeight->ViewAttributes() ?>>
<?php echo $core_content->imageHeight->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->contentModalImage->Visible) { // contentModalImage ?>
	<tr id="r_contentModalImage">
		<td><span id="elh_core_content_contentModalImage"><?php echo $core_content->contentModalImage->FldCaption() ?></span></td>
		<td data-name="contentModalImage"<?php echo $core_content->contentModalImage->CellAttributes() ?>>
<span id="el_core_content_contentModalImage" data-page="3">
<span>
<?php echo ew_GetFileViewTag($core_content->contentModalImage, $core_content->contentModalImage->ViewValue) ?>
</span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->imageWidthModal->Visible) { // imageWidthModal ?>
	<tr id="r_imageWidthModal">
		<td><span id="elh_core_content_imageWidthModal"><?php echo $core_content->imageWidthModal->FldCaption() ?></span></td>
		<td data-name="imageWidthModal"<?php echo $core_content->imageWidthModal->CellAttributes() ?>>
<span id="el_core_content_imageWidthModal" data-page="3">
<span<?php echo $core_content->imageWidthModal->ViewAttributes() ?>>
<?php echo $core_content->imageWidthModal->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($core_content->imageHeightModal->Visible) { // imageHeightModal ?>
	<tr id="r_imageHeightModal">
		<td><span id="elh_core_content_imageHeightModal"><?php echo $core_content->imageHeightModal->FldCaption() ?></span></td>
		<td data-name="imageHeightModal"<?php echo $core_content->imageHeightModal->CellAttributes() ?>>
<span id="el_core_content_imageHeightModal" data-page="3">
<span<?php echo $core_content->imageHeightModal->ViewAttributes() ?>>
<?php echo $core_content->imageHeightModal->ViewValue ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
<?php if ($core_content->Export == "") { ?>
		</div>
<?php } ?>
<?php if ($core_content->Export == "") { ?>
		<div class="tab-pane<?php echo $core_content_view->MultiPages->PageStyle("4") ?>" id="tab_core_content4">
<?php } ?>
<table class="table table-bordered table-striped ewViewTable">
<?php if ($core_content->contentFile->Visible) { // contentFile ?>
	<tr id="r_contentFile">
		<td><span id="elh_core_content_contentFile"><?php echo $core_content->contentFile->FldCaption() ?></span></td>
		<td data-name="contentFile"<?php echo $core_content->contentFile->CellAttributes() ?>>
<span id="el_core_content_contentFile" data-page="4">
<span<?php echo $core_content->contentFile->ViewAttributes() ?>>
<?php echo ew_GetFileViewTag($core_content->contentFile, $core_content->contentFile->ViewValue) ?>
</span>
</span>
</td>
	</tr>
<?php } ?>
</table>
<?php if ($core_content->Export == "") { ?>
		</div>
<?php } ?>
<?php if ($core_content->Export == "") { ?>
	</div>
</div>
</div>
<?php } ?>
<?php if (!isset($core_content_view->Pager)) $core_content_view->Pager = new cPrevNextPager($core_content_view->StartRec, $core_content_view->DisplayRecs, $core_content_view->TotalRecs) ?>
<?php if ($core_content_view->Pager->RecordCount > 0) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($core_content_view->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $core_content_view->PageUrl() ?>start=<?php echo $core_content_view->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($core_content_view->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $core_content_view->PageUrl() ?>start=<?php echo $core_content_view->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $core_content_view->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($core_content_view->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $core_content_view->PageUrl() ?>start=<?php echo $core_content_view->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($core_content_view->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $core_content_view->PageUrl() ?>start=<?php echo $core_content_view->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $core_content_view->Pager->PageCount ?></span>
</div>
<?php } ?>
<div class="clearfix"></div>
</form>
<script type="text/javascript">
fcore_contentview.Init();
</script>
<?php
$core_content_view->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$core_content_view->Page_Terminate();
?>
