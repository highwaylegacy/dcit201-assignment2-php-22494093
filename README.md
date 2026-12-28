# DCIT 201 Assignment 2 — PHP OOP

- **Name:** Osei Bonsu Theophilus
- **Student ID:** 22494093
- **GitHub:** highwaylegacy@gmail.com
- **Repository:** `dcit201-assignment2-php-22494093`

## How to Run

Each question is standalone and uses `declare(strict_types=1);` (requires PHP 8.1+). From the repository root:

```bash
# Question 1: Encapsulation
php q1-encapsulation/index.php

# Question 2: Inheritance
php q2-inheritance/index.php

# Question 3: Polymorphism
php q3-polymorphism/index.php

# Question 4: Abstraction
php q4-abstraction/index.php
```

---

## Sample Program Outputs

### Question 1 (`q1-encapsulation/index.php`)
```text
Student: Osei Bonsu Theophilus (ID: 22494093)

--- Adding valid scores ---
bool(true)
bool(true)
bool(true)

--- Rejecting invalid scores ---
Score > 100        : bool(false)
Duplicate course   : bool(false)
Bad course format  : bool(false)

--- Summary ---
Course count : 3
Average      : 73.83
DCIT 201     : 85.5 -> Grade A
DCIT 203     : 72 -> Grade B
MATH 223     : 64 -> Grade C
DCIT 999     : Grade N/A

--- Encapsulation checks (try/catch) ---
Empty name caught: Name cannot be empty.
Private $scores access caught: Cannot access private property StudentRecord::$scores
Readonly $studentId modification caught: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2 (`q2-inheritance/index.php`)
```text
=== Product Summaries ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-01-15
Electric Kettle (EL-010) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy A35 (SP-101) - GHS 3200.00 | Warranty: 24 months | Storage: 128GB

=== Expiry Checks (today: 2026-12-27) ===
FD-001 expired? No
FD-002 expired? Yes

=== Applying 10% discount to SmartPhone ===
Samsung Galaxy A35 (SP-101) - GHS 2880.00 | Warranty: 24 months | Storage: 128GB

=== Inheritance Checks ===
SmartPhone instanceof Product: true
Parent of SmartPhone         : ElectronicItem
Parent of ElectronicItem     : Product
```

### Question 3 (`q3-polymorphism/index.php`)
```text
=== Checkout for GHS 200.00 ===
Method: Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card (**** 4444) | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

=== Invalid MobileMoney number test ===
Caught: Phone number must be 10 digits starting with 0.
```

### Question 4 (`q4-abstraction/index.php`)
```text
=== CSV Export ===
StudentID,Name,Score
22494093,Osei Bonsu Theophilus,92
22494101,Ama Mensah,85
22494102,Kofi Owusu,78
Total records: 3 | Generated on 2026-12-27

=== Markdown Export ===
# DCIT 201 Lab Scores

| StudentID | Name | Score |
| --- | --- | --- |
| 22494093 | Osei Bonsu Theophilus | 92 |
| 22494101 | Ama Mensah | 85 |
| 22494102 | Kofi Owusu | 78 |
Total records: 3 | Generated on 2026-12-27

Saved CSV to     : output/lab_scores.csv
Saved Markdown to: output/lab_scores.md

=== Abstract class instantiation check ===
Caught: Cannot instantiate abstract class ReportExporter
```

---

## Written Answers

### Question 1 — Encapsulation
- **`private` vs. `readonly`:** `private` restricts visibility so only methods inside `StudentRecord` can read or write the property. `readonly` allows a property to be initialized once (in the constructor) and never modified afterward, even from inside the class.
- **Why `$studentId` is `public readonly` while `$scores` is `private`:** A student's ID never changes after creation and is safe to read directly, so `public readonly` exposes it without risking mutation. `$scores`, however, must be `private` because it grows over time and every new score must be validated by `addScore()` (course format, 0–100 range, no duplicates).

### Question 2 — Inheritance
- **Why `SmartPhone` can use `$this->name` but not `$this->sku`:** `$name` is `protected`, which is accessible in `Product` and all its subclasses (`ElectronicItem`, `SmartPhone`). `$sku` is `private` to `Product`, so subclasses cannot access it directly—they must use `getSku()`.
- **Overriding `final getSku()` in `FoodItem`:**
  If `FoodItem` tries to override `getSku()`, PHP throws a fatal error:
  ```text
  Fatal error: Cannot override final method Product::getSku() in FoodItem.php
  ```
  Marking `getSku()` as `final` in `Product` ensures that no subclass can alter how a product's stock code is returned.

### Question 3 — Polymorphism
- **How `checkout()` gives different results without changing:** `checkout()` type-hints `PaymentMethod $method` and calls `$method->getName()` and `$method->getFee($amount)`. At run time, PHP dispatches those calls to the actual class of the object passed in (`MobileMoney`, `CardPayment`, `CashPayment`, or `BankTransfer`).
- **Supporting a new payment type (e.g., `GiftVoucher`):**
  - **Add:** A new class `GiftVoucher implements PaymentMethod` with `getName()` and `getFee(float $amount)`.
  - **Do not change:** `PaymentMethod` or `checkout()`—they already work with any `PaymentMethod` implementation.

### Question 4 — Abstraction
- **Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:** `export()` defines the fixed algorithm (header → rows → footer) that every exporter must follow, so making it `final` prevents subclasses from breaking the structure. `formatHeader()` and `formatRow()` are `abstract` because each format (CSV vs. Markdown) formats columns and rows differently.
- **Roles of Interface, Abstract Class, and Trait:**
  - **Interface (`Exportable`):** Defines the public contract (`export()`, `getFileExtension()`) that `saveReport()` relies on.
  - **Abstract Class (`ReportExporter`):** Holds shared state (`$title`, `$date`), implements the `final export()` template method, and enforces `formatHeader()`/`formatRow()`.
  - **Trait (`Timestampable`):** Provides reusable `stamp(string $date)` functionality without needing inheritance.

---

## AI-Use Statement
AI tools were used only to clarify PHP 8 OOP syntax, error messages, and formatting requirements.
