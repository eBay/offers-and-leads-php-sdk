<?php

// Copyright 2026 eBay Inc.
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.

declare(strict_types=1);

namespace EBay\OffersAndLeads\GraphQL\Types\Results;

readonly class ProfileAddress
{
    public function __construct(
        public ?string $addressLine1 = null,
        public ?string $addressLine2 = null,
        public ?string $city = null,
        public ?string $countryCode = null,
        public ?string $postalCode = null,
        public ?string $stateOrProvince = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|Address
    {
        return match ($data['__typename'] ?? null) {
            'Address' => Address::fromArray($data),
            default => new self(
                addressLine1: $data['addressLine1'] ?? null,
                addressLine2: $data['addressLine2'] ?? null,
                city: $data['city'] ?? null,
                countryCode: $data['countryCode'] ?? null,
                postalCode: $data['postalCode'] ?? null,
                stateOrProvince: $data['stateOrProvince'] ?? null,
            ),
        };
    }
}
