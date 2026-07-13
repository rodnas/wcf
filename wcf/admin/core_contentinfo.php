<?php

// Global variable for table object
$core_content = NULL;

//
// Table class for core_content
//
class ccore_content extends cTable {
	var $id;
	var $core_systemID;
	var $core_pageID;
	var $core_page_partID;
	var $core_content_typeID;
	var $contentName;
	var $contentLabel;
	var $contentText;
	var $contentHtml;
	var $contentImage;
	var $imageWidth;
	var $imageHeight;
	var $contentModalImage;
	var $imageWidthModal;
	var $imageHeightModal;
	var $contentFile;
	var $contentLink;
	var $description;
	var $subContent;
	var $core_contentID;
	var $sequenceOrder;
	var $core_languageID;
	var $core_statusID;
	var $insertUserID;
	var $insertWhen;
	var $modifyUserID;
	var $modifyWhen;

	//
	// Table class constructor
	//
	function __construct() {
		global $Language;

		// Language object
		if (!isset($Language)) $Language = new cLanguage();
		$this->TableVar = 'core_content';
		$this->TableName = 'core_content';
		$this->TableType = 'TABLE';

		// Update Table
		$this->UpdateTable = "`core_content`";
		$this->DBID = 'DB';
		$this->ExportAll = TRUE;
		$this->ExportPageBreakCount = 0; // Page break per every n record (PDF only)
		$this->ExportPageOrientation = "portrait"; // Page orientation (PDF only)
		$this->ExportPageSize = "a4"; // Page size (PDF only)
		$this->ExportExcelPageOrientation = ""; // Page orientation (PHPExcel only)
		$this->ExportExcelPageSize = ""; // Page size (PHPExcel only)
		$this->DetailAdd = FALSE; // Allow detail add
		$this->DetailEdit = FALSE; // Allow detail edit
		$this->DetailView = FALSE; // Allow detail view
		$this->ShowMultipleDetails = FALSE; // Show multiple details
		$this->GridAddRowCount = 5;
		$this->AllowAddDeleteRow = ew_AllowAddDeleteRow(); // Allow add/delete row
		$this->UserIDAllowSecurity = 0; // User ID Allow
		$this->BasicSearch = new cBasicSearch($this->TableVar);

		// id
		$this->id = new cField('core_content', 'core_content', 'x_id', 'id', '`id`', '`id`', 21, -1, FALSE, '`id`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'NO');
		$this->id->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['id'] = &$this->id;

		// core_systemID
		$this->core_systemID = new cField('core_content', 'core_content', 'x_core_systemID', 'core_systemID', '`core_systemID`', '`core_systemID`', 19, -1, FALSE, '`core_systemID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->core_systemID->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['core_systemID'] = &$this->core_systemID;

		// core_pageID
		$this->core_pageID = new cField('core_content', 'core_content', 'x_core_pageID', 'core_pageID', '`core_pageID`', '`core_pageID`', 19, -1, FALSE, '`core_pageID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->core_pageID->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['core_pageID'] = &$this->core_pageID;

		// core_page_partID
		$this->core_page_partID = new cField('core_content', 'core_content', 'x_core_page_partID', 'core_page_partID', '`core_page_partID`', '`core_page_partID`', 19, -1, FALSE, '`core_page_partID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->core_page_partID->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['core_page_partID'] = &$this->core_page_partID;

		// core_content_typeID
		$this->core_content_typeID = new cField('core_content', 'core_content', 'x_core_content_typeID', 'core_content_typeID', '`core_content_typeID`', '`core_content_typeID`', 19, -1, FALSE, '`core_content_typeID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->core_content_typeID->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['core_content_typeID'] = &$this->core_content_typeID;

		// contentName
		$this->contentName = new cField('core_content', 'core_content', 'x_contentName', 'contentName', '`contentName`', '`contentName`', 200, -1, FALSE, '`contentName`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->fields['contentName'] = &$this->contentName;

		// contentLabel
		$this->contentLabel = new cField('core_content', 'core_content', 'x_contentLabel', 'contentLabel', '`contentLabel`', '`contentLabel`', 200, -1, FALSE, '`contentLabel`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->fields['contentLabel'] = &$this->contentLabel;

		// contentText
		$this->contentText = new cField('core_content', 'core_content', 'x_contentText', 'contentText', '`contentText`', '`contentText`', 201, -1, FALSE, '`contentText`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->fields['contentText'] = &$this->contentText;

		// contentHtml
		$this->contentHtml = new cField('core_content', 'core_content', 'x_contentHtml', 'contentHtml', '`contentHtml`', '`contentHtml`', 201, -1, FALSE, '`contentHtml`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->fields['contentHtml'] = &$this->contentHtml;

		// contentImage
		$this->contentImage = new cField('core_content', 'core_content', 'x_contentImage', 'contentImage', '`contentImage`', '`contentImage`', 201, -1, TRUE, '`contentImage`', FALSE, FALSE, FALSE, 'IMAGE', 'FILE');
		$this->contentImage->UploadMultiple = TRUE;
		$this->contentImage->Upload->UploadMultiple = TRUE;
		$this->fields['contentImage'] = &$this->contentImage;

		// imageWidth
		$this->imageWidth = new cField('core_content', 'core_content', 'x_imageWidth', 'imageWidth', '`imageWidth`', '`imageWidth`', 19, -1, FALSE, '`imageWidth`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->imageWidth->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['imageWidth'] = &$this->imageWidth;

		// imageHeight
		$this->imageHeight = new cField('core_content', 'core_content', 'x_imageHeight', 'imageHeight', '`imageHeight`', '`imageHeight`', 19, -1, FALSE, '`imageHeight`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->imageHeight->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['imageHeight'] = &$this->imageHeight;

		// contentModalImage
		$this->contentModalImage = new cField('core_content', 'core_content', 'x_contentModalImage', 'contentModalImage', '`contentModalImage`', '`contentModalImage`', 201, -1, TRUE, '`contentModalImage`', FALSE, FALSE, FALSE, 'IMAGE', 'FILE');
		$this->contentModalImage->UploadMultiple = TRUE;
		$this->contentModalImage->Upload->UploadMultiple = TRUE;
		$this->fields['contentModalImage'] = &$this->contentModalImage;

		// imageWidthModal
		$this->imageWidthModal = new cField('core_content', 'core_content', 'x_imageWidthModal', 'imageWidthModal', '`imageWidthModal`', '`imageWidthModal`', 19, -1, FALSE, '`imageWidthModal`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->imageWidthModal->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['imageWidthModal'] = &$this->imageWidthModal;

		// imageHeightModal
		$this->imageHeightModal = new cField('core_content', 'core_content', 'x_imageHeightModal', 'imageHeightModal', '`imageHeightModal`', '`imageHeightModal`', 19, -1, FALSE, '`imageHeightModal`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->imageHeightModal->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['imageHeightModal'] = &$this->imageHeightModal;

		// contentFile
		$this->contentFile = new cField('core_content', 'core_content', 'x_contentFile', 'contentFile', '`contentFile`', '`contentFile`', 201, -1, TRUE, '`contentFile`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'FILE');
		$this->fields['contentFile'] = &$this->contentFile;

		// contentLink
		$this->contentLink = new cField('core_content', 'core_content', 'x_contentLink', 'contentLink', '`contentLink`', '`contentLink`', 201, -1, FALSE, '`contentLink`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->fields['contentLink'] = &$this->contentLink;

		// description
		$this->description = new cField('core_content', 'core_content', 'x_description', 'description', '`description`', '`description`', 201, -1, FALSE, '`description`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXTAREA');
		$this->fields['description'] = &$this->description;

		// subContent
		$this->subContent = new cField('core_content', 'core_content', 'x_subContent', 'subContent', '`subContent`', '`subContent`', 3, -1, FALSE, '`subContent`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'CHECKBOX');
		$this->subContent->OptionCount = 1;
		$this->subContent->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['subContent'] = &$this->subContent;

		// core_contentID
		$this->core_contentID = new cField('core_content', 'core_content', 'x_core_contentID', 'core_contentID', '`core_contentID`', '`core_contentID`', 21, -1, FALSE, '`core_contentID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->core_contentID->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['core_contentID'] = &$this->core_contentID;

		// sequenceOrder
		$this->sequenceOrder = new cField('core_content', 'core_content', 'x_sequenceOrder', 'sequenceOrder', '`sequenceOrder`', '`sequenceOrder`', 19, -1, FALSE, '`sequenceOrder`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->sequenceOrder->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['sequenceOrder'] = &$this->sequenceOrder;

		// core_languageID
		$this->core_languageID = new cField('core_content', 'core_content', 'x_core_languageID', 'core_languageID', '`core_languageID`', '`core_languageID`', 200, -1, FALSE, '`core_languageID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->fields['core_languageID'] = &$this->core_languageID;

		// core_statusID
		$this->core_statusID = new cField('core_content', 'core_content', 'x_core_statusID', 'core_statusID', '`core_statusID`', '`core_statusID`', 19, -1, FALSE, '`core_statusID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->core_statusID->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['core_statusID'] = &$this->core_statusID;

		// insertUserID
		$this->insertUserID = new cField('core_content', 'core_content', 'x_insertUserID', 'insertUserID', '`insertUserID`', '`insertUserID`', 19, -1, FALSE, '`insertUserID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->insertUserID->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['insertUserID'] = &$this->insertUserID;

		// insertWhen
		$this->insertWhen = new cField('core_content', 'core_content', 'x_insertWhen', 'insertWhen', '`insertWhen`', 'DATE_FORMAT(`insertWhen`, \'%Y/%m/%d %H:%i:%s\')', 135, 9, FALSE, '`insertWhen`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->insertWhen->FldDefaultErrMsg = str_replace("%s", "/", $Language->Phrase("IncorrectDateYMD"));
		$this->fields['insertWhen'] = &$this->insertWhen;

		// modifyUserID
		$this->modifyUserID = new cField('core_content', 'core_content', 'x_modifyUserID', 'modifyUserID', '`modifyUserID`', '`modifyUserID`', 19, -1, FALSE, '`modifyUserID`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'SELECT');
		$this->modifyUserID->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['modifyUserID'] = &$this->modifyUserID;

		// modifyWhen
		$this->modifyWhen = new cField('core_content', 'core_content', 'x_modifyWhen', 'modifyWhen', '`modifyWhen`', 'DATE_FORMAT(`modifyWhen`, \'%Y/%m/%d %H:%i:%s\')', 135, 9, FALSE, '`modifyWhen`', FALSE, FALSE, FALSE, 'FORMATTED TEXT', 'TEXT');
		$this->modifyWhen->FldDefaultErrMsg = str_replace("%s", "/", $Language->Phrase("IncorrectDateYMD"));
		$this->fields['modifyWhen'] = &$this->modifyWhen;
	}

	// Single column sort
	function UpdateSort(&$ofld) {
		if ($this->CurrentOrder == $ofld->FldName) {
			$sSortField = $ofld->FldExpression;
			$sLastSort = $ofld->getSort();
			if ($this->CurrentOrderType == "ASC" || $this->CurrentOrderType == "DESC") {
				$sThisSort = $this->CurrentOrderType;
			} else {
				$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			}
			$ofld->setSort($sThisSort);
			$this->setSessionOrderBy($sSortField . " " . $sThisSort); // Save to Session
		} else {
			$ofld->setSort("");
		}
	}

	// Table level SQL
	var $_SqlFrom = "";

	function getSqlFrom() { // From
		return ($this->_SqlFrom <> "") ? $this->_SqlFrom : "`core_content`";
	}

	function SqlFrom() { // For backward compatibility
    	return $this->getSqlFrom();
	}

	function setSqlFrom($v) {
    	$this->_SqlFrom = $v;
	}
	var $_SqlSelect = "";

	function getSqlSelect() { // Select
		return ($this->_SqlSelect <> "") ? $this->_SqlSelect : "SELECT * FROM " . $this->getSqlFrom();
	}

	function SqlSelect() { // For backward compatibility
    	return $this->getSqlSelect();
	}

	function setSqlSelect($v) {
    	$this->_SqlSelect = $v;
	}
	var $_SqlWhere = "";

	function getSqlWhere() { // Where
		$sWhere = ($this->_SqlWhere <> "") ? $this->_SqlWhere : "";
		$this->TableFilter = "";
		ew_AddFilter($sWhere, $this->TableFilter);
		return $sWhere;
	}

	function SqlWhere() { // For backward compatibility
    	return $this->getSqlWhere();
	}

	function setSqlWhere($v) {
    	$this->_SqlWhere = $v;
	}
	var $_SqlGroupBy = "";

	function getSqlGroupBy() { // Group By
		return ($this->_SqlGroupBy <> "") ? $this->_SqlGroupBy : "";
	}

	function SqlGroupBy() { // For backward compatibility
    	return $this->getSqlGroupBy();
	}

	function setSqlGroupBy($v) {
    	$this->_SqlGroupBy = $v;
	}
	var $_SqlHaving = "";

	function getSqlHaving() { // Having
		return ($this->_SqlHaving <> "") ? $this->_SqlHaving : "";
	}

	function SqlHaving() { // For backward compatibility
    	return $this->getSqlHaving();
	}

	function setSqlHaving($v) {
    	$this->_SqlHaving = $v;
	}
	var $_SqlOrderBy = "";

	function getSqlOrderBy() { // Order By
		return ($this->_SqlOrderBy <> "") ? $this->_SqlOrderBy : "";
	}

	function SqlOrderBy() { // For backward compatibility
    	return $this->getSqlOrderBy();
	}

	function setSqlOrderBy($v) {
    	$this->_SqlOrderBy = $v;
	}

	// Apply User ID filters
	function ApplyUserIDFilters($sFilter) {
		return $sFilter;
	}

	// Check if User ID security allows view all
	function UserIDAllow($id = "") {
		$allow = EW_USER_ID_ALLOW;
		switch ($id) {
			case "add":
			case "copy":
			case "gridadd":
			case "register":
			case "addopt":
				return (($allow & 1) == 1);
			case "edit":
			case "gridedit":
			case "update":
			case "changepwd":
			case "forgotpwd":
				return (($allow & 4) == 4);
			case "delete":
				return (($allow & 2) == 2);
			case "view":
				return (($allow & 32) == 32);
			case "search":
				return (($allow & 64) == 64);
			default:
				return (($allow & 8) == 8);
		}
	}

	// Get SQL
	function GetSQL($where, $orderby) {
		return ew_BuildSelectSql($this->getSqlSelect(), $this->getSqlWhere(),
			$this->getSqlGroupBy(), $this->getSqlHaving(), $this->getSqlOrderBy(),
			$where, $orderby);
	}

	// Table SQL
	function SQL() {
		$sFilter = $this->CurrentFilter;
		$sFilter = $this->ApplyUserIDFilters($sFilter);
		$sSort = $this->getSessionOrderBy();
		return ew_BuildSelectSql($this->getSqlSelect(), $this->getSqlWhere(),
			$this->getSqlGroupBy(), $this->getSqlHaving(), $this->getSqlOrderBy(),
			$sFilter, $sSort);
	}

	// Table SQL with List page filter
	function SelectSQL() {
		$sFilter = $this->getSessionWhere();
		ew_AddFilter($sFilter, $this->CurrentFilter);
		$sFilter = $this->ApplyUserIDFilters($sFilter);
		$this->Recordset_Selecting($sFilter);
		$sSort = $this->getSessionOrderBy();
		return ew_BuildSelectSql($this->getSqlSelect(), $this->getSqlWhere(), $this->getSqlGroupBy(),
			$this->getSqlHaving(), $this->getSqlOrderBy(), $sFilter, $sSort);
	}

	// Get ORDER BY clause
	function GetOrderBy() {
		$sSort = $this->getSessionOrderBy();
		return ew_BuildSelectSql("", "", "", "", $this->getSqlOrderBy(), "", $sSort);
	}

	// Try to get record count
	function TryGetRecordCount($sSql) {
		$cnt = -1;
		if (($this->TableType == 'TABLE' || $this->TableType == 'VIEW' || $this->TableType == 'LINKTABLE') && preg_match("/^SELECT \* FROM/i", $sSql)) {
			$sSql = "SELECT COUNT(*) FROM" . preg_replace('/^SELECT\s([\s\S]+)?\*\sFROM/i', "", $sSql);
			$sOrderBy = $this->GetOrderBy();
			if (substr($sSql, strlen($sOrderBy) * -1) == $sOrderBy)
				$sSql = substr($sSql, 0, strlen($sSql) - strlen($sOrderBy)); // Remove ORDER BY clause
		} else {
			$sSql = "SELECT COUNT(*) FROM (" . $sSql . ") EW_COUNT_TABLE";
		}
		$conn = &$this->Connection();
		if ($rs = $conn->Execute($sSql)) {
			if (!$rs->EOF && $rs->FieldCount() > 0) {
				$cnt = $rs->fields[0];
				$rs->Close();
			}
		}
		return intval($cnt);
	}

	// Get record count based on filter (for detail record count in master table pages)
	function LoadRecordCount($sFilter) {
		$origFilter = $this->CurrentFilter;
		$this->CurrentFilter = $sFilter;
		$this->Recordset_Selecting($this->CurrentFilter);

		//$sSql = $this->SQL();
		$sSql = $this->GetSQL($this->CurrentFilter, "");
		$cnt = $this->TryGetRecordCount($sSql);
		if ($cnt == -1) {
			if ($rs = $this->LoadRs($this->CurrentFilter)) {
				$cnt = $rs->RecordCount();
				$rs->Close();
			}
		}
		$this->CurrentFilter = $origFilter;
		return intval($cnt);
	}

	// Get record count (for current List page)
	function SelectRecordCount() {
		$sSql = $this->SelectSQL();
		$cnt = $this->TryGetRecordCount($sSql);
		if ($cnt == -1) {
			$conn = &$this->Connection();
			if ($rs = $conn->Execute($sSql)) {
				$cnt = $rs->RecordCount();
				$rs->Close();
			}
		}
		return intval($cnt);
	}

	// INSERT statement
	function InsertSQL(&$rs) {
		$names = "";
		$values = "";
		foreach ($rs as $name => $value) {
			if (!isset($this->fields[$name]) || $this->fields[$name]->FldIsCustom)
				continue;
			$names .= $this->fields[$name]->FldExpression . ",";
			$values .= ew_QuotedValue($value, $this->fields[$name]->FldDataType, $this->DBID) . ",";
		}
		while (substr($names, -1) == ",")
			$names = substr($names, 0, -1);
		while (substr($values, -1) == ",")
			$values = substr($values, 0, -1);
		return "INSERT INTO " . $this->UpdateTable . " ($names) VALUES ($values)";
	}

	// Insert
	function Insert(&$rs) {
		$conn = &$this->Connection();
		return $conn->Execute($this->InsertSQL($rs));
	}

	// UPDATE statement
	function UpdateSQL(&$rs, $where = "", $curfilter = TRUE) {
		$sql = "UPDATE " . $this->UpdateTable . " SET ";
		foreach ($rs as $name => $value) {
			if (!isset($this->fields[$name]) || $this->fields[$name]->FldIsCustom)
				continue;
			$sql .= $this->fields[$name]->FldExpression . "=";
			$sql .= ew_QuotedValue($value, $this->fields[$name]->FldDataType, $this->DBID) . ",";
		}
		while (substr($sql, -1) == ",")
			$sql = substr($sql, 0, -1);
		$filter = ($curfilter) ? $this->CurrentFilter : "";
		if (is_array($where))
			$where = $this->ArrayToFilter($where);
		ew_AddFilter($filter, $where);
		if ($filter <> "")	$sql .= " WHERE " . $filter;
		return $sql;
	}

	// Update
	function Update(&$rs, $where = "", $rsold = NULL, $curfilter = TRUE) {
		$conn = &$this->Connection();
		return $conn->Execute($this->UpdateSQL($rs, $where, $curfilter));
	}

	// DELETE statement
	function DeleteSQL(&$rs, $where = "", $curfilter = TRUE) {
		$sql = "DELETE FROM " . $this->UpdateTable . " WHERE ";
		if (is_array($where))
			$where = $this->ArrayToFilter($where);
		if ($rs) {
			if (array_key_exists('id', $rs))
				ew_AddFilter($where, ew_QuotedName('id', $this->DBID) . '=' . ew_QuotedValue($rs['id'], $this->id->FldDataType, $this->DBID));
		}
		$filter = ($curfilter) ? $this->CurrentFilter : "";
		ew_AddFilter($filter, $where);
		if ($filter <> "")
			$sql .= $filter;
		else
			$sql .= "0=1"; // Avoid delete
		return $sql;
	}

	// Delete
	function Delete(&$rs, $where = "", $curfilter = TRUE) {
		$conn = &$this->Connection();
		return $conn->Execute($this->DeleteSQL($rs, $where, $curfilter));
	}

	// Key filter WHERE clause
	function SqlKeyFilter() {
		return "`id` = @id@";
	}

	// Key filter
	function KeyFilter() {
		$sKeyFilter = $this->SqlKeyFilter();
		if (!is_numeric($this->id->CurrentValue))
			$sKeyFilter = "0=1"; // Invalid key
		$sKeyFilter = str_replace("@id@", ew_AdjustSql($this->id->CurrentValue, $this->DBID), $sKeyFilter); // Replace key value
		return $sKeyFilter;
	}

	// Return page URL
	function getReturnUrl() {
		$name = EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL;

		// Get referer URL automatically
		if (ew_ServerVar("HTTP_REFERER") <> "" && ew_ReferPage() <> ew_CurrentPage() && ew_ReferPage() <> "login.php") // Referer not same page or login page
			$_SESSION[$name] = ew_ServerVar("HTTP_REFERER"); // Save to Session
		if (@$_SESSION[$name] <> "") {
			return $_SESSION[$name];
		} else {
			return "core_contentlist.php";
		}
	}

	function setReturnUrl($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL] = $v;
	}

	// List URL
	function GetListUrl() {
		return "core_contentlist.php";
	}

	// View URL
	function GetViewUrl($parm = "") {
		if ($parm <> "")
			$url = $this->KeyUrl("core_contentview.php", $this->UrlParm($parm));
		else
			$url = $this->KeyUrl("core_contentview.php", $this->UrlParm(EW_TABLE_SHOW_DETAIL . "="));
		return $this->AddMasterUrl($url);
	}

	// Add URL
	function GetAddUrl($parm = "") {
		if ($parm <> "")
			$url = "core_contentadd.php?" . $this->UrlParm($parm);
		else
			$url = "core_contentadd.php";
		return $this->AddMasterUrl($url);
	}

	// Edit URL
	function GetEditUrl($parm = "") {
		$url = $this->KeyUrl("core_contentedit.php", $this->UrlParm($parm));
		return $this->AddMasterUrl($url);
	}

	// Inline edit URL
	function GetInlineEditUrl() {
		$url = $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=edit"));
		return $this->AddMasterUrl($url);
	}

	// Copy URL
	function GetCopyUrl($parm = "") {
		$url = $this->KeyUrl("core_contentadd.php", $this->UrlParm($parm));
		return $this->AddMasterUrl($url);
	}

	// Inline copy URL
	function GetInlineCopyUrl() {
		$url = $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=copy"));
		return $this->AddMasterUrl($url);
	}

	// Delete URL
	function GetDeleteUrl() {
		return $this->KeyUrl("core_contentdelete.php", $this->UrlParm());
	}

	// Add master url
	function AddMasterUrl($url) {
		return $url;
	}

	function KeyToJson() {
		$json = "";
		$json .= "id:" . ew_VarToJson($this->id->CurrentValue, "number", "'");
		return "{" . $json . "}";
	}

	// Add key value to URL
	function KeyUrl($url, $parm = "") {
		$sUrl = $url . "?";
		if ($parm <> "") $sUrl .= $parm . "&";
		if (!is_null($this->id->CurrentValue)) {
			$sUrl .= "id=" . urlencode($this->id->CurrentValue);
		} else {
			return "javascript:ew_Alert(ewLanguage.Phrase('InvalidRecord'));";
		}
		return $sUrl;
	}

	// Sort URL
	function SortUrl(&$fld) {
		if ($this->CurrentAction <> "" || $this->Export <> "" ||
			in_array($fld->FldType, array(128, 204, 205))) { // Unsortable data type
				return "";
		} elseif ($fld->Sortable) {
			$sUrlParm = $this->UrlParm("order=" . urlencode($fld->FldName) . "&amp;ordertype=" . $fld->ReverseSort());
			return ew_CurrentPage() . "?" . $sUrlParm;
		} else {
			return "";
		}
	}

	// Get record keys from $_POST/$_GET/$_SESSION
	function GetRecordKeys() {
		global $EW_COMPOSITE_KEY_SEPARATOR;
		$arKeys = array();
		$arKey = array();
		if (isset($_POST["key_m"])) {
			$arKeys = ew_StripSlashes($_POST["key_m"]);
			$cnt = count($arKeys);
		} elseif (isset($_GET["key_m"])) {
			$arKeys = ew_StripSlashes($_GET["key_m"]);
			$cnt = count($arKeys);
		} elseif (!empty($_GET) || !empty($_POST)) {
			$isPost = ew_IsHttpPost();
			$arKeys[] = $isPost ? ew_StripSlashes(@$_POST["id"]) : ew_StripSlashes(@$_GET["id"]); // id

			//return $arKeys; // Do not return yet, so the values will also be checked by the following code
		}

		// Check keys
		$ar = array();
		foreach ($arKeys as $key) {
			if (!is_numeric($key))
				continue;
			$ar[] = $key;
		}
		return $ar;
	}

	// Get key filter
	function GetKeyFilter() {
		$arKeys = $this->GetRecordKeys();
		$sKeyFilter = "";
		foreach ($arKeys as $key) {
			if ($sKeyFilter <> "") $sKeyFilter .= " OR ";
			$this->id->CurrentValue = $key;
			$sKeyFilter .= "(" . $this->KeyFilter() . ")";
		}
		return $sKeyFilter;
	}

	// Load rows based on filter
	function &LoadRs($sFilter) {

		// Set up filter (SQL WHERE clause) and get return SQL
		//$this->CurrentFilter = $sFilter;
		//$sSql = $this->SQL();

		$sSql = $this->GetSQL($sFilter, "");
		$conn = &$this->Connection();
		$rs = $conn->Execute($sSql);
		return $rs;
	}

	// Load row values from recordset
	function LoadListRowValues(&$rs) {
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
		$this->imageWidth->setDbValue($rs->fields('imageWidth'));
		$this->imageHeight->setDbValue($rs->fields('imageHeight'));
		$this->contentModalImage->Upload->DbValue = $rs->fields('contentModalImage');
		$this->imageWidthModal->setDbValue($rs->fields('imageWidthModal'));
		$this->imageHeightModal->setDbValue($rs->fields('imageHeightModal'));
		$this->contentFile->Upload->DbValue = $rs->fields('contentFile');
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

	// Render list row values
	function RenderListRow() {
		global $Security, $gsLanguage, $Language;

		// Call Row Rendering event
		$this->Row_Rendering();

   // Common render codes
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

		// insertUserID
		if (strval($this->insertUserID->CurrentValue) <> "") {
			$sFilterWrk = "`id`" . ew_SearchString("=", $this->insertUserID->CurrentValue, EW_DATATYPE_NUMBER, "");
		$sSqlWrk = "SELECT `id`, `nickname` AS `DispFld`, '' AS `Disp2Fld`, '' AS `Disp3Fld`, '' AS `Disp4Fld` FROM `core_users`";
		$sWhereWrk = "";
		ew_AddFilter($sWhereWrk, $sFilterWrk);
		$this->Lookup_Selecting($this->insertUserID, $sWhereWrk); // Call Lookup selecting
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = Conn()->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$arwrk = array();
				$arwrk[1] = $rswrk->fields('DispFld');
				$this->insertUserID->ViewValue = $this->insertUserID->DisplayValue($arwrk);
				$rswrk->Close();
			} else {
				$this->insertUserID->ViewValue = $this->insertUserID->CurrentValue;
			}
		} else {
			$this->insertUserID->ViewValue = NULL;
		}
		$this->insertUserID->ViewCustomAttributes = "";

		// insertWhen
		$this->insertWhen->ViewValue = $this->insertWhen->CurrentValue;
		$this->insertWhen->ViewValue = ew_FormatDateTime($this->insertWhen->ViewValue, 9);
		$this->insertWhen->ViewCustomAttributes = "";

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

		// insertUserID
		$this->insertUserID->LinkCustomAttributes = "";
		$this->insertUserID->HrefValue = "";
		$this->insertUserID->TooltipValue = "";

		// insertWhen
		$this->insertWhen->LinkCustomAttributes = "";
		$this->insertWhen->HrefValue = "";
		$this->insertWhen->TooltipValue = "";

		// modifyUserID
		$this->modifyUserID->LinkCustomAttributes = "";
		$this->modifyUserID->HrefValue = "";
		$this->modifyUserID->TooltipValue = "";

		// modifyWhen
		$this->modifyWhen->LinkCustomAttributes = "";
		$this->modifyWhen->HrefValue = "";
		$this->modifyWhen->TooltipValue = "";

		// Call Row Rendered event
		$this->Row_Rendered();
	}

	// Render edit row values
	function RenderEditRow() {
		global $Security, $gsLanguage, $Language;

		// Call Row Rendering event
		$this->Row_Rendering();

		// id
		$this->id->EditAttrs["class"] = "form-control";
		$this->id->EditCustomAttributes = "";
		$this->id->EditValue = $this->id->CurrentValue;
		$this->id->ViewCustomAttributes = "";

		// core_systemID
		$this->core_systemID->EditAttrs["class"] = "form-control";
		$this->core_systemID->EditCustomAttributes = "";

		// core_pageID
		$this->core_pageID->EditAttrs["class"] = "form-control";
		$this->core_pageID->EditCustomAttributes = "";

		// core_page_partID
		$this->core_page_partID->EditAttrs["class"] = "form-control";
		$this->core_page_partID->EditCustomAttributes = "";

		// core_content_typeID
		$this->core_content_typeID->EditAttrs["class"] = "form-control";
		$this->core_content_typeID->EditCustomAttributes = "";

		// contentName
		$this->contentName->EditAttrs["class"] = "form-control";
		$this->contentName->EditCustomAttributes = "";
		$this->contentName->EditValue = $this->contentName->CurrentValue;
		$this->contentName->PlaceHolder = ew_RemoveHtml($this->contentName->FldCaption());

		// contentLabel
		$this->contentLabel->EditAttrs["class"] = "form-control";
		$this->contentLabel->EditCustomAttributes = "";
		$this->contentLabel->EditValue = $this->contentLabel->CurrentValue;
		$this->contentLabel->PlaceHolder = ew_RemoveHtml($this->contentLabel->FldCaption());

		// contentText
		$this->contentText->EditAttrs["class"] = "form-control";
		$this->contentText->EditCustomAttributes = "";
		$this->contentText->EditValue = $this->contentText->CurrentValue;
		$this->contentText->PlaceHolder = ew_RemoveHtml($this->contentText->FldCaption());

		// contentHtml
		$this->contentHtml->EditAttrs["class"] = "form-control";
		$this->contentHtml->EditCustomAttributes = "";
		$this->contentHtml->EditValue = $this->contentHtml->CurrentValue;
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

		// imageWidth
		$this->imageWidth->EditAttrs["class"] = "form-control";
		$this->imageWidth->EditCustomAttributes = "";
		$this->imageWidth->EditValue = $this->imageWidth->CurrentValue;
		$this->imageWidth->PlaceHolder = ew_RemoveHtml($this->imageWidth->FldCaption());

		// imageHeight
		$this->imageHeight->EditAttrs["class"] = "form-control";
		$this->imageHeight->EditCustomAttributes = "";
		$this->imageHeight->EditValue = $this->imageHeight->CurrentValue;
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

		// imageWidthModal
		$this->imageWidthModal->EditAttrs["class"] = "form-control";
		$this->imageWidthModal->EditCustomAttributes = "";
		$this->imageWidthModal->EditValue = $this->imageWidthModal->CurrentValue;
		$this->imageWidthModal->PlaceHolder = ew_RemoveHtml($this->imageWidthModal->FldCaption());

		// imageHeightModal
		$this->imageHeightModal->EditAttrs["class"] = "form-control";
		$this->imageHeightModal->EditCustomAttributes = "";
		$this->imageHeightModal->EditValue = $this->imageHeightModal->CurrentValue;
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

		// contentLink
		$this->contentLink->EditAttrs["class"] = "form-control";
		$this->contentLink->EditCustomAttributes = "";
		$this->contentLink->EditValue = $this->contentLink->CurrentValue;
		$this->contentLink->PlaceHolder = ew_RemoveHtml($this->contentLink->FldCaption());

		// description
		$this->description->EditAttrs["class"] = "form-control";
		$this->description->EditCustomAttributes = "";
		$this->description->EditValue = $this->description->CurrentValue;
		$this->description->PlaceHolder = ew_RemoveHtml($this->description->FldCaption());

		// subContent
		$this->subContent->EditCustomAttributes = "";
		$this->subContent->EditValue = $this->subContent->Options(FALSE);

		// core_contentID
		$this->core_contentID->EditAttrs["class"] = "form-control";
		$this->core_contentID->EditCustomAttributes = "";

		// sequenceOrder
		$this->sequenceOrder->EditAttrs["class"] = "form-control";
		$this->sequenceOrder->EditCustomAttributes = "";
		$this->sequenceOrder->EditValue = $this->sequenceOrder->CurrentValue;
		$this->sequenceOrder->PlaceHolder = ew_RemoveHtml($this->sequenceOrder->FldCaption());

		// core_languageID
		$this->core_languageID->EditAttrs["class"] = "form-control";
		$this->core_languageID->EditCustomAttributes = "";

		// core_statusID
		$this->core_statusID->EditAttrs["class"] = "form-control";
		$this->core_statusID->EditCustomAttributes = "";

		// insertUserID
		// insertWhen
		// modifyUserID
		// modifyWhen
		// Call Row Rendered event

		$this->Row_Rendered();
	}

	// Aggregate list row values
	function AggregateListRowValues() {
	}

	// Aggregate list row (for rendering)
	function AggregateListRow() {

		// Call Row Rendered event
		$this->Row_Rendered();
	}
	var $ExportDoc;

	// Export data in HTML/CSV/Word/Excel/Email/PDF format
	function ExportDocument(&$Doc, &$Recordset, $StartRec, $StopRec, $ExportPageType = "") {
		if (!$Recordset || !$Doc)
			return;
		if (!$Doc->ExportCustom) {

			// Write header
			$Doc->ExportTableHeader();
			if ($Doc->Horizontal) { // Horizontal format, write header
				$Doc->BeginExportRow();
				if ($ExportPageType == "view") {
					if ($this->id->Exportable) $Doc->ExportCaption($this->id);
					if ($this->core_systemID->Exportable) $Doc->ExportCaption($this->core_systemID);
					if ($this->core_pageID->Exportable) $Doc->ExportCaption($this->core_pageID);
					if ($this->core_page_partID->Exportable) $Doc->ExportCaption($this->core_page_partID);
					if ($this->core_content_typeID->Exportable) $Doc->ExportCaption($this->core_content_typeID);
					if ($this->contentName->Exportable) $Doc->ExportCaption($this->contentName);
					if ($this->contentLabel->Exportable) $Doc->ExportCaption($this->contentLabel);
					if ($this->contentText->Exportable) $Doc->ExportCaption($this->contentText);
					if ($this->contentHtml->Exportable) $Doc->ExportCaption($this->contentHtml);
					if ($this->contentImage->Exportable) $Doc->ExportCaption($this->contentImage);
					if ($this->imageWidth->Exportable) $Doc->ExportCaption($this->imageWidth);
					if ($this->imageHeight->Exportable) $Doc->ExportCaption($this->imageHeight);
					if ($this->contentModalImage->Exportable) $Doc->ExportCaption($this->contentModalImage);
					if ($this->imageWidthModal->Exportable) $Doc->ExportCaption($this->imageWidthModal);
					if ($this->imageHeightModal->Exportable) $Doc->ExportCaption($this->imageHeightModal);
					if ($this->contentFile->Exportable) $Doc->ExportCaption($this->contentFile);
					if ($this->contentLink->Exportable) $Doc->ExportCaption($this->contentLink);
					if ($this->description->Exportable) $Doc->ExportCaption($this->description);
					if ($this->subContent->Exportable) $Doc->ExportCaption($this->subContent);
					if ($this->core_contentID->Exportable) $Doc->ExportCaption($this->core_contentID);
					if ($this->sequenceOrder->Exportable) $Doc->ExportCaption($this->sequenceOrder);
					if ($this->core_languageID->Exportable) $Doc->ExportCaption($this->core_languageID);
					if ($this->core_statusID->Exportable) $Doc->ExportCaption($this->core_statusID);
				} else {
					if ($this->id->Exportable) $Doc->ExportCaption($this->id);
					if ($this->core_systemID->Exportable) $Doc->ExportCaption($this->core_systemID);
					if ($this->core_pageID->Exportable) $Doc->ExportCaption($this->core_pageID);
					if ($this->core_page_partID->Exportable) $Doc->ExportCaption($this->core_page_partID);
					if ($this->core_content_typeID->Exportable) $Doc->ExportCaption($this->core_content_typeID);
					if ($this->contentName->Exportable) $Doc->ExportCaption($this->contentName);
					if ($this->contentLabel->Exportable) $Doc->ExportCaption($this->contentLabel);
					if ($this->imageWidth->Exportable) $Doc->ExportCaption($this->imageWidth);
					if ($this->imageHeight->Exportable) $Doc->ExportCaption($this->imageHeight);
					if ($this->imageWidthModal->Exportable) $Doc->ExportCaption($this->imageWidthModal);
					if ($this->imageHeightModal->Exportable) $Doc->ExportCaption($this->imageHeightModal);
					if ($this->subContent->Exportable) $Doc->ExportCaption($this->subContent);
					if ($this->core_contentID->Exportable) $Doc->ExportCaption($this->core_contentID);
					if ($this->sequenceOrder->Exportable) $Doc->ExportCaption($this->sequenceOrder);
					if ($this->core_languageID->Exportable) $Doc->ExportCaption($this->core_languageID);
					if ($this->core_statusID->Exportable) $Doc->ExportCaption($this->core_statusID);
				}
				$Doc->EndExportRow();
			}
		}

		// Move to first record
		$RecCnt = $StartRec - 1;
		if (!$Recordset->EOF) {
			$Recordset->MoveFirst();
			if ($StartRec > 1)
				$Recordset->Move($StartRec - 1);
		}
		while (!$Recordset->EOF && $RecCnt < $StopRec) {
			$RecCnt++;
			if (intval($RecCnt) >= intval($StartRec)) {
				$RowCnt = intval($RecCnt) - intval($StartRec) + 1;

				// Page break
				if ($this->ExportPageBreakCount > 0) {
					if ($RowCnt > 1 && ($RowCnt - 1) % $this->ExportPageBreakCount == 0)
						$Doc->ExportPageBreak();
				}
				$this->LoadListRowValues($Recordset);

				// Render row
				$this->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->ResetAttrs();
				$this->RenderListRow();
				if (!$Doc->ExportCustom) {
					$Doc->BeginExportRow($RowCnt); // Allow CSS styles if enabled
					if ($ExportPageType == "view") {
						if ($this->id->Exportable) $Doc->ExportField($this->id);
						if ($this->core_systemID->Exportable) $Doc->ExportField($this->core_systemID);
						if ($this->core_pageID->Exportable) $Doc->ExportField($this->core_pageID);
						if ($this->core_page_partID->Exportable) $Doc->ExportField($this->core_page_partID);
						if ($this->core_content_typeID->Exportable) $Doc->ExportField($this->core_content_typeID);
						if ($this->contentName->Exportable) $Doc->ExportField($this->contentName);
						if ($this->contentLabel->Exportable) $Doc->ExportField($this->contentLabel);
						if ($this->contentText->Exportable) $Doc->ExportField($this->contentText);
						if ($this->contentHtml->Exportable) $Doc->ExportField($this->contentHtml);
						if ($this->contentImage->Exportable) $Doc->ExportField($this->contentImage);
						if ($this->imageWidth->Exportable) $Doc->ExportField($this->imageWidth);
						if ($this->imageHeight->Exportable) $Doc->ExportField($this->imageHeight);
						if ($this->contentModalImage->Exportable) $Doc->ExportField($this->contentModalImage);
						if ($this->imageWidthModal->Exportable) $Doc->ExportField($this->imageWidthModal);
						if ($this->imageHeightModal->Exportable) $Doc->ExportField($this->imageHeightModal);
						if ($this->contentFile->Exportable) $Doc->ExportField($this->contentFile);
						if ($this->contentLink->Exportable) $Doc->ExportField($this->contentLink);
						if ($this->description->Exportable) $Doc->ExportField($this->description);
						if ($this->subContent->Exportable) $Doc->ExportField($this->subContent);
						if ($this->core_contentID->Exportable) $Doc->ExportField($this->core_contentID);
						if ($this->sequenceOrder->Exportable) $Doc->ExportField($this->sequenceOrder);
						if ($this->core_languageID->Exportable) $Doc->ExportField($this->core_languageID);
						if ($this->core_statusID->Exportable) $Doc->ExportField($this->core_statusID);
					} else {
						if ($this->id->Exportable) $Doc->ExportField($this->id);
						if ($this->core_systemID->Exportable) $Doc->ExportField($this->core_systemID);
						if ($this->core_pageID->Exportable) $Doc->ExportField($this->core_pageID);
						if ($this->core_page_partID->Exportable) $Doc->ExportField($this->core_page_partID);
						if ($this->core_content_typeID->Exportable) $Doc->ExportField($this->core_content_typeID);
						if ($this->contentName->Exportable) $Doc->ExportField($this->contentName);
						if ($this->contentLabel->Exportable) $Doc->ExportField($this->contentLabel);
						if ($this->imageWidth->Exportable) $Doc->ExportField($this->imageWidth);
						if ($this->imageHeight->Exportable) $Doc->ExportField($this->imageHeight);
						if ($this->imageWidthModal->Exportable) $Doc->ExportField($this->imageWidthModal);
						if ($this->imageHeightModal->Exportable) $Doc->ExportField($this->imageHeightModal);
						if ($this->subContent->Exportable) $Doc->ExportField($this->subContent);
						if ($this->core_contentID->Exportable) $Doc->ExportField($this->core_contentID);
						if ($this->sequenceOrder->Exportable) $Doc->ExportField($this->sequenceOrder);
						if ($this->core_languageID->Exportable) $Doc->ExportField($this->core_languageID);
						if ($this->core_statusID->Exportable) $Doc->ExportField($this->core_statusID);
					}
					$Doc->EndExportRow();
				}
			}

			// Call Row Export server event
			if ($Doc->ExportCustom)
				$this->Row_Export($Recordset->fields);
			$Recordset->MoveNext();
		}
		if (!$Doc->ExportCustom) {
			$Doc->ExportTableFooter();
		}
	}

	// Get auto fill value
	function GetAutoFill($id, $val) {
		$rsarr = array();
		$rowcnt = 0;

		// Output
		if (is_array($rsarr) && $rowcnt > 0) {
			$fldcnt = count($rsarr[0]);
			for ($i = 0; $i < $rowcnt; $i++) {
				for ($j = 0; $j < $fldcnt; $j++) {
					$str = strval($rsarr[$i][$j]);
					$str = ew_ConvertToUtf8($str);
					if (isset($post["keepCRLF"])) {
						$str = str_replace(array("\r", "\n"), array("\\r", "\\n"), $str);
					} else {
						$str = str_replace(array("\r", "\n"), array(" ", " "), $str);
					}
					$rsarr[$i][$j] = $str;
				}
			}
			return ew_ArrayToJson($rsarr);
		} else {
			return FALSE;
		}
	}

	// Table level events
	// Recordset Selecting event
	function Recordset_Selecting(&$filter) {

		// Enter your code here	
	}

	// Recordset Selected event
	function Recordset_Selected(&$rs) {

		//echo "Recordset Selected";
	}

	// Recordset Search Validated event
	function Recordset_SearchValidated() {

		// Example:
		//$this->MyField1->AdvancedSearch->SearchValue = "your search criteria"; // Search value

	}

	// Recordset Searching event
	function Recordset_Searching(&$filter) {

		// Enter your code here	
	}

	// Row_Selecting event
	function Row_Selecting(&$filter) {

		// Enter your code here	
	}

	// Row Selected event
	function Row_Selected(&$rs) {

		//echo "Row Selected";
	}

	// Row Inserting event
	function Row_Inserting($rsold, &$rsnew) {

		// Enter your code here
		// To cancel, set return value to FALSE

		return TRUE;
	}

	// Row Inserted event
	function Row_Inserted($rsold, &$rsnew) {

		//echo "Row Inserted"
	}

	// Row Updating event
	function Row_Updating($rsold, &$rsnew) {

		// Enter your code here
		// To cancel, set return value to FALSE

		return TRUE;
	}

	// Row Updated event
	function Row_Updated($rsold, &$rsnew) {

		//echo "Row Updated";
	}

	// Row Update Conflict event
	function Row_UpdateConflict($rsold, &$rsnew) {

		// Enter your code here
		// To ignore conflict, set return value to FALSE

		return TRUE;
	}

	// Grid Inserting event
	function Grid_Inserting() {

		// Enter your code here
		// To reject grid insert, set return value to FALSE

		return TRUE;
	}

	// Grid Inserted event
	function Grid_Inserted($rsnew) {

		//echo "Grid Inserted";
	}

	// Grid Updating event
	function Grid_Updating($rsold) {

		// Enter your code here
		// To reject grid update, set return value to FALSE

		return TRUE;
	}

	// Grid Updated event
	function Grid_Updated($rsold, $rsnew) {

		//echo "Grid Updated";
	}

	// Row Deleting event
	function Row_Deleting(&$rs) {

		// Enter your code here
		// To cancel, set return value to False

		return TRUE;
	}

	// Row Deleted event
	function Row_Deleted(&$rs) {

		//echo "Row Deleted";
	}

	// Email Sending event
	function Email_Sending(&$Email, &$Args) {

		//var_dump($Email); var_dump($Args); exit();
		return TRUE;
	}

	// Lookup Selecting event
	function Lookup_Selecting($fld, &$filter) {

		//var_dump($fld->FldName, $fld->LookupFilters, $filter); // Uncomment to view the filter
		// Enter your code here

	}

	// Row Rendering event
	function Row_Rendering() {

		// Enter your code here	
	}

	// Row Rendered event
	function Row_Rendered() {

		// To view properties of field class, use:
		//var_dump($this-><FieldName>); 

	}

	// User ID Filtering event
	function UserID_Filtering(&$filter) {

		// Enter your code here
	}
}
?>
