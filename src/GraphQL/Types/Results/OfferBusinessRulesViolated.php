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

readonly class OfferBusinessRulesViolated
{
    public function __construct(
        public ?string $errorCode = null,
        public ?string $errorMessage = null,
        /** @var (OfferBusinessRuleViolation|BuyerOfferLimitReached|CounterOfferLessThanAutoDeclinePrice|CounterOfferNotEnabled|InvalidOfferMessage|ItemNotEligibleForOffer|OfferBuyerBlockedBySeller|OfferBuyerLowFeedbackBlock|OfferBuyerNotPreApproved|OfferBuyerUPIStrike|OfferBuyerWonItemCountLimitExceeded|OfferBuyingOwnItem|OfferContentModerationBlock|OfferGuestUserAccountNotAllowed|OfferItemAlreadyPurchased|OfferItemEnded|OfferItemPending|OfferItemRevisionLimitExceeded|OfferLowerThanMinimumListingPrice|OfferMessagingNotAllowed|OfferMultiSKUNotAllowed|OfferNoLongerAvailable|OfferNotAllowedOnUserAccountHoldByResolution|OfferNotAllowedOnUserAccountOnHold|OfferNotAvailableForAccept|OfferPolicyViolationError|OfferPriceGreaterThanBinPrice|OfferPriceMaxLimitExceeded|OfferPriceNotWhole|OfferPriceThresholdNotMet|OfferQuantityNotAvailable|OfferShipToLocationExclusion|OfferUPIPurchaseOrderBlock|OfferUserAccountNotActive|OfferUserNotValid|OfferUserSuspended|PendingOffer)[] */
        public array $violations = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            errorCode: $data['errorCode'] ?? null,
            errorMessage: $data['errorMessage'] ?? null,
            violations: array_map(fn($item) => OfferBusinessRuleViolation::fromArray($item), $data['violations'] ?? []),
        );
    }
}
