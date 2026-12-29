# Object-Oriented Programming Principles in PHP

## Student Information

- **Name:** Mawulawoe Kodjo Kulekpo
- **Student ID:** 22486702
- **Repository:** https://github.com/Mckule33/dcit201-assignment2-php-22486702

## Project Overview

This project demonstrates the four fundamental principles of Object-Oriented Programming (OOP) using PHP. Each question is implemented separately to demonstrate how the principles are applied in practical programming scenarios.

## Project Structure

- **q1-encapsulation/** – Demonstrates encapsulation.
- **q2-inheritance/** – Demonstrates inheritance.
- **q3-polymorphism/** – Demonstrates polymorphism.
- **q4-abstraction/** – Demonstrates abstraction.
- **README.md** – Contains project information, running instructions, program outputs and explanations.

## Question 1: Encapsulation (Student Academic Record)

### How to Run

Open a terminal in the project directory and execute:

```powershell
cd q1-encapsulation
php index.php
```

### Actual Program Output

```text
STUDENT ACADEMIC RECORD
-----------------------
Student ID: 22486702
Student Name: Mawulawoe Kodjo Kulekpo

ADDING SCORES
DCIT 201: bool(true)
MATH 223: bool(true)
DCIT 203: bool(true)

TESTING INVALID ENTRIES
Score above 100: bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)

ACADEMIC SUMMARY
----------------
Number of courses: 3
Average score: 89.33
DCIT 201 Grade: A
MATH 223 Grade: A
DCIT 203 Grade: A
Unknown course Grade: N/A

TESTING ENCAPSULATION
Empty name rejected: Name cannot be empty.
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly student ID protected: Cannot modify readonly property StudentRecord::$studentId
Invalid student ID rejected: Student ID must contain exactly 8 digits.
```

### Explanation of Encapsulation

Encapsulation is an Object-Oriented Programming principle that involves keeping data and the methods that operate on that data together within a class while controlling access to the data.

In this program, the `StudentRecord` class encapsulates student information and academic scores. The properties are protected through access modifiers, while public methods provide controlled ways to access and modify the information.

### Difference Between Private and Readonly

The `private` and `readonly` keywords control how class properties can be accessed and modified in PHP.

- **Private:** A private property can only be accessed and modified from within the class where it is declared. It cannot be accessed directly from outside the class.
- **Readonly:** A readonly property can be initialized only once. After initialization, its value cannot be changed.

### Why $studentId Is Public and Readonly

The `$studentId` property is declared as `public readonly string` because the student ID needs to be accessible from outside the class, for example, when displaying the student's academic record. However, it must not be changed after the record is created. The readonly keyword protects it from modification.

### Why $scores Is Private

The `$scores` property is declared as private because scores should not be accessed or modified directly from outside the class. Keeping it private protects the academic record from unauthorized changes. Scores can only be added through the `addScore()` method, which validates the course code, score range and duplicate entries before storing them.

---


---

## Question 2: Inheritance (Campus Shop Products)

### How to Run

Open a terminal in the project directory and execute:

```powershell
cd q2-inheritance
php index.php
```

### Actual Program Output

```text
CAMPUS SHOP PRODUCTS
--------------------

PRODUCT SUMMARIES
Banku 10 balls (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15
Milk (FD-002) - GHS 85.00 | Expiry Date: 2027-06-30
Laptop (EL-001) - GHS 6500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 8500.00 | Warranty: 24 months | Storage: 256GB

FOOD EXPIRY CHECK
Banku expired: Yes
Milk expired: No

SMARTPHONE AFTER 10% DISCOUNT
Samsung Galaxy (SP-001) - GHS 7650.00 | Warranty: 24 months | Storage: 256GB

INHERITANCE CHECK
Is SmartPhone a Product? Yes
Direct parent class: ElectronicItem

FINAL METHOD CHECK
getSku() is final in Product and cannot be overridden by subclasses.
```

### Explanation of Inheritance

Inheritance is an Object-Oriented Programming principle that allows a class to acquire the properties and methods of another class. It promotes code reuse and allows related classes to share common functionality.

In this program, `Product` is the parent class containing common properties and methods such as name, price, SKU, `getSummary()` and `applyDiscount()`.

`FoodItem` and `ElectronicItem` inherit from `Product`, while `SmartPhone` inherits from `ElectronicItem`. This allows a smartphone to inherit features from both `ElectronicItem` and `Product` through the inheritance hierarchy.

### Why SmartPhone Can Use $this->name but Not $this->sku

The `$name` property is declared as `protected` in the `Product` class. This means it can be accessed within the Product class and its subclasses, including `SmartPhone`.

However, `$sku` is declared as `private`. A private property can only be accessed directly within the class where it is declared. Therefore, `SmartPhone` cannot directly access `$sku`.

To access the SKU from outside the `Product` class, the program uses the public `getSku()` method.

### Why Overriding getSku() in FoodItem Fails

The `getSku()` method is declared as `final` in the `Product` class. In PHP, a final method cannot be overridden by any subclass.

Therefore, attempting to declare another `getSku()` method inside `FoodItem` results in a fatal error because PHP does not allow subclasses to override final methods.

**Actual PHP error:**
Fatal error: Cannot override final method Product::getSku() in test-override.php on line 9


---

## Question 3: Polymorphism (Checkout Payment Methods)

### How to Run

Open a terminal in the project directory and execute:

```powershell
cd q3-polymorphism
php index.php
```

### Actual Program Output

```text
ONLINE CHECKOUT
---------------
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL PAYMENT FEES: GHS 10.50

INVALID MOBILE MONEY TEST
Invalid phone number rejected: Phone number must contain 10 digits and start with 0.
```

### Explanation of Polymorphism

Polymorphism is an Object-Oriented Programming principle that allows objects of different classes to be treated through a common interface while providing their own implementations of the same methods.

In this program, the `PaymentMethod` interface defines the `getName()` and `getFee()` methods. The four payment classes implement this interface but provide different implementations based on their payment types.

The `checkout()` function accepts any object that implements `PaymentMethod`. It calls the object's `getName()` and `getFee()` methods without checking its specific class.

### How Checkout Produces Different Results Without Changing Its Code

The `checkout()` function produces different results because each payment object provides its own implementation of the `getName()` and `getFee()` methods.

For example, Mobile Money calculates a 1% fee, Card Payment calculates a 2.5% fee, Cash Payment charges no fee, and Bank Transfer charges a flat GHS 3.50.

Although the same `checkout()` function is used for every payment, PHP calls the appropriate methods belonging to the actual object passed to it. This demonstrates polymorphism.

### Supporting a New Payment Type Such as a Gift Voucher

To support a new payment type such as a gift voucher, I would create a new `GiftVoucher` class that implements the `PaymentMethod` interface and provides its own implementations of `getName()` and `getFee()`.

I would not need to modify the existing `checkout()` function or the other payment classes. The new gift voucher object could simply be added to the payments array and processed using the same checkout function.


---

## Question 4: Abstraction (Report Exporters)

### How to Run

Open a terminal in the project directory and execute:

```powershell
cd q4-abstraction
php index.php
```

### Actual Program Output

```text
CSV REPORT
----------
Student,Course,Score
Ama,DCIT 201,85
Kojo,MATH 223,72
Akosua,DCIT 203,91

3 records
Generated on 2026-12-29

MARKDOWN REPORT
---------------
# Student Lab Scores

| Student | Course | Score |
| --- | --- | --- |
| Ama | DCIT 201 | 85 |
| Kojo | MATH 223 | 72 |
| Akosua | DCIT 203 | 91 |

3 records
Generated on 2026-12-29

SAVING REPORTS
--------------
CSV saved to: q4-abstraction/output/student-scores.csv
Markdown saved to: q4-abstraction/output/student-scores.md

ABSTRACT CLASS TEST
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter.
```

### Why export() Is Final While formatHeader() and formatRow() Are Abstract

The `export()` method is declared as final to ensure that every report follows the same export process. It builds the header, processes each row and adds the footer. Making it final prevents subclasses from changing this shared process.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting approaches. For example, `CsvExporter` separates values with commas, while `MarkdownExporter` formats the data as a Markdown table. Each subclass must provide its own implementation of these methods.

### Comparing the Interface, Abstract Class and Trait

- **Interface (`Exportable`):** Defines the methods that any exportable class must implement, namely `export()` and `getFileExtension()`. It establishes a common contract without providing the implementation.

- **Abstract Class (`ReportExporter`):** Provides shared functionality for report generation. It implements the common export process, stores the report title and date, and requires subclasses to define their own header and row formatting methods.

- **Trait (`Timestampable`):** Provides reusable functionality through the `stamp()` method, which generates a timestamp message. It allows the class to reuse this functionality without requiring another parent class.

Together, these three features promote code reuse, consistency and flexibility in the report export system.

## AI Usage Declaration

## AI Usage Declaration

AI tools were used during this assignment to assist with understanding OOP concepts, developing and reviewing code, debugging errors, and preparing the README documentation.

I used AI assistance when I encountered programming challenges, needed clarification on PHP syntax and concepts, or required help identifying and correcting errors. AI also helped with structuring some implementations and improving the clarity and organization of the code.

I personally worked through the implementation process, ran and tested the programs, reviewed the outputs, and made adjustments where necessary. I also used the explanations provided to improve my understanding of how the different OOP principles are applied in PHP.

