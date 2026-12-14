<?php

/*
| Assumptions of the pricing formula (§8 of the specification). Shown on /admin/costs.
*/
return [
    // Belgian VAT, to get the price excluding tax from the displayed price.
    'vat_rate' => 0.21,
    // Payment provider, about 3 % of the price paid (no real payment in this demo).
    'payment_fee_rate' => 0.03,
    // A month of maximum use, the worst case.
    'days_per_month' => 30,
];
