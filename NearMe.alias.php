<?php
/**
 * Aliases for special pages provided by NearMe.
 *
 * Canonical name is NearMe. Nearby is kept as an alias because it was the
 * canonical name up to 0.2.x, so existing links to Special:Nearby keep working.
 * Core gives canonical names precedence over aliases: on a wiki that also runs
 * Extension:NearbyPages, Special:Nearby opens NearbyPages instead.
 *
 * @file
 */

$specialPageAliases = [];

/** English (English) */
$specialPageAliases['en'] = [
	'NearMe' => [ 'NearMe', 'Nearby' ],
];
