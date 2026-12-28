# Dankwah Stephen 0ffei

## 22442615

Repository: [https://github.com/stephen34220/dcit201-assignment2-php-22442615](https://github.com/stephen34220/dcit201-assignment2-php-22442615)

```php
Student: Ama Mensah (10987654)
Initial average: 0, count: 0
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
DCIT 201: 84.5 (A)
DCIT 203: 76 (B+)
DCIT 205: 44 (F)
DCIT 999: N/A (N/A)
Courses: 3, Average: 68.17
Expected error: Student ID must be exactly 8 digits.
Created: Ama Mensah (10987654)

=== Valid Score Additions ===
addScore('DCIT 201', 86.0) => true
addScore('DCIT 203', 77.5) => true
addScore('DCIT 205', 64.0) => true
addScore('DCIT 207', 48.0) => true

=== Rejected Additions ===
Score > 100 (MATH 201, 102.5) => false
Duplicate (DCIT 201, 91.0) => false
Bad format (dcit201, 80.0) => false

=== Summary & Grades ===
Course count: 4
Average: 68.88
DCIT 201: score=86.0, grade=A
DCIT 203: score=77.5, grade=B+
DCIT 205: score=64.0, grade=C
DCIT 207: score=48.0, grade=E
STAT 112: score=none, grade=N/A

=== Guardrail Checks (try/catch) ===
PASS (empty name rejected): Student name cannot be empty.
PASS ($scores blocked): Cannot access private property StudentRecord::$scores
PASS ($studentId readonly): Cannot modify readonly property StudentRecord::$studentId
```

## Difference Between `private` and `readonly` in PHP

In PHP, `private` and `readonly` are keywords used to control how class properties can be accessed and modified. However, they serve different purposes.

### 1. Private

The `private` keyword controls **visibility or accessibility**.

A private property can only be accessed and modified from within the class where it is declared. It cannot be accessed directly from outside the class.

For example:

```php
private array $scores = [];
```

This means that external code cannot directly access or modify the student's scores. Instead, scores must be added through methods such as `addScore()`, which validates the course code and score before storing them.

### 2. Readonly

The `readonly` keyword controls **modification after initialization**.

A readonly property can be initialized only once. After initialization, its value cannot be reassigned.

For example:

```php
public readonly string $studentId;
```

This means that the student's ID can be accessed from outside the class, but it cannot be changed after the object has been constructed.

### 3. Why is `$studentId` Public and Readonly while `$scores` is Private?

**`$studentId` is public and readonly because:**

- Other parts of the program may need to access the student's ID directly.
- The ID should remain unchanged after the student record is created.
- Making it readonly prevents accidental reassignment.

**`$scores` is private because:**

- Scores should not be modified directly from outside the class.
- All scores must pass through the validation rules in `addScore()`.
- It protects the integrity and reliability of the student's academic record.

### Conclusion

The main difference is that `private` controls who can access a property, while `readonly` controls whether a property can be reassigned after initialization.

In this class, `public readonly` allows the student ID to be accessed but not changed, whereas `private` ensures that scores are protected and can only be managed through the class's methods.

## Understanding Protected, Private and Final in Inheritance

```php
        === Product Summaries ===

Fresh Milk 1L (FD-002) - GHS 28.00 | Expires: 2026-11-15
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
65W USB-C Charger (EL-010) - GHS 250.00 | Warranty: 12 months
Spark 30C (SP-101) - GHS 2400.00 | Warranty: 24 months | Storage: 256GB

=== Expiry Checks (as of 2026-12-21) ===
FD-002 isExpired(): true
FD-001 isExpired(): false

=== Smartphone Discount ===
Before discount: Spark 30C (SP-101) - GHS 2400.00 | Warranty: 24 months | Storage: 256GB
After 10% discount: Spark 30C (SP-101) - GHS 2160.00 | Warranty: 24 months | Storage: 256GB

=== Inheritance Checks ===
phone instanceof SmartPhone: true
phone instanceof ElectronicItem: true
phone instanceof Product: true
get_parent_class($phone): ElectronicItem
get_parent_class(ElectronicItem): Product
```

### 1. Why can SmartPhone use `$this->name` but not `$this->sku`?

In the `Product` class, the properties are declared as:

```php
protected string $name;
protected float $price;
private string $sku;
```

The difference is their access modifiers.

**Why `$this->name` works:**

The `$name` property is declared as `protected`. Protected properties can be accessed inside the class where they are declared and by classes that inherit from it.

Since `SmartPhone` inherits from `ElectronicItem`, which inherits from `Product`, it can access `$this->name`.

For example:

```php
public function displayName(): string
{
    return $this->name;
}
```

This works because `$name` is protected.

**Why `$this->sku` does not work:**

The `$sku` property is declared as `private` in the `Product` class.

Private properties can only be accessed directly within the class where they are declared. Even though `SmartPhone` inherits from `ElectronicItem` and `Product`, it cannot directly access `$sku`.

Attempting this:

```php
public function displaySku(): string
{
    return $this->sku;
}
```

Produces an error because `$sku` is private.

To access the SKU, `SmartPhone` should use the public `getSku()` method inherited from `Product`:

```php
public function displaySku(): string
{
    return $this->getSku();
}
```

### 2. Try to Override `getSku()` in FoodItem

In the `Product` class, the method is declared as:

```php
final public function getSku(): string
{
    return $this->sku;
}
```

The `final` keyword prevents child classes from overriding this method.

To test this, add the following method inside the `FoodItem` class:

```php
public function getSku(): string
{
    return "FOOD-SKU";
}
```

### 3. Error Produced

When you run the PHP program, it produces an error similar to:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

### 4. Explanation of the Error

The error occurs because `getSku()` was declared as `final` in the parent class `Product`.

In PHP, when a method is declared as `final`, child classes are not allowed to override or redefine that method.

Since `FoodItem` extends `Product`, it inherits the `getSku()` method. Attempting to create another method with the same name in `FoodItem` violates the inheritance rules.

Therefore, PHP stops execution and produces a fatal error.

### 2. Conclusion

- `protected` allows a property to be accessed by child classes.
- `private` restricts direct access to the class where the property was declared.
- A private property can still be accessed indirectly through an appropriate public or protected method.
- `final` prevents child classes from overriding a method.

In this example, `SmartPhone` can access `$name` because it is protected, but cannot directly access `$sku` because it is private. Similarly, `FoodItem` cannot override `getSku()` because the method is final.

## Polymorphism in the Checkout Function

```php
            === Checkout Results (GHS 200.00 each) ===

Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 6543 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

=== Invalid Mobile Money Check ===
PASS (invalid mobile money number rejected): Phone number must be exactly 10 digits starting with 0.
```

### 1. How does checkout() give a different result for each object although its code never changes?

The `checkout()` function demonstrates **polymorphism** because it can accept different payment objects through the same interface, `PaymentMethod`.

The function is declared as:

```php
function checkout(
    PaymentMethod $method,
    float $amount
): string {

    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Payment Method: %s\nAmount: GHS %.2f\nFee: GHS %.2f\nTotal: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}
```

Although the function's code remains the same, each payment class provides its own implementation of `getName()` and `getFee()`.

For example:

- **MobileMoney:** Calculates a fee of 1% of the payment amount.
- **CardPayment:** Calculates a fee of 2.5% of the payment amount.
- **CashPayment:** Returns zero as its fee.
- **BankTransfer:** Returns a fixed fee of GHS 3.50.

When `checkout()` receives a payment object, PHP calls the implementation of `getName()` and `getFee()` belonging to that particular object.

Therefore, the same function produces different results depending on the payment object supplied.

This is known as **runtime polymorphism**.

### 2. What would you need to add to support a new payment type such as a Gift Voucher?

To support a new payment type called `GiftVoucher`, I would create a new class that implements the existing `PaymentMethod` interface.

For example:

```php
class GiftVoucher implements PaymentMethod
{
    public function getName(): string
    {
        return "Gift Voucher";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
```

The new class implements the two required methods:

- `getName()` identifies the payment method.
- `getFee()` determines the applicable payment fee.

I would then create a GiftVoucher object and add it to the payments array:

```php
$giftVoucher = new GiftVoucher();

$payments[] = $giftVoucher;
```

The existing `checkout()` function would automatically process the new payment method.

### 3. What would I NOT need to change?

I would not need to:

1. Modify the existing `checkout()` function.
2. Rewrite the existing MobileMoney, CardPayment, CashPayment or BankTransfer classes.
3. Add new `if`, `switch` or `instanceof` conditions to identify the gift voucher.
4. Change the existing `PaymentMethod` interface.

### 3. Conclusion

Polymorphism makes the checkout system flexible and easy to extend. New payment methods can be introduced by creating additional classes that implement the existing `PaymentMethod` interface.

This follows the **Open/Closed Principle (OCP)** of SOLID design, which states that software entities should be open for extension but closed for modification.

In this case, the checkout function can support new payment methods without changing its existing implementation.

## Question 4: Abstraction – Report Exporters

```php
        === CSV Export ===

Student ID,Name,Score
10987654,Ama Mensah,84.5
10876543,Kwame Boateng,76
10765432,Esi Owusu,91
Total records: 3 | Generated on 2026-12-21

=== Markdown Export ===

# DCIT 201 Lab Scores

| Student ID | Name          | Score |
| ---------- | ------------- | ----- |
| 10987654   | Ama Mensah    | 84.5  |
| 10876543   | Kwame Boateng | 76    |
| 10765432   | Esi Owusu     | 91    |

_Total records: 3 | Generated on 2026-12-21_

=== Saved Files ===
CSV saved to: output/lab_scores.csv
Markdown saved to: output/lab_scores.md

=== Abstract Class Check (try/catch) ===
PASS (ReportExporter blocked): Cannot instantiate abstract class ReportExporter
```

### 1. Why is `export()` final while `formatHeader()` and `formatRow()` are abstract?

The `export()` method is declared `final` because the general export process should remain the same for every report format. It performs the common steps:

1. Gets the column names from the first row.
2. Generates the header.
3. Loops through the records and formats each row.
4. Generates the footer containing the record count and timestamp.

Making `export()` final prevents child classes such as `CsvExporter` and `MarkdownExporter` from overriding this method and changing the required export sequence. This ensures consistency and avoids unnecessary repetition of code.

On the other hand, `formatHeader()` and `formatRow()` are declared abstract because different file formats require different formatting rules.

- `CsvExporter` separates values using commas.
- `MarkdownExporter` formats the title as a heading and displays the records in a Markdown table.

The abstract methods force every concrete exporter to provide its own implementation of these formatting operations.

Therefore, `export()` controls **how the export process works**, while `formatHeader()` and `formatRow()` determine **how the data is presented**.

### 2. Comparing the interface, abstract class and trait

Although all three support code reuse and structure, they perform different roles in the solution.

**A. Interface – `Exportable`**

The `Exportable` interface defines a contract that every exportable class must follow.

It requires implementing two methods:

- `export(array $rows): string`
- `getFileExtension(): string`

Both `CsvExporter` and `MarkdownExporter` satisfy this contract through inheritance from `ReportExporter`.

The interface does not provide the actual implementation of these methods. It specifies what an exportable object must be able to do.

**B. Abstract class – `ReportExporter`**

The abstract class provides the shared structure and implementation for all report exporters.

It:

- Implements the `Exportable` interface.
- Uses the `Timestampable` trait.
- Stores the report title and date.
- Defines abstract formatting methods.
- Implements the common export process in the final `export()` method.
- Provides a common footer using `formatFooter()`.

It cannot be instantiated directly because it is abstract. Instead, other classes inherit from it and implement its abstract methods.

**C. Trait – `Timestampable`**

The `Timestampable` trait provides reusable timestamp functionality through the `stamp()` method.

In this solution, it generates a message such as:

`Generated on 2026-12-21`

The trait allows `ReportExporter` to reuse this functionality without having to define the method directly inside the class or inherit from another class.

### 3. Summary of the differences

| Feature                        | Interface          | Abstract class                          | Trait                     |
| ------------------------------ | ------------------ | --------------------------------------- | ------------------------- |
| Main purpose                   | Defines a contract | Provides shared structure and behaviour | Provides reusable methods |
| Contains method implementation | No                 | Yes                                     | Yes                       |
| Can contain properties         | No                 | Yes                                     | Yes                       |
| Can be instantiated            | No                 | No                                      | No                        |
| Used in this solution          | `Exportable`       | `ReportExporter`                        | `Timestampable`           |

### 4. Conclusion

The three structures work together to make the solution flexible and maintainable.

The interface ensures that exporters follow a common contract. The abstract class provides the shared export process while allowing individual exporters to implement their own formatting rules. The trait provides reusable timestamp functionality.

This design also supports polymorphism because the `saveReport()` function accepts any object implementing `Exportable`. Consequently, a new exporter, such as `JsonExporter`, can be introduced without changing the existing `saveReport()` function.
