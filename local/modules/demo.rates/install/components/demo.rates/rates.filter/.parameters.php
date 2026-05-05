<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Loader;

if (!Loader::includeModule('iblock'))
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
		// отображаемые поля
        "COLUMN_TO_SHOW" => array(
			"PARENT" => "BASE",
			"NAME" => GetMessage("COLUMN_TO_SHOW"),
			"TYPE" => "LIST",
			"VALUES" => $arColumns,
			"MULTIPLE" => "Y",
		),
	),
);