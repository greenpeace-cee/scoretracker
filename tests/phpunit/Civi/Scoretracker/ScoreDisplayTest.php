<?php

namespace Civi\Scoretracker;

use Civi\Api4\ContactScore;
use Civi\Api4\ContactScoreHistory;
use Civi\Api4\SearchDisplay;
use Civi\Scoretracker\Test\ScoretrackerTestCase;

/**
 * Smoke tests for the search displays of the contact summary "Scoring" tab,
 * plus the output of their Smarty rewrites.
 *
 * @group headless
 */
class ScoreDisplayTest extends ScoretrackerTestCase {

  public function setUp(): void {
    parent::setUp();
    // The rewrites strip the currency symbol from Money-formatted scores.
    \Civi::settings()->set('defaultCurrency', 'EUR');
  }

  public function testCurrentScores(): void {
    $this->createScoringModel('churn', 'Churn');
    $this->createScoringModel('upgrade', 'Upgrade');
    $contactId = $this->createContact();
    $otherContactId = $this->createContact('Other', 'Contact');
    ContactScore::save(FALSE)
      ->setDefaults(['scored_at' => '2026-11-30 08:15:00'])
      ->setRecords([
        [
          'contact_id' => $contactId,
          'scoring_model_id:name' => 'upgrade',
          'model_score' => 0.123456,
          'confidence_interval_lower' => 0.105,
          'confidence_interval_upper' => 0.15,
        ],
        ['contact_id' => $contactId, 'scoring_model_id:name' => 'churn'],
        ['contact_id' => $otherContactId, 'scoring_model_id:name' => 'churn', 'model_score' => 0.5],
      ])
      ->execute();

    $rows = $this->runDisplay('Contact_Scores', 'Contact_Scores_Table', 'ContactScore', $contactId);

    $this->assertEquals([
      'Upgrade' => ['score' => '0.12', 'ci' => '0.11-0.15'],
      'Churn' => ['score' => 'Unknown', 'ci' => 'Unknown'],
    ], $rows);
  }

  public function testScoreHistory(): void {
    $this->createScoringModel('churn', 'Churn');
    $this->createScoringModel('upgrade', 'Upgrade');
    $contactId = $this->createContact();
    $otherContactId = $this->createContact('Other', 'Contact');
    ContactScoreHistory::save(FALSE)
      ->setDefaults(['scored_at' => '2026-11-01 00:00:00'])
      ->setRecords([
        [
          'contact_id' => $contactId,
          'scoring_model_id:name' => 'churn',
          'model_score' => 0.5,
          'confidence_interval_lower' => 0.4,
          'confidence_interval_upper' => 0.6,
        ],
        ['contact_id' => $contactId, 'scoring_model_id:name' => 'upgrade'],
        ['contact_id' => $otherContactId, 'scoring_model_id:name' => 'churn', 'model_score' => 0.9],
      ])
      ->execute();

    $rows = $this->runDisplay('Contact_Score_Histories', 'Contact_Score_Histories_Table', 'ContactScoreHistory', $contactId);

    $this->assertEquals([
      'Churn' => ['score' => '0.50', 'ci' => '0.40-0.60'],
      'Upgrade' => ['score' => 'Unknown', 'ci' => 'Unknown'],
    ], $rows);
  }

  /**
   * Runs a display filtered by contact, as the contact summary tab does.
   *
   * @return array
   *   Model label => the displayed score and confidence interval.
   */
  private function runDisplay(string $savedSearch, string $display, string $entity, int $contactId): array {
    $result = SearchDisplay::run(FALSE)
      ->setSavedSearch($savedSearch)
      ->setDisplay($display)
      ->setFilters(['id' => $contactId])
      ->execute();
    $keys = array_column(
      SearchDisplay::get(FALSE)
        ->addWhere('name', '=', $display)
        ->execute()
        ->single()['settings']['columns'],
      'key'
    );
    $prefix = "Contact_{$entity}_contact_id_01.";
    $scoreColumn = array_search($prefix . 'model_score', $keys, TRUE);
    $ciColumn = array_search($prefix . 'confidence_interval_lower', $keys, TRUE);

    $rows = [];
    foreach ($result as $row) {
      $this->assertSame($contactId, $row['data']['id']);
      $rows[$row['data'][$prefix . 'scoring_model_id:label']] = [
        'score' => $row['columns'][$scoreColumn]['val'],
        'ci' => $row['columns'][$ciColumn]['val'],
      ];
    }
    return $rows;
  }

}
