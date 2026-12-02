<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_FullTextSearch\Migration;

use Closure;
use OCA\Files_FullTextSearch\AppInfo\Application;
use OCA\Files_FullTextSearch\ConfigLexicon;
use OCP\App\IAppManager;
use OCP\IAppConfig;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

class Version350002Date20261202090000 extends SimpleMigrationStep {
	private const LEGACY_APP = 'files_fulltextsearch_tesseract';

	public function __construct(
		private readonly IAppConfig $appConfig,
		private readonly IAppManager $appManager,
	) {
	}

	public function postSchemaChange(IOutput $output, Closure $schemaClosure, array $options): void {
		$legacyAppState = $this->appConfig->getValueString(self::LEGACY_APP, 'enabled', 'no');
		if (!$this->appConfig->hasKey(self::LEGACY_APP, 'installed_version') && $legacyAppState === 'no') {
			return;
		}

		// The updater can disable a missing app before running this migration.
		$previousState = $legacyAppState;
		if (method_exists($this->appManager, 'getAutoDisabledApps')) {
			$previousState = $this->appManager->getAutoDisabledApps()[self::LEGACY_APP] ?? $legacyAppState;
		}

		// Group-restricted apps also registered their indexing listeners in background jobs.
		$this->copyFlag(ConfigLexicon::TIKA_OCR_ENABLED, $previousState !== 'no' && $this->legacyFlag('tesseract_enabled', '1'));
		$this->copyFlag(ConfigLexicon::TIKA_OCR_PDF, $this->legacyFlag('tesseract_pdf', '0'));

		if ($legacyAppState !== 'no') {
			$this->appManager->disableApp(self::LEGACY_APP);
		}
	}

	private function legacyFlag(string $key, string $default): bool {
		return in_array($this->appConfig->getValueString(self::LEGACY_APP, $key, $default), ['1', 'true', 'on'], true);
	}

	private function copyFlag(string $key, bool $value): void {
		if (!$this->appConfig->hasKey(Application::APP_ID, $key)) {
			$this->appConfig->setValueBool(Application::APP_ID, $key, $value);
		}
	}
}
