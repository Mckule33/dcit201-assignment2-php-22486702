# Object-Oriented Programming Principles in PHP

## Student Information

- **Name:** Mawulawoe Kodjo Kulekpo
- **Student ID:** 22486702
- **Repository:** https://github.com/Mckule33/dcit201-assignment2-php-22486702

## Project Overview

This project demonstrates the four fundamental principles of Object-Oriented Programming (OOP) using PHP. Each question is implemented separately to demonstrate how the principles are applied in practical programming scenarios.

The four principles covered are:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

## Project Structure

- **q1-encapsulation/** – Demonstrates encapsulation.
- **q2-inheritance/** – Demonstrates inheritance.
- **q3-polymorphism/** – Demonstrates polymorphism.
- **q4-abstraction/** – Demonstrates abstraction.
- **README.md** – Contains project information, running instructions, program outputs and explanations.

## Requirements

- PHP 8.5 or later
- Visual Studio Code or another code editor
- Command-line terminal

---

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

## AI Usage Declaration

To be completed.
