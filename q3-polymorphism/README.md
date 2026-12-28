Checkout Payment Methods

Run it with:
php index.php


How checkout() gives different results

checkout() accepts any object that implements PaymentMethod. The interface guarantees that the object has getName() and getFee(), so the function can call them without knowing the class.

Each class writes its own version of those two methods. When the script runs, PHP calls the version belonging to the object that was actually passed in. A CardPayment charges 2.5% and a CashPayment charges nothing, even though the line $method->getFee($amount) is the same for both. This is polymorphism.

 Adding a gift voucher

You would add one new class, for example GiftVoucher implements PaymentMethod, with its own getName() and getFee(). To use it, create a GiftVoucher object and pass it to checkout().

You would not need to change checkout(), the PaymentMethod interface or any of the existing payment classes.
