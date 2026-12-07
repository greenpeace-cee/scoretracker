<?php

namespace Civi\Scoretracker\Test;

use Civi\Api4\Contact;
use Civi\Api4\OptionValue;
use Civi\Test;
use Civi\Test\HeadlessInterface;
use Civi\Test\TransactionalInterface;
use PHPUnit\Framework\TestCase;

/**
 * Base class for headless scoretracker tests.
 *
 * @group headless
 */
abstract class ScoretrackerTestCase extends TestCase implements HeadlessInterface, TransactionalInterface {

  public function setUpHeadless() {
    return Test::headless()
      ->installMe(__DIR__)
      ->apply();
  }

  /**
   * Adds a scoring model to the scoring_model option group.
   *
   * @return int
   *   The option value (stored in scoring_model_id).
   */
  protected function createScoringModel(string $name, string $label, string $description = ''): int {
    return (int) OptionValue::create(FALSE)
      ->setValues([
        'option_group_id.name' => 'scoring_model',
        'name' => $name,
        'label' => $label,
        'description' => $description,
      ])
      ->execute()
      ->single()['value'];
  }

  protected function createContact(string $firstName = 'Score', string $lastName = 'Tester'): int {
    return Contact::create(FALSE)
      ->setValues([
        'contact_type' => 'Individual',
        'first_name' => $firstName,
        'last_name' => $lastName,
      ])
      ->execute()
      ->single()['id'];
  }

}
