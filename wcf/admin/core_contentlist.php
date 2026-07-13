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

$core_content_list = NULL; // Initialize page object first

class ccore_content_list extends ccore_content {

	// Page ID
	var $PageID = 'list';

	// Project ID
	var $ProjectID = "{50F03185-E410-4147-AB84-3A88BCD826DB}";

	// Table name
	var $TableName = 'core_content';

	// Page object name
	var $PageObjName = 'core_content_list';

	// Grid form hidden field names
	var $FormName = 'fcore_contentlist';
	var $FormActionName = 'k_action';
	var $FormKeyName = 'k_key';
	var $FormOldKeyName = 'k_oldkey';
	var $FormBlankRowName = 'k_blankrow';
	var $FormKeyCountName = 'key_count';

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

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf";
		$this->AddUrl = "core_contentadd.php";
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "core_contentdelete.php";
		$this->MultiUpdateUrl = "core_contentupdate.php";

		// Table object (core_users)
		if (!isset($GLOBALS['core_users'])) $GLOBALS['core_users'] = new ccore_users();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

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

		// List options
		$this->ListOptions = new cListOptions();
		$this->ListOptions->TableVar = $this->TableVar;

		// Export options
		$this->ExportOptions = new cListOptions();
		$this->ExportOptions->Tag = "div";
		$this->ExportOptions->TagClassName = "ewExportOption";

		// Other options
		$this->OtherOptions['addedit'] = new cListOptions();
		$this->OtherOptions['addedit']->Tag = "div";
		$this->OtherOptions['addedit']->TagClassName = "ewAddEditOption";
		$this->OtherOptions['detail'] = new cListOptions();
		$this->OtherOptions['detail']->Tag = "div";
		$this->OtherOptions['detail']->TagClassName = "ewDetailOption";
		$this->OtherOptions['action'] = new cListOptions();
		$this->OtherOptions['action']->Tag = "div";
		$this->OtherOptions['action']->TagClassName = "ewActionOption";

		// Filter options
		$this->FilterOptions = new cListOptions();
		$this->FilterOptions->Tag = "div";
		$this->FilterOptions->TagClassName = "ewFilterOption fcore_contentlistsrch";

		// List actions
		$this->ListActions = new cListActions();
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
		if (!$Security->CanList()) {
			$Security->SaveLastUrl();
			$this->setFailureMessage($Language->Phrase("NoPermission")); // Set no permission
			$this->Page_Terminate(ew_GetUrl("index.php"));
		}
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action

		// Get grid add count
		$gridaddcnt = @$_GET[EW_TABLE_GRID_ADD_ROW_COUNT];
		if (is_numeric($gridaddcnt) && $gridaddcnt > 0)
			$this->GridAddRowCount = $gridaddcnt;

		// Set up list options
		$this->SetupListOptions();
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

		// Setup other options
		$this->SetupOtherOptions();

		// Set up custom action (compatible with old version)
		foreach ($this->CustomActions as $name => $action)
			$this->ListActions->Add($name, $action);

		// Show checkbox column if multiple action
		foreach ($this->ListActions->Items as $listaction) {
			if ($listaction->Select == EW_ACTION_MULTIPLE && $listaction->Allow) {
				$this->ListOptions->Items["checkbox"]->Visible = TRUE;
				break;
			}
		}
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

	// Class variables
	var $ListOptions; // List options
	var $ExportOptions; // Export options
	var $SearchOptions; // Search options
	var $OtherOptions = array(); // Other options
	var $FilterOptions; // Filter options
	var $ListActions; // List actions
	var $SelectedCount = 0;
	var $SelectedIndex = 0;
	var $DisplayRecs = 20;
	var $StartRec;
	var $StopRec;
	var $TotalRecs = 0;
	var $RecRange = 10;
	var $Pager;
	var $DefaultSearchWhere = ""; // Default search WHERE clause
	var $SearchWhere = ""; // Search WHERE clause
	var $RecCnt = 0; // Record count
	var $EditRowCnt;
	var $StartRowCnt = 1;
	var $RowCnt = 0;
	var $Attrs = array(); // Row attributes and cell attributes
	var $RowIndex = 0; // Row index
	var $KeyCount = 0; // Key count
	var $RowAction = ""; // Row action
	var $RowOldKey = ""; // Row old key (for copy)
	var $RecPerRow = 0;
	var $MultiColumnClass;
	var $MultiColumnEditClass = "col-sm-12";
	var $MultiColumnCnt = 12;
	var $MultiColumnEditCnt = 12;
	var $GridCnt = 0;
	var $ColCnt = 0;
	var $DbMasterFilter = ""; // Master filter
	var $DbDetailFilter = ""; // Detail filter
	var $MasterRecordExists;	
	var $MultiSelectKey;
	var $Command;
	var $RestoreSearch = FALSE;
	var $DetailPages;
	var $Recordset;
	var $OldRecordset;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $gsSearchError, $Security;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";

		// Get command
		$this->Command = strtolower(@$_GET["cmd"]);
		if ($this->IsPageRequest()) { // Validate request

			// Process list action first
			if ($this->ProcessListAction()) // Ajax request
				$this->Page_Terminate();

			// Set up records per page
			$this->SetUpDisplayRecs();

			// Handle reset command
			$this->ResetCmd();

			// Set up Breadcrumb
			if ($this->Export == "")
				$this->SetupBreadcrumb();

			// Hide list options
			if ($this->Export <> "") {
				$this->ListOptions->HideAllOptions(array("sequence"));
				$this->ListOptions->UseDropDownButton = FALSE; // Disable drop down button
				$this->ListOptions->UseButtonGroup = FALSE; // Disable button group
			} elseif ($this->CurrentAction == "gridadd" || $this->CurrentAction == "gridedit") {
				$this->ListOptions->HideAllOptions();
				$this->ListOptions->UseDropDownButton = FALSE; // Disable drop down button
				$this->ListOptions->UseButtonGroup = FALSE; // Disable button group
			}

			// Hide options
			if ($this->Export <> "" || $this->CurrentAction <> "") {
				$this->ExportOptions->HideAllOptions();
				$this->FilterOptions->HideAllOptions();
			}

			// Hide other options
			if ($this->Export <> "") {
				foreach ($this->OtherOptions as &$option)
					$option->HideAllOptions();
			}

			// Get default search criteria
			ew_AddFilter($this->DefaultSearchWhere, $this->BasicSearchWhere(TRUE));
			ew_AddFilter($this->DefaultSearchWhere, $this->AdvancedSearchWhere(TRUE));

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Get and validate search values for advanced search
			$this->LoadSearchValues(); // Get search values

			// Restore filter list
			$this->RestoreFilterList();
			if (!$this->ValidateSearch())
				$this->setFailureMessage($gsSearchError);

			// Restore search parms from Session if not searching / reset / export
			if (($this->Export <> "" || $this->Command <> "search" && $this->Command <> "reset" && $this->Command <> "resetall") && $this->CheckSearchParms())
				$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$this->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();

			// Get search criteria for advanced search
			if ($gsSearchError == "")
				$sSrchAdvanced = $this->AdvancedSearchWhere();
		}

