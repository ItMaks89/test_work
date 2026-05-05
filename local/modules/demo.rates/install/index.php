<?
// пространство имен для подключений ланговых файлов
use \Bitrix\Main\Localization\Loc;
// пространство имен для управления (регистрации/удалении) модуля в системе/базе
use \Bitrix\Main\ModuleManager;
// пространство имен для работы с параметрами модулей хранимых в базе данных
use \Bitrix\Main\Config\Option;
// пространство имен с абстрактным классом для любых приложений, любой конкретный класс приложения является наследником этого абстрактного класса
use \Bitrix\Main\Application;
// пространство имен для работы c ORM
use \Bitrix\Main\Entity\Base;
// пространство имен для автозагрузки модулей
use \Bitrix\Main\Loader;
// пространство имен для событий
use \Bitrix\Main\EventManager;
use \Bitrix\Main\Type\DateTime;

// подключение ланговых файлов
Loc::loadMessages(__FILE__);

class Demo_Rates extends CModule
{
    // переменные модуля
    public  $MODULE_ID;
    public  $MODULE_VERSION;
    public  $MODULE_VERSION_DATE;
    public  $MODULE_NAME;
    public  $MODULE_DESCRIPTION;
    public  $PARTNER_NAME;
    public  $PARTNER_URI;
    public  $SHOW_SUPER_ADMIN_GROUP_RIGHTS;
    public  $MODULE_GROUP_RIGHTS;
    public  $errors;

    // конструктор класса, вызывается автоматически при обращение к классу
    function __construct()
    {
        // создаем пустой массив для файла version.php
        $arModuleVersion = array();
        // подключаем файл version.php
        include_once(__DIR__ . '/version.php');

        // версия модуля
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        // дата релиза версии модуля
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        // id модуля
        $this->MODULE_ID = "demo.rates";
        // название модуля
        $this->MODULE_NAME = "Курсы валют";
        // описание модуля
        $this->MODULE_DESCRIPTION = "Тестовый модуль для отображения курса валют";
        // имя партнера выпустившего модуль
        $this->PARTNER_NAME = "Тарасов Максим";
        // если указано, то на странице прав доступа будут показаны администраторы и группы
        $this->SHOW_SUPER_ADMIN_GROUP_RIGHTS = 'Y';
        // если указано, то на странице редактирования групп будет отображаться этот модуль
        $this->MODULE_GROUP_RIGHTS = 'Y';
    }

    // метод отрабатывает при установке модуля
    function DoInstall()
    {
        // глобальная переменная с обстрактным классом
        global $APPLICATION;
        // регистрируем модуль в системе
        ModuleManager::RegisterModule("demo.rates");
        // создаем таблицы баз данных, необходимые для работы модуля
        $this->InstallDB();
        // создаем первую и единственную запись в БД
        $this->addData();
        // копируем файлы, необходимые для работы модуля
        $this->InstallFiles();

        // для успешного завершения, метод должен вернуть true
        return true;
    }

    // метод отрабатывает при удалении модуля
    function DoUninstall()
    {
        // глобальная переменная с обстрактным классом
        global $APPLICATION;
        // удаляем таблицы баз данных, необходимые для работы модуля
        $this->UnInstallDB();
        // удаляем файлы, необходимые для работы модуля
        $this->UnInstallFiles();
        // удаляем регистрацию модуля в системе
        ModuleManager::UnRegisterModule("demo.rates");

        // для успешного завершения, метод должен вернуть true
        return true;
    }

    // метод для создания таблицы баз данных
    function InstallDB()
    {
        // подключаем модуль для того что бы был видем класс ORM
        Loader::includeModule($this->MODULE_ID);
        
		if (!Application::getConnection(\Demo\Rates\RatesTable::getConnectionName())->isTableExists(Base::getInstance('\Demo\Rates\RatesTable')->getDBTableName())) {
            // eсли таблицы не существует, то создаем её по ORM сущности
            Base::getInstance('\Demo\Rates\RatesTable')->createDbTable();
        }
    }

    // метод для удаления таблицы баз данных
    function UnInstallDB()
    {
        // подключаем модуль для того что бы был видем класс ORM
        Loader::includeModule($this->MODULE_ID);
        // делаем запрос к бд на удаление таблицы, если она существует, по подключению к бд класса Application с параметром подключения ORM сущности
        Application::getConnection(\Demo\Rates\RatesTable::getConnectionName())->queryExecute('DROP TABLE IF EXISTS ' . Base::getInstance('\Demo\Rates\RatesTable')->getDBTableName());

        // удаляем параметры модуля из базы данных битрикс
        Option::delete($this->MODULE_ID);
    }

    // метод для копирования файлов модуля при установке
    function InstallFiles()
    {
        // скопируем файлы на страницы админки из папки в битрикс, копирует одноименные файлы из одной директории в другую директорию
        CopyDirFiles(
            __DIR__ . "/admin",
            $_SERVER["DOCUMENT_ROOT"] . "/bitrix/admin",
            true, // перезаписывает файлы
            true  // копирует рекурсивно
        );
		
		// скопируем компоненты из папки в битрикс, копирует одноименные файлы из одной директории в другую директорию
		if (is_dir($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/demo.rates/")){
			CopyDirFiles(
				__DIR__ . "/components",
				$_SERVER["DOCUMENT_ROOT"] . "/bitrix/components",
				true, // перезаписывает файлы
				true  // копирует рекурсивно
			);
		}

        if (is_dir($_SERVER["DOCUMENT_ROOT"] . "/local/modules/demo.rates/")){
			CopyDirFiles(
				__DIR__ . "/components",
				$_SERVER["DOCUMENT_ROOT"] . "/local/components",
				true, // перезаписывает файлы
				true  // копирует рекурсивно
			);
		}
        

        // для успешного завершения, метод должен вернуть true
        return true;
    }

    // метод для удаления файлов модуля при удалении
    function UnInstallFiles()
    {
        // удалим файлы из папки в битрикс на страницы админки, удаляет одноименные файлы из одной директории, которые были найдены в другой директории, функция не работает рекурсивно
        DeleteDirFiles(
            __DIR__ . "/admin",
            $_SERVER["DOCUMENT_ROOT"] . "/bitrix/admin"
        );
		
		// удалим компонент из папки в битрикс 
        if (is_dir($_SERVER["DOCUMENT_ROOT"] . "/bitrix/components/" . $this->MODULE_ID)){
			// удаляет папка из указанной директории, функция работает рекурсивно
            DeleteDirFilesEx(
                "/bitrix/components/" . $this->MODULE_ID
            );
		}
		
		// удалим компонент из папки в битрикс 
        if (is_dir($_SERVER["DOCUMENT_ROOT"] . "/local/components/" . $this->MODULE_ID)){
			// удаляет папка из указанной директории, функция работает рекурсивно
            DeleteDirFilesEx(
                "/local/components/" . $this->MODULE_ID
            );
		}

        // для успешного завершения, метод должен вернуть true
        return true;
    }

    // заполнение таблиц тестовыми данными
    function addData()
    {
        // подключаем модуль для видимости ORM класса
        Loader::includeModule($this->MODULE_ID);

        // добавляем запись в таблицу БД
        \Demo\Rates\RatesTable::add(
            array(
                "ACTIVE" => "Y",
                "CODE" => "USD",
				"DATE" => new DateTime(date("d.m.Y H:i:s")),
				"COURSE" => 74.97
            )
        );

        // для успешного завершения, метод должен вернуть true
        return true;
    }

}
