<?php

/*
 * PreferenceStoreRequest.php
 * Copyright (c) 2021 james@firefly-iii.org
 *
 * This file is part of Firefly III (https://github.com/firefly-iii).
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

declare(strict_types=1);

namespace FireflyIII\Api\V1\Requests\User;

use FireflyIII\Models\Preference;
use FireflyIII\Support\Request\ChecksLogin;
use FireflyIII\Support\Request\ConvertsDataTypes;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator as ValidatorFacade;

/**
 * Class PreferenceStoreRequest
 */
final class PreferenceStoreRequest extends FormRequest
{
    use ChecksLogin;
    use ConvertsDataTypes;

    protected array $acceptedRoles = [];

    public function getAll(): array
    {
        $array = [
            'name' => Preference::normalizeName($this->convertString('name')),
            'data' => $this->get('data'),
        ];
        if ('true' === $array['data']) {
            $array['data'] = true;
        }
        if ('false' === $array['data']) {
            $array['data'] = false;
        }
        if (is_numeric($array['data'])) {
            $array['data'] = (float) $array['data']; // intentional float.
        }

        return $array;
    }

    public function rules(): array
    {
        return ['name' => ['required', 'min:1', 'max:255'], 'data' => ['nullable']];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (count($validator->failed()) > 0) {
                return;
            }
            $data     = $validator->getData();
            $prefName = $data['name'] ?? '(invalid)';
            $prefData = $data['data'] ?? null;
            $config   = config(sprintf('preferences.%s', $prefName));
            if (null === $config) {
                return;
            }
            if (array_key_exists('rules', $config)) {
                $rules        = $config['rules'];
                $newValidator = ValidatorFacade::make([
                    'data' => $prefData,
                ], [
                    'data' => $rules,
                ]);
                if ($newValidator->fails()) {
                    $validator->errors()->add('data', sprintf('Preference %s is invalid: %s', $prefName, $newValidator->errors()->first('data')));
                }
            }
        });
    }
}
