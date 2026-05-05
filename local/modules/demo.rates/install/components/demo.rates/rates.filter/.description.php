<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

// пространство имен для работы с языковыми файлами
use \Bitrix\Main\Localization\Loc;

$arComponentDescription = array(
    'NAME' => Loc::getMessage('COMPONENT_FILTER_NAME'),
    'DESCRIPTION' => Loc::getMessage('COMPONENT_FILTER_DESCRIPTION'),
    // показывать кнопку очистки кеша
    'CACHE_PATH' => 'Y',
    // порядок сортировки в визуальном редакторе
    'SORT' => 30,
    // признак комплексного компонента
    'COMPLEX' => 'N',
    // расположение компонента в визуальном редакторе                                                   
    'PATH' => array(
        // идентификатор верхнего уровеня в редакторе                                            
        'ID' => 'demorates_components',
        // название верхнего уровня в редакторе                                    
        'NAME' => Loc::getMessage('COMPONENT_FILTER_PATH_NAME'),
    )
);
