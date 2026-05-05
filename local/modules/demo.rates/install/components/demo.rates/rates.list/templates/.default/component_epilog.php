<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
if(!$this->__template) {
    $this->InitComponentTemplate();
}

if($this->arParams['ENABLE_FILTER'] == 'Y'):
	$this->__template->SetViewTarget('rate_filter');
?>
	
	<?$APPLICATION->IncludeComponent(
	"demo.rates:rates.filter", 
	".default", 
	[
		"COMPONENT_TEMPLATE" => ".default",
		"COLUMN_TO_SHOW" => [
			0 => "CODE",
			1 => "DATE",
			2 => "COURSE",
		],
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600"
	],
	false
);?>
<?
	$this->__template->EndViewTarget();
endif;	
?>