<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<?
// пространство имен для работы с языковыми файлами
use Bitrix\Main\Localization\Loc;
if(!in_array('DATE', $arResult['COLUMN_TO_SHOW']) && !in_array('COURSE', $arResult['COLUMN_TO_SHOW']) && !in_array('CODE', $arResult['COLUMN_TO_SHOW']))
	return;
?>

<div class="filter-container">
    <h2><?=Loc::getMessage('TEMPLATE_FILTER')?></h2>

	<?if(in_array('DATE', $arResult['COLUMN_TO_SHOW'])):?>
		<div class="filter-group">
		  <label><?=Loc::getMessage('TEMPLATE_DATE')?></label>
		  <div class="date-inputs">
			<input type="date" id="date-from" placeholder="<?=Loc::getMessage('TEMPLATE_FROM')?>">
			<input type="date" id="date-to" placeholder="<?=Loc::getMessage('TEMPLATE_TO')?>">
		  </div>
		</div>
	<?endif;?>
	<?if(in_array('COURSE', $arResult['COLUMN_TO_SHOW'])):?>
		<div class="filter-group">
		  <label><?=Loc::getMessage('TEMPLATE_COURSE')?></label>
		  <div class="number-inputs">
			<input type="number" step="0.01" placeholder="<?=Loc::getMessage('TEMPLATE_FROM')?>" id="rate-from">
			<span>—</span>
			<input type="number" step="0.01" placeholder="<?=Loc::getMessage('TEMPLATE_TO')?>" id="rate-to">
		  </div>
		</div>
	<?endif;?>
	<?if(in_array('CODE', $arResult['COLUMN_TO_SHOW'])):?>
		<div class="filter-group">
		  <label><?=Loc::getMessage('TEMPLATE_CODE')?></label>
		  <div class="checkbox-group">
			<?foreach($arResult['CODES'] as $code):?>
				<label><input type="checkbox" value="<?=$code?>"><?=$code?></label>
			<?endforeach;?>
		  </div>
		</div>
	<?endif;?>
    <button class="filter-btn"><?=Loc::getMessage('TEMPLATE_FILTER_BTN')?></button>
</div>