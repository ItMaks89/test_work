<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<?
// пространство имен для работы с языковыми файлами
use Bitrix\Main\Localization\Loc;
?>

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