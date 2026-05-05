<?
defined('B_PROLOG_INCLUDED') and (B_PROLOG_INCLUDED === true) or die();

// пространство имен для подключений ланговых файлов
use Bitrix\Main\Localization\Loc;

// подключение ланговых файлов
Loc::loadMessages(__FILE__);

// сформируем верхний пункт меню
$aMenu = array(
    // пункт меню в разделе Контент
    'parent_menu' => 'global_menu_services',
    // сортировка
    'sort' => 1,
    // название пункта меню
    'text' => "Курсы валют",
    // ссылка для перехода
    'url' => 'exchange_rates_list.php?lang=' . LANGUAGE_ID,
	"icon" => "form_menu_icon"
);

// возвращаем основной массив $aMenu
return $aMenu;