		// Restore display records
		if ($this->getRecordsPerPage() <> "") {
			$this->DisplayRecs = $this->getRecordsPerPage(); // Restore from Session
		} else {
			$this->DisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Load search default if no existing search criteria
		if (!$this->CheckSearchParms()) {

			// Load basic search from default
			$this->BasicSearch->LoadDefault();
			if ($this->BasicSearch->Keyword != "")
				$sSrchBasic = $this->BasicSearchWhere();

			// Load advanced search from default
			if ($this->LoadAdvancedSearchDefault()) {
				$sSrchAdvanced = $this->AdvancedSearchWhere();
			}
		}

		// Build search criteria
		ew_AddFilter($this->SearchWhere, $sSrchAdvanced);
		ew_AddFilter($this->SearchWhere, $sSrchBasic);

		// Call Recordset_Searching event
		$this->Recordset_Searching($this->SearchWhere);

		// Save search criteria
		if ($this->Command == "search" && !$this->RestoreSearch) {
			$this->setSearchWhere($this->SearchWhere); // Save to Session
			$this->StartRec = 1; // Reset start record counter
			$this->setStartRecordNumber($this->StartRec);
		} else {
			$this->SearchWhere = $this->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if (!$Security->CanList())
			$sFilter = "(0=1)"; // Filter all records
		ew_AddFilter($sFilter, $this->DbDetailFilter);
		ew_AddFilter($sFilter, $this->SearchWhere);

		// Set up filter in session
		$this->setSessionWhere($sFilter);
		$this->CurrentFilter = "";

		// Load record count first
		if (!$this->IsAddOrEdit()) {
			$bSelectLimit = $this->UseSelectLimit;
			if ($bSelectLimit) {
				$this->TotalRecs = $this->SelectRecordCount();
			} else {
				if ($this->Recordset = $this->LoadRecordset())
					$this->TotalRecs = $this->Recordset->RecordCount();
			}
		}

		// Search options
		$this->SetupSearchOptions();
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		$sWrk = @$_GET[EW_TABLE_REC_PER_PAGE];
		if ($sWrk <> "") {
			if (is_numeric($sWrk)) {
				$this->DisplayRecs = intval($sWrk);
			} else {
				if (strtolower($sWrk) == "all") { // Display all records
					$this->DisplayRecs = -1;
				} else {
					$this->DisplayRecs = 20; // Non-numeric, load default
				}
			}
			$this->setRecordsPerPage($this->DisplayRecs); // Save to Session

			// Reset start position
			$this->StartRec = 1;
			$this->setStartRecordNumber($this->StartRec);
		}
	}

	// Build filter for all keys
	function BuildKeyFilter() {
		global $objForm;
		$sWrkFilter = "";

		// Update row index and get row key
		$rowindex = 1;
		$objForm->Index = $rowindex;
		$sThisKey = strval($objForm->GetValue($this->FormKeyName));
		while ($sThisKey <> "") {
			if ($this->SetupKeyValues($sThisKey)) {
				$sFilter = $this->KeyFilter();
				if ($sWrkFilter <> "") $sWrkFilter .= " OR ";
				$sWrkFilter .= $sFilter;
			} else {
				$sWrkFilter = "0=1";
				break;
			}

			// Update row index and get row key
			$rowindex++; // Next row
			$objForm->Index = $rowindex;
			$sThisKey = strval($objForm->GetValue($this->FormKeyName));
		}
		return $sWrkFilter;
	}

	// Set up key values
	function SetupKeyValues($key) {
		$arrKeyFlds = explode($GLOBALS["EW_COMPOSITE_KEY_SEPARATOR"], $key);
		if (count($arrKeyFlds) >= 1) {
			$this->id->setFormValue($arrKeyFlds[0]);
			if (!is_numeric($this->id->FormValue))
				return FALSE;
		}
		return TRUE;
	}

	// Get list of filters
	function GetFilterList() {

		// Initialize
		$sFilterList = "";
		$sFilterList = ew_Concat($sFilterList, $this->id->AdvancedSearch->ToJSON(), ","); // Field id
		$sFilterList = ew_Concat($sFilterList, $this->core_systemID->AdvancedSearch->ToJSON(), ","); // Field core_systemID
		$sFilterList = ew_Concat($sFilterList, $this->core_pageID->AdvancedSearch->ToJSON(), ","); // Field core_pageID
		$sFilterList = ew_Concat($sFilterList, $this->core_page_partID->AdvancedSearch->ToJSON(), ","); // Field core_page_partID
		$sFilterList = ew_Concat($sFilterList, $this->core_content_typeID->AdvancedSearch->ToJSON(), ","); // Field core_content_typeID
		$sFilterList = ew_Concat($sFilterList, $this->contentName->AdvancedSearch->ToJSON(), ","); // Field contentName
		$sFilterList = ew_Concat($sFilterList, $this->contentLabel->AdvancedSearch->ToJSON(), ","); // Field contentLabel
		$sFilterList = ew_Concat($sFilterList, $this->contentText->AdvancedSearch->ToJSON(), ","); // Field contentText
		$sFilterList = ew_Concat($sFilterList, $this->contentHtml->AdvancedSearch->ToJSON(), ","); // Field contentHtml
		$sFilterList = ew_Concat($sFilterList, $this->contentImage->AdvancedSearch->ToJSON(), ","); // Field contentImage
		$sFilterList = ew_Concat($sFilterList, $this->imageWidth->AdvancedSearch->ToJSON(), ","); // Field imageWidth
		$sFilterList = ew_Concat($sFilterList, $this->imageHeight->AdvancedSearch->ToJSON(), ","); // Field imageHeight
		$sFilterList = ew_Concat($sFilterList, $this->contentModalImage->AdvancedSearch->ToJSON(), ","); // Field contentModalImage
		$sFilterList = ew_Concat($sFilterList, $this->imageWidthModal->AdvancedSearch->ToJSON(), ","); // Field imageWidthModal
		$sFilterList = ew_Concat($sFilterList, $this->imageHeightModal->AdvancedSearch->ToJSON(), ","); // Field imageHeightModal
		$sFilterList = ew_Concat($sFilterList, $this->contentFile->AdvancedSearch->ToJSON(), ","); // Field contentFile
		$sFilterList = ew_Concat($sFilterList, $this->contentLink->AdvancedSearch->ToJSON(), ","); // Field contentLink
		$sFilterList = ew_Concat($sFilterList, $this->description->AdvancedSearch->ToJSON(), ","); // Field description
		$sFilterList = ew_Concat($sFilterList, $this->subContent->AdvancedSearch->ToJSON(), ","); // Field subContent
		$sFilterList = ew_Concat($sFilterList, $this->core_contentID->AdvancedSearch->ToJSON(), ","); // Field core_contentID
		$sFilterList = ew_Concat($sFilterList, $this->sequenceOrder->AdvancedSearch->ToJSON(), ","); // Field sequenceOrder
		$sFilterList = ew_Concat($sFilterList, $this->core_languageID->AdvancedSearch->ToJSON(), ","); // Field core_languageID
		$sFilterList = ew_Concat($sFilterList, $this->core_statusID->AdvancedSearch->ToJSON(), ","); // Field core_statusID
		if ($this->BasicSearch->Keyword <> "") {
			$sWrk = "\"" . EW_TABLE_BASIC_SEARCH . "\":\"" . ew_JsEncode2($this->BasicSearch->Keyword) . "\",\"" . EW_TABLE_BASIC_SEARCH_TYPE . "\":\"" . ew_JsEncode2($this->BasicSearch->Type) . "\"";
			$sFilterList = ew_Concat($sFilterList, $sWrk, ",");
		}

		// Return filter list in json
		return ($sFilterList <> "") ? "{" . $sFilterList . "}" : "null";
	}

	// Restore list of filters
	function RestoreFilterList() {

		// Return if not reset filter
		if (@$_POST["cmd"] <> "resetfilter")
			return FALSE;
		$filter = json_decode(ew_StripSlashes(@$_POST["filter"]), TRUE);
		$this->Command = "search";

		// Field id
		$this->id->AdvancedSearch->SearchValue = @$filter["x_id"];
		$this->id->AdvancedSearch->SearchOperator = @$filter["z_id"];
		$this->id->AdvancedSearch->SearchCondition = @$filter["v_id"];
		$this->id->AdvancedSearch->SearchValue2 = @$filter["y_id"];
		$this->id->AdvancedSearch->SearchOperator2 = @$filter["w_id"];
		$this->id->AdvancedSearch->Save();

		// Field core_systemID
		$this->core_systemID->AdvancedSearch->SearchValue = @$filter["x_core_systemID"];
		$this->core_systemID->AdvancedSearch->SearchOperator = @$filter["z_core_systemID"];
		$this->core_systemID->AdvancedSearch->SearchCondition = @$filter["v_core_systemID"];
		$this->core_systemID->AdvancedSearch->SearchValue2 = @$filter["y_core_systemID"];
		$this->core_systemID->AdvancedSearch->SearchOperator2 = @$filter["w_core_systemID"];
		$this->core_systemID->AdvancedSearch->Save();

		// Field core_pageID
		$this->core_pageID->AdvancedSearch->SearchValue = @$filter["x_core_pageID"];
		$this->core_pageID->AdvancedSearch->SearchOperator = @$filter["z_core_pageID"];
		$this->core_pageID->AdvancedSearch->SearchCondition = @$filter["v_core_pageID"];
		$this->core_pageID->AdvancedSearch->SearchValue2 = @$filter["y_core_pageID"];
		$this->core_pageID->AdvancedSearch->SearchOperator2 = @$filter["w_core_pageID"];
		$this->core_pageID->AdvancedSearch->Save();

		// Field core_page_partID
		$this->core_page_partID->AdvancedSearch->SearchValue = @$filter["x_core_page_partID"];
		$this->core_page_partID->AdvancedSearch->SearchOperator = @$filter["z_core_page_partID"];
		$this->core_page_partID->AdvancedSearch->SearchCondition = @$filter["v_core_page_partID"];
		$this->core_page_partID->AdvancedSearch->SearchValue2 = @$filter["y_core_page_partID"];
		$this->core_page_partID->AdvancedSearch->SearchOperator2 = @$filter["w_core_page_partID"];
		$this->core_page_partID->AdvancedSearch->Save();

		// Field core_content_typeID
		$this->core_content_typeID->AdvancedSearch->SearchValue = @$filter["x_core_content_typeID"];
		$this->core_content_typeID->AdvancedSearch->SearchOperator = @$filter["z_core_content_typeID"];
		$this->core_content_typeID->AdvancedSearch->SearchCondition = @$filter["v_core_content_typeID"];
		$this->core_content_typeID->AdvancedSearch->SearchValue2 = @$filter["y_core_content_typeID"];
		$this->core_content_typeID->AdvancedSearch->SearchOperator2 = @$filter["w_core_content_typeID"];
		$this->core_content_typeID->AdvancedSearch->Save();

		// Field contentName
		$this->contentName->AdvancedSearch->SearchValue = @$filter["x_contentName"];
		$this->contentName->AdvancedSearch->SearchOperator = @$filter["z_contentName"];
		$this->contentName->AdvancedSearch->SearchCondition = @$filter["v_contentName"];
		$this->contentName->AdvancedSearch->SearchValue2 = @$filter["y_contentName"];
		$this->contentName->AdvancedSearch->SearchOperator2 = @$filter["w_contentName"];
		$this->contentName->AdvancedSearch->Save();

		// Field contentLabel
		$this->contentLabel->AdvancedSearch->SearchValue = @$filter["x_contentLabel"];
		$this->contentLabel->AdvancedSearch->SearchOperator = @$filter["z_contentLabel"];
		$this->contentLabel->AdvancedSearch->SearchCondition = @$filter["v_contentLabel"];
		$this->contentLabel->AdvancedSearch->SearchValue2 = @$filter["y_contentLabel"];
		$this->contentLabel->AdvancedSearch->SearchOperator2 = @$filter["w_contentLabel"];
		$this->contentLabel->AdvancedSearch->Save();

		// Field contentText
		$this->contentText->AdvancedSearch->SearchValue = @$filter["x_contentText"];
		$this->contentText->AdvancedSearch->SearchOperator = @$filter["z_contentText"];
		$this->contentText->AdvancedSearch->SearchCondition = @$filter["v_contentText"];
		$this->contentText->AdvancedSearch->SearchValue2 = @$filter["y_contentText"];
		$this->contentText->AdvancedSearch->SearchOperator2 = @$filter["w_contentText"];
		$this->contentText->AdvancedSearch->Save();

		// Field contentHtml
		$this->contentHtml->AdvancedSearch->SearchValue = @$filter["x_contentHtml"];
		$this->contentHtml->AdvancedSearch->SearchOperator = @$filter["z_contentHtml"];
		$this->contentHtml->AdvancedSearch->SearchCondition = @$filter["v_contentHtml"];
		$this->contentHtml->AdvancedSearch->SearchValue2 = @$filter["y_contentHtml"];
		$this->contentHtml->AdvancedSearch->SearchOperator2 = @$filter["w_contentHtml"];
		$this->contentHtml->AdvancedSearch->Save();

		// Field contentImage
		$this->contentImage->AdvancedSearch->SearchValue = @$filter["x_contentImage"];
		$this->contentImage->AdvancedSearch->SearchOperator = @$filter["z_contentImage"];
		$this->contentImage->AdvancedSearch->SearchCondition = @$filter["v_contentImage"];
		$this->contentImage->AdvancedSearch->SearchValue2 = @$filter["y_contentImage"];
		$this->contentImage->AdvancedSearch->SearchOperator2 = @$filter["w_contentImage"];
		$this->contentImage->AdvancedSearch->Save();

		// Field imageWidth
		$this->imageWidth->AdvancedSearch->SearchValue = @$filter["x_imageWidth"];
		$this->imageWidth->AdvancedSearch->SearchOperator = @$filter["z_imageWidth"];
		$this->imageWidth->AdvancedSearch->SearchCondition = @$filter["v_imageWidth"];
		$this->imageWidth->AdvancedSearch->SearchValue2 = @$filter["y_imageWidth"];
		$this->imageWidth->AdvancedSearch->SearchOperator2 = @$filter["w_imageWidth"];
		$this->imageWidth->AdvancedSearch->Save();

		// Field imageHeight
		$this->imageHeight->AdvancedSearch->SearchValue = @$filter["x_imageHeight"];
		$this->imageHeight->AdvancedSearch->SearchOperator = @$filter["z_imageHeight"];
		$this->imageHeight->AdvancedSearch->SearchCondition = @$filter["v_imageHeight"];
		$this->imageHeight->AdvancedSearch->SearchValue2 = @$filter["y_imageHeight"];
		$this->imageHeight->AdvancedSearch->SearchOperator2 = @$filter["w_imageHeight"];
		$this->imageHeight->AdvancedSearch->Save();

		// Field contentModalImage
		$this->contentModalImage->AdvancedSearch->SearchValue = @$filter["x_contentModalImage"];
		$this->contentModalImage->AdvancedSearch->SearchOperator = @$filter["z_contentModalImage"];
		$this->contentModalImage->AdvancedSearch->SearchCondition = @$filter["v_contentModalImage"];
		$this->contentModalImage->AdvancedSearch->SearchValue2 = @$filter["y_contentModalImage"];
		$this->contentModalImage->AdvancedSearch->SearchOperator2 = @$filter["w_contentModalImage"];
		$this->contentModalImage->AdvancedSearch->Save();

		// Field imageWidthModal
		$this->imageWidthModal->AdvancedSearch->SearchValue = @$filter["x_imageWidthModal"];
		$this->imageWidthModal->AdvancedSearch->SearchOperator = @$filter["z_imageWidthModal"];
		$this->imageWidthModal->AdvancedSearch->SearchCondition = @$filter["v_imageWidthModal"];
		$this->imageWidthModal->AdvancedSearch->SearchValue2 = @$filter["y_imageWidthModal"];
		$this->imageWidthModal->AdvancedSearch->SearchOperator2 = @$filter["w_imageWidthModal"];
		$this->imageWidthModal->AdvancedSearch->Save();

		// Field imageHeightModal
		$this->imageHeightModal->AdvancedSearch->SearchValue = @$filter["x_imageHeightModal"];
		$this->imageHeightModal->AdvancedSearch->SearchOperator = @$filter["z_imageHeightModal"];
		$this->imageHeightModal->AdvancedSearch->SearchCondition = @$filter["v_imageHeightModal"];
		$this->imageHeightModal->AdvancedSearch->SearchValue2 = @$filter["y_imageHeightModal"];
		$this->imageHeightModal->AdvancedSearch->SearchOperator2 = @$filter["w_imageHeightModal"];
		$this->imageHeightModal->AdvancedSearch->Save();

		// Field contentFile
		$this->contentFile->AdvancedSearch->SearchValue = @$filter["x_contentFile"];
		$this->contentFile->AdvancedSearch->SearchOperator = @$filter["z_contentFile"];
		$this->contentFile->AdvancedSearch->SearchCondition = @$filter["v_contentFile"];
		$this->contentFile->AdvancedSearch->SearchValue2 = @$filter["y_contentFile"];
		$this->contentFile->AdvancedSearch->SearchOperator2 = @$filter["w_contentFile"];
		$this->contentFile->AdvancedSearch->Save();

		// Field contentLink
		$this->contentLink->AdvancedSearch->SearchValue = @$filter["x_contentLink"];
		$this->contentLink->AdvancedSearch->SearchOperator = @$filter["z_contentLink"];
		$this->contentLink->AdvancedSearch->SearchCondition = @$filter["v_contentLink"];
		$this->contentLink->AdvancedSearch->SearchValue2 = @$filter["y_contentLink"];
		$this->contentLink->AdvancedSearch->SearchOperator2 = @$filter["w_contentLink"];
		$this->contentLink->AdvancedSearch->Save();

		// Field description
		$this->description->AdvancedSearch->SearchValue = @$filter["x_description"];
		$this->description->AdvancedSearch->SearchOperator = @$filter["z_description"];
		$this->description->AdvancedSearch->SearchCondition = @$filter["v_description"];
		$this->description->AdvancedSearch->SearchValue2 = @$filter["y_description"];
		$this->description->AdvancedSearch->SearchOperator2 = @$filter["w_description"];
		$this->description->AdvancedSearch->Save();

		// Field subContent
		$this->subContent->AdvancedSearch->SearchValue = @$filter["x_subContent"];
		$this->subContent->AdvancedSearch->SearchOperator = @$filter["z_subContent"];
		$this->subContent->AdvancedSearch->SearchCondition = @$filter["v_subContent"];
		$this->subContent->AdvancedSearch->SearchValue2 = @$filter["y_subContent"];
		$this->subContent->AdvancedSearch->SearchOperator2 = @$filter["w_subContent"];
		$this->subContent->AdvancedSearch->Save();

		// Field core_contentID
		$this->core_contentID->AdvancedSearch->SearchValue = @$filter["x_core_contentID"];
		$this->core_contentID->AdvancedSearch->SearchOperator = @$filter["z_core_contentID"];
		$this->core_contentID->AdvancedSearch->SearchCondition = @$filter["v_core_contentID"];
		$this->core_contentID->AdvancedSearch->SearchValue2 = @$filter["y_core_contentID"];
		$this->core_contentID->AdvancedSearch->SearchOperator2 = @$filter["w_core_contentID"];
		$this->core_contentID->AdvancedSearch->Save();

		// Field sequenceOrder
		$this->sequenceOrder->AdvancedSearch->SearchValue = @$filter["x_sequenceOrder"];
		$this->sequenceOrder->AdvancedSearch->SearchOperator = @$filter["z_sequenceOrder"];
		$this->sequenceOrder->AdvancedSearch->SearchCondition = @$filter["v_sequenceOrder"];
		$this->sequenceOrder->AdvancedSearch->SearchValue2 = @$filter["y_sequenceOrder"];
		$this->sequenceOrder->AdvancedSearch->SearchOperator2 = @$filter["w_sequenceOrder"];
		$this->sequenceOrder->AdvancedSearch->Save();

		// Field core_languageID
		$this->core_languageID->AdvancedSearch->SearchValue = @$filter["x_core_languageID"];
		$this->core_languageID->AdvancedSearch->SearchOperator = @$filter["z_core_languageID"];
		$this->core_languageID->AdvancedSearch->SearchCondition = @$filter["v_core_languageID"];
		$this->core_languageID->AdvancedSearch->SearchValue2 = @$filter["y_core_languageID"];
		$this->core_languageID->AdvancedSearch->SearchOperator2 = @$filter["w_core_languageID"];
		$this->core_languageID->AdvancedSearch->Save();

		// Field core_statusID
		$this->core_statusID->AdvancedSearch->SearchValue = @$filter["x_core_statusID"];
		$this->core_statusID->AdvancedSearch->SearchOperator = @$filter["z_core_statusID"];
		$this->core_statusID->AdvancedSearch->SearchCondition = @$filter["v_core_statusID"];
		$this->core_statusID->AdvancedSearch->SearchValue2 = @$filter["y_core_statusID"];
		$this->core_statusID->AdvancedSearch->SearchOperator2 = @$filter["w_core_statusID"];
		$this->core_statusID->AdvancedSearch->Save();
		$this->BasicSearch->setKeyword(@$filter[EW_TABLE_BASIC_SEARCH]);
		$this->BasicSearch->setType(@$filter[EW_TABLE_BASIC_SEARCH_TYPE]);
	}

	// Advanced search WHERE clause based on QueryString
	function AdvancedSearchWhere($Default = FALSE) {
		global $Security;
		$sWhere = "";
		if (!$Security->CanSearch()) return "";
		$this->BuildSearchSql($sWhere, $this->id, $Default, FALSE); // id
		$this->BuildSearchSql($sWhere, $this->core_systemID, $Default, FALSE); // core_systemID
		$this->BuildSearchSql($sWhere, $this->core_pageID, $Default, FALSE); // core_pageID
		$this->BuildSearchSql($sWhere, $this->core_page_partID, $Default, FALSE); // core_page_partID
		$this->BuildSearchSql($sWhere, $this->core_content_typeID, $Default, FALSE); // core_content_typeID
		$this->BuildSearchSql($sWhere, $this->contentName, $Default, FALSE); // contentName
		$this->BuildSearchSql($sWhere, $this->contentLabel, $Default, FALSE); // contentLabel
		$this->BuildSearchSql($sWhere, $this->contentText, $Default, FALSE); // contentText
		$this->BuildSearchSql($sWhere, $this->contentHtml, $Default, FALSE); // contentHtml
		$this->BuildSearchSql($sWhere, $this->contentImage, $Default, FALSE); // contentImage
		$this->BuildSearchSql($sWhere, $this->imageWidth, $Default, FALSE); // imageWidth
		$this->BuildSearchSql($sWhere, $this->imageHeight, $Default, FALSE); // imageHeight
		$this->BuildSearchSql($sWhere, $this->contentModalImage, $Default, FALSE); // contentModalImage
		$this->BuildSearchSql($sWhere, $this->imageWidthModal, $Default, FALSE); // imageWidthModal
		$this->BuildSearchSql($sWhere, $this->imageHeightModal, $Default, FALSE); // imageHeightModal
		$this->BuildSearchSql($sWhere, $this->contentFile, $Default, FALSE); // contentFile
		$this->BuildSearchSql($sWhere, $this->contentLink, $Default, FALSE); // contentLink
		$this->BuildSearchSql($sWhere, $this->description, $Default, FALSE); // description
		$this->BuildSearchSql($sWhere, $this->subContent, $Default, FALSE); // subContent
		$this->BuildSearchSql($sWhere, $this->core_contentID, $Default, FALSE); // core_contentID
		$this->BuildSearchSql($sWhere, $this->sequenceOrder, $Default, FALSE); // sequenceOrder
		$this->BuildSearchSql($sWhere, $this->core_languageID, $Default, FALSE); // core_languageID
		$this->BuildSearchSql($sWhere, $this->core_statusID, $Default, FALSE); // core_statusID

		// Set up search parm
		if (!$Default && $sWhere <> "") {
			$this->Command = "search";
		}
		if (!$Default && $this->Command == "search") {
			$this->id->AdvancedSearch->Save(); // id
			$this->core_systemID->AdvancedSearch->Save(); // core_systemID
			$this->core_pageID->AdvancedSearch->Save(); // core_pageID
			$this->core_page_partID->AdvancedSearch->Save(); // core_page_partID
			$this->core_content_typeID->AdvancedSearch->Save(); // core_content_typeID
			$this->contentName->AdvancedSearch->Save(); // contentName
			$this->contentLabel->AdvancedSearch->Save(); // contentLabel
			$this->contentText->AdvancedSearch->Save(); // contentText
			$this->contentHtml->AdvancedSearch->Save(); // contentHtml
			$this->contentImage->AdvancedSearch->Save(); // contentImage
			$this->imageWidth->AdvancedSearch->Save(); // imageWidth
			$this->imageHeight->AdvancedSearch->Save(); // imageHeight
			$this->contentModalImage->AdvancedSearch->Save(); // contentModalImage
			$this->imageWidthModal->AdvancedSearch->Save(); // imageWidthModal
			$this->imageHeightModal->AdvancedSearch->Save(); // imageHeightModal
			$this->contentFile->AdvancedSearch->Save(); // contentFile
			$this->contentLink->AdvancedSearch->Save(); // contentLink
			$this->description->AdvancedSearch->Save(); // description
			$this->subContent->AdvancedSearch->Save(); // subContent
			$this->core_contentID->AdvancedSearch->Save(); // core_contentID
			$this->sequenceOrder->AdvancedSearch->Save(); // sequenceOrder
			$this->core_languageID->AdvancedSearch->Save(); // core_languageID
			$this->core_statusID->AdvancedSearch->Save(); // core_statusID
		}
		return $sWhere;
	}

	// Build search SQL
	function BuildSearchSql(&$Where, &$Fld, $Default, $MultiValue) {
		$FldParm = substr($Fld->FldVar, 2);
		$FldVal = ($Default) ? $Fld->AdvancedSearch->SearchValueDefault : $Fld->AdvancedSearch->SearchValue; // @$_GET["x_$FldParm"]
		$FldOpr = ($Default) ? $Fld->AdvancedSearch->SearchOperatorDefault : $Fld->AdvancedSearch->SearchOperator; // @$_GET["z_$FldParm"]
		$FldCond = ($Default) ? $Fld->AdvancedSearch->SearchConditionDefault : $Fld->AdvancedSearch->SearchCondition; // @$_GET["v_$FldParm"]
		$FldVal2 = ($Default) ? $Fld->AdvancedSearch->SearchValue2Default : $Fld->AdvancedSearch->SearchValue2; // @$_GET["y_$FldParm"]
		$FldOpr2 = ($Default) ? $Fld->AdvancedSearch->SearchOperator2Default : $Fld->AdvancedSearch->SearchOperator2; // @$_GET["w_$FldParm"]
		$sWrk = "";

		//$FldVal = ew_StripSlashes($FldVal);
		if (is_array($FldVal)) $FldVal = implode(",", $FldVal);

		//$FldVal2 = ew_StripSlashes($FldVal2);
		if (is_array($FldVal2)) $FldVal2 = implode(",", $FldVal2);
		$FldOpr = strtoupper(trim($FldOpr));
		if ($FldOpr == "") $FldOpr = "=";
		$FldOpr2 = strtoupper(trim($FldOpr2));
		if ($FldOpr2 == "") $FldOpr2 = "=";
		if (EW_SEARCH_MULTI_VALUE_OPTION == 1 || $FldOpr <> "LIKE" ||
			($FldOpr2 <> "LIKE" && $FldVal2 <> ""))
			$MultiValue = FALSE;
		if ($MultiValue) {
			$sWrk1 = ($FldVal <> "") ? ew_GetMultiSearchSql($Fld, $FldOpr, $FldVal, $this->DBID) : ""; // Field value 1
			$sWrk2 = ($FldVal2 <> "") ? ew_GetMultiSearchSql($Fld, $FldOpr2, $FldVal2, $this->DBID) : ""; // Field value 2
			$sWrk = $sWrk1; // Build final SQL
			if ($sWrk2 <> "")
				$sWrk = ($sWrk <> "") ? "($sWrk) $FldCond ($sWrk2)" : $sWrk2;
		} else {
			$FldVal = $this->ConvertSearchValue($Fld, $FldVal);
			$FldVal2 = $this->ConvertSearchValue($Fld, $FldVal2);
			$sWrk = ew_GetSearchSql($Fld, $FldVal, $FldOpr, $FldCond, $FldVal2, $FldOpr2, $this->DBID);
		}
		ew_AddFilter($Where, $sWrk);
	}

	// Convert search value
	function ConvertSearchValue(&$Fld, $FldVal) {
		if ($FldVal == EW_NULL_VALUE || $FldVal == EW_NOT_NULL_VALUE)
			return $FldVal;
		$Value = $FldVal;
		if ($Fld->FldDataType == EW_DATATYPE_BOOLEAN) {
			if ($FldVal <> "") $Value = ($FldVal == "1" || strtolower(strval($FldVal)) == "y" || strtolower(strval($FldVal)) == "t") ? $Fld->TrueValue : $Fld->FalseValue;
		} elseif ($Fld->FldDataType == EW_DATATYPE_DATE) {
			if ($FldVal <> "") $Value = ew_UnFormatDateTime($FldVal, $Fld->FldDateTimeFormat);
		}
		return $Value;
	}

	// Return basic search SQL
	function BasicSearchSQL($arKeywords, $type) {
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $this->contentName, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->contentLabel, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->contentText, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->contentHtml, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->contentImage, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->contentModalImage, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->contentFile, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->contentLink, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->description, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->core_languageID, $arKeywords, $type);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSql(&$Where, &$Fld, $arKeywords, $type) {
		$sDefCond = ($type == "OR") ? "OR" : "AND";
		$arSQL = array(); // Array for SQL parts
		$arCond = array(); // Array for search conditions
		$cnt = count($arKeywords);
		$j = 0; // Number of SQL parts
		for ($i = 0; $i < $cnt; $i++) {
			$Keyword = $arKeywords[$i];
			$Keyword = trim($Keyword);
			if (EW_BASIC_SEARCH_IGNORE_PATTERN <> "") {
				$Keyword = preg_replace(EW_BASIC_SEARCH_IGNORE_PATTERN, "\\", $Keyword);
				$ar = explode("\\", $Keyword);
			} else {
				$ar = array($Keyword);
			}
			foreach ($ar as $Keyword) {
				if ($Keyword <> "") {
					$sWrk = "";
					if ($Keyword == "OR" && $type == "") {
						if ($j > 0)
							$arCond[$j-1] = "OR";
					} elseif ($Keyword == EW_NULL_VALUE) {
						$sWrk = $Fld->FldExpression . " IS NULL";
					} elseif ($Keyword == EW_NOT_NULL_VALUE) {
						$sWrk = $Fld->FldExpression . " IS NOT NULL";
					} elseif ($Fld->FldIsVirtual && $Fld->FldVirtualSearch) {
						$sWrk = $Fld->FldVirtualExpression . ew_Like(ew_QuotedValue("%" . $Keyword . "%", EW_DATATYPE_STRING, $this->DBID), $this->DBID);
					} elseif ($Fld->FldDataType != EW_DATATYPE_NUMBER || is_numeric($Keyword)) {
						$sWrk = $Fld->FldBasicSearchExpression . ew_Like(ew_QuotedValue("%" . $Keyword . "%", EW_DATATYPE_STRING, $this->DBID), $this->DBID);
					}
					if ($sWrk <> "") {
						$arSQL[$j] = $sWrk;
						$arCond[$j] = $sDefCond;
						$j += 1;
					}
				}
			}
		}
		$cnt = count($arSQL);
		$bQuoted = FALSE;
		$sSql = "";
		if ($cnt > 0) {
			for ($i = 0; $i < $cnt-1; $i++) {
				if ($arCond[$i] == "OR") {
					if (!$bQuoted) $sSql .= "(";
					$bQuoted = TRUE;
				}
				$sSql .= $arSQL[$i];
				if ($bQuoted && $arCond[$i] <> "OR") {
					$sSql .= ")";
					$bQuoted = FALSE;
				}
				$sSql .= " " . $arCond[$i] . " ";
			}
			$sSql .= $arSQL[$cnt-1];
			if ($bQuoted)
				$sSql .= ")";
		}
		if ($sSql <> "") {
			if ($Where <> "") $Where .= " OR ";
			$Where .=  "(" . $sSql . ")";
		}
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere($Default = FALSE) {
		global $Security;
		$sSearchStr = "";
		if (!$Security->CanSearch()) return "";
		$sSearchKeyword = ($Default) ? $this->BasicSearch->KeywordDefault : $this->BasicSearch->Keyword;
		$sSearchType = ($Default) ? $this->BasicSearch->TypeDefault : $this->BasicSearch->Type;
		if ($sSearchKeyword <> "") {
			$sSearch = trim($sSearchKeyword);
			if ($sSearchType <> "=") {
				$ar = array();

				// Match quoted keywords (i.e.: "...")
				if (preg_match_all('/"([^"]*)"/i', $sSearch, $matches, PREG_SET_ORDER)) {
					foreach ($matches as $match) {
						$p = strpos($sSearch, $match[0]);
						$str = substr($sSearch, 0, $p);
						$sSearch = substr($sSearch, $p + strlen($match[0]));
						if (strlen(trim($str)) > 0)
							$ar = array_merge($ar, explode(" ", trim($str)));
						$ar[] = $match[1]; // Save quoted keyword
					}
				}

				// Match individual keywords
				if (strlen(trim($sSearch)) > 0)
					$ar = array_merge($ar, explode(" ", trim($sSearch)));

				// Search keyword in any fields
				if (($sSearchType == "OR" || $sSearchType == "AND") && $this->BasicSearch->BasicSearchAnyFields) {
					foreach ($ar as $sKeyword) {
						if ($sKeyword <> "") {
							if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
							$sSearchStr .= "(" . $this->BasicSearchSQL(array($sKeyword), $sSearchType) . ")";
						}
					}
				} else {
					$sSearchStr = $this->BasicSearchSQL($ar, $sSearchType);
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL(array($sSearch), $sSearchType);
			}
			if (!$Default) $this->Command = "search";
		}
		if (!$Default && $this->Command == "search") {
			$this->BasicSearch->setKeyword($sSearchKeyword);
			$this->BasicSearch->setType($sSearchType);
		}
		return $sSearchStr;
	}

	// Check if search parm exists
	function CheckSearchParms() {

		// Check basic search
		if ($this->BasicSearch->IssetSession())
			return TRUE;
		if ($this->id->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->core_systemID->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->core_pageID->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->core_page_partID->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->core_content_typeID->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->contentName->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->contentLabel->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->contentText->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->contentHtml->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->contentImage->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->imageWidth->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->imageHeight->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->contentModalImage->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->imageWidthModal->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->imageHeightModal->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->contentFile->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->contentLink->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->description->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->subContent->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->core_contentID->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->sequenceOrder->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->core_languageID->AdvancedSearch->IssetSession())
			return TRUE;
		if ($this->core_statusID->AdvancedSearch->IssetSession())
			return TRUE;
		return FALSE;
	}

	// Clear all search parameters
	function ResetSearchParms() {

		// Clear search WHERE clause
		$this->SearchWhere = "";
		$this->setSearchWhere($this->SearchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();

		// Clear advanced search parameters
		$this->ResetAdvancedSearchParms();
	}

	// Load advanced search default values
	function LoadAdvancedSearchDefault() {
		return FALSE;
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		$this->BasicSearch->UnsetSession();
	}

	// Clear all advanced search parameters
	function ResetAdvancedSearchParms() {
		$this->id->AdvancedSearch->UnsetSession();
		$this->core_systemID->AdvancedSearch->UnsetSession();
		$this->core_pageID->AdvancedSearch->UnsetSession();
		$this->core_page_partID->AdvancedSearch->UnsetSession();
		$this->core_content_typeID->AdvancedSearch->UnsetSession();
		$this->contentName->AdvancedSearch->UnsetSession();
		$this->contentLabel->AdvancedSearch->UnsetSession();
		$this->contentText->AdvancedSearch->UnsetSession();
		$this->contentHtml->AdvancedSearch->UnsetSession();
		$this->contentImage->AdvancedSearch->UnsetSession();
		$this->imageWidth->AdvancedSearch->UnsetSession();
		$this->imageHeight->AdvancedSearch->UnsetSession();
		$this->contentModalImage->AdvancedSearch->UnsetSession();
		$this->imageWidthModal->AdvancedSearch->UnsetSession();
		$this->imageHeightModal->AdvancedSearch->UnsetSession();
		$this->contentFile->AdvancedSearch->UnsetSession();
		$this->contentLink->AdvancedSearch->UnsetSession();
		$this->description->AdvancedSearch->UnsetSession();
		$this->subContent->AdvancedSearch->UnsetSession();
		$this->core_contentID->AdvancedSearch->UnsetSession();
		$this->sequenceOrder->AdvancedSearch->UnsetSession();
		$this->core_languageID->AdvancedSearch->UnsetSession();
		$this->core_statusID->AdvancedSearch->UnsetSession();
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		$this->RestoreSearch = TRUE;

		// Restore basic search values
		$this->BasicSearch->Load();

		// Restore advanced search values
		$this->id->AdvancedSearch->Load();
		$this->core_systemID->AdvancedSearch->Load();
		$this->core_pageID->AdvancedSearch->Load();
		$this->core_page_partID->AdvancedSearch->Load();
		$this->core_content_typeID->AdvancedSearch->Load();
		$this->contentName->AdvancedSearch->Load();
		$this->contentLabel->AdvancedSearch->Load();
		$this->contentText->AdvancedSearch->Load();
		$this->contentHtml->AdvancedSearch->Load();
		$this->contentImage->AdvancedSearch->Load();
		$this->imageWidth->AdvancedSearch->Load();
		$this->imageHeight->AdvancedSearch->Load();
		$this->contentModalImage->AdvancedSearch->Load();
		$this->imageWidthModal->AdvancedSearch->Load();
		$this->imageHeightModal->AdvancedSearch->Load();
		$this->contentFile->AdvancedSearch->Load();
		$this->contentLink->AdvancedSearch->Load();
		$this->description->AdvancedSearch->Load();
		$this->subContent->AdvancedSearch->Load();
		$this->core_contentID->AdvancedSearch->Load();
		$this->sequenceOrder->AdvancedSearch->Load();
		$this->core_languageID->AdvancedSearch->Load();
		$this->core_statusID->AdvancedSearch->Load();
	}

	// Set up sort parameters
	function SetUpSortOrder() {

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$this->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$this->CurrentOrderType = @$_GET["ordertype"];
			$this->UpdateSort($this->id); // id
			$this->UpdateSort($this->core_systemID); // core_systemID
			$this->UpdateSort($this->core_pageID); // core_pageID
			$this->UpdateSort($this->core_page_partID); // core_page_partID
			$this->UpdateSort($this->core_content_typeID); // core_content_typeID
			$this->UpdateSort($this->contentName); // contentName
			$this->UpdateSort($this->contentLabel); // contentLabel
			$this->UpdateSort($this->contentImage); // contentImage
			$this->UpdateSort($this->contentModalImage); // contentModalImage
			$this->UpdateSort($this->subContent); // subContent
			$this->UpdateSort($this->core_contentID); // core_contentID
			$this->UpdateSort($this->sequenceOrder); // sequenceOrder
			$this->UpdateSort($this->core_languageID); // core_languageID
			$this->UpdateSort($this->core_statusID); // core_statusID
			$this->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		$sOrderBy = $this->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($this->getSqlOrderBy() <> "") {
				$sOrderBy = $this->getSqlOrderBy();
				$this->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// - cmd=reset (Reset search parameters)
	// - cmd=resetall (Reset search and master/detail parameters)
	// - cmd=resetsort (Reset sort parameters)
	function ResetCmd() {

		// Check if reset command
		if (substr($this->Command,0,5) == "reset") {

			// Reset search criteria
			if ($this->Command == "reset" || $this->Command == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if ($this->Command == "resetsort") {
				$sOrderBy = "";
				$this->setSessionOrderBy($sOrderBy);
				$this->id->setSort("");
				$this->core_systemID->setSort("");
				$this->core_pageID->setSort("");
				$this->core_page_partID->setSort("");
				$this->core_content_typeID->setSort("");
				$this->contentName->setSort("");
				$this->contentLabel->setSort("");
				$this->contentImage->setSort("");
				$this->contentModalImage->setSort("");
				$this->subContent->setSort("");
				$this->core_contentID->setSort("");
				$this->sequenceOrder->setSort("");
				$this->core_languageID->setSort("");
				$this->core_statusID->setSort("");
			}

			// Reset start position
			$this->StartRec = 1;
			$this->setStartRecordNumber($this->StartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $Language;

		// Add group option item
		$item = &$this->ListOptions->Add($this->ListOptions->GroupOptionName);
		$item->Body = "";
		$item->OnLeft = TRUE;
		$item->Visible = FALSE;

		// "view"
		$item = &$this->ListOptions->Add("view");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = $Security->CanView();
		$item->OnLeft = TRUE;

		// "edit"
		$item = &$this->ListOptions->Add("edit");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = $Security->CanEdit();
		$item->OnLeft = TRUE;

		// "copy"
		$item = &$this->ListOptions->Add("copy");
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = $Security->CanAdd();
		$item->OnLeft = TRUE;

		// List actions
		$item = &$this->ListOptions->Add("listactions");
		$item->CssStyle = "white-space: nowrap;";
		$item->OnLeft = TRUE;
		$item->Visible = FALSE;
		$item->ShowInButtonGroup = FALSE;
		$item->ShowInDropDown = FALSE;

		// "checkbox"
		$item = &$this->ListOptions->Add("checkbox");
		$item->Visible = $Security->CanDelete();
		$item->OnLeft = TRUE;
		$item->Header = "<input type=\"checkbox\" name=\"key\" id=\"key\" onclick=\"ew_SelectAllKey(this);\">";
		$item->MoveTo(0);
		$item->ShowInDropDown = FALSE;
		$item->ShowInButtonGroup = FALSE;

		// Drop down button for ListOptions
		$this->ListOptions->UseImageAndText = TRUE;
		$this->ListOptions->UseDropDownButton = FALSE;
		$this->ListOptions->DropDownButtonPhrase = $Language->Phrase("ButtonListOptions");
		$this->ListOptions->UseButtonGroup = TRUE;
		if ($this->ListOptions->UseButtonGroup && ew_IsMobile())
			$this->ListOptions->UseDropDownButton = TRUE;
		$this->ListOptions->ButtonClass = "btn-sm"; // Class for button group

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		$this->SetupListOptionsExt();
		$item = &$this->ListOptions->GetItem($this->ListOptions->GroupOptionName);
		$item->Visible = $this->ListOptions->GroupOptionVisible();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $objForm;
		$this->ListOptions->LoadDefault();

		// "view"
		$oListOpt = &$this->ListOptions->Items["view"];
		if ($Security->CanView())
			$oListOpt->Body = "<a class=\"ewRowLink ewView\" title=\"" . ew_HtmlTitle($Language->Phrase("ViewLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("ViewLink")) . "\" href=\"" . ew_HtmlEncode($this->ViewUrl) . "\">" . $Language->Phrase("ViewLink") . "</a>";
		else
			$oListOpt->Body = "";

		// "edit"
		$oListOpt = &$this->ListOptions->Items["edit"];
		if ($Security->CanEdit()) {
			$oListOpt->Body = "<a class=\"ewRowLink ewEdit\" title=\"" . ew_HtmlTitle($Language->Phrase("EditLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("EditLink")) . "\" href=\"" . ew_HtmlEncode($this->EditUrl) . "\">" . $Language->Phrase("EditLink") . "</a>";
		} else {
			$oListOpt->Body = "";
		}

		// "copy"
		$oListOpt = &$this->ListOptions->Items["copy"];
		if ($Security->CanAdd()) {
			$oListOpt->Body = "<a class=\"ewRowLink ewCopy\" title=\"" . ew_HtmlTitle($Language->Phrase("CopyLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("CopyLink")) . "\" href=\"" . ew_HtmlEncode($this->CopyUrl) . "\">" . $Language->Phrase("CopyLink") . "</a>";
		} else {
			$oListOpt->Body = "";
		}

		// Set up list action buttons
		$oListOpt = &$this->ListOptions->GetItem("listactions");
		if ($oListOpt) {
			$body = "";
			$links = array();
			foreach ($this->ListActions->Items as $listaction) {
				if ($listaction->Select == EW_ACTION_SINGLE && $listaction->Allow) {
					$action = $listaction->Action;
					$caption = $listaction->Caption;
					$icon = ($listaction->Icon <> "") ? "<span class=\"" . ew_HtmlEncode(str_replace(" ewIcon", "", $listaction->Icon)) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\"></span> " : "";
					$links[] = "<li><a class=\"ewAction ewListAction\" data-action=\"" . ew_HtmlEncode($action) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({key:" . $this->KeyToJson() . "}," . $listaction->ToJson(TRUE) . "));return false;\">" . $icon . $listaction->Caption . "</a></li>";
					if (count($links) == 1) // Single button
						$body = "<a class=\"ewAction ewListAction\" data-action=\"" . ew_HtmlEncode($action) . "\" title=\"" . ew_HtmlTitle($caption) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({key:" . $this->KeyToJson() . "}," . $listaction->ToJson(TRUE) . "));return false;\">" . $Language->Phrase("ListActionButton") . "</a>";
				}
			}
			if (count($links) > 1) { // More than one buttons, use dropdown
				$body = "<button class=\"dropdown-toggle btn btn-default btn-sm ewActions\" title=\"" . ew_HtmlTitle($Language->Phrase("ListActionButton")) . "\" data-toggle=\"dropdown\">" . $Language->Phrase("ListActionButton") . "<b class=\"caret\"></b></button>";
				$content = "";
				foreach ($links as $link)
					$content .= "<li>" . $link . "</li>";
				$body .= "<ul class=\"dropdown-menu" . ($oListOpt->OnLeft ? "" : " dropdown-menu-right") . "\">". $content . "</ul>";
				$body = "<div class=\"btn-group\">" . $body . "</div>";
			}
			if (count($links) > 0) {
				$oListOpt->Body = $body;
				$oListOpt->Visible = TRUE;
			}
		}

		// "checkbox"
		$oListOpt = &$this->ListOptions->Items["checkbox"];
		$oListOpt->Body = "<input type=\"checkbox\" name=\"key_m[]\" value=\"" . ew_HtmlEncode($this->id->CurrentValue) . "\" onclick='ew_ClickMultiCheckbox(event);'>";
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	// Set up other options
	function SetupOtherOptions() {
		global $Language, $Security;
		$options = &$this->OtherOptions;
		$option = $options["addedit"];

		// Add
		$item = &$option->Add("add");
		$item->Body = "<a class=\"ewAddEdit ewAdd\" title=\"" . ew_HtmlTitle($Language->Phrase("AddLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("AddLink")) . "\" href=\"" . ew_HtmlEncode($this->AddUrl) . "\">" . $Language->Phrase("AddLink") . "</a>";
		$item->Visible = ($this->AddUrl <> "" && $Security->CanAdd());
		$option = $options["action"];

		// Add multi delete
		$item = &$option->Add("multidelete");
		$item->Body = "<a class=\"ewAction ewMultiDelete\" title=\"" . ew_HtmlTitle($Language->Phrase("DeleteSelectedLink")) . "\" data-caption=\"" . ew_HtmlTitle($Language->Phrase("DeleteSelectedLink")) . "\" href=\"\" onclick=\"ew_SubmitAction(event,{f:document.fcore_contentlist,url:'" . $this->MultiDeleteUrl . "'});return false;\">" . $Language->Phrase("DeleteSelectedLink") . "</a>";
		$item->Visible = ($Security->CanDelete());

		// Set up options default
		foreach ($options as &$option) {
			$option->UseImageAndText = TRUE;
			$option->UseDropDownButton = FALSE;
			$option->UseButtonGroup = TRUE;
			$option->ButtonClass = "btn-sm"; // Class for button group
			$item = &$option->Add($option->GroupOptionName);
			$item->Body = "";
			$item->Visible = FALSE;
		}
		$options["addedit"]->DropDownButtonPhrase = $Language->Phrase("ButtonAddEdit");
		$options["detail"]->DropDownButtonPhrase = $Language->Phrase("ButtonDetails");
		$options["action"]->DropDownButtonPhrase = $Language->Phrase("ButtonActions");

		// Filter button
		$item = &$this->FilterOptions->Add("savecurrentfilter");
		$item->Body = "<a class=\"ewSaveFilter\" data-form=\"fcore_contentlistsrch\" href=\"#\">" . $Language->Phrase("SaveCurrentFilter") . "</a>";
		$item->Visible = TRUE;
		$item = &$this->FilterOptions->Add("deletefilter");
		$item->Body = "<a class=\"ewDeleteFilter\" data-form=\"fcore_contentlistsrch\" href=\"#\">" . $Language->Phrase("DeleteFilter") . "</a>";
		$item->Visible = TRUE;
		$this->FilterOptions->UseDropDownButton = TRUE;
		$this->FilterOptions->UseButtonGroup = !$this->FilterOptions->UseDropDownButton;
		$this->FilterOptions->DropDownButtonPhrase = $Language->Phrase("Filters");

		// Add group option item
		$item = &$this->FilterOptions->Add($this->FilterOptions->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;
	}

	// Render other options
	function RenderOtherOptions() {
		global $Language, $Security;
		$options = &$this->OtherOptions;
			$option = &$options["action"];

			// Set up list action buttons
			foreach ($this->ListActions->Items as $listaction) {
				if ($listaction->Select == EW_ACTION_MULTIPLE) {
					$item = &$option->Add("custom_" . $listaction->Action);
					$caption = $listaction->Caption;
					$icon = ($listaction->Icon <> "") ? "<span class=\"" . ew_HtmlEncode($listaction->Icon) . "\" data-caption=\"" . ew_HtmlEncode($caption) . "\"></span> " : $caption;
					$item->Body = "<a class=\"ewAction ewListAction\" title=\"" . ew_HtmlEncode($caption) . "\" data-caption=\"" . ew_HtmlEncode($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({f:document.fcore_contentlist}," . $listaction->ToJson(TRUE) . "));return false;\">" . $icon . "</a>";
					$item->Visible = $listaction->Allow;
				}
			}

			// Hide grid edit and other options
			if ($this->TotalRecs <= 0) {
				$option = &$options["addedit"];
				$item = &$option->GetItem("gridedit");
				if ($item) $item->Visible = FALSE;
				$option = &$options["action"];
				$option->HideAllOptions();
			}
	}

	// Process list action
	function ProcessListAction() {
		global $Language, $Security;
		$userlist = "";
		$user = "";
		$sFilter = $this->GetKeyFilter();
		$UserAction = @$_POST["useraction"];
		if ($sFilter <> "" && $UserAction <> "") {

			// Check permission first
			$ActionCaption = $UserAction;
			if (array_key_exists($UserAction, $this->ListActions->Items)) {
				$ActionCaption = $this->ListActions->Items[$UserAction]->Caption;
				if (!$this->ListActions->Items[$UserAction]->Allow) {
					$errmsg = str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionNotAllowed"));
					if (@$_POST["ajax"] == $UserAction) // Ajax
						echo "<p class=\"text-danger\">" . $errmsg . "</p>";
					else
						$this->setFailureMessage($errmsg);
					return FALSE;
				}
			}
			$this->CurrentFilter = $sFilter;
			$sSql = $this->SQL();
			$conn = &$this->Connection();
			$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
			$rs = $conn->Execute($sSql);
			$conn->raiseErrorFn = '';
			$this->CurrentAction = $UserAction;

			// Call row action event
			if ($rs && !$rs->EOF) {
				$conn->BeginTrans();
				$this->SelectedCount = $rs->RecordCount();
				$this->SelectedIndex = 0;
				while (!$rs->EOF) {
					$this->SelectedIndex++;
					$row = $rs->fields;
					$Processed = $this->Row_CustomAction($UserAction, $row);
					if (!$Processed) break;
					$rs->MoveNext();
				}
				if ($Processed) {
					$conn->CommitTrans(); // Commit the changes
					if ($this->getSuccessMessage() == "")
						$this->setSuccessMessage(str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionCompleted"))); // Set up success message
				} else {
					$conn->RollbackTrans(); // Rollback changes

					// Set up error message
					if ($this->getSuccessMessage() <> "" || $this->getFailureMessage() <> "") {

						// Use the message, do nothing
					} elseif ($this->CancelMessage <> "") {
						$this->setFailureMessage($this->CancelMessage);
						$this->CancelMessage = "";
					} else {
						$this->setFailureMessage(str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionFailed")));
					}
				}
			}
			if ($rs)
				$rs->Close();
			if (@$_POST["ajax"] == $UserAction) { // Ajax
				if ($this->getSuccessMessage() <> "") {
					echo "<p class=\"text-success\">" . $this->getSuccessMessage() . "</p>";
					$this->ClearSuccessMessage(); // Clear message
				}
				if ($this->getFailureMessage() <> "") {
					echo "<p class=\"text-danger\">" . $this->getFailureMessage() . "</p>";
					$this->ClearFailureMessage(); // Clear message
				}
				return TRUE;
			}
		}
		return FALSE; // Not ajax request
	}

	// Set up search options
	function SetupSearchOptions() {
		global $Language;
		$this->SearchOptions = new cListOptions();
		$this->SearchOptions->Tag = "div";
		$this->SearchOptions->TagClassName = "ewSearchOption";

		// Search button
		$item = &$this->SearchOptions->Add("searchtoggle");
		$SearchToggleClass = ($this->SearchWhere <> "") ? " active" : " active";
		$item->Body = "<button type=\"button\" class=\"btn btn-default ewSearchToggle" . $SearchToggleClass . "\" title=\"" . $Language->Phrase("SearchPanel") . "\" data-caption=\"" . $Language->Phrase("SearchPanel") . "\" data-toggle=\"button\" data-form=\"fcore_contentlistsrch\">" . $Language->Phrase("SearchBtn") . "</button>";
		$item->Visible = TRUE;

		// Show all button
		$item = &$this->SearchOptions->Add("showall");
		$item->Body = "<a class=\"btn btn-default ewShowAll\" title=\"" . $Language->Phrase("ShowAll") . "\" data-caption=\"" . $Language->Phrase("ShowAll") . "\" href=\"" . $this->PageUrl() . "cmd=reset\">" . $Language->Phrase("ShowAllBtn") . "</a>";
		$item->Visible = ($this->SearchWhere <> $this->DefaultSearchWhere && $this->SearchWhere <> "0=101");

		// Button group for search
		$this->SearchOptions->UseDropDownButton = FALSE;
		$this->SearchOptions->UseImageAndText = TRUE;
		$this->SearchOptions->UseButtonGroup = TRUE;
		$this->SearchOptions->DropDownButtonPhrase = $Language->Phrase("ButtonSearch");

		// Add group option item
		$item = &$this->SearchOptions->Add($this->SearchOptions->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;

		// Hide search options
		if ($this->Export <> "" || $this->CurrentAction <> "")
			$this->SearchOptions->HideAllOptions();
		global $Security;
		if (!$Security->CanSearch()) {
			$this->SearchOptions->HideAllOptions();
			$this->FilterOptions->HideAllOptions();
		}
	}

	function SetupListOptionsExt() {
		global $Security, $Language;
	}

	function RenderListOptionsExt() {
		global $Security, $Language;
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

	// Load basic search values
	function LoadBasicSearchValues() {
		$this->BasicSearch->Keyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		if ($this->BasicSearch->Keyword <> "") $this->Command = "search";
		$this->BasicSearch->Type = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load search values for validation
	function LoadSearchValues() {
		global $objForm;

		// Load search values
		// id

		$this->id->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_id"]);
		if ($this->id->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->id->AdvancedSearch->SearchOperator = @$_GET["z_id"];

		// core_systemID
		$this->core_systemID->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_core_systemID"]);
		if ($this->core_systemID->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->core_systemID->AdvancedSearch->SearchOperator = @$_GET["z_core_systemID"];

		// core_pageID
		$this->core_pageID->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_core_pageID"]);
		if ($this->core_pageID->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->core_pageID->AdvancedSearch->SearchOperator = @$_GET["z_core_pageID"];

		// core_page_partID
		$this->core_page_partID->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_core_page_partID"]);
		if ($this->core_page_partID->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->core_page_partID->AdvancedSearch->SearchOperator = @$_GET["z_core_page_partID"];

		// core_content_typeID
		$this->core_content_typeID->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_core_content_typeID"]);
		if ($this->core_content_typeID->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->core_content_typeID->AdvancedSearch->SearchOperator = @$_GET["z_core_content_typeID"];

		// contentName
		$this->contentName->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_contentName"]);
		if ($this->contentName->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->contentName->AdvancedSearch->SearchOperator = @$_GET["z_contentName"];

		// contentLabel
		$this->contentLabel->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_contentLabel"]);
		if ($this->contentLabel->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->contentLabel->AdvancedSearch->SearchOperator = @$_GET["z_contentLabel"];

		// contentText
		$this->contentText->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_contentText"]);
		if ($this->contentText->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->contentText->AdvancedSearch->SearchOperator = @$_GET["z_contentText"];

		// contentHtml
		$this->contentHtml->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_contentHtml"]);
		if ($this->contentHtml->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->contentHtml->AdvancedSearch->SearchOperator = @$_GET["z_contentHtml"];

		// contentImage
		$this->contentImage->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_contentImage"]);
		if ($this->contentImage->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->contentImage->AdvancedSearch->SearchOperator = @$_GET["z_contentImage"];

		// imageWidth
		$this->imageWidth->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_imageWidth"]);
		if ($this->imageWidth->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->imageWidth->AdvancedSearch->SearchOperator = @$_GET["z_imageWidth"];

		// imageHeight
		$this->imageHeight->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_imageHeight"]);
		if ($this->imageHeight->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->imageHeight->AdvancedSearch->SearchOperator = @$_GET["z_imageHeight"];

		// contentModalImage
		$this->contentModalImage->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_contentModalImage"]);
		if ($this->contentModalImage->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->contentModalImage->AdvancedSearch->SearchOperator = @$_GET["z_contentModalImage"];

		// imageWidthModal
		$this->imageWidthModal->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_imageWidthModal"]);
		if ($this->imageWidthModal->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->imageWidthModal->AdvancedSearch->SearchOperator = @$_GET["z_imageWidthModal"];

		// imageHeightModal
		$this->imageHeightModal->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_imageHeightModal"]);
		if ($this->imageHeightModal->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->imageHeightModal->AdvancedSearch->SearchOperator = @$_GET["z_imageHeightModal"];

		// contentFile
		$this->contentFile->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_contentFile"]);
		if ($this->contentFile->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->contentFile->AdvancedSearch->SearchOperator = @$_GET["z_contentFile"];

		// contentLink
		$this->contentLink->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_contentLink"]);
		if ($this->contentLink->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->contentLink->AdvancedSearch->SearchOperator = @$_GET["z_contentLink"];

		// description
		$this->description->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_description"]);
		if ($this->description->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->description->AdvancedSearch->SearchOperator = @$_GET["z_description"];

		// subContent
		$this->subContent->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_subContent"]);
		if ($this->subContent->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->subContent->AdvancedSearch->SearchOperator = @$_GET["z_subContent"];
		if (is_array($this->subContent->AdvancedSearch->SearchValue)) $this->subContent->AdvancedSearch->SearchValue = implode(",", $this->subContent->AdvancedSearch->SearchValue);
		if (is_array($this->subContent->AdvancedSearch->SearchValue2)) $this->subContent->AdvancedSearch->SearchValue2 = implode(",", $this->subContent->AdvancedSearch->SearchValue2);

		// core_contentID
		$this->core_contentID->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_core_contentID"]);
		if ($this->core_contentID->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->core_contentID->AdvancedSearch->SearchOperator = @$_GET["z_core_contentID"];

		// sequenceOrder
		$this->sequenceOrder->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_sequenceOrder"]);
		if ($this->sequenceOrder->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->sequenceOrder->AdvancedSearch->SearchOperator = @$_GET["z_sequenceOrder"];

		// core_languageID
		$this->core_languageID->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_core_languageID"]);
		if ($this->core_languageID->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->core_languageID->AdvancedSearch->SearchOperator = @$_GET["z_core_languageID"];

		// core_statusID
		$this->core_statusID->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_core_statusID"]);
		if ($this->core_statusID->AdvancedSearch->SearchValue <> "") $this->Command = "search";
		$this->core_statusID->AdvancedSearch->SearchOperator = @$_GET["z_core_statusID"];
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

	// Load old record
	function LoadOldRecord() {

		// Load key values from Session
		$bValidKey = TRUE;
		if (strval($this->getKey("id")) <> "")
			$this->id->CurrentValue = $this->getKey("id"); // id
		else
			$bValidKey = FALSE;

		// Load old recordset
		if ($bValidKey) {
			$this->CurrentFilter = $this->KeyFilter();
			$sSql = $this->SQL();
			$conn = &$this->Connection();
			$this->OldRecordset = ew_LoadRecordset($sSql, $conn);
			$this->LoadRowValues($this->OldRecordset); // Load row values
		} else {
			$this->OldRecordset = NULL;
		}
		return $bValidKey;
	}

	// Render row values based on field settings
	function RenderRow() {
		global $Security, $Language, $gsLanguage;

		// Initialize URLs
		$this->ViewUrl = $this->GetViewUrl();
		$this->EditUrl = $this->GetEditUrl();
		$this->InlineEditUrl = $this->GetInlineEditUrl();
		$this->CopyUrl = $this->GetCopyUrl();
		$this->InlineCopyUrl = $this->GetInlineCopyUrl();
		$this->DeleteUrl = $this->GetDeleteUrl();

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
				$this->contentImage->LinkAttrs["data-rel"] = "core_content_x" . $this->RowCnt . "_contentImage";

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
				$this->contentModalImage->LinkAttrs["data-rel"] = "core_content_x" . $this->RowCnt . "_contentModalImage";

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
		} elseif ($this->RowType == EW_ROWTYPE_SEARCH) { // Search row

			// id
			$this->id->EditAttrs["class"] = "form-control";
			$this->id->EditCustomAttributes = "";
			$this->id->EditValue = ew_HtmlEncode($this->id->AdvancedSearch->SearchValue);
			$this->id->PlaceHolder = ew_RemoveHtml($this->id->FldCaption());

			// core_systemID
			$this->core_systemID->EditAttrs["class"] = "form-control";
			$this->core_systemID->EditCustomAttributes = "";
			if (trim(strval($this->core_systemID->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_systemID->AdvancedSearch->SearchValue, EW_DATATYPE_NUMBER, "");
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
			if (trim(strval($this->core_pageID->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_pageID->AdvancedSearch->SearchValue, EW_DATATYPE_NUMBER, "");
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
			if (trim(strval($this->core_page_partID->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_page_partID->AdvancedSearch->SearchValue, EW_DATATYPE_NUMBER, "");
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
			if (trim(strval($this->core_content_typeID->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_content_typeID->AdvancedSearch->SearchValue, EW_DATATYPE_NUMBER, "");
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
			$this->contentName->EditValue = ew_HtmlEncode($this->contentName->AdvancedSearch->SearchValue);
			$this->contentName->PlaceHolder = ew_RemoveHtml($this->contentName->FldCaption());

			// contentLabel
			$this->contentLabel->EditAttrs["class"] = "form-control";
			$this->contentLabel->EditCustomAttributes = "";
			$this->contentLabel->EditValue = ew_HtmlEncode($this->contentLabel->AdvancedSearch->SearchValue);
			$this->contentLabel->PlaceHolder = ew_RemoveHtml($this->contentLabel->FldCaption());

			// contentImage
			$this->contentImage->EditAttrs["class"] = "form-control";
			$this->contentImage->EditCustomAttributes = "";
			$this->contentImage->EditValue = ew_HtmlEncode($this->contentImage->AdvancedSearch->SearchValue);
			$this->contentImage->PlaceHolder = ew_RemoveHtml($this->contentImage->FldCaption());

			// contentModalImage
			$this->contentModalImage->EditAttrs["class"] = "form-control";
			$this->contentModalImage->EditCustomAttributes = "";
			$this->contentModalImage->EditValue = ew_HtmlEncode($this->contentModalImage->AdvancedSearch->SearchValue);
			$this->contentModalImage->PlaceHolder = ew_RemoveHtml($this->contentModalImage->FldCaption());

			// subContent
			$this->subContent->EditCustomAttributes = "";
			$this->subContent->EditValue = $this->subContent->Options(FALSE);

			// core_contentID
			$this->core_contentID->EditAttrs["class"] = "form-control";
			$this->core_contentID->EditCustomAttributes = "";

			// sequenceOrder
			$this->sequenceOrder->EditAttrs["class"] = "form-control";
			$this->sequenceOrder->EditCustomAttributes = "";
			$this->sequenceOrder->EditValue = ew_HtmlEncode($this->sequenceOrder->AdvancedSearch->SearchValue);
			$this->sequenceOrder->PlaceHolder = ew_RemoveHtml($this->sequenceOrder->FldCaption());

			// core_languageID
			$this->core_languageID->EditAttrs["class"] = "form-control";
			$this->core_languageID->EditCustomAttributes = "";
			if (trim(strval($this->core_languageID->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_languageID->AdvancedSearch->SearchValue, EW_DATATYPE_STRING, "");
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
			if (trim(strval($this->core_statusID->AdvancedSearch->SearchValue)) == "") {
				$sFilterWrk = "0=1";
			} else {
				$sFilterWrk = "`id`" . ew_SearchString("=", $this->core_statusID->AdvancedSearch->SearchValue, EW_DATATYPE_NUMBER, "");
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

	// Validate search
	function ValidateSearch() {
		global $gsSearchError;

		// Initialize
		$gsSearchError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return TRUE;

		// Return validate result
		$ValidateSearch = ($gsSearchError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateSearch = $ValidateSearch && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			ew_AddMessage($gsSearchError, $sFormCustomError);
		}
		return $ValidateSearch;
	}

	// Load advanced search
	function LoadAdvancedSearch() {
		$this->id->AdvancedSearch->Load();
		$this->core_systemID->AdvancedSearch->Load();
		$this->core_pageID->AdvancedSearch->Load();
		$this->core_page_partID->AdvancedSearch->Load();
		$this->core_content_typeID->AdvancedSearch->Load();
		$this->contentName->AdvancedSearch->Load();
		$this->contentLabel->AdvancedSearch->Load();
		$this->contentText->AdvancedSearch->Load();
		$this->contentHtml->AdvancedSearch->Load();
		$this->contentImage->AdvancedSearch->Load();
		$this->imageWidth->AdvancedSearch->Load();
		$this->imageHeight->AdvancedSearch->Load();
		$this->contentModalImage->AdvancedSearch->Load();
		$this->imageWidthModal->AdvancedSearch->Load();
		$this->imageHeightModal->AdvancedSearch->Load();
		$this->contentFile->AdvancedSearch->Load();
		$this->contentLink->AdvancedSearch->Load();
		$this->description->AdvancedSearch->Load();
		$this->subContent->AdvancedSearch->Load();
		$this->core_contentID->AdvancedSearch->Load();
		$this->sequenceOrder->AdvancedSearch->Load();
		$this->core_languageID->AdvancedSearch->Load();
		$this->core_statusID->AdvancedSearch->Load();
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$url = preg_replace('/\?cmd=reset(all){0,1}$/i', '', $url); // Remove cmd=reset / cmd=resetall
		$Breadcrumb->Add("list", $this->TableVar, $url, "", $this->TableVar, TRUE);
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

	// ListOptions Load event
	function ListOptions_Load() {

		// Example:
		//$opt = &$this->ListOptions->Add("new");
		//$opt->Header = "xxx";
		//$opt->OnLeft = TRUE; // Link on left
		//$opt->MoveTo(0); // Move to first column

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example: 
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}

	// Row Custom Action event
	function Row_CustomAction($action, $row) {

		// Return FALSE to abort
		return TRUE;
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
if (!isset($core_content_list)) $core_content_list = new ccore_content_list();

// Page init
$core_content_list->Page_Init();

// Page main
$core_content_list->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$core_content_list->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "list";
var CurrentForm = fcore_contentlist = new ew_Form("fcore_contentlist", "list");
fcore_contentlist.FormKeyCountName = '<?php echo $core_content_list->FormKeyCountName ?>';

// Form_CustomValidate event
fcore_contentlist.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fcore_contentlist.ValidateRequired = true;
<?php } else { ?>
fcore_contentlist.ValidateRequired = false; 
<?php } ?>

// Dynamic selection lists
fcore_contentlist.Lists["x_core_systemID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlist.Lists["x_core_pageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlist.Lists["x_core_page_partID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlist.Lists["x_core_content_typeID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlist.Lists["x_subContent[]"] = {"LinkField":"","Ajax":false,"AutoFill":false,"DisplayFields":["","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlist.Lists["x_subContent[]"].Options = <?php echo json_encode($core_content->subContent->Options()) ?>;
fcore_contentlist.Lists["x_core_contentID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_contentLabel","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlist.Lists["x_core_languageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_id","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlist.Lists["x_core_statusID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};

// Form object for search
var CurrentSearchForm = fcore_contentlistsrch = new ew_Form("fcore_contentlistsrch");

// Validate function for search
fcore_contentlistsrch.Validate = function(fobj) {
	if (!this.ValidateRequired)
		return true; // Ignore validation
	fobj = fobj || this.Form;
	var infix = "";

	// Fire Form_CustomValidate event
	if (!this.Form_CustomValidate(fobj))
		return false;
	return true;
}

// Form_CustomValidate event
fcore_contentlistsrch.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }

// Use JavaScript validation or not
<?php if (EW_CLIENT_VALIDATE) { ?>
fcore_contentlistsrch.ValidateRequired = true; // Use JavaScript validation
<?php } else { ?>
fcore_contentlistsrch.ValidateRequired = false; // No JavaScript validation
<?php } ?>

// Dynamic selection lists
fcore_contentlistsrch.Lists["x_core_systemID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlistsrch.Lists["x_core_pageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlistsrch.Lists["x_core_page_partID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlistsrch.Lists["x_core_content_typeID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlistsrch.Lists["x_core_languageID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_id","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
fcore_contentlistsrch.Lists["x_core_statusID"] = {"LinkField":"x_id","Ajax":true,"AutoFill":false,"DisplayFields":["x_itemValue","","",""],"ParentFields":[],"ChildFields":[],"FilterFields":[],"Options":[],"Template":""};
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<div class="ewToolbar">
<?php $Breadcrumb->Render(); ?>
<?php if ($core_content_list->TotalRecs > 0 && $core_content_list->ExportOptions->Visible()) { ?>
<?php $core_content_list->ExportOptions->Render("body") ?>
<?php } ?>
<?php if ($core_content_list->SearchOptions->Visible()) { ?>
<?php $core_content_list->SearchOptions->Render("body") ?>
<?php } ?>
<?php if ($core_content_list->FilterOptions->Visible()) { ?>
<?php $core_content_list->FilterOptions->Render("body") ?>
<?php } ?>
<?php echo $Language->SelectionForm(); ?>
<div class="clearfix"></div>
</div>
<?php
	$bSelectLimit = $core_content_list->UseSelectLimit;
	if ($bSelectLimit) {
		if ($core_content_list->TotalRecs <= 0)
			$core_content_list->TotalRecs = $core_content->SelectRecordCount();
	} else {
		if (!$core_content_list->Recordset && ($core_content_list->Recordset = $core_content_list->LoadRecordset()))
			$core_content_list->TotalRecs = $core_content_list->Recordset->RecordCount();
	}
	$core_content_list->StartRec = 1;
	if ($core_content_list->DisplayRecs <= 0 || ($core_content->Export <> "" && $core_content->ExportAll)) // Display all records
		$core_content_list->DisplayRecs = $core_content_list->TotalRecs;
	if (!($core_content->Export <> "" && $core_content->ExportAll))
		$core_content_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$core_content_list->Recordset = $core_content_list->LoadRecordset($core_content_list->StartRec-1, $core_content_list->DisplayRecs);

	// Set no record found message
	if ($core_content->CurrentAction == "" && $core_content_list->TotalRecs == 0) {
		if (!$Security->CanList())
			$core_content_list->setWarningMessage($Language->Phrase("NoPermission"));
		if ($core_content_list->SearchWhere == "0=101")
			$core_content_list->setWarningMessage($Language->Phrase("EnterSearchCriteria"));
		else
			$core_content_list->setWarningMessage($Language->Phrase("NoRecord"));
	}
$core_content_list->RenderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if ($core_content->Export == "" && $core_content->CurrentAction == "") { ?>
<form name="fcore_contentlistsrch" id="fcore_contentlistsrch" class="form-inline ewForm" action="<?php echo ew_CurrentPage() ?>">
<?php $SearchPanelClass = ($core_content_list->SearchWhere <> "") ? " in" : " in"; ?>
<div id="fcore_contentlistsrch_SearchPanel" class="ewSearchPanel collapse<?php echo $SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="core_content">
	<div class="ewBasicSearch">
<?php
if ($gsSearchError == "")
	$core_content_list->LoadAdvancedSearch(); // Load advanced search

// Render for search
$core_content->RowType = EW_ROWTYPE_SEARCH;

// Render row
$core_content->ResetAttrs();
$core_content_list->RenderRow();
?>
<div id="xsr_1" class="ewRow">
<?php if ($core_content->core_systemID->Visible) { // core_systemID ?>
	<div id="xsc_core_systemID" class="ewCell form-group">
		<label for="x_core_systemID" class="ewSearchCaption ewLabel"><?php echo $core_content->core_systemID->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_core_systemID" id="z_core_systemID" value="="></span>
		<span class="ewSearchField">
<select data-table="core_content" data-field="x_core_systemID" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_systemID->DisplayValueSeparator) ? json_encode($core_content->core_systemID->DisplayValueSeparator) : $core_content->core_systemID->DisplayValueSeparator) ?>" id="x_core_systemID" name="x_core_systemID"<?php echo $core_content->core_systemID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_systemID->EditValue)) {
	$arwrk = $core_content->core_systemID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_systemID->AdvancedSearch->SearchValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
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
	</div>
<?php } ?>
</div>
<div id="xsr_2" class="ewRow">
<?php if ($core_content->core_pageID->Visible) { // core_pageID ?>
	<div id="xsc_core_pageID" class="ewCell form-group">
		<label for="x_core_pageID" class="ewSearchCaption ewLabel"><?php echo $core_content->core_pageID->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_core_pageID" id="z_core_pageID" value="="></span>
		<span class="ewSearchField">
<select data-table="core_content" data-field="x_core_pageID" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_pageID->DisplayValueSeparator) ? json_encode($core_content->core_pageID->DisplayValueSeparator) : $core_content->core_pageID->DisplayValueSeparator) ?>" id="x_core_pageID" name="x_core_pageID"<?php echo $core_content->core_pageID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_pageID->EditValue)) {
	$arwrk = $core_content->core_pageID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_pageID->AdvancedSearch->SearchValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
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
	</div>
<?php } ?>
</div>
<div id="xsr_3" class="ewRow">
<?php if ($core_content->core_page_partID->Visible) { // core_page_partID ?>
	<div id="xsc_core_page_partID" class="ewCell form-group">
		<label for="x_core_page_partID" class="ewSearchCaption ewLabel"><?php echo $core_content->core_page_partID->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_core_page_partID" id="z_core_page_partID" value="="></span>
		<span class="ewSearchField">
<select data-table="core_content" data-field="x_core_page_partID" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_page_partID->DisplayValueSeparator) ? json_encode($core_content->core_page_partID->DisplayValueSeparator) : $core_content->core_page_partID->DisplayValueSeparator) ?>" id="x_core_page_partID" name="x_core_page_partID"<?php echo $core_content->core_page_partID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_page_partID->EditValue)) {
	$arwrk = $core_content->core_page_partID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_page_partID->AdvancedSearch->SearchValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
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
	</div>
<?php } ?>
</div>
<div id="xsr_4" class="ewRow">
<?php if ($core_content->core_content_typeID->Visible) { // core_content_typeID ?>
	<div id="xsc_core_content_typeID" class="ewCell form-group">
		<label for="x_core_content_typeID" class="ewSearchCaption ewLabel"><?php echo $core_content->core_content_typeID->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_core_content_typeID" id="z_core_content_typeID" value="="></span>
		<span class="ewSearchField">
<select data-table="core_content" data-field="x_core_content_typeID" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_content_typeID->DisplayValueSeparator) ? json_encode($core_content->core_content_typeID->DisplayValueSeparator) : $core_content->core_content_typeID->DisplayValueSeparator) ?>" id="x_core_content_typeID" name="x_core_content_typeID"<?php echo $core_content->core_content_typeID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_content_typeID->EditValue)) {
	$arwrk = $core_content->core_content_typeID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_content_typeID->AdvancedSearch->SearchValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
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
	</div>
<?php } ?>
</div>
<div id="xsr_5" class="ewRow">
<?php if ($core_content->core_languageID->Visible) { // core_languageID ?>
	<div id="xsc_core_languageID" class="ewCell form-group">
		<label for="x_core_languageID" class="ewSearchCaption ewLabel"><?php echo $core_content->core_languageID->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_core_languageID" id="z_core_languageID" value="="></span>
		<span class="ewSearchField">
<select data-table="core_content" data-field="x_core_languageID" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_languageID->DisplayValueSeparator) ? json_encode($core_content->core_languageID->DisplayValueSeparator) : $core_content->core_languageID->DisplayValueSeparator) ?>" id="x_core_languageID" name="x_core_languageID"<?php echo $core_content->core_languageID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_languageID->EditValue)) {
	$arwrk = $core_content->core_languageID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_languageID->AdvancedSearch->SearchValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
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
	</div>
<?php } ?>
</div>
<div id="xsr_6" class="ewRow">
<?php if ($core_content->core_statusID->Visible) { // core_statusID ?>
	<div id="xsc_core_statusID" class="ewCell form-group">
		<label for="x_core_statusID" class="ewSearchCaption ewLabel"><?php echo $core_content->core_statusID->FldCaption() ?></label>
		<span class="ewSearchOperator"><?php echo $Language->Phrase("=") ?><input type="hidden" name="z_core_statusID" id="z_core_statusID" value="="></span>
		<span class="ewSearchField">
<select data-table="core_content" data-field="x_core_statusID" data-value-separator="<?php echo ew_HtmlEncode(is_array($core_content->core_statusID->DisplayValueSeparator) ? json_encode($core_content->core_statusID->DisplayValueSeparator) : $core_content->core_statusID->DisplayValueSeparator) ?>" id="x_core_statusID" name="x_core_statusID"<?php echo $core_content->core_statusID->EditAttributes() ?>>
<?php
if (is_array($core_content->core_statusID->EditValue)) {
	$arwrk = $core_content->core_statusID->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = ew_SameStr($core_content->core_statusID->AdvancedSearch->SearchValue, $arwrk[$rowcntwrk][0]) ? " selected" : "";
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
	</div>
<?php } ?>
</div>
<div id="xsr_7" class="ewRow">
	<div class="ewQuickSearch input-group">
	<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" class="form-control" value="<?php echo ew_HtmlEncode($core_content_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo ew_HtmlEncode($Language->Phrase("Search")) ?>">
	<input type="hidden" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="<?php echo ew_HtmlEncode($core_content_list->BasicSearch->getType()) ?>">
	<div class="input-group-btn">
		<button type="button" data-toggle="dropdown" class="btn btn-default"><span id="searchtype"><?php echo $core_content_list->BasicSearch->getTypeNameShort() ?></span><span class="caret"></span></button>
		<ul class="dropdown-menu pull-right" role="menu">
			<li<?php if ($core_content_list->BasicSearch->getType() == "") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this)"><?php echo $Language->Phrase("QuickSearchAuto") ?></a></li>
			<li<?php if ($core_content_list->BasicSearch->getType() == "=") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'=')"><?php echo $Language->Phrase("QuickSearchExact") ?></a></li>
			<li<?php if ($core_content_list->BasicSearch->getType() == "AND") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'AND')"><?php echo $Language->Phrase("QuickSearchAll") ?></a></li>
			<li<?php if ($core_content_list->BasicSearch->getType() == "OR") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'OR')"><?php echo $Language->Phrase("QuickSearchAny") ?></a></li>
		</ul>
	<button class="btn btn-primary ewButton" name="btnsubmit" id="btnsubmit" type="submit"><?php echo $Language->Phrase("QuickSearchBtn") ?></button>
	</div>
	</div>
</div>
	</div>
</div>
</form>
<?php } ?>
<?php } ?>
<?php $core_content_list->ShowPageHeader(); ?>
<?php
$core_content_list->ShowMessage();
?>
<?php if ($core_content_list->TotalRecs > 0 || $core_content->CurrentAction <> "") { ?>
<div class="panel panel-default ewGrid">
<div class="panel-heading ewGridUpperPanel">
<?php if ($core_content->CurrentAction <> "gridadd" && $core_content->CurrentAction <> "gridedit") { ?>
<form name="ewPagerForm" class="form-inline ewForm ewPagerForm" action="<?php echo ew_CurrentPage() ?>">
<?php if (!isset($core_content_list->Pager)) $core_content_list->Pager = new cPrevNextPager($core_content_list->StartRec, $core_content_list->DisplayRecs, $core_content_list->TotalRecs) ?>
<?php if ($core_content_list->Pager->RecordCount > 0) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($core_content_list->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $core_content_list->PageUrl() ?>start=<?php echo $core_content_list->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($core_content_list->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $core_content_list->PageUrl() ?>start=<?php echo $core_content_list->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $core_content_list->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($core_content_list->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $core_content_list->PageUrl() ?>start=<?php echo $core_content_list->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($core_content_list->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $core_content_list->PageUrl() ?>start=<?php echo $core_content_list->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $core_content_list->Pager->PageCount ?></span>
</div>
<div class="ewPager ewRec">
	<span><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $core_content_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $core_content_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $core_content_list->Pager->RecordCount ?></span>
</div>
<?php } ?>
<?php if ($core_content_list->TotalRecs > 0) { ?>
<div class="ewPager">
<input type="hidden" name="t" value="core_content">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" class="form-control input-sm" onchange="this.form.submit();">
<option value="5"<?php if ($core_content_list->DisplayRecs == 5) { ?> selected="selected"<?php } ?>>5</option>
<option value="10"<?php if ($core_content_list->DisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($core_content_list->DisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="50"<?php if ($core_content_list->DisplayRecs == 50) { ?> selected="selected"<?php } ?>>50</option>
</select>
</div>
<?php } ?>
</form>
<?php } ?>
<div class="ewListOtherOptions">
<?php
	foreach ($core_content_list->OtherOptions as &$option)
		$option->Render("body");
?>
</div>
<div class="clearfix"></div>
</div>
<form name="fcore_contentlist" id="fcore_contentlist" class="form-inline ewForm ewListForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($core_content_list->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $core_content_list->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="core_content">
<div id="gmp_core_content" class="<?php if (ew_IsResponsiveLayout()) { echo "table-responsive "; } ?>ewGridMiddlePanel">
<?php if ($core_content_list->TotalRecs > 0) { ?>
<table id="tbl_core_contentlist" class="table ewTable">
<?php echo $core_content->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Header row
$core_content_list->RowType = EW_ROWTYPE_HEADER;

// Render list options
$core_content_list->RenderListOptions();

// Render list options (header, left)
$core_content_list->ListOptions->Render("header", "left");
?>
<?php if ($core_content->id->Visible) { // id ?>
	<?php if ($core_content->SortUrl($core_content->id) == "") { ?>
		<th data-name="id"><div id="elh_core_content_id" class="core_content_id"><div class="ewTableHeaderCaption"><?php echo $core_content->id->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="id"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->id) ?>',1);"><div id="elh_core_content_id" class="core_content_id">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->id->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->id->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->id->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->core_systemID->Visible) { // core_systemID ?>
	<?php if ($core_content->SortUrl($core_content->core_systemID) == "") { ?>
		<th data-name="core_systemID"><div id="elh_core_content_core_systemID" class="core_content_core_systemID"><div class="ewTableHeaderCaption"><?php echo $core_content->core_systemID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="core_systemID"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->core_systemID) ?>',1);"><div id="elh_core_content_core_systemID" class="core_content_core_systemID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->core_systemID->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->core_systemID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->core_systemID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->core_pageID->Visible) { // core_pageID ?>
	<?php if ($core_content->SortUrl($core_content->core_pageID) == "") { ?>
		<th data-name="core_pageID"><div id="elh_core_content_core_pageID" class="core_content_core_pageID"><div class="ewTableHeaderCaption"><?php echo $core_content->core_pageID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="core_pageID"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->core_pageID) ?>',1);"><div id="elh_core_content_core_pageID" class="core_content_core_pageID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->core_pageID->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->core_pageID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->core_pageID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->core_page_partID->Visible) { // core_page_partID ?>
	<?php if ($core_content->SortUrl($core_content->core_page_partID) == "") { ?>
		<th data-name="core_page_partID"><div id="elh_core_content_core_page_partID" class="core_content_core_page_partID"><div class="ewTableHeaderCaption"><?php echo $core_content->core_page_partID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="core_page_partID"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->core_page_partID) ?>',1);"><div id="elh_core_content_core_page_partID" class="core_content_core_page_partID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->core_page_partID->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->core_page_partID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->core_page_partID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->core_content_typeID->Visible) { // core_content_typeID ?>
	<?php if ($core_content->SortUrl($core_content->core_content_typeID) == "") { ?>
		<th data-name="core_content_typeID"><div id="elh_core_content_core_content_typeID" class="core_content_core_content_typeID"><div class="ewTableHeaderCaption"><?php echo $core_content->core_content_typeID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="core_content_typeID"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->core_content_typeID) ?>',1);"><div id="elh_core_content_core_content_typeID" class="core_content_core_content_typeID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->core_content_typeID->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->core_content_typeID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->core_content_typeID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->contentName->Visible) { // contentName ?>
	<?php if ($core_content->SortUrl($core_content->contentName) == "") { ?>
		<th data-name="contentName"><div id="elh_core_content_contentName" class="core_content_contentName"><div class="ewTableHeaderCaption"><?php echo $core_content->contentName->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="contentName"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->contentName) ?>',1);"><div id="elh_core_content_contentName" class="core_content_contentName">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->contentName->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($core_content->contentName->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->contentName->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->contentLabel->Visible) { // contentLabel ?>
	<?php if ($core_content->SortUrl($core_content->contentLabel) == "") { ?>
		<th data-name="contentLabel"><div id="elh_core_content_contentLabel" class="core_content_contentLabel"><div class="ewTableHeaderCaption"><?php echo $core_content->contentLabel->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="contentLabel"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->contentLabel) ?>',1);"><div id="elh_core_content_contentLabel" class="core_content_contentLabel">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->contentLabel->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($core_content->contentLabel->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->contentLabel->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->contentImage->Visible) { // contentImage ?>
	<?php if ($core_content->SortUrl($core_content->contentImage) == "") { ?>
		<th data-name="contentImage"><div id="elh_core_content_contentImage" class="core_content_contentImage"><div class="ewTableHeaderCaption"><?php echo $core_content->contentImage->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="contentImage"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->contentImage) ?>',1);"><div id="elh_core_content_contentImage" class="core_content_contentImage">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->contentImage->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($core_content->contentImage->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->contentImage->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->contentModalImage->Visible) { // contentModalImage ?>
	<?php if ($core_content->SortUrl($core_content->contentModalImage) == "") { ?>
		<th data-name="contentModalImage"><div id="elh_core_content_contentModalImage" class="core_content_contentModalImage"><div class="ewTableHeaderCaption"><?php echo $core_content->contentModalImage->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="contentModalImage"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->contentModalImage) ?>',1);"><div id="elh_core_content_contentModalImage" class="core_content_contentModalImage">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->contentModalImage->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($core_content->contentModalImage->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->contentModalImage->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->subContent->Visible) { // subContent ?>
	<?php if ($core_content->SortUrl($core_content->subContent) == "") { ?>
		<th data-name="subContent"><div id="elh_core_content_subContent" class="core_content_subContent"><div class="ewTableHeaderCaption"><?php echo $core_content->subContent->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="subContent"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->subContent) ?>',1);"><div id="elh_core_content_subContent" class="core_content_subContent">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->subContent->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->subContent->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->subContent->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->core_contentID->Visible) { // core_contentID ?>
	<?php if ($core_content->SortUrl($core_content->core_contentID) == "") { ?>
		<th data-name="core_contentID"><div id="elh_core_content_core_contentID" class="core_content_core_contentID"><div class="ewTableHeaderCaption"><?php echo $core_content->core_contentID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="core_contentID"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->core_contentID) ?>',1);"><div id="elh_core_content_core_contentID" class="core_content_core_contentID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->core_contentID->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->core_contentID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->core_contentID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->sequenceOrder->Visible) { // sequenceOrder ?>
	<?php if ($core_content->SortUrl($core_content->sequenceOrder) == "") { ?>
		<th data-name="sequenceOrder"><div id="elh_core_content_sequenceOrder" class="core_content_sequenceOrder"><div class="ewTableHeaderCaption"><?php echo $core_content->sequenceOrder->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="sequenceOrder"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->sequenceOrder) ?>',1);"><div id="elh_core_content_sequenceOrder" class="core_content_sequenceOrder">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->sequenceOrder->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->sequenceOrder->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->sequenceOrder->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->core_languageID->Visible) { // core_languageID ?>
	<?php if ($core_content->SortUrl($core_content->core_languageID) == "") { ?>
		<th data-name="core_languageID"><div id="elh_core_content_core_languageID" class="core_content_core_languageID"><div class="ewTableHeaderCaption"><?php echo $core_content->core_languageID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="core_languageID"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->core_languageID) ?>',1);"><div id="elh_core_content_core_languageID" class="core_content_core_languageID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->core_languageID->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->core_languageID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->core_languageID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php if ($core_content->core_statusID->Visible) { // core_statusID ?>
	<?php if ($core_content->SortUrl($core_content->core_statusID) == "") { ?>
		<th data-name="core_statusID"><div id="elh_core_content_core_statusID" class="core_content_core_statusID"><div class="ewTableHeaderCaption"><?php echo $core_content->core_statusID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="core_statusID"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $core_content->SortUrl($core_content->core_statusID) ?>',1);"><div id="elh_core_content_core_statusID" class="core_content_core_statusID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $core_content->core_statusID->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($core_content->core_statusID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($core_content->core_statusID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
        </div></div></th>
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$core_content_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($core_content->ExportAll && $core_content->Export <> "") {
	$core_content_list->StopRec = $core_content_list->TotalRecs;
} else {

	// Set the last record to display
	if ($core_content_list->TotalRecs > $core_content_list->StartRec + $core_content_list->DisplayRecs - 1)
		$core_content_list->StopRec = $core_content_list->StartRec + $core_content_list->DisplayRecs - 1;
	else
		$core_content_list->StopRec = $core_content_list->TotalRecs;
}
$core_content_list->RecCnt = $core_content_list->StartRec - 1;
if ($core_content_list->Recordset && !$core_content_list->Recordset->EOF) {
	$core_content_list->Recordset->MoveFirst();
	$bSelectLimit = $core_content_list->UseSelectLimit;
	if (!$bSelectLimit && $core_content_list->StartRec > 1)
		$core_content_list->Recordset->Move($core_content_list->StartRec - 1);
} elseif (!$core_content->AllowAddDeleteRow && $core_content_list->StopRec == 0) {
	$core_content_list->StopRec = $core_content->GridAddRowCount;
}

// Initialize aggregate
$core_content->RowType = EW_ROWTYPE_AGGREGATEINIT;
$core_content->ResetAttrs();
$core_content_list->RenderRow();
while ($core_content_list->RecCnt < $core_content_list->StopRec) {
	$core_content_list->RecCnt++;
	if (intval($core_content_list->RecCnt) >= intval($core_content_list->StartRec)) {
		$core_content_list->RowCnt++;

		// Set up key count
		$core_content_list->KeyCount = $core_content_list->RowIndex;

		// Init row class and style
		$core_content->ResetAttrs();
		$core_content->CssClass = "";
		if ($core_content->CurrentAction == "gridadd") {
		} else {
			$core_content_list->LoadRowValues($core_content_list->Recordset); // Load row values
		}
		$core_content->RowType = EW_ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$core_content->RowAttrs = array_merge($core_content->RowAttrs, array('data-rowindex'=>$core_content_list->RowCnt, 'id'=>'r' . $core_content_list->RowCnt . '_core_content', 'data-rowtype'=>$core_content->RowType));

		// Render row
		$core_content_list->RenderRow();

		// Render list options
		$core_content_list->RenderListOptions();
?>
	<tr<?php echo $core_content->RowAttributes() ?>>
<?php

// Render list options (body, left)
$core_content_list->ListOptions->Render("body", "left", $core_content_list->RowCnt);
?>
	<?php if ($core_content->id->Visible) { // id ?>
		<td data-name="id"<?php echo $core_content->id->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_id" class="core_content_id">
<span<?php echo $core_content->id->ViewAttributes() ?>>
<?php echo $core_content->id->ListViewValue() ?></span>
</span>
<a id="<?php echo $core_content_list->PageObjName . "_row_" . $core_content_list->RowCnt ?>"></a></td>
	<?php } ?>
	<?php if ($core_content->core_systemID->Visible) { // core_systemID ?>
		<td data-name="core_systemID"<?php echo $core_content->core_systemID->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_core_systemID" class="core_content_core_systemID">
<span<?php echo $core_content->core_systemID->ViewAttributes() ?>>
<?php echo $core_content->core_systemID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->core_pageID->Visible) { // core_pageID ?>
		<td data-name="core_pageID"<?php echo $core_content->core_pageID->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_core_pageID" class="core_content_core_pageID">
<span<?php echo $core_content->core_pageID->ViewAttributes() ?>>
<?php echo $core_content->core_pageID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->core_page_partID->Visible) { // core_page_partID ?>
		<td data-name="core_page_partID"<?php echo $core_content->core_page_partID->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_core_page_partID" class="core_content_core_page_partID">
<span<?php echo $core_content->core_page_partID->ViewAttributes() ?>>
<?php echo $core_content->core_page_partID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->core_content_typeID->Visible) { // core_content_typeID ?>
		<td data-name="core_content_typeID"<?php echo $core_content->core_content_typeID->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_core_content_typeID" class="core_content_core_content_typeID">
<span<?php echo $core_content->core_content_typeID->ViewAttributes() ?>>
<?php echo $core_content->core_content_typeID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->contentName->Visible) { // contentName ?>
		<td data-name="contentName"<?php echo $core_content->contentName->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_contentName" class="core_content_contentName">
<span<?php echo $core_content->contentName->ViewAttributes() ?>>
<?php echo $core_content->contentName->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->contentLabel->Visible) { // contentLabel ?>
		<td data-name="contentLabel"<?php echo $core_content->contentLabel->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_contentLabel" class="core_content_contentLabel">
<span<?php echo $core_content->contentLabel->ViewAttributes() ?>>
<?php echo $core_content->contentLabel->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->contentImage->Visible) { // contentImage ?>
		<td data-name="contentImage"<?php echo $core_content->contentImage->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_contentImage" class="core_content_contentImage">
<span>
<?php echo ew_GetFileViewTag($core_content->contentImage, $core_content->contentImage->ListViewValue()) ?>
</span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->contentModalImage->Visible) { // contentModalImage ?>
		<td data-name="contentModalImage"<?php echo $core_content->contentModalImage->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_contentModalImage" class="core_content_contentModalImage">
<span>
<?php echo ew_GetFileViewTag($core_content->contentModalImage, $core_content->contentModalImage->ListViewValue()) ?>
</span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->subContent->Visible) { // subContent ?>
		<td data-name="subContent"<?php echo $core_content->subContent->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_subContent" class="core_content_subContent">
<span<?php echo $core_content->subContent->ViewAttributes() ?>>
<?php echo $core_content->subContent->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->core_contentID->Visible) { // core_contentID ?>
		<td data-name="core_contentID"<?php echo $core_content->core_contentID->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_core_contentID" class="core_content_core_contentID">
<span<?php echo $core_content->core_contentID->ViewAttributes() ?>>
<?php echo $core_content->core_contentID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->sequenceOrder->Visible) { // sequenceOrder ?>
		<td data-name="sequenceOrder"<?php echo $core_content->sequenceOrder->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_sequenceOrder" class="core_content_sequenceOrder">
<span<?php echo $core_content->sequenceOrder->ViewAttributes() ?>>
<?php echo $core_content->sequenceOrder->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->core_languageID->Visible) { // core_languageID ?>
		<td data-name="core_languageID"<?php echo $core_content->core_languageID->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_core_languageID" class="core_content_core_languageID">
<span<?php echo $core_content->core_languageID->ViewAttributes() ?>>
<?php echo $core_content->core_languageID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($core_content->core_statusID->Visible) { // core_statusID ?>
		<td data-name="core_statusID"<?php echo $core_content->core_statusID->CellAttributes() ?>>
<span id="el<?php echo $core_content_list->RowCnt ?>_core_content_core_statusID" class="core_content_core_statusID">
<span<?php echo $core_content->core_statusID->ViewAttributes() ?>>
<?php echo $core_content->core_statusID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$core_content_list->ListOptions->Render("body", "right", $core_content_list->RowCnt);
?>
	</tr>
<?php
	}
	if ($core_content->CurrentAction <> "gridadd")
		$core_content_list->Recordset->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
<?php if ($core_content->CurrentAction == "") { ?>
<input type="hidden" name="a_list" id="a_list" value="">
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($core_content_list->Recordset)
	$core_content_list->Recordset->Close();
?>
<div class="panel-footer ewGridLowerPanel">
<?php if ($core_content->CurrentAction <> "gridadd" && $core_content->CurrentAction <> "gridedit") { ?>
<form name="ewPagerForm" class="ewForm form-inline ewPagerForm" action="<?php echo ew_CurrentPage() ?>">
<?php if (!isset($core_content_list->Pager)) $core_content_list->Pager = new cPrevNextPager($core_content_list->StartRec, $core_content_list->DisplayRecs, $core_content_list->TotalRecs) ?>
<?php if ($core_content_list->Pager->RecordCount > 0) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($core_content_list->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $core_content_list->PageUrl() ?>start=<?php echo $core_content_list->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($core_content_list->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $core_content_list->PageUrl() ?>start=<?php echo $core_content_list->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $core_content_list->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($core_content_list->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $core_content_list->PageUrl() ?>start=<?php echo $core_content_list->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($core_content_list->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $core_content_list->PageUrl() ?>start=<?php echo $core_content_list->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $core_content_list->Pager->PageCount ?></span>
</div>
<div class="ewPager ewRec">
	<span><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $core_content_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $core_content_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $core_content_list->Pager->RecordCount ?></span>
</div>
<?php } ?>
<?php if ($core_content_list->TotalRecs > 0) { ?>
<div class="ewPager">
<input type="hidden" name="t" value="core_content">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" class="form-control input-sm" onchange="this.form.submit();">
<option value="5"<?php if ($core_content_list->DisplayRecs == 5) { ?> selected="selected"<?php } ?>>5</option>
<option value="10"<?php if ($core_content_list->DisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($core_content_list->DisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="50"<?php if ($core_content_list->DisplayRecs == 50) { ?> selected="selected"<?php } ?>>50</option>
</select>
</div>
<?php } ?>
</form>
<?php } ?>
<div class="ewListOtherOptions">
<?php
	foreach ($core_content_list->OtherOptions as &$option)
		$option->Render("body", "bottom");
?>
</div>
<div class="clearfix"></div>
</div>
</div>
<?php } ?>
<?php if ($core_content_list->TotalRecs == 0 && $core_content->CurrentAction == "") { // Show other options ?>
<div class="ewListOtherOptions">
<?php
	foreach ($core_content_list->OtherOptions as &$option) {
		$option->ButtonClass = "";
		$option->Render("body", "");
	}
?>
</div>
<div class="clearfix"></div>
<?php } ?>
<script type="text/javascript">
fcore_contentlistsrch.Init();
fcore_contentlistsrch.FilterList = <?php echo $core_content_list->GetFilterList() ?>;
fcore_contentlist.Init();
</script>
<?php
$core_content_list->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$core_content_list->Page_Terminate();
?>
