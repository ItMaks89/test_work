<?
// пространство имен модуля
namespace Demo\Rates;

// пространство имен для ORM
use \Bitrix\Main\Entity;
// пространство имен для кеша
use \Bitrix\Main\Application;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\FloatField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\BooleanField;

// сущность ORM унаследованная от DataManager
class RatesTable extends Entity\DataManager
{
	/**
	 * Returns DB table name for entity.
	 *
	 * @return string
	 */
	public static function getTableName()
	{
		return 'exchange_rates';
	}

	/**
	 * Returns entity map definition.
	 *
	 * @return array
	 */
	public static function getMap()
	{
		return [
			new IntegerField(
				'ID',
				[
					'primary' => true,
					'autocomplete' => true,
				]
			),
			// активность
			new BooleanField(
				'ACTIVE',
				[
					"values" => array('N', 'Y')
				]
			),
			new TextField(
				'CODE',
				[
					'required' => true,
				]
			),
			new DatetimeField(
				'DATE',
				[
					'required' => true,
				]
			),
			new FloatField(
				'COURSE',
				[
					'required' => true,
				]
			),
		];
	}

	// очистка тегированного кеша при добавлении
	public static function onAfterAdd(Entity\Event $event)
	{
		RatesTable::clearCache();
	}
	// очистка тегированного кеша при изменении
	public static function onAfterUpdate(Entity\Event $event)
	{
		RatesTable::clearCache();
	}
	// очистка тегированного кеша при удалении
	public static function onAfterDelete(Entity\Event $event)
	{
		RatesTable::clearCache();
	}
	// основной метод очистки кеша по тегу
	public static function clearCache()
	{
		// служба пометки кеша тегами
		$taggedCache = Application::getInstance()->getTaggedCache();
		$taggedCache->clearByTag('exchange_rates');
	}
}
