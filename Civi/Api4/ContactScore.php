<?php
namespace Civi\Api4;

/**
 * ContactScore entity.
 *
 * Provided by the scoretracker extension.
 *
 * @package Civi\Api4
 */
class ContactScore extends Generic\DAOEntity {

  public static function permissions() {
    return ['get' => ['access contact scores']] + parent::permissions();
  }

}
