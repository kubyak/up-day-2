<?php
class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Персонаж $name создан";
    }

    public function takeDamage($dmg) {
        $this->hp = max(0, $this->hp - $dmg); //хп от урона не может опуститься ниже 0
        $this->log[] = "Получен урон: $dmg (осталось HP: {$this->hp})";
    }

    public function heal($amount) {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);//лечение не может сделать хп больше максимального
        $this->log[] = "Лечение: +$amount (HP: {$this->hp})";
    }

    public function levelUp() {
        $this->level++;
        $this->log[] = "Уровень повышен до $this->level";
    }

    public function __toString() {
        return "Герой $this->name: HP {$this->hp}/" . self::MAX_HP . ", уровень $this->level";
    }

    public function __call($name, $args) {
        if (str_starts_with($name, 'attackWith')) {
            $weapon = substr($name, 10);//убирает 10 символов первых
            $dmg = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $target = $args[0] ?? 'неизвестно';
            $this->log[] = "Атака оружием $weapon: урон $dmg по цели '$target'";
            return "Атака $weapon нанесла $dmg урона";
        }
        return "Такой способности нет";
    }

    public function printLog() {
        echo "<h3>Журнал событий:</h3><ol>";
        foreach ($this->log as $entry) {
            echo "<li>$entry</li>";
        }
        echo "</ol>";
    }
}

$hero = new GameCharacter("Артур");
echo $hero->attackWithSword("дракон") . "<br>";
echo $hero->attackWithBow("гоблин") . "<br>";
echo $hero->attackWithMagic("тролль") . "<br>";
$hero->takeDamage(20);
$hero->heal(15);
$hero->levelUp();

echo "<br><b>$hero</b><br><br>";
$hero->printLog();
?>
