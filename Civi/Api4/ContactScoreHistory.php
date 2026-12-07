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
    return ['get' => ['access contact scores']] + parent::permissions();
  }

}
