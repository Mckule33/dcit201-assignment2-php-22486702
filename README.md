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


## AI Usage Declaration

To be completed.
