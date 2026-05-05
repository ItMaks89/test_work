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
use \Bitrix\Main\Engine\ActionFilter;
use \Bitrix\Main\Component\ParameterSigner;

// основной класс, является оболочкой компонента унаследованного от CBitrixComponent
class RatesList extends \CBitrixComponent implements \Bitrix\Main\Engine\Contract\Controllerable
{

    public function configureActions()
	{
		return [
			'ajaxRequest' => [
				'-prefilters' => [
					ActionFilter\Authentication::class
				],
				'+prefilters' => [
					new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST])
				]
			]
		];
	}
	
	// выполняет основной код компонента, аналог конструктора (метод подключается автоматически)
    public function executeComponent()
    {
       try {
            // подключаем метод проверки подключения модуля
            $this->checkModules();
			
			// Параметры для кеширования
			$cacheTime = $this->arParams['CACHE_TIME'];
			
			$page = Application::getInstance()->getContext()->getRequest()->getQuery('exchange_rate_page');
			
			$cacheAdditionalId = [
				$this->arParams['RATES_COUNT'],
				$this->arParams['COLUMN_TO_SHOW'],
				$page
			];
			
			// Если включено разделение кеша по группам пользователей
			if ($this->arParams['CACHE_GROUPS'] === true) {
				$cacheAdditionalId[] = $GLOBALS['USER']->GetUserGroupArray();
			}
			
			if ($this->startResultCache($cacheTime, $cacheAdditionalId)) {
				// Этот код выполнится только если кеша нет или он устарел
				$this->getResult();
				
				$this->endResultCache();
			}
			
			// Подключаем шаблон (данные сохранятся в кеш)
			$this->includeComponentTemplate();
			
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
            self::showComponentError(Loc::getMessage('IBLOCK_MODULE_NOT_INSTALLED'));
        }
    }
	
	protected function listKeysSignedParameters()
    {
		return ['COLUMN_TO_SHOW'];
    }

    protected static function prepareComponentData($arParams, $filterData=[])
	{
		$nav = new PageNavigation("exchange_rate_page");
			
		$nav->allowAllRecords(true)
		->setPageSize($arParams['RATES_COUNT']) // Кол-во элементов на странице
		->initFromUri();
		
		$arFilter['ACTIVE'] = 'Y';
		
		if($filterData['DATE']['from']){
			$dateFrom = explode('-', $filterData['DATE']['from']);
			$arFilter['>=DATE'] = $dateFrom[2].'.'.$dateFrom[1].'.'.$dateFrom[0];
		}
		
		if($filterData['DATE']['to']){
			$dateTo = explode('-', $filterData['DATE']['to']);
			$arFilter['<=DATE'] = $dateTo[2].'.'.$dateTo[1].'.'.$dateTo[0];
		}
		
		if($filterData['COURSE']['from']){
			$arFilter['>=COURSE'] = $filterData['COURSE']['from'];
		}
		
		if($filterData['COURSE']['to']){
			$arFilter['<=COURSE'] = $filterData['COURSE']['to'];
		}
		
		if($filterData['CODE']){
			$arFilter['CODE'] = $filterData['CODE'];
		}
		
		$res  = RatesTable::GetList(array(
			'select' => $arParams['COLUMN_TO_SHOW'],
			'filter' => $arFilter,
			'offset' => $nav->getOffset(),
			'limit' => $nav->getLimit(),
			'count_total' => true
		));
		
		$nav->setRecordCount($res->getCount());
		
		$data['NAV'] = $nav;
		$data['RATES'] = $res->fetchAll();
		
		return $data;
	}
	
	// обработка массива $arParams (метод подключается автоматически)
    public function onPrepareComponentParams($arParams)
    {
        // время кеширования
        if (!isset($arParams['CACHE_TIME'])) {
            $arParams['CACHE_TIME'] = 3600;
        } else {
            $arParams['CACHE_TIME'] = intval($arParams['CACHE_TIME']);
        }
		
		$arParams['RATES_COUNT'] = intval($arParams['RATES_COUNT']);
		if ($arParams['RATES_COUNT'] <= 0) {
			$arParams['RATES_COUNT'] = 3;
		}
		
		// возвращаем в метод новый массив $arParams     
        return $arParams;
    }

    // подготовка массива $arResult
    protected function getResult()
    {
        $this->arResult = self::prepareComponentData($this->arParams);
	}
	
	public function ajaxRequestAction($addiSigned = null, $filterData = null)
	{
		if(!$addiSigned || !$filterData){
			return false;
		}
		
		$templateFolder = ParameterSigner::unsignParameters($this->getName().'_additional', $addiSigned);
		
		if(!$templateFolder){
			self::showComponentError(Loc::getMessage('IBLOCK_MODULE_NOT_INSTALLED'));
		}
		
		$this->checkModules();
		
		// время кеширования
        if (!isset($this->arParams['CACHE_TIME'])) {
           $cacheTime = 3600;
        } else {
            $cacheTime = intval($this->arParams['CACHE_TIME']);
        }
		
		// Формируем уникальный ключ для кеша на основе параметров запроса
		$cacheId = md5(serialize($this->arParams) . serialize($filterData));
		$cache = Application::getInstance()->getCache();
		
		
		if ($cache->initCache($cacheTime, $cacheId, "/demo_rates_ajax")) {
			// Если данные есть в кеше, выводим их
			$content = $cache->getVars();
		} else {
			// Иначе генерируем данные
			ob_start();
			$this->arResult = self::prepareComponentData($this->arParams, $filterData);
			$this->IncludeComponentTemplate('ajax', $templateFolder);
			$content = ob_get_clean();
			
			// Сохраняем результат в кеш и выводим на экран
			$cache->startDataCache();
			$cache->endDataCache($content);
		}
		
		return $content;
	}
	
	protected static function showComponentError($error)
	{
		throw new SystemException($error);
	}
}
