<?php

$dictionary = array(
	'APP_READIT_URLS_TAB' => 'ReadIt URLs',
	'APP_READIT_CHANNELS_TAB' => 'ReadIt Channels',
	'APP_READIT_FAVORITE' => 'Favorite:',
	'APP_READIT_CHANNEL_ID' => 'Channel ID:',
	'APP_READIT_PAGES' => 'Pages:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
