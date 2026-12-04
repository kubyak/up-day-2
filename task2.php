<?php
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        echo "{$this->title} — {$this->price} руб.<br>";
    }
}

class Cart {
    private $items = [];
    public static $totalCarts = 0; //общий счетчик корзин

    public function __construct() {
        self::$totalCarts++;//чтобы при добавлении новой корзины их общее количесвто увеличивалось
    }

    public function addProduct(Product $p) {
        $this->items[] = $p; //принять можно только продукты
    }

    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items); //посмотреть количество товаров в корзине
    }

    public function printReceipt() { 
        echo "<h3>Чек</h3>";
        foreach ($this->items as $item) {
            echo "{$item->title} — {$item->price} руб.<br>";
        }
        $total = $this->getTotal();
        echo "<hr>Товаров: {$this->getCount()}<br>";
        if ($total > 10000) {
            $discount = $total * 0.05;
            echo "Скидка 5%: {$discount} руб.<br>";
            $total -= $discount;
        }
        echo "<b>Итого: {$total} руб.</b><br>";
    }
}

$cart = new Cart();
$cart->addProduct(new Product("Смартфон", 25000));
$cart->addProduct(new Product("Наушники", 3500));
$cart->addProduct(new Product("Чехол", 900));
$cart->addProduct(new Product("Зарядка", 1200));

$cart->printReceipt();

echo "<br>Всего создано корзин: " . Cart::$totalCarts . "<br>";

$cart2 = new Cart();
$cart2->addProduct(new Product("Книга", 500));
echo "Всего создано корзин: " . Cart::$totalCarts . "<br>";
?>
