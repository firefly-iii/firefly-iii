<?php

/*
 * AccountTypeApiRequest.php
 * Copyright (c) 2025 https://github.com/ctrl-f5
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

namespace FireflyIII\Api\V1\Requests\Models\Transaction;

use FireflyIII\Api\V1\Requests\ApiRequest;
use FireflyIII\Support\Http\Api\TransactionFilter;
use Illuminate\Contracts\Validation\Validator;

final class TransactionTypeApiRequest extends ApiRequest
{
    use TransactionFilter;

    public function rules(): array
    {
        return ['type' => 'string'];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (count($validator->failed()) > 0) {
                return;
            }
            $data      = $validator->getData();
            if (!array_key_exists('type', $data)) {
                $this->attributes->add(['types' => ['all']]);

                return;
            }
            $types     = explode(',', $data['type']);
            $validKeys = array_keys($this->transactionTypes);
            $allTypes  = [];
            foreach ($types as $current) {
                if (!in_array($current, $validKeys, true)) {
                    $validator->errors()->add('type', sprintf('"%s" is not a valid transaction type.', $current));

                    return;
                }
                array_push($allTypes, ...$this->mapTransactionTypes($current));
            }
            $this->attributes->add(['types' => $allTypes]);
        });
    }
}
