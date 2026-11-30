<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Unit;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StayQueryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $unit = $this->route('unit');

        if (! $unit instanceof Unit) {
            return [];
        }

        return [
            'check_in' => [
                'required',
                'date',
                Rule::date()->afterOrEqual(today(config('booking.timezone'))->toDateString()),
            ],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1'],
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:'.$unit->quantity],
            'addons' => ['sometimes', 'array', 'max:20'],
            'addons.*.id' => [
                'required_with:addons',
                'integer',
                Rule::exists('addons', 'id')->where('is_active', true),
            ],
            'addons.*.quantity' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => __('booking.validation.required'),
            'date' => __('booking.validation.date'),
            'after' => __('booking.validation.after'),
            'after_or_equal' => __('booking.validation.after_or_equal'),
            'integer' => __('booking.validation.integer'),
            'min' => __('booking.validation.min'),
            'max' => __('booking.validation.max'),
            'exists' => __('booking.validation.exists'),
            'array' => __('booking.validation.array'),
            'required_with' => __('booking.validation.required'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'check_in' => __('booking.attributes.check_in'),
            'check_out' => __('booking.attributes.check_out'),
            'guests' => __('booking.attributes.guests'),
            'quantity' => __('booking.attributes.quantity'),
            'addons' => __('booking.attributes.addons'),
            'addons.*.id' => __('booking.attributes.addon'),
            'addons.*.quantity' => __('booking.attributes.addon_quantity'),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $unit = $this->route('unit');

        if (! $unit instanceof Unit) {
            return;
        }

        $validator->after(function (Validator $validator) use ($unit): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $timezone = (string) config('booking.timezone');
            $checkIn = CarbonImmutable::parse((string) $this->input('check_in'), $timezone)->startOfDay();
            $checkOut = CarbonImmutable::parse((string) $this->input('check_out'), $timezone)->startOfDay();
            $nights = (int) $checkIn->diffInDays($checkOut);
            $quantity = (int) ($this->input('quantity') ?? 1);
            $guests = (int) $this->input('guests');

            if ($nights < $unit->min_stay) {
                $validator->errors()->add('check_in', __('booking.validation.min_stay', ['min' => $unit->min_stay]));
            }

            if ($unit->max_stay !== null && $nights > $unit->max_stay) {
                $validator->errors()->add('check_in', __('booking.validation.max_stay', ['max' => $unit->max_stay]));
            }

            if ($nights > 366) {
                $validator->errors()->add('check_out', __('booking.validation.max_window'));
            }

            if ($guests > $unit->max_guests * $quantity) {
                $validator->errors()->add('guests', __('booking.validation.guests_capacity'));
            }

            if (! $unit->is_active || ! $unit->allow_web_booking) {
                $validator->errors()->add('check_in', __('booking.errors.not_bookable'));
            }

            if ($unit->parent_id !== null || $unit->children()->exists()) {
                $validator->errors()->add('check_in', __('booking.errors.hybrid_unit_not_supported'));
            }
        });
    }
}
