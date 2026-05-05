<?
namespace Demo\Rates;

// пространство имен для работы с языковыми файлами
use \Bitrix\Main\Localization\Loc;
// пространство имен для всех исключений в системе
use \Bitrix\Main\SystemException;
// пространство имен для загрузки необходимых файлов, классов, модулей
use \Bitrix\Main\Loader;
// пространство имен для кеша
use \Bitrix\Main\Application;
use \Bitrix\Main\UI\PageNavigation;
use \Demo\Rates\RatesTable;

// основной класс, является оболочкой компонента унаследованного от CBitrixComponent
class RatesFilter extends \CBitrixComponent
{

    // выполняет основной код компонента, аналог конструктора (метод подключается автоматически)
    public function executeComponent()
    {
       try {
            // подключаем метод проверки подключения модуля
            $this->checkModules();
            // подключаем метод подготовки массива $arResult
            $this->getResult();
        } catch (SystemException $e) {
            ShowError($e->getMessage());
        }
    }

    // подключение языковых файлов (метод подключается автоматически)
    public function onIncludeComponentLang()
    {
        Loc::loadMessages(__FILE__);
    }

    // проверяем установку модуля (метод подключается внутри класса try...catch)
    protected function checkModules()
    {
        // если модуль не подключен
        if (!Loader::includeModule('demo.rates')) {
            // выводим сообщение в catch
            throw new SystemException(Loc::getMessage('IBLOCK_MODULE_NOT_INSTALLED'));
        }
    }

    // обработка массива $arParams (метод подключается автоматически)
    public function onPrepareComponentParams($arParams)
    {
        // возвращаем в метод новый массив $arParams     
        return $arParams;
    }

    // подготовка массива $arResult
    protected function getResult()
    {
        $arParams = $this->arParams;
		
		if(in_array('CODE', $arParams['COLUMN_TO_SHOW'])){
			
			// если нет валидного кеша, получаем данные из БД
			if ($this->startResultCache()) {
				// путь для кеша
				$cachePath = "/" . SITE_ID . $this->GetRelativePath();
				// служба пометки кеша тегами
				$taggedCache = Application::getInstance()->getTaggedCache();
				// начинаем кеширование для заданной папки
				$taggedCache->startTagCache($cachePath);
				// помечаем кеш своим тегом
				$taggedCache->registerTag('exchange_rates_filter');
				
				//берем список валют из таблицы
				$arCodes  = RatesTable::GetList(array(
					'select' => ['CODE'],
				))->fetchAll();
				
				$this->arResult['CODES'] = array_column($arCodes, 'CODE');
				
				// записываем кеш
				$taggedCache->endTagCache();

				// сохраняем полученные данные в кеш
				$this->EndResultCache();
			}
		}
		
		$this->arResult['COLUMN_TO_SHOW'] = $arParams['COLUMN_TO_SHOW'];
		
		// подключаем шаблон и без записи в кеш
        $this->IncludeComponentTemplate();
    }
}
