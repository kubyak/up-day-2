<?php
// Трейт для форматирования текста
trait Formatter {
    public static $uppercase = false;

    public function format($text) {
        $time = date("d.m.Y H:i");
        $result = "[$time] $text";
        if (self::$uppercase) {
            $result = mb_strtoupper($result);
        }
        return $result;
    }
}

// Интерфейс для уведомлений
interface Notifiable {
    public function send($message);
    public function getChannel();
}

// Абстрактный класс уведомления
abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    abstract public function send($message);

    // Вывод лога с датой
    public function log($message) {
        echo $this->format("Канал: " . $this->getChannel() . " | Получатель: {$this->recipient} | $message") . "<br>";
    }
}

// Email-уведомление
class EmailNotification extends Notification {
    public function getChannel() { return "Email"; }

    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: $message<br>";
        $this->log("Отправлено");
    }
}

// SMS-уведомление
class SmsNotification extends Notification {
    public function getChannel() { return "SMS"; }

    public function send($message) {
        echo "SMS на номер {$this->recipient}: $message<br>";
        $this->log("Отправлено");
    }
}

// Push-уведомление
class PushNotification extends Notification {
    public function getChannel() { return "Push"; }

    public function send($message) {
        echo "Push-уведомление для {$this->recipient}: $message<br>";
        $this->log("Отправлено");
    }
}

// Функция рассылки по всем каналам
function notifyAll(array $channels, $message) {
    foreach ($channels as $channel) {
        $channel->send($message);
    }
}

$message = "Завтра переносится пара по информатике";

// Создаём три уведомления
$notifications = [
    new EmailNotification("student@example.com"),
    new SmsNotification("+79001234567"),
    new PushNotification("device_12345"),
];

// Первая рассылка
notifyAll($notifications, $message);

// Включаем заглавные буквы и делаем вторую рассылку
echo "<br><b>Тест с заглавными буквами:</b><br>";
Formatter::$uppercase = true;
notifyAll($notifications, $message);
?>
