<?php

namespace Civi\Api4\Service\Spec\Provider;

use Civi\Api4\Query\Api4SelectQuery;
use Civi\Api4\Service\Spec\FieldSpec;
use Civi\Api4\Service\Spec\RequestSpec;
use CRM_Scoretracker_ExtensionUtil as E;

/**
 * @service
 * @internal
 */
class ContactScorePercentageFieldsSpecProvider extends \Civi\Core\Service\AutoService implements Generic\SpecProviderInterface {

  /**
   * @inheritDoc
   */
  public function modifySpec(RequestSpec $spec) {
    $percentageFields = ['model_score', 'confidence_interval_lower', 'confidence_interval_upper'];
    foreach ($percentageFields as $percentageField) {
      $field = new FieldSpec($percentageField . '_percentage', $spec->getEntity(), 'Integer');
      $originalField = $spec->getFieldByName($percentageField);
      $field->setTitle(E::ts($originalField->getTitle() . ' Percentage'))
        ->setLabel(E::ts($originalField->getTitle() . ' Percentage'))
        ->setDescription(E::ts($originalField->getTitle() . ' converted to a percentage value'))
        ->setColumnName($percentageField)
        ->setInputType('Number')
        ->setSqlRenderer([__CLASS__, 'renderSqlForPercentageField']);
      $spec->addFieldSpec($field);
    }
  }

  /**
   * @inheritDoc
   */
  public function applies($entity, $action) {
    return ($entity === 'ContactScore' || $entity === 'ContactScoreHistory') && $action === 'get';
  }

  public static function renderSqlForPercentageField(array $field, Api4SelectQuery $query): string {
    return "(ROUND({$field['sql_name']} * 100))";
  }

}
