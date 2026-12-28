<?php

$dictionary = array(
	'APP_READIT_URLS_TAB' => 'URL-адреси ReadIt',
	'APP_READIT_CHANNELS_TAB' => 'Канали ReadIt',
	'APP_READIT_FAVORITE' => 'Обране:',
	'APP_READIT_CHANNEL_ID' => 'ID каналу:',
	'APP_READIT_PAGES' => 'Сторінки:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
