<?php

namespace Civi\Scoretracker;

use Civi\Api4\SearchDisplay;
use Civi\API\Exception\UnauthorizedException;
use Civi\Scoretracker\Test\ScoretrackerTestCase;

/**
 * @group headless
 */
class ScorePermissionTest extends ScoretrackerTestCase {

  private const STAFF_PERMISSIONS = ['access CiviCRM', 'view all contacts'];

  /**
   * @var int
   */
  private $contactId;

  public function setUp(): void {
    parent::setUp();
    $this->createScoringModel('churn', 'Churn');
    $this->contactId = $this->createContact();
    foreach (['ContactScore', 'ContactScoreHistory'] as $entity) {
      civicrm_api4($entity, 'create', [
        'checkPermissions' => FALSE,
        'values' => [
          'contact_id' => $this->contactId,
          'scoring_model_id:name' => 'churn',
          'scored_at' => '2026-11-30 08:15:00',
          'model_score' => 0.5,
        ],
      ]);
    }
    \CRM_Core_Session::singleton()->set('userID', $this->createContact('Staff', 'User'));
  }

  public function tearDown(): void {
    \CRM_Core_Config::singleton()->userPermissionClass->permissions = NULL;
    \CRM_Core_Session::singleton()->set('userID', NULL);
    parent::tearDown();
  }

  /**
   * @dataProvider scoreEntities
   */
  public function testReadingScoresRequiresPermission(string $entity): void {
    $this->setPermissions(self::STAFF_PERMISSIONS);
    try {
      civicrm_api4($entity, 'get', ['where' => [['contact_id', '=', $this->contactId]]]);
      $this->fail("$entity.get without 'access contact scores' should be denied");
    }
    catch (UnauthorizedException $e) {
      // Expected.
    }

    $this->setPermissions(array_merge(self::STAFF_PERMISSIONS, ['access contact scores']));
    $scores = civicrm_api4($entity, 'get', ['where' => [['contact_id', '=', $this->contactId]]]);
    $this->assertCount(1, $scores);
  }

  /**
   * @dataProvider scoreEntities
   */
  public function testWritingScoresRequiresAdministerCiviCRM(string $entity): void {
    $this->setPermissions(array_merge(self::STAFF_PERMISSIONS, ['access contact scores', 'edit all contacts']));
    $this->expectException(UnauthorizedException::class);
    civicrm_api4($entity, 'create', [
      'values' => [
        'contact_id' => $this->contactId,
        'scoring_model_id:name' => 'churn',
        'scored_at' => '2026-12-01 08:15:00',
      ],
    ]);
  }

  /**
   * Administrators read and write scores without 'access contact scores'.
   * Updates, deletes and saves with a match read the records first.
   *
   * @dataProvider scoreEntities
   */
  public function testAdministratorsManageScores(string $entity): void {
    $this->setPermissions(['access CiviCRM', 'administer CiviCRM', 'view all contacts', 'edit all contacts']);
    $where = [['contact_id', '=', $this->contactId]];

    $this->assertCount(1, civicrm_api4($entity, 'get', ['where' => $where]));
    civicrm_api4($entity, 'update', ['where' => $where, 'values' => ['model_rank' => 2]]);
    civicrm_api4($entity, 'save', [
      'match' => ['contact_id', 'scoring_model_id', 'scored_at'],
      'records' => [
        [
          'contact_id' => $this->contactId,
          'scoring_model_id:name' => 'churn',
          'scored_at' => '2026-11-30 08:15:00',
          'model_rank' => 3,
        ],
      ],
    ]);
    $this->assertSame([3], civicrm_api4($entity, 'get', ['where' => $where])->column('model_rank'));
    civicrm_api4($entity, 'delete', ['where' => $where]);
    $this->assertCount(0, civicrm_api4($entity, 'get', ['checkPermissions' => FALSE, 'where' => $where]));
  }

  public static function scoreEntities(): array {
    return [
      'ContactScore' => ['ContactScore'],
      'ContactScoreHistory' => ['ContactScoreHistory'],
    ];
  }

  /**
   * Users with the permission see the "Scoring" tab's displays.
   */
  public function testDisplaysWithPermission(): void {
    $this->setPermissions(array_merge(self::STAFF_PERMISSIONS, ['access contact scores']));
    foreach (['Contact_Scores' => 'Contact_Scores_Table', 'Contact_Score_Histories' => 'Contact_Score_Histories_Table'] as $search => $display) {
      $rows = SearchDisplay::run()
        ->setSavedSearch($search)
        ->setDisplay($display)
        ->setFilters(['id' => $this->contactId])
        ->execute();
      $this->assertEquals(0.5, $rows[0]['data'][$this->joinPrefix($search) . 'model_score'], $display);
    }
  }

  private function joinPrefix(string $search): string {
    $entity = $search === 'Contact_Scores' ? 'ContactScore' : 'ContactScoreHistory';
    return "Contact_{$entity}_contact_id_01.";
  }

  private function setPermissions(array $permissions): void {
    \CRM_Core_Config::singleton()->userPermissionClass->permissions = $permissions;
  }

}
