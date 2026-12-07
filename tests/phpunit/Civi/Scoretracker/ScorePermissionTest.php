<?php

namespace Civi\Scoretracker;

use Civi\Afform\Placement\PlacementUtils;
use Civi\Api4\ContactScore;
use Civi\Api4\SearchDisplay;
use Civi\API\Exception\UnauthorizedException;
use Civi\Scoretracker\Test\ScoretrackerTestCase;

/**
 * @group headless
 */
class ScorePermissionTest extends ScoretrackerTestCase {

  public function tearDown(): void {
    \CRM_Core_Config::singleton()->userPermissionClass->permissions = NULL;
    \CRM_Core_Session::singleton()->set('userID', NULL);
    parent::tearDown();
  }

  /**
   * 'access contact scores' alone gives access to the Scoring tab and the
   * scores it shows. Without it, there is neither.
   */
  public function testScoringTabRequiresPermission(): void {
    $this->createScoringModel('churn', 'Churn');
    $contactId = $this->createContact();
    foreach (['ContactScore', 'ContactScoreHistory'] as $entity) {
      civicrm_api4($entity, 'create', [
        'checkPermissions' => FALSE,
        'values' => [
          'contact_id' => $contactId,
          'scoring_model_id:name' => 'churn',
          'scored_at' => '2026-11-30 08:15:00',
          'model_score' => 0.5,
        ],
      ]);
    }

    // The tab list is cached per user, so each case gets its own user.
    $this->logInWith(['access CiviCRM', 'view all contacts']);
    $this->assertNotContains('afsearchScoring', $this->contactSummaryTabs());
    try {
      ContactScore::get()->execute();
      $this->fail('Reading scores without the permission should be denied');
    }
    catch (UnauthorizedException $e) {
      // Expected.
    }

    $this->logInWith(['access contact scores', 'view all contacts']);
    $this->assertContains('afsearchScoring', $this->contactSummaryTabs());
    $displays = [
      'Contact_Scores' => ['Contact_Scores_Table', 'ContactScore'],
      'Contact_Score_Histories' => ['Contact_Score_Histories_Table', 'ContactScoreHistory'],
    ];
    foreach ($displays as $search => [$display, $entity]) {
      $rows = SearchDisplay::run()
        ->setSavedSearch($search)
        ->setDisplay($display)
        ->setFilters(['id' => $contactId])
        ->execute();
      $this->assertEquals(0.5, $rows[0]['data']["Contact_{$entity}_contact_id_01.model_score"], $display);
    }
  }

  private function logInWith(array $permissions): void {
    \CRM_Core_Session::singleton()->set('userID', $this->createContact('Staff', 'User'));
    \CRM_Core_Config::singleton()->userPermissionClass->permissions = $permissions;
  }

  private function contactSummaryTabs(): array {
    return array_column(PlacementUtils::getAfformsForPlacement('contact_summary_tab'), 'name');
  }

}
