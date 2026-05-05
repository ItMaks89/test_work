<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_before.php');

use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Loader;
use \Bitrix\Main\Application;

$module_id = 'demo.rates';

Loader::includeModule($module_id);

$POST_RIGHT = $APPLICATION->GetGroupRight($module_id);
if ($POST_RIGHT < 'W')
    $APPLICATION->AuthForm(GetMessage('ACCESS_DENIED'));

$request = Application::getInstance()->getContext()->getRequest();

if ($request->isPost() && check_bitrix_sessid())
{
    $active = $request->getPost('ACTIVE') ?? 'N';
	$code   = trim($request->getPost('CODE'));
    $date   = trim($request->getPost('DATE'));
    $course = str_replace(',', '.', $request->getPost('COURSE'));

    $errors = [];

    if (!$code)
        $errors[] = Loc::getMessage('ERROR_EMPTY_CODE');
    if (!$course || !is_numeric($course))
        $errors[] = Loc::getMessage('ERROR_INVALID_COURSE');

    if (empty($errors))
    {
        $result = \Demo\Rates\RatesTable::add([
			'ACTIVE' => $active,
			'CODE' => $code, 
			'DATE' => new \Bitrix\Main\Type\DateTime(date($date)),
			'COURSE' => $course
		]);
		
		if ($result->isSuccess()) {
			$id = $result->getId();
			$link = "/bitrix/admin/exchange_rates_edit.php?ID=".$id."&lang=".LANG;
			LocalRedirect($link);
		}   
    }
}

$APPLICATION->SetTitle(Loc::getMessage('ADD_EXCHANGE_RATE'));
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_after.php');
?>

<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $error): ?>
        <div style="color:red;"><?= $error ?></div>
    <?php endforeach; ?>
<?php endif; ?>

<?php
$aTabs = [
    ['DIV' => 'edit1', 'TAB' => Loc::getMessage('ADD_EXCHANGE_RATE'), 'TITLE' => Loc::getMessage('ADD_EXCHANGE_RATE')],
];
$tabControl = new CAdminTabControl("tabControl", $aTabs);
$tabControl->Begin();
?>
<form method="post" action="">
<?= bitrix_sessid_post() ?>
<?php $tabControl->BeginNextTab(); ?>
<tr>
    <td><?= Loc::getMessage('ACTIVE') ?>:</td>
    <td><input type="checkbox" name="ACTIVE" value="Y"></td>
</tr>
<tr>
    <td><?= Loc::getMessage('CODE') ?>:</td>
    <td><input type="text" name="CODE" size="10" value="<?= htmlspecialcharsbx( $request->getPost('CODE')) ?>"></td>
</tr>
<tr>
    <td><?= Loc::getMessage('DATE') ?>:</td>
    <td><?echo  CAdminCalendar::CalendarDate('DATE', $dateValue, 'DATE_FIELD', ['format' => 'YYYY-MM-DD HH:MI:SS', 'showTime' => true]);?></td>
</tr>
<tr>
    <td><?= Loc::getMessage('COURSE') ?>:</td>
    <td><input type="text" name="COURSE" size="10" value="<?= htmlspecialcharsbx( $request->getPost('COURSE')) ?>"></td>
</tr>
<?php $tabControl->Buttons(); ?>
<input type="submit" name="save" value="<?= Loc::getMessage('SAVE') ?>" class="adm-btn-save">
<?php $tabControl->End(); ?>
</form>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_admin.php');
?>