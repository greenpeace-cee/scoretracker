<?php
namespace Civi\Api4;

/**
 * ContactScoreHistory entity.
 *
 * Provided by the scoretracker extension.
 *
 * @package Civi\Api4
 */
class ContactScoreHistory extends Generic\DAOEntity {

  public static function permissions() {
    return [
      // Keep the OR group last: CRM_Core_Permission::check() in 5.69 ignores
      // permissions listed after a satisfied OR group.
      'get' => ['access CiviCRM', ['access contact scores', 'administer CiviCRM']],
    ] + parent::permissions();
  }

}
