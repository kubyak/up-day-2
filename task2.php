<?php
trait Formatter {
    public static $uppercase = false;

    public function format($text) {
        $time = date("d.m.Y H:i");
        $result = "[$time] $text";
        if (self::$uppercase) {
            $result = mb_strtoupper($result);//превращаем текст в заглавные буквы
        }
        return $result;
    }
}

interface Notifiable { //что должно делать уведомление
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient; //$recipient-получатель уведомления
    }

    abstract public function send($message);

    public function log($message) {
        echo $this->format("Канал: " . $this->getChannel() . " | Получатель: {$this->recipient} | $message") . "<br>";
    }
}

class EmailNotification extends Notification {
    public function getChannel() {
        return "Email";
    }

    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: $message<br>";
        $this->log("Отправлено");
    }
}

class SmsNotification extends Notification {
    public function getChannel() {
        return "SMS";
    }

    public function send($message) {
        echo "SMS на номер {$this->recipient}: $message<br>";
        $this->log("Отправлено");
    }
}

class PushNotification extends Notification {
    public function getChannel() {
        return "Push";
    }

    public function send($message) {
        echo "Push-уведомление для {$this->recipient}: $message<br>";
        $this->log("Отправлено");
    }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $channel) {
        $channel->send($message);
    }
}

$message = "Завтра переносится пара по информатике";

$notifications = [
    new EmailNotification("student@example.com"),
    new SmsNotification("+79001234567"),
    new PushNotification("device_12345"),
];

notifyAll($notifications, $message);

echo "<br><b>Тест с заглавными буквами:</b><br>";
Formatter::$uppercase = true;
notifyAll($notifications, $message);
?>
