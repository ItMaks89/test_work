<?
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");

use Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Loader;
use \Bitrix\Main\Type\DateTime;
use \Demo\Rates\RatesTable;

$APPLICATION->SetTitle("Список валют");

$module_id = 'demo.rates';
$tableRates = "exchange_rates";
$sTableID = "tbl_rates"; // ID таблицы
$moduleAccessLevel = $APPLICATION->GetGroupRight($module_id);

if ($moduleAccessLevel == "D")
    $APPLICATION->AuthForm(Loc::getMessage("ACCESS_DENIED"));

// подключаем модуль для того что бы был видем класс ORM
Loader::includeModule($module_id);

$sTableID = "tbl_rates";

$oSort = new CAdminSorting($sTableID, "ID", "desc");
$lAdmin = new CAdminUiList($sTableID, $oSort);

$arFilterFields = Array(
	"find_id",
	"find_active",
	"find_code",
	"find_date",
	"find_course"
);

$lAdmin->InitFilter($arFilterFields);

$arFilter = Array(
	"ID" => $find_id,
	"ACTIVE" => $find_active,
	"CODE" => $find_code,
	"DATE" => $find_date,
	"COURSE" => $find_course
);

$filterFields = array(
	array(
		"id" => "ID",
		"name" => "ID",
		"filterable" => "",
		"default" => true
	),
	array(
		"id" => "ACTIVE",
		"name" =>  Loc::getMessage("ACTIVE"),
		"type" => "checkbox",
		"filterable" => "",
		"default" => true
	),
	array(
		"id" => "CODE",
		"name" => Loc::getMessage("CODE"),
		"type" => "string",
		"filterable" => "",
		"default" => true
	),
	array(
		"id" => "DATE",
		"name" => Loc::getMessage("DATE"),
		"type" => "date",
		"default" => true
	),
	array(
		"id" => "COURSE",
		"name" => GetMessage("COURSE"),
		"filterable" => "",
		"type" => "number",
		"default" => true
	),
);

$lAdmin->AddFilter($filterFields, $arFilter);

//сформируем заголовки таблицы
$headers = array(); 
$headers [] = array(       
	"id"    =>"ID",
    "content"  =>"ID",
    "sort"    =>"ID",
    "default"  =>true
);

$headers [] = array(       
	"id"    =>"ACTIVE",
    "content"  =>GetMessage("ACTIVE"),
    "sort"    =>"ACTIVE",
	"default"  =>true
);

$headers [] = array(       
	"id"    =>"CODE",
    "content"  =>GetMessage("CODE"),
    "sort"    =>"CODE",
	"default"  =>true
);

$headers [] = array(       
	"id"    =>"DATE",
    "content"  =>GetMessage("DATE"),
    "sort"    =>"DATE",
	"default"  =>true
);

$headers [] = array(       
	"id"    =>"COURSE",
    "content"  =>GetMessage("COURSE"),
    "sort"    =>"COURSE",
	"default"  =>true
);

$lAdmin->AddHeaders($headers);

$arFilter = array_filter($arFilter, function($value) {
      return $value !== null && $value !== '' && $value !== false;
});

if ($moduleAccessLevel>="W")
{
	if($lAdmin->EditAction())
	{
		foreach($FIELDS as $ID=>$arFields)
		{
			$ID = IntVal($ID);
			
			if(!$lAdmin->IsUpdated($ID))
				continue;

			foreach($arFields as $key=>$value){
				$arData[$key]=$value;
			}
			
			$arData['DATE'] = new DateTime($arData['DATE'], 'd.m.Y H:i:s');
			
			RatesTable::update($ID, $arData);
		}
	}

	if(($arID = $lAdmin->GroupAction()))
	{
		if (!empty($_REQUEST["action_all_rows_".$sTableID]) && $_REQUEST["action_all_rows_".$sTableID] === "Y")
		{
			$rsData = RatesTable::getList(array(
					'select' => array('ID'),
					'filter' => $arFilter
				)
			)->fetchAll();
			
			foreach($rsData as $data){
				$arID[] = $data['ID'];
			}
		}

		foreach($arID as $ID)
		{
			if(strlen($ID)<=0)
				continue;
			
			foreach($arFields as $key=>$value){
				$arData[$key]=$value;
			}
		
			switch($_REQUEST['action'])
			{
				case "delete":
					RatesTable::delete($ID);
					break;
				case "activate":
				case "deactivate":
					$arData["ACTIVE"] = ($_REQUEST['action']=="activate"?"Y":"N");
					RatesTable::update($ID, $arData);
					break;
			}
		}
	}
}




