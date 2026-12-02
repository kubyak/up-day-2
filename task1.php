<?php
class Book {
    public $title;
    public $author;//можно менять откуда угодно
    private $year;
    private $pages;//нельзя менять извне

    public function __construct($title, $author, $year, $pages) { //создаем новую книгу
        $this->title = $title;
        $this->author = $author;
        $this->setYear($year);
        $this->pages = $pages;
    }
//если год не прошел проверку то будет 0 - год неизвестен
    public function getInfo() {
        $y = $this->year === 0 ? "год неизвестен" : $this->year . " г.";
        return "\"{$this->title}\", {$this->author}, {$y}, {$this->pages} стр.";
    }
//книжка толстая?
    public function isThick() {
        return $this->pages > 500;
    }

    public function getYear() {
        return $this->year;
    }
//проверка правильности года,чтобы не поставили не наступивший
    public function setYear($y) {
        if ($y < 1450 || $y > (int)date("Y")) {
            $this->year = 0;
        } else {
            $this->year = $y;
        }
    }
}

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480);
$book3 = new Book("Неизвестная книга", "Автор", 1200, 300);

$books = [$book1, $book2, $book3];
//вывод
foreach ($books as $b) {
    echo $b->getInfo();
    if ($b->isThick()) {
        echo " — объёмное издание";
    }
    echo "<br>";
}
?>
