# DCIT 201 Assignment 2
## Object-Oriented Programming Principles in PHP

**Student Name:** Mensah Henry Edem Kwadwo  
**Student ID:** 22444944  
**Programme:** Computer Science  
**Course:** DCIT 201 – Programming I  
**Academic Year:** 2026/2027

## Project Description

This project demonstrates four major Object-Oriented Programming (OOP) principles using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder and includes PHP source code and a test program.

## Project Structure

```text
dcit201-assignment2-php-22444944/
│
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
├── q4-abstraction/
├── output/
│   ├── student-report.csv
│   └── student-report.md
└── README.md
```

## Requirements

- PHP 8.1 or later
- Visual Studio Code or another code editor
- Command-line terminal

## How to Run the Programs

Open the project folder in your terminal.

**Question 1 – Encapsulation**
```bash
cd q1-encapsulation
php index.php
```

**Question 2 – Inheritance**
```bash
cd q2-inheritance
php index.php
```

**Question 3 – Polymorphism**
```bash
cd q3-polymorphism
php index.php
```

**Question 4 – Abstraction**
```bash
cd q4-abstraction
php index.php
```

Run each question separately from the main project folder.

## OOP Concepts Demonstrated

### Question 1: Encapsulation
The StudentRecord class protects student information using private and readonly properties. Public methods control access to student names and academic scores. Validation prevents invalid student IDs, names and scores.

### Question 2: Inheritance
The Product class serves as a parent class. FoodItem and ElectronicItem inherit its properties and methods. SmartPhone extends ElectronicItem, demonstrating multilevel inheritance. The final getSku() method cannot be overridden.

### Question 3: Polymorphism
A PaymentMethod interface defines common methods for different payment types. MobileMoney, CardPayment, CashPayment and BankTransfer implement the interface differently. The checkout() function works with all payment types without checking their individual classes.

### Question 4: Abstraction
An Exportable interface defines the required export methods. The abstract ReportExporter class provides shared functionality, while CsvExporter and MarkdownExporter implement different report formats. The Timestampable trait provides timestamp functionality.

The final export() method ensures that child classes cannot override the main export process.

## Generated Reports

Question 4 generates two report files:

- `output/student-report.csv`
- `output/student-report.md`

Both reports contain three student records and a generation timestamp.

## AI Use Disclosure

ChatGPT (OpenAI) was used as an assistance tool to help understand OOP concepts, develop code examples, troubleshoot errors and explain the assignment requirements. The code was reviewed, executed and tested as part of completing the assignment.

## GitHub Repository

Repository: https://github.com/mensah-henry-edem-kwadwo/dcit201-assignment2-php-22444944