<?php
abstract class Animal {
    public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce() {
        echo "Меня зовут {$this->name}, и я говорю: " . $this->makeSound() . "<br>";
    }
}

interface Pet {
    public function play();
}

class Dog extends Animal implements Pet {
    public function makeSound() {
        return "Гав!";
    }

    public function play() {
        echo "{$this->name} играет с мячом<br>";
    }
}

class Cat extends Animal implements Pet {
    public function makeSound() {
        return "Мяу!";
    }

    public function play() {
        echo "{$this->name} играет с клубком<br>";
    }
}

class Cow extends Animal {
    public function makeSound() {
        return "Му-у!";
    }
}

$animals = [
    new Dog("Бобик"),
    new Cat("Мурка"),
    new Cow("Бурёнка"),
];

echo "<b>Знакомство:</b><br>";
foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<br><b>Игры домашних питомцев:</b><br>";
foreach ($animals as $animal) {
    if ($animal instanceof Pet) { //проверка реализованы ли все методы
        $animal->play();
    }
}
?>
