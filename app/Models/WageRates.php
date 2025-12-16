<?php

declare(strict_types=1);

namespace App\Models;

use App\Filters\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int                            $id
 * @property string                         $name
 * @property float                          $amount
 * @property int|null                       $day_rate_default
 * @property int|null                       $night_rate_default
 * @property int|null                       $overtime_rate_default
 * @property string                         $created_at
 * @property string                         $updated_at
 *
 * @property Tickets[]                      $tickets
 * @property-read Employees[]|Collection    $employeesOvertimeRate
 * @property-read Employees[]|Collection    $employeesDayShiftRate
 * @property-read Employees[]|Collection    $employeesNightShiftRate
 * @property-read WageRateRule[]|Collection $rules
 */
class WageRates extends Model
{
    use HasFactory;
    use HasTimestamps;
    use Filterable;

    protected $table = 'wage_rates';
    protected $fillable
        = [
            'name',
            'amount',
            'day_rate_default',
            'night_rate_default',
            'overtime_rate_default',
        ];
    protected $casts
        = [
            'day_rate_default' => 'integer',
            'night_rate_default' => 'integer',
            'overtime_rate_default' => 'integer',
        ];

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @param int $id
     *
     * @return WageRates
     */
    public function setId(int $id): WageRates
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     *
     * @return WageRates
     */
    public function setName(string $name): WageRates
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return float
     */
    public function getAmount(): float
    {
        return $this->amount;
    }

    /**
     * @param float $amount
     *
     * @return WageRates
     */
    public function setAmount(float $amount): WageRates
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getDayRateDefault(): ?int
    {
        return $this->day_rate_default;
    }

    /**
     * @param int|null $dayRateDefault
     *
     * @return WageRates
     */
    public function setDayRateDefault(?int $dayRateDefault): WageRates
    {
        $this->day_rate_default = $dayRateDefault;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getNightRateDefault(): ?int
    {
        return $this->night_rate_default;
    }

    /**
     * @param int|null $nightRateDefault
     *
     * @return WageRates
     */
    public function setNightRateDefault(?int $nightRateDefault): WageRates
    {
        $this->night_rate_default = $nightRateDefault;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getOvertimeRateDefault(): ?int
    {
        return $this->overtime_rate_default;
    }

    /**
     * @param int|null $overtimeRateDefault
     *
     * @return WageRates
     */
    public function setOvertimeRateDefault(?int $overtimeRateDefault): WageRates
    {
        $this->overtime_rate_default = $overtimeRateDefault;

        return $this;
    }

    /**
     * Get all wage rate rules for this wage rate
     */
    public function rules(): HasMany
    {
        return $this->hasMany(WageRateRule::class, 'wage_rate_id')->orderBy('priority', 'desc');
    }

    /**
     * Get the most specific rule that matches the given conditions
     */
    public function getMatchingRule(Carbon $timestamp, bool $isEmergency, bool $isHoliday): ?WageRateRule
    {
        $matchingRules = $this->rules->filter(function (WageRateRule $rule) use ($timestamp, $isEmergency, $isHoliday) {
            return $rule->matches($timestamp, $isEmergency, $isHoliday);
        });

        if ($matchingRules->isEmpty()) {
            return null;
        }

        // Return the rule with highest priority
        return $matchingRules->sortByDesc('priority')->first();
    }
}