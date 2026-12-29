# dcit201_assignment2_php_22457182-
# DCIT 201 Assignment 2 — OOP Principles in PHP

- **Name:** Ingrid Affi Baah 
- **Student ID:** 22457182
- **Repository:** https://github.com/<ingridaffi1>/dcit201-assignment2-php-<22457182>

## How to run

Each question is self-contained:

    cd q1-encapsulation && php index.php
    cd q2-inheritance   && php index.php
    cd q3-polymorphism  && php index.php
    cd q4-abstraction   && php index.php

## Output

(Paste the output of each question here after running the commands above.)

## Q1 answers
private vs readonly. private controls visibility: only code inside the class can read or write the property. readonly controls mutability: the property can be written once (at declaration or in the constructor) and never changed afterwards, but it can still be read from anywhere if it is public. They are independent — a property can be private readonly, public readonly, private, or public.

Why $studentId is public readonly and $scores is private. The student ID is an immutable identity that other code legitimately needs to read (e.g., to print a record or look it up), so it is public readonly: readable everywhere, but frozen after construction. $scores is the protected data the class is responsible for safeguarding; if it were public, anyone could push an invalid score or delete entries and bypass the validation in addScore(). Keeping it private forces every change through the validated methods
## Q2 answers
Why $this->name works but $this->sku does not. $name is declared protected in Product, so SmartPhone inherits it and can access it through $this. $sku is declared private in Product, so it is visible only inside Product itself — subclasses do not get access to it. SmartPhone must therefore call the public getSku() method (which is final and inherited) instead of touching $sku directly.

Overriding getSku() in FoodItem. The error is Fatal error: Cannot override final method Product::getSku(). final on a method means it is a complete, fixed implementation: subclasses may inherit and call it but are forbidden from redefining it. This protects the SKU contract (every product exposes its SKU the same way) and is exactly why applyDiscount() should also be final if the assignment intended it to be non-overridable — in this solution it is simply not overridden by any subclass

## Q3 answers
How checkout() gives different results without changing. This is polymorphism through an interface. checkout() only knows the contract (getName(), getFee()). Each object carries its own implementation of those methods, so when checkout() calls $method->getFee($amount), PHP dispatches to the method of the object's actual class — 1% for mobile money, 2.5% for card, 0 for cash, 3.50 for bank transfer. The function's code is identical every time; the behaviour varies because the object varies.

Adding a gift voucher. You would add one new class implementing PaymentMethod (e.g. GiftVoucher with getName() and getFee()). You would not need to change checkout(), the interface, or any existing class — that is the open/closed benefit of programming to an interface.

## Q4 answers
Why export() is final while formatHeader() and formatRow() are abstract. export() is the template method: it fixes the algorithm (header → rows → footer) so every exporter produces the same structure and no subclass can accidentally break it. The abstract methods are the hooks where the algorithm varies — each concrete exporter must supply its own formatting. final protects the skeleton; abstract forces the variation.

Roles of interface, abstract class and trait.

The interface Exportable defines the public contract any exporter must satisfy (export, getFileExtension). saveReport() depends only on this, so it accepts any exporter.
The abstract class ReportExporter provides the shared implementation of that contract (the template method, title/date state, footer logic) and leaves the formatting hooks abstract. It sits between the interface and the concrete classes.

The trait Timestampable is a reusable behaviour (stamp()) that is not part of the type hierarchy — it can be mixed into any class that needs a timestamp without forcing inheritance from a particular base class.

## AI tool statement
I used <tool name> to <explain concepts / debug error messages>. All code was written and
explained by me. (Adjust this to your actual usage.)