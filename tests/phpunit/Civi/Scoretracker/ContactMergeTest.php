<?php

namespace Civi\Scoretracker;

use Civi\Api4\Contact;
use Civi\Api4\ContactScore;
use Civi\Api4\ContactScoreHistory;
use Civi\Scoretracker\Test\ScoretrackerTestCase;

/**
 * @group headless
 */
class ContactMergeTest extends ScoretrackerTestCase {

  /**
   * The kept contact's current scores win. The other contact's scores for
   * other models, and all score history, move to the kept contact.
   */
  public function testMergeKeepsCurrentScoresOfKeptContact(): void {
    $this->createScoringModel('churn', 'Churn');
    $this->createScoringModel('upgrade', 'Upgrade');
    $keptId = $this->createContact('Merge', 'Tester');
    $removedId = $this->createContact('Merge', 'Tester');
    ContactScore::save(FALSE)
      ->setDefaults(['scored_at' => '2026-11-30 08:15:00'])
      ->setRecords([
        ['contact_id' => $keptId, 'scoring_model_id:name' => 'churn', 'model_rank' => 1],
        ['contact_id' => $removedId, 'scoring_model_id:name' => 'churn', 'model_rank' => 2],
        ['contact_id' => $removedId, 'scoring_model_id:name' => 'upgrade', 'model_rank' => 3],
      ])
      ->execute();
    ContactScoreHistory::save(FALSE)
      ->setDefaults(['scored_at' => '2026-10-31 08:15:00', 'scoring_model_id:name' => 'churn'])
      ->setRecords([
        ['contact_id' => $keptId, 'model_rank' => 4],
        ['contact_id' => $removedId, 'model_rank' => 5],
      ])
      ->execute();

    Contact::mergeDuplicates(FALSE)
      ->setContactId($keptId)
      ->setDuplicateId($removedId)
      ->execute();

    $scores = ContactScore::get(FALSE)
      ->addSelect('contact_id', 'scoring_model_id:name', 'model_rank')
      ->addWhere('contact_id', 'IN', [$keptId, $removedId])
      ->addOrderBy('model_rank')
      ->execute();
    $this->assertEquals([
      ['contact_id' => $keptId, 'scoring_model_id:name' => 'churn', 'model_rank' => 1],
      ['contact_id' => $keptId, 'scoring_model_id:name' => 'upgrade', 'model_rank' => 3],
    ], array_map(function (array $score): array {
      unset($score['id']);
      return $score;
    }, (array) $scores));

    $history = ContactScoreHistory::get(FALSE)
      ->addWhere('contact_id', 'IN', [$keptId, $removedId])
      ->addOrderBy('model_rank')
      ->execute();
    $this->assertSame([$keptId, $keptId], $history->column('contact_id'));
    $this->assertEquals([4, 5], $history->column('model_rank'));
  }

}
