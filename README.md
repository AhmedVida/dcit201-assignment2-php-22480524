# DCIT 201 Assignment 2 - PHP OOP

**Name:** Ahmed Vida  
**Student ID:** 22480524  
**Public repository:** https://github.com/AhmedVida/dcit201-assignment2-php-22480524

## How to run the programs

Use PHP 8.1 or later. Open a terminal in the project folder and run each command separately.

~~~text
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
~~~

The output below was captured using PHP 8.3.38.

## Q1 - Encapsulation

A private property can only be accessed directly by the class that declares it. A readonly property can be read wherever its visibility allows, but it cannot be reassigned after initialization. The student ID is public and readonly so it can be read without being changed. Scores are private so that adding a score always goes through the checks in addScore().

The test tries valid scores, an out-of-range score, a duplicate and a malformed course code. It also catches attempts to use an empty name, access the scores directly and change the ID.

Output

~~~text
Student: Ahmed Vida
Starting average: 0
DCIT 201: added
MATH 201: added
STAT 201: added
PHYS 201: rejected
DCIT 201: rejected
dcit201: rejected
Course count: 3
Average: 75.33
DCIT 201 grade: B+
MATH 201 grade: A
STAT 201 grade: C
PHYS 201 grade: N/A
Name rejected: Please enter a name.
Direct score access rejected.
ID change rejected.
Invalid ID rejected.
~~~

## Q2 - Inheritance

SmartPhone can access name because Product declares it as protected. The sku property is private to Product, so SmartPhone can read the value through getSku().

The question asks for a final summary and also asks subclasses to extend it. PHP cannot override a final method. In this solution getSku() and getPrice() are final, while getSummary() can be extended by each product type.

Run the separate override example to see the error. It is expected to fail.

~~~text
php q2-inheritance/override-demo.php
~~~

Observed error

~~~text
Fatal error: Cannot override final method Product::getSku() in .\q2-inheritance\override-demo.php on line 9
~~~

The error occurs because FoodItem tries to override Product::getSku(), which is final.

Output

~~~text
Milk (FD-101) - GHS 16.00 | Expiry: 2026-01-01
Bread (FD-102) - GHS 22.00 | Expiry: 2027-01-15
Radio (EL-101) - GHS 180.00 | Warranty: 12 months
Smartphone (EL-102) - GHS 1200.00 | Warranty: 24 months | Storage: 256 GB
FD-101 expired: yes
FD-102 expired: no
After discount: Smartphone (EL-102) - GHS 1020.00 | Warranty: 24 months | Storage: 256 GB
Phone is a Product: yes
Phone parent: ElectronicItem
~~~

## Q3 - Polymorphism

Checkout calls getName() and getFee() through the PaymentMethod interface. Each payment object supplies its own answers. To support a gift voucher, I would add a class that implements PaymentMethod and pass an instance to checkout(). The checkout function would stay the same.

Output

~~~text
GHS 200.00 via Mobile Money (Telecel) | Fee GHS 2.00 | Total GHS 202.00
GHS 200.00 via Card ending 4444 | Fee GHS 5.00 | Total GHS 205.00
GHS 200.00 via Cash | Fee GHS 0.00 | Total GHS 200.00
GHS 200.00 via Transfer through Example Bank | Fee GHS 3.50 | Total GHS 203.50
Combined fees: GHS 10.50
Mobile Money rejected: Enter 10 digits beginning with 0.
~~~

## Q4 - Abstraction

Exportable describes the methods an exporter must provide. ReportExporter holds the shared export process and the title and date. Timestampable supplies the stamp() method used in the footer.

The export() method is final so every exporter follows the same order. The abstract formatHeader() and formatRow() methods let CSV and Markdown format the same data differently. The test also catches the error raised when trying to create an abstract ReportExporter directly.

Output

~~~text
CSV report
Student,Score
Abena,76
Kojo,88
Efua,69
"Records: 3 | Generated on 2026-12-25"
Saved: output/lab-results.csv
MD report
# Lab Results

| Student | Score |
| --- | --- |
| Abena | 76 |
| Kojo | 88 |
| Efua | 69 |

Records: 3 | Generated on 2026-12-25
Saved: output/lab-results.md
Cannot instantiate the abstract exporter.
~~~

The generated files are in q4-abstraction/output.

## AI use

ChatGPT was used to help explain the PHP concepts, develop the examples and check the program output.