// ******************************************************************** //
//                ВЫБОРКА ЭЛЕМЕНТОВ СПИСКА                              //
// ******************************************************************** //

$rsData = RatesTable::getList(array(
        'select' => array('*'),
        'order' => array($by => $order),
		'filter' => $arFilter
    )
);

$rsData = new CAdminUiResult($rsData, $sTableID);
$rsData->NavStart();

$lAdmin->SetNavigationParams($rsData);

// ******************************************************************** //
//                ПОДГОТОВКА СПИСКА К ВЫВОДУ                            //
// ******************************************************************** //



//получим данные для таблицы
while($arRes = $rsData->NavNext(true, "f_")){

  $element_edit_link = "exchange_rates_edit.php?ID=".$f_ID."&lang=".LANG;	
	
	
  $row =& $lAdmin->AddRow($f_ID, $arRes, $element_edit_link, Loc::getMessage("EDIT"));
  $row->AddCheckField("ACTIVE");
  $row->AddInputField("CODE", array("size"=>20));
  $row->AddInputField("DATE", array("type" => "calendar"));
  $row->AddInputField("COURSE", array("size"=>20));
  // сформируем контекстное меню
  $arActions = array();

  // редактирование элемента
  $arActions[] = array(
      "ICON"=>"edit",
      "DEFAULT"=>true,
      "TEXT"=>GetMessage("EDIT"),
      "ACTION"=>$lAdmin->ActionRedirect($element_edit_link)
  );    
  // удаление элемента
  if ($POST_RIGHT>="W")
      $arActions[] = array(
        "ICON"=>"delete",
        "TEXT"=>GetMessage("DELETE_"),
        "ACTION"=>"if(confirm('".GetMessage("DELETE_")."')) ".$lAdmin->ActionDoGroup($f_PROFILE_ID, "delete")
  );
  // вставим разделитель
  $arActions[] = array("SEPARATOR"=>true);
  // применим контекстное меню к строке
  $row->AddActions($arActions);
}

$lAdmin->AddFooter(
	array(
		array(
			"title"=>Loc::getMessage("MAIN_ADMIN_LIST_SELECTED"),
			"value"=>$rsData->SelectedRowsCount()
		),
		array(
			"counter"=>true,
			"title"=>Loc::getMessage("MAIN_ADMIN_LIST_CHECKED"),
			"value"=>"0"
		),
	)
);

if ($moduleAccessLevel>="W")
{
	$aContext = array(
	  array(
		"TEXT"=>GetMessage("ADD"),
		"LINK"=>"exchange_rates_add.php?lang=".LANG,
		"TITLE"=>GetMessage("ADD"),
		"ICON"=>"btn_new",
	  ),
	);
	
	$lAdmin->AddAdminContextMenu($aContext);
	
	$lAdmin->AddGroupActionTable(
		Array(
			"edit"=>true,
			"delete"=>true,
			"for_all"=>true,
			"activate"=>'Активировать',
			"deactivate"=>'Деактивировать'
		)
	);
}
else
{
	$lAdmin->AddAdminContextMenu(array());
}

$lAdmin->CheckListMode();

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");

$lAdmin->DisplayFilter($filterFields);
$lAdmin->DisplayList();

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php");