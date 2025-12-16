<?php

namespace App\Traits;

use App\Enums\VisitTypes;
use App\Models\ClientBranches;
use App\Models\Employees;
use App\Models\VisitsSchedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

trait ExcelDataTrait
{
    protected $newCounter = 0;
    protected $existsCounter = 0;

    protected function findBranchByNumber(string $number, bool $prefix = true): ClientBranches|null|Model
    {
        if ($prefix) {
            $branchNumber = 'CZ' . str_pad($number, 4, '0', STR_PAD_LEFT);
        } else {
            $branchNumber = $number;
        }

        $branch = ClientBranches::query()
            ->where('number', '=', $branchNumber)
            ->first();

        return $branch;
    }

    protected function createVisit(
        string $date,
        ClientBranches $branch,
        string $visitType,
        ?Employees $employee = null
    ): VisitsSchedule|Model|null {
        $carbonDate = Carbon::parse($date);

        $visit = VisitsSchedule::query()
            ->where('client_branch_id', '=', $branch->getId())
            ->where('date', '=', $carbonDate->format('Y-m-d'))
            ->where('type', '=', $visitType)
            ->first();

        if ($visit instanceof VisitsSchedule === false) {
            $this->newCounter++;

//            $this->info(
//                'Creating visit for branch: ' . $branch->getLabel() . ', type: ' . VisitTypes::getLabel($visitType)
//                . ', date: ' . $carbonDate->format('Y-m-d')
//            );

            $visit = new VisitsSchedule();

            $visit->setClientBranchId($branch->getId());
            $visit->setStatus('completed');
            $visit->setType($visitType);
            $visit->setDate($carbonDate->format('Y-m-d'));
        } else {
            $this->existsCounter++;

            $this->info(
                'Visit already exists for branch: ' . $branch->getLabel() . ', type: ' . VisitTypes::getLabel(
                    $visitType
                )
                . ', date: ' . $carbonDate->format('Y-m-d')
            );

            if ($visit->trashed()) {
                $visit->restore();
            }
        }

        if ($employee instanceof Employees) {
            $visit->setEmployeeId($employee->getId());
        }

        $visit->save();

        return $visit;
    }

    protected function parseSource(string $path): array
    {
        $data = [];
        $filename = storage_path($path);

        if (!file_exists($filename)) {
            $this->error("File not found: {$filename}");

            return $data;
        }

        if (($handle = fopen($filename, 'r')) !== false) {
            while (($row = fgetcsv($handle, 10000, ';')) !== false) {
                if (count($row) < 3) {
                    continue;
                }

                $branch = $this->findBranchByNumber(trim($row[1]));

                if (!$branch) {
                    $this->error("Branch not found for number: {$row[1]}");
                    continue;
                }

                $dates = [];

                for ($i = 6; $i <= 22; $i++) {
                    if (!empty($row[$i])) {
                        try {
                            $parsedDate = Carbon::parse(trim($row[$i]));
                            $dates[] = $parsedDate;
                        } catch (\Exception $e) {
                            $this->warn("Invalid date format: {$row[$i]}");
                        }
                    }
                }

                if (count($dates)) {
                    $data[] = [
                        'branch' => $branch,
                        'new_dates' => $dates,
                    ];
                }
            }
            fclose($handle);
        }

        return $data;
    }
}