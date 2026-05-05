<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
use \Bitrix\Main\Component\ParameterSigner;
$arResult['additionalSignedParams'] = ParameterSigner::signParameters($this->__component->getName().'_additional', $this->GetFolder());
?>