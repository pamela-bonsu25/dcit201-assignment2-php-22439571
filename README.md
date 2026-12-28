# DCIT 201: Programming I - Assignment 2 (OOP in PHP)
- Name: Pamela
- Student ID: 22439571
- Repository: https://github.com/Pamela-Bonsu25/dcit201-assignment2-php-22439571

## How to Run Each Question
- php q1-encapsulation/index.php
- php q2-inheritance/index.php
- php q3-polymorphism/index.php
- php q4-abstraction/index.php

## Outputs
### Q1
```text
﻿Student: Pamela (22439571)
bool(true)
bool(true)
Above 100: Rejected
Duplicate: Rejected
Bad code: Rejected
Count: 2 | Avg: 80.25 | DCIT 201 Grade: A | Missing: N/A
Empty name: Name cannot be empty.
Private scores: Cannot access private property StudentRecord::$scores
Readonly ID: Cannot modify readonly property StudentRecord::$studentId
```

### Q2
```text
﻿﻿﻿﻿Peak Evaporated Milk (FD-001) - GHS 18.50 | Expires: 2026-11-15
Expired: Yes

Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-30
Expired: No

Binatone Standing Fan (EL-010) - GHS 450.00 | Warranty: 12 months

Before discount: Samsung Galaxy A16 (SP-101) - GHS 2400.00 | Warranty: 24 months | Storage: 128GB
After 15% discount: Samsung Galaxy A16 (SP-101) - GHS 2040.00 | Warranty: 24 months | Storage: 128GB

instanceof Product: Yes
get_parent_class(SmartPhone): ElectronicItem
```

### Q3
```text
﻿﻿﻿﻿﻿﻿Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card Payment (**** 4242) | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash Payment | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50
Invalid MoMo caught: Mobile money phone must be 10 digits starting with 0.
```

### Q4
```text
﻿﻿﻿﻿﻿Student ID,Name,Course,Score
22439571,Pamela,DCIT 201,84.5
22439572,Kwame Boateng,DCIT 201,76
22439573,Ama Serwaa,DCIT 201,91
Total records: 3 | Generated on 2026-12-28
Saved: C:\Users\LENOVO\Desktop\dcit201-assignment2-php-22439571\q4-abstraction/output/lab_scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22439571 | Pamela | DCIT 201 | 84.5 |
| 22439572 | Kwame Boateng | DCIT 201 | 76 |
| 22439573 | Ama Serwaa | DCIT 201 | 91 |
Total records: 3 | Generated on 2026-12-28
Saved: C:\Users\LENOVO\Desktop\dcit201-assignment2-php-22439571\q4-abstraction/output/lab_scores.md

Abstract caught: Cannot instantiate abstract class ReportExporter
```

## Answers
- **Q1:** `private` restricts visibility to the class; `readonly` prevents reassignment after initialization. `$studentId` is `public readonly` so it can be read safely without mutation, while `$scores` is `private` so validation runs in `addScore()`.
- **Q2:** `SmartPhone` can access `protected $name` via inheritance, but not `private $sku`. Overriding `final` `getSku()` causes a fatal error (`Cannot override final method Product::getSku()`).
- **Q3:** `checkout()` calls `PaymentMethod` methods polymorphically at runtime. Adding a gift voucher only requires a new `GiftVoucher implements PaymentMethod` class.
- **Q4:** `export()` is `final` to lock the header/row/footer template; `formatHeader()` and `formatRow()` are `abstract` for format-specific output. Interface = contract, abstract class = shared state + template, trait = reusable helper (`stamp()`).

## AI Usage
Used Gemini to structure and generate PHP code, test scripts, and README notes; reviewed and ran all files locally.
