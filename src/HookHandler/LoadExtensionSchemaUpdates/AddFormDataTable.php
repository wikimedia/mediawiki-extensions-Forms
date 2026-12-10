<?php

namespace MediaWiki\Extension\Forms\HookHandler\LoadExtensionSchemaUpdates;

use MediaWiki\Installer\Hook\LoadExtensionSchemaUpdatesHook;
use PopulateFormDataActor;

class AddFormDataTable implements LoadExtensionSchemaUpdatesHook {

	/**
	 * @inheritDoc
	 */
	public function onLoadExtensionSchemaUpdates( $updater ) {
		$dbType = $updater->getDB()->getType();
		$dir = dirname( __DIR__, 3 );

		$updater->addExtensionTable(
			'form_data',
			"$dir/db/$dbType/form_data.sql"
		);
		$updater->addExtensionField(
			'form_data',
			'fd_actor',
			"$dir/db/$dbType/form_data_actor_patch.sql"
		);
		$updater->addPostDatabaseUpdateMaintenance( PopulateFormDataActor::class );
	}
}
