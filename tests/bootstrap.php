<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use OCP\App\IAppManager;
use OCP\Server;

$serverRoot = getenv('NEXTCLOUD_SERVER_ROOT');
if ($serverRoot) {
	$loader = require dirname(__DIR__) . '/vendor/autoload.php';
	$loader->setClassMapAuthoritative(false);
	$loader->addPsr4('OCP\\', $serverRoot . '/lib/public');
	$loader->addPsr4('OC\\', $serverRoot . '/lib/private');
	return;
}

if (!defined('PHPUNIT_RUN')) {
	define('PHPUNIT_RUN', 1);
}

require_once __DIR__ . '/../../../lib/base.php';
require_once __DIR__ . '/../../../tests/autoload.php';

Server::get(IAppManager::class)->loadApps(['groupfolders', 'files_fulltextsearch']);
