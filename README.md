# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Matthew Bondzie
**Student ID:** 22479024
**Repository:** https://github.com/Donzy685/dcit201-assignment2-php-22479024

Needs PHP 8.1 or newer (enums and readonly properties). Every file starts with `declare(strict_types=1);`.

## Question 1: Encapsulation (Student Academic Record)

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Record for Adjoa Frempong, ID 10345678

# Valid scores
DCIT 201 -> 85.5              accepted
DCIT 203 -> 73                accepted
UGRC 110 -> 69.5              accepted
MATH 121 -> 57                accepted
STAT 111 -> 48                accepted

# Invalid scores
DCIT 205 -> 100.01            rejected
DCIT 205 -> -1                rejected
DCIT 203 -> 90                rejected
DCIT205 -> 70                 rejected
DC 2051 -> 70                 rejected
dcit 205 -> 70                rejected

# Results
Courses: 5
Average: 66.60
DCIT 201: A
DCIT 203: B
UGRC 110: C+
MATH 121: D+
STAT 111: E
BIOL 101: N/A
Boundary scores: 100=A 80=A 79.99=B+ 45=E 44.99=F 0=F 
Average of an empty record: 0.00

# Things that must fail
Empty name: The name cannot be empty
Short ID: The student ID must be exactly 8 digits
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

**private vs readonly.** `private` is about *who can touch* a property: only code inside the class. `readonly` is about *whether it can change*: the value is set once, in the constructor, and after that nobody can assign to it, not even the class itself. The two are independent, so a property can have either or both.

**Why `$studentId` is public and readonly.** Other code is allowed to read a student's ID, so it is public. It must never change after the record is created, so it is `readonly`. If someone tries to assign to it, PHP throws an error (see "Cannot modify readonly property" in the output).

**Why `$scores` is private.** The only legal way to add a score is `addScore()`, because that method validates the course code, the range from 0 to 100, and duplicates. A public `$scores` would let any code write into the array directly and skip all of that. Because it is private, the output shows PHP refusing outside access ("Cannot access private property").

## Question 2: Inheritance (Campus Shop Products)

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
== Summaries ==
Tin Tomato Paste (FD-410) - GHS 7.50 - Expires: 2027-08-14
Yoghurt 500ml (FD-411) - GHS 14.00 - Expires: 2026-12-20
Electric Kettle (EL-410) - GHS 180.00 - Warranty: 24 months
Tecno Camon 30 (PH-410) - GHS 3200.00 - Warranty: 12 months - Storage: 256 GB

== Expiry on 2026-12-27 ==
FD-410: fresh
FD-411: EXPIRED
Yoghurt on its last day (2026-12-20): fresh

== Discount ==
Tecno Camon 30 (PH-410) - GHS 3200.00 - Warranty: 12 months - Storage: 256 GB
after 12.5% off: Tecno Camon 30 (PH-410) - GHS 2800.00 - Warranty: 12 months - Storage: 256 GB
yoghurt at half price: GHS 7.00
Discount of -1%: Discount must be from 0 to 100 percent
Discount of 101%: Discount must be from 0 to 100 percent

== Is it a Product? ==
SmartPhone is a Product: true
SmartPhone is an ElectronicItem: true
SmartPhone is a FoodItem: false
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Parent of Product: false

== Bad input ==
'2027/01/31' is not a Y-m-d date
```

### In your README

**Why `SmartPhone` can use `$this->name` but not `$this->sku`.** `$name` is `protected` in `Product`: the class itself and all its descendants (`FoodItem`, `ElectronicItem` and `SmartPhone`) may use it. `$sku` is `private`, so only code inside `Product` can use it. `SmartPhone` is a descendant but not `Product`, so it has to go through the public `getSku()`. When I tried `echo $this->sku;` in `SmartPhone`, PHP answered:

```
Warning: Undefined property: SmartPhone::$sku in SmartPhone.php on line 24
```

**Overriding `getSku()` in `FoodItem`.** I added a `getSku()` method to `FoodItem` as a test and PHP would not run the program:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 37
```

