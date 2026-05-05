<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if (!\Bitrix\Main\Loader::includeModule('iblock'))
    return;

$arColumns = ['CODE' => GetMessage("CODE"), 'DATE' => GetMessage("DATE"), 'COURSE' => GetMessage("COURSE")];

// настройки компонента, формируем массив $arParams
$arComponentParameters = array(
    // основной массив с параметрами
    'PARAMETERS' => array(
        // настройки кэширования
        'CACHE_TIME' => array(
            'DEFAULT' => 3600
        ),
		// количество валют на странице
        "RATES_COUNT" => Array(
			"PARENT" => "BASE",
			"NAME" => GetMessage("RATES_COUNT"),
			"TYPE" => "STRING",
			"DEFAULT" => "20",
		),
		"COLUMN_TO_SHOW" => array(
			"PARENT" => "BASE",
			"NAME" => GetMessage("COLUMN_TO_SHOW"),
			"TYPE" => "LIST",
			"VALUES" => $arColumns,
			"MULTIPLE" => "Y",
		),
		"ENABLE_FILTER" => array(
			"PARENT" => "BASE",
			"NAME" => GetMessage("ENABLE_FILTER"),
			"TYPE" => "CHECKBOX",
		),
    ),
);

CIBlockParameters::AddPagerSettings(
	$arComponentParameters,
	GetMessage("PAGER_TITLE"), //$pager_title
	true, //$bDescNumbering
	true, //$bShowAllParam
	true, //$bBaseLink
	$arCurrentValues["PAGER_BASE_LINK_ENABLE"]==="Y" //$bBaseLinkEnabled
);