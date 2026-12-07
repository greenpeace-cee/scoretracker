<?php

namespace Civi\Scoretracker;

use Civi\Api4\ContactScore;
use Civi\Scoretracker\Test\ScoretrackerTestCase;

/**
 * @group headless
 */
class ContactScoreApiTest extends ScoretrackerTestCase {

  /**
   * Both entities return the stored scores and their percentage values,
   * rounded to whole numbers.
   *
   * @dataProvider scores
   */
  public function testCreateAndGetWithPercentages(string $entity, array $scores, array $expectedPercentages): void {
    $modelId = $this->createScoringModel('churn', 'Churn');
    $contactId = $this->createContact();

    civicrm_api4($entity, 'create', [
      'checkPermissions' => FALSE,
      'values' => [
        'contact_id' => $contactId,
        'scoring_model_id:name' => 'churn',
        'scored_at' => '2026-11-30 08:15:00',
      ] + $scores,
    ]);

    $score = civicrm_api4($entity, 'get', [
      'checkPermissions' => FALSE,
      'select' => [
        '*',
        'scoring_model_id:name',
        'model_score_percentage',
        'confidence_interval_lower_percentage',
        'confidence_interval_upper_percentage',
      ],
      'where' => [['contact_id', '=', $contactId]],
    ])->single();
    $this->assertEquals($modelId, $score['scoring_model_id']);
    $this->assertSame('churn', $score['scoring_model_id:name']);
    $this->assertSame('2026-11-30 08:15:00', $score['scored_at']);
    foreach ($scores as $field => $value) {
      $this->assertEquals($value, $score[$field], $field);
    }
    foreach ($expectedPercentages as $field => $value) {
      $this->assertSame($value, $score[$field . '_percentage'], $field);
    }
  }

  public static function scores(): array {
    $scores = [
      'model_score' => 0.123456,
      'model_rank' => 42,
      'confidence_interval_lower' => 0.105,
      'confidence_interval_upper' => 0.15,
    ];
    $percentages = [
      'model_score' => 12,
      'confidence_interval_lower' => 11,
      'confidence_interval_upper' => 15,
    ];
    $noPercentages = array_fill_keys(array_keys($percentages), NULL);
    return [
      'ContactScore' => ['ContactScore', $scores, $percentages],
      'ContactScoreHistory' => ['ContactScoreHistory', $scores, $percentages],
      'ContactScore without scores' => ['ContactScore', [], $noPercentages],
      'ContactScoreHistory without scores' => ['ContactScoreHistory', [], $noPercentages],
    ];
  }

  /**
   * save() matching on contact and model updates the contact's current score
   * for that model in place, and adds a row for another model.
   */
  public function testSaveMatchesOnContactAndModel(): void {
    $this->createScoringModel('churn', 'Churn');
    $this->createScoringModel('upgrade', 'Upgrade');
    $contactId = $this->createContact();
    $save = function (string $model, string $scoredAt, float $score, int $rank) use ($contactId): int {
      return ContactScore::save(FALSE)
        ->setMatch(['contact_id', 'scoring_model_id'])
        ->addRecord([
          'contact_id' => $contactId,
          'scoring_model_id:name' => $model,
          'scored_at' => $scoredAt,
          'model_score' => $score,
          'model_rank' => $rank,
        ])
        ->execute()
        ->single()['id'];
    };

    $churnId = $save('churn', '2026-11-01 00:00:00', 0.2, 10);
    $this->assertSame($churnId, $save('churn', '2026-12-01 00:00:00', 0.3, 5));
    $upgradeId = $save('upgrade', '2026-12-01 00:00:00', 0.9, 1);
    $this->assertNotSame($churnId, $upgradeId);

    $scores = ContactScore::get(FALSE)
      ->addSelect('scoring_model_id:name', 'scored_at', 'model_score', 'model_rank')
      ->addWhere('contact_id', '=', $contactId)
      ->execute()
      ->indexBy('id');
    $this->assertCount(2, $scores);
    $this->assertSame('churn', $scores[$churnId]['scoring_model_id:name']);
    $this->assertSame('2026-12-01 00:00:00', $scores[$churnId]['scored_at']);
    $this->assertEquals(0.3, $scores[$churnId]['model_score']);
    $this->assertEquals(5, $scores[$churnId]['model_rank']);
    $this->assertSame('upgrade', $scores[$upgradeId]['scoring_model_id:name']);
  }

  /**
   * SQL finds a contact's rank for a model by the option group name and the
   * model's option name.
   */
  public function testSqlLookupByModelName(): void {
    $this->createScoringModel('churn', 'Churn');
    $this->createScoringModel('upgrade', 'Upgrade');
    $contactId = $this->createContact();
    foreach (['churn' => 3, 'upgrade' => 8] as $model => $rank) {
      ContactScore::create(FALSE)
        ->setValues([
          'contact_id' => $contactId,
          'scoring_model_id:name' => $model,
          'scored_at' => '2026-11-30 08:15:00',
          'model_rank' => $rank,
        ])
        ->execute();
    }

    $rank = \CRM_Core_DAO::singleValueQuery("
      SELECT score.model_rank
      FROM civicrm_contact contact
      LEFT JOIN civicrm_contact_score score
        ON score.contact_id = contact.id
        AND score.scoring_model_id = (
          SELECT ov.value FROM civicrm_option_value ov
          JOIN civicrm_option_group og ON og.id = ov.option_group_id
          WHERE og.name = 'scoring_model' AND ov.name = 'upgrade'
        )
      WHERE contact.id = %1
    ", [1 => [$contactId, 'Positive']]);
    $this->assertEquals(8, $rank);
  }

}
