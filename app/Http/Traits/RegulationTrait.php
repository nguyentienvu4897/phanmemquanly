<?php

namespace App\Http\Traits;
use App\Model\Common\DepartmentConditionBonusHistory;
use App\Model\Common\Regulation;
use App\Model\Common\RegulationHistory;

trait RegulationTrait
{
    public function regulations() {
        return $this->morphMany(Regulation::class, 'objectable');
    }

    /**
     * @return array
     */
    public function getRegulations() {
        $regulations = $this->regulations()
            ->with('employee_create.info', 'employee_update.info', 'productTypes')
            ->orderBy('condition_type')
            ->orderBy('condition_sale_type')
            ->orderBy('condition_compare_operator')
            ->get();
        $rows = [];
        foreach ($regulations as $regulation) {
            $regulation->conditions_commissions = $regulation->conditions_commissions ? json_decode($regulation->conditions_commissions) : [];
            $regulation->conditions_quarter_bonus = $regulation->conditions_quarter_bonus ? json_decode($regulation->conditions_quarter_bonus) : [];
            if (!isset($rows[$regulation->condition_type])) {
                $rows[$regulation->condition_type] = [
                    'type' => $regulation->condition_type,
                    'items' => []
                ];
            }

            if (!isset($rows[$regulation->condition_type]['items'][$regulation->condition_sale_type])) {
                $rows[$regulation->condition_type]['items'][$regulation->condition_sale_type] = [
                    'type' => $regulation->condition_sale_type,
                    'items' => []
                ];
            }
            $rows[$regulation->condition_type]['items'][$regulation->condition_sale_type]['items'][] = $regulation;
        }

        return array_values($rows);
    }

    public function saveHistoryChangeRegulation($regulationId, $oldValues, $newValues, $originalProductTypes, $newProductTypes) {
        $diffs = [];
        unset($oldValues['created_at']);
        unset($oldValues['updated_at']);
        unset($newValues['updated_at']);
        unset($newValues['updated_at']);

        $diffsProductType = array_diff($newProductTypes, $originalProductTypes);

        foreach ($oldValues as $oldKey => $oldValue) {
            foreach ($newValues as $newKey => $newValue) {
                if($oldKey == $newKey) {
                    if(($oldValues[$oldKey] != $newValues[$newKey])) {
                        $diffs[$oldKey] = [
                            'value_before' => $oldValues[$oldKey],
                            'value_after' => $newValues[$newKey],
                        ];
                    }
                }
            }
        }

        if(count($diffsProductType) > 0) {
            $diffs['product_types'] = [
                'value_before' => $originalProductTypes,
                'value_after' => $newProductTypes,
            ];
        }

        $logs = new RegulationHistory();
        $logs->created_by = auth()->id();
        $logs->regulation_id = $regulationId;
        $logs->department_id = $this->id;
        $logs->logs = json_encode($diffs);

        $logs->save();

    }

    public function saveHistoryChangeConditionsQuarterBonus($oldValues, $newValues) {
        foreach ($oldValues as $keyOld => $oldValue) {
            foreach ($newValues as $keyNew => $newValue) {
                if($keyOld == $keyNew) {
                    $diffs = [];
                    foreach ($oldValues[$keyOld] as $k1 => $old) {
                        foreach ($newValues[$keyNew] as $k2 => $new) {
                            if($k1 == $k2) {
                                if($old != $new) {
                                    $diffs[$k1] = [
                                        'value_before' => $old,
                                        'value_after' => $new,
                                    ];
                                }
                            }
                        }
                    }

                    if(count($diffs) > 0) {
                        $logs = new DepartmentConditionBonusHistory();
                        $logs->department_id = $this->id;
                        $logs->tmp_id = $keyOld + 1;
                        $logs->logs = json_encode($diffs);

                        $logs->save();
                    }

                }
            }
        }
    }
}