`getSku()` is declared `final` in `Product`. A method marked `final` cannot be overridden, so no subclass may change how the SKU is returned. That keeps stock codes reliable for every product type. I removed the test method afterwards.

## Question 3: Polymorphism (Checkout Payment Methods)

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
-- Checkout for GHS 200 --
Amount: GHS 200.00 | Method: Mobile Money / AirtelTigo / 0267001234 | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3344 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer via Fidelity Bank | Fee: GHS 3.50 | Total: GHS 203.50
Total of all the fees: GHS 10.50

-- A bigger payment, GHS 1000, on mobile money and card --
Amount: GHS 1000.00 | Method: Mobile Money / AirtelTigo / 0267001234 | Fee: GHS 10.00 | Total: GHS 1010.00
Amount: GHS 1000.00 | Method: Card ending in 3344 | Fee: GHS 25.00 | Total: GHS 1025.00

-- Network enum --
MTN, Telecel, AirtelTigo

-- These must fail --
'026700123' is not a valid phone number
'1267001234' is not a valid phone number
'02670012ab' is not a valid phone number
'' is not a valid phone number
Negative amount: The amount must be above zero
```

### In your README

**How `checkout()` gives a different answer for each object.** `checkout()` is typed against the `PaymentMethod` interface, so all it ever does is call `getFee()` and `getName()` on the object it receives. It never looks at which class that object is. At run time PHP runs the version of those methods that belongs to the real object, so mobile money charges 1%, card 2.5%, cash nothing and bank transfer a flat GHS 3.50. The function's code is identical for all four, but the results differ.

**Supporting a gift voucher.** I would add one new class, `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. I would not need to touch `checkout()`, the interface, or any existing payment class. A voucher object can be dropped into the same array and passed to `checkout()` immediately.

## Question 4: Abstraction (Report Exporters)

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
===== CSV (.csv) =====
id,name,lab,score
10345678,Adjoa Frempong,Lab 3,18
10345679,Selorm Agbenyega,Lab 3,15.5
10345680,"Opoku, Kofi",Lab 3,20
10345681,"Maame ""Esi"" Quaye",Lab 3,11
4 record(s). Generated on 2026-12-27

===== Markdown (.md) =====
# DCIT 201 Lab 3 Scores

| id | name | lab | score |
| --- | --- | --- | --- |
| 10345678 | Adjoa Frempong | Lab 3 | 18 |
| 10345679 | Selorm Agbenyega | Lab 3 | 15.5 |
| 10345680 | Opoku, Kofi | Lab 3 | 20 |
| 10345681 | Maame "Esi" Quaye | Lab 3 | 11 |

_4 record(s). Generated on 2026-12-27_

===== Saved files =====
output/lab3_scores.csv
output/lab3_scores.md

===== These must fail =====
Instantiating ReportExporter: Cannot instantiate abstract class ReportExporter
Empty rows: There are no rows to export
Mismatched columns: Every row needs the same columns
Bad file name: The file name may only have letters, digits, - and _
```

### In your README

**Why `export()` is final but `formatHeader()` and `formatRow()` are abstract.** Every export follows the same three steps: header, then each row, then footer. Marking `export()` as `final` fixes that sequence in one place so no subclass can reorder or skip a step. The only things that really differ between CSV and Markdown are how a header and a row are written, so those are `abstract`: the parent demands them and each exporter supplies its own.

**The roles of the interface, the abstract class and the trait.**

- The **interface** `Exportable` states what any exporter must offer (`export()` and `getFileExtension()`), without any code. `saveReport()` only needs this, so it works with any exporter.
- The **abstract class** `ReportExporter` is the shared, unfinished base: it stores the title and date, builds the footer, runs the fixed `export()` steps, and leaves the formatting methods to its subclasses. It cannot be instantiated (shown in the output).
- The **trait** `Timestampable` is a bundle of reusable code. It lends `stamp()` to a class without making that class a child of anything, and it is not a type of its own.

## Use of AI tools

Yes, I used an AI tool (Claude). It wrote the code, the test programs and the draft of this README. It ran every question to produce the outputs above, and it explained the code to me afterwards.
