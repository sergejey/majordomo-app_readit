<?php

$dictionary = array(
	'APP_READIT_URLS_TAB' => 'URL-адреса ReadIt',
	'APP_READIT_CHANNELS_TAB' => 'Каналы ReadIt',
	'APP_READIT_FAVORITE' => 'Избранное:',
	'APP_READIT_CHANNEL_ID' => 'ID канала:',
	'APP_READIT_PAGES' => 'Страницы:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
