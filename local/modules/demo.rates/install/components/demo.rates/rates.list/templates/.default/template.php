<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<?
// пространство имен для работы с языковыми файлами
use Bitrix\Main\Localization\Loc;
?>

<?$APPLICATION->ShowViewContent('rate_filter');?>
<div id="tableData" data-ar-params="<?=$this->__component->getSignedParameters();?>" data-addi-signed="<?=$arResult['additionalSignedParams']?>">
	<table>
	  <thead>
		<tr>
		  <th>№</th>
			<?foreach($arParams['COLUMN_TO_SHOW'] as $title):?>
				<th><?=Loc::getMessage('TEMPLATE_'.$title)?></th>
			<?endforeach;?>
		</tr>
	  </thead>
	  <tbody>
		<?foreach($arResult['RATES'] as $key => $rate):?>
			<tr>
				<td><?=$key+1?></td>
				<?foreach($rate as $value):?>
					<td><?=$value?></td>
				<?endforeach;?>
			</tr>
		<?endforeach;?>
	  </tbody>
	</table>

	<?
	$APPLICATION->IncludeComponent(
	   "bitrix:main.pagenavigation",
	   $arParams['PAGER_TEMPLATE'],
	   array(
		  "NAV_OBJECT" => $arResult['NAV'],
		  "SEF_MODE" => "N",
	   ),
	   false
	);
	?>
</div>	