<?php
class Fraction { //fraction=дробь
    private $numerator;
    private $denominator;
    const DEFAULT_DENOMINATOR = 1;//по умолчанию знаменатель 1
//создание дроби
    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;
        if ($denominator == 0) {
            echo " Знаменатель не может быть 0, установлено значение по умолчанию: " . self::DEFAULT_DENOMINATOR . "<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }
//делаем дробь строкой
    public function __toString() {
        return "{$this->numerator}/{$this->denominator}";
    }
//округляем до 2 символов после запятой
    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name) {
        if ($name === 'decimal') {
            return $this->toDecimal(); //результат деления
        } elseif ($name === 'numerator') {
            return $this->numerator;
        } elseif ($name === 'denominator') {
            return $this->denominator;
        }
        return "нет такого свойства";
    }
}

$f1 = new Fraction(3, 4);
echo "Дробь: $f1<br>";
echo "Десятичное: " . $f1->decimal . "<br><br>";

$f2 = new Fraction(10, 0);
echo "Дробь: $f2<br>";
echo "Десятичное: " . $f2->decimal . "<br>";
?>
