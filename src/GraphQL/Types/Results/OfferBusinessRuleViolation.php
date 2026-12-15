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

readonly class OfferBusinessRuleViolation
{
    public function __construct(
        public ?string $ruleDescription = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self|BuyerOfferLimitReached|CounterOfferLessThanAutoDeclinePrice|CounterOfferNotEnabled|InvalidOfferMessage|ItemNotEligibleForOffer|OfferBuyerBlockedBySeller|OfferBuyerLowFeedbackBlock|OfferBuyerNotPreApproved|OfferBuyerUPIStrike|OfferBuyerWonItemCountLimitExceeded|OfferBuyingOwnItem|OfferContentModerationBlock|OfferGuestUserAccountNotAllowed|OfferItemAlreadyPurchased|OfferItemEnded|OfferItemPending|OfferItemRevisionLimitExceeded|OfferLowerThanMinimumListingPrice|OfferMessagingNotAllowed|OfferMultiSKUNotAllowed|OfferNoLongerAvailable|OfferNotAllowedOnUserAccountHoldByResolution|OfferNotAllowedOnUserAccountOnHold|OfferNotAvailableForAccept|OfferPolicyViolationError|OfferPriceGreaterThanBinPrice|OfferPriceMaxLimitExceeded|OfferPriceNotWhole|OfferPriceThresholdNotMet|OfferQuantityNotAvailable|OfferShipToLocationExclusion|OfferUPIPurchaseOrderBlock|OfferUserAccountNotActive|OfferUserNotValid|OfferUserSuspended|PendingOffer
    {
        return match ($data['__typename'] ?? null) {
            'BuyerOfferLimitReached' => BuyerOfferLimitReached::fromArray($data),
            'CounterOfferLessThanAutoDeclinePrice' => CounterOfferLessThanAutoDeclinePrice::fromArray($data),
            'CounterOfferNotEnabled' => CounterOfferNotEnabled::fromArray($data),
            'InvalidOfferMessage' => InvalidOfferMessage::fromArray($data),
            'ItemNotEligibleForOffer' => ItemNotEligibleForOffer::fromArray($data),
            'OfferBuyerBlockedBySeller' => OfferBuyerBlockedBySeller::fromArray($data),
            'OfferBuyerLowFeedbackBlock' => OfferBuyerLowFeedbackBlock::fromArray($data),
            'OfferBuyerNotPreApproved' => OfferBuyerNotPreApproved::fromArray($data),
            'OfferBuyerUPIStrike' => OfferBuyerUPIStrike::fromArray($data),
            'OfferBuyerWonItemCountLimitExceeded' => OfferBuyerWonItemCountLimitExceeded::fromArray($data),
            'OfferBuyingOwnItem' => OfferBuyingOwnItem::fromArray($data),
            'OfferContentModerationBlock' => OfferContentModerationBlock::fromArray($data),
            'OfferGuestUserAccountNotAllowed' => OfferGuestUserAccountNotAllowed::fromArray($data),
            'OfferItemAlreadyPurchased' => OfferItemAlreadyPurchased::fromArray($data),
            'OfferItemEnded' => OfferItemEnded::fromArray($data),
            'OfferItemPending' => OfferItemPending::fromArray($data),
            'OfferItemRevisionLimitExceeded' => OfferItemRevisionLimitExceeded::fromArray($data),
            'OfferLowerThanMinimumListingPrice' => OfferLowerThanMinimumListingPrice::fromArray($data),
            'OfferMessagingNotAllowed' => OfferMessagingNotAllowed::fromArray($data),
            'OfferMultiSKUNotAllowed' => OfferMultiSKUNotAllowed::fromArray($data),
            'OfferNoLongerAvailable' => OfferNoLongerAvailable::fromArray($data),
            'OfferNotAllowedOnUserAccountHoldByResolution' => OfferNotAllowedOnUserAccountHoldByResolution::fromArray($data),
            'OfferNotAllowedOnUserAccountOnHold' => OfferNotAllowedOnUserAccountOnHold::fromArray($data),
            'OfferNotAvailableForAccept' => OfferNotAvailableForAccept::fromArray($data),
            'OfferPolicyViolationError' => OfferPolicyViolationError::fromArray($data),
            'OfferPriceGreaterThanBinPrice' => OfferPriceGreaterThanBinPrice::fromArray($data),
            'OfferPriceMaxLimitExceeded' => OfferPriceMaxLimitExceeded::fromArray($data),
            'OfferPriceNotWhole' => OfferPriceNotWhole::fromArray($data),
            'OfferPriceThresholdNotMet' => OfferPriceThresholdNotMet::fromArray($data),
            'OfferQuantityNotAvailable' => OfferQuantityNotAvailable::fromArray($data),
            'OfferShipToLocationExclusion' => OfferShipToLocationExclusion::fromArray($data),
            'OfferUPIPurchaseOrderBlock' => OfferUPIPurchaseOrderBlock::fromArray($data),
            'OfferUserAccountNotActive' => OfferUserAccountNotActive::fromArray($data),
            'OfferUserNotValid' => OfferUserNotValid::fromArray($data),
            'OfferUserSuspended' => OfferUserSuspended::fromArray($data),
            'PendingOffer' => PendingOffer::fromArray($data),
            default => new self(
                ruleDescription: $data['ruleDescription'] ?? null,
            ),
        };
    }
}
